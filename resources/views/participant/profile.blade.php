@extends('layouts.participant')

@section('title', __('Your profile') . ' - PlanEvent')
@section('breadcrumb', __('Profile'))

@section('content')
<div class="max-w-6xl mx-auto space-y-8" 
     x-data="profileManager()"
     @paste.window="handlePaste($event)">

    <!-- Page Header -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ __('Your profile') }}</h1>
    </div>

    <!-- Flash Session Alerts -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ __(session('success')) }}</span>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ __(session('error')) }}</span>
            </div>
        </div>
    @endif
    @if (isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold space-y-1 shadow-xs">
            @foreach ($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Main Profile Layout Grid (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column (4 of 12 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Profile Avatar & Identity Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 text-center shadow-xs">
                
                <!-- Large Avatar Circle (Click to View Photo) -->
                <div class="relative w-24 h-24 mx-auto mb-4 group cursor-pointer"
                     @click="@if ($user->avatar_url) viewPhotoModalOpen = true @else photoModalOpen = true @endif"
                     title="@if ($user->avatar_url) Klik untuk melihat foto profil @else Klik untuk unggah foto profil @endif">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-indigo-100 shadow-xs group-hover:scale-[1.03] transition duration-200">
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 rounded-full bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex flex-col items-center justify-center text-white backdrop-blur-[1px]">
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span class="text-[10px] font-bold tracking-tight">Lihat</span>
                        </div>
                    @else
                        <div class="w-24 h-24 rounded-full bg-[#FFEAE3] text-[#FF4F17] font-semibold text-2xl flex items-center justify-center tracking-tight border-2 border-[#FFD2C4] shadow-xs group-hover:scale-[1.03] transition duration-200">
                            {{ strtoupper(substr($user->name ?? 'User', 0, 2)) }}
                        </div>
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 rounded-full bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex flex-col items-center justify-center text-white backdrop-blur-[1px]">
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span class="text-[10px] font-bold tracking-tight">Unggah</span>
                        </div>
                    @endif
                </div>

                <!-- User Name & Verified Badge & Email -->
                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
                        {{ $user->name ?? 'Maya Chen' }}
                    </h2>
                    @if ($user->isVip())
                        <span title="VIP Member Aktif" class="inline-flex items-center text-amber-500 flex-shrink-0 text-xl select-none drop-shadow-xs">👑</span>
                    @endif
                    @if ($user->hasVerifiedBadge())
                        <span title="Akun Terverifikasi (Verified)" class="inline-flex items-center text-blue-500 flex-shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.2 15.6l-4.4-4.4 1.4-1.4 3 3 7-7 1.4 1.4-8.4 8.4z"/>
                            </svg>
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 font-normal mt-0.5 mb-2">
                    {{ $user->email ?? 'maya.chen@email.com' }}
                </p>

                <!-- Role Badge & Account Status -->
                <div class="flex items-center justify-center gap-2 flex-wrap mb-4">
                    <span class="px-3 py-0.5 rounded-full bg-[#FFEAE3] text-[#FF4F17] text-[11px] font-semibold tracking-tight inline-block">
                        {{ $user->role_label ?? ucfirst($user->role ?? 'Participant') }}
                    </span>
                    @if ($user->account_status && $user->account_status !== 'active')
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $user->status_badge_class }}">
                            {{ $user->status_label }}
                        </span>
                    @endif
                    @if ($user->isVip())
                        <span class="px-2.5 py-0.5 rounded-full bg-gradient-to-r from-amber-400 via-amber-500 to-yellow-400 text-slate-950 text-[10px] font-black tracking-wider uppercase inline-flex items-center gap-1 shadow-2xs">
                            <span>👑</span>
                            <span>VIP MEMBER</span>
                        </span>
                    @elseif ($user->hasActiveSubscription())
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold tracking-tight inline-flex items-center gap-1">
                            <span>⭐</span>
                            <span>{{ strtoupper(str_replace('_', ' ', $user->subscription_tier)) }}</span>
                        </span>
                    @endif
                </div>

                <!-- Followers & Following Counters (Click to open modal) -->
                <div class="flex items-center justify-center gap-6 py-3 border-y border-slate-100 my-4 text-center">
                    <button type="button" @click="openFollowModal('followers')" class="group text-center focus:outline-none cursor-pointer">
                        <span class="block text-base sm:text-lg font-black text-slate-900 group-hover:text-indigo-600 transition" x-text="followersCount">{{ $user->followers_count }}</span>
                        <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider group-hover:text-slate-600 transition">Followers</span>
                    </button>
                    <div class="w-px h-7 bg-slate-200"></div>
                    <button type="button" @click="openFollowModal('following')" class="group text-center focus:outline-none cursor-pointer">
                        <span class="block text-base sm:text-lg font-black text-slate-900 group-hover:text-indigo-600 transition" x-text="followingCount">{{ $user->following_count }}</span>
                        <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider group-hover:text-slate-600 transition">Following</span>
                    </button>
                </div>

                <!-- Change Photo Button -->
                <div>
                    <button type="button" 
                            @click="photoModalOpen = true"
                            class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition active:scale-[0.98]">
                        {{ __('Change photo') }}
                    </button>
                </div>

                <!-- Divider & Member Since -->
                <div class="border-t border-slate-100 mt-6 pt-4 flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-medium">{{ __('Member since') }}</span>
                    <span class="text-slate-900 font-bold">
                        {{ $user->created_at ? $user->created_at->format('F Y') : 'October 2026' }}
                    </span>
                </div>

            </div>

            <!-- VIP Subscription Card -->
            <div class="bg-gradient-to-br from-amber-500/10 via-amber-400/5 to-yellow-500/10 rounded-2xl border border-amber-200/80 p-6 shadow-xs space-y-3 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm sm:text-base font-bold text-amber-950 tracking-tight flex items-center gap-1.5">
                        <span>👑</span>
                        <span>PlanEvent VIP Member</span>
                    </h3>
                    @if ($user->isVip())
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-black uppercase shadow-2xs">AKTIF</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Rp 49rb/bln</span>
                    @endif
                </div>

                @if ($user->isVip())
                    <p class="text-xs text-amber-900/80 font-medium leading-relaxed">
                        Status VIP aktif sampai <strong>{{ $user->subscription_expires_at ? $user->subscription_expires_at->format('d F Y') : 'Selamanya' }}</strong>. Anda menikmati diskon tiket prioritas dan lencana mahkota emas.
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('vip.index') }}" 
                           class="w-full py-2.5 px-4 bg-gradient-to-r from-amber-500 to-yellow-500 hover:brightness-105 text-slate-950 text-xs sm:text-sm font-black rounded-xl shadow-xs transition text-center block active:scale-[0.98]">
                            Kelola / Perpanjang Langganan VIP →
                        </a>
                    </div>
                @else
                    <p class="text-xs text-slate-600 font-normal leading-relaxed">
                        Dapatkan mahkota emas 👑 di samping nama Anda, akses tiket prioritas, dan potongan harga eksklusif.
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('vip.index') }}" 
                           class="w-full py-2.5 px-4 bg-gradient-to-r from-amber-500 to-yellow-500 hover:brightness-105 text-slate-950 text-xs sm:text-sm font-black rounded-xl shadow-xs transition text-center block active:scale-[0.98]">
                            👑 Upgrade ke VIP Sekarang
                        </a>
                    </div>
                @endif
            </div>

            @if (! $user->isOrganizer())
            <!-- Organizer Access Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-3">
                <h3 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">{{ __('Organizer access') }}</h3>
                
                @if ($existingApplication)
                    @if ($existingApplication->status === 'pending')
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-600 border border-amber-200/60 text-[11px] font-bold tracking-tight inline-block">
                                {{ __('Application pending') }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-500 font-normal leading-relaxed">
                            {{ __('Your Studio North application is under review. Your Participant access stays active.') }}
                        </p>

                        <div class="pt-1">
                            <a href="{{ route('participant.become-organizer.status') }}" 
                               class="w-full py-2.5 px-4 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-800 text-xs sm:text-sm font-bold rounded-xl shadow-xs transition text-center block active:scale-[0.98]">
                                {{ __('View application status') }}
                            </a>
                        </div>
                    @elseif ($existingApplication->status === 'approved')
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200/60 text-[11px] font-bold tracking-tight inline-block">
                                {{ __('Application approved') }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 font-normal leading-relaxed">
                            {{ __('Organizer access is now available on your existing account.') }}
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('participant.become-organizer.status') }}" 
                               class="w-full py-2.5 px-4 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 text-xs sm:text-sm font-bold rounded-xl shadow-xs transition text-center block active:scale-[0.98]">
                                {{ __('View approval details') }}
                            </a>
                        </div>
                    @else
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200/60 text-[11px] font-bold tracking-tight inline-block">
                                {{ __('Needs update') }}
                            </span>
                        </div>
                        <div class="pt-1">
                            <a href="{{ route('participant.become-organizer.status') }}"
                               class="w-full py-2.5 px-4 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs sm:text-sm font-bold rounded-xl shadow-xs transition text-center block">
                                {{ __('View feedback & resubmit') }}
                            </a>
                        </div>
                    @endif
                @else
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold tracking-tight inline-block">
                            {{ __('Not applied') }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500 font-normal leading-relaxed">
                        {{ __('Want to host your own events? Apply for organizer access on this same account.') }}
                    </p>

                    <div class="pt-1">
                        <a href="{{ route('participant.become-organizer') }}"
                           class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition text-center block active:scale-[0.98]">
                            {{ __('Become an Organizer') }}
                        </a>
                    </div>
                @endif
            </div>
            @endif

        </div>

        <!-- Right Column (8 of 12 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Card 1: Personal Information Form -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                
                <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight mb-5">{{ __('Personal information') }}</h2>

                <form action="{{ route('participant.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Row 1: Full Name & Phone Number -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-bold text-slate-800">{{ __('Full name') }}</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name ?? '') }}" 
                                   required
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                        </div>

                        <div class="space-y-1.5">
                            <label for="phone" class="block text-xs font-bold text-slate-800">{{ __('Phone number') }}</label>
                            <input type="text" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone ?? '') }}" 
                                   placeholder="+62 812-3456-7890"
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-slate-400">
                        </div>
                    </div>

                    <!-- Row 2: Email Address (Verified Green) & Change Email Button -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="email" class="block text-xs font-bold text-slate-800">{{ __('Email address') }}</label>
                            <button type="button" 
                                    @click="openChangeEmailModal()" 
                                    class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition inline-flex items-center gap-1.5 py-1 px-2.5 rounded-lg hover:bg-indigo-50 active:scale-[0.98]">
                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                                <span>{{ __('Change email') }}</span>
                            </button>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-600">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="email" 
                                   id="email" 
                                   value="{{ $user->email ?? '' }}" 
                                   readonly
                                   class="w-full pl-10 pr-28 py-2.5 bg-emerald-50/40 border border-emerald-300 rounded-xl text-slate-900 text-sm font-semibold cursor-not-allowed outline-none select-all focus:ring-1 focus:ring-emerald-400">
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-100/90 text-emerald-800 border border-emerald-300 text-[11px] font-bold shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    <span>{{ __('Verified') }}</span>
                                </span>
                            </div>
                        </div>
                        <p class="text-xs text-emerald-700 font-medium flex items-center gap-1.5 mt-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ __('Verified email. This is where we send tickets and account updates.') }}</span>
                        </p>
                    </div>

                    <!-- Row 3: Location & Time Zone -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="location" class="block text-xs font-bold text-slate-800">{{ __('Location') }}</label>
                            <input type="text" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location', $user->location ?? '') }}" 
                                   placeholder="Karawang, Jawa Barat"
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-slate-400">
                        </div>

                        <div class="space-y-1.5">
                            <label for="timezone" class="block text-xs font-bold text-slate-800">{{ __('Time zone') }}</label>
                            <input type="text" 
                                   id="timezone" 
                                   name="timezone" 
                                   value="{{ old('timezone', $user->timezone ?? 'Asia/Jakarta (WIB)') }}" 
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                        </div>
                    </div>

                    <!-- Save Changes Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                            {{ __('Save changes') }}
                        </button>
                    </div>

                </form>

            </div>

            <!-- Card 2: Language Settings -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">{{ __('Language') }}</h2>
                    <p class="text-xs sm:text-sm text-slate-500 font-normal mt-0.5">
                        {{ __('Pilih bahasa tampilan antarmuka aplikasi.') }}
                    </p>
                </div>

                <div class="inline-flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200 text-xs font-bold self-start sm:self-auto shrink-0">
                    <a href="{{ route('lang.switch', 'en') }}" 
                       class="px-3.5 py-1.5 rounded-lg transition {{ app()->getLocale() === 'en' ? 'bg-white text-[#FF4F17] shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        English (EN)
                    </a>
                    <a href="{{ route('lang.switch', 'id') }}" 
                       class="px-3.5 py-1.5 rounded-lg transition {{ app()->getLocale() === 'id' ? 'bg-white text-[#FF4F17] shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        Indonesia (ID)
                    </a>
                </div>
            </div>

            <!-- Card 3: Account & Preferences -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-5">
                
                <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">{{ __('Account & preferences') }}</h2>

                <!-- Password Row -->
                <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">{{ __('Password') }}</h4>
                        <p class="text-xs text-slate-400 font-normal mt-0.5">{{ __('Last changed October 3, 2026') }}</p>
                    </div>

                    <button type="button" 
                            @click="passwordModalOpen = true"
                            class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-800 text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition active:scale-[0.98]">
                        {{ __('Change password') }}
                    </button>
                </div>

                <!-- Email Preferences Checkbox -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" 
                           id="email_updates" 
                           checked 
                           class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300">
                    <label for="email_updates" class="text-xs sm:text-sm text-slate-600 font-normal cursor-pointer select-none">
                        {{ __('Email me about event updates and recommendations.') }}
                    </label>
                </div>

            </div>

        </div>

    </div>

    <!-- Application Status Modal (Triggered by "View application status") -->
    <div x-show="statusModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true">
        
        <div x-show="statusModalOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" 
             @click="statusModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="statusModalOpen" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Application Status</h3>
                            <p class="text-xs text-slate-500">ID: ORG-2026-0148</p>
                        </div>
                    </div>
                    <button type="button" @click="statusModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="py-5 space-y-4">
                    <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200/60 flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="text-xs font-bold text-amber-900">Under Review by PlanEvent Team</h4>
                            <p class="text-xs text-amber-800/90 mt-1 leading-relaxed">
                                We received your <strong>Studio North</strong> application (ORG-2026-0148). You remain a Participant while our team reviews it. Review typically takes 1–3 business days.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs text-slate-600">
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Organization Name</span>
                            <span class="font-bold text-slate-800">Studio North</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Current Role</span>
                            <span class="font-bold text-slate-800">Participant</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Document Submitted</span>
                            <span class="font-bold text-indigo-600">studio-north-registration.pdf</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Submitted Date</span>
                            <span class="font-bold text-slate-800">Oct 6, 2026 · 2:34 PM</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex justify-between items-center">
                    <a href="{{ route('participant.become-organizer') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Open Application Form →
                    </a>
                    <button type="button" @click="statusModalOpen = false" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div x-show="passwordModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" 
             @click="passwordModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-6 sm:p-8 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">{{ __('Change password') }}</h3>
                    <button type="button" @click="passwordModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Current password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">New password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Confirm new password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-3">
                    <button type="button" @click="passwordModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">
                        Cancel
                    </button>
                    <button type="button" @click="passwordModalOpen = false" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700">
                        Update password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Full Profile Photo Lightbox Modal -->
    <div x-show="viewPhotoModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true"
         @keydown.escape.window="viewPhotoModalOpen = false">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-md transition-opacity" 
             @click="viewPhotoModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 sm:p-6 text-center">
            <div class="relative transform overflow-hidden rounded-3xl bg-slate-900 border border-slate-700/60 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-5 sm:p-6 space-y-4">
                
                <!-- Modal Top Header -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-600/30 text-indigo-400 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white tracking-tight">{{ $user->name ?? 'Foto Profil' }}</h3>
                            <p class="text-[11px] text-slate-400">Foto Profil Akun</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        @if ($user->avatar_url)
                            <a href="{{ $user->avatar_url }}" 
                               target="_blank" 
                               title="Buka ukuran asli di tab baru"
                               class="p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        @endif
                        <button type="button" 
                                @click="viewPhotoModalOpen = false" 
                                class="p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Full Photo Container -->
                <div class="relative rounded-2xl overflow-hidden bg-black/40 flex items-center justify-center p-2 min-h-[260px] max-h-[70vh]">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" 
                             alt="{{ $user->name }}" 
                             class="w-full h-auto max-h-[65vh] object-contain rounded-xl shadow-lg">
                    @else
                        <div class="w-36 h-36 rounded-full bg-indigo-950 text-indigo-400 text-5xl font-extrabold flex items-center justify-center border-2 border-indigo-700/50">
                            {{ strtoupper(substr($user->name ?? 'User', 0, 2)) }}
                        </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-between pt-2">
                    <button type="button" 
                            @click="viewPhotoModalOpen = false; photoModalOpen = true" 
                            class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition flex items-center gap-2 shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                        <span>{{ __('Ganti Foto') }}</span>
                    </button>

                    <button type="button" 
                            @click="viewPhotoModalOpen = false" 
                            class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition">
                        {{ __('Tutup') }}
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Change Photo Modal (Upload & Paste Support) -->
    <div x-show="photoModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity" 
             @click="closePhotoModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-6 sm:p-8 space-y-5 text-center">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">{{ __('Upload profile photo') }}</h3>
                    <button type="button" @click="closePhotoModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Avatar Preview -->
                <div class="relative w-24 h-24 mx-auto">
                    <template x-if="photoPreview">
                        <img :src="photoPreview" class="w-24 h-24 rounded-full object-cover border-2 border-indigo-500 shadow-md">
                    </template>
                    <template x-if="!photoPreview">
                        <div>
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-2 border-indigo-100 shadow-xs">
                            @else
                                <div class="w-24 h-24 rounded-full bg-indigo-50 text-indigo-600 mx-auto flex items-center justify-center text-2xl font-bold border-2 border-indigo-100">
                                    {{ strtoupper(substr($user->name ?? 'User', 0, 2)) }}
                                </div>
                            @endif
                        </div>
                    </template>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-slate-900">{{ __('Choose or paste your photo') }}</h4>
                    <p class="text-xs text-slate-500 mt-1">PNG, JPG, GIF, atau WEBP hingga 5MB. Anda juga bisa tempel (Ctrl+V) langsung!</p>
                </div>

                <!-- Form Upload -->
                <form action="{{ route('participant.profile.photo') }}" method="POST" enctype="multipart/form-data" id="photo_upload_form">
                    @csrf
                    <input type="file" 
                           id="avatar_file_input" 
                           name="photo" 
                           accept="image/png,image/jpeg,image/jpg,image/gif,image/webp" 
                           class="hidden" 
                           @change="handlePhotoChange($event)">

                    <!-- Drag & Drop / Click Zone -->
                    <div @click="document.getElementById('avatar_file_input').click()"
                         class="border-2 border-dashed border-indigo-200 hover:border-indigo-500 rounded-2xl p-6 cursor-pointer bg-indigo-50/20 hover:bg-indigo-50/50 transition flex flex-col items-center justify-center group">
                        <svg class="w-8 h-8 text-indigo-500 group-hover:scale-110 transition mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs font-bold text-indigo-600 group-hover:underline" x-text="photoFileName ? photoFileName : 'Pilih file foto dari perangkat'"></span>
                        <span class="text-[11px] text-slate-400 mt-1">Atau tempel foto dari clipboard (Ctrl+V)</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4">
                        @if ($user->avatar)
                            <button type="button" 
                                    @click="if (confirm('Hapus foto profil saat ini?')) document.getElementById('delete_photo_form').submit()"
                                    class="text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline">
                                {{ __('Hapus Foto') }}
                            </button>
                        @else
                            <div></div>
                        @endif

                        <div class="flex items-center gap-2">
                            <button type="button" 
                                    @click="closePhotoModal()" 
                                    class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">
                                {{ __('Cancel') }}
                            </button>
                            <button type="submit" 
                                    :disabled="!hasSelectedPhoto"
                                    :class="!hasSelectedPhoto ? 'opacity-50 cursor-not-allowed bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700'"
                                    class="px-5 py-2 rounded-xl text-white text-xs font-bold shadow-xs transition active:scale-[0.98]">
                                {{ __('Save photo') }}
                            </button>
                        </div>
                    </div>
                </form>

                @if ($user->avatar)
                    <form action="{{ route('participant.profile.photo.delete') }}" method="POST" id="delete_photo_form" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Change Email with OTP Modal -->
    <div x-show="changeEmailModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity" 
             @click="closeChangeEmailModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-6 sm:p-8 space-y-5">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ __('Ganti Alamat Email') }}</h3>
                            <p class="text-[11px] text-slate-400">Verifikasi kode OTP ke email baru demi keamanan</p>
                        </div>
                    </div>
                    <button type="button" @click="closeChangeEmailModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Alert Messages (Error / Success) -->
                <template x-if="emailError">
                    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-start gap-2">
                        <svg class="w-4 h-4 text-rose-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-text="emailError"></span>
                    </div>
                </template>
                <template x-if="emailSuccess">
                    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="emailSuccess"></span>
                    </div>
                </template>

                <!-- STEP 1: Masukkan Email Baru -->
                <div x-show="changeEmailStep === 1" class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Alamat Email Baru</label>
                        <input type="email" 
                               x-model="newEmailInput"
                               placeholder="nama@emailbaru.com"
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                               @keydown.enter.prevent="sendEmailOtp()">
                        <p class="text-[11px] text-slate-400">
                            Kami akan mengirimkan 6 digit kode OTP verifikasi ke email baru ini.
                        </p>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" 
                                @click="closeChangeEmailModal()" 
                                class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">
                            {{ __('Batal') }}
                        </button>
                        <button type="button" 
                                @click="sendEmailOtp()" 
                                :disabled="emailLoading"
                                class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-xs transition active:scale-[0.98] inline-flex items-center gap-2">
                            <span x-show="emailLoading" class="w-3.5 h-3.5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                            <span x-text="emailLoading ? 'Mengirim...' : 'Kirim Kode OTP'"></span>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: Masukkan Kode OTP -->
                <div x-show="changeEmailStep === 2" class="space-y-4">
                    <div class="text-center py-1">
                        <p class="text-xs text-slate-500">
                            Kode OTP telah dikirimkan ke:
                        </p>
                        <p class="text-sm font-bold text-slate-900 mt-0.5" x-text="newEmailInput"></p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800 text-center">Masukkan 6 Digit Kode OTP</label>
                        <input type="text" 
                               x-model="emailOtpInput"
                               maxlength="6"
                               placeholder="123456"
                               class="w-full text-center tracking-[0.4em] text-2xl font-black px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition"
                               @keydown.enter.prevent="verifyEmailOtp()">
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <button type="button" 
                                @click="changeEmailStep = 1; emailError = ''; emailSuccess = '';" 
                                class="text-slate-500 hover:text-slate-800 underline">
                            Ganti email lain
                        </button>

                        <button type="button" 
                                @click="sendEmailOtp()" 
                                :disabled="resendCooldown > 0 || emailLoading"
                                class="font-bold text-indigo-600 hover:text-indigo-800 disabled:opacity-50 disabled:no-underline">
                            <span x-show="resendCooldown === 0">Kirim Ulang OTP</span>
                            <span x-show="resendCooldown > 0" x-text="'Kirim ulang (' + resendCooldown + 's)'"></span>
                        </button>
                    </div>

                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" 
                                @click="closeChangeEmailModal()" 
                                class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200">
                            {{ __('Batal') }}
                        </button>
                        <button type="button" 
                                @click="verifyEmailOtp()" 
                                :disabled="emailLoading"
                                class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition active:scale-[0.98] inline-flex items-center gap-2">
                            <span x-show="emailLoading" class="w-3.5 h-3.5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                            <span x-text="emailLoading ? 'Memverifikasi...' : 'Verifikasi & Simpan Email'"></span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Instagram-style Followers & Following Modal -->
    <div x-show="followModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="followModalOpen = false"
         aria-labelledby="follow-modal-title" 
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="followModalOpen" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
             @click="followModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="followModalOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-md border border-slate-200/80">
                
                <!-- Modal Header & Tabs -->
                <div class="border-b border-slate-100 px-6 pt-5 pb-0">
                    <div class="flex items-center justify-between pb-3">
                        <h3 class="text-base font-extrabold text-slate-900" id="follow-modal-title" x-text="followModalTab === 'followers' ? 'Pengikut (Followers)' : 'Mengikuti (Following)'"></h3>
                        <button type="button" @click="followModalOpen = false" class="text-slate-400 hover:text-slate-700 p-1 rounded-xl hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Tabs Switcher -->
                    <div class="flex items-center gap-6 pt-1">
                        <button type="button" 
                                @click="switchFollowTab('followers')"
                                class="pb-3 text-xs sm:text-sm font-bold transition relative"
                                :class="followModalTab === 'followers' ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-700'">
                            <span>Followers</span>
                            <span class="ml-1 text-[11px] px-1.5 py-0.5 rounded-full" :class="followModalTab === 'followers' ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-500'" x-text="followersCount"></span>
                            <span x-show="followModalTab === 'followers'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-600 rounded-full"></span>
                        </button>

                        <button type="button" 
                                @click="switchFollowTab('following')"
                                class="pb-3 text-xs sm:text-sm font-bold transition relative"
                                :class="followModalTab === 'following' ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-700'">
                            <span>Following</span>
                            <span class="ml-1 text-[11px] px-1.5 py-0.5 rounded-full" :class="followModalTab === 'following' ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-500'" x-text="followingCount"></span>
                            <span x-show="followModalTab === 'following'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-600 rounded-full"></span>
                        </button>
                    </div>
                </div>

                <!-- Search Input Bar -->
                <div class="p-4 pb-2 border-b border-slate-100 bg-slate-50/50">
                    <div class="relative">
                        <input type="text" 
                               x-model="followSearchQuery" 
                               placeholder="Cari pengguna..." 
                               class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <!-- Users List Body -->
                <div class="max-h-96 overflow-y-auto p-4 space-y-2">
                    
                    <!-- Loading State -->
                    <div x-show="followLoading" class="py-12 text-center space-y-3">
                        <div class="w-7 h-7 border-3 border-indigo-600/20 border-t-indigo-600 rounded-full animate-spin mx-auto"></div>
                        <p class="text-xs text-slate-400 font-medium">Memuat data...</p>
                    </div>

                    <!-- User Item List -->
                    <template x-for="item in filteredFollowList" :key="item.id">
                        <div class="flex items-center justify-between p-2.5 rounded-2xl hover:bg-slate-50 transition gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <!-- Avatar -->
                                <template x-if="item.avatar_url">
                                    <img :src="item.avatar_url" :alt="item.name" class="w-10 h-10 rounded-full object-cover border border-slate-200 flex-shrink-0">
                                </template>
                                <template x-if="!item.avatar_url">
                                    <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 font-extrabold text-xs flex items-center justify-center flex-shrink-0 border border-indigo-100" x-text="item.initials"></div>
                                </template>

                                <!-- Name & Role & Verified Badge -->
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900 truncate" x-text="item.name"></span>
                                        <template x-if="item.is_verified_badge">
                                            <span title="Verified" class="text-blue-500 inline-flex flex-shrink-0">
                                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.2 15.6l-4.4-4.4 1.4-1.4 3 3 7-7 1.4 1.4-8.4 8.4z"/></svg>
                                            </span>
                                        </template>
                                    </div>
                                    <span class="text-[11px] text-slate-400 font-medium block truncate" x-text="item.role"></span>
                                </div>
                            </div>

                            <!-- Follow / Unfollow Button -->
                            <div>
                                <template x-if="item.is_current_user">
                                    <span class="text-[11px] text-slate-400 font-semibold px-3 py-1">Anda</span>
                                </template>

                                <template x-if="!item.is_current_user && item.can_be_followed">
                                    <button type="button" 
                                            @click="toggleFollowUser(item)"
                                            :disabled="item._toggling"
                                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition shadow-2xs active:scale-[0.98] inline-flex items-center gap-1.5"
                                            :class="item.is_followed_by_me 
                                                ? 'bg-slate-100 text-slate-700 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 border border-slate-200' 
                                                : 'bg-indigo-600 text-white hover:bg-indigo-700'">
                                        <span x-show="item._toggling" class="w-3 h-3 border-2 border-current/30 border-t-current rounded-full animate-spin"></span>
                                        <span x-text="item.is_followed_by_me ? 'Mengikuti' : 'Ikuti'"></span>
                                    </button>
                                </template>

                                <template x-if="!item.is_current_user && !item.can_be_followed">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 text-[11px] font-semibold">
                                        Participant
                                    </span>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div x-show="!followLoading && filteredFollowList.length === 0" class="py-10 text-center space-y-2">
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <p class="text-xs text-slate-500 font-semibold" x-text="followSearchQuery ? 'Tidak ada pengguna yang cocok.' : (followModalTab === 'followers' ? 'Belum ada pengikut.' : 'Belum mengikuti siapa pun.')"></p>
                    </div>

                </div>

                <!-- Footer -->
                <div class="p-3 bg-slate-50 border-t border-slate-100 text-center">
                    <button type="button" @click="followModalOpen = false" class="text-xs font-bold text-slate-500 hover:text-slate-800">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
