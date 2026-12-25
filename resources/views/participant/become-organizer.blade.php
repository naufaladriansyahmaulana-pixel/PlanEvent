@extends('layouts.participant')

@section('title', 'Become an Organizer - Great communities start with you - PlanEvent')
@section('breadcrumb', 'Become an Organizer')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Page Title & Subtitle -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Great communities start with you</h1>
        <p class="text-slate-500 text-xs sm:text-sm font-normal mt-1">Bring your ideas to life with PlanEvent organizer access.</p>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Hero Card Banner -->
    <div class="bg-[#FFEAE3]/50 border border-[#FFD2C4] rounded-3xl p-6 sm:p-10 lg:p-12 shadow-xs overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left Info & CTA Column (7 cols) -->
            <div class="lg:col-span-7 space-y-4">
                <span class="text-[11px] font-extrabold text-[#FF4F17] tracking-wider uppercase inline-block">
                    YOUR NEXT CHAPTER
                </span>

                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    You bring the idea.<br>
                    We bring people together.
                </h2>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed max-w-xl">
                    Host a workshop, share a passion, or build a community. Apply for organizer access and create experiences worth showing up for.
                </p>

                <div class="pt-2">
                    @if ($existingApplication && $existingApplication->status === 'pending')
                        <a href="{{ route('participant.become-organizer.status') }}" 
                           class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs sm:text-sm font-bold px-6 py-3 rounded-xl shadow-xs transition active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>View Application Status</span>
                        </a>
                    @elseif ($existingApplication && $existingApplication->status === 'approved')
                        <a href="{{ route('participant.become-organizer.status') }}" 
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold px-6 py-3 rounded-xl shadow-xs transition active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Organizer Access Active</span>
                        </a>
                    @elseif ($existingApplication && $existingApplication->status === 'rejected')
                        <a href="{{ route('participant.become-organizer.status') }}" 
                           class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold px-6 py-3 rounded-xl shadow-xs transition active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>View Feedback & Resubmit</span>
                        </a>
                    @else
                        <a href="{{ route('participant.become-organizer.form') }}" 
                           class="inline-flex items-center gap-2 bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold px-6 py-3 rounded-xl shadow-xs transition active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                            <span>Apply for Organizer access</span>
                        </a>
                    @endif
                </div>

                <p class="text-[11px] sm:text-xs text-slate-400 font-medium">
                    About 5 minutes to apply · Same account, more possibilities
                </p>
            </div>

            <!-- Right Image Column (5 cols) -->
            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden shadow-xs border border-[#E2E8F0] bg-white">
                    <img src="{{ asset('images/become_organizer_hero.jpg') }}" 
                         alt="People gathering in a creative workshop" 
                         class="w-full h-56 sm:h-72 object-cover">
                </div>
            </div>

        </div>
    </div>

    <!-- 3 Value Proposition Feature Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Feature 1 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-[#FFEAE3] text-[#FF4F17] flex items-center justify-center mb-5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 tracking-tight">Create meaningful events</h3>
            <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed mt-2">
                Share your workshops, meetups, and experiences with a curious local audience.
            </p>
        </div>

        <!-- Feature 2 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-[#FFEAE3] text-[#FF4F17] flex items-center justify-center mb-5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 tracking-tight">Grow your community</h3>
            <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed mt-2">
                Connect with participants who care about the ideas and experiences you create.
            </p>
        </div>

        <!-- Feature 3 -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-[#FFEAE3] text-[#FF4F17] flex items-center justify-center mb-5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 tracking-tight">Keep registration simple</h3>
            <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed mt-2">
                Manage attendance and give every participant a smooth, reliable ticket experience.
            </p>
        </div>

    </div>

    <!-- Process Timeline Card ("A thoughtful process, a simple next step") -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 lg:p-10 shadow-xs">
        <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-6">A thoughtful process, a simple next step</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Step 01 -->
            <div class="space-y-1.5">
                <span class="text-xs sm:text-sm font-extrabold text-[#FF4F17] tracking-wider block">01</span>
                <h4 class="text-sm font-bold text-slate-900">Tell us about your organization</h4>
                <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    Complete a short form and upload one required document.
                </p>
            </div>

            <!-- Step 02 -->
            <div class="space-y-1.5">
                <span class="text-xs sm:text-sm font-extrabold text-[#FF4F17] tracking-wider block">02</span>
                <h4 class="text-sm font-bold text-slate-900">We review your application</h4>
                <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    Our team typically responds within 3–5 business days.
                </p>
            </div>

            <!-- Step 03 -->
            <div class="space-y-1.5">
                <span class="text-xs sm:text-sm font-extrabold text-[#FF4F17] tracking-wider block">03</span>
                <h4 class="text-sm font-bold text-slate-900">Start your organizer chapter</h4>
                <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    If approved, access your Organizer workspace with this account.
                </p>
            </div>

        </div>
    </div>

    <!-- Information Callout Alert -->
    <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-5 flex items-start gap-3.5">
        <div class="w-5 h-5 rounded-full border border-[#FF4F17] text-[#FF4F17] flex items-center justify-center flex-shrink-0 text-xs font-bold mt-0.5">
            i
        </div>
        <div class="space-y-0.5">
            <h4 class="text-xs sm:text-sm font-bold text-slate-900">You'll always keep your Participant access</h4>
            <p class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
                While we review your application, you can continue discovering and registering for events. Approval adds Organizer access to your existing account—no new login needed.
            </p>
        </div>
    </div>

    <!-- Page Footer -->
    <footer class="text-center text-[11px] sm:text-xs text-slate-400 py-4">
        © 2026 PlanEvent · Privacy policy · Terms of service · Support
    </footer>

</div>
@endsection
