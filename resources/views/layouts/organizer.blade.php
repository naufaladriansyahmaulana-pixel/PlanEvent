<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Organizer Workspace - PlanEvent')</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #FAF9F6 !important;
            background-image:
                radial-gradient(at 15% 10%, rgba(255, 79, 23, 0.035) 0px, transparent 50%),
                radial-gradient(at 88% 15%, rgba(255, 168, 143, 0.045) 0px, transparent 48%) !important;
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

        /* Scroll Pop-Up Animations - Subtle fade without horizontal slide */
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
    </style>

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
          sidebarOpen: (localStorage.getItem('planevent_organizer_sidebar') !== 'closed'),
          sidebarHovered: false,
          mobileSidebarOpen: false,
          showAvatarModal: false,
          openChatSupport() {
              window.dispatchEvent(new CustomEvent('open-support-chat'));
          },
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              localStorage.setItem('planevent_organizer_sidebar', this.sidebarOpen ? 'open' : 'closed');
          },
          isExpanded() {
              return this.sidebarOpen || this.sidebarHovered;
          }
      }">

    <div class="min-h-screen flex flex-col lg:flex-row relative z-10">
        
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="mobileSidebarOpen" 
             x-cloak
             @click="mobileSidebarOpen = false" 
             class="fixed inset-0 z-40 bg-[#141414]/50 backdrop-blur-xs lg:hidden transition-opacity"></div>

        <!-- Sidebar Navigation with Expand/Collapse & Dynamic Hover Pop -->
        <aside @mouseenter="if(!sidebarOpen) sidebarHovered = true" 
               @mouseleave="sidebarHovered = false"
               :class="{
                   'translate-x-0': mobileSidebarOpen,
                   '-translate-x-full lg:translate-x-0': !mobileSidebarOpen,
                   'lg:w-72': isExpanded(),
                   'lg:w-20': !isExpanded()
               }"
               class="fixed inset-y-0 left-0 z-50 bg-white text-slate-800 border-r border-slate-200/80 flex flex-col justify-between transition-[width] duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen shadow-xs group/sidebar lg:w-72 overflow-x-hidden">
            
            <div class="flex-1 flex flex-col min-h-0">
                
                <!-- Logo & Brand Header -->
                <div class="h-20 flex items-center justify-between px-4 sm:px-5 border-b border-slate-100">
                    <a href="{{ route('organizer.dashboard') }}" class="flex items-center gap-3 group min-w-0">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center overflow-hidden group-hover:scale-105 transition duration-200 flex-shrink-0">
                            <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                        </div>
                        <div x-show="isExpanded()" x-transition.opacity.duration.200ms class="overflow-hidden min-w-0">
                            <span class="font-extrabold text-lg text-slate-900 tracking-tight block group-hover:text-[#FF4F17] transition truncate">PlanEvent</span>
                            <span class="text-[10px] font-bold text-[#FF4F17] tracking-wider uppercase block truncate">Organizer Workspace</span>
                        </div>
                    </a>

                    <!-- Mobile close button -->
                    <button type="button" @click="mobileSidebarOpen = false" class="lg:hidden p-2 text-slate-400 hover:text-slate-700 rounded-lg cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <div class="flex-1 px-3 py-6 overflow-y-auto space-y-6">
                    <div>
                        <div x-show="isExpanded()" x-transition.opacity class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">{{ __('Management') }}</div>
                        <div x-show="!isExpanded()" class="w-8 h-px bg-slate-200 mx-auto my-3"></div>

                        <nav class="space-y-1">
                            
                            <!-- Dashboard -->
                            <a href="{{ route('organizer.dashboard') }}" 
                               :title="!isExpanded() ? '{{ __('Dashboard') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.dashboard') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.dashboard') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Dashboard') }}</span>
                            </a>

                            <!-- Events -->
                            <a href="{{ route('organizer.events.index') }}" 
                               :title="!isExpanded() ? '{{ __('Events') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.events.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.events.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Events') }}</span>
                            </a>

                            <!-- Rundown / Schedules -->
                            <a href="{{ route('organizer.schedules.index') }}" 
                               :title="!isExpanded() ? '{{ __('Rundown & Schedules') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.schedules.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.schedules.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Rundown & Schedules') }}</span>
                            </a>

                            <!-- Tasks & Team -->
                            <a href="{{ route('organizer.tasks.index') }}" 
                               :title="!isExpanded() ? '{{ __('Tasks & Team') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.tasks.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.tasks.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Tasks & Team') }}</span>
                            </a>

                            <!-- Budget & Finance -->
                            <a href="{{ route('organizer.budgets.index') }}" 
                               :title="!isExpanded() ? '{{ __('Budget & Finance') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.budgets.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.budgets.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Budget & Finance') }}</span>
                            </a>

                            <!-- AI Assistant -->
                            <a href="{{ route('organizer.ai-assistant') }}" 
                               :title="!isExpanded() ? '{{ __('AI Assistant') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center justify-between rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.ai-assistant*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <div class="flex items-center gap-3 min-w-0">
                                    <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.ai-assistant*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('AI Assistant') }}</span>
                                </div>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <div x-show="isExpanded()" x-transition.opacity class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">{{ __('Operations') }}</div>
                        <div x-show="!isExpanded()" class="w-8 h-px bg-slate-200 mx-auto my-3"></div>

                        <nav class="space-y-1">
                            
                            <!-- Attendees & Tickets -->
                            <a href="{{ route('organizer.participants.index') }}" 
                               :title="!isExpanded() ? '{{ __('Attendees & Tickets') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.participants.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.participants.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Attendees & Tickets') }}</span>
                            </a>

                            <!-- Check-in Attendance -->
                            <a href="{{ route('organizer.checkin.index') }}" 
                               :title="!isExpanded() ? '{{ __('Check-in Scanner') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.checkin.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.checkin.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Check-in Scanner') }}</span>
                            </a>

                            <!-- Rekap Feedback -->
                            <a href="{{ route('organizer.feedbacks.index') }}" 
                               :title="!isExpanded() ? '{{ __('Rekap Feedback') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('organizer.feedbacks.*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('organizer.feedbacks.*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Rekap Feedback') }}</span>
                            </a>

                            <!-- Profile -->
                            <a href="{{ route('participant.profile') }}" 
                               :title="!isExpanded() ? '{{ __('Profile') }}' : ''"
                               :class="isExpanded() ? 'px-3.5 py-2.5 gap-3 justify-start' : 'px-2 py-2.5 justify-center'"
                               class="group/item flex items-center rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('participant.profile*') ? 'bg-[#FFF5F2] text-[#FF4F17] border border-[#FFD2C4]/60 shadow-2xs' : 'text-slate-600 hover:bg-orange-50/50 hover:text-[#FF4F17] hover:translate-x-1' }}">
                                <svg class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover/item:scale-110 {{ request()->routeIs('participant.profile*') ? 'text-[#FF4F17]' : 'text-slate-400 group-hover/item:text-[#FF4F17]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span x-show="isExpanded()" x-transition.opacity.duration.200ms class="truncate">{{ __('Profile') }}</span>
                            </a>

                        </nav>
                    </div>

                </div>

                <!-- Bottom User Profile Card -->
                <div class="p-4 border-t border-slate-100">
                    <div class="flex items-center" :class="isExpanded() ? 'justify-between' : 'justify-center flex-col gap-2'">
                        <div class="flex items-center gap-3 min-w-0" :class="!isExpanded() && 'justify-center'">
                            <!-- Avatar (Click to preview photo) -->
                            <button type="button" 
                                    @click="showAvatarModal = true" 
                                    title="Lihat Foto Profil" 
                                    class="relative rounded-full focus:outline-none focus:ring-2 focus:ring-[#FF4F17] transition hover:scale-105 group/avatar cursor-pointer flex-shrink-0">
                                @if (Auth::check() && Auth::user()->avatar_url)
                                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200 shadow-xs group-hover/avatar:brightness-95">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-[#141414] text-white font-extrabold flex items-center justify-center text-xs shadow-xs">
                                        {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'OR' }}
                                    </div>
                                @endif
                                <span class="absolute inset-0 rounded-full bg-black/0 group-hover/avatar:bg-black/10 transition"></span>
                            </button>

                            <!-- Profile Link (Click to go to Participant Profile) -->
                            <a href="{{ route('participant.profile') }}" 
                               x-show="isExpanded()" 
                               x-transition.opacity.duration.200ms 
                               class="overflow-hidden min-w-0 group/profile block text-left" 
                               title="Ke Profil Participant">
                                <h4 class="text-xs font-bold text-slate-900 truncate group-hover/profile:text-[#FF4F17] transition flex items-center gap-1">
                                    <span class="truncate">{{ Auth::check() ? Auth::user()->name : 'Organizer' }}</span>
                                    <span class="text-[10px] text-slate-400 group-hover/profile:text-[#FF4F17] opacity-0 group-hover/profile:opacity-100 transition-opacity">↗</span>
                                </h4>
                                <span class="text-[10px] text-[#FF4F17] font-bold bg-[#FFF5F2] px-1.5 py-0.5 rounded-md inline-block border border-[#FFD2C4]/60">
                                    Organizer
                                </span>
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

        <!-- Main Workspace Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- Top Workspace Header Bar -->
            <header class="h-20 bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-2xs">
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Mobile Hamburger -->
                    <button type="button" 
                            @click="mobileSidebarOpen = true" 
                            class="p-2 text-slate-500 hover:text-slate-800 lg:hidden rounded-lg hover:bg-slate-100 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <!-- Desktop Sidebar Toggle Button in Header -->
                    <button type="button" 
                            @click="toggleSidebar()" 
                            class="hidden lg:flex p-2 text-slate-500 hover:text-[#FF4F17] hover:bg-black/5 rounded-xl transition cursor-pointer"
                            :title="sidebarOpen ? 'Ciutkan Sidebar' : 'Buka Sidebar'">
                        <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="text-slate-400">Organizer</span>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#141414] font-bold">@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    @php
                        $orgUnreadNotifs = Auth::check()
                            ? \App\Models\UserNotification::where('user_id', Auth::id())->where('is_read', false)->latest()->take(5)->get()
                            : collect();
                    @endphp
                    <!-- Organizer Notification Bell -->
                    <div class="relative" x-data="{ notifOpen: false }">
                        <button type="button"
                                @click="notifOpen = !notifOpen"
                                class="relative p-2 rounded-xl bg-white border border-[#CBD5E1] text-slate-600 hover:text-[#FF4F17] transition cursor-pointer shadow-2xs"
                                title="Notifikasi Organizer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if ($orgUnreadNotifs->count() > 0)
                                <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-[#FF4F17] text-white text-[9px] font-black flex items-center justify-center animate-pulse">
                                    {{ $orgUnreadNotifs->count() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="notifOpen"
                             x-cloak
                             @click.away="notifOpen = false"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-[#CBD5E1] shadow-xl z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-extrabold text-slate-900">Notifikasi Organizer</span>
                                <span class="text-[10px] font-bold text-slate-400">{{ $orgUnreadNotifs->count() }} Baru</span>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                @forelse ($orgUnreadNotifs as $on)
                                    <a href="{{ $on->action_url ?: route('organizer.events.index') }}"
                                       class="block px-4 py-3 hover:bg-orange-50/50 transition space-y-1">
                                        <span class="text-xs font-bold text-slate-900 block">{{ $on->title }}</span>
                                        <p class="text-[11px] text-slate-500 leading-snug line-clamp-2">{{ $on->message }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-400">
                                        Tidak ada pengingat baru saat ini.
                                    </div>
                                @endforelse
                            </div>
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

            <!-- Main Page Content Body -->
            <main class="flex-1 p-4 sm:p-8">
                
                <!-- Flash Notification Messages -->
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold shadow-xs">
                        <div class="font-bold mb-1">Ada beberapa kendala dengan isian form:</div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="border-t border-slate-200/50 bg-white/40 backdrop-blur-sm py-4 px-6 text-center text-xs text-slate-400 font-medium">
                © 2026 PlanEvent by Zodiak Grup · Organizer Workspace · All rights reserved.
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
                        {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'OR' }}
                    </div>
                @endif
            </div>

            <!-- Profile Info -->
            <div class="space-y-1">
                <h3 class="text-base sm:text-lg font-black text-slate-900">
                    {{ Auth::check() ? Auth::user()->name : 'Organizer' }}
                </h3>
                <p class="text-xs text-slate-500 font-medium">
                    {{ Auth::check() ? Auth::user()->email : '' }}
                </p>
                <div class="pt-2 flex items-center justify-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FF4F17]/10 text-[#FF4F17] text-[10px] font-extrabold uppercase tracking-wide">
                        Organizer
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
    <!-- Live Support Chat Widget -->
    @include('partials.support-chat-widget')

    @include('partials.page-loader')
</body>
</html>
