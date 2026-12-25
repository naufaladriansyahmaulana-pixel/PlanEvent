<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Participant Dashboard - PlanEvent')</title>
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
            background-color: #F1F5F9 !important;
            background-image: none !important;
            color: #141414 !important;
            min-height: 100vh;
        }

        .brand-gradient-text {
            background: none !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: #FF4F17 !important;
            color: #FF4F17 !important;
        }

        .brand-btn-primary {
            background: #FF4F17 !important;
            color: #FFFFFF !important;
            border: 1px solid transparent !important;
            box-shadow: 0 1px 3px rgba(20, 20, 20, 0.08) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .brand-btn-primary:hover {
            background: #E03E0B !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(255, 79, 23, 0.25) !important;
        }

        .card-hover {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .card-hover:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 16px -4px rgba(20, 20, 20, 0.08) !important;
            border-color: #D4D4CE !important;
        }

        /* Glassmorphism Panels & Badges */
        .glass-panel {
            background: #FFFFFF !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: 1px solid #E2E8F0 !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
        }

        .glass-badge {
            background: #E2E8F0 !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: 1px solid #CBD5E1 !important;
        }

        /* Dynamic Animated Ambient Mesh Blobs */
        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -45px) scale(1.08); }
            66% { transform: translate(-25px, 25px) scale(0.95); }
        }
        .animate-blob {
            animation: blob 10s infinite ease-in-out;
        }
        .animation-delay-2000 { animation-delay: 2.5s; }
        .animation-delay-4000 { animation-delay: 6s; }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(1.2deg); }
        }
        .animate-float {
            animation: float-slow 4.5s ease-in-out infinite;
        }

        .perspective-1000 {
            perspective: 1000px;
        }

        /* Scroll Pop-Up Animations - Subtle fade without abrupt horizontal slide */
        .scroll-pop, .scroll-pop-left, .scroll-pop-right, .scroll-pop-scale {
            opacity: 0;
            transform: translateY(12px);
            transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .scroll-pop.pop-visible, .scroll-pop-left.pop-visible, .scroll-pop-right.pop-visible, .scroll-pop-scale.pop-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Prevent layout shift & width animations during initial page load */
        body:not(.page-ready) aside {
            transition: none !important;
        }

        .delay-75 { transition-delay: 75ms; }
        .delay-100 { transition-delay: 100ms; }
        .delay-150 { transition-delay: 150ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-250 { transition-delay: 250ms; }
        .delay-300 { transition-delay: 300ms; }

        @media print {
            body {
                background: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            aside, header, footer, .no-print, .sidebar-cards {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
            .ticket-container {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                max-width: 700px !important;
                margin: 0 auto !important;
                page-break-inside: avoid;
            }
        }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            requestAnimationFrame(() => {
                document.body.classList.add('page-ready');
            });
        });
    </script>
</head>
<body class="h-full font-sans antialiased text-[#141414] selection:bg-[#FF4F17] selection:text-white" 
      x-data="{ 
        sidebarOpen: false,
        desktopSidebarOpen: (localStorage.getItem('planevent_participant_sidebar') !== 'closed'),
        sidebarHovered: false,
        showAvatarModal: false,
        openChatSupport() {
            window.dispatchEvent(new CustomEvent('open-support-chat'));
        },
        toggleDesktopSidebar() {
            this.desktopSidebarOpen = !this.desktopSidebarOpen;
            localStorage.setItem('planevent_participant_sidebar', this.desktopSidebarOpen ? 'open' : 'closed');
        },
        isExpanded() {
            return this.desktopSidebarOpen || this.sidebarHovered;
        }
      }">

    <div class="min-h-screen flex flex-col md:flex-row relative z-10">
        
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" 
             x-cloak
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-[#141414]/50 backdrop-blur-xs md:hidden transition-opacity"></div>

        <!-- Sidebar Navigation with Expand/Collapse & Dynamic Hover Pop -->
        <aside @mouseenter="if(!desktopSidebarOpen) sidebarHovered = true" 
               @mouseleave="sidebarHovered = false"
               :class="{
                   'translate-x-0': sidebarOpen,
                   '-translate-x-full md:translate-x-0': !sidebarOpen,
                   'md:w-64': isExpanded(),
                   'md:w-20': !isExpanded()
               }"
               class="fixed inset-y-0 left-0 z-50 bg-white border-r border-[#CBD5E1] flex flex-col justify-between transition-[width] duration-200 ease-in-out md:sticky md:top-0 md:h-screen shadow-xs group/sidebar md:w-64 overflow-x-hidden">
            <div class="flex-1 flex flex-col min-h-0">
                <!-- Top Brand Header -->
                <div class="h-20 px-4 sm:px-5 flex items-center justify-between border-b border-[#CBD5E1] flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center overflow-hidden group-hover:scale-105 transition duration-200 flex-shrink-0">
                            <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                        </div>
                        <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="text-lg sm:text-xl font-extrabold tracking-tight text-[#141414] group-hover:text-[#FF4F17] transition truncate">PlanEvent</span>
                    </a>

                    <!-- Mobile Menu Close Button -->
                    <button type="button" @click="sidebarOpen = false" class="md:hidden p-2 text-slate-400 hover:text-slate-600 rounded-lg cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation Links Container -->
                <div class="flex-1 px-3 py-6 overflow-y-auto space-y-6">
                    @if (Auth::check() && Auth::user()->isOrganizer())
                        <!-- Organizer Workspace Quick Access Banner -->
                        <div class="pt-1">
                            <div x-show="isExpanded()" x-transition.opacity class="p-3.5 rounded-2xl bg-orange-50/80 text-slate-800 border border-orange-200/80 shadow-2xs">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#FF4F17]">Mode Organizer</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 font-medium mb-3 leading-relaxed">Kelola event, rundown, dan tim Anda di Workspace resmi.</p>
                                <a href="{{ route('organizer.dashboard') }}" class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs font-bold rounded-xl shadow-xs transition">
                                    <span>Buka Workspace</span>
                                    <span>→</span>
                                </a>
                            </div>
                            <div x-show="!isExpanded()" class="flex justify-center">
                                <a href="{{ route('organizer.dashboard') }}" title="Organizer Workspace" class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-200 text-[#FF4F17] flex items-center justify-center hover:bg-[#FF4F17] hover:text-white transition shadow-2xs">
                                    <span class="text-sm font-black">⚡</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    <div>
                        <div x-show="isExpanded()" x-transition.opacity class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-2">
                            {{ __('YOUR WORKSPACE') }}
                        </div>
                        <div x-show="!isExpanded()" class="w-8 h-px bg-[#CBD5E1] mx-auto my-3"></div>
                        
                        <nav class="space-y-1">
                            <!-- Home (Dashboard) -->
                            @php
                                $homeUrl = (Auth::check() && Auth::user()->isOrganizer()) ? route('organizer.dashboard') : route('dashboard');
                                $homeLabel = (Auth::check() && Auth::user()->isOrganizer()) ? __('Organizer Workspace') : __('Home');
                            @endphp
                            <a href="{{ $homeUrl }}" 
                               :title="!isExpanded() ? '{{ $homeLabel }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ (request()->routeIs('dashboard') || request()->routeIs('organizer.dashboard')) ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ (request()->routeIs('dashboard') || request()->routeIs('organizer.dashboard')) ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ $homeLabel }}</span>
                            </a>

                            <!-- Discover Events -->
                            <a href="{{ route('participant.discover') }}" 
                               :title="!isExpanded() ? '{{ __('Discover Events') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ request()->routeIs('participant.discover') ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('participant.discover') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                                    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" stroke-width="2"></polygon>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Discover Events') }}</span>
                            </a>

                            <!-- My Events -->
                            @php
                                $isMyEventsActive = request()->routeIs('participant.my-events*') || request()->routeIs('participant.digital-ticket*') || request()->routeIs('participant.registration-confirmation*');
                            @endphp
                            <a href="{{ route('participant.my-events') }}" 
                               :title="!isExpanded() ? '{{ __('My Events') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ $isMyEventsActive ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ $isMyEventsActive ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/></svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('My Events') }}</span>
                            </a>

                            <!-- PlanEvent AI Assistant -->
                            <a href="{{ route('participant.ai-assistant') }}" 
                               :title="!isExpanded() ? '{{ __('AI Assistant') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ request()->routeIs('participant.ai-assistant') ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('participant.ai-assistant') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('AI Assistant') }}</span>
                            </a>

                            <!-- Support Tickets -->
                            @php
                                $myTicketsCount = 0;
                                if (Auth::check()) {
                                    $myTicketsCount = \App\Models\SupportTicket::where('user_id', Auth::id())->whereIn('status', ['open', 'in_progress'])->count();
                                }
                            @endphp
                            <a href="{{ route('participant.tickets.index') }}" 
                               :title="!isExpanded() ? '{{ __('Support Tickets') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item relative flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ request()->routeIs('participant.tickets.*') ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <div class="relative flex-shrink-0">
                                    <svg class="w-5 h-5 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('participant.tickets.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
                                    </svg>
                                    @if ($myTicketsCount > 0)
                                        <span x-show="!isExpanded()" class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-amber-500 ring-2 ring-white"></span>
                                    @endif
                                </div>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate flex-1">{{ __('Support Tickets') }}</span>
                                @if ($myTicketsCount > 0)
                                    <span x-show="isExpanded()" class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $myTicketsCount }}</span>
                                @endif
                            </a>

                            <!-- Notifications -->
                            @php
                                $unreadNotifCount = 0;
                                if (Auth::check()) {
                                    $unreadNotifCount = \App\Models\UserNotification::where('user_id', Auth::id())->where('is_read', false)->count()
                                        + \App\Models\OrganizerRequests::where('user_id', Auth::id())->where('status', 'pending')->count();
                                }
                            @endphp
                            <a href="{{ route('participant.notifications') }}" 
                               :title="!isExpanded() ? '{{ __('Notifications') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item relative flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ request()->routeIs('participant.notifications') ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <div class="relative flex-shrink-0">
                                    <svg class="w-5 h-5 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('participant.notifications') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    @if ($unreadNotifCount > 0)
                                        <span x-show="!isExpanded()" class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-[#FF4F17] ring-2 ring-white"></span>
                                    @endif
                                </div>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate flex-1">{{ __('Notifications') }}</span>
                                @if ($unreadNotifCount > 0)
                                    <span x-show="isExpanded()" class="px-2 py-0.5 rounded-full bg-[#FF4F17]/10 text-[#FF4F17] text-xs font-bold">{{ $unreadNotifCount }}</span>
                                @endif
                            </a>

                            <!-- Profile -->
                            <a href="{{ route('participant.profile') }}" 
                               :title="!isExpanded() ? '{{ __('Profile') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 hover:bg-[#141414]/5 hover:text-[#FF4F17] hover:translate-x-0.5 {{ request()->routeIs('participant.profile') ? 'bg-[#FF4F17]/10 text-[#FF4F17] border border-[#FF4F17]/20' : 'text-slate-600' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('participant.profile') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Profile') }}</span>
                            </a>

                            <!-- Organizer Workspace Switcher (Only for Organizers/Admins) -->
                            @if (Auth::check() && in_array(Auth::user()->role, ['organizer', 'admin']))
                                <div class="pt-3 border-t border-[#CBD5E1]">
                                    <a href="{{ route('organizer.dashboard') }}" 
                                       :title="!isExpanded() ? 'Organizer Workspace' : ''"
                                       :class="isExpanded() ? 'px-3.5 py-2 justify-between' : 'px-2 py-2 justify-center'"
                                       class="flex items-center rounded-xl text-xs font-bold text-[#141414] bg-[#F1F5F9] border border-[#CBD5E1] hover:border-[#141414] hover:text-[#FF4F17] transition shadow-xs">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span>⚡</span>
                                            <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">Organizer Workspace</span>
                                        </div>
                                        <span x-show="isExpanded()">→</span>
                                    </a>
                                </div>
                            @endif

                            <!-- Admin Portal Shortcut (For Staff/Superadmin) -->
                            @if (Auth::check() && Auth::user()->isStaffAdmin())
                                <div class="pt-2">
                                    <a href="{{ route('admin.dashboard') }}" 
                                       :title="!isExpanded() ? 'Portal Admin' : ''"
                                       :class="isExpanded() ? 'px-3.5 py-2 justify-between' : 'px-2 py-2 justify-center'"
                                       class="flex items-center rounded-xl text-xs font-bold text-[#141414] bg-[#F1F5F9] border border-[#CBD5E1] hover:border-[#141414] hover:text-[#FF4F17] transition shadow-xs">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span>👑</span>
                                            <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">Portal Admin ({{ Auth::user()->role_label }})</span>
                                        </div>
                                        <span x-show="isExpanded()">→</span>
                                    </a>
                                </div>
                            @endif
                        </nav>
                    </div>
                </div>

                <!-- Bottom User Profile Card -->
                <div class="p-3 sm:p-4 border-t border-[#CBD5E1] flex-shrink-0">
                    <div class="flex items-center" :class="isExpanded() ? 'justify-between' : 'justify-center flex-col gap-2'">
                        <div class="flex items-center gap-3 min-w-0" :class="!isExpanded() && 'justify-center'">
                            <!-- Avatar Button (Click to view photo) -->
                            <button type="button" 
                                    @click="showAvatarModal = true" 
                                    title="Lihat Foto Profil" 
                                    class="relative flex-shrink-0 rounded-full focus:outline-none focus:ring-2 focus:ring-[#FF4F17] transition hover:scale-105 cursor-pointer group/avatar">
                                @if (Auth::check() && Auth::user()->avatar_url)
                                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border {{ Auth::check() && Auth::user()->isVip() ? 'border-amber-400 ring-2 ring-amber-300' : 'border-[#CBD5E1]' }} shadow-xs group-hover/avatar:ring-2 group-hover/avatar:ring-[#FF4F17] transition">
                                @else
                                    <div class="w-9 h-9 rounded-full {{ Auth::check() && Auth::user()->isVip() ? 'bg-gradient-to-tr from-amber-400 to-yellow-500 text-slate-950 ring-2 ring-amber-300' : 'bg-[#141414] text-white' }} font-extrabold flex items-center justify-center text-xs shadow-xs transition">
                                        {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'MC' }}
                                    </div>
                                @endif
                                @if (Auth::check() && Auth::user()->isVip())
                                    <span class="absolute -top-2 -right-1 text-xs select-none drop-shadow-xs" title="VIP Member">👑</span>
                                @endif
                            </button>

                            <!-- Profile Details Link (Click to go to Participant Profile) -->
                            <a href="{{ route('participant.profile') }}" 
                               :title="!isExpanded() ? '{{ Auth::check() ? Auth::user()->name : 'Profile' }}' : ''"
                               x-show="isExpanded()" 
                               x-transition.opacity.duration.200ms 
                               class="overflow-hidden min-w-0 group/profile text-left block" 
                               title="Ke Profil Saya">
                                <h4 class="text-xs font-bold text-[#141414] truncate group-hover/profile:text-[#FF4F17] transition flex items-center gap-1">
                                    <span>{{ Auth::check() ? Auth::user()->name : 'Maya Chen' }}</span>
                                    @if (Auth::check() && Auth::user()->isVip())
                                        <span class="text-xs select-none" title="VIP Member">👑</span>
                                    @endif
                                    <span class="text-[10px] text-slate-400 group-hover/profile:text-[#FF4F17] opacity-0 group-hover/profile:opacity-100 transition-opacity">↗</span>
                                </h4>
                                <div class="flex items-center gap-1.5">
                                    <p class="text-[11px] text-slate-400 font-semibold capitalize truncate">
                                        {{ Auth::check() ? Auth::user()->role : 'Participant' }}
                                    </p>
                                    @if (Auth::check() && Auth::user()->isVip())
                                        <span class="px-1.5 py-0.2 rounded-full bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 text-[9px] font-black tracking-wider uppercase shadow-xs">VIP</span>
                                    @endif
                                </div>
                            </a>
                        </div>

                        @auth
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" title="Logout" class="p-2 text-slate-400 hover:text-rose-600 transition rounded-lg hover:bg-rose-50 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Body -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- Top Workspace Header -->
            <header class="h-16 sm:h-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20 shadow-2xs">
                <div class="flex items-center gap-2 sm:gap-3 text-xs font-semibold text-slate-500 min-w-0">
                    <!-- Mobile Hamburger Button (Garis 3 untuk membuka navbar/sidebar di mobile) -->
                    <button type="button" 
                            @click="sidebarOpen = true" 
                            class="md:hidden p-2 -ml-1 text-slate-600 hover:text-[#FF4F17] hover:bg-slate-100 rounded-xl transition cursor-pointer focus:outline-none flex-shrink-0"
                            aria-label="Buka Menu Navigasi"
                            title="Buka Menu Navigasi">
                        <!-- 3 Garis Hamburger Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Desktop Sidebar Toggle Button in Header -->
                    <button type="button" 
                            @click="toggleDesktopSidebar()" 
                            class="hidden md:flex p-1.5 text-slate-500 hover:text-[#FF4F17] hover:bg-black/5 rounded-xl transition cursor-pointer mr-1 flex-shrink-0"
                            :title="desktopSidebarOpen ? 'Ciutkan Sidebar' : 'Buka Sidebar'">
                        <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-1.5 truncate">
                        <span class="text-slate-400 hidden sm:inline">{{ __('Workspace') }}</span>
                        <span class="text-slate-300 hidden sm:inline">/</span>
                        <span class="text-[#141414] font-bold truncate">@yield('breadcrumb', 'Participant Dashboard')</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4 text-xs font-semibold text-slate-500">
                    @php
                        $partUnreadNotifs = Auth::check()
                            ? \App\Models\UserNotification::where('user_id', Auth::id())->where('is_read', false)->latest()->take(5)->get()
                            : collect();
                    @endphp
                    <!-- Participant Notification Bell -->
                    <div class="relative" x-data="{ notifOpen: false }">
                        <button type="button"
                                @click="notifOpen = !notifOpen"
                                class="relative p-2 rounded-xl bg-white border border-[#CBD5E1] text-slate-600 hover:text-[#FF4F17] transition cursor-pointer shadow-2xs"
                                title="Notifikasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if ($partUnreadNotifs->count() > 0)
                                <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-[#FF4F17] text-white text-[9px] font-black flex items-center justify-center animate-pulse">
                                    {{ $partUnreadNotifs->count() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="notifOpen"
                             x-cloak
                             @click.away="notifOpen = false"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-[#CBD5E1] shadow-xl z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-extrabold text-slate-900">Notifikasi</span>
                                <span class="text-[10px] font-bold text-slate-400">{{ $partUnreadNotifs->count() }} Baru</span>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                @forelse ($partUnreadNotifs as $pn)
                                    <a href="{{ $pn->action_url ?: route('participant.notifications') }}"
                                       class="block px-4 py-3 hover:bg-orange-50/50 transition space-y-1">
                                        <span class="text-xs font-bold text-slate-900 block">{{ $pn->title }}</span>
                                        <p class="text-[11px] text-slate-500 leading-snug line-clamp-2">{{ $pn->message }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-400">
                                        Tidak ada notifikasi baru saat ini.
                                    </div>
                                @endforelse
                            </div>
                            <a href="{{ route('participant.notifications') }}" class="block px-4 py-2.5 text-center text-[11px] font-bold text-[#FF4F17] bg-slate-50 hover:bg-slate-100 border-t border-slate-100 transition">
                                Lihat Semua Notifikasi →
                            </a>
                        </div>
                    </div>

                    <button type="button" 
                            @click="openChatSupport()" 
                            onclick="window.openSupportChat ? window.openSupportChat() : window.dispatchEvent(new CustomEvent('open-support-chat'))"
                            class="hover:text-[#FF4F17] font-bold transition flex items-center gap-1.5 text-xs text-slate-600 cursor-pointer">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>CS Support</span>
                    </button>
                </div>
            </header>

            <!-- Organizer Mode Notice Banner (Subtle Light Bar when Organizer is browsing participant portal) -->
            @if (Auth::check() && Auth::user()->isOrganizer())
                <div class="bg-orange-50/70 text-slate-700 border-b border-orange-200/70 px-6 sm:px-8 py-2 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs font-semibold">
                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#FF4F17] text-white text-[10px] font-bold">⚡</span>
                        <span>Mode Penjelajahan Peserta — Anda login sebagai <strong class="text-slate-900">Organizer Resmi</strong>.</span>
                    </div>
                    <a href="{{ route('organizer.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-white border border-orange-200 hover:border-[#FF4F17] text-[#FF4F17] font-bold text-xs shadow-2xs transition">
                        <span>Kembali ke Organizer Workspace</span>
                        <span>→</span>
                    </a>
                </div>
            @endif

            <!-- Flash Session Alerts -->
            @if (session('success'))
                <div class="px-6 sm:px-8 pt-6" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-700 p-1 rounded-lg hover:bg-emerald-100/50 transition" title="Tutup">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            @if (session('info'))
                <div class="px-6 sm:px-8 pt-6" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                    <div class="p-4 rounded-2xl bg-[#F1F5F9] border border-[#CBD5E1] text-[#141414] text-sm font-semibold flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-[#FF4F17] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('info') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-slate-400 hover:text-[#141414] p-1 rounded-lg hover:bg-slate-100 transition" title="Tutup">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Main Page Content -->
            <main class="flex-1 p-6 sm:p-8 lg:p-10">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="p-6 border-t border-slate-200/50 bg-white/40 backdrop-blur-sm text-center text-xs text-slate-400 font-medium">
                © 2026 PlanEvent by Zodiak Grup · All rights reserved. · <a href="#" class="hover:text-slate-600">Privacy policy</a> · <a href="#" class="hover:text-slate-600">Terms of service</a> · <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-support-chat'))" class="hover:text-slate-600">Support</button>
            </footer>
        </div>

    </div>

    <!-- Profile Photo Lightbox Modal -->
    <div x-show="showAvatarModal" 
         x-cloak 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/75 backdrop-blur-xs"
         @keydown.escape.window="showAvatarModal = false"
         @click.self="showAvatarModal = false">
        
        <div class="relative bg-white rounded-3xl p-6 sm:p-8 max-w-sm w-full mx-auto shadow-2xl text-center space-y-5"
             x-transition:enter="transition ease-out duration-200 transform"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150 transform"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop>
            
            <!-- Close Button -->
            <button type="button" 
                    @click="showAvatarModal = false" 
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-900 flex items-center justify-center transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Large Photo Preview -->
            <div class="flex justify-center pt-2">
                @if (Auth::check() && Auth::user()->avatar_url)
                    <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full overflow-hidden border-4 border-white shadow-xl ring-4 ring-[#FF4F17]/25 flex-shrink-0 bg-slate-100">
                        <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full bg-gradient-to-tr from-slate-900 to-slate-800 text-white font-black text-5xl sm:text-6xl flex items-center justify-center shadow-xl border-4 border-white ring-4 ring-slate-200">
                        {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'MC' }}
                    </div>
                @endif
            </div>

            <!-- Profile Info -->
            <div class="space-y-1">
                <h3 class="text-base sm:text-lg font-black text-slate-900">
                    {{ Auth::check() ? Auth::user()->name : 'Peserta' }}
                </h3>
                <p class="text-xs text-slate-500 font-medium">
                    {{ Auth::check() ? Auth::user()->email : '' }}
                </p>
                <div class="pt-2 flex items-center justify-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-extrabold uppercase tracking-wide">
                        {{ Auth::check() ? ucfirst(Auth::user()->role) : 'Participant' }}
                    </span>
                    @if (Auth::check() && Auth::user()->isVip())
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase tracking-wide flex items-center gap-1">
                            <span>👑</span>
                            <span>VIP Member</span>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Action Buttons: Ke Profil Participant & Tutup -->
            <div class="pt-3 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('participant.profile') }}" 
                   class="flex-1 py-2.5 px-4 rounded-xl bg-[#FF4F17] hover:bg-[#e04312] text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Buka Profil Peserta</span>
                </a>
                <button type="button" 
                        @click="showAvatarModal = false" 
                        class="py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition cursor-pointer">
                    Tutup
                </button>
            </div>

        </div>
    </div>

    <!-- Live Support Chat Widget -->
    @include('partials.support-chat-widget')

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
                rootMargin: '0px 0px -30px 0px',
                threshold: 0.05
            });

            document.querySelectorAll('.scroll-pop, .scroll-pop-left, .scroll-pop-right, .scroll-pop-scale').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
    @include('partials.page-loader')
</body>
</html>
