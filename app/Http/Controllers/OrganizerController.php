<?php

namespace App\Http\Controllers;

use App\Models\BudgetCategory;
use App\Models\BudgetRecord;
use App\Models\Checkin;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventFeedback;
use App\Models\EventPass;
use App\Models\EventTicket;
use App\Models\Registration;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\EventReminderService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrganizerController extends Controller
{
    /**
     * Get Query builder scoped to current organizer
     */
    protected function getOrganizerEventsQuery()
    {
        return Event::where('organizer_id', Auth::id());
    }

    /**
     * Ensure an optional event_id filter belongs to the current organizer.
     */
    protected function resolveOwnedEventId(Request $request, iterable $myEventIds): ?int
    {
        if (! $request->filled('event_id')) {
            return null;
        }

        $requestedEventId = (int) $request->query('event_id');
        $allowedIds = collect($myEventIds)->map(fn ($id) => (int) $id)->all();

        if (! in_array($requestedEventId, $allowedIds, true)) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola event ini.');
        }

        return $requestedEventId;
    }

    /**
     * Organizer Dashboard View
     */
    public function dashboard(EventReminderService $reminderService): View
    {
        $user = Auth::user();
        if ($user) {
            $reminderService->syncForUser($user);
        }
        $pendingStartEvents = $user
            ? $reminderService->getPendingStartEventsForOrganizer($user->id)
            : collect();
        $eventsQuery = $this->getOrganizerEventsQuery();
        $eventIds = (clone $eventsQuery)->pluck('id');

        // Statistics
        $totalEvents = (clone $eventsQuery)->count();
        $publishedEvents = (clone $eventsQuery)->where('status', 'published')->count();
        $draftEvents = (clone $eventsQuery)->where('status', 'draft')->count();

        $totalRegistrations = Registration::whereIn('event_id', $eventIds)->count();
        $confirmedRegistrations = Registration::whereIn('event_id', $eventIds)->where('status', 'confirmed')->count();
        $pendingRegistrations = Registration::whereIn('event_id', $eventIds)->where('status', 'pending')->count();

        $totalIncome = (float) BudgetRecord::whereIn('event_id', $eventIds)->where('type', 'income')->sum('amount');
        $totalExpense = (float) BudgetRecord::whereIn('event_id', $eventIds)->where('type', 'expense')->sum('amount');
        $budgetBalance = $totalIncome - $totalExpense;

        $pendingTasksCount = Task::whereIn('event_id', $eventIds)->whereIn('status', ['pending', 'in_progress'])->count();

        // Recent Events
        $recentEvents = (clone $eventsQuery)
            ->with(['category', 'registration'])
            ->latest()
            ->take(5)
            ->get();

        // Recent Registrations
        $recentRegistrations = Registration::with(['participant', 'event', 'eventPass'])
            ->whereIn('event_id', $eventIds)
            ->latest()
            ->take(5)
            ->get();

        // Urgent Tasks
        $upcomingTasks = Task::with(['event', 'assignee'])
            ->whereIn('event_id', $eventIds)
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        return view('organizer.dashboard', compact(
            'user',
            'totalEvents',
            'publishedEvents',
            'draftEvents',
            'totalRegistrations',
            'confirmedRegistrations',
            'pendingRegistrations',
            'totalIncome',
            'totalExpense',
            'budgetBalance',
            'pendingTasksCount',
            'recentEvents',
            'recentRegistrations',
            'upcomingTasks',
            'pendingStartEvents'
        ));
    }

    /**
     * Events List View
     */
    public function eventsIndex(Request $request, EventReminderService $reminderService): View
    {
        if (Auth::check()) {
            $reminderService->syncForUser(Auth::user());
        }

        $status = $request->query('status');
        $search = $request->query('search');

        $query = $this->getOrganizerEventsQuery()->with(['category', 'registration']);

        if ($status && in_array($status, ['published', 'ongoing', 'pending_review', 'rejected', 'draft', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $events = $query->latest()->paginate(9)->withQueryString();

        // Auto-heal any drafts that already submitted legal documents
        $draftsWithDocs = $this->getOrganizerEventsQuery()
            ->where('status', 'draft')
            ->whereNotNull('legal_documents')
            ->get();
        foreach ($draftsWithDocs as $draftEvent) {
            if ($draftEvent->hasLegalDocuments() && ! $draftEvent->isRejected()) {
                $draftEvent->update(['status' => 'pending_review']);
            }
        }

        $allCount = $this->getOrganizerEventsQuery()->count();
        $publishedCount = $this->getOrganizerEventsQuery()->where('status', 'published')->count();
        $ongoingCount = $this->getOrganizerEventsQuery()->where('status', 'ongoing')->count();
        $pendingCount = $this->getOrganizerEventsQuery()->where('status', 'pending_review')->count();
        $rejectedCount = $this->getOrganizerEventsQuery()->where('status', 'rejected')->count();
        $completedCount = $this->getOrganizerEventsQuery()->where('status', 'completed')->count();
        $draftCount = $this->getOrganizerEventsQuery()->where('status', 'draft')->count();

        return view('organizer.events.index', compact('events', 'status', 'search', 'allCount', 'publishedCount', 'ongoingCount', 'pendingCount', 'rejectedCount', 'completedCount', 'draftCount'));
    }

    /**
     * Create Event Form View
     */
    public function eventsCreate(): View
    {
        $categories = EventCategory::orderBy('name')->get();

        return view('organizer.events.create', compact('categories'));
    }

    /**
     * Store New Event
     */
    public function eventsStore(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:event_categories,id'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->event_date) {
                        try {
                            $startDateTime = Carbon::parse($request->event_date.' '.$value);
                            if ($startDateTime->isPast()) {
                                $fail('Waktu mulai event harus berada setelah waktu saat ini.');
                            }
                        } catch (\Exception $e) {
                            $fail('Format waktu mulai tidak valid.');
                        }
                    }
                },
            ],
            'end_time' => ['required', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'has_certificate' => ['nullable', 'boolean'],
            'certificate_template' => ['nullable', 'string', 'in:classic_campus,modern_webinar,elegant_gold'],
            'image' => ['nullable', 'image', 'max:4096'],
            'guidebook' => ['nullable', 'file', 'mimes:pdf', 'max:15360'],
        ], [
            'event_date.after_or_equal' => 'Tanggal pelaksanaan harus hari ini atau di masa mendatang (setelah waktu pembuatan).',
            'end_time.after' => 'Waktu selesai harus lebih lambat dari waktu mulai.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = 'event_'.time().'_'.Str::random(6).'.'.$request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images'), $imageName);
            $imagePath = $imageName;
        }

        $guidebookPath = null;
        if ($request->hasFile('guidebook')) {
            $guidebookPath = $request->file('guidebook')->store('guidebooks', 'public');
        }

        $hasCertificate = $request->boolean('has_certificate');
        $certificateTemplate = $hasCertificate
            ? ($validated['certificate_template'] ?? 'classic_campus')
            : null;

        $event = Event::create([
            'organizer_id' => $user->id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'],
            'price' => $validated['price'] ?? 0,
            'quota' => ! empty($validated['quota']) ? (int) $validated['quota'] : null,
            'description' => $validated['description'],
            'status' => $validated['status'],
            'has_certificate' => $hasCertificate,
            'certificate_template' => $certificateTemplate,
            'image' => $imagePath,
            'guidebook_path' => $guidebookPath,
        ]);

        // Create ticket tiers
        if ($request->has('tickets') && is_array($request->tickets) && count($request->tickets) > 0) {
            $minPrice = null;
            $totalQuota = 0;
            $hasUnlimited = false;

            foreach ($request->tickets as $item) {
                if (empty($item['name'])) {
                    continue;
                }
                $price = isset($item['price']) ? (float) $item['price'] : 0;
                $quota = ! empty($item['quota']) ? (int) $item['quota'] : null;

                if ($minPrice === null || $price < $minPrice) {
                    $minPrice = $price;
                }
                if ($quota === null) {
                    $hasUnlimited = true;
                } else {
                    $totalQuota += $quota;
                }

                EventTicket::create([
                    'event_id' => $event->id,
                    'name' => trim($item['name']),
                    'price' => $price,
                    'quota' => $quota,
                    'description' => ! empty($item['description']) ? trim($item['description']) : null,
                ]);
            }

            if ($minPrice !== null) {
                $event->update([
                    'price' => $minPrice,
                    'quota' => $hasUnlimited ? null : ($totalQuota > 0 ? $totalQuota : null),
                ]);
            }
        } else {
            EventTicket::create([
                'event_id' => $event->id,
                'name' => 'Tiket Masuk (Reguler)',
                'price' => $event->price ?? 0,
                'quota' => $event->quota,
                'description' => 'Akses penuh ke seluruh rangkaian sesi event.',
            ]);
        }

        // Save initial rundowns if provided
        if ($request->has('rundowns') && is_array($request->rundowns)) {
            foreach ($request->rundowns as $item) {
                if (! empty($item['title'])) {
                    Schedule::create([
                        'event_id' => $event->id,
                        'title' => trim($item['title']),
                        'schedule_date' => $event->event_date,
                        'start_time' => $item['start_time'] ?: ($event->start_time ?: '09:00:00'),
                        'end_time' => $item['end_time'] ?: ($event->end_time ?: '17:00:00'),
                        'location' => ! empty($item['location']) ? trim($item['location']) : ($event->location ?: ''),
                        'description' => ! empty($item['description']) ? trim($item['description']) : '',
                    ]);
                }
            }
        }

        if ($event->status === 'published') {
            // New events require document validation and admin verification before publishing
            $event->update(['status' => 'draft']);

            return redirect()->route('organizer.events.publish-request', $event->id)
                ->with('info', 'Event "'.$event->name.'" berhasil dibuat sebagai Draft. Untuk mempublikasikan event, silakan unggah berkas surat-surat resmi yang diwajibkan.');
        }

        return redirect()->route('organizer.events.show', $event->id)
            ->with('success', 'Event "'.$event->name.'" berhasil dibuat!');
    }

    /**
     * Event Details & Operational Hub View
     */
    public function eventsShow(int $id): View
    {
        $event = $this->getOrganizerEventsQuery()
            ->with(['category', 'tickets.registrations', 'schedules', 'tasks.assignee', 'BudgetRecords.category', 'registration.participant', 'registration.ticket', 'feedbacks.participant'])
            ->findOrFail($id);

        // Auto-heal status if legal documents were submitted but status somehow reverted to draft
        if ($event->status === 'draft' && $event->hasLegalDocuments() && ! $event->isRejected()) {
            $event->update(['status' => 'pending_review']);
        }

        $budgetCategories = BudgetCategory::all();
        $teamMembers = User::all();

        $totalIncome = $event->BudgetRecords->where('type', 'income')->sum('amount');
        $totalExpense = $event->BudgetRecords->where('type', 'expense')->sum('amount');
        $budgetBalance = $totalIncome - $totalExpense;

        return view('organizer.events.show', compact('event', 'budgetCategories', 'teamMembers', 'totalIncome', 'totalExpense', 'budgetBalance'));
    }

    /**
     * Edit Event View
     */
    public function eventsEdit(int $id): View
    {
        $event = $this->getOrganizerEventsQuery()->with(['tickets.registrations'])->findOrFail($id);
        $categories = EventCategory::orderBy('name')->get();

        return view('organizer.events.edit', compact('event', 'categories'));
    }

    /**
     * Update Event
     */
    public function eventsUpdate(Request $request, int $id): RedirectResponse
    {
        $event = $this->getOrganizerEventsQuery()->with(['tickets.registrations'])->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:event_categories,id'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->event_date) {
                        try {
                            $startDateTime = Carbon::parse($request->event_date.' '.$value);
                            if ($startDateTime->isPast()) {
                                $fail('Waktu mulai event harus berada setelah waktu saat ini.');
                            }
                        } catch (\Exception $e) {
                            $fail('Format waktu mulai tidak valid.');
                        }
                    }
                },
            ],
            'end_time' => ['required', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'status' => ['nullable', 'in:draft,pending_review,published,ongoing,completed,cancelled'],
            'has_certificate' => ['nullable', 'boolean'],
            'certificate_template' => ['nullable', 'string', 'in:classic_campus,modern_webinar,elegant_gold'],
            'image' => ['nullable', 'image', 'max:4096'],
            'guidebook' => ['nullable', 'file', 'mimes:pdf', 'max:15360'],
        ], [
            'event_date.after_or_equal' => 'Tanggal pelaksanaan harus hari ini atau di masa mendatang (setelah waktu pembuatan).',
            'end_time.after' => 'Waktu selesai harus lebih lambat dari waktu mulai.',
        ]);

        // Preserve pending_review if event has submitted legal documents and is undergoing admin verification
        if ($event->status === 'pending_review') {
            if (! in_array($request->input('status'), ['completed', 'cancelled'], true)) {
                $validated['status'] = 'pending_review';
            }
        } elseif ($request->input('status') === 'published' && ! $event->verified_by && $event->status !== 'published') {
            // Cannot directly jump to published without admin approval
            $validated['status'] = $event->hasLegalDocuments() ? 'pending_review' : 'draft';
        } elseif (empty($validated['status'])) {
            $validated['status'] = $event->status;
        }

        if ($request->hasFile('image')) {
            $imageName = 'event_'.time().'_'.Str::random(6).'.'.$request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        if ($request->boolean('remove_guidebook') && $event->guidebook_path) {
            Storage::disk('public')->delete($event->guidebook_path);
            $validated['guidebook_path'] = null;
        }

        if ($request->hasFile('guidebook')) {
            if ($event->guidebook_path) {
                Storage::disk('public')->delete($event->guidebook_path);
            }
            $validated['guidebook_path'] = $request->file('guidebook')->store('guidebooks', 'public');
        }

        $validated['quota'] = ! empty($validated['quota']) ? (int) $validated['quota'] : null;
        $validated['has_certificate'] = $request->boolean('has_certificate');
        $validated['certificate_template'] = $validated['has_certificate']
            ? ($validated['certificate_template'] ?? $event->certificate_template ?? 'classic_campus')
            : null;

        // Process Ticket Tiers Update
        if ($request->has('tickets') && is_array($request->tickets) && count($request->tickets) > 0) {
            $incomingTicketIds = [];
            $minPrice = null;
            $totalQuota = 0;
            $hasUnlimited = false;

            foreach ($request->tickets as $ticketData) {
                if (empty($ticketData['name'])) {
                    continue;
                }

                $ticketId = ! empty($ticketData['id']) ? (int) $ticketData['id'] : null;
                $price = isset($ticketData['price']) ? (float) $ticketData['price'] : 0;
                $quota = ! empty($ticketData['quota']) ? (int) $ticketData['quota'] : null;
                $description = ! empty($ticketData['description']) ? trim($ticketData['description']) : null;
                $name = trim($ticketData['name']);

                if ($minPrice === null || $price < $minPrice) {
                    $minPrice = $price;
                }
                if ($quota === null) {
                    $hasUnlimited = true;
                } else {
                    $totalQuota += $quota;
                }

                if ($ticketId) {
                    $ticket = EventTicket::where('event_id', $event->id)->find($ticketId);
                    if ($ticket) {
                        $soldCount = $ticket->soldCount();

                        // Rule: Quota cannot be lower than tickets already sold
                        if ($soldCount > 0 && $quota !== null && $quota < $soldCount) {
                            return back()->withInput()->with('error', "Kuota untuk jenis tiket '{$ticket->name}' tidak boleh lebih kecil dari jumlah tiket yang sudah terjual ({$soldCount} tiket).");
                        }

                        // Rule for price correction ("kalo misalkan ada kesalahan harga"):
                        // Organizer can adjust price before or after publish.
                        // New price applies to subsequent new purchases.
                        $ticket->update([
                            'name' => $name,
                            'price' => $price,
                            'quota' => $quota,
                            'description' => $description,
                        ]);

                        $incomingTicketIds[] = $ticket->id;

                        continue;
                    }
                }

                // New ticket tier added
                $newTicket = EventTicket::create([
                    'event_id' => $event->id,
                    'name' => $name,
                    'price' => $price,
                    'quota' => $quota,
                    'description' => $description,
                ]);
                $incomingTicketIds[] = $newTicket->id;
            }

            // Check if any removed ticket tier has existing registrations
            $ticketsToDelete = EventTicket::where('event_id', $event->id)
                ->whereNotIn('id', $incomingTicketIds)
                ->get();

            foreach ($ticketsToDelete as $delTicket) {
                if (! $delTicket->canDelete()) {
                    return back()->withInput()->with('error', "Jenis tiket '{$delTicket->name}' tidak dapat dihapus karena sudah memiliki peserta terdaftar ({$delTicket->soldCount()} tiket terjual).");
                }
                $delTicket->delete();
            }

            if ($minPrice !== null) {
                $validated['price'] = $minPrice;
                $validated['quota'] = $hasUnlimited ? null : ($totalQuota > 0 ? $totalQuota : null);
            }
        }

        $event->update($validated);

        return redirect()->route('organizer.events.show', $event->id)
            ->with('success', 'Perubahan event berhasil disimpan.');
    }

    /**
     * Delete Event
     */
    public function eventsDestroy(int $id): RedirectResponse
    {
        $event = $this->getOrganizerEventsQuery()->findOrFail($id);
        $name = $event->name;

        // Clean up uploaded guidebook if present
        if ($event->guidebook_path) {
            Storage::disk('public')->delete($event->guidebook_path);
        }

        // Clean up banner image if custom uploaded
        if ($event->image && ! str_starts_with($event->image, 'http') && file_exists(public_path('images/'.$event->image))) {
            @unlink(public_path('images/'.$event->image));
        }

        // Clean up legal documents files if present
        if (! empty($event->legal_documents) && is_array($event->legal_documents)) {
            foreach ($event->legal_documents as $doc) {
                if (! empty($doc['path'])) {
                    Storage::disk('public')->delete($doc['path']);
                }
            }
        }

        // Cascade delete related records to avoid foreign key constraints
        $event->schedules()->delete();
        $event->tasks()->delete();
        $event->BudgetRecords()->delete();

        foreach ($event->registrations as $reg) {
            if ($reg->eventPass) {
                $reg->eventPass->checkins()->delete();
                $reg->eventPass()->delete();
            }
            $reg->delete();
        }

        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Event "'.$name.'" telah berhasil dihapus.');
    }

    /**
     * Quick Publish / Unpublish Event with mandatory verification checks
     */
    public function eventsPublish(int $id): RedirectResponse
    {
        $event = $this->getOrganizerEventsQuery()->findOrFail($id);

        if ($event->status === 'published') {
            $event->update(['status' => 'draft']);

            return back()->with('success', 'Event "'.$event->name.'" telah dinonaktifkan (diubah ke Draft).');
        }

        // To publish, event MUST go through document validation & admin verification
        if (! $event->hasLegalDocuments() || $event->status === 'draft' || $event->status === 'rejected') {
            return redirect()->route('organizer.events.publish-request', $event->id)
                ->with('info', 'Untuk mempublikasikan event, Anda wajib mengisi data penanggung jawab dan mengunggah format surat-surat resmi untuk diverifikasi oleh admin.');
        }

        if ($event->status === 'pending_review') {
            return back()->with('info', 'Event ini sedang dalam peninjauan verifikator admin. Harap menunggu hasil verifikasi berkas surat.');
        }

        $event->update(['status' => 'published']);
        $user = Auth::user();
        if ($user) {
            $this->notifyFollowersAboutNewEvent($user, $event);
        }

        return back()->with('success', 'Status event diubah menjadi PUBLISHED.');
    }

    /**
     * Start Event (Mark Event as Ongoing / Sedang Berlangsung)
     */
    public function eventsStart(int $id, EventReminderService $reminderService): RedirectResponse
    {
        $event = $this->getOrganizerEventsQuery()->findOrFail($id);

        if ($event->isCompleted()) {
            return back()->with('error', 'Event yang sudah selesai tidak dapat dimulai ulang.');
        }

        if ($event->status !== 'published') {
            return back()->with('error', 'Hanya event yang sudah disetujui & tayang (Published) yang dapat dimulai.');
        }

        $event->update([
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        // Mark organizer's start reminder as read
        UserNotification::where('user_id', $event->organizer_id)
            ->where('type', 'event_start_reminder')
            ->where('action_url', route('organizer.events.show', $event->id))
            ->update(['is_read' => true]);

        // Notify confirmed participants that the event has started
        $confirmedRegs = Registration::where('event_id', $event->id)
            ->where('status', 'confirmed')
            ->get();

        foreach ($confirmedRegs as $reg) {
            UserNotification::firstOrCreate(
                [
                    'user_id' => $reg->participant_id,
                    'type' => 'event_started',
                    'action_url' => route('participant.digital-ticket', $reg->id),
                ],
                [
                    'title' => "🔴 Event Dimulai: {$event->name}",
                    'message' => "Event \"{$event->name}\" baru saja dimulai di {$event->location}. Segera siapkan tiket QR Anda untuk check-in!",
                    'icon_type' => 'bell',
                    'action_text' => 'Buka Tiket QR',
                ]
            );
        }

        // Notify organizer's followers that the event is now live
        $reminderService->notifyFollowersForEvent($event, 'ongoing');

        return back()->with('success', 'Event "'.$event->name.'" telah dimulai! Status kini SEDANG BERLANGSUNG.');
    }

    /**
     * Mark Event as Completed (Hentikan / Selesaikan Event)
     */
    public function eventsComplete(int $id): RedirectResponse
    {
        $event = $this->getOrganizerEventsQuery()->findOrFail($id);

        if ($event->isCompleted()) {
            return back()->with('info', 'Event "'.$event->name.'" sudah berstatus selesai.');
        }

        $event->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Notify confirmed participants about feedback link (and certificate if enabled)
        $confirmedRegs = Registration::where('event_id', $event->id)
            ->where('status', 'confirmed')
            ->get();

        foreach ($confirmedRegs as $reg) {
            $certText = $event->hasCertificate()
                ? ' Isi feedback & rating terlebih dahulu untuk mengunduh E-Sertifikat Anda.'
                : ' Bagikan rating bintang & masukan Anda untuk acara ini.';

            UserNotification::create([
                'user_id' => $reg->participant_id,
                'type' => 'event_completed',
                'title' => 'Event Selesai: '.$event->name,
                'message' => 'Terima kasih telah berpartisipasi!'.$certText,
                'action_url' => route('participant.event-feedback', $reg->id),
            ]);
        }

        return back()->with('success', 'Event "'.$event->name.'" telah dihentikan dan ditandai Selesai. Link feedback & rating kini aktif untuk peserta.');
    }

    /**
     * Show Event Publish Verification & Letters Upload Form
     */
    public function eventsPublishRequest(int $id): View
    {
        $event = $this->getOrganizerEventsQuery()->with('category')->findOrFail($id);

        $docTypes = [
            'surat_izin' => [
                'title' => 'Surat Permohonan Izin Kegiatan Resmi',
                'desc' => 'Surat resmi permohonan izin penyelenggaraan acara bertanda tangan ketua panitia / EO.',
                'template_key' => 'surat_izin',
            ],
            'surat_tempat' => [
                'title' => 'Surat Izin Penggunaan Tempat / Venue',
                'desc' => 'Surat persetujuan pemakaian lokasi acara resmi dari pemilik tempat / pengelola gedung.',
                'template_key' => 'surat_tempat',
            ],
            'sptjm' => [
                'title' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)',
                'desc' => 'Surat komitmen ketertiban, keamanan & keselamatan bertanda tangan dengan materai 10.000.',
                'template_key' => 'sptjm',
            ],
            'proposal' => [
                'title' => 'Proposal & Susunan Acara (Rundown) Resmi',
                'desc' => 'Dokumen konsep acara, susunan rundown detail per jam, dan rencana tim pengamanan.',
                'template_key' => null,
            ],
        ];

        return view('organizer.events.publish-request', compact('event', 'docTypes'));
    }

    /**
     * Submit Event Publish Verification & Upload Letters
     */
    public function eventsPublishSubmit(Request $request, int $id): RedirectResponse
    {
        $event = $this->getOrganizerEventsQuery()->findOrFail($id);

        $existingDocs = $event->legal_documents ?? [];
        $existingKeys = collect($existingDocs)->pluck('key')->all();

        $docTypes = [
            'surat_izin' => 'Surat Permohonan Izin Kegiatan Resmi',
            'surat_tempat' => 'Surat Izin Penggunaan Tempat / Venue',
            'sptjm' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Bermaterai',
            'proposal' => 'Proposal & Susunan Acara (Rundown) Resmi',
        ];

        $rules = [
            'pic_name' => ['required', 'string', 'max:150'],
            'pic_phone' => ['required', 'string', 'max:50'],
            'submission_notes' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($docTypes as $key => $title) {
            $hasExisting = in_array($key, $existingKeys, true);
            $rules["doc_{$key}"] = [
                $hasExisting ? 'nullable' : 'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,doc,docx',
                'max:10240',
            ];
        }

        $messages = [
            'pic_name.required' => 'Nama lengkap Penanggung Jawab (PIC) wajib diisi.',
            'pic_phone.required' => 'Nomor HP / WhatsApp Penanggung Jawab (PIC) wajib diisi.',
            'doc_surat_izin.required' => 'Surat Permohonan Izin Kegiatan wajib diunggah.',
            'doc_surat_tempat.required' => 'Surat Izin Penggunaan Tempat / Venue wajib diunggah.',
            'doc_sptjm.required' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) bermaterai wajib diunggah.',
            'doc_proposal.required' => 'Proposal & Susunan Acara (Rundown) wajib diunggah.',
            '*.max' => 'Ukuran setiap berkas surat tidak boleh melebihi 10 MB.',
            '*.mimes' => 'Format berkas surat yang diterima adalah PDF, JPG, PNG, DOC, atau DOCX.',
        ];

        $request->validate($rules, $messages);

        $docsByKey = [];
        foreach ($existingDocs as $doc) {
            if (isset($doc['key'])) {
                $docsByKey[$doc['key']] = $doc;
            }
        }

        foreach ($docTypes as $key => $title) {
            $inputName = "doc_{$key}";
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $ext = $file->getClientOriginalExtension();
                $filename = "{$key}_".time().'_'.Str::random(6).".{$ext}";
                $storedPath = $file->storeAs("event_letters/{$event->id}", $filename, 'public');

                $docsByKey[$key] = [
                    'key' => $key,
                    'title' => $title,
                    'file_name' => $filename,
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $storedPath,
                    'url' => asset('storage/'.$storedPath),
                    'size' => $file->getSize(),
                    'mime' => $file->getClientMimeType(),
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }

        $event->update([
            'status' => 'pending_review',
            'pic_name' => $request->pic_name,
            'pic_phone' => $request->pic_phone,
            'submission_notes' => $request->submission_notes,
            'legal_documents' => array_values($docsByKey),
            'rejection_reason' => null,
            'rejection_notes' => null,
        ]);

        return redirect()->route('organizer.events.show', $event->id)
            ->with('success', 'Pengajuan verifikasi surat event berhasil dikirim! Admin verifikator akan membaca dan meninjau berkas surat sebelum event disetujui.');
    }

    /**
     * Download official document format templates
     */
    public function eventsDocumentTemplate(string $type)
    {
        $templates = [
            'surat_izin' => [
                'filename' => 'Template_Surat_Permohonan_Izin_Event.txt',
                'content' => "KOP SURAT PENYELENGGARA / KOMUNITAS\n"
                    ."Nomor: [Nomor Surat/Panitia/2026]\n"
                    ."Lampiran: 1 Berkas Proposal\n"
                    ."Hal: Permohonan Izin Penyelenggaraan Kegiatan Acara\n\n"
                    ."Kepada Yth.\n"
                    ."[Pihak Berwenang / Manajemen Venue / Platform PlanEvent]\n"
                    ."di Tempat\n\n"
                    ."Dengan hormat,\n"
                    ."Sehubungan dengan rencana pelaksanaan kegiatan event oleh panitia kami, bersama surat ini kami bermaksud mengajukan permohonan izin penyelenggaraan kegiatan dengan rincian sebagai berikut:\n\n"
                    ."Nama Acara      : [Nama Event Lengkap]\n"
                    ."Kategori Acara  : [Musik / Seminar / Olahraga / Pameran / Komunitas]\n"
                    ."Hari / Tanggal  : [Hari, Tanggal Bulan Tahun]\n"
                    ."Waktu           : [Waktu Mulai] s/d [Waktu Selesai] WIB\n"
                    ."Tempat / Lokasi : [Alamat Lengkap Lokasi / Gedung / Venue]\n"
                    ."Estimasi Peserta: [Jumlah Estimasi Peserta] Orang\n\n"
                    ."Sebagai penanggung jawab pelaksanaan kegiatan:\n"
                    ."Nama PIC        : [Nama Lengkap Penanggung Jawab]\n"
                    ."Jabatan         : [Ketua Panitia / Project Director]\n"
                    ."No. Telepon / WA: [08xxxxxxxxxx]\n\n"
                    ."Kami berkomitmen penuh untuk menjaga ketertiban, keamanan, kebersihan, dan mematuhi seluruh peraturan yang berlaku selama acara berlangsung.\n\n"
                    ."Demikian surat permohonan ini kami sampaikan. Atas perhatian dan izin yang diberikan, kami ucapkan terima kasih.\n\n\n"
                    ."[Kota], [Tanggal Bulan Tahun]\n"
                    ."Hormat Kami,\n"
                    ."Panitia Penyelenggara Event,\n\n\n\n"
                    ."( .................................................. )\n"
                    .'Nama Terang & Tanda Tangan / Cap Stempel',
            ],
            'surat_tempat' => [
                'filename' => 'Template_Surat_Izin_Penggunaan_Tempat_Venue.txt',
                'content' => "SURAT KETERANGAN IZIN PENGGUNAAN TEMPAT / VENUE ACARA\n"
                    ."Nomor: [Nomor Surat/Pemberi Izin/2026]\n\n"
                    ."Yang bertanda tangan di bawah ini:\n"
                    ."Nama Lengkap   : [Nama Pengelola / Pemilik Lokasi / Gedung]\n"
                    ."Jabatan        : [Pengelola Venue / Building Manager / Pemilik Tempat]\n"
                    ."Instansi/Tempat: [Nama Pengelola Gedung / Lokasi]\n"
                    ."Alamat Tempat  : [Alamat Lengkap Lokasi]\n"
                    ."No. Telepon/WA : [08xxxxxxxxxx]\n\n"
                    ."Dengan ini menyatakan MEMBERIKAN IZIN & PERSETUJUAN penggunaan tempat kepada:\n"
                    ."Nama Pemohon   : [Nama Ketua Panitia / Penyelenggara Event]\n"
                    ."Organisasi/EO  : [Nama Organisasi / Komunitas Penyelenggara]\n"
                    ."No. Kontak PIC : [08xxxxxxxxxx]\n\n"
                    ."Untuk keperluan penyelenggaraan acara:\n"
                    ."Nama Acara     : [Nama Event]\n"
                    ."Hari / Tanggal : [Tanggal Acara]\n"
                    ."Waktu Acara    : [Jam Mulai] s/d [Jam Selesai] WIB\n"
                    ."Ruangan/Area   : [Nama Ruangan / Hall / Lapangan / Area Outdoor]\n\n"
                    ."Penyelenggara telah memenuhi persyaratan teknis penggunaan lokasi dan bertanggung jawab penuh atas pemeliharaan fasilitas, ketertiban, dan kebersihan area sebelum dan sesudah acara.\n\n"
                    ."Demikian surat izin ini diterbitkan untuk dipergunakan sebagaimana mestinya.\n\n\n"
                    ."[Kota], [Tanggal Bulan Tahun]\n"
                    ."Pemberi Izin Penggunaan Tempat,\n\n\n\n"
                    ."( .................................................. )\n"
                    .'Nama Pengelola Tempat & Tanda Tangan / Cap',
            ],
            'sptjm' => [
                'filename' => 'Template_SPTJM_Keselamatan_Bermaterai.txt',
                'content' => "SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)\n"
                    ."PENYELENGGARAAN ACARA / EVENT\n\n"
                    ."Yang bertanda tangan di bawah ini:\n"
                    ."Nama Lengkap        : [Nama Lengkap Penanggung Jawab / PIC]\n"
                    ."Nomor KTP / NIK     : [32xxxxxxxxxxxxxx]\n"
                    ."Jabatan             : [Ketua Panitia / Direktur / Penyelenggara Utama]\n"
                    ."Nama Organisasi / EO: [Nama Komunitas / Perusahaan Penyelenggara]\n"
                    ."Alamat Domisili     : [Alamat Lengkap Domisili]\n"
                    ."Nomor Telepon / WA  : [08xxxxxxxxxx]\n\n"
                    ."Selaku Penanggung Jawab Utama atas kegiatan event:\n"
                    ."Nama Event Acara    : [Nama Event]\n"
                    ."Waktu & Tanggal     : [Tanggal & Waktu Pelaksanaan]\n"
                    ."Lokasi Penyelenggaraan: [Lokasi Venue Acara]\n\n"
                    ."Dengan ini menyatakan dengan sesungguhnya dan bertindak penuh atas nama seluruh panitia:\n"
                    ."1. Bertanggung jawab mutlak secara hukum, administratif, moral, dan operasional atas seluruh rangkaian kegiatan event yang diselenggarakan.\n"
                    ."2. Menjamin keselamatan, keamanan, ketertiban umum, dan protokol pertolongan pertama (medis/P3K) bagi seluruh peserta, pengisi acara, dan pihak ketiga.\n"
                    ."3. Menjamin bahwa kegiatan acara tidak melanggar peraturan perundang-undangan di Indonesia, tidak memuat unsur SARA, perjudian, narkotika, atau materi terlarang.\n"
                    ."4. Bersedia mematuhi seluruh syarat & ketentuan platform PlanEvent dan bertanggung jawab penuh atas pengembalian dana tiket (refund) apabila terjadi pembatalan sepihak dari panitia.\n"
                    ."5. Bersedia menerima sanksi pencabutan izin publikasi, penutupan penjualan tiket, dan sanksi hukum sesuai peraturan yang berlaku apabila pernyataan ini tidak benar.\n\n"
                    ."Demikian Surat Pernyataan Tanggung Jawab Mutlak ini saya buat dalam keadaan sadar, sehat jasmani dan rohani, tanpa ada paksaan dari pihak mana pun, serta dibubuhi materai yang sah.\n\n\n"
                    ."[Kota], [Tanggal Bulan Tahun]\n"
                    ."Yang Membuat Pernyataan,\n\n"
                    ."   [ MATERAI ]\n"
                    ."   [ 10.000  ]\n\n\n"
                    ."( .................................................. )\n"
                    .'Nama Lengkap & Tanda Tangan Penanggung Jawab',
            ],
        ];

        if (! isset($templates[$type])) {
            return back()->with('error', 'Template format dokumen tidak ditemukan.');
        }

        $tpl = $templates[$type];

        return response($tpl['content'])
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="'.$tpl['filename'].'"');
    }

    /**
     * Notify followers when organizer publishes an event.
     */
    protected function notifyFollowersAboutNewEvent(User $organizer, Event $event): void
    {
        $followers = $organizer->followers;
        foreach ($followers as $follower) {
            UserNotification::firstOrCreate([
                'user_id' => $follower->id,
                'type' => 'event_new',
                'action_url' => route('participant.event-detail', $event->id),
            ], [
                'title' => 'Event Baru dari '.$organizer->name.'! 🎪',
                'message' => "{$organizer->name} baru saja merilis event baru: \"{$event->name}\". Lihat detail dan amankan tiket Anda sekarang!",
                'icon_type' => 'ticket',
                'action_text' => 'Lihat Event',
                'is_read' => false,
                'data' => [
                    'event_id' => $event->id,
                    'organizer_id' => $organizer->id,
                    'organizer_name' => $organizer->name,
                ],
            ]);
        }
    }

    /**
     * Rundown / Schedules Index View
     */
    public function schedulesIndex(Request $request): View
    {
        $myEvents = $this->getOrganizerEventsQuery()->orderBy('name')->get();
        $eventId = $this->resolveOwnedEventId($request, $myEvents->pluck('id'));

        $query = Schedule::with('event')
            ->whereIn('event_id', $myEvents->pluck('id'));

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        $schedules = $query->orderBy('schedule_date')->orderBy('start_time')->get();

        return view('organizer.schedules.index', compact('schedules', 'myEvents', 'eventId'));
    }

    /**
     * Store Schedule Item
     */
    public function schedulesStore(Request $request): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id')->toArray();

        $validated = $request->validate([
            'event_id' => ['required', Rule::in($myEventIds)],
            'title' => ['required', 'string', 'max:255'],
            'schedule_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Schedule::create([
            'event_id' => $validated['event_id'],
            'title' => $validated['title'],
            'schedule_date' => $validated['schedule_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'],
            'description' => $validated['description'] ?? '',
        ]);

        return back()->with('success', 'Sesi rundown berhasil ditambahkan.');
    }

    /**
     * Delete Schedule Item
     */
    public function schedulesDestroy(int $id): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $schedule = Schedule::whereIn('event_id', $myEventIds)->findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Sesi rundown berhasil dihapus.');
    }

    /**
     * Tasks & Team Management View
     */
    public function tasksIndex(Request $request): View
    {
        $myEvents = $this->getOrganizerEventsQuery()->orderBy('name')->get();
        $eventId = $this->resolveOwnedEventId($request, $myEvents->pluck('id'));
        $teamMembers = User::all();

        $query = Task::with(['event', 'assignee'])
            ->whereIn('event_id', $myEvents->pluck('id'));

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        $allTasks = $query->orderBy('deadline', 'asc')->get();

        $pendingTasks = $allTasks->where('status', 'pending');
        $inProgressTasks = $allTasks->where('status', 'in_progress');
        $completedTasks = $allTasks->where('status', 'completed');

        return view('organizer.tasks.index', compact(
            'allTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'myEvents',
            'teamMembers',
            'eventId'
        ));
    }

    /**
     * Store Task
     */
    public function tasksStore(Request $request): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id')->toArray();

        $validated = $request->validate([
            'event_id' => ['required', Rule::in($myEventIds)],
            'assigned_to' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['required', 'date'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        Task::create([
            'event_id' => $validated['event_id'],
            'assigned_to' => $validated['assigned_to'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'deadline' => $validated['deadline'],
            'status' => $validated['status'],
            'progress' => $validated['progress'] ?? 0,
        ]);

        return back()->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    /**
     * Update Task Status & Progress
     */
    public function tasksUpdate(Request $request, int $id): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $task = Task::whereIn('event_id', $myEventIds)->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $task->status = $validated['status'];
        if (isset($validated['progress'])) {
            $task->progress = $validated['progress'];
        } elseif ($task->status === 'completed') {
            $task->progress = 100;
        }

        $task->save();

        return back()->with('success', 'Status tugas "'.$task->title.'" diperbarui.');
    }

    /**
     * Delete Task
     */
    public function tasksDestroy(int $id): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $task = Task::whereIn('event_id', $myEventIds)->findOrFail($id);
        $task->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Budget & Finance View
     */
    public function budgetsIndex(Request $request): View
    {
        $myEvents = $this->getOrganizerEventsQuery()->orderBy('name')->get();
        $eventId = $this->resolveOwnedEventId($request, $myEvents->pluck('id'));
        $categories = BudgetCategory::all();

        $query = BudgetRecord::with(['event', 'category'])
            ->whereIn('event_id', $myEvents->pluck('id'));

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        $records = $query->latest('transaction_date')->paginate(12)->withQueryString();

        // 1. Calculate Automatic Ticket Sales Income
        $ticketSalesQuery = Registration::with(['participant', 'event', 'ticket'])
            ->whereIn('event_id', $myEvents->pluck('id'))
            ->where('status', 'confirmed');

        if ($eventId) {
            $ticketSalesQuery->where('event_id', $eventId);
        }

        $totalTicketIncome = (float) (clone $ticketSalesQuery)->sum('amount');
        $totalTicketsSold = (int) (clone $ticketSalesQuery)->count();

        // 2. Manual Income from BudgetRecord (Sponsorship, grant, etc.)
        $totalManualIncome = (float) BudgetRecord::whereIn('event_id', $myEvents->pluck('id'))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->where('type', 'income')->sum('amount');

        // Total Income combined (Ticket Sales + Manual Income)
        $totalIncome = $totalTicketIncome + $totalManualIncome;

        // Total Expense (Manual)
        $totalExpense = (float) BudgetRecord::whereIn('event_id', $myEvents->pluck('id'))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->where('type', 'expense')->sum('amount');

        $netBalance = $totalIncome - $totalExpense;

        // Breakdown per ticket category (VIP, Reguler, etc.) with sold count, remaining quota & revenue
        $ticketTiersStats = [];
        $relevantEvents = $eventId ? $myEvents->where('id', $eventId) : $myEvents;
        foreach ($relevantEvents as $ev) {
            $evTickets = EventTicket::where('event_id', $ev->id)->get();
            $confirmedForEvent = (clone $ticketSalesQuery)->where('event_id', $ev->id)->get();

            if ($evTickets->isNotEmpty()) {
                foreach ($evTickets as $t) {
                    $soldForTier = $confirmedForEvent->where('event_ticket_id', $t->id);
                    $soldCount = $soldForTier->count();
                    $tierRevenue = (float) $soldForTier->sum('amount');
                    $isVip = (bool) preg_match('/vip|premium|vvip/i', $t->name);

                    $ticketTiersStats[] = [
                        'event_name' => $ev->name,
                        'name' => $t->name,
                        'is_vip' => $isVip,
                        'price' => $t->price,
                        'quota' => $t->quota,
                        'sold_count' => $soldCount,
                        'remaining_quota' => ! is_null($t->quota) ? max(0, $t->quota - $soldCount) : null,
                        'revenue' => $tierRevenue,
                    ];
                }
            } else {
                $grouped = $confirmedForEvent->groupBy('ticket_name');
                foreach ($grouped as $tName => $regs) {
                    $soldCount = $regs->count();
                    $tierRevenue = (float) $regs->sum('amount');
                    $name = $tName ?: 'Tiket Reguler / Biasa';
                    $isVip = (bool) preg_match('/vip|premium|vvip/i', $name);

                    $ticketTiersStats[] = [
                        'event_name' => $ev->name,
                        'name' => $name,
                        'is_vip' => $isVip,
                        'price' => $regs->first()?->amount ?? 0,
                        'quota' => $ev->quota,
                        'sold_count' => $soldCount,
                        'remaining_quota' => ! is_null($ev->quota) ? max(0, $ev->quota - $soldCount) : null,
                        'revenue' => $tierRevenue,
                    ];
                }
            }
        }

        // Recent Automatic Ticket Sales Logs
        $ticketSalesLogs = (clone $ticketSalesQuery)
            ->latest('paid_at')
            ->take(15)
            ->get();

        return view('organizer.budgets.index', compact(
            'records',
            'myEvents',
            'categories',
            'eventId',
            'totalTicketIncome',
            'totalTicketsSold',
            'totalManualIncome',
            'totalIncome',
            'totalExpense',
            'netBalance',
            'ticketTiersStats',
            'ticketSalesLogs'
        ));
    }

    /**
     * Store Budget Record
     */
    public function budgetsStore(Request $request): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id')->toArray();

        $validated = $request->validate([
            'event_id' => ['required', Rule::in($myEventIds)],
            'category_id' => ['required', 'exists:budget_categories,id'],
            'type' => ['required', 'in:income,expense'],
            'transaction_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        BudgetRecord::create([
            'event_id' => $validated['event_id'],
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'transaction_name' => $validated['transaction_name'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'] ?? '',
        ]);

        return back()->with('success', 'Catatan transaksi anggaran berhasil disimpan.');
    }

    /**
     * Delete Budget Record
     */
    public function budgetsDestroy(int $id): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $record = BudgetRecord::whereIn('event_id', $myEventIds)->findOrFail($id);
        $record->delete();

        return back()->with('success', 'Catatan transaksi berhasil dihapus.');
    }

    /**
     * Attendees & Registrations View
     */
    public function participantsIndex(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $myEvents = $this->getOrganizerEventsQuery()->orderBy('name')->get();
        $eventId = $this->resolveOwnedEventId($request, $myEvents->pluck('id'));

        $query = Registration::with(['participant', 'event', 'eventPass'])
            ->whereIn('event_id', $myEvents->pluck('id'));

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        if ($status && in_array($status, ['pending', 'confirmed', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('participant', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->latest()->paginate(15)->withQueryString();

        // Ensure all registered attendees have auto-generated EventPass (code & QR)
        foreach ($registrations as $reg) {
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

        $counts = [
            'all' => Registration::whereIn('event_id', $myEvents->pluck('id'))->count(),
            'pending' => Registration::whereIn('event_id', $myEvents->pluck('id'))->where('status', 'pending')->count(),
            'confirmed' => Registration::whereIn('event_id', $myEvents->pluck('id'))->where('status', 'confirmed')->count(),
            'rejected' => Registration::whereIn('event_id', $myEvents->pluck('id'))->where('status', 'rejected')->count(),
        ];

        return view('organizer.participants.index', compact('registrations', 'myEvents', 'eventId', 'status', 'search', 'counts'));
    }

    /**
     * Update Registration Status (Confirm / Reject)
     */
    public function updateRegistrationStatus(Request $request, int $id): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $registration = Registration::with(['event', 'eventPass'])
            ->whereIn('event_id', $myEventIds)
            ->findOrFail($id);

        $status = $request->input('status');
        if (! in_array($status, ['confirmed', 'rejected', 'pending'], true)) {
            return back()->with('error', 'Status tidak valid.');
        }

        $registration->update(['status' => $status]);

        // Auto-generate EventPass if confirmed
        if ($status === 'confirmed' && ! $registration->eventPass) {
            $dateCode = $registration->event->event_date ? $registration->event->event_date->format('ymd') : now()->format('ymd');
            $passCode = 'PE-'.$dateCode.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);
            $registration->eventPass()->create([
                'pass_code' => $passCode,
                'qr_token' => (string) Str::uuid(),
                'issued_at' => now(),
            ]);
        }

        return back()->with('success', 'Status pendaftaran peserta telah diperbarui.');
    }

    /**
     * Check-in Attendance Scanner View
     */
    public function checkinIndex(Request $request): View
    {
        $myEvents = $this->getOrganizerEventsQuery()->orderBy('name')->get();
        $selectedEventId = $this->resolveOwnedEventId($request, $myEvents->pluck('id')) ?? $myEvents->first()?->id;
        $ticketFilter = $request->query('ticket_id');

        $passesQuery = EventPass::with(['registration.participant', 'registration.event', 'registration.ticket', 'checkin'])
            ->whereHas('registration', function ($q) use ($selectedEventId, $myEvents, $ticketFilter) {
                if ($selectedEventId) {
                    $q->where('event_id', $selectedEventId);
                } else {
                    $q->whereIn('event_id', $myEvents->pluck('id'));
                }
                $q->where('status', 'confirmed');

                if ($ticketFilter) {
                    $q->where('event_ticket_id', $ticketFilter);
                }
            });

        $search = $request->query('search');
        if ($search) {
            $passesQuery->where(function ($q) use ($search) {
                $q->where('pass_code', 'like', "%{$search}%")
                    ->orWhereHas('registration.participant', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $passes = $passesQuery->latest()->paginate(15)->withQueryString();

        $totalConfirmed = (clone $passesQuery)->count();
        $totalCheckedIn = (clone $passesQuery)->has('checkin')->count();
        $totalRemaining = max(0, $totalConfirmed - $totalCheckedIn);

        // Calculate breakdown statistics per ticket type (VIP, Reguler / Biasa, etc.)
        $ticketStats = [];
        $eventTickets = collect();
        if ($selectedEventId) {
            $eventTickets = EventTicket::where('event_id', $selectedEventId)->orderBy('price', 'desc')->get();
        }

        // All confirmed registrations for selected event (or all events)
        $confirmedRegs = Registration::where('status', 'confirmed')
            ->where(function ($q) use ($selectedEventId, $myEvents) {
                if ($selectedEventId) {
                    $q->where('event_id', $selectedEventId);
                } else {
                    $q->whereIn('event_id', $myEvents->pluck('id'));
                }
            })
            ->with(['eventPass.checkin', 'ticket'])
            ->get();

        // If tickets exist in EventTicket, index them
        $grouped = $confirmedRegs->groupBy(function ($reg) {
            return $reg->ticket_name ?: ($reg->ticket?->name ?: 'Tiket Reguler / Biasa');
        });

        // Add each configured event ticket even if 0 sold yet
        if ($eventTickets->isNotEmpty()) {
            foreach ($eventTickets as $ticket) {
                $regsForTicket = $confirmedRegs->where('event_ticket_id', $ticket->id);
                $totalTier = $regsForTicket->count();
                $checkedInTier = $regsForTicket->filter(fn ($r) => $r->eventPass && $r->eventPass->checkin)->count();
                $isVip = (bool) preg_match('/vip|premium|vvip/i', $ticket->name);

                $ticketStats[$ticket->name] = [
                    'ticket_id' => $ticket->id,
                    'name' => $ticket->name,
                    'is_vip' => $isVip,
                    'price' => $ticket->price,
                    'quota' => $ticket->quota,
                    'total_confirmed' => $totalTier,
                    'total_checked_in' => $checkedInTier,
                    'total_remaining' => max(0, $totalTier - $checkedInTier),
                    'percentage' => $totalTier > 0 ? round(($checkedInTier / $totalTier) * 100) : 0,
                ];
            }
        }

        // Add any other tickets from registrations that might not match event_ticket_id
        foreach ($grouped as $name => $regs) {
            if (! isset($ticketStats[$name])) {
                $totalTier = $regs->count();
                $checkedInTier = $regs->filter(fn ($r) => $r->eventPass && $r->eventPass->checkin)->count();
                $isVip = (bool) preg_match('/vip|premium|vvip/i', $name);

                $ticketStats[$name] = [
                    'ticket_id' => $regs->first()?->event_ticket_id,
                    'name' => $name,
                    'is_vip' => $isVip,
                    'price' => $regs->first()?->amount ?? 0,
                    'quota' => null,
                    'total_confirmed' => $totalTier,
                    'total_checked_in' => $checkedInTier,
                    'total_remaining' => max(0, $totalTier - $checkedInTier),
                    'percentage' => $totalTier > 0 ? round(($checkedInTier / $totalTier) * 100) : 0,
                ];
            }
        }

        // Recent Scan Activity Logs (Latest 10 checkins)
        $recentLogs = Checkin::with([
            'eventPass.registration.participant',
            'eventPass.registration.event',
            'eventPass.registration.ticket',
        ])
            ->whereHas('eventPass.registration', function ($q) use ($selectedEventId, $myEvents) {
                if ($selectedEventId) {
                    $q->where('event_id', $selectedEventId);
                } else {
                    $q->whereIn('event_id', $myEvents->pluck('id'));
                }
            })
            ->orderByDesc('checked_in_at')
            ->take(10)
            ->get();

        // Pass token and scanner URL directly for instant laptop checkin gate
        $selectedEvent = $selectedEventId ? $myEvents->firstWhere('id', $selectedEventId) : $myEvents->first();
        $scannerToken = $selectedEvent?->getOrCreateScannerToken();
        $scannerPath = $scannerToken ? '/scan/gate/'.$scannerToken : null;

        return view('organizer.checkin.index', compact(
            'passes',
            'myEvents',
            'selectedEventId',
            'selectedEvent',
            'scannerToken',
            'scannerPath',
            'ticketFilter',
            'eventTickets',
            'ticketStats',
            'recentLogs',
            'search',
            'totalConfirmed',
            'totalCheckedIn',
            'totalRemaining'
        ));
    }

    /**
     * Process Check-in by Pass Code
     */
    public function processCheckin(Request $request): RedirectResponse
    {
        $passCode = trim($request->input('pass_code', ''));

        if (! $passCode) {
            return back()->with('error', 'Masukkan Pass Code tiket peserta.');
        }

        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');

        $pass = EventPass::with(['registration.participant', 'registration.event', 'registration.ticket', 'checkin'])
            ->where('pass_code', $passCode)
            ->whereHas('registration', function ($q) use ($myEventIds) {
                $q->whereIn('event_id', $myEventIds);
            })
            ->first();

        if (! $pass) {
            return back()->with('error', 'Pass Code "'.$passCode.'" tidak ditemukan atau bukan milik event Anda.');
        }

        if ($pass->registration->status === 'pending') {
            $pass->registration->update([
                'status' => 'confirmed',
                'payment_status' => 'settlement',
                'paid_at' => $pass->registration->paid_at ?? now(),
            ]);
        } elseif ($pass->registration->status === 'rejected') {
            return back()->with('error', 'Status tiket peserta ini ditolak oleh penyelenggara.');
        }

        if ($pass->checkin) {
            $ticketType = $pass->registration->ticket_name ?? ($pass->registration->ticket->name ?? 'Tiket Masuk');

            return back()->with('error', 'Peserta '.$pass->registration->participant->name.' (Tipe: '.$ticketType.') SUDAH melakukan check-in pada '.$pass->checkin->checked_in_at->format('H:i:s d M Y').'.');
        }

        $ticketType = $pass->registration->ticket_name ?? ($pass->registration->ticket->name ?? 'Tiket Reguler / Biasa');
        $isVip = (bool) preg_match('/vip|premium|vvip/i', $ticketType);

        // Record checkin
        Checkin::updateOrCreate(
            ['event_pass_id' => $pass->id],
            [
                'checked_in_at' => now(),
                'checkin_status' => 'checked_in',
            ]
        );

        $badgePrefix = $isVip ? '⭐ [VIP] ' : '🎟️ [REGULER] ';

        return back()->with('success', '✓ Berhasil Check-in: '.$badgePrefix.$pass->registration->participant->name.' — Tipe Tiket: "'.$ticketType.'" (Pass Code: '.$pass->pass_code.').');
    }

    /**
     * Export Organizer Participants & Attendance to CSV.
     */
    public function participantsExport(Request $request): StreamedResponse
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $eventId = $this->resolveOwnedEventId($request, $myEventIds);

        $query = Registration::with(['participant', 'event', 'ticket', 'eventPass.checkin'])
            ->whereIn('event_id', $myEventIds);

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        if ($status && in_array($status, ['pending', 'confirmed', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('participant', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->latest()->get();
        $filename = 'laporan-peserta-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($registrations): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama Peserta',
                'Email',
                'No. Telepon',
                'Nama Event',
                'Kategori Tiket',
                'Nominal (Rp)',
                'Status Pendaftaran',
                'Kode Pass',
                'Status Check-in',
                'Waktu Check-in',
                'Waktu Daftar',
            ]);

            foreach ($registrations as $index => $reg) {
                $checkin = $reg->eventPass?->checkin;
                $ticketName = $reg->ticket_name ?? ($reg->ticket?->name ?? 'Tiket Reguler');

                fputcsv($handle, [
                    $index + 1,
                    $this->sanitizeCsvCell($reg->participant?->name ?? '-'),
                    $this->sanitizeCsvCell($reg->participant?->email ?? '-'),
                    $this->sanitizeCsvCell($reg->participant?->phone ?? '-'),
                    $this->sanitizeCsvCell($reg->event?->name ?? '-'),
                    $this->sanitizeCsvCell($ticketName),
                    (float) $reg->amount,
                    $this->sanitizeCsvCell(strtoupper((string) $reg->status)),
                    $this->sanitizeCsvCell($reg->eventPass?->pass_code ?? '-'),
                    $checkin ? 'Sudah Check-in' : 'Belum Check-in',
                    $checkin?->checked_in_at?->format('Y-m-d H:i:s') ?? '-',
                    $reg->created_at?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Broadcast Announcement Notification to Event Participants.
     */
    public function participantsBroadcast(Request $request): RedirectResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id')->all();

        $validated = $request->validate([
            'event_id' => ['required', Rule::in($myEventIds)],
            'target_status' => ['nullable', Rule::in(['confirmed', 'all'])],
            'title' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'event_id.required' => 'Pilih event tujuan pengumuman.',
            'event_id.in' => 'Event yang dipilih tidak valid atau bukan milik Anda.',
            'title.required' => 'Judul pengumuman wajib diisi.',
            'message.required' => 'Isi pesan pengumuman wajib diisi.',
        ]);

        $event = $this->getOrganizerEventsQuery()->findOrFail((int) $validated['event_id']);
        $targetStatus = $validated['target_status'] ?? 'confirmed';

        $statuses = $targetStatus === 'all' ? ['confirmed', 'pending'] : ['confirmed'];

        $participantIds = Registration::where('event_id', $event->id)
            ->whereIn('status', $statuses)
            ->pluck('participant_id')
            ->unique()
            ->values();

        if ($participantIds->isEmpty()) {
            return back()->with('error', 'Belum ada peserta yang memenuhi target pengumuman pada event "'.$event->name.'".');
        }

        $now = now();
        $organizerName = Auth::user()->name ?? 'Organizer';
        $actionUrl = route('participant.event-detail', $event->id);
        $payloadData = json_encode([
            'event_id' => $event->id,
            'event_name' => $event->name,
            'organizer_id' => Auth::id(),
            'organizer_name' => $organizerName,
        ]);

        $rows = [];
        foreach ($participantIds as $participantId) {
            $rows[] = [
                'user_id' => $participantId,
                'type' => 'organizer_broadcast',
                'title' => '['.$event->name.'] '.$validated['title'],
                'message' => $validated['message'],
                'icon_type' => 'megaphone',
                'action_url' => $actionUrl,
                'action_text' => 'Lihat Detail Event',
                'is_read' => false,
                'data' => $payloadData,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        UserNotification::insert($rows);

        return back()->with('success', 'Pengumuman berhasil dikirim ke '.$participantIds->count().' peserta event "'.$event->name.'".');
    }

    /**
     * Export Organizer Budget & Ticket Revenue Report to Excel (.xls).
     */
    public function budgetsExport(Request $request): StreamedResponse
    {
        $myEventIds = $this->getOrganizerEventsQuery()->pluck('id');
        $eventId = $this->resolveOwnedEventId($request, $myEventIds);

        $recordsQuery = BudgetRecord::with(['event', 'category'])
            ->whereIn('event_id', $myEventIds);

        $ticketSalesQuery = Registration::with(['participant', 'event', 'ticket'])
            ->whereIn('event_id', $myEventIds)
            ->where('status', 'confirmed');

        if ($eventId) {
            $recordsQuery->where('event_id', $eventId);
            $ticketSalesQuery->where('event_id', $eventId);
        }

        $records = $recordsQuery->latest('transaction_date')->get();
        $ticketSales = $ticketSalesQuery->latest('paid_at')->get();

        $totalTicketIncome = (float) $ticketSales->sum('amount');
        $totalManualIncome = (float) $records->where('type', 'income')->sum('amount');
        $totalExpense = (float) $records->where('type', 'expense')->sum('amount');
        $netBalance = ($totalTicketIncome + $totalManualIncome) - $totalExpense;

        $filename = 'laporan-keuangan-'.now()->format('Ymd-His').'.xls';

        return response()->streamDownload(function () use ($records, $ticketSales, $totalTicketIncome, $totalManualIncome, $totalExpense, $netBalance): void {
            $esc = fn (mixed $value): string => htmlspecialchars($this->sanitizeCsvCell($value), ENT_QUOTES, 'UTF-8');

            echo "\xEF\xBB\xBF";
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="UTF-8"></head><body>';
            echo '<table border="1" cellspacing="0" cellpadding="6" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:12px;">';
            echo '<thead><tr style="background-color:#FF4F17;color:#FFFFFF;font-weight:bold;">'
                .'<th>No</th><th>Tanggal</th><th>Event</th><th>Kategori</th><th>Tipe</th>'
                .'<th>Sumber</th><th>Nama Transaksi</th><th>Nominal (Rp)</th><th>Keterangan</th>'
                .'</tr></thead><tbody>';

            $rowNumber = 1;

            foreach ($ticketSales as $sale) {
                $ticketName = $sale->ticket_name ?? ($sale->ticket?->name ?? 'Tiket Reguler');
                $paidDate = $sale->paid_at?->format('Y-m-d') ?? $sale->created_at?->format('Y-m-d') ?? '-';

                echo '<tr>'
                    .'<td>'.($rowNumber++).'</td>'
                    .'<td>'.$esc($paidDate).'</td>'
                    .'<td>'.$esc($sale->event?->name ?? '-').'</td>'
                    .'<td>Penjualan Tiket</td>'
                    .'<td>INCOME</td>'
                    .'<td>Otomatis Sistem</td>'
                    .'<td>'.$esc('Tiket '.$ticketName.' - '.($sale->participant?->name ?? 'Peserta')).'</td>'
                    .'<td>'.(float) $sale->amount.'</td>'
                    .'<td>'.$esc('Order ID: '.($sale->order_id ?? '-')).'</td>'
                    .'</tr>';
            }

            foreach ($records as $record) {
                $txDate = $record->transaction_date ? Carbon::parse($record->transaction_date)->format('Y-m-d') : '-';

                echo '<tr>'
                    .'<td>'.($rowNumber++).'</td>'
                    .'<td>'.$esc($txDate).'</td>'
                    .'<td>'.$esc($record->event?->name ?? '-').'</td>'
                    .'<td>'.$esc($record->category?->name ?? '-').'</td>'
                    .'<td>'.$esc(strtoupper((string) $record->type)).'</td>'
                    .'<td>Input Manual</td>'
                    .'<td>'.$esc($record->transaction_name).'</td>'
                    .'<td>'.(float) $record->amount.'</td>'
                    .'<td>'.$esc($record->description ?? '-').'</td>'
                    .'</tr>';
            }

            echo '<tr><td colspan="9"></td></tr>';
            echo '<tr style="background-color:#F1F5F9;font-weight:bold;"><td colspan="9">RINGKASAN KEUANGAN</td></tr>';
            echo '<tr><td colspan="7">Total Pemasukan Tiket</td><td colspan="2">'.$totalTicketIncome.'</td></tr>';
            echo '<tr><td colspan="7">Total Pemasukan Manual</td><td colspan="2">'.$totalManualIncome.'</td></tr>';
            echo '<tr><td colspan="7">Total Pengeluaran</td><td colspan="2">'.$totalExpense.'</td></tr>';
            echo '<tr style="font-weight:bold;"><td colspan="7">Sisa Saldo Kas (Net)</td><td colspan="2">'.$netBalance.'</td></tr>';
            echo '</tbody></table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    /**
     * Organizer Feedback Analytics & Recap View.
     */
    public function feedbacksIndex(Request $request): View
    {
        $rating = $request->query('rating');

        $myEvents = $this->getOrganizerEventsQuery()->orderBy('name')->get();
        $myEventIds = $myEvents->pluck('id');
        $eventId = $this->resolveOwnedEventId($request, $myEventIds);

        $baseQuery = EventFeedback::whereIn('event_id', $myEventIds);
        if ($eventId) {
            $baseQuery->where('event_id', $eventId);
        }

        $totalFeedbacks = (int) (clone $baseQuery)->count();
        $averageRating = $totalFeedbacks > 0
            ? round((float) (clone $baseQuery)->avg('rating'), 1)
            : 0.0;
        $positiveCount = (int) (clone $baseQuery)->where('rating', '>=', 4)->count();
        $positivePercentage = $totalFeedbacks > 0
            ? (int) round(($positiveCount / $totalFeedbacks) * 100)
            : 0;

        $rawCounts = (clone $baseQuery)
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $ratingDistribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = (int) ($rawCounts[$star] ?? 0);
            $ratingDistribution[$star] = [
                'count' => $count,
                'percentage' => $totalFeedbacks > 0 ? (int) round(($count / $totalFeedbacks) * 100) : 0,
            ];
        }

        $listQuery = (clone $baseQuery)
            ->with(['event', 'participant', 'registration.ticket']);

        if ($rating && in_array((int) $rating, [1, 2, 3, 4, 5], true)) {
            $listQuery->where('rating', (int) $rating);
        }

        $feedbacks = $listQuery->latest()->paginate(12)->withQueryString();

        return view('organizer.feedbacks.index', compact(
            'feedbacks',
            'myEvents',
            'eventId',
            'rating',
            'totalFeedbacks',
            'averageRating',
            'positiveCount',
            'positivePercentage',
            'ratingDistribution'
        ));
    }

    /**
     * Prevent CSV formula injection when exporting user-supplied text.
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        $text = (string) ($value ?? '');
        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }
}
