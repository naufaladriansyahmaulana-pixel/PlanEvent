<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Checkin;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventPass;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MobileApiController extends Controller
{
    /**
     * Get list of published events with optional filtering
     */
    public function events(Request $request): JsonResponse
    {
        $query = Event::where('status', 'published')
            ->with(['category', 'organizer'])
            ->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('price')) {
            if ($request->price === 'free') {
                $query->where('price', 0);
            } elseif ($request->price === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        $events = $query->paginate($request->input('per_page', 10));

        return response()->json([
            'status' => 'success',
            'data' => $events->items(),
            'current_page' => $events->currentPage(),
            'last_page' => $events->lastPage(),
            'total' => $events->total(),
        ]);
    }

    /**
     * Get single event detail
     */
    public function eventDetail(int|string $id): JsonResponse
    {
        $event = Event::with(['category', 'organizer', 'schedules' => function ($q) {
            $q->orderBy('start_time', 'asc');
        }])->find($id);

        if (! $event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $event,
        ]);
    }

    /**
     * Get list of event categories
     */
    public function categories(): JsonResponse
    {
        $categories = EventCategory::withCount(['events' => function ($q) {
            $q->where('status', 'published');
        }])->get();

        return response()->json([
            'status' => 'success',
            'data' => $categories,
        ]);
    }

    /**
     * Mobile Authentication Login
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->input('email');
        $user = User::where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email/Username atau password salah.',
            ], 401);
        }

        // Generate simple bearer token
        $token = bin2hex(random_bytes(32));

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'role' => $user->role,
                'avatar_url' => $user->avatar_url,
                'is_organizer' => $user->isOrganizer(),
            ],
        ]);
    }

    /**
     * Mobile User Registration
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'participant',
            'email_verified_at' => now(),
        ]);

        $token = bin2hex(random_bytes(32));

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran akun berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar_url' => $user->avatar_url,
                'is_organizer' => false,
            ],
        ], 201);
    }

    /**
     * Get user tickets with QR codes
     */
    public function myTickets(Request $request): JsonResponse
    {
        $userId = $request->input('user_id');

        if (! $userId) {
            $user = User::first();
            $userId = $user ? $user->id : 1;
        }

        $passes = EventPass::with(['registration.event.category', 'checkin'])
            ->whereHas('registration', function ($q) use ($userId) {
                $q->where('participant_id', $userId);
            })
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $passes->map(function ($pass) {
                return [
                    'id' => $pass->id,
                    'pass_code' => $pass->pass_code,
                    'qr_code_data' => $pass->pass_code,
                    'event_name' => $pass->registration->event->name ?? 'Event',
                    'event_date' => $pass->registration->event->event_date?->format('d M Y, H:i') ?? '-',
                    'location' => $pass->registration->event->location ?? 'Venue',
                    'image' => $pass->registration->event->image ?? null,
                    'status' => $pass->registration->status ?? 'confirmed',
                    'is_checked_in' => (bool) $pass->checkin,
                    'checked_in_at' => $pass->checkin?->checked_in_at?->format('d M Y, H:i') ?? null,
                ];
            }),
        ]);
    }

    /**
     * Organizer Check-in Scanner API
     */
    public function organizerCheckin(Request $request): JsonResponse
    {
        $passCode = trim($request->input('pass_code', ''));

        if (! $passCode) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pass Code atau QR Code tidak terbaca.',
            ], 422);
        }

        $pass = EventPass::with(['registration.participant', 'registration.event', 'checkin'])
            ->where('pass_code', $passCode)
            ->first();

        if (! $pass) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket dengan kode "'.$passCode.'" tidak valid atau tidak terdaftar.',
            ], 404);
        }

        $organizerId = $request->input('organizer_id');
        if ($organizerId && (int) $pass->registration->event->organizer_id !== (int) $organizerId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki akses untuk melakukan check-in pada event ini.',
            ], 403);
        }

        if ($pass->registration->status !== 'confirmed') {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket belum dikonfirmasi (Status: '.$pass->registration->status.').',
            ], 400);
        }

        if ($pass->checkin) {
            return response()->json([
                'status' => 'warning',
                'already_checked_in' => true,
                'message' => 'Peserta '.$pass->registration->participant->name.' SUDAH melakukan check-in pada '.$pass->checkin->checked_in_at->format('H:i, d M Y').'.',
                'participant' => [
                    'name' => $pass->registration->participant->name,
                    'email' => $pass->registration->participant->email,
                ],
                'event' => [
                    'name' => $pass->registration->event->name,
                ],
            ], 200);
        }

        // Record checkin
        $checkin = Checkin::create([
            'event_pass_id' => $pass->id,
            'checked_in_at' => now(),
            'checkin_status' => 'valid',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in berhasil! Selamat datang, '.$pass->registration->participant->name.'.',
            'data' => [
                'participant_name' => $pass->registration->participant->name,
                'participant_email' => $pass->registration->participant->email,
                'event_name' => $pass->registration->event->name,
                'pass_code' => $pass->pass_code,
                'checked_in_at' => $checkin->checked_in_at->format('H:i:s, d M Y'),
            ],
        ]);
    }

    /**
     * Organizer Mobile Stats
     */
    public function organizerStats(Request $request): JsonResponse
    {
        $organizerId = $request->input('organizer_id');
        $query = Event::query();

        if ($organizerId) {
            $query->where('organizer_id', $organizerId);
        }

        $eventIds = (clone $query)->pluck('id');
        $totalEvents = (clone $query)->count();
        $publishedEvents = (clone $query)->where('status', 'published')->count();
        $totalRegistrations = Registration::whereIn('event_id', $eventIds)->count();
        $confirmedRegistrations = Registration::whereIn('event_id', $eventIds)->where('status', 'confirmed')->count();

        $recentEvents = (clone $query)
            ->with(['category', 'registration'])
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_events' => $totalEvents,
                'published_events' => $publishedEvents,
                'total_registrations' => $totalRegistrations,
                'confirmed_registrations' => $confirmedRegistrations,
                'recent_events' => $recentEvents,
            ],
        ]);
    }

    /**
     * AI Assistant Chat Endpoint
     */
    public function aiChat(Request $request): JsonResponse
    {
        $message = trim($request->input('message', ''));

        if (! $message) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesan tidak boleh kosong.',
            ], 422);
        }

        $lowerMsg = strtolower($message);

        // Smart responses based on PlanEvent features
        if (str_contains($lowerMsg, 'check-in') || str_contains($lowerMsg, 'checkin') || str_contains($lowerMsg, 'masuk')) {
            $reply = "Untuk melakukan check-in di hari H event:\n1. Buka menu 'My Tickets' di aplikasi.\n2. Tunjukkan QR Code tiket Anda kepada panitia di pintu masuk.\n3. Panitia akan memindai QR Code Anda menggunakan scanner organizer.";
        } elseif (str_contains($lowerMsg, 'tiket') || str_contains($lowerMsg, 'beli') || str_contains($lowerMsg, 'daftar')) {
            $reply = "Anda dapat mendaftar tiket dengan memilih event yang diinginkan di halaman 'Explore', klik 'Daftar Sekarang', lalu selesaikan instruksi pendaftarannya.";
        } elseif (str_contains($lowerMsg, 'organizer') || str_contains($lowerMsg, 'panitia') || str_contains($lowerMsg, 'buat event')) {
            $reply = 'Sebagai Organizer di PlanEvent, Anda dapat membuat event, mengatur rundown acara, memantau keuangan dan pendaftar, serta melakukan scan QR check-in peserta langsung lewat aplikasi.';
        } else {
            $reply = 'Halo! Saya PlanEvent AI Assistant 🤖. Saya siap membantu Anda seputar informasi event, pendaftaran tiket digital, jadwal kegiatan, dan bantuan teknis. Ada yang bisa saya bantu?';
        }

        return response()->json([
            'status' => 'success',
            'reply' => $reply,
            'timestamp' => now()->format('H:i'),
        ]);
    }
}
