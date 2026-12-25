<?php

namespace App\Http\Controllers;

use App\Models\AiChatCache;
use App\Models\AiChatConversation;
use App\Models\AiChatMessage;
use App\Services\AiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AiChatController extends Controller
{
    public function __construct(
        protected AiChatService $aiChatService
    ) {}

    // ==========================================
    // PARTICIPANT AI ASSISTANT
    // ==========================================

    /**
     * Display the AI Assistant full interface with Conversation History.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();

        // 1. Fetch user's conversation threads (participant role)
        $conversations = AiChatConversation::query()
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->where('role_type', 'participant')
            ->latest('updated_at')
            ->get();

        // 2. Determine active conversation
        $conversationId = $request->query('conversation_id');
        $isNewRequested = $request->boolean('new');

        $activeConversation = null;
        $activeSessionId = null;

        if ($conversationId) {
            $activeConversation = $conversations->firstWhere('id', (int) $conversationId);
            if ($activeConversation) {
                $activeSessionId = $activeConversation->session_id;
            }
        }

        if (! $activeConversation && ! $isNewRequested && $conversations->isNotEmpty()) {
            $activeConversation = $conversations->first();
            $activeSessionId = $activeConversation->session_id;
        }

        // If starting fresh or no conversations yet
        if (! $activeSessionId) {
            $activeSessionId = 'conv_'.Str::uuid()->toString();
        }

        // 3. Retrieve messages for current active conversation
        $messages = AiChatMessage::where('session_id', $activeSessionId)
            ->orderBy('id', 'asc')
            ->limit(150)
            ->get();

        // FAQ templates grouped by category
        $faqCategories = $this->aiChatService->getFaqCategories();
        if (Auth::check() && in_array(Auth::user()->role, ['organizer', 'admin'])) {
            unset($faqCategories['⚡ Menjadi Organizer']);
        }

        // Savings & performance metrics
        $totalCachedEntries = AiChatCache::count();
        $totalHits = (int) AiChatCache::sum('hit_count');
        $estimatedSavedTokens = $totalHits * AiChatService::ESTIMATED_TOKENS_PER_QUERY;

        $stats = [
            'total_cached' => $totalCachedEntries,
            'total_hits' => $totalHits,
            'tokens_saved' => $estimatedSavedTokens,
            'model' => 'PlanEvent AI',
            'has_api_key' => ! empty(config('services.glm.key')),
        ];

        $formattedMessages = $messages->map(fn ($m) => [
            'role' => $m->role,
            'message' => $m->message,
            'is_from_cache' => (bool) $m->is_from_cache,
            'time' => $m->created_at ? $m->created_at->format('H:i') : '',
        ])->values()->all();

        return view('participant.ai-assistant', compact(
            'conversations',
            'activeConversation',
            'activeSessionId',
            'messages',
            'formattedMessages',
            'faqCategories',
            'stats'
        ));
    }

    /**
     * Send user message to AI Assistant and attach to conversation thread.
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:64'],
        ]);

        $userId = Auth::id();
        $sessionId = $request->input('session_id') ?: ('conv_'.Str::uuid()->toString());
        $userPrompt = $request->input('message');

        // Look up or initialize conversation thread in database
        $conversation = AiChatConversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'user_id' => $userId,
                'title' => Str::limit($userPrompt, 35),
                'role_type' => 'participant',
            ]
        );

        if ($conversation->title === 'Percakapan Baru' || empty($conversation->title)) {
            $conversation->update(['title' => Str::limit($userPrompt, 35)]);
        } else {
            $conversation->touch();
        }

        $result = $this->aiChatService->ask(
            prompt: $userPrompt,
            userId: $userId,
            sessionId: $sessionId
        );

        return response()->json([
            'success' => true,
            'answer' => $result['answer'],
            'from_cache' => $result['from_cache'],
            'hit_count' => $result['hit_count'],
            'model' => $result['model'],
            'tokens_saved' => $result['tokens_saved'],
            'time' => now()->format('H:i'),
            'session_id' => $sessionId,
            'conversation_id' => $conversation->id,
            'conversation_title' => $conversation->title,
        ]);
    }

    /**
     * Initialize a clean new conversation thread for Participant.
     */
    public function newConversation(Request $request): JsonResponse
    {
        $newSessionId = 'conv_'.Str::uuid()->toString();

        return response()->json([
            'success' => true,
            'session_id' => $newSessionId,
            'title' => 'Percakapan Baru',
        ]);
    }

    /**
     * Load messages of a specific conversation via AJAX.
     */
    public function loadConversation(int $id): JsonResponse
    {
        $userId = Auth::id();

        $conversation = AiChatConversation::where('id', $id)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->where('role_type', 'participant')
            ->firstOrFail();

        $messages = AiChatMessage::where('session_id', $conversation->session_id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($m) => [
                'role' => $m->role,
                'message' => $m->message,
                'is_from_cache' => (bool) $m->is_from_cache,
                'time' => $m->created_at ? $m->created_at->timezone('Asia/Jakarta')->format('H:i') : '',
            ]);

        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => $conversation->id,
                'session_id' => $conversation->session_id,
                'title' => $conversation->title,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Delete an individual conversation thread and its messages.
     */
    public function deleteConversation(int $id): JsonResponse
    {
        $userId = Auth::id();

        $conversation = AiChatConversation::where('id', $id)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->where('role_type', 'participant')
            ->firstOrFail();

        AiChatMessage::where('session_id', $conversation->session_id)->delete();
        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Percakapan berhasil dihapus.',
        ]);
    }

    /**
     * Clear all conversation messages for active session.
     */
    public function clear(Request $request): JsonResponse
    {
        $sessionId = $request->input('session_id');

        if ($sessionId) {
            AiChatMessage::where('session_id', $sessionId)->delete();
            AiChatConversation::where('session_id', $sessionId)->delete();
        } else {
            $userId = Auth::id();
            if ($userId) {
                AiChatMessage::where('user_id', $userId)->delete();
                AiChatConversation::where('user_id', $userId)->delete();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Riwayat percakapan berhasil dibersihkan.',
        ]);
    }

    /**
     * Return JSON FAQ list for widget or quick prompt chips.
     */
    public function faq(): JsonResponse
    {
        return response()->json([
            'categories' => $this->aiChatService->getFaqCategories(),
        ]);
    }

    // ==========================================
    // ORGANIZER AI FINANCIAL ADVISOR
    // ==========================================

    /**
     * Display the Organizer AI Financial Analytics interface with History.
     */
    public function organizerIndex(Request $request): View
    {
        $organizer = Auth::user();

        // 1. Fetch organizer's conversation threads
        $conversations = AiChatConversation::where('user_id', $organizer->id)
            ->where('role_type', 'organizer')
            ->latest('updated_at')
            ->get();

        // 2. Determine active conversation
        $conversationId = $request->query('conversation_id');
        $isNewRequested = $request->boolean('new');

        $activeConversation = null;
        $activeSessionId = null;

        if ($conversationId) {
            $activeConversation = $conversations->firstWhere('id', (int) $conversationId);
            if ($activeConversation) {
                $activeSessionId = $activeConversation->session_id;
            }
        }

        if (! $activeConversation && ! $isNewRequested && $conversations->isNotEmpty()) {
            $activeConversation = $conversations->first();
            $activeSessionId = $activeConversation->session_id;
        }

        if (! $activeSessionId) {
            $activeSessionId = 'org_conv_'.Str::uuid()->toString();
        }

        $messages = AiChatMessage::where('session_id', $activeSessionId)
            ->orderBy('id', 'asc')
            ->limit(150)
            ->get();

        $summary = $this->aiChatService->getOrganizerFinancialSummary($organizer->id);
        $faqCategories = $this->aiChatService->getOrganizerFaqCategories();

        $formattedMessages = $messages->map(fn ($m) => [
            'role' => $m->role,
            'message' => $m->message,
            'is_from_cache' => (bool) $m->is_from_cache,
            'time' => $m->created_at ? $m->created_at->format('H:i') : '',
        ])->values()->all();

        return view('organizer.ai-assistant', compact(
            'conversations',
            'activeConversation',
            'activeSessionId',
            'messages',
            'formattedMessages',
            'summary',
            'faqCategories'
        ));
    }

    /**
     * Send message from Organizer to AI Assistant and attach to conversation.
     */
    public function organizerSend(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:64'],
        ]);

        $organizer = Auth::user();
        $sessionId = $request->input('session_id') ?: ('org_conv_'.Str::uuid()->toString());
        $userPrompt = $request->input('message');

        // Look up or initialize conversation thread in database
        $conversation = AiChatConversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'user_id' => $organizer->id,
                'title' => Str::limit($userPrompt, 35),
                'role_type' => 'organizer',
            ]
        );

        if ($conversation->title === 'Percakapan Baru' || empty($conversation->title)) {
            $conversation->update(['title' => Str::limit($userPrompt, 35)]);
        } else {
            $conversation->touch();
        }

        $result = $this->aiChatService->askOrganizer(
            prompt: $userPrompt,
            organizerId: $organizer->id,
            sessionId: $sessionId
        );

        return response()->json([
            'success' => true,
            'answer' => $result['answer'],
            'from_cache' => $result['from_cache'],
            'model' => $result['model'],
            'time' => now()->format('H:i'),
            'session_id' => $sessionId,
            'conversation_id' => $conversation->id,
            'conversation_title' => $conversation->title,
        ]);
    }

    /**
     * Initialize a clean new conversation thread for Organizer.
     */
    public function organizerNewConversation(Request $request): JsonResponse
    {
        $newSessionId = 'org_conv_'.Str::uuid()->toString();

        return response()->json([
            'success' => true,
            'session_id' => $newSessionId,
            'title' => 'Percakapan Analisis Baru',
        ]);
    }

    /**
     * Load organizer conversation via AJAX.
     */
    public function organizerLoadConversation(int $id): JsonResponse
    {
        $organizer = Auth::user();

        $conversation = AiChatConversation::where('id', $id)
            ->where('user_id', $organizer->id)
            ->where('role_type', 'organizer')
            ->firstOrFail();

        $messages = AiChatMessage::where('session_id', $conversation->session_id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($m) => [
                'role' => $m->role,
                'message' => $m->message,
                'is_from_cache' => (bool) $m->is_from_cache,
                'time' => $m->created_at ? $m->created_at->timezone('Asia/Jakarta')->format('H:i') : '',
            ]);

        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => $conversation->id,
                'session_id' => $conversation->session_id,
                'title' => $conversation->title,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Delete an organizer conversation thread.
     */
    public function organizerDeleteConversation(int $id): JsonResponse
    {
        $organizer = Auth::user();

        $conversation = AiChatConversation::where('id', $id)
            ->where('user_id', $organizer->id)
            ->where('role_type', 'organizer')
            ->firstOrFail();

        AiChatMessage::where('session_id', $conversation->session_id)->delete();
        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat obrolan analitik berhasil dihapus.',
        ]);
    }

    /**
     * Clear organizer chat history.
     */
    public function organizerClear(Request $request): JsonResponse
    {
        $sessionId = $request->input('session_id');

        if ($sessionId) {
            AiChatMessage::where('session_id', $sessionId)->delete();
            AiChatConversation::where('session_id', $sessionId)->delete();
        } else {
            $organizer = Auth::user();
            AiChatMessage::where('user_id', $organizer->id)
                ->where('session_id', 'like', 'org_%')
                ->delete();
            AiChatConversation::where('user_id', $organizer->id)
                ->where('role_type', 'organizer')
                ->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Riwayat obrolan analitik berhasil dibersihkan.',
        ]);
    }
}
