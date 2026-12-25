@php
    $initialMode = $initialMode ?? (request()->routeIs('register') ? 'register' : 'login');
    if (old('name')) {
        $initialMode = 'register';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title x-data="{ title: '{{ $initialMode === 'register' ? 'Create account - PlanEvent' : 'Log in - PlanEvent' }}' }" 
           x-text="title" 
           x-on:auth-mode-changed.window="title = $event.detail === 'register' ? 'Create account - PlanEvent' : 'Log in - PlanEvent'">
        {{ $initialMode === 'register' ? 'Create account - PlanEvent' : 'Log in - PlanEvent' }}
    </title>
    <meta name="description" content="PlanEvent - Your next great experience is waiting.">
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        [x-cloak] { display: none !important; }
        
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #FAF9F6 !important;
            color: #141414 !important;
        }

        .brand-btn-primary {
            background-color: #FF4F17 !important;
            color: #FFFFFF !important;
            border: 1px solid transparent !important;
            box-shadow: 0 1px 3px rgba(20, 20, 20, 0.08) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .brand-btn-primary:hover {
            background-color: #E03E0B !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(255, 79, 23, 0.25) !important;
        }
        .brand-btn-primary:active {
            transform: translateY(0);
        }

        .glass-pill {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
        }

        /* Ultra-smooth cinematic panel glide (Quintic spring curve) */
        .auth-panel-glide {
            transition: transform 0.88s cubic-bezier(0.76, 0, 0.24, 1), 
                        box-shadow 0.88s cubic-bezier(0.76, 0, 0.24, 1) !important;
            will-change: transform;
        }

        /* Dynamic Motion Blur & Fade on Hero Background Image */
        .auth-hero-img {
            transition: filter 0.5s cubic-bezier(0.4, 0, 0.2, 1), 
                        opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1), 
                        transform 0.95s cubic-bezier(0.76, 0, 0.24, 1) !important;
            will-change: filter, opacity, transform;
        }

        /* Dynamic Kinetic Motion Blur on Text during Slide */
        .auth-text-motion {
            transition: filter 0.45s cubic-bezier(0.25, 1, 0.5, 1), 
                        opacity 0.45s cubic-bezier(0.25, 1, 0.5, 1), 
                        transform 0.55s cubic-bezier(0.16, 1, 0.3, 1) !important;
            will-change: filter, opacity, transform;
        }

        /* Neon light beam dividing seam */
        .auth-divider-glow {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, 
                rgba(99, 102, 241, 0) 0%, 
                rgba(99, 102, 241, 0.7) 20%, 
                rgba(168, 85, 247, 0.9) 50%, 
                rgba(236, 72, 153, 0.7) 80%, 
                rgba(236, 72, 153, 0) 100%);
            box-shadow: 0 0 25px 4px rgba(99, 102, 241, 0.5), 0 0 10px 2px rgba(168, 85, 247, 0.7);
            pointer-events: none;
            z-index: 30;
            transition: opacity 0.4s ease;
        }

        /* Smooth subtle pulse for ambient glow */
        @keyframes soft-pulse {
            0%, 100% { opacity: 0.35; transform: scale(1); }
            50% { opacity: 0.55; transform: scale(1.05); }
        }
        .animate-soft-pulse {
            animation: soft-pulse 7s ease-in-out infinite;
        }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full font-sans antialiased text-[#141414] bg-[#FAF9F6] selection:bg-[#FF4F17] selection:text-white overflow-x-hidden">

    <div class="relative min-h-screen w-full flex flex-col lg:flex-row overflow-x-hidden bg-slate-50/50"
         x-data="{
            mode: '{{ $initialMode }}',
            slideDirection: '{{ $initialMode === 'register' ? 'to-register' : 'to-login' }}',
            isDesktop: window.innerWidth >= 1024,
            mounted: false,
            isAnimating: false,
            isImageBlurred: false,
            isTextBlurred: false,
            activeImageIndex: 0,
            images: [
                'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1400&auto=format&fit=crop&q=85',
                '{{ asset('images/featured_event.jpg') }}',
                '{{ asset('images/event_music.jpg') }}',
                '{{ asset('images/event_tech.jpg') }}',
                '{{ asset('images/become_organizer_hero.jpg') }}'
            ],
            
            init() {
                this.isDesktop = window.innerWidth >= 1024;
                window.addEventListener('resize', () => {
                    this.isDesktop = window.innerWidth >= 1024;
                });

                window.addEventListener('popstate', (e) => {
                    const isReg = window.location.pathname.includes('register');
                    this.slideDirection = isReg ? 'to-register' : 'to-login';
                    this.mode = isReg ? 'register' : 'login';
                    window.dispatchEvent(new CustomEvent('auth-mode-changed', { detail: this.mode }));
                });

                requestAnimationFrame(() => {
                    setTimeout(() => {
                        this.mounted = true;
                    }, 60);
                });

                // Auto-cycle images smoothly every 6 seconds when idle
                setInterval(() => {
                    if (!this.isAnimating) {
                        this.isImageBlurred = true;
                        setTimeout(() => {
                            this.activeImageIndex = (this.activeImageIndex + 1) % this.images.length;
                            setTimeout(() => {
                                this.isImageBlurred = false;
                            }, 180);
                        }, 350);
                    }
                }, 6000);
            },

            switchTo(target) {
                if (this.isAnimating || this.mode === target) return;
                this.isAnimating = true;
                this.isImageBlurred = true; // Blur image so it becomes obscured during slide
                this.isTextBlurred = true;  // Motion blur text content during slide
                this.slideDirection = target === 'register' ? 'to-register' : 'to-login';
                this.mode = target;

                const url = target === 'register' ? '{{ route('register') }}' : '{{ route('login') }}';
                window.history.pushState({ mode: target }, '', url);
                window.dispatchEvent(new CustomEvent('auth-mode-changed', { detail: target }));

                // Swap to next image midway through slide while blurred
                setTimeout(() => {
                    this.activeImageIndex = (this.activeImageIndex + 1) % this.images.length;
                }, 380);

                // Unblur and reveal new text and photo as slide lands smoothly
                setTimeout(() => {
                    this.isImageBlurred = false;
                    this.isTextBlurred = false;
                }, 620);

                setTimeout(() => {
                    this.isAnimating = false;
                }, 900);
            }
         }"
         x-init="init()">
        
        <!-- ==================== LEFT/RIGHT PANEL: HERO VISUAL SIDEBAR ==================== -->
        <div class="lg:w-1/2 relative hidden lg:flex flex-col justify-between p-10 xl:p-14 bg-slate-950 overflow-hidden text-white z-20 flex-shrink-0"
             :class="mounted ? 'auth-panel-glide' : ''"
             :style="isDesktop && mode === 'register' 
                ? 'transform: translateX(100%); box-shadow: -25px 0 60px -10px rgba(15, 23, 42, 0.5);' 
                : 'transform: translateX(0); box-shadow: 25px 0 60px -10px rgba(15, 23, 42, 0.5);'">
            
            <!-- Dynamic Glowing Divider Beam -->
            <div class="auth-divider-glow"
                 :class="isAnimating ? 'opacity-100' : 'opacity-70'"
                 :style="mode === 'register' ? 'left: 0;' : 'right: 0;'"></div>

            <!-- Background Image with Motion Blur, Darkness & Parallax Transition -->
            <img :src="images[activeImageIndex]" 
                 alt="PlanEvent experience atmosphere" 
                 class="auth-hero-img absolute inset-0 w-full h-full object-cover object-center"
                 :style="{
                    filter: isImageBlurred ? 'blur(36px) brightness(0.3) saturate(1.4)' : 'blur(0px) brightness(1) saturate(1)',
                    opacity: isImageBlurred ? '0.12' : '0.68',
                    transform: isDesktop && mode === 'register' 
                        ? (isImageBlurred ? 'scale(1.22) translateX(-4%)' : 'scale(1.12) translateX(-4%)') 
                        : (isImageBlurred ? 'scale(1.22) translateX(4%)' : 'scale(1.12) translateX(4%)')
                 }">
            
            <!-- Frosted Glass Mist Overlay during slide for deep blur look -->
            <div class="absolute inset-0 pointer-events-none transition-opacity duration-500 z-[5]"
                 :class="isImageBlurred ? 'opacity-90 bg-slate-950/70 backdrop-blur-xl' : 'opacity-0'"></div>

            <!-- Atmospheric Gradient Vignette -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/45 to-slate-950/20 z-[6]"></div>

            <!-- Top Brand Logo -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                    <div class="w-12 h-12 flex items-center justify-center overflow-hidden group-hover:scale-105 transition duration-300">
                        <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white drop-shadow-sm">PlanEvent</span>
                </a>
            </div>

            <!-- Middle Text Content with Dynamic Motion Blur on Slide -->
            <div class="relative z-10 space-y-6 my-auto max-w-lg auth-text-motion"
                 :style="isTextBlurred 
                    ? 'filter: blur(14px); opacity: 0.15; transform: scale(0.96) translateY(4px);' 
                    : 'filter: blur(0px); opacity: 1; transform: scale(1) translateY(0);'">
                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white text-[#141414] font-extrabold text-[11px] uppercase tracking-wider shadow-xs border border-[#E5E5E0]">
                    <span>GOOD PEOPLE. GREAT EXPERIENCES.</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl xl:text-5xl font-black tracking-tight text-white leading-[1.15] drop-shadow-sm">
                    Your people.<br>
                    Your next experience.
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-300 text-base leading-relaxed font-normal">
                    Discover something new, meet someone inspiring, and make room for moments that matter.
                </p>
            </div>

            <!-- Footer Bar with Image Indicator Dots -->
            <div class="relative z-10 pt-6 border-t border-white/10 flex items-center justify-between text-xs text-slate-400 font-medium">
                <span>© 2026 PlanEvent by Zodiak Grup · All rights reserved.</span>

                <!-- Photo Indicators -->
                <div class="flex items-center gap-1.5" title="Foto pengalaman berganti">
                    <template x-for="(img, idx) in images" :key="idx">
                        <span class="h-1 rounded-full transition-all duration-500"
                              :class="activeImageIndex === idx ? 'w-5 bg-[#FF4F17]' : 'w-1.5 bg-white/30'"></span>
                    </template>
                </div>
            </div>
        </div>

        <!-- ==================== RIGHT/LEFT PANEL: FORM AREA ==================== -->
        <div class="w-full lg:w-1/2 min-h-screen flex flex-col justify-between p-6 sm:p-10 lg:p-12 xl:p-16 bg-white z-10 flex-shrink-0 overflow-y-auto"
             :class="mounted ? 'auth-panel-glide' : ''"
             :style="isDesktop && mode === 'register' 
                ? 'transform: translateX(-100%);' 
                : 'transform: translateX(0);'">
            
            <!-- Top Header Bar -->
            <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-[#FF4F17] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Back to PlanEvent</span>
                </a>
                <button type="button" id="auth-need-help-btn" onclick="window.dispatchEvent(new CustomEvent('open-auth-help', { detail: { tab: 'faq' } }))" class="text-slate-500 hover:text-[#141414] transition font-semibold cursor-pointer">
                    Need help?
                </button>
            </div>

            <!-- Forms Container with Dynamic Motion Blur on Slide -->
            <div class="w-full max-w-md mx-auto my-auto py-6 sm:py-8 relative auth-text-motion"
                 :style="isTextBlurred 
                    ? 'filter: blur(14px); opacity: 0.15; transform: scale(0.97);' 
                    : 'filter: blur(0px); opacity: 1; transform: scale(1);'">

                <!-- ==================== 1. LOGIN FORM ==================== -->
                <div x-show="mode === 'login'"
                     x-transition:enter="transition ease-out duration-400 delay-200"
                     x-transition:enter-start="opacity-0 translate-x-8"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-8">
                    
                    <!-- Heading -->
                    <div class="mb-8">
                        <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-[#141414]">
                            Welcome back
                        </h2>
                        <p class="text-slate-500 text-sm font-medium mt-1">
                            Your next great experience is waiting.
                        </p>
                    </div>

                    <!-- Flash Success -->
                    @if (session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Login Validation Errors -->
                    @if ($errors->any() && (!old('name') || request()->routeIs('login')))
                        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium space-y-1">
                            @foreach ($errors->all() as $error)
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $error }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <label for="login_email" class="block text-xs font-bold text-[#141414] uppercase tracking-wider mb-2">
                                Email address
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="login_email" 
                                    value="{{ old('email') }}"
                                    placeholder="masukkan email anda" 
                                    required 
                                    class="w-full pl-10 pr-4 py-3 bg-[#FAF9F6] border border-[#E5E5E0] rounded-xl text-[#141414] placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-[#FF4F17]/20 focus:bg-white focus:border-[#FF4F17] transition"
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div x-data="{ showLoginPassword: false }">
                            <label for="login_password" class="block text-xs font-bold text-[#141414] uppercase tracking-wider mb-2">
                                Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input 
                                    :type="showLoginPassword ? 'text' : 'password'" 
                                    name="password" 
                                    id="login_password" 
                                    placeholder="••••••••••••" 
                                    required 
                                    class="w-full pl-10 pr-11 py-3 bg-[#FAF9F6] border border-[#E5E5E0] rounded-xl text-[#141414] placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-[#FF4F17]/20 focus:bg-white focus:border-[#FF4F17] transition"
                                >
                                <button 
                                    type="button" 
                                    @click="showLoginPassword = !showLoginPassword" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#141414] focus:outline-none transition cursor-pointer"
                                    tabindex="-1"
                                    :aria-label="showLoginPassword ? 'Hide password' : 'Show password'"
                                >
                                    <svg x-show="!showLoginPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showLoginPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Remember me & Forgot Password -->
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded text-[#FF4F17] focus:ring-[#FF4F17] border-[#E5E5E0] transition">
                                <span class="font-semibold text-slate-600">Remember me</span>
                            </label>

                            <a href="{{ route('password.request') }}" class="font-bold text-[#FF4F17] hover:text-[#E03E0B] hover:underline transition">Forgot password?</a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full brand-btn-primary text-white font-bold py-3.5 rounded-xl shadow-xs text-base transition flex items-center justify-center gap-2 mt-2 cursor-pointer">
                            <span>Log in</span>
                        </button>
                    </form>

                    <!-- Switch to Register Link (Without Arrow) -->
                    <div class="mt-8 text-center space-y-3">
                        <p class="text-xs sm:text-sm text-slate-600 font-medium">
                            New to PlanEvent? 
                            <a href="{{ route('register') }}" 
                               @click.prevent="switchTo('register')" 
                                class="font-bold text-[#FF4F17] hover:text-[#E03E0B] hover:underline transition cursor-pointer">
                                Create an account
                            </a>
                        </p>

                        <p class="text-[11px] text-slate-400 font-medium max-w-xs mx-auto leading-relaxed">
                            One account for every experience. Participants and organizers sign in here.
                        </p>
                    </div>

                </div>

                <!-- ==================== 2. REGISTER FORM ==================== -->
                <div x-show="mode === 'register'"
                     x-cloak
                     x-transition:enter="transition ease-out duration-400 delay-200"
                     x-transition:enter-start="opacity-0 -translate-x-8"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 translate-x-8">
                    
                    <!-- Heading -->
                    <div class="mb-6">
                        <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-[#141414]">
                            Make room for more
                        </h2>
                        <p class="text-slate-500 text-sm font-medium mt-1">
                            Create your account. Find your people.
                        </p>
                    </div>

                    <!-- Register Validation Errors -->
                    @if ($errors->any() && (old('name') || request()->routeIs('register')))
                        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium space-y-1">
                            @foreach ($errors->all() as $error)
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $error }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ route('register') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Full Name -->
                        <div>
                            <label for="register_name" class="block text-xs font-bold text-[#141414] uppercase tracking-wider mb-1.5">
                                Full name *
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                id="register_name" 
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama anda" 
                                required 
                                class="w-full px-4 py-3 bg-[#FAF9F6] border border-[#E5E5E0] rounded-xl text-[#141414] placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-[#FF4F17]/20 focus:bg-white focus:border-[#FF4F17] transition"
                            >
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label for="register_email" class="block text-xs font-bold text-[#141414] uppercase tracking-wider mb-1.5">
                                Email address *
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                id="register_email" 
                                value="{{ old('email') }}"
                                placeholder="Masukkan email anda" 
                                required 
                                class="w-full px-4 py-3 bg-[#FAF9F6] border border-[#E5E5E0] rounded-xl text-[#141414] placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-[#FF4F17]/20 focus:bg-white focus:border-[#FF4F17] transition"
                            >
                        </div>

                        <!-- Password -->
                        <div x-data="{ showRegisterPassword: false }">
                            <label for="register_password" class="block text-xs font-bold text-[#141414] uppercase tracking-wider mb-1.5">
                                Password *
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input 
                                    :type="showRegisterPassword ? 'text' : 'password'" 
                                    name="password" 
                                    id="register_password" 
                                    placeholder="••••••••••••" 
                                    required 
                                    minlength="8"
                                    class="w-full pl-10 pr-11 py-3 bg-[#FAF9F6] border border-[#E5E5E0] rounded-xl text-[#141414] placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-[#FF4F17]/20 focus:bg-white focus:border-[#FF4F17] transition"
                                >
                                <button 
                                    type="button" 
                                    @click="showRegisterPassword = !showRegisterPassword" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#141414] focus:outline-none transition cursor-pointer"
                                    tabindex="-1"
                                    :aria-label="showRegisterPassword ? 'Hide password' : 'Show password'"
                                >
                                    <svg x-show="!showRegisterPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showRegisterPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-500 font-medium mt-1.5">
                                Use at least 8 characters, with a number and a symbol.
                            </p>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="pt-1">
                            <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" name="terms" id="register_terms" required class="w-4 h-4 mt-0.5 rounded text-[#FF4F17] focus:ring-[#FF4F17] border-[#E5E5E0] transition">
                                <span class="text-xs text-slate-600 font-semibold leading-normal">
                                    I agree to the <a href="#" class="text-[#FF4F17] underline">Terms of service</a> and <a href="#" class="text-[#FF4F17] underline">Privacy policy</a>.
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full brand-btn-primary text-white font-bold py-3.5 rounded-xl shadow-xs text-base transition flex items-center justify-center gap-2 mt-2 cursor-pointer">
                            <span>Create account</span>
                        </button>
                    </form>

                    <!-- Participant Info Banner -->
                    <div class="mt-6 p-4 rounded-2xl bg-[#FAF9F6] border border-[#E5E5E0] flex gap-3 text-left">
                        <div class="w-8 h-8 rounded-full bg-[#FF4F17]/10 text-[#FF4F17] flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="space-y-0.5">
                            <h4 class="text-xs font-bold text-[#141414]">Start as a Participant</h4>
                            <p class="text-[11px] text-slate-600 font-medium leading-relaxed">
                                Discover and register for events right away. Apply for organizer access later using this same account.
                            </p>
                        </div>
                    </div>

                    <!-- Switch to Login Link (Without Arrow) -->
                    <div class="mt-6 text-center">
                        <p class="text-xs sm:text-sm text-slate-600 font-medium">
                            Already have an account? 
                            <a href="{{ route('login') }}" 
                               @click.prevent="switchTo('login')" 
                                class="font-bold text-[#FF4F17] hover:text-[#E03E0B] hover:underline transition cursor-pointer">
                                Log in
                            </a>
                        </p>
                    </div>

                </div>

            </div>

            <!-- Footer links -->
            <div class="flex items-center justify-center gap-4 text-xs font-medium text-slate-400">
                <a href="#" class="hover:text-slate-600 transition">Privacy policy</a>
                <span>·</span>
                <a href="#" class="hover:text-slate-600 transition">Terms of service</a>
            </div>

        </div>

    </div>

    @include('partials.auth-help-modal')
    @include('partials.page-loader')
</body>
</html>
