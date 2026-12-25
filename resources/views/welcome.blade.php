<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PlanEvent - Find your next great experience</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">
    <meta name="description" content="PlanEvent - Discover events, seminars, workshops, and conferences.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">

    <!-- Tailwind / Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC !important;
            background-image: none !important;
            color: #141414;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .hero-dot-grid {
            background-image: radial-gradient(rgba(148, 163, 184, 0.35) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .brand-gradient-text {
            color: #FF4F17 !important;
            background: none !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: #FF4F17 !important;
        }

        .brand-btn-primary {
            background: #FF4F17 !important;
            color: #FFFFFF !important;
            border: 1px solid transparent;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 1px 3px rgba(20, 20, 20, 0.08) !important;
        }

        .brand-btn-primary:hover {
            background: #E03E0B !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 79, 23, 0.25) !important;
        }

        .card-hover {
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -4px rgba(20, 20, 20, 0.06);
            border-color: #D4D4CE !important;
        }

        /* Editorial Clean Panels & Badges */
        .glass-panel {
            background: #FFFFFF !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: 1px solid #CBD5E1 !important;
            box-shadow: 0 1px 3px rgba(20, 20, 20, 0.04) !important;
        }

        .glass-badge {
            background: #E2E8F0 !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: 1px solid #CBD5E1 !important;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border-bottom: 1px solid #CBD5E1 !important;
        }

        /* Dynamic Animated Ambient Mesh Blobs */
        @keyframes blob {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            33% {
                transform: translate(30px, -45px) scale(1.08);
            }
            66% {
                transform: translate(-25px, 25px) scale(0.95);
            }
        }

        .animate-blob {
            animation: blob 10s infinite ease-in-out;
        }

        .animation-delay-2000 {
            animation-delay: 2.5s;
        }

        .animation-delay-3000 {
            animation-delay: 4s;
        }

        .animation-delay-4000 {
            animation-delay: 6s;
        }

        /* Smooth Floating Animations */
        @keyframes float-slow {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-8px) rotate(1.2deg);
            }
        }

        @keyframes float-reverse {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(8px) rotate(-1.2deg);
            }
        }

        .animate-float {
            animation: float-slow 4.5s ease-in-out infinite;
        }

        .animate-float-delayed {
            animation: float-reverse 5s ease-in-out infinite 1.2s;
        }

        .perspective-1000 {
            perspective: 1000px;
        }

        /* Scroll Pop-Up Animations */
        .scroll-pop {
            opacity: 0;
            transform: translateY(28px) scale(0.97);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .scroll-pop.pop-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .scroll-pop-left {
            opacity: 0;
            transform: translateX(-28px) scale(0.97);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .scroll-pop-left.pop-visible {
            opacity: 1;
            transform: translateX(0) scale(1);
        }

        .scroll-pop-right {
            opacity: 0;
            transform: translateX(28px) scale(0.97);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .scroll-pop-right.pop-visible {
            opacity: 1;
            transform: translateX(0) scale(1);
        }

        .scroll-pop-scale {
            opacity: 0;
            transform: scale(0.93) translateY(24px);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .scroll-pop-scale.pop-visible {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        /* Stagger Delays */
        .delay-75 { transition-delay: 75ms; }
        .delay-100 { transition-delay: 100ms; }
        .delay-150 { transition-delay: 150ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-250 { transition-delay: 250ms; }
        .delay-300 { transition-delay: 300ms; }
        .delay-350 { transition-delay: 350ms; }
        .delay-400 { transition-delay: 400ms; }
        .delay-500 { transition-delay: 500ms; }
    </style>

    <!-- Alpine.js for lightweight UI interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="antialiased selection:bg-[#FF4F17] selection:text-white" x-data="{ 
    mobileMenuOpen: false,
    showAuthModal: false,
    selectedCategory: 'all',
    bookmarks: {},
    toggleBookmark(id) {
        this.bookmarks[id] = !this.bookmarks[id];
    }
}">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-50 glass-nav border-b border-[#CBD5E1] transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Brand Logo -->
                <div class="flex items-center gap-6 lg:gap-10">
                    <a href="#" class="flex items-center gap-2.5 group">
                        <div
                            class="w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center overflow-hidden group-hover:scale-105 transition duration-200">
                            <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                        </div>
                        <span
                            class="text-lg sm:text-xl font-extrabold tracking-tight text-[#141414] group-hover:text-[#FF4F17] transition">PlanEvent</span>
                    </a>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="#discover"
                            class="text-sm font-semibold text-[#141414]/75 hover:text-[#FF4F17] transition">Discover
                            events</a>
                        <a href="#how-it-works"
                            class="text-sm font-semibold text-[#141414]/75 hover:text-[#FF4F17] transition">How it
                            works</a>
                        <a href="#organizers"
                            class="text-sm font-semibold text-[#141414]/75 hover:text-[#FF4F17] transition">For
                            organizers</a>
                    </nav>
                </div>

                <!-- Right Nav CTA Buttons & Mobile Hamburger -->
                <div class="flex items-center gap-2 sm:gap-4">
                    <!-- Desktop Auth Buttons -->
                    <div class="hidden sm:flex items-center gap-3">
                        @auth
                            @if (Auth::user()->isStaffAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                    class="brand-btn-primary text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-xs transition inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Admin Portal</span>
                                </a>
                            @elseif (Auth::user()->isOrganizer())
                                <a href="{{ route('organizer.dashboard') }}"
                                    class="brand-btn-primary text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-xs transition inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <span>Organizer Workspace</span>
                                </a>
                            @else
                                <a href="{{ route('participant.my-events') }}"
                                    class="text-xs sm:text-sm font-bold text-[#141414] hover:text-[#FF4F17] px-3 py-2 transition">
                                    My Events
                                </a>
                                <a href="{{ route('dashboard') }}"
                                    class="brand-btn-primary text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-xs transition inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            @endif
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="text-xs sm:text-sm font-bold text-rose-600 hover:text-rose-800 px-2 py-2 transition">
                                    Log out
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="text-sm font-bold text-[#141414] hover:text-[#FF4F17] px-4 py-2 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                                class="brand-btn-primary text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-xs transition">
                                Get started
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile Quick CTA (small screen button) -->
                    <div class="flex sm:hidden items-center gap-1.5">
                        @auth
                            @if (Auth::user()->isStaffAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                    class="brand-btn-primary text-white text-xs font-bold px-3 py-2 rounded-xl shadow-xs transition">
                                    Admin Portal
                                </a>
                            @elseif (Auth::user()->isOrganizer())
                                <a href="{{ route('organizer.dashboard') }}"
                                    class="brand-btn-primary text-white text-xs font-bold px-3 py-2 rounded-xl shadow-xs transition">
                                    Workspace
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                    class="brand-btn-primary text-white text-xs font-bold px-3 py-2 rounded-xl shadow-xs transition">
                                    Dashboard
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] px-2.5 py-2 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                                class="brand-btn-primary text-white text-xs font-bold px-3 py-2 rounded-xl shadow-xs transition">
                                Register
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile Hamburger Button -->
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 flex items-center justify-center transition focus:outline-none cursor-pointer"
                        aria-label="Toggle navigation menu">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Slide-Down Dropdown Menu -->
            <div x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="md:hidden pb-5 pt-2 border-t border-[#CBD5E1] space-y-3">
                <nav class="flex flex-col space-y-1">
                    <a href="#discover" @click="mobileMenuOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-[#141414] hover:bg-[#141414]/5 hover:text-[#FF4F17] transition">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Discover events</span>
                    </a>
                    <a href="#how-it-works" @click="mobileMenuOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-[#141414] hover:bg-[#141414]/5 hover:text-[#FF4F17] transition">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>How it works</span>
                    </a>
                    <a href="#organizers" @click="mobileMenuOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-[#141414] hover:bg-[#141414]/5 hover:text-[#FF4F17] transition">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>For organizers</span>
                    </a>

                    @auth
                        <div class="pt-2 border-t border-[#CBD5E1] mt-2 space-y-1">
                            <a href="{{ route('participant.my-events') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-[#141414] hover:bg-[#141414]/5 hover:text-[#FF4F17] transition">
                                <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z" />
                                </svg>
                                <span>My Events</span>
                            </a>
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-[#141414] hover:bg-[#141414]/5 hover:text-[#FF4F17] transition">
                                <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="pt-1">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer">
                                    <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Log out</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="pt-3 border-t border-[#CBD5E1] mt-2 grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}"
                                class="text-center px-4 py-2.5 rounded-xl border border-[#CBD5E1] text-[#141414] font-bold text-sm hover:bg-black/5 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                                class="text-center brand-btn-primary text-white font-bold text-sm px-4 py-2.5 rounded-xl shadow-xs transition">
                                Get started
                            </a>
                        </div>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div id="flash-success" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 transition-all duration-500 ease-in-out">
            <div
                class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button"
                    onclick="const el = document.getElementById('flash-success'); if (el) { el.style.opacity = '0'; el.style.transform = 'translateY(-8px)'; setTimeout(() => el.remove(), 400); }"
                    class="text-emerald-500 hover:text-emerald-700 p-1 rounded-lg hover:bg-emerald-100/50 transition"
                    title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('flash-success');
                if (el) {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-8px)';
                    setTimeout(() => el.remove(), 500);
                }
            }, 3500);
        </script>
    @endif

    <main>
        <!-- Hero Section -->
        <section class="relative pt-10 pb-16 lg:pt-16 lg:pb-24 overflow-hidden hero-dot-grid bg-[#F8FAFC]">
            <!-- Focused Warm Accent Glow behind Hero Featured Card -->
            <div class="pointer-events-none absolute -top-20 right-0 w-[34rem] h-[34rem] rounded-full bg-[#FF4F17]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 left-1/4 w-96 h-96 rounded-full bg-amber-300/10 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-white to-transparent"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                    <!-- Left Content Column -->
                    <div class="lg:col-span-6 space-y-6 scroll-pop-left pop-visible">
                        <!-- Main Heading -->
                        <h1
                            class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-[#141414] leading-[1.12]">
                            Find your next<br>
                            <span class="brand-gradient-text">great experience.</span>
                        </h1>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-2">
                            <a href="#discover"
                                class="brand-btn-primary text-white font-bold text-sm sm:text-base px-6 py-3.5 rounded-xl shadow-sm inline-flex items-center justify-center gap-2">
                                <span>Explore events</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                            <a href="#organizers"
                                class="bg-white hover:bg-[#F1F5F9] text-[#141414] border border-[#CBD5E1] font-bold text-sm sm:text-base px-6 py-3.5 rounded-xl shadow-xs transition inline-flex items-center justify-center hover:border-[#141414]">
                                Become an organizer
                            </a>
                        </div>

                        <!-- Social Proof Bar -->
                        <div
                            class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 pt-6 border-t border-[#CBD5E1]">
                            <!-- Avatar Stack -->
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2 overflow-hidden">
                                    <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover"
                                        src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80"
                                        alt="User 1">
                                    <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover"
                                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80"
                                        alt="User 2">
                                    <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover"
                                        src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80"
                                        alt="User 3">
                                    <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover"
                                        src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&auto=format&fit=crop&q=80"
                                        alt="User 4">
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-[#141414]">12,000+ participants</span>
                            </div>

                            <div class="h-4 w-px bg-[#CBD5E1] hidden sm:block"></div>

                            <!-- Rating -->
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path
                                            d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-slate-700">4.9 community rating</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Interactive Animated Dashboard Showcase Console -->
                    <div class="lg:col-span-6 scroll-pop-right pop-visible" x-data="{
                        activeTab: 0,
                        isHovering: false,
                        tiltX: 0,
                        tiltY: 0,
                        mouseX: 0,
                        mouseY: 0,
                        liked: false,
                        likesCount: 684,
                        seconds: 48,
                        events: [
                            {
                                title: 'Design Forward Summit 2026',
                                category: 'Design & Creative',
                                badgeGradient: 'bg-[#FF4F17]',
                                date: 'NOV 14, 2026',
                                city: 'KARAWANG',
                                venue: 'Resinda Grand Ballroom',
                                price: 'Rp 49.000',
                                image: '{{ asset('images/featured_event.jpg') }}',
                                tag: 'Top Rated',
                                attendees: '1,420+ joined'
                            },
                            {
                                title: 'Build Something Next - Tech & AI',
                                category: 'Technology & AI',
                                badgeGradient: 'bg-[#141414]',
                                date: 'NOV 21, 2026',
                                city: 'KARAWANG',
                                venue: 'Auditorium Unsika',
                                price: 'Gratis',
                                image: '{{ asset('images/event_tech.jpg') }}',
                                tag: 'Trending',
                                attendees: '2,150+ joined'
                            },
                            {
                                title: 'Sunset Acoustic Sessions & Indie Fest',
                                category: 'Music & Culture',
                                badgeGradient: 'bg-[#FF4F17]',
                                date: 'NOV 28, 2026',
                                city: 'KARAWANG',
                                venue: 'Sky Lounge Galuh Mas',
                                price: 'Rp 35.000',
                                image: '{{ asset('images/event_music.jpg') }}',
                                tag: 'Live Stage',
                                attendees: '980+ joined'
                            }
                        ],
                        handleMove(e) {
                            const rect = this.$refs.cardRef.getBoundingClientRect();
                            this.mouseX = e.clientX - rect.left;
                            this.mouseY = e.clientY - rect.top;
                            const centerX = rect.width / 2;
                            const centerY = rect.height / 2;
                            this.tiltX = ((this.mouseY - centerY) / centerY) * -8;
                            this.tiltY = ((this.mouseX - centerX) / centerX) * 8;
                            this.isHovering = true;
                        },
                        handleLeave() {
                            this.tiltX = 0;
                            this.tiltY = 0;
                            this.isHovering = false;
                        },
                        toggleLike() {
                            this.liked = !this.liked;
                            this.likesCount += this.liked ? 1 : -1;
                        },
                        init() {
                            setInterval(() => {
                                this.seconds = this.seconds > 0 ? this.seconds - 1 : 59;
                            }, 1000);
                        }
                    }" x-init="init()">
                        
                        <!-- Main 3D Interactive Tilt Card Container -->
                        <div class="relative perspective-1000">

                            <!-- Interactive 3D Tilting Card -->
                            <div x-ref="cardRef"
                                @mousemove="handleMove($event)"
                                @mouseleave="handleLeave()"
                                :style="`transform: perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale3d(${isHovering ? 1.02 : 1}, ${isHovering ? 1.02 : 1}, 1); transition: ${isHovering ? 'transform 0.08s ease-out' : 'transform 0.4s cubic-bezier(0.16, 1, 0.3, 1)'};`"
                                class="relative rounded-3xl overflow-hidden shadow-2xl bg-slate-900 border border-slate-700/60 cursor-pointer group">
                                
                                <!-- Mouse Follow Dynamic Spotlight Glow -->
                                <div class="absolute inset-0 pointer-events-none transition-opacity duration-300 z-10"
                                    :style="`background: radial-gradient(450px circle at ${mouseX}px ${mouseY}px, rgba(255, 79, 23, 0.12), transparent 60%); opacity: ${isHovering ? 1 : 0};`"></div>

                                <!-- Dynamic Image with Transition -->
                                <div class="relative w-full h-80 sm:h-[420px] lg:h-[460px] overflow-hidden bg-[#141414]">
                                    <img :src="events[activeTab].image" :alt="events[activeTab].title"
                                        class="w-full h-full object-cover object-center group-hover:scale-105 transition-all duration-700 opacity-90">
                                    
                                    <!-- Modern Atmospheric Gradient Vignette -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-[#141414]/60 to-black/30 p-5 sm:p-7 flex flex-col justify-between z-10">
                                        
                                        <!-- Top Bar inside Card -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <span class="px-3.5 py-1 rounded-full text-xs font-extrabold text-white shadow-xs"
                                                    :class="events[activeTab].badgeGradient"
                                                    x-text="events[activeTab].category"></span>
                                                <span class="bg-[#F1F5F9] border border-[#CBD5E1] text-[#141414] text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-xs"
                                                    x-text="events[activeTab].tag"></span>
                                            </div>

                                            <!-- Interactive Like Button -->
                                            <button type="button" @click.stop="toggleLike()"
                                                class="bg-[#F1F5F9] hover:bg-white border border-[#CBD5E1] text-[#141414] rounded-full px-3 py-1.5 flex items-center gap-1.5 transition active:scale-95 shadow-xs">
                                                <svg class="w-4 h-4 transition-transform duration-200"
                                                    :class="liked ? 'fill-[#FF4F17] text-[#FF4F17] scale-125' : 'fill-none text-[#141414]'"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                                </svg>
                                                <span class="text-xs font-bold text-[#141414]" x-text="likesCount"></span>
                                            </button>
                                        </div>

                                        <!-- Bottom Event Info -->
                                        <div class="space-y-3">
                                            <!-- Live Countdown Badge -->
                                            <div>
                                                <div class="inline-flex items-center gap-2.5 bg-[#F1F5F9] border border-[#CBD5E1] text-[#141414] px-3.5 py-1.5 rounded-full shadow-sm">
                                                    <div class="flex items-center gap-1.5 text-xs font-black text-[#FF4F17]">
                                                        <svg class="w-3.5 h-3.5 text-[#FF4F17] animate-spin" style="animation-duration: 8s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        <span>STARTS IN</span>
                                                    </div>
                                                    <div class="flex items-center gap-1 text-xs sm:text-sm font-black font-mono tracking-wider text-[#141414]">
                                                        <span class="text-[#141414]">04d</span>
                                                        <span class="text-[#FF4F17]">:</span>
                                                        <span class="text-[#141414]">12h</span>
                                                        <span class="text-[#FF4F17]">:</span>
                                                        <span class="text-[#141414]">38m</span>
                                                        <span class="text-[#FF4F17]">:</span>
                                                        <span class="text-[#FF4F17]" x-text="String(seconds).padStart(2, '0')"></span>s
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-[#FF4F17] text-xs tracking-wider font-extrabold uppercase flex items-center gap-2">
                                                <span x-text="events[activeTab].date"></span>
                                                <span>•</span>
                                                <span x-text="events[activeTab].city"></span>
                                                <span>•</span>
                                                <span x-text="events[activeTab].venue" class="truncate max-w-[150px]"></span>
                                            </div>
                                            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight"
                                                x-text="events[activeTab].title">
                                            </h2>
                                            
                                            <!-- Price and Quick CTA -->
                                            <div class="pt-2 flex items-center justify-between border-t border-white/10">
                                                <div class="flex items-baseline gap-1.5">
                                                    <span class="text-xs text-slate-300 font-medium">Tiket:</span>
                                                    <span class="text-base sm:text-lg font-black text-white" x-text="events[activeTab].price"></span>
                                                </div>
                                                <a href="#discover" class="bg-[#FF4F17] hover:bg-[#E03E0B] text-white px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                                                    <span>Explore Now</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Events Grid Section ("Something worth showing up for") -->
        <section id="discover" class="py-14 sm:py-16 bg-white border-y border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4 scroll-pop">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Something worth showing up for
                        </h2>
                    </div>

                    @auth
                        <a href="{{ route('participant.discover') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#CBD5E1] hover:border-[#141414] bg-white text-[#141414] hover:text-[#FF4F17] text-xs sm:text-sm font-bold shadow-xs transition">
                            <span>View all events</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @else
                        <button type="button" @click="showAuthModal = true"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#CBD5E1] hover:border-[#141414] bg-white text-[#141414] hover:text-[#FF4F17] text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer">
                            <span>View all events</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    @endauth
                </div>

                <!-- Events 3-Column Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-white rounded-3xl overflow-hidden border border-[#CBD5E1] shadow-xs card-hover flex flex-col group scroll-pop delay-100">
                        <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/featured_event.jpg') }}" alt="Design Forward Summit"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            <!-- Date Badge Top Left -->
                            <div
                                class="absolute top-3 left-3 bg-white rounded-lg px-2.5 py-1 text-center border border-[#CBD5E1] shadow-xs">
                                <span
                                    class="block text-[10px] font-extrabold text-[#FF4F17] uppercase tracking-wider">NOV</span>
                                <span class="block text-sm font-black text-[#141414] leading-none">14</span>
                            </div>

                            <!-- Bookmark Button Top Right -->
                            <button type="button" @click="toggleBookmark('event1')"
                                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white border border-[#CBD5E1] flex items-center justify-center text-slate-600 hover:text-[#FF4F17] transition shadow-xs cursor-pointer">
                                <svg class="w-4 h-4"
                                    :class="bookmarks['event1'] ? 'fill-[#FF4F17] text-[#FF4F17]' : 'none'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <span class="text-xs font-bold text-[#FF4F17] uppercase tracking-wider">Design &
                                    Creative</span>
                                <h3
                                    class="text-lg font-bold text-[#141414] group-hover:text-[#FF4F17] transition mt-1">
                                    Design Forward Summit
                                </h3>

                                <div class="mt-3 space-y-1.5 text-xs font-medium text-slate-500">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Sat, Nov 14 • 9:00 AM</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Resinda Grand Ballroom, Karawang Barat</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-[#CBD5E1] flex items-center justify-between">
                                <div>
                                    <span class="text-base font-extrabold text-[#141414]">Rp 49.000</span>
                                    <span class="text-xs text-slate-400 font-medium"> / orang</span>
                                </div>
                                @auth
                                    <a href="{{ route('participant.discover') }}"
                                        class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] flex items-center gap-1">
                                        <span>View event</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" @click="showAuthModal = true"
                                        class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] flex items-center gap-1 cursor-pointer">
                                        <span>View event</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-3xl overflow-hidden border border-[#CBD5E1] shadow-xs card-hover flex flex-col group scroll-pop delay-200">
                        <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/event_tech.jpg') }}" alt="Build Something Next"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            <!-- Date Badge Top Left -->
                            <div
                                class="absolute top-3 left-3 bg-white rounded-lg px-2.5 py-1 text-center border border-[#CBD5E1] shadow-xs">
                                <span
                                    class="block text-[10px] font-extrabold text-[#FF4F17] uppercase tracking-wider">NOV</span>
                                <span class="block text-sm font-black text-[#141414] leading-none">21</span>
                            </div>

                            <!-- Bookmark Button Top Right -->
                            <button type="button" @click="toggleBookmark('event2')"
                                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white border border-[#CBD5E1] flex items-center justify-center text-slate-600 hover:text-[#FF4F17] transition shadow-xs cursor-pointer">
                                <svg class="w-4 h-4"
                                    :class="bookmarks['event2'] ? 'fill-[#FF4F17] text-[#FF4F17]' : 'none'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <span
                                    class="text-xs font-bold text-[#FF4F17] uppercase tracking-wider">Technology</span>
                                <h3
                                    class="text-lg font-bold text-[#141414] group-hover:text-[#FF4F17] transition mt-1">
                                    Build Something Next
                                </h3>

                                <div class="mt-3 space-y-1.5 text-xs font-medium text-slate-500">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Sat, Nov 21 • 10:00 AM</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Auditorium Unsika, Karawang</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-[#CBD5E1] flex items-center justify-between">
                                <div>
                                    <span class="text-base font-extrabold text-emerald-600">Gratis</span>
                                    <span class="text-xs text-slate-400 font-medium"> / orang</span>
                                </div>
                                @auth
                                    <a href="{{ route('participant.discover') }}"
                                        class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] flex items-center gap-1">
                                        <span>View event</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" @click="showAuthModal = true"
                                        class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] flex items-center gap-1 cursor-pointer">
                                        <span>View event</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-3xl overflow-hidden border border-[#CBD5E1] shadow-xs card-hover flex flex-col group scroll-pop delay-300">
                        <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/event_music.jpg') }}" alt="Sunset Sessions"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            <!-- Date Badge Top Left -->
                            <div
                                class="absolute top-3 left-3 bg-white rounded-lg px-2.5 py-1 text-center border border-[#CBD5E1] shadow-xs">
                                <span
                                    class="block text-[10px] font-extrabold text-[#FF4F17] uppercase tracking-wider">NOV</span>
                                <span class="block text-sm font-black text-[#141414] leading-none">28</span>
                            </div>

                            <!-- Bookmark Button Top Right -->
                            <button type="button" @click="toggleBookmark('event3')"
                                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white border border-[#CBD5E1] flex items-center justify-center text-slate-600 hover:text-[#FF4F17] transition shadow-xs cursor-pointer">
                                <svg class="w-4 h-4"
                                    :class="bookmarks['event3'] ? 'fill-[#FF4F17] text-[#FF4F17]' : 'none'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <span class="text-xs font-bold text-[#FF4F17] uppercase tracking-wider">Music &
                                    Culture</span>
                                <h3
                                    class="text-lg font-bold text-[#141414] group-hover:text-[#FF4F17] transition mt-1">
                                    Sunset Sessions
                                </h3>

                                <div class="mt-3 space-y-1.5 text-xs font-medium text-slate-500">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Sat, Nov 28 • 5:00 PM</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Mercure Hotel, Galuh Mas Karawang</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-[#CBD5E1] flex items-center justify-between">
                                <div>
                                    <span class="text-base font-extrabold text-[#141414]">Rp 35.000</span>
                                    <span class="text-xs text-slate-400 font-medium"> / orang</span>
                                </div>
                                @auth
                                    <a href="{{ route('participant.discover') }}"
                                        class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] flex items-center gap-1">
                                        <span>View event</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" @click="showAuthModal = true"
                                        class="text-xs font-bold text-[#141414] hover:text-[#FF4F17] flex items-center gap-1 cursor-pointer">
                                        <span>View event</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Category Grid Section ("Follow your curiosity") -->
        <section class="py-16 bg-[#F8FAFC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2 scroll-pop">
                    <div>
                        <span class="text-[#FF4F17] font-extrabold text-[11px] tracking-wider uppercase block mb-1">EXPLORE BY INTEREST</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Follow your curiosity
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium">Filter upcoming experiences by topic</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">

                    <!-- Category 1 -->
                    <button type="button" @click="selectedCategory = selectedCategory === 'design' ? 'all' : 'design'"
                        class="bg-white rounded-2xl p-4 sm:p-5 border border-[#CBD5E1] shadow-xs card-hover hover:-translate-y-1 hover:border-[#141414] text-left flex flex-col justify-between h-32 sm:h-36 group transition-all duration-300 scroll-pop delay-75 cursor-pointer"
                        :class="selectedCategory === 'design' ? 'ring-2 ring-[#FF4F17] border-[#FF4F17] bg-white' : ''">
                        <div
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                            </svg>
                        </div>
                        <div>
                            <span
                                class="block text-xs sm:text-sm font-bold text-[#141414] group-hover:text-[#FF4F17] transition">Design
                                & Creative</span>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">65
                                events</span>
                        </div>
                    </button>

                    <!-- Category 2 -->
                    <button type="button" @click="selectedCategory = selectedCategory === 'tech' ? 'all' : 'tech'"
                        class="bg-white rounded-2xl p-4 sm:p-5 border border-[#CBD5E1] shadow-xs card-hover hover:-translate-y-1 hover:border-[#141414] text-left flex flex-col justify-between h-32 sm:h-36 group transition-all duration-300 scroll-pop delay-150 cursor-pointer"
                        :class="selectedCategory === 'tech' ? 'ring-2 ring-[#FF4F17] border-[#FF4F17] bg-white' : ''">
                        <div
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <div>
                            <span
                                class="block text-xs sm:text-sm font-bold text-[#141414] group-hover:text-[#FF4F17] transition">Technology</span>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">124
                                events</span>
                        </div>
                    </button>

                    <!-- Category 3 -->
                    <button type="button" @click="selectedCategory = selectedCategory === 'music' ? 'all' : 'music'"
                        class="bg-white rounded-2xl p-4 sm:p-5 border border-[#CBD5E1] shadow-xs card-hover hover:-translate-y-1 hover:border-[#141414] text-left flex flex-col justify-between h-32 sm:h-36 group transition-all duration-300 scroll-pop delay-200 cursor-pointer"
                        :class="selectedCategory === 'music' ? 'ring-2 ring-[#FF4F17] border-[#FF4F17] bg-white' : ''">
                        <div
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 .895-2 3-2 3 .895 3 2zm12 0c0 1.105-1.343 2-3 2s-3-.895-3-2 .895-2 3-2 3 .895 3 2zM9 10l12-3" />
                            </svg>
                        </div>
                        <div>
                            <span
                                class="block text-xs sm:text-sm font-bold text-[#141414] group-hover:text-[#FF4F17] transition">Music
                                & Culture</span>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">92
                                events</span>
                        </div>
                    </button>

                    <!-- Category 4 -->
                    <button type="button"
                        class="bg-white rounded-2xl p-4 sm:p-5 border border-[#CBD5E1] shadow-xs card-hover hover:-translate-y-1 hover:border-[#141414] text-left flex flex-col justify-between h-32 sm:h-36 group transition-all duration-300 scroll-pop delay-250 cursor-pointer">
                        <div
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <span
                                class="block text-xs sm:text-sm font-bold text-[#141414] group-hover:text-[#FF4F17] transition">Business</span>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">55
                                events</span>
                        </div>
                    </button>

                    <!-- Category 5 -->
                    <button type="button"
                        class="bg-white rounded-2xl p-4 sm:p-5 border border-[#CBD5E1] shadow-xs card-hover hover:-translate-y-1 hover:border-[#141414] text-left flex flex-col justify-between h-32 sm:h-36 group transition-all duration-300 scroll-pop delay-300 cursor-pointer">
                        <div
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div>
                            <span
                                class="block text-xs sm:text-sm font-bold text-[#141414] group-hover:text-[#FF4F17] transition">Wellness</span>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">41
                                events</span>
                        </div>
                    </button>

                    <!-- Category 6 -->
                    <button type="button"
                        class="bg-white rounded-2xl p-4 sm:p-5 border border-[#CBD5E1] shadow-xs card-hover hover:-translate-y-1 hover:border-[#141414] text-left flex flex-col justify-between h-32 sm:h-36 group transition-all duration-300 scroll-pop delay-350 cursor-pointer">
                        <div
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <span
                                class="block text-xs sm:text-sm font-bold text-[#141414] group-hover:text-[#FF4F17] transition">Food
                                & Drink</span>
                            <span class="block text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">37
                                events</span>
                        </div>
                    </button>

                </div>
            </div>
        </section>

        <!-- Value Proposition Section ("Great experiences, without the guesswork.") -->
        <section id="how-it-works" class="py-16 lg:py-24 bg-white border-y border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                <!-- Pill badge -->
                <span class="text-[#FF4F17] font-extrabold text-xs tracking-wider uppercase inline-block mb-3 scroll-pop">
                    MAKE MORE OF YOUR EVERYDAY
                </span>

                <h2
                    class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#141414] tracking-tight max-w-3xl mx-auto leading-tight scroll-pop delay-100">
                    Great experiences, without the guesswork.
                </h2>

                <!-- 3 Columns -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-10 mt-16 text-left">

                    <!-- Column 1 -->
                    <div class="space-y-4 p-8 rounded-3xl bg-white border border-[#CBD5E1] shadow-xs card-hover relative overflow-hidden group scroll-pop delay-150">
                        <span class="absolute right-5 top-5 text-4xl font-black text-slate-200 group-hover:text-[#FF4F17]/30 transition select-none">01</span>
                        <div
                            class="w-13 h-13 rounded-2xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center p-3 shadow-xs group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#141414] group-hover:text-[#FF4F17] transition">
                            Discover your kind of event
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Find local experiences by interest, date, or location. Your next favorite thing is closer
                            than you think.
                        </p>
                    </div>

                    <!-- Column 2 -->
                    <div class="space-y-4 p-8 rounded-3xl bg-white border border-[#CBD5E1] shadow-xs card-hover relative overflow-hidden group scroll-pop delay-300">
                        <span class="absolute right-5 top-5 text-4xl font-black text-slate-200 group-hover:text-[#FF4F17]/30 transition select-none">02</span>
                        <div
                            class="w-13 h-13 rounded-2xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center p-3 shadow-xs group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#141414] group-hover:text-[#FF4F17] transition">
                            Make it official
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Register in a few simple steps. Your ticket is instantly ready, right here in your account.
                        </p>
                    </div>

                    <!-- Column 3 -->
                    <div class="space-y-4 p-8 rounded-3xl bg-white border border-[#CBD5E1] shadow-xs card-hover relative overflow-hidden group scroll-pop delay-450">
                        <span class="absolute right-5 top-5 text-4xl font-black text-slate-200 group-hover:text-[#FF4F17]/30 transition select-none">03</span>
                        <div
                            class="w-13 h-13 rounded-2xl bg-[#F1F5F9] text-[#FF4F17] border border-[#CBD5E1] flex items-center justify-center p-3 shadow-xs group-hover:bg-[#FF4F17] group-hover:text-white group-hover:border-[#FF4F17] group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#141414] group-hover:text-[#FF4F17] transition">
                            Show up. Connect. Repeat.
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Meet people who share your curiosity, learn something new, and take a little inspiration
                            home.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Testimonial Section -->
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-3xl p-6 sm:p-10 lg:p-12 border border-[#CBD5E1] shadow-xs scroll-pop-scale">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                        <!-- Left Image Column -->
                        <div class="lg:col-span-5 scroll-pop-left delay-100">
                            <div class="relative rounded-3xl overflow-hidden border border-[#CBD5E1] shadow-xs">
                                <img src="{{ asset('images/testimonial_user.jpg') }}"
                                    alt="Alex Rivera - PlanEvent participant"
                                    class="w-full h-64 sm:h-80 object-cover hover:scale-105 transition duration-500">
                            </div>
                        </div>

                        <!-- Right Content Column -->
                        <div class="lg:col-span-7 space-y-6 scroll-pop-right delay-200">
                            <!-- 5-Star Rating -->
                            <div class="flex text-amber-500 gap-1">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                            </div>

                            <!-- Quote -->
                            <blockquote
                                class="text-2xl sm:text-3xl font-extrabold text-[#141414] leading-snug tracking-tight">
                                “I came for a design talk. I left with new ideas, three new friends, and plans for the
                                next one.”
                            </blockquote>

                            <!-- Author Info -->
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#141414] text-white flex items-center justify-center font-bold text-sm">
                                    AR
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-[#141414] text-base">Alex Rivera</h4>
                                    <p class="text-slate-500 text-sm font-medium">Product designer • PlanEvent participant
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Organizer CTA Banner Section -->
        <section id="organizers" class="py-14 bg-[#F8FAFC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    class="relative overflow-hidden bg-[#141414] text-white rounded-3xl p-8 sm:p-10 lg:p-14 border border-slate-800 shadow-lg flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 sm:gap-8 scroll-pop-scale">
                    <div class="pointer-events-none absolute -right-20 -top-20 w-80 h-80 rounded-full bg-[#FF4F17]/20 blur-3xl"></div>

                    <div class="space-y-3 max-w-2xl">
                        <span class="text-[#FF4F17] font-extrabold text-xs tracking-wider uppercase block">
                            FOR COMMUNITY BUILDERS
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight">
                            Have an idea that brings people together?
                        </h2>
                        <p class="text-stone-300 text-sm sm:text-base leading-relaxed">
                            Start as a participant. Apply for organizer access on the same account and turn your next
                            great idea into an event.
                        </p>
                    </div>

                    <a href="{{ Auth::check() ? route('participant.become-organizer') : route('register') }}"
                        class="bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-extrabold text-sm sm:text-base px-8 py-4 rounded-xl shadow-sm transition-all duration-200 hover:scale-[1.02] whitespace-nowrap inline-flex items-center justify-center gap-2 w-full sm:w-auto text-center cursor-pointer">
                        <span>Become an organizer</span>
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-[#CBD5E1] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

            <div class="grid grid-cols-2 lg:grid-cols-5 gap-8 sm:gap-10">

                <!-- Col 1: Brand Info -->
                <div class="col-span-2 lg:col-span-2 space-y-4">
                    <a href="#" class="flex items-center gap-2.5">
                        <div
                            class="w-12 h-12 flex items-center justify-center overflow-hidden">
                            <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-[#141414]">PlanEvent</span>
                    </a>
                    <p class="text-slate-500 text-sm max-w-sm leading-relaxed">
                        A little curiosity. A real connection.<br>A world of experiences waiting for you.
                    </p>
                </div>

                <!-- Col 2: Explore -->
                <div>
                    <h4 class="text-xs font-bold text-[#141414] uppercase tracking-wider mb-4">Explore</h4>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-600">
                        <li><a href="#" class="hover:text-[#FF4F17] transition">Discover events</a></li>
                        <li><a href="#" class="hover:text-[#FF4F17] transition">Popular categories</a></li>
                        <li><a href="#" class="hover:text-[#FF4F17] transition">Upcoming experiences</a></li>
                    </ul>
                </div>

                <!-- Col 3: PlanEvent -->
                <div>
                    <h4 class="text-xs font-bold text-[#141414] uppercase tracking-wider mb-4">PlanEvent</h4>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-600">
                        <li><a href="#how-it-works" class="hover:text-[#FF4F17] transition">How it works</a></li>
                        <li><a href="#organizers" class="hover:text-[#FF4F17] transition">Become an organizer</a></li>
                        <li><a href="#" class="hover:text-[#FF4F17] transition">About us</a></li>
                    </ul>
                </div>

                <!-- Col 4: Support -->
                <div>
                    <h4 class="text-xs font-bold text-[#141414] uppercase tracking-wider mb-4">Support</h4>
                    <ul class="space-y-2.5 text-sm font-semibold text-slate-600">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-[#FF4F17] transition">CS Support</a>
                        </li>
                        <li><a href="#" class="hover:text-[#FF4F17] transition">Contact us</a></li>
                        <li><a href="#" class="hover:text-[#FF4F17] transition">Community guidelines</a></li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div
                class="mt-12 pt-8 border-t border-[#CBD5E1] flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 font-medium gap-4">
                <p>© 2026 PlanEvent by Zodiak Grup. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-[#141414] transition">Privacy policy</a>
                    <span>•</span>
                    <a href="#" class="hover:text-[#141414] transition">Terms of service</a>
                </div>
            </div>

        </div>
    </footer>

    <!-- Auth Required Notification Modal -->
    <div x-show="showAuthModal" x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="showAuthModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
        role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">

        <!-- Backdrop Overlay with Blur -->
        <div class="fixed inset-0 bg-[#141414]/60 backdrop-blur-sm transition-opacity"
            @click="showAuthModal = false"></div>

        <!-- Modal Dialog Box -->
        <div x-show="showAuthModal" x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            @click.stop
            class="relative w-full max-w-md bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-[#CBD5E1] z-10 text-center">

            <!-- Close Button -->
            <button type="button" @click="showAuthModal = false"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#F1F5F9] hover:bg-slate-200 text-slate-500 hover:text-[#141414] border border-[#CBD5E1] flex items-center justify-center transition focus:outline-none cursor-pointer"
                aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Decorative Icon Badge -->
            <div class="mx-auto w-16 h-16 rounded-2xl bg-[#F1F5F9] border border-[#CBD5E1] text-[#FF4F17] flex items-center justify-center shadow-xs mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>

            <!-- Title & Description -->
            <h3 id="auth-modal-title" class="text-xl sm:text-2xl font-black text-[#141414] tracking-tight">
                Masuk atau Daftar Terlebih Dahulu
            </h3>
            <p class="text-slate-500 text-xs sm:text-sm font-medium mt-2 leading-relaxed">
                Untuk melihat detail event lengkap atau mengeksplorasi seluruh agenda, silakan login ke akun Anda atau daftar sekarang.
            </p>

            <!-- Action Buttons -->
            <div class="mt-6 space-y-2.5">
                <!-- Login Button -->
                <a href="{{ route('login') }}"
                    class="w-full brand-btn-primary text-white font-bold text-sm sm:text-base py-3.5 px-5 rounded-xl shadow-xs flex items-center justify-center gap-2 transition">
                    <span>Masuk (Log In)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <!-- Register Button -->
                <a href="{{ route('register') }}"
                    class="w-full bg-[#F1F5F9] hover:bg-stone-100 text-[#141414] border border-[#CBD5E1] font-bold text-sm sm:text-base py-3.5 px-5 rounded-xl transition flex items-center justify-center">
                    <span>Daftar Akun Baru (Register)</span>
                </a>

                <!-- Dismiss Button -->
                <button type="button" @click="showAuthModal = false"
                    class="w-full text-xs text-slate-400 hover:text-[#141414] font-semibold py-2 transition cursor-pointer">
                    Nanti saja, tetap menjelajah
                </button>
            </div>
        </div>
    </div>

    <!-- Scroll Reveal Pop-up Observer -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('pop-visible');
                    }
                });
            }, {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.08
            });

            document.querySelectorAll('.scroll-pop, .scroll-pop-left, .scroll-pop-right, .scroll-pop-scale').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
    @include('partials.page-loader')
</body>

</html>