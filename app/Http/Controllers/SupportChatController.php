<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\SupportChat;
use App\Models\SupportMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupportChatController extends Controller
{
    /**
     * Get or create active support chat session for authenticated participant.
     */
    public function getActiveChat(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $chatId = $request->query('chat_id');

        if ($chatId) {
            $chat = SupportChat::with(['messages.sender', 'assignedAgent'])
                ->where('user_id', $user->id)
                ->where('id', $chatId)
                ->first();
        } else {
            // Find current active conversation (either open or answered so chat is not wiped when CS answers!)
            $chat = SupportChat::with(['messages.sender', 'assignedAgent'])
                ->where('user_id', $user->id)
                ->whereIn('status', ['open', 'answered'])
                ->latest('last_message_at')
                ->first();
        }

        // If no existing or active chat found, create a new one
        if (! $chat) {
            $chat = SupportChat::create([
                'user_id' => $user->id,
                'status' => 'open',
                'subject' => 'Bantuan Langsung PlanEvent',
                'last_message_at' => now(),
            ]);

            SupportMessage::create([
                'support_chat_id' => $chat->id,
                'sender_id' => null,
                'sender_type' => 'bot',
                'message' => "Halo Kak {$user->name}! 👋 Ada yang bisa saya bantu seputar pendaftaran organizer, pembelian tiket, atau kendala lainnya di PlanEvent?",
                'is_read' => true,
            ]);
        }

        // Mark incoming CS agent messages as read when participant views this chat
        $chat->messages()->where('sender_type', 'agent')->update(['is_read' => true]);

        $chat->load(['messages.sender', 'assignedAgent']);

        return response()->json([
            'chat_id' => $chat->id,
            'subject' => $chat->subject,
            'status' => $chat->status,
            'assigned_agent' => $chat->assignedAgent ? $chat->assignedAgent->name : null,
            'messages' => $chat->messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_type' => $msg->sender_type,
                    'sender_name' => $msg->sender_type === 'user' ? ($msg->sender ? $msg->sender->name : 'Anda') : ($msg->sender_type === 'bot' ? 'Asisten Virtual PlanEvent' : ($msg->sender ? $msg->sender->name : 'Tim CS Support')),
                    'message' => $msg->message,
                    'time' => $msg->created_at ? $msg->created_at->format('H:i') : '',
                ];
            }),
        ]);
    }

    /**
     * Send a message from participant.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'chat_id' => ['nullable', 'integer'],
        ]);

        $user = Auth::user();

        if ($request->filled('chat_id')) {
            $chat = SupportChat::where('user_id', $user->id)->findOrFail($request->chat_id);
        } else {
            $chat = SupportChat::where('user_id', $user->id)
                ->whereIn('status', ['open', 'answered'])
                ->latest('last_message_at')
                ->first();

            if (! $chat) {
                $chat = SupportChat::create([
                    'user_id' => $user->id,
                    'status' => 'open',
                    'subject' => 'Bantuan Langsung PlanEvent',
                    'last_message_at' => now(),
                ]);
            }
        }

        // Set status to open so CS team sees new participant message
        $chat->update([
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        // Create user message
        SupportMessage::create([
            'support_chat_id' => $chat->id,
            'sender_id' => $user->id,
            'sender_type' => 'user',
            'message' => $request->message,
            'is_read' => false,
        ]);

        // Smart Auto-Reply from Virtual Assistant if no human agent replied recently
        $hasAgentRepliedRecently = $chat->messages()
            ->where('sender_type', 'agent')
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();

        if (! $hasAgentRepliedRecently) {
            $msgLower = strtolower($request->message);
            $botResponse = null;

            if (str_contains($msgLower, 'syarat') || str_contains($msgLower, 'dokumen') || str_contains($msgLower, 'verifikasi organizer') || str_contains($msgLower, 'daftar organizer')) {
                $botResponse = "Untuk verifikasi akun **Organizer PlanEvent**, berikut dokumen & persyaratannya:\n\n• **KTP / Kartu Identitas PIC** yang masih berlaku.\n• **Nomor WhatsApp & Email PIC Aktif** untuk koordinasi & notifikasi.\n• **Portofolio / Surat Keterangan Lembaga** (jika mewakili instansi/organisasi).\n\nAnda dapat mengajukannya langsung melalui tombol **Become an Organizer** di dashboard.";
            } elseif (str_contains($msgLower, 'berapa lama') || str_contains($msgLower, 'review') || str_contains($msgLower, 'estimasi') || str_contains($msgLower, 'proses')) {
                $botResponse = 'Proses peninjauan (*review*) pengajuan verifikasi event atau organizer rata-rata membutuhkan waktu **1 × 24 jam kerja** (maksimal 2 hari kerja pada akhir pekan/libur nasional). Status terbaru akan muncul di menu notifikasi akun Anda.';
            } elseif (str_contains($msgLower, 'tiket') || str_contains($msgLower, 'qr') || str_contains($msgLower, 'bayar') || str_contains($msgLower, 'pembayaran') || str_contains($msgLower, 'daftar event')) {
                $botResponse = "Terkait **Kendala Tiket & Pembayaran**:\n\n• E-Tiket ber-QR Code resmi akan **otomatis terbit** di menu **My Events** segera setelah pembayaran Anda terverifikasi oleh payment gateway (Midtrans).\n• Jika sudah bayar tetapi tiket belum muncul, silakan klik tombol **Riwayat Transaksi** atau buat **Tiket Aduan** agar tim verifikator kami dapat memeriksa mutasi pembayaran Anda.";
            } elseif (str_contains($msgLower, 'bicara') || str_contains($msgLower, 'cs manusia') || str_contains($msgLower, 'agen') || str_contains($msgLower, 'admin') || str_contains($msgLower, 'manusia')) {
                $botResponse = 'Permintaan Anda telah kami teruskan ke antrean prioritas **Tim Customer Service PlanEvent**. Agen staf kami akan segera bergabung dan membalas pertanyaan Anda di sini. Mohon ditunggu ya Kak! 🙏';
            } else {
                $userMessageCount = $chat->messages()->where('sender_type', 'user')->count();
                if ($userMessageCount === 1 || $userMessageCount % 3 === 0) {
                    $botResponse = 'Pesan Anda telah kami terima dan diteruskan ke **Tim CS Support PlanEvent**. Agen kami akan segera membalas percakapan Anda dalam beberapa saat. Terima kasih telah menghubungi kami! 🙏';
                }
            }

            if ($botResponse) {
                SupportMessage::create([
                    'support_chat_id' => $chat->id,
                    'sender_id' => null,
                    'sender_type' => 'bot',
                    'message' => $botResponse,
                    'is_read' => true,
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'chat_id' => $chat->id,
        ]);
    }

    /**
     * Get chat conversation history for authenticated participant.
     */
    public function getHistory(): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $chats = SupportChat::where('user_id', $user->id)
            ->with(['latestMessage', 'messages'])
            ->latest('last_message_at')
            ->get();

        return response()->json([
            'chats' => $chats->map(function ($c) {
                $lastMsg = $c->latestMessage ?? $c->messages()->latest()->first();
                $unreadCount = $c->messages()->where('is_read', false)->where('sender_type', '!=', 'user')->count();

                return [
                    'id' => $c->id,
                    'subject' => $c->subject ?: 'Percakapan CS #'.$c->id,
                    'status' => $c->status,
                    'status_label' => match ($c->status) {
                        'open' => 'Menunggu CS',
                        'answered' => 'Dibalas CS',
                        'closed' => 'Selesai',
                        default => $c->status,
                    },
                    'last_message' => $lastMsg ? Str::limit($lastMsg->message, 55) : 'Belum ada pesan',
                    'last_message_time' => $c->last_message_at ? $c->last_message_at->format('d M, H:i') : '',
                    'unread_count' => $unreadCount,
                ];
            }),
        ]);
    }

    /**
     * Start a fresh new chat session for participant.
     */
    public function createNewChat(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Close previous open or answered chats so history remains intact
        SupportChat::where('user_id', $user->id)
            ->whereIn('status', ['open', 'answered'])
            ->update(['status' => 'closed']);

        $subject = $request->input('subject', 'Percakapan Baru - Bantuan PlanEvent');

        $chat = SupportChat::create([
            'user_id' => $user->id,
            'status' => 'open',
            'subject' => $subject,
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'support_chat_id' => $chat->id,
            'sender_id' => null,
            'sender_type' => 'bot',
            'message' => "Halo Kak {$user->name}! 👋 Sesi percakapan baru telah dimulai. Ada hal lain yang bisa kami bantu seputar tiket atau akun PlanEvent?",
            'is_read' => true,
        ]);

        return response()->json([
            'status' => 'success',
            'chat_id' => $chat->id,
        ]);
    }

    /**
     * Close a chat session from participant side.
     */
    public function closeChatSession(int|string $id): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $chat = SupportChat::where('user_id', $user->id)->findOrFail($id);
        $chat->update(['status' => 'closed']);

        return response()->json(['status' => 'success']);
    }

    /**
     * Admin CS Center: List support chats.
     */
    public function adminIndex(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');

        $query = SupportChat::with(['user', 'latestMessage.sender', 'assignedAgent'])->latest('last_message_at');

        if ($status === 'open') {
            $query->where('status', 'open')->whereHas('messages', function ($q) {
                $q->where('sender_type', 'user');
            });
        } elseif ($status === 'answered') {
            $query->where('status', 'answered');
        } elseif ($status === 'closed') {
            $query->where('status', 'closed');
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        $chats = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => SupportChat::count(),
            'open' => SupportChat::where('status', 'open')->whereHas('messages', function ($q) {
                $q->where('sender_type', 'user');
            })->count(),
            'answered' => SupportChat::where('status', 'answered')->count(),
            'closed' => SupportChat::where('status', 'closed')->count(),
        ];

        return view('admin.support.index', compact('chats', 'counts', 'status', 'search'));
    }

    /**
     * Admin CS Center: Detail chat conversation.
     */
    public function adminShow(int|string $id): View
    {
        $chat = SupportChat::with(['user', 'messages.sender', 'assignedAgent'])->findOrFail($id);

        // Mark user messages as read
        $chat->messages()->where('sender_type', 'user')->update(['is_read' => true]);

        return view('admin.support.show', compact('chat'));
    }

    /**
     * Admin CS: Reply to user chat.
     */
    public function adminReply(Request $request, int|string $id): RedirectResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $chat = SupportChat::with('user')->findOrFail($id);
        $agent = Auth::user();

        SupportMessage::create([
            'support_chat_id' => $chat->id,
            'sender_id' => $agent->id,
            'sender_type' => 'agent',
            'message' => $request->message,
            'is_read' => false,
        ]);

        $chat->update([
            'status' => 'answered',
            'assigned_to' => $agent->id,
            'last_message_at' => now(),
        ]);

        AdminActivityLog::record(
            action: 'reply_support_chat',
            description: "Admin {$agent->name} membalas pesan live chat support dari {$chat->user->name}.",
            target: $chat
        );

        return back()->with('success', 'Balasan berhasil dikirimkan ke pemohon.');
    }
}
