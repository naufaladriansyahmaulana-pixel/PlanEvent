<?php

namespace App\Http\Controllers;

use App\Models\EmailOtp;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventFeedback;
use App\Models\EventPass;
use App\Models\OrganizerRequests;
use App\Models\Registration;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\EventReminderService;
use App\Services\MidtransService;
use App\Services\PHPMailerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    /**
     * Show Participant Dashboard (Home)
     */
    public function dashboard(): View|RedirectResponse
    {
        $user = Auth::user();

        // Automatically redirect admins and organizers to their dedicated workspace
        if ($user && $user->isStaffAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user && $user->isOrganizer()) {
            return redirect()->route('organizer.dashboard');
        }

        if ($user) {
            app(EventReminderService::class)->syncForUser($user);
        }

        // Recommended events
        $recommendedEvents = Event::whereIn('status', ['published', 'ongoing'])
            ->with('category')
            ->take(3)
            ->get();

        // User's next registered event
        $nextRegistration = Registration::where('participant_id', $user->id)
            ->with(['event.category', 'eventPass'])
            ->latest('registered_at')
            ->first();

        // Categories list
        $categories = EventCategory::all();

        return view('participant.dashboard', compact('user', 'recommendedEvents', 'nextRegistration', 'categories'));
    }

    /**
     * Discover Events Page
     */
    public function discover(Request $request): View
    {
        $query = Event::whereIn('status', ['published', 'ongoing'])->with('category');

        // Search query filter
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Price filter
        if ($request->filled('price')) {
            if ($request->price === 'free') {
                $query->where('price', 0);
            } elseif ($request->price === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        $events = $query->paginate(6)->withQueryString();
        $categories = EventCategory::all();

        return view('participant.discover', compact('events', 'categories'));
    }

    /**
     * Show Event Details
     */
    public function showEvent(int $id): View|RedirectResponse
    {
        if (! Auth::check()) {
            session()->put('url.intended', url()->current());

            return redirect()->route('login')
                ->with('info', 'Silakan masuk atau buat akun terlebih dahulu untuk melihat dan mengikuti event ini.');
        }

        $event = Event::with(['category', 'tickets'])->findOrFail($id);

        $isRegistered = Registration::where('event_id', $id)
            ->where('participant_id', Auth::id())
            ->exists();

        return view('participant.event-detail', compact('event', 'isRegistered'));
    }

    /**
     * Show Event Registration / Checkout Form
     * Show Event Registration & Payment Form
     */
    public function showRegisterForm(int $id, MidtransService $midtransService): View|RedirectResponse
    {
        $event = Event::with(['category', 'tickets'])->findOrFail($id);

        if ($event->isCompleted()) {
            return redirect()->route('participant.event-detail', $event->id)
                ->with('error', 'Event "'.$event->name.'" telah selesai diselenggarakan dan pendaftaran sudah ditutup.');
        }

        if ($event->isSoldOut()) {
            return redirect()->route('participant.event-detail', $event->id)
                ->with('error', 'Mohon maaf, kuota pendaftaran untuk event "'.$event->name.'" telah penuh.');
        }

        // Check if already registered
        $existingRegistration = Registration::where('event_id', $id)
            ->where('participant_id', Auth::id())
            ->first();

        if ($existingRegistration && in_array($existingRegistration->status, ['confirmed'])) {
            return redirect()->route('participant.registration-confirmation', $existingRegistration->id)
                ->with('info', 'Anda sudah terdaftar untuk event ini!');
        }

        $user = Auth::user();
        $clientKey = $midtransService->getClientKey();
        $snapJsUrl = $midtransService->getSnapJsUrl();

        return view('participant.event-register', compact('event', 'user', 'clientKey', 'snapJsUrl'));
    }

    /**
     * Process Event Registration & Ticket Issuance (Direct for Free, or Midtrans Token for Paid)
     */
    public function processRegister(Request $request, int $id, MidtransService $midtransService): JsonResponse|RedirectResponse
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if ($event->isCompleted()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event "'.$event->name.'" telah selesai diselenggarakan dan pendaftaran sudah ditutup.',
                ], 422);
            }

            return redirect()->route('participant.event-detail', $event->id)
                ->with('error', 'Event ini telah selesai diselenggarakan.');
        }

        if ($event->isSoldOut()) {
            $existingReg = Registration::where('event_id', $event->id)->where('participant_id', $user->id)->first();
            if (! $existingReg || $existingReg->status !== 'confirmed') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Mohon maaf, kuota tiket pendaftaran untuk event "'.$event->name.'" telah penuh.',
                    ], 422);
                }

                return back()->withErrors(['quota' => 'Mohon maaf, kuota tiket pendaftaran untuk event ini telah penuh.']);
            }
        }

        $request->validate([
            'ticket_id' => ['nullable', 'integer'],
            'phone' => ['nullable', 'string', 'max:20'],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan pendaftaran.',
        ]);

        $ticketId = $request->input('ticket_id');
        $ticket = null;
        if ($ticketId) {
            $ticket = $event->tickets()->find($ticketId);
        }
        if (! $ticket) {
            $ticket = $event->tickets()->first();
        }

        if ($ticket && $ticket->isSoldOut()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mohon maaf, kuota untuk jenis tiket "'.$ticket->name.'" telah penuh.',
                ], 422);
            }

            return back()->withErrors(['ticket_id' => 'Mohon maaf, kuota untuk jenis tiket "'.$ticket->name.'" telah penuh.']);
        }

        $price = $ticket ? (float) $ticket->price : (float) $event->price;
        $ticketName = $ticket ? $ticket->name : 'Tiket Masuk (Reguler)';

        // If ticket is FREE (price <= 0) or Simulated Payment, register directly
        if ($price <= 0 || $request->boolean('simulate')) {
            $orderId = 'TIKET-EVT'.$event->id.'-U'.$user->id.'-'.date('YmdHis');
            $registration = Registration::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'participant_id' => $user->id,
                ],
                [
                    'event_ticket_id' => $ticket?->id,
                    'ticket_name' => $ticketName,
                    'order_id' => $orderId,
                    'status' => 'confirmed',
                    'amount' => $price,
                    'payment_status' => $price <= 0 ? 'free' : 'settlement',
                    'payment_type' => $price <= 0 ? 'free' : 'simulated_qris',
                    'paid_at' => now(),
                    'registered_at' => now(),
                ]
            );

            // Generate Event Pass
            $dateCode = $event->event_date ? $event->event_date->format('ymd') : now()->format('ymd');
            $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);

            EventPass::firstOrCreate(
                ['registration_id' => $registration->id],
                [
                    'pass_code' => $passCode,
                    'qr_token' => (string) Str::uuid(),
                    'issued_at' => now(),
                ]
            );

            // Notify user
            UserNotification::firstOrCreate([
                'user_id' => $registration->participant_id,
                'title' => 'Pembayaran Tiket Berhasil! 🎟️',
                'action_url' => route('participant.digital-ticket', $registration->id),
            ], [
                'type' => 'ticket_purchased',
                'message' => 'Tiket digital Anda ('.$ticketName.') untuk event "'.$event->name.'" telah terbit dan siap digunakan.'.($price > 0 ? ' (Simulasi QRIS)' : ''),
                'action_text' => 'Lihat Tiket Digital',
                'icon_type' => 'ticket',
                'is_read' => false,
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'is_free' => $price <= 0,
                    'simulated' => true,
                    'redirect_url' => route('participant.registration-confirmation', $registration->id),
                ]);
            }

            return redirect()->route('participant.registration-confirmation', $registration->id)
                ->with('success', ($price > 0 ? 'Pembayaran berhasil via Simulasi QRIS! ' : 'Registrasi berhasil! ').'Tiket digital Anda untuk '.$event->name.' sudah siap.');
        }

        // For Paid Ticket: Create Midtrans Snap Transaction
        $orderId = 'TIKET-EVT'.$event->id.'-U'.$user->id.'-'.date('YmdHis');

        $registration = Registration::updateOrCreate(
            [
                'event_id' => $event->id,
                'participant_id' => $user->id,
            ],
            [
                'event_ticket_id' => $ticket?->id,
                'ticket_name' => $ticketName,
                'order_id' => $orderId,
                'amount' => $price,
                'payment_status' => 'pending',
                'status' => 'pending',
                'registered_at' => now(),
            ]
        );

        // Auto-generate Event Pass (Barcode & QR) so participant and organizer stay 100% in sync
        $dateCode = $event->event_date ? $event->event_date->format('ymd') : now()->format('ymd');
        $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);
        EventPass::firstOrCreate(
            ['registration_id' => $registration->id],
            [
                'pass_code' => $passCode,
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]
        );

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round($price),
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $request->input('phone') ?? ($user->phone ?? '08123456789'),
            ],
            'item_details' => [
                [
                    'id' => 'TIKET-'.($ticket ? $ticket->id : $event->id),
                    'price' => (int) round($price),
                    'quantity' => 1,
                    'name' => Str::limit($ticketName.' - '.$event->name, 45),
                ],
            ],
            'callbacks' => [
                'finish' => route('participant.event-ticket.finish'),
            ],
        ];

        try {
            $snapResult = $midtransService->createSnapTransaction($params);

            $registration->update([
                'snap_token' => $snapResult['token'],
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'is_free' => false,
                    'token' => $snapResult['token'],
                    'redirect_url' => $snapResult['redirect_url'],
                    'simulated' => $snapResult['simulated'],
                    'order_id' => $orderId,
                    'finish_url' => route('participant.event-ticket.finish').'?order_id='.$orderId,
                ]);
            }

            return view('participant.event-register-midtrans', [
                'event' => $event,
                'user' => $user,
                'registration' => $registration,
                'snapToken' => $snapResult['token'],
                'clientKey' => $midtransService->getClientKey(),
                'snapJsUrl' => $midtransService->getSnapJsUrl(),
                'orderId' => $orderId,
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket Midtrans Checkout Error: '.$e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat sesi pembayaran Midtrans: '.$e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['payment' => 'Gagal menghubungi gerbang pembayaran Midtrans: '.$e->getMessage()]);
        }
    }

    /**
     * Instant QRIS / Payment Simulation for Local & Demo testing without real scan.
     */
    public function simulateTicketPayment(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if ($event->isCompleted()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event "'.$event->name.'" telah selesai diselenggarakan dan pendaftaran sudah ditutup.',
                ], 422);
            }

            return redirect()->route('participant.event-detail', $event->id)
                ->with('error', 'Event ini telah selesai diselenggarakan.');
        }

        if ($event->isSoldOut()) {
            $existingReg = Registration::where('event_id', $event->id)->where('participant_id', $user->id)->first();
            if (! $existingReg || $existingReg->status !== 'confirmed') {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Mohon maaf, kuota tiket pendaftaran untuk event "'.$event->name.'" telah penuh.',
                    ], 422);
                }

                return back()->withErrors(['quota' => 'Mohon maaf, kuota tiket pendaftaran untuk event ini telah penuh.']);
            }
        }

        $ticketId = $request->input('ticket_id');
        $ticket = null;
        if ($ticketId) {
            $ticket = $event->tickets()->find($ticketId);
        }
        if (! $ticket) {
            $ticket = $event->tickets()->first();
        }

        if ($ticket && $ticket->isSoldOut()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mohon maaf, kuota untuk jenis tiket "'.$ticket->name.'" telah penuh.',
                ], 422);
            }

            return back()->withErrors(['ticket_id' => 'Mohon maaf, kuota untuk jenis tiket "'.$ticket->name.'" telah penuh.']);
        }

        $price = $ticket ? (float) $ticket->price : (float) $event->price;
        $ticketName = $ticket ? $ticket->name : 'Tiket Masuk (Reguler)';
        $orderId = 'TIKET-SIM-EVT'.$event->id.'-U'.$user->id.'-'.date('YmdHis');

        $registration = Registration::updateOrCreate(
            [
                'event_id' => $event->id,
                'participant_id' => $user->id,
            ],
            [
                'event_ticket_id' => $ticket?->id,
                'ticket_name' => $ticketName,
                'order_id' => $orderId,
                'status' => 'confirmed',
                'amount' => $price,
                'payment_status' => 'settlement',
                'payment_type' => 'simulated_qris',
                'paid_at' => now(),
                'registered_at' => now(),
            ]
        );

        // Generate Event Pass if not exists
        $dateCode = $event->event_date ? $event->event_date->format('ymd') : now()->format('ymd');
        $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);

        EventPass::firstOrCreate(
            ['registration_id' => $registration->id],
            [
                'pass_code' => $passCode,
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]
        );

        // Notify user
        UserNotification::firstOrCreate([
            'user_id' => $registration->participant_id,
            'title' => 'Pembayaran Tiket Berhasil! 🎟️',
            'action_url' => route('participant.digital-ticket', $registration->id),
        ], [
            'type' => 'ticket_purchased',
            'message' => 'Tiket digital Anda untuk event "'.$event->name.'" telah aktif dan siap digunakan (Simulasi Pembayaran QRIS).',
            'action_text' => 'Lihat Tiket Digital',
            'icon_type' => 'ticket',
            'is_read' => false,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'simulated' => true,
                'redirect_url' => route('participant.registration-confirmation', $registration->id),
            ]);
        }

        return redirect()->route('participant.registration-confirmation', $registration->id)
            ->with('success', 'Pembayaran QRIS berhasil disimulasikan! Tiket digital resmi Anda untuk '.$event->name.' telah diterbitkan.');
    }

    /**
     * Handle Successful Payment Return from Midtrans for Event Ticket
     */
    public function finishTicketPayment(Request $request): RedirectResponse
    {
        $orderId = (string) ($request->query('order_id') ?? $request->input('order_id'));

        if (! $orderId) {
            return redirect()->route('participant.discover')->with('error', 'Order ID tidak ditemukan.');
        }

        $registration = Registration::with('event')->where('order_id', $orderId)->first();

        if (! $registration) {
            return redirect()->route('participant.discover')->with('error', 'Data registrasi tidak ditemukan.');
        }

        // Mark registration as confirmed
        $registration->update([
            'status' => 'confirmed',
            'payment_status' => 'settlement',
            'paid_at' => now(),
        ]);

        // Generate Event Pass if not exists
        $event = $registration->event;
        $dateCode = $event && $event->event_date ? $event->event_date->format('ymd') : now()->format('ymd');
        $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);

        EventPass::firstOrCreate(
            ['registration_id' => $registration->id],
            [
                'pass_code' => $passCode,
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]
        );

        // Notify user
        UserNotification::firstOrCreate([
            'user_id' => $registration->participant_id,
            'title' => 'Pembayaran Tiket Berhasil! 🎟️',
            'action_url' => route('participant.digital-ticket', $registration->id),
        ], [
            'type' => 'ticket_purchased',
            'message' => 'Tiket digital Anda untuk event "'.$event->name.'" telah terbit dan siap digunakan.',
            'action_text' => 'Lihat Tiket Digital',
            'icon_type' => 'ticket',
            'is_read' => false,
        ]);

        return redirect()->route('participant.registration-confirmation', $registration->id)
            ->with('success', 'Pembayaran berhasil! Tiket digital resmi Anda telah diterbitkan.');
    }

    /**
     * My Events Page
     */
    public function myEvents(): View
    {
        if (Auth::check()) {
            app(EventReminderService::class)->syncForUser(Auth::user());
        }

        $registrations = Registration::where('participant_id', Auth::id())
            ->with(['event.category', 'eventPass', 'participant', 'feedback'])
            ->get()
            ->sortBy(function ($reg) {
                return $reg->event?->event_date?->timestamp ?? 0;
            })
            ->values();

        // Ensure all registrations have eventPass and confirmed status for valid checkin
        foreach ($registrations as $reg) {
            if ($reg->status === 'pending') {
                $reg->update([
                    'status' => 'confirmed',
                    'payment_status' => 'settlement',
                    'paid_at' => $reg->paid_at ?? now(),
                ]);
            }

            if (! $reg->eventPass && $reg->event) {
                $dateCode = $reg->event->event_date ? $reg->event->event_date->format('ymd') : now()->format('ymd');
                $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $reg->id, 4, '0', STR_PAD_LEFT);
                $reg->eventPass()->create([
                    'pass_code' => $passCode,
                    'qr_token' => (string) Str::uuid(),
                    'issued_at' => now(),
                ]);
            }
        }
        $registrations->load('eventPass');

        return view('participant.my-events', compact('registrations'));
    }

    /**
     * Digital Ticket Pass View
     */
    public function digitalTicket(int $id): View
    {
        $registration = Registration::with(['event.category', 'eventPass.checkin', 'participant', 'ticket'])
            ->where('participant_id', Auth::id())
            ->where(function ($query) use ($id) {
                $query->where('id', $id)
                    ->orWhere('event_id', $id);
            })
            ->firstOrFail();

        // Auto-confirm pending registration when viewing digital ticket (ensures valid check-in)
        if ($registration->status === 'pending') {
            $registration->update([
                'status' => 'confirmed',
                'payment_status' => 'settlement',
                'paid_at' => $registration->paid_at ?? now(),
            ]);
        }

        // Ensure Event Pass exists
        if (! $registration->eventPass && $registration->event) {
            $dateCode = $registration->event->event_date ? $registration->event->event_date->format('ymd') : now()->format('ymd');
            $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);
            $registration->eventPass()->create([
                'pass_code' => $passCode,
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]);
            $registration->load(['eventPass.checkin', 'ticket']);
        }

        return view('participant.digital-ticket', compact('registration'));
    }

    /**
     * Check Ticket Scan / Check-in Status (for real-time update in participant UI)
     */
    public function ticketStatus(int $id): JsonResponse
    {
        $registration = Registration::with(['eventPass.checkin', 'ticket'])
            ->where('participant_id', Auth::id())
            ->where(function ($query) use ($id) {
                $query->where('id', $id)
                    ->orWhere('event_id', $id);
            })
            ->first();

        if (! $registration) {
            return response()->json(['checked_in' => false], 404);
        }

        $checkin = $registration->eventPass?->checkin;

        return response()->json([
            'checked_in' => $checkin !== null,
            'ticket_name' => $registration->ticket_name ?? ($registration->ticket->name ?? 'Tiket Masuk'),
            'checked_in_at' => $checkin ? $checkin->checked_in_at->translatedFormat('d F Y · H:i:s').' WIB' : null,
            'checked_in_time' => $checkin ? $checkin->checked_in_at->format('H:i') : null,
        ]);
    }

    /**
     * Registration Confirmation View
     */
    public function registrationConfirmation(int $id): View
    {
        $registration = Registration::with(['event.category', 'eventPass', 'participant'])
            ->where('participant_id', Auth::id())
            ->where(function ($query) use ($id) {
                $query->where('id', $id)
                    ->orWhere('event_id', $id);
            })
            ->firstOrFail();

        // Ensure Event Pass exists
        if (! $registration->eventPass && $registration->event) {
            $dateCode = $registration->event->event_date ? $registration->event->event_date->format('ymd') : now()->format('ymd');
            $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);
            $registration->eventPass()->create([
                'pass_code' => $passCode,
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]);
            $registration->load('eventPass');
        }

        return view('participant.registration-confirmation', compact('registration'));
    }

    /**
     * Download Event Calendar (.ics)
     */
    public function downloadCalendar(int $id): Response
    {
        $registration = Registration::with('event')
            ->where('participant_id', Auth::id())
            ->where(function ($query) use ($id) {
                $query->where('id', $id)
                    ->orWhere('event_id', $id);
            })
            ->firstOrFail();

        $event = $registration->event;
        $eventDate = $event->event_date ? $event->event_date->format('Ymd') : date('Ymd');
        $startTime = $event->start_time ? date('His', strtotime($event->start_time)) : '090000';
        $endTime = $event->end_time ? date('His', strtotime($event->end_time)) : '170000';
        $startIso = $eventDate.'T'.$startTime;
        $endIso = $eventDate.'T'.$endTime;

        $ics = "BEGIN:VCALENDAR\r\n"
            ."VERSION:2.0\r\n"
            ."PRODID:-//PlanEvent//EventPass//EN\r\n"
            ."CALSCALE:GREGORIAN\r\n"
            ."METHOD:PUBLISH\r\n"
            ."BEGIN:VEVENT\r\n"
            .'UID:'.md5($registration->id.'-'.$event->id)."@planevent.com\r\n"
            .'DTSTAMP:'.gmdate('Ymd\THis\Z')."\r\n"
            .'DTSTART:'.$startIso."\r\n"
            .'DTEND:'.$endIso."\r\n"
            .'SUMMARY:'.addcslashes($event->name, ',;\\')."\r\n"
            .'DESCRIPTION:'.addcslashes($event->description ?? '', ',;\\')."\r\n"
            .'LOCATION:'.addcslashes($event->location ?? '', ',;\\')."\r\n"
            ."STATUS:CONFIRMED\r\n"
            ."END:VEVENT\r\n"
            ."END:VCALENDAR\r\n";

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.Str::slug($event->name).'.ics"',
        ]);
    }

    /**
     * Notifications Page
     */
    public function notifications(): View
    {
        $user = Auth::user();
        if ($user) {
            app(EventReminderService::class)->syncForUser($user);
        }
        $notifications = collect();

        // 1. Database notifications (User follows, status updates, verified badges, etc.)
        $dbNotifications = UserNotification::where('user_id', $user->id)
            ->latest()
            ->take(30)
            ->get();

        foreach ($dbNotifications as $dbn) {
            $iconColor = match ($dbn->icon_type) {
                'user' => 'bg-indigo-50 text-indigo-600 border border-indigo-100',
                'badge' => 'bg-blue-50 text-blue-600 border border-blue-100',
                'alert' => 'bg-amber-50 text-amber-600 border border-amber-100',
                default => 'bg-emerald-50 text-emerald-600 border border-emerald-100',
            };

            $type = match ($dbn->icon_type) {
                'user' => 'sprout',
                'badge' => 'sparkles',
                default => 'ticket',
            };

            $notifications->push([
                'id' => (string) $dbn->id,
                'db_id' => $dbn->id,
                'unread' => ! $dbn->is_read,
                'type' => $type,
                'iconColor' => $iconColor,
                'title' => $dbn->title,
                'time' => $dbn->created_at ? $dbn->created_at->diffForHumans() : 'Just now',
                'desc' => $dbn->message,
                'actionText' => $dbn->action_text ?: 'Lihat Detail',
                'actionUrl' => $dbn->action_url ?: '#',
                'isStatusModal' => false,
            ]);
        }

        // 2. Real registrations of this user
        $registrations = Registration::where('participant_id', $user->id)
            ->with(['event', 'eventPass'])
            ->latest('registered_at')
            ->get();

        foreach ($registrations as $reg) {
            if ($reg->event) {
                $code = $reg->eventPass->pass_code ?? ('PE-'.($reg->event->event_date ? $reg->event->event_date->format('ymd') : now()->format('ymd')).'-'.str_pad((string) $reg->id, 4, '0', STR_PAD_LEFT));
                $priceStr = $reg->event->price > 0 ? '$'.number_format($reg->event->price, 2) : 'free';

                $notifications->push([
                    'id' => 'reg-'.$reg->id,
                    'unread' => true,
                    'type' => 'ticket',
                    'iconColor' => 'bg-emerald-50 text-emerald-500 border border-emerald-100',
                    'title' => 'You’re registered for '.$reg->event->name,
                    'time' => $reg->registered_at ? $reg->registered_at->diffForHumans() : ($reg->created_at ? $reg->created_at->diffForHumans() : 'Today'),
                    'desc' => 'Your ticket '.$code.' is ready in My Events.',
                    'actionText' => 'View digital ticket',
                    'actionUrl' => route('participant.digital-ticket', $reg->id),
                    'isStatusModal' => false,
                ]);
            }
        }

        // 2. Real organizer request of this user
        $app = OrganizerRequests::where('user_id', $user->id)->latest()->first();
        if ($app) {
            if ($app->status === 'pending') {
                $notifications->push([
                    'id' => 'org-'.$app->id,
                    'unread' => true,
                    'type' => 'clock',
                    'iconColor' => 'bg-indigo-50 text-indigo-500 border border-indigo-100',
                    'title' => 'Your organizer application is under review',
                    'time' => $app->created_at ? $app->created_at->diffForHumans() : 'Recently',
                    'desc' => 'We received your application. You’re still a Participant while our team reviews it.',
                    'actionText' => 'View application status',
                    'actionUrl' => '#',
                    'isStatusModal' => true,
                ]);
            } elseif ($app->status === 'approved') {
                $notifications->push([
                    'id' => 'org-'.$app->id,
                    'unread' => true,
                    'type' => 'ticket',
                    'iconColor' => 'bg-[#FFEAE3] text-[#FF4F17] border border-[#FFD2C4]',
                    'title' => 'Pengajuan Organizer Anda Telah Disetujui! 🎉',
                    'time' => $app->reviewed_at ? $app->reviewed_at->diffForHumans() : 'Recently',
                    'desc' => 'Selamat! Anda kini telah resmi menjadi Organizer. Masuk ke Organizer Workspace untuk mulai membuat dan mengelola event Anda.',
                    'actionText' => 'Beralih ke Organizer Workspace',
                    'actionUrl' => route('organizer.dashboard'),
                    'isStatusModal' => false,
                ]);
            } elseif ($app->status === 'rejected') {
                $notifications->push([
                    'id' => 'org-'.$app->id,
                    'unread' => true,
                    'type' => 'clock',
                    'iconColor' => 'bg-rose-50 text-rose-500 border border-rose-100',
                    'title' => 'Your organizer application needs an update',
                    'time' => $app->reviewed_at ? $app->reviewed_at->diffForHumans() : 'Recently',
                    'desc' => 'You remain a Participant. Review the feedback and resubmit.',
                    'actionText' => 'View feedback & resubmit',
                    'actionUrl' => route('participant.become-organizer'),
                    'isStatusModal' => false,
                ]);
            }
        }

        // 3. Recommended experiences
        $notifications->push([
            'id' => 'rec-1',
            'unread' => false,
            'type' => 'sparkles',
            'iconColor' => 'bg-purple-50 text-purple-500 border border-purple-100',
            'title' => 'More of what you love',
            'time' => 'Recently',
            'desc' => 'New experiences have arrived in Karawang. Take a look at this week’s picks.',
            'actionText' => 'Discover events',
            'actionUrl' => route('participant.discover'),
            'isStatusModal' => false,
        ]);

        // 4. Welcome notification
        $notifications->push([
            'id' => 'welcome-1',
            'unread' => false,
            'type' => 'sprout',
            'iconColor' => 'bg-teal-50 text-teal-600 border border-teal-100',
            'title' => 'Welcome to PlanEvent, '.explode(' ', $user->name)[0],
            'time' => $user->created_at ? $user->created_at->diffForHumans() : 'Recently',
            'desc' => 'Your email is verified. Discover your next experience and meet people who share your curiosity.',
            'actionText' => 'Explore your dashboard',
            'actionUrl' => route('dashboard'),
            'isStatusModal' => false,
        ]);

        return view('participant.notifications', compact('notifications', 'app'));
    }

    /**
     * Profile Page
     */
    public function profile(): View
    {
        $user = Auth::user();
        $existingApplication = OrganizerRequests::where('user_id', $user->id)->latest()->first();

        return view('participant.profile', compact('user', 'existingApplication'));
    }

    /**
     * Become an Organizer Overview / Landing Page
     */
    public function becomeOrganizer(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user && $user->isOrganizer()) {
            return redirect()->route('organizer.dashboard')->with('info', 'Anda sudah terdaftar sebagai Organizer resmi PlanEvent.');
        }

        $existingApplication = OrganizerRequests::where('user_id', $user->id)->latest()->first();

        return view('participant.become-organizer', compact('user', 'existingApplication'));
    }

    /**
     * Become an Organizer Application Form
     */
    public function becomeOrganizerForm(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user && $user->isOrganizer()) {
            return redirect()->route('organizer.dashboard')->with('info', 'Anda sudah terdaftar sebagai Organizer resmi PlanEvent.');
        }

        $existingApplication = OrganizerRequests::where('user_id', $user->id)->latest()->first();

        return view('participant.become-organizer-form', compact('user', 'existingApplication'));
    }

    /**
     * Organizer Application Status View (Pending, Approved, Rejected)
     */
    public function becomeOrganizerStatus(Request $request): View
    {
        $user = Auth::user();
        $application = OrganizerRequests::where('user_id', $user->id)->latest()->first();

        $orgName = 'Studio North';
        $docName = 'studio-north-registration.pdf';

        if ($application) {
            if (preg_match('/Organization:\s*([^|]+)/', $application->reason, $m)) {
                $orgName = trim($m[1]);
            }
            if (preg_match('/Document:\s*([^|]+)/', $application->reason, $m)) {
                $docName = trim($m[1]);
            }
        }

        // Preview capability for testing all 3 designs (?status=pending|approved|rejected)
        $previewStatus = $request->query('status');
        $status = in_array($previewStatus, ['pending', 'approved', 'rejected'], true)
            ? $previewStatus
            : ($application ? $application->status : 'pending');

        $appCode = $application
            ? 'ORG-'.($application->created_at ? $application->created_at->format('Y') : date('Y')).'-'.str_pad((string) $application->id, 4, '0', STR_PAD_LEFT)
            : 'ORG-'.date('Y').'-0148';

        $submittedAt = $application && $application->created_at
            ? $application->created_at->format('F j, Y · g:i A T')
            : 'October 6, 2026 · 2:34 PM PST';

        $reviewedAt = $application && $application->reviewed_at
            ? $application->reviewed_at->format('F j, Y')
            : 'October 9, 2026';

        return view('participant.become-organizer-status', compact(
            'user',
            'application',
            'status',
            'orgName',
            'docName',
            'appCode',
            'submittedAt',
            'reviewedAt',
            'previewStatus'
        ));
    }

    /**
     * Submit Organizer Application
     */
    public function submitOrganizerApplication(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'reason' => ['required', 'string', 'max:2000'],
            'terms' => ['accepted'],
            'verification_documents' => ['required', 'array', 'min:1', 'max:10'],
            'verification_documents.*' => ['required', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png'],
            'verification_document' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png'],
        ], [
            'organization_name.required' => 'Organization Name is required.',
            'full_name.required' => 'Full Name is required.',
            'email.required' => 'Email address is required.',
            'phone.required' => 'Phone number is required.',
            'reason.required' => 'Reason is required.',
            'terms.accepted' => 'You must agree to the Organizer guidelines.',
            'verification_documents.required' => 'Please upload at least one verification document.',
            'verification_documents.min' => 'Please upload at least one verification document.',
            'verification_documents.max' => 'You can upload a maximum of 10 documents.',
            'verification_documents.*.required' => 'Verification document file is required.',
            'verification_documents.*.max' => 'Each document must not exceed 10 MB.',
            'verification_documents.*.mimes' => 'Documents must be PDF, JPG, or PNG files.',
        ]);

        $documentsData = [];
        $docNames = [];

        if ($request->hasFile('verification_documents')) {
            foreach ($request->file('verification_documents') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $path = $file->store('organizer_documents', 'public');
                    $docNames[] = $originalName;
                    $documentsData[] = [
                        'name' => $originalName,
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime' => $file->getMimeType(),
                    ];
                }
            }
        } elseif ($request->hasFile('verification_document')) {
            $file = $request->file('verification_document');
            if ($file->isValid()) {
                $originalName = $file->getClientOriginalName();
                $path = $file->store('organizer_documents', 'public');
                $docNames[] = $originalName;
                $documentsData[] = [
                    'name' => $originalName,
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $docSummary = ! empty($docNames) ? implode(', ', $docNames) : 'registration-document.pdf';

        OrganizerRequests::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'reason' => "Organization: {$request->organization_name} | Phone: {$request->phone} | Document: {$docSummary} | {$request->reason}",
            'documents' => $documentsData,
        ]);

        return redirect()->route('participant.become-organizer.status')
            ->with('success', 'Your application for '.$request->organization_name.' has been submitted and is under review.');
    }

    /**
     * Update Profile Information
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', 'max:100'],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;
        $user->location = $validated['location'] ?? null;
        $user->timezone = $validated['timezone'] ?? null;
        $user->save();

        return redirect()->route('participant.profile')->with('success', 'Perubahan profil berhasil disimpan.');
    }

    /**
     * Update Profile Photo
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ], [
            'photo.required' => 'Silakan pilih foto profil terlebih dahulu.',
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format gambar harus JPG, JPEG, PNG, GIF, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal adalah 5 MB.',
        ]);

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('photo')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        return redirect()->route('participant.profile')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Delete Profile Photo
     */
    public function deletePhoto(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = null;
        $user->save();

        return redirect()->route('participant.profile')->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Request OTP for Email Address Change
     */
    public function requestChangeEmailOtp(Request $request, PHPMailerService $mailerService): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $newEmail = strtolower(trim((string) $request->input('new_email')));

        if (empty($newEmail)) {
            $msg = 'Alamat email baru wajib diisi.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['new_email' => [$msg]]], 422);
            }

            return back()->withErrors(['new_email' => $msg]);
        }

        if (! filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $msg = 'Format alamat email baru tidak valid.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['new_email' => [$msg]]], 422);
            }

            return back()->withErrors(['new_email' => $msg]);
        }

        if ($newEmail === strtolower($user->email)) {
            $msg = 'Alamat email baru tidak boleh sama dengan email akun Anda saat ini.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['new_email' => [$msg]]], 422);
            }

            return back()->withErrors(['new_email' => $msg]);
        }

        // Cek apakah email sudah terdaftar / terpakai oleh akun manapun
        if (User::where('email', $newEmail)->exists()) {
            $msg = 'Alamat email ini sudah terdaftar/terpakai oleh pengguna lain. Silakan gunakan email yang berbeda.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['new_email' => [$msg]]], 422);
            }

            return back()->withErrors(['new_email' => $msg]);
        }

        // Clean up old change_email OTPs for this email
        EmailOtp::where('email', $newEmail)->where('type', 'change_email')->delete();

        // Generate 6-digit OTP
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::create([
            'email' => $newEmail,
            'otp' => $otp,
            'type' => 'change_email',
            'expires_at' => now()->addMinutes(10),
        ]);

        // Send OTP via PHPMailer
        $mailerResult = $mailerService->sendChangeEmailOtp($newEmail, $user->name, $otp);

        if (! $mailerResult['success']) {
            $msg = 'Gagal mengirim kode OTP ke email baru: '.($mailerResult['error'] ?? 'Terjadi kesalahan SMTP.');
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 500);
            }

            return back()->with('error', $msg);
        }

        $successMsg = "Kode OTP telah dikirimkan ke {$newEmail}. Silakan cek kotak masuk atau folder spam Anda.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'new_email' => $newEmail,
            ]);
        }

        return back()->with('success', $successMsg)->with('pending_new_email', $newEmail);
    }

    /**
     * Verify OTP and finalize Email Address Change
     */
    public function verifyChangeEmailOtp(Request $request): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $otp = $request->input('otp');
        if (empty($otp) && $request->has('digits') && is_array($request->input('digits'))) {
            $otp = implode('', $request->input('digits'));
        }
        $otp = preg_replace('/\D/', '', (string) $otp);
        $request->merge(['otp' => $otp]);

        $request->validate([
            'new_email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'new_email.required' => 'Alamat email baru wajib diisi.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $newEmail = strtolower(trim($request->new_email));
        $otpCode = trim($request->otp);

        $otpRecord = EmailOtp::where('email', $newEmail)
            ->where('otp', $otpCode)
            ->where('type', 'change_email')
            ->first();

        if (! $otpRecord || $otpRecord->isExpired()) {
            $msg = 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan minta kode baru.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->withErrors(['otp' => $msg]);
        }

        // Final check uniqueness in case registered in between
        if (User::where('email', $newEmail)->where('id', '!=', $user->id)->exists()) {
            $msg = 'Alamat email ini sudah terdaftar/terpakai oleh pengguna lain. Silakan gunakan email yang berbeda.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['new_email' => [$msg]]], 422);
            }

            return back()->withErrors(['new_email' => $msg]);
        }

        // Update user email and mark as verified
        $user->email = $newEmail;
        $user->email_verified_at = now();
        $user->save();

        // Delete OTP record
        $otpRecord->delete();

        $successMsg = 'Alamat email berhasil diubah menjadi '.$newEmail.' dan status telah terverifikasi.';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'redirect' => route('participant.profile'),
            ]);
        }

        return redirect()->route('participant.profile')->with('success', $successMsg);
    }

    /**
     * Mark all notifications as read for current user.
     */
    public function markAllNotificationsRead(Request $request): JsonResponse
    {
        UserNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Semua notifikasi telah ditandai sudah dibaca.',
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markNotificationRead(int $id, Request $request): JsonResponse
    {
        UserNotification::where('user_id', Auth::id())
            ->where('id', $id)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Redirect participant from shared Event Feedback link to their specific Registration Feedback Form
     */
    public function redirectToEventFeedback(int $eventId): RedirectResponse
    {
        $registration = Registration::where('event_id', $eventId)
            ->where('participant_id', Auth::id())
            ->where('status', 'confirmed')
            ->first();

        if (! $registration) {
            return redirect()->route('participant.event-detail', $eventId)
                ->with('error', 'Hanya peserta terdaftar yang dapat mengisi feedback untuk event ini.');
        }

        return redirect()->route('participant.event-feedback', $registration->id);
    }

    /**
     * Show Feedback & Star Rating Form for Completed Event
     */
    public function showFeedbackForm(int $id): View|RedirectResponse
    {
        $registration = Registration::where('id', $id)
            ->where('participant_id', Auth::id())
            ->with(['event.category', 'event.organizer', 'feedback'])
            ->firstOrFail();

        $event = $registration->event;

        if (! $event || ! $event->isCompleted()) {
            return redirect()->route('participant.my-events')
                ->with('info', 'Feedback dan rating hanya dapat diisi setelah organizer menyelesaikan event.');
        }

        $existingFeedback = $registration->feedback;

        return view('participant.event-feedback', compact('registration', 'event', 'existingFeedback'));
    }

    /**
     * Store or Update Event Feedback & Rating
     */
    public function submitFeedback(Request $request, int $id): RedirectResponse
    {
        $registration = Registration::where('id', $id)
            ->where('participant_id', Auth::id())
            ->with('event')
            ->firstOrFail();

        $event = $registration->event;

        if (! $event || ! $event->isCompleted()) {
            return redirect()->route('participant.my-events')
                ->with('error', 'Event ini belum selesai diselenggarakan.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'event_quality' => ['required', 'string', 'in:Sangat Baik,Baik,Cukup,Kurang'],
            'expectation_match' => ['required', 'string', 'in:Sangat Sesuai,Sesuai,Cukup Sesuai,Kurang Sesuai'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang (1–5) terlebih dahulu.',
            'event_quality.required' => 'Silakan pilih penilaian kelancaran acara.',
            'expectation_match.required' => 'Silakan pilih penilaian kesesuaian acara.',
        ]);

        EventFeedback::updateOrCreate(
            [
                'event_id' => $event->id,
                'participant_id' => Auth::id(),
            ],
            [
                'registration_id' => $registration->id,
                'rating' => (int) $validated['rating'],
                'event_quality' => $validated['event_quality'],
                'expectation_match' => $validated['expectation_match'],
                'notes' => ! empty($validated['notes']) ? trim($validated['notes']) : null,
            ]
        );

        if ($event->hasCertificate()) {
            return redirect()->route('participant.certificate', $registration->id)
                ->with('success', 'Terima kasih atas feedback Anda! E-Sertifikat Anda kini sudah terbuka.');
        }

        return redirect()->route('participant.my-events')
            ->with('success', 'Terima kasih! Feedback & rating Anda berhasil dikirim.');
    }

    /**
     * View / Print E-Certificate (Requires Feedback Submission First!)
     */
    public function viewCertificate(int $id): View|RedirectResponse
    {
        $registration = Registration::where('id', $id)
            ->where('participant_id', Auth::id())
            ->with(['event.category', 'event.organizer', 'participant', 'feedback'])
            ->firstOrFail();

        $event = $registration->event;

        if (! $event || ! $event->hasCertificate()) {
            return redirect()->route('participant.my-events')
                ->with('error', 'Event ini tidak menyediakan E-Sertifikat.');
        }

        if (! $event->isCompleted()) {
            return redirect()->route('participant.my-events')
                ->with('info', 'E-Sertifikat hanya tersedia setelah event selesai dilaksanakan.');
        }

        $hasFeedback = EventFeedback::where('event_id', $event->id)
            ->where('participant_id', Auth::id())
            ->exists();

        if (! $hasFeedback) {
            return redirect()->route('participant.event-feedback', $registration->id)
                ->with('warning', 'Wajib mengisi Feedback & Rating terlebih dahulu sebelum mengklaim E-Sertifikat Anda.');
        }

        $certificateNumber = 'CERT-'.str_pad((string) $event->id, 3, '0', STR_PAD_LEFT).'-'.str_pad((string) $registration->id, 5, '0', STR_PAD_LEFT);
        $template = $event->certificate_template ?: 'classic_campus';

        return view('participant.certificate', compact('registration', 'event', 'certificateNumber', 'template'));
    }
}
