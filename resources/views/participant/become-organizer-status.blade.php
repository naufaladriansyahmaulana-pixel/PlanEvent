@extends('layouts.participant')

@section('title', match($status) {
    'approved' => 'Application Approved - PlanEvent',
    'rejected' => 'Application Rejected - PlanEvent',
    default => 'Application Pending - PlanEvent',
})

@section('breadcrumb', match($status) {
    'approved' => 'Application Approved',
    'rejected' => 'Application Rejected',
    default => 'Application Pending',
})

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Page Header -->
    <div class="space-y-1 pt-1">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Your organizer application</h1>
        <p class="text-slate-500 text-xs sm:text-sm font-normal">
            @if ($status === 'approved')
                An exciting next chapter for {{ $orgName }}.
            @elseif ($status === 'rejected')
                A little more information will help us move forward.
            @else
                Track the next chapter of your PlanEvent account.
            @endif
        </p>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Alternative Outcome Banner for Approved / Rejected (Matches Screenshot) --}}
    @if ($status === 'approved')
        <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 flex items-start gap-3.5 shadow-2xs">
            <div class="w-5 h-5 rounded-full border border-[#FF4F17] text-[#FF4F17] flex items-center justify-center flex-shrink-0 text-xs font-bold mt-0.5">
                i
            </div>
            <div class="text-xs space-y-0.5">
                <h4 class="font-bold text-slate-900">Alternative outcome - Approved</h4>
                <p class="text-slate-600 font-normal leading-relaxed">
                    This shows the successful review outcome for {{ $appCode }}. It is an alternative to Pending and Rejected, not a simultaneous account status.
                </p>
            </div>
        </div>
    @elseif ($status === 'rejected')
        <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-4 sm:p-5 flex items-start gap-3.5 shadow-2xs">
            <div class="w-5 h-5 rounded-full border border-[#FF4F17] text-[#FF4F17] flex items-center justify-center flex-shrink-0 text-xs font-bold mt-0.5">
                i
            </div>
            <div class="text-xs space-y-0.5">
                <h4 class="font-bold text-slate-900">Alternative outcome - Rejected</h4>
                <p class="text-slate-600 font-normal leading-relaxed">
                    This shows the unsuccessful review outcome for {{ $appCode }}. It is an alternative to Pending and Approved, not a simultaneous account status.
                </p>
            </div>
        </div>
    @endif

    <!-- Main Status Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-12 shadow-xs text-center space-y-6">

        {{-- 1. PENDING STATE --}}
        @if ($status === 'pending')
            <!-- Amber Clock Icon -->
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center mx-auto shadow-2xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <!-- Pending Badge -->
            <div>
                <span class="px-3.5 py-1 rounded-full bg-amber-50 text-amber-600 border border-amber-200/70 text-[11px] font-bold tracking-tight inline-block">
                    Pending review
                </span>
            </div>

            <!-- Title & Subtitle -->
            <div class="space-y-2 max-w-xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Your idea is in good hands</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    Thanks, {{ strtok($user->name, ' ') }}. We've received your {{ $orgName }} application. Our team is reviewing your details and will respond within 3–5 business days.
                </p>
            </div>

            <!-- 3-Step Process Stepper -->
            <div class="py-4 border-y border-slate-100 max-w-xl mx-auto">
                <div class="grid grid-cols-3 gap-2 text-center items-center">
                    
                    <!-- Step 1: Completed -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-1.5 text-slate-700">
                        <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-[11px] sm:text-xs font-semibold">Application submitted</span>
                    </div>

                    <!-- Step 2: In Progress -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-1.5 text-amber-600">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-[11px] sm:text-xs font-bold">Under review</span>
                    </div>

                    <!-- Step 3: Upcoming -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-1.5 text-slate-400">
                        <div class="w-3.5 h-3.5 rounded-full border border-slate-300 flex-shrink-0"></div>
                        <span class="text-[11px] sm:text-xs font-medium">Decision by email</span>
                    </div>

                </div>
            </div>

            <!-- Details List -->
            <div class="max-w-md mx-auto space-y-3 text-xs sm:text-sm text-left pt-2">
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Organization</span>
                    <span class="text-slate-900 font-bold">{{ $orgName }}</span>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Application ID</span>
                    <span class="text-slate-900 font-bold">{{ $appCode }}</span>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Submitted</span>
                    <span class="text-slate-900 font-bold">{{ $submittedAt }}</span>
                </div>
                <div class="flex items-center justify-between py-1">
                    <span class="text-slate-400 font-medium">Document</span>
                    <span class="text-slate-900 font-bold">{{ $docName }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap items-center justify-center gap-3 pt-4">
                <a href="{{ route('participant.discover') }}" 
                   class="px-6 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    Continue discovering events
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="px-6 py-3 rounded-xl bg-white border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#141414] text-xs sm:text-sm font-bold shadow-xs transition">
                    Back to Dashboard
                </a>
            </div>

        {{-- 2. APPROVED STATE --}}
        @elseif ($status === 'approved')
            <!-- Green Party / Celebration Icon -->
            <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto shadow-2xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <!-- Approved Badge -->
            <div>
                <span class="px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200/70 text-[11px] font-bold tracking-tight inline-block">
                    Application approved
                </span>
            </div>

            <!-- Title & Subtitle -->
            <div class="space-y-2 max-w-xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">You’re ready to bring people together</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    Congratulations, {{ strtok($user->name, ' ') }}! {{ $orgName }} has been approved. Organizer access is now available on your existing PlanEvent account.
                </p>
            </div>

            <!-- Details List -->
            <div class="max-w-md mx-auto space-y-3 text-xs sm:text-sm text-left pt-2">
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Organization</span>
                    <span class="text-slate-900 font-bold">{{ $orgName }}</span>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Application ID</span>
                    <span class="text-slate-900 font-bold">{{ $appCode }}</span>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Approved</span>
                    <span class="text-slate-900 font-bold">{{ $reviewedAt }}</span>
                </div>
                <div class="flex items-center justify-between py-1">
                    <span class="text-slate-400 font-medium">Account access</span>
                    <span class="text-slate-900 font-bold">Participant + Organizer</span>
                </div>
            </div>

            <!-- 3 Feature Preview Highlights -->
            <div class="bg-[#F0FDF4]/70 border border-emerald-100 rounded-2xl p-4 sm:p-5 max-w-xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Create your first event</span>
                </div>
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Welcome your community</span>
                </div>
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Manage registrations</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap items-center justify-center gap-3 pt-4">
                <a href="{{ route('organizer.dashboard') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    <span>Open Organizer workspace</span>
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="px-6 py-3 rounded-xl bg-white border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#141414] text-xs sm:text-sm font-bold shadow-xs transition">
                    Back to Participant Dashboard
                </a>
            </div>

        {{-- 3. REJECTED STATE --}}
        @else
            <!-- Rose Document Alert Icon -->
            <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto shadow-2xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2zM10 3v4a1 1 0 001 1h4"/>
                </svg>
            </div>

            <!-- Rejected Badge -->
            <div>
                <span class="px-3.5 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-200/70 text-[11px] font-bold tracking-tight inline-block">
                    Application not approved
                </span>
            </div>

            <!-- Title & Subtitle -->
            <div class="space-y-2 max-w-xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Let’s give your application another look</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    Thanks for applying, {{ strtok($user->name, ' ') }}. We couldn’t verify {{ $orgName }} with the document provided. You can update your application and resubmit.
                </p>
            </div>

            <!-- Details List -->
            <div class="max-w-md mx-auto space-y-3 text-xs sm:text-sm text-left pt-2">
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Organization</span>
                    <span class="text-slate-900 font-bold">{{ $orgName }}</span>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-100">
                    <span class="text-slate-400 font-medium">Application ID</span>
                    <span class="text-slate-900 font-bold">{{ $appCode }}</span>
                </div>
                <div class="flex items-center justify-between py-1">
                    <span class="text-slate-400 font-medium">Reviewed</span>
                    <span class="text-slate-900 font-bold">{{ $reviewedAt }}</span>
                </div>
            </div>

            <!-- What needs to change Box -->
            <div class="bg-[#FFF5F5] border border-rose-100 rounded-2xl p-5 text-left space-y-2.5 max-w-xl mx-auto">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <h4 class="text-xs sm:text-sm font-bold text-slate-900">Alasan Penolakan</h4>
                </div>
                
                @if ($application && $application->rejection_reason)
                    <div class="p-3 bg-white/80 border border-rose-200/70 rounded-xl space-y-1">
                        <span class="text-xs font-bold text-rose-700 block">
                            {{ $application->rejection_reason }}
                        </span>
                        @if ($application->rejection_notes)
                            <p class="text-xs text-slate-600 leading-relaxed">
                                <span class="font-semibold text-slate-700">Catatan dari Admin:</span> {{ $application->rejection_notes }}
                            </p>
                        @endif
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
                        Data organisasi atau dokumen verifikasi yang Anda unggah belum memenuhi syarat kelayakan. Periksa kembali kelengkapan berkas dan kirim ulang pengajuan Anda.
                    </p>
                @endif

                <div class="flex items-center gap-2 text-xs font-bold text-slate-800 pt-1">
                    <svg class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Lengkapi atau perbaiki berkas yang diminta lalu klik tombol perbarui di bawah.</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap items-center justify-center gap-3 pt-4">
                <a href="{{ route('participant.become-organizer.form') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    <span>Update & resubmit application</span>
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="px-6 py-3 rounded-xl bg-white border border-[#E2E8F0] hover:bg-[#F1F5F9] text-[#141414] text-xs sm:text-sm font-bold shadow-xs transition">
                    Back to Participant Dashboard
                </a>
            </div>

            <p class="text-[11px] text-slate-400 font-medium">
                Your existing application details will be saved for resubmission.
            </p>
        @endif

    </div>

    <!-- Bottom Information Callout (Varies by status) -->
    @if ($status === 'approved')
        <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-5 flex items-start gap-3.5">
            <svg class="w-5 h-5 text-[#FF4F17] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <div class="space-y-0.5">
                <h4 class="text-xs sm:text-sm font-bold text-slate-900">One account, both experiences</h4>
                <p class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
                    Your Participant profile, registrations, and tickets stay exactly as they are. Use the same email and password to access your Organizer workspace.
                </p>
            </div>
        </div>
    @elseif ($status === 'rejected')
        <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-5 flex items-start gap-3.5">
            <svg class="w-5 h-5 text-[#FF4F17] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <div class="space-y-0.5">
                <h4 class="text-xs sm:text-sm font-bold text-slate-900">You're still part of the community</h4>
                <p class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
                    Your account remains a Participant account. Your events, tickets, and profile are unchanged, and you can keep discovering and registering for experiences.
                </p>
            </div>
        </div>
    @else
        <div class="bg-[#F1F5F9] border border-[#E2E8F0] rounded-2xl p-5 flex items-start gap-3.5">
            <div class="w-5 h-5 rounded-full border border-[#FF4F17] text-[#FF4F17] flex items-center justify-center flex-shrink-0 text-xs font-bold mt-0.5">
                i
            </div>
            <div class="space-y-0.5">
                <h4 class="text-xs sm:text-sm font-bold text-slate-900">Your Participant access is unchanged</h4>
                <p class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
                    Keep discovering, registering, and attending events while we review. We'll notify you by email and in Notifications when a decision is ready.
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400">
            Need to update your application? Contact support with your application ID.
        </p>
    @endif

    <!-- Page Footer -->
    <footer class="text-center text-[11px] sm:text-xs text-slate-400 py-4">
        © 2026 PlanEvent · Privacy policy · Terms of service · Support
    </footer>

</div>
@endsection
