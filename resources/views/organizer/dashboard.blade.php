@extends('layouts.organizer')

@section('title', 'Organizer Dashboard - PlanEvent')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="space-y-8">

    <!-- Organizer Event Start Reminder Banner (Shown if an event is about to start or past start time without being started) -->
    @if (isset($pendingStartEvents) && $pendingStartEvents->isNotEmpty())
        <div class="space-y-3">
            @foreach ($pendingStartEvents as $dueEvent)
                @php
                    $dueTime = $dueEvent->start_time ? date('H:i', strtotime($dueEvent->start_time)) : '00:00';
                    $isPastStart = now()->greaterThan(\Carbon\Carbon::parse($dueEvent->event_date->format('Y-m-d').' '.($dueEvent->start_time ?: '00:00:00')));
                @endphp
                <div class="p-4 sm:p-5 rounded-3xl {{ $isPastStart ? 'bg-rose-50 border-2 border-rose-300 text-rose-950' : 'bg-amber-50 border-2 border-amber-300 text-amber-950' }} flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="text-2xl flex-shrink-0 {{ $isPastStart ? 'animate-bounce' : '' }}">{{ $isPastStart ? '⏰' : '🔔' }}</span>
                        <div class="space-y-0.5">
                            <span class="text-[10px] font-black uppercase tracking-wider {{ $isPastStart ? 'text-rose-700' : 'text-amber-700' }} block">
                                {{ $isPastStart ? 'Event Belum Dimulai (Lewat Jadwal)' : 'Pengingat Event Segera Dimulai' }}
                            </span>
                            <h3 class="text-sm sm:text-base font-extrabold">
                                {{ $dueEvent->name }} — Pukul {{ $dueTime }}
                            </h3>
                            <p class="text-xs opacity-90">
                                {{ $isPastStart ? 'Jadwal mulai sudah tiba! Jangan lupa tekan tombol Mulai Event agar status aktif dan peserta mendapatkan notifikasi.' : 'Event Anda akan segera dimulai. Siapkan gate & tekan tombol Mulai Event saat acara dibuka.' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-shrink-0">
                        <form action="{{ route('organizer.events.start', $dueEvent->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-xs transition cursor-pointer whitespace-nowrap">
                                ▶ Mulai Event Sekarang
                            </button>
                        </form>
                        <a href="{{ route('organizer.events.show', $dueEvent->id) }}"
                           class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-800 text-xs font-bold transition whitespace-nowrap">
                            Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Top Hero Banner -->
    <div class="bg-[#141414] rounded-3xl p-6 sm:p-8 text-white border border-slate-800 relative overflow-hidden scroll-pop shadow-xs">
        <div class="pointer-events-none absolute -right-16 -top-16 w-72 h-72 rounded-full bg-[#FF4F17]/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-16 -bottom-16 w-64 h-64 rounded-full bg-orange-400/5 blur-3xl"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Halo, {{ Auth::user()->name }}! 👋
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Kelola event, pantau pendaftaran peserta, atur rundown kegiatan, dan kelola anggaran keuangan Anda secara terpadu.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('organizer.events.create') }}" 
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Buat Event Baru</span>
                </a>
                <a href="{{ route('organizer.checkin.index') }}" 
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs sm:text-sm font-bold border border-white/15 shadow-2xs transition whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    <span>Check-in Scanner</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Key Statistic Cards with Glassmorphism & Hover Pop -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Events -->
        <div class="glass-panel card-hover rounded-2xl p-5 scroll-pop-scale delay-75">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Event</span>
                <div class="w-9 h-9 rounded-xl bg-black/5 text-[#141414] flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-extrabold text-[#141414]">{{ $totalEvents }}</div>
                <div class="flex items-center gap-2 mt-1 text-xs">
                    <span class="text-emerald-600 font-bold">{{ $publishedEvents }} Published</span>
                    <span class="text-slate-300">·</span>
                    <span class="text-slate-500 font-medium">{{ $draftEvents }} Draft</span>
                </div>
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="glass-panel card-hover rounded-2xl p-5 scroll-pop-scale delay-100">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pendaftar / Tiket</span>
                <div class="w-9 h-9 rounded-xl bg-black/5 text-[#141414] flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-extrabold text-[#141414]">{{ $totalRegistrations }}</div>
                <div class="flex items-center gap-2 mt-1 text-xs">
                    <span class="text-emerald-600 font-bold">{{ $confirmedRegistrations }} Confirmed</span>
                    <span class="text-slate-300">·</span>
                    <span class="text-amber-600 font-bold">{{ $pendingRegistrations }} Pending</span>
                </div>
            </div>
        </div>

        <!-- Budget Balance -->
        <div class="glass-panel card-hover rounded-2xl p-5 scroll-pop-scale delay-150">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Saldo Anggaran</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-extrabold {{ $budgetBalance >= 0 ? 'text-[#141414]' : 'text-rose-600' }}">
                    Rp {{ number_format($budgetBalance, 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-2 mt-1 text-xs text-slate-500 font-medium">
                    <span>Masuk: Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="glass-panel card-hover rounded-2xl p-5 scroll-pop-scale delay-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tugas Panitia</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-extrabold text-[#141414]">{{ $pendingTasksCount }}</div>
                <div class="flex items-center gap-2 mt-1 text-xs text-amber-600 font-semibold">
                    <span>Perlu diselesaikan</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Main Grid Content: Recent Events & Registrations -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Recent Events (8 of 12) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Events Section -->
            <div class="glass-panel rounded-3xl p-6 sm:p-7 space-y-5 scroll-pop delay-150">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#141414]">Event Terbaru</h2>
                        <p class="text-xs text-slate-500 font-normal mt-0.5">Daftar event yang Anda kelola</p>
                    </div>
                    <a href="{{ route('organizer.events.index') }}" class="text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B] inline-flex items-center gap-1">
                        <span>Lihat Semua</span>
                        <span>→</span>
                    </a>
                </div>

                @if ($recentEvents->count() > 0)
                    <div class="space-y-3">
                        @foreach ($recentEvents as $event)
                            <div class="border border-[#E2E8F0] hover:border-[#141414] rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition hover:bg-white/80 hover:shadow-xs">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0 border border-[#E2E8F0] shadow-xs">
                                        @if ($event->image)
                                            <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-xs">
                                                {{ strtoupper(substr($event->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-sm font-bold text-[#141414] truncate">{{ $event->name }}</h4>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $event->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                                {{ $event->status }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs text-slate-500 mt-1">
                                            <span>📅 {{ $event->event_date ? $event->event_date->format('d M Y') : '-' }}</span>
                                            <span>📍 {{ $event->location }}</span>
                                            <span>👥 {{ $event->registration->count() }} Pendaftar</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 self-end sm:self-center">
                                    <a href="{{ route('organizer.events.show', $event->id) }}" 
                                       class="px-3.5 py-1.5 rounded-xl bg-black/5 hover:bg-[#FF4F17] hover:text-white text-[#141414] text-xs font-bold transition shadow-xs">
                                        Kelola Event
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 border-2 border-dashed border-[#E2E8F0] rounded-2xl bg-white/40">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <h4 class="text-sm font-bold text-[#141414]">Belum ada event yang dibuat</h4>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Mulai rencanakan dan buat pengalaman event pertama Anda sekarang.</p>
                        <a href="{{ route('organizer.events.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#FF4F17] hover:bg-[#E03E0B] text-white rounded-xl text-xs font-bold transition shadow-xs">
                            <span>+ Buat Event Sekarang</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Recent Registrations Section -->
            <div class="glass-panel rounded-3xl p-6 sm:p-7 space-y-5 scroll-pop delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#141414]">Pendaftaran Peserta Terbaru</h2>
                        <p class="text-xs text-slate-500 font-normal mt-0.5">Peserta yang baru mendaftar tiket</p>
                    </div>
                    <a href="{{ route('organizer.participants.index') }}" class="text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B] inline-flex items-center gap-1">
                        <span>Semua Peserta</span>
                        <span>→</span>
                    </a>
                </div>

                @if ($recentRegistrations->count() > 0)
                    <div class="divide-y divide-[#E2E8F0]">
                        @foreach ($recentRegistrations as $reg)
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-[#141414] text-white font-bold flex items-center justify-center text-xs flex-shrink-0 shadow-xs">
                                        {{ strtoupper(substr($reg->participant->name ?? 'P', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h5 class="text-xs sm:text-sm font-bold text-[#141414] truncate">{{ $reg->participant->name ?? 'Participant' }}</h5>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $reg->event->name ?? 'Event' }} · {{ $reg->created_at ? $reg->created_at->diffForHumans() : '-' }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold capitalize {{ $reg->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ($reg->status === 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'bg-rose-50 text-rose-700 border border-rose-100') }}">
                                        {{ $reg->status }}
                                    </span>

                                    @if ($reg->status === 'pending')
                                        <form action="{{ route('organizer.participants.status', $reg->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="p-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold cursor-pointer" title="Konfirmasi Tiket">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada peserta yang mendaftar.</p>
                @endif
            </div>

        </div>

        <!-- Right Column: Quick Ops & Tasks (4 of 12) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Quick Actions Hub -->
            <div class="glass-panel rounded-3xl p-6 space-y-3 scroll-pop-right delay-150">
                <h3 class="text-sm font-bold text-[#141414]">Aksi Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('organizer.events.create') }}" 
                       class="w-full flex items-center justify-between p-3 rounded-xl bg-white hover:bg-black/5 hover:text-[#FF4F17] text-slate-700 text-xs font-bold transition group border border-[#E2E8F0] shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-black/5 text-[#141414] flex items-center justify-center">📅</span>
                            <span>Buat Event Baru</span>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#FF4F17]">→</span>
                    </a>

                    <a href="{{ route('organizer.checkin.index') }}" 
                       class="w-full flex items-center justify-between p-3 rounded-xl bg-white hover:bg-black/5 hover:text-[#FF4F17] text-slate-700 text-xs font-bold transition group border border-[#E2E8F0] shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-black/5 text-[#141414] flex items-center justify-center">🎟️</span>
                            <span>Validasi Tiket / Scanner</span>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#FF4F17]">→</span>
                    </a>

                    <a href="{{ route('organizer.budgets.index') }}" 
                       class="w-full flex items-center justify-between p-3 rounded-xl bg-white hover:bg-black/5 hover:text-[#FF4F17] text-slate-700 text-xs font-bold transition group border border-[#E2E8F0] shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-black/5 text-[#141414] flex items-center justify-center">💰</span>
                            <span>Catat Pemasukan / Pengeluaran</span>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#FF4F17]">→</span>
                    </a>

                    <a href="{{ route('organizer.schedules.index') }}" 
                       class="w-full flex items-center justify-between p-3 rounded-xl bg-white hover:bg-black/5 hover:text-[#FF4F17] text-slate-700 text-xs font-bold transition group border border-[#E2E8F0] shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-black/5 text-[#141414] flex items-center justify-center">⏱️</span>
                            <span>Kelola Rundown Acara</span>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#FF4F17]">→</span>
                    </a>
                </div>
            </div>

            <!-- Urgent Tasks Card -->
            <div class="glass-panel rounded-3xl p-6 space-y-4 scroll-pop-right delay-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#141414]">Tugas Panitia</h3>
                    <a href="{{ route('organizer.tasks.index') }}" class="text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B]">Lihat Semua</a>
                </div>

                @if ($upcomingTasks->count() > 0)
                    <div class="space-y-3">
                        @foreach ($upcomingTasks as $task)
                            <div class="p-3 rounded-xl border border-[#E2E8F0] bg-white space-y-2 shadow-xs">
                                <div class="flex items-start justify-between gap-2">
                                    <h5 class="text-xs font-bold text-[#141414]">{{ $task->title }}</h5>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded font-bold uppercase {{ $task->status === 'in_progress' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700' }}">
                                        {{ str_replace('_', ' ', $task->status) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-slate-500">
                                    <span>Tenggat: {{ $task->deadline ? $task->deadline->format('d M') : '-' }}</span>
                                    <span>{{ $task->progress }}% Selesai</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-[#FF4F17] h-1.5 rounded-full" style="width: {{ $task->progress }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 text-center py-6">Tidak ada tugas panitia yang mendesak.</p>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
