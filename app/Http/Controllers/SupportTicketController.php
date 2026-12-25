<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\SupportChat;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    // ==========================================
    // ADMIN CS METHODS
    // ==========================================

    /**
     * Display listing of tickets for Admin CS.
     */
    public function adminIndex(Request $request): View
    {
        $status = $request->query('status', 'all');
        $category = $request->query('category', 'all');
        $search = $request->query('search', '');

        $query = SupportTicket::with(['user', 'assignedTo', 'latestMessage.sender'])
            ->latest('updated_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $tickets = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => SupportTicket::count(),
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved' => SupportTicket::where('status', 'resolved')->count(),
            'closed' => SupportTicket::where('status', 'closed')->count(),
        ];

        $csAdmins = User::whereIn('role', ['admin', 'superadmin'])->get(['id', 'name', 'email', 'role']);

        return view('admin.support.tickets.index', compact('tickets', 'counts', 'status', 'category', 'search', 'csAdmins'));
    }

    /**
     * Show ticket details & message thread for Admin CS.
     */
    public function adminShow(int $id): View
    {
        $ticket = SupportTicket::with([
            'user',
            'supportChat',
            'createdByAdmin',
            'assignedTo',
            'messages.sender',
        ])->findOrFail($id);

        $csAdmins = User::whereIn('role', ['admin', 'superadmin'])->get(['id', 'name', 'email', 'role']);

        // Check if there are password change logs for this user
        $passwordLogs = AdminActivityLog::where('target_type', User::class)
            ->where('target_id', $ticket->user_id)
            ->where('action', 'change_user_password')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.support.tickets.show', compact('ticket', 'csAdmins', 'passwordLogs'));
    }

    /**
     * Send Admin reply or internal note into the ticket.
     */
    public function adminReply(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'is_internal_note' => ['nullable', 'boolean'],
        ]);

        $admin = Auth::user();
        $isInternal = (bool) $request->boolean('is_internal_note');

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'sender_role' => 'admin',
            'message' => $request->input('message'),
            'is_internal_note' => $isInternal,
        ]);

        // If it's a message to the user and ticket was open, mark as in_progress
        if (! $isInternal && $ticket->status === 'open') {
            $ticket->status = 'in_progress';
        }

        // If ticket didn't have an assigned agent, assign to current replying admin
        if (! $ticket->assigned_to_id) {
            $ticket->assigned_to_id = $admin->id;
        }

        $ticket->last_replied_at = now();
        $ticket->save();

        AdminActivityLog::record(
            action: 'reply_support_ticket',
            description: "Admin {$admin->name} membalas tiket #{$ticket->ticket_number}".($isInternal ? ' (Catatan Internal)' : ''),
            target: $ticket
        );

        return redirect()->route('admin.cs.tickets.show', $ticket->id)
            ->with('success', $isInternal ? 'Catatan internal berhasil disimpan.' : 'Tanggapan tiket berhasil dikirim ke pengguna.');
    }

    /**
     * Update ticket assignment or status (e.g. In Progress, Resolved, Closed).
     */
    public function adminUpdateStatus(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
            'resolution_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $admin = Auth::user();
        $oldStatus = $ticket->status;
        $oldAssigned = $ticket->assigned_to_id;

        $ticket->status = $request->input('status');
        $ticket->assigned_to_id = $request->input('assigned_to_id');

        if ($request->filled('resolution_notes')) {
            $ticket->resolution_notes = $request->input('resolution_notes');
        }

        if ($request->input('status') === 'resolved' && $oldStatus !== 'resolved') {
            $ticket->resolved_at = now();
        }

        $ticket->save();

        // Log if reassigned or status changed
        $assignedName = $ticket->assignedTo ? $ticket->assignedTo->name : 'Belum Ditugaskan';
        AdminActivityLog::record(
            action: 'update_support_ticket',
            description: "Admin {$admin->name} mengubah tiket #{$ticket->ticket_number}: Status={$ticket->status_label}, Ditugaskan ke={$assignedName}",
            target: $ticket
        );

        return redirect()->route('admin.cs.tickets.show', $ticket->id)
            ->with('success', 'Status dan penugasan tiket berhasil diperbarui.');
    }

    /**
     * Escalate an existing live support chat into an official ticket.
     */
    public function adminEscalateFromChat(Request $request, int $chatId): RedirectResponse
    {
        $chat = SupportChat::with(['user', 'messages'])->findOrFail($chatId);

        $request->validate([
            'category' => ['required', 'string', 'in:lupa_password,tiket_qr,verifikasi_organizer,pembayaran_refund,kendala_akun,general'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
        ]);

        $admin = Auth::user();
        $ticketNumber = 'TKT-'.date('Ymd').'-'.strtoupper(Str::random(5));

        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $chat->user_id,
            'support_chat_id' => $chat->id,
            'created_by_admin_id' => $admin->id,
            'assigned_to_id' => $request->input('assigned_to_id', $admin->id),
            'category' => $request->input('category'),
            'priority' => $request->input('priority'),
            'status' => 'in_progress',
            'subject' => $request->input('subject'),
            'description' => $request->input('description'),
            'last_replied_at' => now(),
        ]);

        // Add initial system message with context from live chat
        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'sender_role' => 'admin',
            'message' => "🎫 **Tiket Eskalasi Resmi Dibuat dari Sesi Chat:**\n\n{$request->input('description')}\n\n*Tim CS kami sedang menangani aduan ini secara intensif.*",
            'is_internal_note' => false,
        ]);

        AdminActivityLog::record(
            action: 'escalate_chat_to_ticket',
            description: "Admin {$admin->name} mengeskalasi chat pengguna {$chat->user->name} menjadi Tiket #{$ticketNumber} ({$ticket->category_label})",
            target: $ticket
        );

        return redirect()->route('admin.cs.tickets.show', $ticket->id)
            ->with('success', "Aduan berhasil dieskalasi menjadi Tiket #{$ticketNumber}. Tim CS dapat segera menindaklanjuti.");
    }

    /**
     * Admin CS resets/changes a user's password directly from the ticket view.
     * Logged to AdminActivityLog and visible to SuperAdmin.
     */
    public function adminChangeUserPassword(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::with('user')->findOrFail($id);

        $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'max:100'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $admin = Auth::user();
        $targetUser = $ticket->user;

        if (! $targetUser) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        // 1. Update user password
        $targetUser->update([
            'password' => Hash::make($request->input('new_password')),
        ]);

        // 2. Record full audit log for SuperAdmin audit trail
        AdminActivityLog::record(
            action: 'change_user_password',
            description: "Admin CS {$admin->name} mengubah kata sandi untuk pengguna {$targetUser->name} ({$targetUser->email}). Tiket Terkait: #{$ticket->ticket_number}. Alasan: {$request->input('reason')}",
            target: $targetUser
        );

        // 3. Post notification update message into ticket timeline
        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'sender_role' => 'admin',
            'message' => "🔐 **Pemberitahuan Reset Kata Sandi:**\n\nKata sandi akun Anda telah berhasil diperbarui oleh Tim CS {$admin->name}.\n\nSilakan coba login menggunakan kata sandi baru yang telah disepakati atau hubungi CS jika membutuhkan panduan login tambahan.\n\n*(Catatan Keamanan: Tindakan reset kata sandi ini dicatat dalam sistem audit log resmi PlanEvent)*",
            'is_internal_note' => false,
        ]);

        // Auto mark as in_progress or resolved if requested
        if ($ticket->status === 'open') {
            $ticket->status = 'in_progress';
            $ticket->save();
        }

        return redirect()->route('admin.cs.tickets.show', $ticket->id)
            ->with('success', "Kata sandi untuk pengguna {$targetUser->name} berhasil diubah dan dicatat ke dalam audit log SuperAdmin.");
    }

    // ==========================================
    // PARTICIPANT / USER METHODS
    // ==========================================

    /**
     * Display listing of tickets for Participant.
     */
    public function userIndex(Request $request): View
    {
        $user = Auth::user();

        $tickets = SupportTicket::with(['assignedTo', 'latestMessage'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->paginate(10);

        return view('participant.tickets.index', compact('tickets'));
    }

    /**
     * Display ticket message thread for Participant.
     */
    public function userShow(int $id): View
    {
        $user = Auth::user();

        $ticket = SupportTicket::with([
            'assignedTo',
            'messages' => function ($q) {
                // Users cannot see internal notes
                $q->where('is_internal_note', false)->oldest();
            },
            'messages.sender',
        ])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('participant.tickets.show', compact('ticket'));
    }

    /**
     * Participant sends a reply message to the ticket.
     */
    public function userReply(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();

        $ticket = SupportTicket::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'sender_role' => 'user',
            'message' => $request->input('message'),
            'is_internal_note' => false,
        ]);

        // If ticket was resolved or closed, user replying re-opens it to open or in_progress
        if (in_array($ticket->status, ['resolved', 'closed'], true)) {
            $ticket->status = 'open';
        }

        $ticket->last_replied_at = now();
        $ticket->save();

        return redirect()->route('participant.tickets.show', $ticket->id)
            ->with('success', 'Balasan Anda berhasil dikirim ke tim CS Support.');
    }

    /**
     * Create ticket form for participant.
     */
    public function userCreate(): View
    {
        return view('participant.tickets.create');
    }

    /**
     * Store new participant ticket.
     */
    public function userStore(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'category' => ['required', 'string', 'in:lupa_password,tiket_qr,verifikasi_organizer,pembayaran_refund,kendala_akun,general'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['nullable', 'in:low,medium,high,urgent'],
        ]);

        $ticketNumber = 'TKT-'.date('Ymd').'-'.strtoupper(Str::random(5));

        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $user->id,
            'category' => $request->input('category'),
            'priority' => $request->input('priority', 'medium'),
            'status' => 'open',
            'subject' => $request->input('subject'),
            'description' => $request->input('description'),
            'last_replied_at' => now(),
        ]);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'sender_role' => 'user',
            'message' => $request->input('description'),
            'is_internal_note' => false,
        ]);

        return redirect()->route('participant.tickets.show', $ticket->id)
            ->with('success', "Tiket aduan #{$ticketNumber} berhasil dibuat. Tim CS kami akan segera merespons.");
    }

    /**
     * Submit an account recovery complaint ticket from Login / Forgot Password Help modal.
     */
    public function guestAccountRecoveryTicket(Request $request)
    {
        $request->validate([
            'account_email' => ['required', 'email', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'full_name' => ['required', 'string', 'max:255'],
            'last_event_name' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        $matchedUser = User::where('email', $request->input('account_email'))->first();
        $ticketNumber = SupportTicket::generateTicketNumber();

        $formattedDescription = "=== PERMINTAAN PEMULIHAN AKUN (FORM BANTUAN LOGIN) ===\n"
            .'📧 Email Akun Bermasalah: '.$request->input('account_email')."\n"
            .'📬 Email Kontak Aktif: '.$request->input('contact_email')."\n"
            .'📱 WhatsApp / Telepon: '.$request->input('phone')."\n\n"
            ."=== BUKTI VERIFIKASI KEPEMILIKAN AKUN ===\n"
            .'👤 Nama Lengkap Terdaftar: '.$request->input('full_name')."\n"
            .'🎪 Event Terakhir Diikuti / Dibuat: '.($request->input('last_event_name') ?: 'Tidak ingat / Belum ada')."\n"
            ."📝 Deskripsi Kendala & Bukti Pendukung:\n".$request->input('description')."\n\n"
            .($matchedUser
                ? "✅ Akun DITEMUKAN di database (User ID: {$matchedUser->id}, Role: {$matchedUser->role}). Tim CS dapat melakukan reset password langsung dari tiket ini setelah memeriksa data pemohon."
                : '⚠️ Email akun belum ditemukan di database. Mohon hubungi pemohon via kontak WhatsApp / Email baru di atas untuk konfirmasi alamat email yang benar.');

        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $matchedUser?->id,
            'category' => 'lupa_password',
            'priority' => 'high',
            'status' => 'open',
            'subject' => 'Pemulihan Akun: '.$request->input('account_email'),
            'description' => $formattedDescription,
            'last_replied_at' => now(),
        ]);

        SupportTicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $matchedUser?->id,
            'sender_role' => 'user',
            'message' => $formattedDescription,
            'is_internal_note' => false,
        ]);

        if ($matchedUser) {
            AdminActivityLog::record(
                action: 'guest_account_recovery_ticket',
                description: "Pengajuan tiket pemulihan akun #{$ticketNumber} untuk email {$request->input('account_email')} (Kontak: {$request->input('contact_email')} / {$request->input('phone')})",
                target: $ticket,
                actor: $matchedUser
            );
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'ticket_number' => $ticketNumber,
                'message' => "Tiket aduan pemulihan akun #{$ticketNumber} berhasil diajukan. Tim CS Support kami akan segera memverifikasi bukti kepemilikan Anda dan menghubungi via WhatsApp/Email aktif.",
            ]);
        }

        return redirect()->back()
            ->with('success_recovery', "Tiket pemulihan akun #{$ticketNumber} berhasil diajukan. Tim CS Support kami akan memverifikasi data kepemilikan akun Anda secepatnya.");
    }
}
