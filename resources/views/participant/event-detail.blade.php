@extends('layouts.participant')

@section('title', $event->name . ' - PlanEvent')
@section('breadcrumb', 'Event Detail')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto" x-data="{ saved: false }">
    
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between gap-4 scroll-pop">
        <a href="{{ route('participant.discover') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-indigo-600 transition group">
            <div class="w-8 h-8 rounded-xl bg-white/80 border border-slate-200/80 flex items-center justify-center text-slate-500 group-hover:text-indigo-600 group-hover:border-indigo-200 group-hover:bg-indigo-50/50 shadow-2xs transition">
                <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </div>
            <span>Kembali ke Discover Events</span>
        </a>

        <div class="flex items-center gap-2 sm:gap-3">
            <button type="button" @click="saved = !saved" class="px-3.5 py-2 rounded-xl border border-slate-200/80 bg-white/80 hover:bg-white text-xs font-bold text-slate-700 transition flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4" :class="saved ? 'fill-indigo-600 text-indigo-600' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                <span x-text="saved ? 'Tersimpan' : 'Simpan'">Simpan</span>
            </button>

            <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan event berhasil disalin!');" class="px-3.5 py-2 rounded-xl border border-slate-200/80 bg-white/80 hover:bg-white text-xs font-bold text-slate-700 transition flex items-center gap-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                <span>Bagikan</span>
            </button>
        </div>
    </div>

    <!-- Hero Event Image Banner -->
    <div class="relative h-64 sm:h-80 lg:h-96 rounded-3xl overflow-hidden shadow-xl shadow-indigo-500/5 bg-slate-900 border border-white/80 scroll-pop-scale delay-75">
        <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/20 to-transparent"></div>
        
        <!-- Category & Date Overlay Pills on Image Banner -->
        <div class="absolute bottom-4 sm:bottom-6 left-4 sm:left-6 right-4 sm:right-6 flex flex-wrap items-center justify-between gap-3 text-white">
            <div class="flex items-center gap-2">
                <span class="px-3.5 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs font-extrabold uppercase tracking-wider shadow-sm">
                    {{ $event->category->name ?? 'Event' }}
                </span>
                <span class="px-3.5 py-1 rounded-full bg-indigo-600/90 backdrop-blur-md text-white text-xs font-bold shadow-sm flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $event->event_date->translatedFormat('d M Y') }}</span>
                </span>
            </div>
            
            <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-white/90 bg-black/40 backdrop-blur-md px-3.5 py-1 rounded-full border border-white/10">
                <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>{{ $event->location }}</span>
            </div>
        </div>
    </div>

    <!-- Main Content Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Details & Schedule -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Header: Title & Badges -->
            <div class="space-y-4 scroll-pop delay-100">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight capitalize">
                    {{ $event->name }}
                </h1>

                <!-- Organizer Box Card -->
                @php
                    $organizer = $event->organizer;
                    $isFollowingOrg = $organizer && Auth::check() ? Auth::user()->isFollowing($organizer) : false;
                @endphp
                <div class="mt-4 p-4 rounded-2xl bg-white/80 border border-slate-200/80 shadow-xs flex items-center justify-between gap-4 flex-wrap"
                     x-data="{ 
                         isFollowing: {{ $isFollowingOrg ? 'true' : 'false' }},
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
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-indigo-500 to-violet-600 text-white flex items-center justify-center font-black text-sm overflow-hidden shadow-sm flex-shrink-0">
                            @if ($organizer && $organizer->avatar_url)
                                <img src="{{ $organizer->avatar_url }}" alt="{{ $organizer->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($organizer->name ?? 'EV', 0, 2)) }}
                            @endif
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Penyelenggara Event</span>
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $organizer->name ?? 'Komunitas PlanEvent' }}</h3>
                                @if ($organizer && method_exists($organizer, 'hasVerifiedBadge') && $organizer->hasVerifiedBadge())
                                    <span title="Organizer Terverifikasi" class="text-blue-500 inline-flex flex-shrink-0">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.2 15.6l-4.4-4.4 1.4-1.4 3 3 7-7 1.4 1.4-8.4 8.4z"/></svg>
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs text-slate-500 font-medium block">
                                {{ $organizer ? ($organizer->followers_count ?? 0) . ' pengikut' : 'Official Host' }}
                            </span>
                        </div>
                    </div>

                    @if ($organizer && Auth::check() && Auth::id() !== $organizer->id)
                        <button type="button" 
                                @click="toggleFollow({{ $organizer->id }})"
                                :disabled="loading"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition shadow-2xs active:scale-[0.98] inline-flex items-center gap-1.5 cursor-pointer"
                                :class="isFollowing 
                                    ? 'bg-slate-100 text-slate-700 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 border border-slate-200' 
                                    : 'brand-btn-primary text-white hover:opacity-95'">
                            <span x-show="loading" class="w-3.5 h-3.5 border-2 border-current/30 border-t-current rounded-full animate-spin"></span>
                            <span x-text="isFollowing ? '✓ Mengikuti' : '+ Ikuti Organizer'"></span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Section: Deskripsi Acara -->
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/80 shadow-md shadow-indigo-500/5 space-y-4 scroll-pop delay-150">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight">
                            Deskripsi Acara
                        </h2>
                        <p class="text-xs text-slate-400 font-medium">Informasi lengkap seputar kegiatan ini.</p>
                    </div>
                </div>

                <div class="text-slate-700 text-sm sm:text-base leading-relaxed space-y-3 font-normal whitespace-pre-line pt-2">
                    @if (trim($event->description))
                        <p>{{ $event->description }}</p>
                    @else
                        <p class="text-slate-400 italic">Penyelenggara belum mencantumkan detail deskripsi untuk event ini.</p>
                    @endif
                </div>
            </div>

            <!-- Section: Pilihan Kategori Tiket (Ticket Tiers) -->
            @if ($event->tickets->count() > 0)
                <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/80 shadow-md shadow-indigo-500/5 space-y-5 scroll-pop delay-175">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#FF4F17] flex items-center justify-center font-bold">
                                🎟️
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                    Pilihan Jenis & Kategori Tiket
                                </h3>
                                <p class="text-xs text-slate-400 font-medium">Pilih kategori tiket yang sesuai dengan kebutuhan Anda.</p>
                            </div>
                        </div>

                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                            {{ $event->tickets->count() }} Jenis Tiket
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        @foreach ($event->tickets as $ticket)
                            @php
                                $isSold = $ticket->isSoldOut();
                            @endphp
                            <div class="p-5 rounded-2xl border {{ $isSold ? 'border-slate-200 bg-slate-50/60 opacity-75' : 'border-slate-200/90 bg-white hover:border-[#FF4F17]/50 hover:shadow-md' }} transition flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $ticket->name }}</h4>
                                        @if ($isSold)
                                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-black border border-rose-200">
                                                Habis (Sold Out)
                                            </span>
                                        @elseif ($ticket->hasQuota())
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                                                Sisa {{ $ticket->remainingQuota() }} tiket
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold border border-indigo-200">
                                                Tersedia
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex items-baseline gap-1">
                                        @if ($ticket->price > 0)
                                            <span class="text-xl font-black text-[#FF4F17]">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                                            <span class="text-[11px] text-slate-400 font-semibold">/ peserta</span>
                                        @else
                                            <span class="text-xl font-black text-emerald-600">Gratis</span>
                                            <span class="text-[11px] text-slate-400 font-semibold">/ peserta</span>
                                        @endif
                                    </div>

                                    @if ($ticket->description)
                                        <div class="space-y-1.5 pt-2 border-t border-slate-100">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Fasilitas & Benefit Tiket:</span>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach(preg_split('/[\r\n,]+/', $ticket->description) as $perk)
                                                    @if(trim($perk))
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-orange-50/80 border border-orange-200/60 text-[#FF4F17] text-[11px] font-semibold">
                                                            <svg class="w-3 h-3 flex-shrink-0 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                            <span>{{ trim($perk) }}</span>
                                                        </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-[11px] text-slate-400 font-semibold">
                                        {{ $ticket->quota ? 'Kuota: ' . $ticket->quota . ' kursi' : 'Kuota: Tak terbatas' }}
                                    </span>
                                    @if (! $isSold && ! $isRegistered && ! $event->isCompleted())
                                        <a href="{{ route('participant.event-register', ['id' => $event->id, 'ticket_id' => $ticket->id]) }}" 
                                           class="px-3.5 py-1.5 rounded-xl bg-orange-50 hover:bg-[#FF4F17] text-[#FF4F17] hover:text-white text-xs font-bold transition shadow-2xs">
                                            Pilih Tiket →
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Section: Fasilitas Tiket (What's Included) -->
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/80 shadow-md shadow-indigo-500/5 space-y-4 scroll-pop delay-200">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">
                            Fasilitas & Keuntungan Tiket
                        </h3>
                        <p class="text-xs text-slate-400 font-medium">Benefit resmi yang Anda peroleh sebagai peserta terdaftar.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-2">
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/70 border border-slate-200/70">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Akses Penuh Sesi Acara</h4>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Mengikuti seluruh rangkaian kegiatan dari awal hingga selesai.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/70 border border-slate-200/70">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">E-Tiket & Verifikasi QR Code</h4>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Kode QR instan yang langsung discan petugas tiket di lokasi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/70 border border-slate-200/70">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">E-Sertifikat Partisipasi</h4>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Sertifikat kehadiran resmi dari pihak penyelenggara event.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/70 border border-slate-200/70">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Networking & Komunitas</h4>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Kesempatan terhubung dengan peserta dan komunitas sebidang.</p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($event->hasGuidebook())
                <!-- Section: Buku Panduan Peserta (Guidebook PDF) -->
                <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/80 shadow-md shadow-indigo-500/5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 scroll-pop delay-200">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-2xs">
                            PDF
                        </div>
                        <div class="space-y-0.5 min-w-0">
                            <span class="text-[10px] font-bold text-[#FF4F17] tracking-wider uppercase">Dokumen Resmi Peserta</span>
                            <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                                Buku Panduan Peserta (Guidebook)
                            </h3>
                            <p class="text-xs text-slate-500">
                                Unduh panduan teknis, aturan kegiatan, dan informasi lengkap seputar event ini.
                            </p>
                        </div>
                    </div>

                    <a href="{{ $event->guidebook_url }}" 
                       target="_blank" 
                       download 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#141414] hover:bg-black text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] flex-shrink-0">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh Panduan (PDF)</span>
                    </a>
                </div>
            @endif

            <!-- Section: Rundown & Jadwal Acara -->
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/80 shadow-md shadow-indigo-500/5 space-y-6 scroll-pop delay-250">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-black text-slate-900 tracking-tight">
                                Rundown & Jadwal Acara
                            </h2>
                            <p class="text-xs text-slate-400 font-medium">Susunan agenda resmi dari penyelenggara event.</p>
                        </div>
                    </div>

                    @if ($event->schedules && $event->schedules->count() > 0)
                        <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">
                            {{ $event->schedules->count() }} Sesi Rundown
                        </span>
                    @endif
                </div>

                @if ($event->schedules && $event->schedules->count() > 0)
                    <div class="space-y-4 relative before:absolute before:inset-0 before:left-14 before:w-0.5 before:bg-indigo-100">
                        @foreach ($event->schedules->sortBy('start_time') as $schedule)
                            <div class="flex gap-4 sm:gap-6 relative">
                                <span class="text-xs font-black text-indigo-600 w-14 sm:w-16 pt-2 font-mono">
                                    {{ date('H:i', strtotime($schedule->start_time)) }}
                                </span>
                                <div class="space-y-1.5 bg-white/80 hover:bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs flex-1 transition">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <h4 class="text-sm font-bold text-slate-900">{{ $schedule->title }}</h4>
                                        @if ($schedule->start_time && $schedule->end_time)
                                            <span class="text-[11px] font-semibold text-slate-500 bg-slate-50 px-2.5 py-0.5 rounded-lg border border-slate-200">
                                                {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }} WIB
                                            </span>
                                        @endif
                                    </div>
                                    @if ($schedule->location)
                                        <p class="text-xs text-indigo-600 font-semibold flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>{{ $schedule->location }}</span>
                                        </p>
                                    @endif
                                    @if ($schedule->description)
                                        <p class="text-xs text-slate-600 font-normal leading-relaxed mt-1">{{ $schedule->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 rounded-2xl bg-white/60 border border-slate-200/70 text-center space-y-2">
                        <svg class="w-8 h-8 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs font-semibold text-slate-600">Rundown acara belum dipublikasikan oleh penyelenggara.</p>
                        <p class="text-[11px] text-slate-400">Susunan agenda detail akan diupdate menjelang pelaksanaan event.</p>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right Column: Sticky Ticket Box & Guidelines -->
        <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
            
            <!-- Ticket Checkout Box -->
            <div class="glass-panel rounded-3xl p-6 sm:p-7 border border-white/90 shadow-xl shadow-indigo-500/10 space-y-6 relative overflow-hidden scroll-pop-scale delay-100">
                
                <!-- Status Badge -->
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-extrabold border border-emerald-200/80 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Pendaftaran Dibuka</span>
                    </span>
                </div>

                <!-- Price Block with Clear Hierarchy -->
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Harga Pendaftaran</span>
                    <div class="flex items-baseline gap-1.5 flex-wrap">
                        @if ($event->isMultiTier())
                            <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $event->formattedPriceRange() }}</span>
                        @elseif ($event->price > 0)
                            <span class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                            <span class="text-xs text-slate-400 font-semibold">/ orang</span>
                        @else
                            <span class="text-3xl sm:text-4xl font-black text-emerald-600 tracking-tight">Gratis</span>
                            <span class="text-xs text-slate-400 font-semibold">/ orang</span>
                        @endif
                    </div>
                    @if ($event->isMultiTier())
                        <span class="text-[11px] text-[#FF4F17] font-bold block">Tersedia {{ $event->tickets->count() }} pilihan jenis tiket</span>
                    @endif
                </div>

                <!-- Structured Event Meta Info List -->
                <div class="space-y-3.5 pt-4 border-t border-slate-100">
                    <!-- Date -->
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tanggal Pelaksanaan</span>
                            <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $event->event_date->translatedFormat('l, d F Y') }}</span>
                        </div>
                    </div>

                    <!-- Time -->
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Waktu Sesi</span>
                            <span class="text-xs sm:text-sm font-bold text-slate-800">
                                {{ date('H:i', strtotime($event->start_time)) }}
                                @if($event->end_time)
                                    – {{ date('H:i', strtotime($event->end_time)) }} WIB
                                @else
                                    WIB – Selesai
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Location / Venue -->
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Lokasi & Venue</span>
                            <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $event->location }}</span>
                        </div>
                    </div>

                    <!-- Event Type / Participation -->
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tipe Kegiatan</span>
                            <span class="text-xs sm:text-sm font-bold text-slate-800">
                                @if(stripos($event->location, 'online') !== false || stripos($event->location, 'zoom') !== false)
                                    Acara Daring (Online Event)
                                @else
                                    Tatap Muka Langsung (In-Person Event)
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Registration Primary Action CTA -->
                <div class="pt-2">
                    @if ($event->hasQuota())
                        <div class="mb-3 p-3 rounded-2xl {{ $event->isSoldOut() ? 'bg-rose-50 border border-rose-200 text-rose-800' : 'bg-orange-50 border border-orange-200 text-orange-900' }} flex items-center justify-between text-xs font-bold">
                            <span class="flex items-center gap-1.5">
                                <span>👥 Kuota Peserta:</span>
                            </span>
                            <span>
                                @if ($event->isSoldOut())
                                    <span class="text-rose-600 font-black">Kuota Penuh ({{ $event->quota }} Kursi)</span>
                                @else
                                    <span>Tersisa <strong class="text-orange-600 font-black">{{ $event->remainingQuota() }}</strong> dari {{ $event->quota }} tiket</span>
                                @endif
                            </span>
                        </div>
                    @endif

                    @if ($isRegistered)
                        <div class="space-y-2">
                            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Anda sudah terdaftar di event ini</span>
                            </div>
                            <a href="{{ route('participant.my-events') }}" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-4 rounded-2xl shadow-md text-sm transition flex items-center justify-center gap-2">
                                <span>Buka Tiket Saya (QR Code)</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    @elseif ($event->isCompleted())
                        <div class="p-4 rounded-2xl bg-slate-100 border border-slate-300 text-center space-y-1">
                            <span class="text-xs font-black text-slate-800 uppercase tracking-wider block">🏁 Event Telah Selesai</span>
                            <span class="text-[11px] text-slate-500 font-medium block">Penyelenggaraan acara telah berakhir dan pendaftaran ditutup.</span>
                        </div>
                    @elseif ($event->isSoldOut())
                        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-center space-y-1">
                            <span class="text-xs font-black text-rose-800 uppercase tracking-wider block">🚫 Kuota Pendaftaran Penuh</span>
                            <span class="text-[11px] text-rose-600 font-medium block">Seluruh kuota tiket telah terisi penuh.</span>
                        </div>
                    @else
                        <a href="{{ route('participant.event-register', $event->id) }}" class="w-full brand-btn-primary text-white font-extrabold py-4 rounded-2xl shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 text-sm transition duration-200 flex items-center justify-center gap-2 text-center">
                            <span>Daftar Event Ini</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @endif
                </div>

                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-[11px] text-slate-400 font-medium">
                    <p class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>E-Tiket resmi dengan QR Code anti-pemalsuan</span>
                    </p>
                    <p class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Tiket langsung aktif di profil setelah pendaftaran</span>
                    </p>
                </div>

            </div>

            <!-- Card Informasi Penting (Guidelines) -->
            <div class="glass-panel rounded-3xl p-6 border border-white/80 shadow-md shadow-indigo-500/5 space-y-3.5 scroll-pop delay-150">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Informasi Penting</h4>
                </div>

                <ul class="text-xs text-slate-600 font-medium space-y-2 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <span class="text-indigo-600 font-bold">•</span>
                        <span>Harap hadir di lokasi minimal 15-30 menit sebelum sesi dimulai untuk proses check-in tiket.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-indigo-600 font-bold">•</span>
                        <span>Siapkan QR code e-tiket Anda (bisa dari layar HP) agar memudahkan pemindaian oleh panitia.</span>
                    </li>
                </ul>

                <div class="pt-2 border-t border-slate-100">
                    <button type="button" 
                            onclick="window.openSupportChat ? window.openSupportChat() : window.dispatchEvent(new CustomEvent('open-support-chat'))" 
                            class="text-xs font-bold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1 transition">
                        <span>Punya pertanyaan seputar event? Tanya CS Support →</span>
                    </button>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
