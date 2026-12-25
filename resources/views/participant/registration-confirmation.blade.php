@extends('layouts.participant')

@php
    $event = $registration->event;
    $user = $registration->participant ?? Auth::user();
    $passCode = $registration->eventPass->pass_code ?? ('PE-' . ($event->event_date ? $event->event_date->format('ymd') : now()->format('ymd')) . '-' . str_pad((string)$registration->id, 4, '0', STR_PAD_LEFT));
    $startTimeStr = $event->start_time ? date('g:i A', strtotime($event->start_time)) : '9:00 AM';
    $endTimeStr = $event->end_time ? date('g:i A', strtotime($event->end_time)) : '5:00 PM';
    $doorsOpenStr = $startTimeStr;
@endphp

@section('title', "You're going to " . $event->name . ' - PlanEvent')
@section('breadcrumb', 'Registration Confirmation')

@section('content')
<div class="max-w-3xl mx-auto py-4 sm:py-8 space-y-10">

    <!-- Success Checkmark & Heading -->
    <div class="text-center space-y-3">
        <!-- Soft Green Circular Checkmark -->
        <div class="w-20 h-20 rounded-full bg-emerald-50 text-emerald-500 border border-emerald-100 flex items-center justify-center mx-auto shadow-sm transition hover:scale-105 duration-200">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
            You're going to {{ $event->name }}!
        </h1>

        <p class="text-slate-500 text-sm sm:text-base font-medium max-w-xl mx-auto">
            Your registration is confirmed. We've sent your ticket and receipt to <span class="font-bold text-slate-700">{{ $user->email }}</span>.
        </p>
    </div>

    <!-- Registration Confirmation Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
        
        <!-- Top Section: Event Image + Details -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
            <!-- Event Thumbnail -->
            <div class="w-full sm:w-56 h-40 rounded-2xl overflow-hidden bg-slate-100 shrink-0 shadow-sm border border-slate-100">
                <img src="{{ $event->image ? (str_starts_with($event->image, 'http') ? $event->image : '/' . ltrim($event->image, '/')) : '/images/featured_event.jpg' }}" alt="{{ $event->name }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='/images/featured_event.jpg';">
            </div>

            <!-- Event Details -->
            <div class="space-y-3 flex-1 min-w-0">
                <!-- Registration Confirmed Badge -->
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/90 shadow-2xs">
                        Registration confirmed · {{ $registration->ticket_name ?? ($registration->ticket->name ?? 'General admission') }}
                    </span>
                </div>

                <!-- Event Name -->
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 leading-snug">
                    {{ $event->name }}
                </h2>

                <!-- Event Date, Time, Location -->
                <div class="space-y-1.5 text-xs sm:text-sm font-medium text-slate-500">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $event->event_date ? $event->event_date->format('l, F j, Y') : 'Date TBA' }}</span>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $startTimeStr }} – {{ $endTimeStr }} PST</span>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="truncate">{{ $event->location }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider Line -->
        <div class="border-t border-slate-100"></div>

        <!-- Bottom 3-Column Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">
                    ATTENDEE
                </span>
                <span class="text-sm font-extrabold text-slate-900 truncate block">
                    {{ $user->name }}
                </span>
            </div>

            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">
                    REGISTRATION ID
                </span>
                <span class="text-sm font-extrabold text-slate-900 font-mono tracking-tight block">
                    {{ $passCode }}
                </span>
            </div>

            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">
                    TOTAL PAID
                </span>
                <span class="text-sm font-extrabold text-slate-900 block">
                    {{ $registration->amount > 0 ? 'Rp ' . number_format($registration->amount, 0, ',', '.') : 'Gratis' }}
                </span>
            </div>
        </div>

    </div>

    <!-- 3 Action Buttons in Row -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
        <!-- View Digital Ticket Button -->
        <a href="{{ route('participant.digital-ticket', $registration->id) }}" class="w-full sm:w-auto brand-btn-primary text-white font-bold px-6 py-3.5 rounded-xl text-xs sm:text-sm shadow-md inline-flex items-center justify-center gap-2.5 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
            </svg>
            <span>View digital ticket</span>
        </a>

        <!-- Add to Calendar Button -->
        <a href="{{ route('participant.event-calendar', $registration->id) }}" class="w-full sm:w-auto bg-white hover:bg-slate-50 text-slate-700 font-bold px-6 py-3.5 rounded-xl text-xs sm:text-sm border border-slate-200/90 shadow-2xs inline-flex items-center justify-center gap-2.5 transition">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Add to calendar</span>
        </a>

        <!-- Go to My Events Button -->
        <a href="{{ route('participant.my-events') }}" class="w-full sm:w-auto bg-white hover:bg-slate-50 text-slate-700 font-bold px-6 py-3.5 rounded-xl text-xs sm:text-sm border border-slate-200/90 shadow-2xs inline-flex items-center justify-center gap-2 transition">
            <span>Go to My Events</span>
        </a>
    </div>

    <!-- Info Callout Banner -->
    <div class="bg-indigo-50/70 border border-indigo-100/90 rounded-2xl p-5 flex items-start gap-4 text-left shadow-2xs">
        <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
            </svg>
        </div>
        <div class="space-y-1">
            <h4 class="text-xs sm:text-sm font-extrabold text-slate-900">Your ticket is always with you</h4>
            <p class="text-xs text-slate-600 font-medium leading-relaxed">
                Find it in My Events whenever you need it. Bring your digital ticket and a photo ID for check-in; doors open at {{ $doorsOpenStr }}.
            </p>
        </div>
    </div>

    <!-- Questions & CS Support Footer Link -->
    <div class="text-center text-xs text-slate-400 font-medium">
        Questions? Contact Studio Collective or chat with our <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-support-chat'))" class="text-indigo-600 font-bold hover:underline">CS Support</button>.
    </div>

</div>
@endsection
