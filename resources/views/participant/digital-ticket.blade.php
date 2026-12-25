@extends('layouts.participant')

@php
    $event = $registration->event;
    $user = $registration->participant ?? Auth::user();
    $passCode = $registration->eventPass->pass_code ?? ('PE-' . ($event->event_date ? $event->event_date->format('ymd') : now()->format('ymd')) . '-' . str_pad((string)$registration->id, 4, '0', STR_PAD_LEFT));
    $startTimeStr = $event->start_time ? date('g:i A', strtotime($event->start_time)) : '9:00 AM';
    $endTimeStr = $event->end_time ? date('g:i A', strtotime($event->end_time)) : '5:00 PM';
    $doorsOpenStr = $startTimeStr;
    $qrData = $registration->eventPass->qr_token ?? $passCode;
    $checkin = $registration->eventPass?->checkin;
    $isCheckedIn = (bool) $checkin;
    $ticketName = $registration->ticket_name ?? ($registration->ticket->name ?? 'Tiket Masuk (Reguler)');
    $isVip = (bool) preg_match('/vip|premium|vvip/i', $ticketName);

    // Google Calendar Link generator
    $gEventDate = $event->event_date ? $event->event_date->format('Ymd') : date('Ymd');
    $gStartTime = $event->start_time ? date('His', strtotime($event->start_time)) : '090000';
    $gEndTime = $event->end_time ? date('His', strtotime($event->end_time)) : '170000';
    $gDates = $gEventDate . 'T' . $gStartTime . '/' . $gEventDate . 'T' . $gEndTime;
    $googleCalendarUrl = 'https://calendar.google.com/calendar/render?' . http_build_query([
        'action' => 'TEMPLATE',
        'text' => $event->name,
        'dates' => $gDates,
        'details' => strip_tags(($event->description ? $event->description . "\n\n" : '') . 'Tiket Masuk PlanEvent - Pass Code: ' . $passCode . ' (' . $ticketName . ')'),
        'location' => $event->location ?? '',
        'ctz' => 'Asia/Jakarta',
    ]);
@endphp

