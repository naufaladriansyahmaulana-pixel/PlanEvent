@extends('layouts.participant')

@section('title', 'My Events - PlanEvent')
@section('breadcrumb', 'My Events')

@section('content')
@php
    $upcomingRegistrations = $registrations->filter(function($r) {
        return $r->event && ($r->event->event_date ? $r->event->event_date->isFuture() || $r->event->event_date->isToday() : true);
    });
    $pastRegistrations = $registrations->filter(function($r) {
        return $r->event && $r->event->event_date && $r->event->event_date->isPast() && !$r->event->event_date->isToday();
    });

    $upcomingCount = $upcomingRegistrations->count();
    $pastCount = $pastRegistrations->count();
    $savedCount = 0;
@endphp

<div class="space-y-8" x-data="{ activeTab: 'upcoming' }">
    
    <!-- Top Header: Title & Discover Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                {{ __('Your plans, all in one place') }}
            </h1>
        </div>

        <div>
            <a href="{{ route('participant.discover') }}" class="brand-btn-primary text-white font-bold px-5 py-3 rounded-xl text-xs sm:text-sm shadow-md inline-flex items-center gap-2 transition hover:opacity-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.243 7.757l-2.121 6.364-6.364 2.121 2.121-6.364 6.364-2.121z"/>
                </svg>
                <span>{{ __('Discover events') }}</span>
            </a>
        </div>
    </div>

    <!-- 3 Summary Stat Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Card 1: Upcoming events -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50/90 text-indigo-600 flex items-center justify-center shrink-0 shadow-2xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 leading-none">
                    {{ $upcomingCount }}
                </div>
                <div class="text-xs font-semibold text-slate-500 mt-1">
                    {{ __('Upcoming events') }}
                </div>
            </div>
        </div>

        <!-- Card 2: Saved events -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50/90 text-indigo-600 flex items-center justify-center shrink-0 shadow-2xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 leading-none">
                    {{ $savedCount }}
                </div>
                <div class="text-xs font-semibold text-slate-500 mt-1">
                    {{ __('Saved events') }}
                </div>
            </div>
        </div>

        <!-- Card 3: Past experiences -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50/90 text-indigo-600 flex items-center justify-center shrink-0 shadow-2xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 leading-none">
                    {{ $pastCount }}
                </div>
                <div class="text-xs font-semibold text-slate-500 mt-1">
                    {{ __('Past experiences') }}
                </div>
            </div>
        </div>

    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-6 border-b border-slate-200/80 pb-3 text-sm">
        <button type="button" @click="activeTab = 'upcoming'" :class="activeTab === 'upcoming' ? 'text-indigo-600 font-extrabold border-b-2 border-indigo-600 -mb-3 pb-3' : 'text-slate-500 hover:text-slate-800 font-bold'" class="transition">
            {{ __('Upcoming') }} ({{ $upcomingCount }})
        </button>
        <button type="button" @click="activeTab = 'past'" :class="activeTab === 'past' ? 'text-indigo-600 font-extrabold border-b-2 border-indigo-600 -mb-3 pb-3' : 'text-slate-500 hover:text-slate-800 font-bold'" class="transition">
            {{ __('Past') }} ({{ $pastCount }})
        </button>
        <button type="button" @click="activeTab = 'saved'" :class="activeTab === 'saved' ? 'text-indigo-600 font-extrabold border-b-2 border-indigo-600 -mb-3 pb-3' : 'text-slate-500 hover:text-slate-800 font-bold'" class="transition">
            {{ __('Saved') }} ({{ $savedCount }})
        </button>
    </div>

    <!-- Registered Event Cards List -->
    <div class="space-y-6" x-show="activeTab === 'upcoming'">
        @forelse ($registrations as $reg)
            @php
                $ev = $reg->event;
                $code = $reg->eventPass->pass_code ?? ('PE-' . ($ev->event_date ? $ev->event_date->format('ymd') : now()->format('ymd')) . '-' . str_pad((string)$reg->id, 4, '0', STR_PAD_LEFT));
                $dateFormatted = $ev->event_date ? $ev->event_date->format('D, M j') : 'Sat, Nov 14';
                $timeFormatted = ($ev->start_time && date('H:i', strtotime($ev->start_time)) !== '00:00') 
                    ? date('g:i A', strtotime($ev->start_time)) . ' PST' 
                    : ($ev->id === 1 ? '9:00 AM PST' : '10:00 AM PST');
                $paidStr = $ev->price > 0 ? '$' . number_format($ev->price, 2) . ' paid' : 'Free admission';
                $imageUrl = $ev->image ? (str_starts_with($ev->image, 'http') ? $ev->image : '/' . ltrim($ev->image, '/')) : '/images/featured_event.jpg';
            @endphp

            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-200/80 shadow-sm card-hover transition">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    
                    <!-- Left: Event Image & Details -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 sm:gap-6 flex-1 min-w-0">
                        <!-- Rigid Event Photo Thumbnail -->
                        <div class="w-full sm:w-56 md:w-60 h-44 sm:h-36 md:h-38 rounded-2xl overflow-hidden bg-slate-100 shrink-0 shadow-2xs border border-slate-100">
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $ev->name }}" 
                                 class="w-full h-full object-cover block"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='/images/featured_event.jpg';">
                        </div>

                        <!-- Core Details -->
                        <div class="space-y-2 flex-1 min-w-0">
                            <!-- Green Pill Badge -->
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/90 inline-block">
                                    Registered
                                </span>
                                @if ($ev->isOngoing())
                                    <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-xs font-extrabold border border-rose-200 animate-pulse inline-block">
                                        🔴 Sedang Berlangsung
                                    </span>
                                @elseif ($ev->isCompleted())
                                    <span class="px-3 py-1 rounded-full bg-slate-900 text-white text-xs font-extrabold inline-block">
                                        🏁 Event Selesai
                                    </span>
                                @endif
                            </div>

                            <!-- Event Title -->
                            <h2 class="text-xl font-bold text-slate-900 leading-snug tracking-tight">
                                {{ $ev->name }}
                            </h2>

                            <!-- Date, Time & Location -->
                            <div class="space-y-1 text-xs font-medium text-slate-500">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $dateFormatted }} · {{ $timeFormatted }}</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate">{{ $ev->location }}</span>
                                </div>
                            </div>

                            <!-- Meta Info Line -->
                            <div class="text-xs text-slate-500 font-medium pt-0.5">
                                General admission · <span class="font-mono text-slate-700 font-semibold">{{ $code }}</span> · {{ $paidStr }}
                            </div>
                        </div>
                    </div>

                    <!-- Right: Action Buttons Column -->
                    <div class="w-full lg:w-52 flex flex-col sm:flex-row lg:flex-col items-stretch gap-2.5 shrink-0 pt-3 lg:pt-0 border-t border-slate-100 lg:border-t-0">
                        @if ($ev->isCompleted())
                            <!-- Feedback & Rating Button -->
                            <a href="{{ route('participant.event-feedback', $reg->id) }}"
                               class="{{ $reg->feedback ? 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-[#FF4F17] hover:bg-[#E03E0B] text-white shadow-md' }} font-extrabold py-3 px-4 rounded-xl text-xs inline-flex items-center justify-center gap-1.5 transition text-center flex-1 lg:flex-none">
                                <span>{{ $reg->feedback ? '✅ Feedback Terkirim' : '⭐ Beri Feedback & Rating' }}</span>
                            </a>

                            @if ($ev->hasCertificate())
                                @if ($reg->feedback)
                                    <a href="{{ route('participant.certificate', $reg->id) }}"
                                       class="bg-slate-900 hover:bg-black text-white font-extrabold py-3 px-4 rounded-xl text-xs shadow-md inline-flex items-center justify-center gap-1.5 transition text-center flex-1 lg:flex-none">
                                        <span>🎓 Unduh E-Sertifikat</span>
                                    </a>
                                @else
                                    <a href="{{ route('participant.event-feedback', $reg->id) }}"
                                       title="Isi feedback & rating terlebih dahulu untuk membuka E-Sertifikat"
                                       class="bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 font-bold py-2.5 px-4 rounded-xl text-[11px] inline-flex items-center justify-center gap-1.5 transition text-center flex-1 lg:flex-none">
                                        <span>🔒 Isi Feedback untuk Sertifikat</span>
                                    </a>
                                @endif
                            @endif
                        @else
                            <!-- View ticket Button -->
                            <a href="{{ route('participant.digital-ticket', $reg->id) }}" class="brand-btn-primary text-white font-bold py-3 px-5 rounded-xl text-xs sm:text-sm shadow-md inline-flex items-center justify-center gap-2 transition hover:opacity-95 text-center flex-1 lg:flex-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
                                </svg>
                                <span>View ticket</span>
                            </a>
                        @endif

                        <!-- Event details Button -->
                        <a href="{{ route('participant.event-detail', $ev->id) }}" class="bg-white hover:bg-slate-50 text-slate-800 font-bold py-3 px-5 rounded-xl text-xs sm:text-sm border border-slate-200/90 shadow-2xs text-center transition flex-1 lg:flex-none">
                            Event details
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-12 border border-slate-200/80 text-center space-y-4 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-2xl font-bold">
                    🎟️
                </div>
                <div class="space-y-1">
                    <h3 class="text-lg font-black text-slate-900">Belum ada tiket terdaftar</h3>
                </div>
                <a href="{{ route('participant.discover') }}" class="brand-btn-primary text-white font-bold px-6 py-3 rounded-xl text-xs inline-block shadow">
                    Jelajahi Event Sekarang
                </a>
            </div>
        @endforelse
    </div>

    <!-- Past Tab Placeholder Content -->
    <div class="space-y-6" x-show="activeTab === 'past'" x-cloak>
        <div class="bg-white rounded-3xl p-12 border border-slate-200/80 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-base font-extrabold text-slate-900">No past events yet</h3>
            <p class="text-xs text-slate-500">Your attended experiences will be archived here.</p>
        </div>
    </div>

    <!-- Saved Tab Placeholder Content -->
    <div class="space-y-6" x-show="activeTab === 'saved'" x-cloak>
        <div class="bg-white rounded-3xl p-12 border border-slate-200/80 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
            </div>
            <h3 class="text-base font-extrabold text-slate-900">Saved events</h3>
            <p class="text-xs text-slate-500">Events you bookmark will appear in this list for easy access.</p>
        </div>
    </div>

    <!-- Bottom Notice Text -->
    <p class="text-xs text-slate-400 font-medium pt-2">
        Need to change your plans? Open an event's details to contact the organizer about cancellations.
    </p>

</div>
@endsection