function profileManager() {
    return {
        statusModalOpen: false,
        passwordModalOpen: false,
        photoModalOpen: false,
        viewPhotoModalOpen: false,
        changeEmailModalOpen: false,
        addInterestOpen: false,
        newInterest: '',
        interests: ['Design & Creative', 'Technology', 'Music & Culture'],

        // Photo Upload / Paste States
        photoPreview: null,
        hasSelectedPhoto: false,
        photoFileName: '',

        // Change Email States
        changeEmailStep: 1,
        newEmailInput: '',
        emailOtpInput: '',
        emailLoading: false,
        emailError: '',
        emailSuccess: '',
        resendCooldown: 0,
        resendTimer: null,

        removeInterest(index) {
            this.interests.splice(index, 1);
        },

        addInterest() {
            if (this.newInterest.trim() !== '') {
                this.interests.push(this.newInterest.trim());
                this.newInterest = '';
                this.addInterestOpen = false;
            }
        },

        handlePhotoChange(e) {
            const file = e.target.files && e.target.files[0];
            if (file) {
                this.photoFileName = file.name;
                this.hasSelectedPhoto = true;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    this.photoPreview = ev.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        handlePaste(event) {
            if (!this.photoModalOpen) {
                return;
            }
            const clipboardData = event.clipboardData || (window.clipboardData);
            if (!clipboardData || !clipboardData.items) {
                return;
            }

            for (let i = 0; i < clipboardData.items.length; i++) {
                const item = clipboardData.items[i];
                if (item.type.indexOf('image') !== -1) {
                    const blob = item.getAsFile();
                    if (blob) {
                        this.photoFileName = 'tempel-foto-' + Date.now() + '.png';
                        this.hasSelectedPhoto = true;

                        const file = new File([blob], this.photoFileName, { type: blob.type });
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        const fileInput = document.getElementById('avatar_file_input');
                        if (fileInput) {
                            fileInput.files = dataTransfer.files;
                        }

                        const reader = new FileReader();
                        reader.onload = (ev) => {
                            this.photoPreview = ev.target.result;
                        };
                        reader.readAsDataURL(file);
                        break;
                    }
                }
            }
        },

        closePhotoModal() {
            this.photoModalOpen = false;
            this.photoPreview = null;
            this.hasSelectedPhoto = false;
            this.photoFileName = '';
            const input = document.getElementById('avatar_file_input');
            if (input) {
                input.value = '';
            }
        },

        openChangeEmailModal() {
            this.changeEmailModalOpen = true;
            this.changeEmailStep = 1;
            this.newEmailInput = '';
            this.emailOtpInput = '';
            this.emailError = '';
            this.emailSuccess = '';
        },

        closeChangeEmailModal() {
            this.changeEmailModalOpen = false;
            this.changeEmailStep = 1;
            this.newEmailInput = '';
            this.emailOtpInput = '';
            this.emailError = '';
            this.emailSuccess = '';
        },

        sendEmailOtp() {
            const email = this.newEmailInput ? this.newEmailInput.trim() : '';
            if (!email || !email.includes('@')) {
                this.emailError = 'Silakan masukkan alamat email yang valid.';
                return;
            }

            this.emailLoading = true;
            this.emailError = '';
            this.emailSuccess = '';

            fetch('{{ route("participant.profile.change-email.request") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ new_email: email })
            })
            .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, data })))
            .then(({ ok, data }) => {
                this.emailLoading = false;
                if (ok && data.success) {
                    this.changeEmailStep = 2;
                    this.emailSuccess = data.message;
                    this.startResendCountdown();
                } else {
                    let errMsg = data.message || 'Gagal mengirim kode OTP.';
                    if (data.errors) {
                        errMsg = Object.values(data.errors).flat().join(' ');
                    }
                    this.emailError = errMsg;
                }
            })
            .catch(() => {
                this.emailLoading = false;
                this.emailError = 'Terjadi kesalahan koneksi saat mengirim kode OTP.';
            });
        },

        verifyEmailOtp() {
            const otp = this.emailOtpInput ? this.emailOtpInput.replace(/\D/g, '') : '';
            this.emailOtpInput = otp;
            if (!otp || otp.length !== 6) {
                this.emailError = 'Silakan masukkan 6 digit angka kode OTP verifikasi.';
                return;
            }

            this.emailLoading = true;
            this.emailError = '';
            this.emailSuccess = '';

            fetch('{{ route("participant.profile.change-email.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    new_email: this.newEmailInput.trim(),
                    otp: otp
                })
            })
            .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, data })))
            .then(({ ok, data }) => {
                this.emailLoading = false;
                if (ok && data.success) {
                    this.emailSuccess = data.message;
                    setTimeout(() => {
                        window.location.reload();
                    }, 800);
                } else {
                    let errMsg = data.message || 'Kode OTP tidak valid.';
                    if (data.errors) {
                        errMsg = Object.values(data.errors).flat().join(' ');
                    }
                    this.emailError = errMsg;
                }
            })
            .catch(() => {
                this.emailLoading = false;
                this.emailError = 'Terjadi kesalahan saat memverifikasi kode OTP.';
            });
        },

        startResendCountdown() {
            this.resendCooldown = 60;
            if (this.resendTimer) {
                clearInterval(this.resendTimer);
            }
            this.resendTimer = setInterval(() => {
                if (this.resendCooldown > 0) {
                    this.resendCooldown--;
                } else {
                    clearInterval(this.resendTimer);
                    this.resendTimer = null;
                }
            }, 1000);
        },

        // Social Follow States & Methods
        followModalOpen: false,
        followModalTab: 'followers',
        followLoading: false,
        followList: [],
        followSearchQuery: '',
        followersCount: {{ $user->followers_count }},
        followingCount: {{ $user->following_count }},

        openFollowModal(tab = 'followers') {
            this.followModalTab = tab;
            this.followModalOpen = true;
            this.followSearchQuery = '';
            this.fetchFollowList();
        },

        switchFollowTab(tab) {
            this.followModalTab = tab;
            this.followSearchQuery = '';
            this.fetchFollowList();
        },

        fetchFollowList() {
            this.followLoading = true;
            const endpoint = this.followModalTab === 'followers' 
                ? '{{ route("social.followers", $user->id) }}'
                : '{{ route("social.following", $user->id) }}';

            fetch(endpoint, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                this.followLoading = false;
                if (data.success) {
                    this.followList = data[this.followModalTab] || [];
                }
            })
            .catch(() => {
                this.followLoading = false;
                this.followList = [];
            });
        },

        get filteredFollowList() {
            if (!this.followSearchQuery.trim()) return this.followList;
            const q = this.followSearchQuery.toLowerCase();
            return this.followList.filter(u => 
                (u.name && u.name.toLowerCase().includes(q)) || 
                (u.role && u.role.toLowerCase().includes(q))
            );
        },

        toggleFollowUser(item) {
            if (item.is_current_user || item._toggling) return;
            item._toggling = true;

            fetch(`/users/${item.id}/follow`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                item._toggling = false;
                if (data.success) {
                    item.is_followed_by_me = data.is_following;
                    this.followingCount = data.following_count;
                } else {
                    alert(data.message || 'Gagal memperbarui status mengikuti.');
                }
            })
            .catch(() => {
                item._toggling = false;
                alert('Terjadi kesalahan koneksi saat mengikuti akun.');
            });
        }
    };
}
</script>
@endsection