@section('title', 'Your Digital Ticket - ' . $event->name . ' - PlanEvent')
@section('breadcrumb', 'Digital Ticket')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto"
     x-data="{
         isCheckedIn: {{ $isCheckedIn ? 'true' : 'false' }},
         pollInterval: null,
         init() {
             if (!this.isCheckedIn) {
                 this.pollInterval = setInterval(() => {
                     fetch('{{ route('participant.digital-ticket.status', $registration->id) }}', {
                         headers: { 'Accept': 'application/json' }
                     })
                     .then(res => res.json())
                     .then(data => {
                         if (data.checked_in) {
                             clearInterval(this.pollInterval);
                             window.location.reload();
                         }
                     })
                     .catch(() => {});
                 }, 3500);
             }
         }
     }">
    
    <!-- Header with Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div class="space-y-1">
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                Your digital ticket
            </h1>
            <p class="text-slate-500 text-sm font-medium">
                Your pass to a day of ideas and connection.
            </p>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            <!-- Download PDF Button -->
            <button type="button" onclick="window.print()" class="brand-btn-primary text-white font-bold px-5 py-3 rounded-xl text-xs sm:text-sm shadow-md inline-flex items-center gap-2 transition hover:opacity-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Download PDF</span>
            </button>

            <!-- Print Ticket Button -->
            <button type="button" onclick="window.print()" class="bg-white hover:bg-slate-50 text-slate-700 font-bold px-5 py-3 rounded-xl text-xs sm:text-sm border border-slate-200/90 shadow-2xs inline-flex items-center gap-2 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Print ticket</span>
            </button>
        </div>
    </div>

    <!-- Main 2-Column Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Primary Digital Ticket Pass -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden ticket-container">
                
                <!-- Ticket Hero Image Header -->
                <div class="relative h-64 sm:h-76 w-full bg-slate-900 overflow-hidden">
                    <img src="{{ $event->image ? (str_starts_with($event->image, 'http') ? $event->image : '/' . ltrim($event->image, '/')) : '/images/featured_event.jpg' }}" alt="{{ $event->name }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='/images/featured_event.jpg';">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                </div>

                <!-- Ticket Upper Body -->
                <div class="p-6 sm:p-8 sm:pb-6 space-y-6">
                    
                    <!-- Top Brand + Status Pill -->
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-11 h-11 flex items-center justify-center overflow-hidden">
                                <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                            </div>
                            <span class="text-base font-extrabold tracking-tight text-slate-900">PlanEvent</span>
                        </div>

                        @if ($isCheckedIn)
                            <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-500 text-white text-xs font-black shadow-sm ring-4 ring-emerald-500/20">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>✓ SUDAH DI-SCAN · {{ $ticketName }}</span>
                            </div>
                        @else
                            <span class="px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/90 shadow-2xs">
                                Valid · {{ $ticketName }}
                            </span>
                        @endif
                    </div>

                    @if ($isCheckedIn)
                        <!-- Prominent Verification Banner for Participant -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-500/10 border-2 border-emerald-500 text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-black text-xl flex-shrink-0 shadow-md">
                                    ✓
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-sm sm:text-base font-black text-emerald-900 tracking-tight">
                                            TIKET TELAH BERHASIL DI-SCAN!
                                        </h4>
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-600 text-white text-[10px] font-black uppercase tracking-wider">
                                            Terverifikasi Masuk
                                        </span>
                                    </div>
                                    <p class="text-xs text-emerald-800 font-medium leading-relaxed">
                                        Tiket masuk Anda telah divalidasi oleh staf gate pada <strong>{{ $checkin->checked_in_at->translatedFormat('d F Y · H:i') }} WIB</strong>.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-start sm:self-auto flex-shrink-0">
                                <span class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-black border border-emerald-200 shadow-2xs flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Presensi Selesai</span>
                                </span>
                            </div>
                        </div>
                    @endif

                    <!-- Event Title -->
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight leading-tight">
                        {{ $event->name }}
                    </h2>

                    <!-- Event Schedule & Location Details -->
                    <div class="space-y-2 text-xs sm:text-sm font-medium text-slate-600">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $event->event_date ? $event->event_date->format('l, F j, Y') : 'Date TBA' }} · {{ $startTimeStr }} – {{ $endTimeStr }} PST</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                    </div>

                    <!-- Attendee & Registration Information Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-0.5">
                                ATTENDEE
                            </span>
                            <div class="flex items-center gap-1.5">
                                <span class="text-sm font-extrabold text-slate-900 block">
                                    {{ $user->name }}
                                </span>
                                @if (method_exists($user, 'hasVerifiedBadge') && $user->hasVerifiedBadge())
                                    <span title="Verified Attendee" class="text-blue-500 inline-flex flex-shrink-0">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.2 15.6l-4.4-4.4 1.4-1.4 3 3 7-7 1.4 1.4-8.4 8.4z"/>
                                        </svg>
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs text-slate-500 font-medium block">
                                {{ $user->email }}
                            </span>
                        </div>

                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-0.5">
                                REGISTRATION ID
                            </span>
                            <span class="text-sm font-extrabold text-slate-900 font-mono tracking-tight block">
                                {{ $passCode }}
                            </span>
                            <span class="text-xs text-slate-500 font-medium block">
                                1 attendee · {{ $ticketName }} ({{ $registration->amount > 0 ? 'Paid Rp ' . number_format($registration->amount, 0, ',', '.') : 'Gratis' }})
                            </span>
                        </div>
                    </div>

                </div>

                <!-- Authentic Ticket Tear / Cutout Notches & Dashed Line -->
                <div class="relative flex items-center justify-between my-2">
                    <div class="w-5 h-8 bg-slate-50 rounded-r-full border-r border-y border-slate-200/80 -ml-0.5"></div>
                    <div class="flex-1 border-t-2 border-dashed border-slate-200 mx-2"></div>
                    <div class="w-5 h-8 bg-slate-50 rounded-l-full border-l border-y border-slate-200/80 -mr-0.5"></div>
                </div>

                <!-- Ticket Lower Body: QR Code & Check-in Details -->
                <div class="p-6 sm:p-8 sm:pt-4 flex flex-col sm:flex-row items-center sm:items-start gap-6 sm:gap-8">
                    
                    <!-- QR Code Container with Verification Stamp Overlay -->
                    <div class="relative p-3 bg-white rounded-2xl border border-slate-200/90 shadow-sm flex-shrink-0 overflow-hidden">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($qrData) }}" alt="Ticket QR Code" class="w-36 h-36 rounded-lg block {{ $isCheckedIn ? 'opacity-35 grayscale-[20%]' : '' }}">
                        
                        @if ($isCheckedIn)
                            <!-- Verification Stamp Overlay -->
                            <div class="absolute inset-0 bg-emerald-950/20 backdrop-blur-[1px] flex flex-col items-center justify-center p-2 text-center pointer-events-none">
                                <div class="border-2 border-emerald-500 bg-emerald-600 text-white px-3 py-1 rounded-xl text-xs font-black tracking-widest uppercase rotate-[-10deg] shadow-lg flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    <span>DI-SCAN</span>
                                </div>
                                <span class="text-[10px] font-black text-emerald-900 bg-white/90 px-2 py-0.5 rounded-md mt-1.5 font-mono shadow-xs">
                                    {{ $checkin->checked_in_at->format('H:i') }} WIB
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Instructions & Code -->
                    <div class="space-y-3 text-center sm:text-left flex-1 min-w-0">
                        @if ($isCheckedIn)
                            <div class="space-y-1">
                                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600 block">
                                    STATUS TIKET DIGITAL
                                </span>
                                <h3 class="text-xl font-black text-slate-900 flex items-center gap-2 justify-center sm:justify-start">
                                    <span>Kehadiran Terverifikasi</span>
                                    <span class="text-emerald-500">✓</span>
                                </h3>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">
                                Tiket Anda telah dipindai dan dicatat masuk oleh staf gate. Tunjukkan tanda status ini jika panitia meminta verifikasi ulang selama acara berlangsung.
                            </p>

                            <div class="pt-1 flex items-center gap-2 justify-center sm:justify-start flex-wrap">
                                <span class="inline-block text-sm sm:text-base font-extrabold font-mono text-emerald-700 bg-emerald-50 px-3.5 py-1.5 rounded-xl border border-emerald-200">
                                    {{ $passCode }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-100/70 px-3 py-1.5 rounded-xl">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Scan: {{ $checkin->checked_in_at->format('H:i:s') }} WIB</span>
                                </span>
                            </div>
                        @else
                            <h3 class="text-lg font-black text-slate-900">
                                Ready for check-in
                            </h3>

                            <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                                Show this code at the entrance. Keep your ticket private and bring a photo ID that matches the attendee name.
                            </p>

                            <div class="pt-1">
                                <span class="inline-block text-sm sm:text-base font-extrabold font-mono text-indigo-600 bg-indigo-50/80 px-3.5 py-1.5 rounded-xl border border-indigo-100">
                                    {{ $passCode }}
                                </span>
                            </div>
                        @endif
                    </div>

                </div>

            </div>
        </div>

        <!-- Right Column: Sidebar Auxiliary Cards -->
        <div class="lg:col-span-4 space-y-6 sidebar-cards no-print">
            
            <!-- Card 1: Make a day of it / Tambahkan ke Kalender -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-4">
                <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>

                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-slate-900">Tambahkan ke Kalender</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        Pintu dibuka pukul {{ $doorsOpenStr }}. Simpan jadwal ke kalender agar Anda tidak ketinggalan acara.
                    </p>
                </div>

                <div class="space-y-2 pt-1">
                    <!-- Google Calendar (Direct 1-Click Sync) -->
                    <a href="{{ $googleCalendarUrl }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="w-full brand-btn-primary text-white font-bold py-3 px-4 rounded-xl text-xs shadow-md inline-flex items-center justify-center gap-2 transition hover:opacity-95 text-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 002 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5z"/>
                        </svg>
                        <span>Google Calendar</span>
                        <span class="text-[10px] opacity-80">↗</span>
                    </a>

                    <!-- Apple / Outlook / iCal File Download -->
                    <a href="{{ route('participant.event-calendar', $registration->id) }}" 
                       class="w-full bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold py-2.5 px-4 rounded-xl text-xs border border-slate-200/90 shadow-2xs inline-flex items-center justify-center gap-2 transition text-center">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh File iCal (.ics)</span>
                    </a>
                </div>
            </div>

            <!-- Card 2: Your ticket, anywhere -->
            <div class="bg-indigo-50/70 border border-indigo-100 rounded-3xl p-6 sm:p-7 space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-white text-indigo-600 shadow-2xs flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                </div>

                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-slate-900">Your ticket, anywhere</h3>
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        Download the PDF before you go, so you can check in even without an internet connection.
                    </p>
                </div>
            </div>

            <!-- Card 3: Need a hand? & Organizer Connection -->
            @php
                $organizer = $event->organizer;
                $isOrganizerFollowing = $organizer && Auth::check() ? Auth::user()->isFollowing($organizer) : false;
            @endphp
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-3.5"
                 x-data="{ 
                     isFollowing: {{ $isOrganizerFollowing ? 'true' : 'false' }},
                     loading: false,
                     toggleFollow(orgId) {
                         if (!orgId || this.loading) return;
                         this.loading = true;
                         fetch(`/users/${orgId}/follow`, {
                             method: 'POST',
                             headers: {
                                 'Content-Type': 'application/json',
                                 'Accept': 'application/json',
                                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                             }
                         })
                         .then(r => r.json())
                         .then(data => {
                             this.loading = false;
                             if (data.success) {
                                 this.isFollowing = data.is_following;
                             }
                         })
                         .catch(() => { this.loading = false; });
                     }
                 }">
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-extrabold text-slate-900">Need a hand?</h3>
                        @if ($organizer && method_exists($organizer, 'hasVerifiedBadge') && $organizer->hasVerifiedBadge())
                            <span title="Verified Organizer" class="text-blue-500 inline-flex flex-shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.2 15.6l-4.4-4.4 1.4-1.4 3 3 7-7 1.4 1.4-8.4 8.4z"/></svg>
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed">
                        {{ $organizer->name ?? 'Studio Collective' }} can help with accessibility or event questions.
                    </p>
                </div>

                @if ($organizer && Auth::check() && Auth::id() !== $organizer->id)
                    <div class="pt-0.5">
                        <button type="button" 
                                @click="toggleFollow({{ $organizer->id }})"
                                :disabled="loading"
                                class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition shadow-2xs active:scale-[0.98] inline-flex items-center justify-center gap-2"
                                :class="isFollowing 
                                    ? 'bg-slate-100 text-slate-700 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 border border-slate-200' 
                                    : 'brand-btn-primary text-white hover:opacity-95'">
                            <span x-show="loading" class="w-3.5 h-3.5 border-2 border-current/30 border-t-current rounded-full animate-spin"></span>
                            <span x-text="isFollowing ? '✓ Following Organizer' : '+ Follow Organizer'"></span>
                        </button>
                    </div>
                @endif

                <a href="{{ route('participant.tickets.create') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800 transition pt-1">
                    <span>Contact support / organizer</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

            <!-- Navigation Link back to My Events -->
            <div class="pt-2 text-center">
                <a href="{{ route('participant.my-events') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Back to all My Events</span>
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
