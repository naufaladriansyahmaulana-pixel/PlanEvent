<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\Event;
use App\Models\EventPass;
use App\Models\OrganizerRequests;
use App\Models\Registration;
use App\Models\Task;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VipSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Main Admin Portal Dashboard.
     */
    public function dashboard(): View
    {
        $currentUser = Auth::user();

        $stats = [
            'total_admins' => User::whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier'])->count(),
            'total_organizers' => User::where('role', 'organizer')->count(),
            'total_participants' => User::where('role', 'participant')->count(),
            'pending_organizer_requests' => OrganizerRequests::where('status', 'pending')->count(),
            'pending_event_verifications' => Event::where('status', 'pending_review')->count(),
            'total_events' => Event::count(),
            'total_registrations' => Registration::count(),
            'total_activity_logs' => AdminActivityLog::count(),
        ];

        // Recent activity logs (for superadmin or summary)
        $recentLogs = AdminActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Pending organizer applications
        $pendingRequests = OrganizerRequests::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLogs', 'pendingRequests', 'currentUser'));
    }

    /**
     * List all administrator accounts (Superadmin only).
     */
    public function adminsIndex(Request $request): View
    {
        $search = $request->input('search');
        $roleFilter = $request->input('role');

        $query = User::whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleFilter) {
            $query->where('role', $roleFilter);
        }

        $admins = $query->latest()->paginate(10)->withQueryString();

        return view('admin.staff.index', compact('admins', 'search', 'roleFilter'));
    }

    /**
     * Store a newly created admin (Superadmin only).
     */
    public function adminsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(['superadmin', 'admin_cs', 'admin_verifier'])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'role.required' => 'Tugas/Role admin wajib dipilih.',
            'role.in' => 'Role admin tidak valid.',
        ]);

        $newAdmin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ]);

        AdminActivityLog::record(
            action: 'create_admin',
            description: 'Superadmin '.Auth::user()->name." membuat akun admin baru: {$newAdmin->name} ({$newAdmin->email}) dengan tugas {$newAdmin->role_label}.",
            target: $newAdmin
        );

        return redirect()->route('admin.staff.index')
            ->with('success', "Akun admin {$newAdmin->name} ({$newAdmin->role_label}) berhasil dibuat!");
    }

    /**
     * Update an admin account & duties (Superadmin only).
     */
    public function adminsUpdate(Request $request, int|string $id): RedirectResponse
    {
        $admin = User::whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier'])->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(['superadmin', 'admin_cs', 'admin_verifier'])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi minimal 8 karakter jika ingin diubah.',
            'role.required' => 'Tugas/Role admin wajib dipilih.',
            'role.in' => 'Role admin tidak valid.',
        ]);

        $oldRole = $admin->role_label;
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->role = $validated['role'];

        if (! empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        AdminActivityLog::record(
            action: 'update_admin',
            description: 'Superadmin '.Auth::user()->name." memperbarui data/tugas admin {$admin->name} ({$admin->email}) dari [{$oldRole}] menjadi [{$admin->role_label}].",
            target: $admin
        );

        return redirect()->route('admin.staff.index')
            ->with('success', "Data admin {$admin->name} berhasil diperbarui!");
    }

    /**
     * Force reset an admin's password (Superadmin only).
     */
    public function adminsForcePassword(Request $request, int|string $id): RedirectResponse
    {
        $admin = User::whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier'])->findOrFail($id);

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ], [
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $admin->password = Hash::make($validated['new_password']);
        $admin->save();

        AdminActivityLog::record(
            action: 'force_reset_password',
            description: 'Superadmin '.Auth::user()->name." mereset kata sandi secara paksa untuk admin {$admin->name} ({$admin->email}) [{$admin->role_label}].",
            target: $admin
        );

        return redirect()->route('admin.staff.index')
            ->with('success', "Kata sandi untuk admin {$admin->name} berhasil direset secara paksa!");
    }

    /**
     * Update own admin password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok dengan data akun Anda.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        AdminActivityLog::record(
            action: 'change_own_password',
            description: "Staf {$user->name} ({$user->email}) [{$user->role_label}] memperbarui kata sandi akunnya sendiri.",
            target: $user
        );

        return back()->with('success', 'Kata sandi akun Anda berhasil diperbarui!');
    }

    /**
     * Delete an admin account (Superadmin only).
     */
    public function adminsDestroy(int|string $id): RedirectResponse
    {
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $admin = User::whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier'])->findOrFail($id);
        $adminName = $admin->name;
        $adminEmail = $admin->email;
        $adminRole = $admin->role_label;

        // Safely clear any foreign key references to avoid MySQL constraint errors
        OrganizerRequests::where('reviewed_by', $admin->id)->update(['reviewed_by' => null]);
        OrganizerRequests::where('user_id', $admin->id)->delete();
        Task::where('assigned_to', $admin->id)->delete();
        Registration::where('participant_id', $admin->id)->delete();

        $admin->delete();

        AdminActivityLog::record(
            action: 'delete_admin',
            description: 'Superadmin '.Auth::user()->name." menghapus akun admin: {$adminName} ({$adminEmail}) [{$adminRole}].",
            target: null
        );

        return redirect()->route('admin.staff.index')
            ->with('success', "Akun admin {$adminName} berhasil dihapus.");
    }

    /**
     * Full Activity Logs / Audit Trail (Superadmin only).
     */
    public function activityLogs(Request $request): View
    {
        $search = $request->input('search');
        $adminId = $request->input('admin_id');
        $actionFilter = $request->input('action');

        $query = AdminActivityLog::with('user')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($adminId) {
            $query->where('user_id', $adminId);
        }

        if ($actionFilter) {
            $query->where('action', $actionFilter);
        }

        $logs = $query->paginate(15)->withQueryString();

        $adminUsers = User::whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier'])->get();

        return view('admin.logs.index', compact('logs', 'adminUsers', 'search', 'adminId', 'actionFilter'));
    }

    /**
     * Organizer Verification Center (Superadmin & Admin Verifier).
     */
    public function organizersIndex(Request $request): View
    {
        $status = $request->input('status', 'all');
        $search = $request->input('search');

        $query = OrganizerRequests::with(['user', 'reviewer'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('reason', 'like', "%{$search}%");
        }

        $requests = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => OrganizerRequests::count(),
            'pending' => OrganizerRequests::where('status', 'pending')->count(),
            'approved' => OrganizerRequests::where('status', 'approved')->count(),
            'rejected' => OrganizerRequests::where('status', 'rejected')->count(),
        ];

        return view('admin.organizers.index', compact('requests', 'counts', 'status', 'search'));
    }

    /**
     * Approve an organizer request.
     */
    public function organizerApprove(int|string $id): RedirectResponse
    {
        $req = OrganizerRequests::with('user')->findOrFail($id);

        $req->status = 'approved';
        $req->reviewed_by = Auth::id();
        $req->reviewed_at = now();
        $req->save();

        // Upgrade target user to organizer role
        $targetUser = $req->user;
        if ($targetUser) {
            $targetUser->role = 'organizer';
            $targetUser->save();

            UserNotification::create([
                'user_id' => $targetUser->id,
                'type' => 'success',
                'title' => 'Pengajuan Organizer Disetujui! 🎉',
                'message' => 'Selamat! Pengajuan Anda sebagai Organizer resmi PlanEvent telah disetujui. Klik tombol di bawah untuk beralih ke Organizer Workspace dan mulai membuat event.',
                'action_url' => route('organizer.dashboard'),
                'action_text' => 'Beralih ke Organizer Workspace',
                'icon_type' => 'badge',
                'is_read' => false,
            ]);
        }

        AdminActivityLog::record(
            action: 'approve_organizer',
            description: 'Admin '.Auth::user()->name." menyetujui pengajuan organizer dari {$targetUser->name} ({$targetUser->email}).",
            target: $req
        );

        return back()->with('success', "Permohonan organizer untuk {$targetUser->name} berhasil disetujui!");
    }

    /**
     * Reject an organizer request.
     */
    public function organizerReject(Request $request, int|string $id): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:150'],
            'rejection_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Pilih alasan penolakan permohonan organizer.',
        ]);

        $req = OrganizerRequests::with('user')->findOrFail($id);

        $req->status = 'rejected';
        $req->rejection_reason = $request->rejection_reason;
        $req->rejection_notes = $request->rejection_notes;
        $req->reviewed_by = Auth::id();
        $req->reviewed_at = now();
        $req->save();

        $reasonLabel = $request->rejection_reason;
        if (! empty($request->rejection_notes)) {
            $reasonLabel .= ' (Catatan: '.$request->rejection_notes.')';
        }

        AdminActivityLog::record(
            action: 'reject_organizer',
            description: 'Admin '.Auth::user()->name." menolak pengajuan organizer dari {$req->user->name} ({$req->user->email}). Alasan: {$reasonLabel}",
            target: $req
        );

        return back()->with('success', "Permohonan organizer untuk {$req->user->name} telah ditolak dengan alasan: {$request->rejection_reason}.");
    }

    /**
     * Event Publishing Verification Index (Superadmin & Admin Verifier).
     */
    public function eventsVerificationIndex(Request $request): View
    {
        $status = $request->input('status', 'pending_review');
        $search = $request->input('search');

        $query = Event::with(['organizer', 'category', 'verifier'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('organizer', function ($oq) use ($search) {
                        $oq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $events = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => Event::count(),
            'pending_review' => Event::where('status', 'pending_review')->count(),
            'published' => Event::where('status', 'published')->count(),
            'rejected' => Event::where('status', 'rejected')->count(),
            'draft' => Event::where('status', 'draft')->count(),
        ];

        return view('admin.events.verification', compact('events', 'counts', 'status', 'search'));
    }

    /**
     * Event Publishing Verification Detail (Superadmin & Admin Verifier).
     */
    public function eventsVerificationShow(int|string $id): View
    {
        $event = Event::with(['organizer', 'category', 'verifier', 'schedules'])->findOrFail($id);

        return view('admin.events.verification-show', compact('event'));
    }

    /**
     * Approve event publishing.
     */
    public function eventsVerificationApprove(int|string $id): RedirectResponse
    {
        $event = Event::with('organizer')->findOrFail($id);

        $event->update([
            'status' => 'published',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => null,
            'rejection_notes' => null,
        ]);

        // Send UserNotification to Organizer
        if ($event->organizer) {
            UserNotification::create([
                'user_id' => $event->organizer_id,
                'type' => 'event_approved',
                'title' => 'Event Disetujui & Resmi Tayang! 🎉',
                'message' => "Selamat! Pengajuan penerbitan event \"{$event->name}\" telah disetujui oleh tim verifikator PlanEvent. Tiket dan detail event sekarang dapat diakses publik.",
                'icon_type' => 'check',
                'action_url' => route('organizer.events.show', $event->id),
                'action_text' => 'Kelola Event',
                'is_read' => false,
                'data' => [
                    'event_id' => $event->id,
                    'event_name' => $event->name,
                ],
            ]);

            // Notify followers of organizer
            $followers = $event->organizer->followers ?? [];
            foreach ($followers as $follower) {
                UserNotification::firstOrCreate([
                    'user_id' => $follower->id,
                    'type' => 'event_new',
                    'action_url' => route('participant.event-detail', $event->id),
                ], [
                    'title' => 'Event Baru dari '.$event->organizer->name.'! 🎪',
                    'message' => "{$event->organizer->name} baru saja merilis event baru: \"{$event->name}\". Lihat detail dan amankan tiket Anda sekarang!",
                    'icon_type' => 'ticket',
                    'action_text' => 'Lihat Event',
                    'is_read' => false,
                    'data' => [
                        'event_id' => $event->id,
                        'organizer_id' => $event->organizer_id,
                        'organizer_name' => $event->organizer->name,
                    ],
                ]);
            }
        }

        AdminActivityLog::record(
            action: 'approve_event',
            description: 'Admin '.Auth::user()->name." menyetujui penerbitan event \"{$event->name}\" milik {$event->organizer?->name}.",
            target: $event
        );

        return back()->with('success', "Event \"{$event->name}\" berhasil disetujui dan kini telah dipublikasikan ke publik!");
    }

    /**
     * Reject event publishing with dropdown template & optional notes.
     */
    public function eventsVerificationReject(Request $request, int|string $id): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:191'],
            'rejection_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Pilih template alasan penolakan berkas surat event.',
        ]);

        $event = Event::with('organizer')->findOrFail($id);

        $event->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejection_notes' => $request->rejection_notes,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $reasonDesc = $request->rejection_reason;
        if (! empty($request->rejection_notes)) {
            $reasonDesc .= ' — Catatan: '.$request->rejection_notes;
        }

        // Send UserNotification to Organizer
        if ($event->organizer) {
            UserNotification::create([
                'user_id' => $event->organizer_id,
                'type' => 'event_rejected',
                'title' => 'Pengajuan Publish Event Ditolak ⚠️',
                'message' => "Pengajuan izin publish event \"{$event->name}\" belum dapat disetujui. Alasan: {$request->rejection_reason}.".(! empty($request->rejection_notes) ? " Catatan: {$request->rejection_notes}." : '').' Silakan perbaiki berkas surat Anda dan ajukan kembali.',
                'icon_type' => 'alert',
                'action_url' => route('organizer.events.publish-request', $event->id),
                'action_text' => 'Perbaiki Berkas Surat',
                'is_read' => false,
                'data' => [
                    'event_id' => $event->id,
                    'event_name' => $event->name,
                    'rejection_reason' => $request->rejection_reason,
                    'rejection_notes' => $request->rejection_notes,
                ],
            ]);
        }

        AdminActivityLog::record(
            action: 'reject_event',
            description: 'Admin '.Auth::user()->name." menolak penerbitan event \"{$event->name}\" milik {$event->organizer?->name}. Alasan: {$reasonDesc}",
            target: $event
        );

        return back()->with('success', "Event \"{$event->name}\" ditolak. Penyelenggara telah dinotifikasi untuk memperbaiki berkas surat.");
    }

    /**
     * Safely download / view event verification document.
     */
    public function eventsVerificationDocument(int|string $id, string $key)
    {
        $event = Event::findOrFail($id);
        $docs = $event->legal_documents ?? [];

        $targetDoc = null;
        foreach ($docs as $doc) {
            if (($doc['key'] ?? '') === $key || ($doc['file_name'] ?? '') === $key) {
                $targetDoc = $doc;
                break;
            }
        }

        if (! $targetDoc || empty($targetDoc['path']) || ! Storage::disk('public')->exists($targetDoc['path'])) {
            return back()->with('error', 'Berkas surat tidak ditemukan atau telah dihapus.');
        }

        $filePath = Storage::disk('public')->path($targetDoc['path']);
        $mime = $targetDoc['mime'] ?? Storage::disk('public')->mimeType($targetDoc['path']) ?? 'application/octet-stream';
        $fileName = $targetDoc['original_name'] ?? basename($targetDoc['path']);

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($fileName).'"',
        ]);
    }

    /**
     * CS Support Center: Participant & Tickets (Superadmin & Admin CS).
     */
    public function csParticipants(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status', 'all');

        $query = Registration::with(['participant', 'event', 'eventPass'])->latest('registered_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('participant', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('event', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })->orWhereHas('eventPass', function ($sub) use ($search) {
                    $sub->where('pass_code', 'like', "%{$search}%");
                });
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $registrations = $query->paginate(12)->withQueryString();

        return view('admin.cs.participants', compact('registrations', 'search', 'status'));
    }

    /**
     * CS Support: Confirm ticket pass manually.
     */
    public function csConfirmTicket(int|string $id): RedirectResponse
    {
        $reg = Registration::with(['participant', 'event', 'eventPass'])->findOrFail($id);

        $reg->status = 'confirmed';
        $reg->save();

        // Create pass if doesn't exist
        if (! $reg->eventPass) {
            EventPass::create([
                'registration_id' => $reg->id,
                'pass_code' => 'PE-'.now()->format('ymd').'-'.rand(1000, 9999),
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]);
        }

        AdminActivityLog::record(
            action: 'confirm_ticket_cs',
            description: 'Admin CS '.Auth::user()->name." mengonfirmasi kehadiran & menerbitkan tiket peserta {$reg->participant->name} untuk event {$reg->event->name}.",
            target: $reg
        );

        return back()->with('success', "Tiket peserta {$reg->participant->name} berhasil dikonfirmasi!");
    }

    /**
     * VIP Subscriptions & VIP Users Management (Admin)
     */
    public function vipIndex(Request $request): View
    {
        // Mark all unviewed VIP subscriptions as viewed when admin opens VIP management
        VipSubscription::whereNull('viewed_at')->update(['viewed_at' => now()]);

        $search = $request->query('search');
        $status = $request->query('status', 'all');

        $query = User::query()
            ->with(['latestVipSubscription'])
            ->where(function ($q) {
                $q->where('subscription_tier', 'vip')
                    ->orWhereHas('vipSubscriptions');
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('subscription_tier', 'vip')
                ->where(function ($q) {
                    $q->whereNull('subscription_expires_at')
                        ->orWhere('subscription_expires_at', '>', now());
                });
        } elseif ($status === 'cancelled') {
            $query->where(function ($q) {
                $q->whereNull('subscription_tier')
                    ->orWhere('subscription_tier', '!=', 'vip');
            })->whereHas('vipSubscriptions', function ($sq) {
                $sq->where('status', 'cancelled');
            });
        } elseif ($status === 'expired') {
            $query->where('subscription_tier', 'vip')
                ->where('subscription_expires_at', '<=', now());
        }

        $users = $query->latest('subscription_expires_at')->paginate(15)->withQueryString();

        $stats = [
            'total_active_vip' => User::where('subscription_tier', 'vip')
                ->where(function ($q) {
                    $q->whereNull('subscription_expires_at')->orWhere('subscription_expires_at', '>', now());
                })->count(),
            'total_subscriptions_recorded' => VipSubscription::count(),
            'total_revenue' => VipSubscription::where('status', 'paid')->sum('amount'),
            'total_cancelled' => VipSubscription::where('status', 'cancelled')->count(),
        ];

        $recentTransactions = VipSubscription::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.vip.index', compact('users', 'stats', 'recentTransactions', 'search', 'status'));
    }

    /**
     * Cancel an active VIP subscription if invalid/unauthorized.
     */
    public function vipCancel(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $reason = $request->input('reason', 'Dibatalkan oleh Admin verifikator karena transaksi tidak sah/tidak valid.');

        $user->cancelVip(Auth::user(), $reason);

        // Notify user about cancellation
        UserNotification::create([
            'user_id' => $user->id,
            'type' => 'vip_cancelled',
            'title' => 'Status VIP Dinonaktifkan',
            'message' => 'Status VIP akun Anda telah dinonaktifkan oleh administrator. Alasan: '.$reason,
            'action_url' => route('vip.index'),
            'action_text' => 'Lihat Paket VIP',
            'icon_type' => 'alert',
            'is_read' => false,
        ]);

        AdminActivityLog::record(
            action: 'cancel_vip',
            description: 'Admin '.Auth::user()->name." membatalkan status VIP pengguna {$user->name} ({$user->email}). Alasan: {$reason}",
            target: $user
        );

        return back()->with('success', "Status VIP untuk pengguna {$user->name} berhasil dibatalkan.");
    }

    /**
     * Manually grant or extend VIP status for a user.
     */
    public function vipGrant(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $months = max(1, (int) $request->input('months', 1));

        $user->activateVip($months, 'VIP-MANUAL-'.$user->id.'-'.date('YmdHis'), 'admin_granted');

        UserNotification::create([
            'user_id' => $user->id,
            'type' => 'vip_activated',
            'title' => 'VIP Diaktifkan oleh Admin PlanEvent 👑',
            'message' => "Selamat! Admin telah mengaktifkan status VIP Anda selama {$months} bulan.",
            'action_url' => route('participant.profile'),
            'action_text' => 'Lihat Profil VIP',
            'icon_type' => 'badge',
            'is_read' => false,
        ]);

        AdminActivityLog::record(
            action: 'grant_vip',
            description: 'Admin '.Auth::user()->name." mengaktifkan status VIP untuk {$user->name} ({$user->email}) selama {$months} bulan.",
            target: $user
        );

        return back()->with('success', "Status VIP untuk {$user->name} berhasil diaktifkan selama {$months} bulan! 👑");
    }
}
