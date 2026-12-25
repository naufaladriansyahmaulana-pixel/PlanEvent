<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Portal - PlanEvent')</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F1F5F9;
        }
        .card-hover {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.06);
        }
    </style>
<body class="h-full antialiased text-slate-800 bg-slate-50" x-data="{ 
    mobileSidebarOpen: false, 
    openChangeMyPasswordModal: false, 
    showOldPass: false, 
    showNewPass: false 
}">

    <div class="min-h-full flex flex-col lg:flex-row">
        
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="mobileSidebarOpen" 
             x-cloak
             @click="mobileSidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs lg:hidden transition-opacity"></div>

        <!-- Sidebar Navigation -->
        <aside :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-200 flex flex-col justify-between transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 border-r border-slate-800">
            
            <div class="flex-1 flex flex-col min-h-0">
                
                <!-- Brand Header -->
                <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800/80">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <div class="w-12 h-12 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="font-black text-lg text-white tracking-tight block">PlanEvent</span>
                            <span class="text-[10px] font-bold text-[#FF4F17] tracking-wider uppercase block">ADMIN PORTAL</span>
                        </div>
                    </a>

                    <!-- Mobile close button -->
                    <button type="button" @click="mobileSidebarOpen = false" class="lg:hidden p-2 text-slate-400 hover:text-white rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Current Admin Profile Card -->
                <div class="p-4 mx-4 my-4 bg-slate-800/60 rounded-2xl border border-slate-700/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#FF4F17] text-white font-extrabold flex items-center justify-center text-sm shadow-xs">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</h4>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-t border-slate-700/50 flex items-center justify-between">
                        <span class="text-[10px] text-slate-400 uppercase font-semibold">Tugas:</span>
                        @if (Auth::user()->isSuperAdmin())
                            <span class="px-2 py-0.5 rounded-full bg-purple-500/20 text-purple-300 text-[10px] font-extrabold uppercase border border-purple-500/30">
                                👑 Superadmin
                            </span>
                        @elseif (Auth::user()->isAdminCs())
                            <span class="px-2 py-0.5 rounded-full bg-teal-500/20 text-teal-300 text-[10px] font-extrabold uppercase border border-teal-500/30">
                                🎧 CS Support
                            </span>
                        @elseif (Auth::user()->isAdminVerifier())
                            <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-extrabold uppercase border border-amber-500/30">
                                🛡️ Verifikator
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-slate-700 text-slate-300 text-[10px] font-bold">
                                {{ Auth::user()->role_label }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="flex-1 overflow-y-auto px-4 space-y-6">
                    
                    <!-- Main Navigation -->
                    <div>
                        <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-2">
                            WORKSPACE UTAMA
                        </span>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.index') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Ringkasan Dashboard</span>
                            </a>
                        </nav>
                    </div>

                    <!-- Superadmin Controls -->
                    @if (Auth::user()->isSuperAdmin())
                        <div>
                            <span class="px-3 text-[10px] font-extrabold text-[#FF4F17] uppercase tracking-wider block mb-2 flex items-center justify-between">
                                <span>KONTROL SUPERADMIN</span>
                                <span class="w-2 h-2 rounded-full bg-[#FF4F17]"></span>
                            </span>
                            <nav class="space-y-1">
                                <!-- Manage Staff / Admins -->
                                <a href="{{ route('admin.staff.index') }}" 
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.staff.*') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    <span>Kelola Admin & Tugas</span>
                                </a>

                                <!-- History & Audit Logs -->
                                <a href="{{ route('admin.logs.index') }}" 
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.logs.*') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>History & Audit Log</span>
                                </a>
                            </nav>
                        </div>
                    @endif

                    <!-- Operational Modules -->
                    <div>
                        <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-2">
                            MODUL OPERASIONAL
                        </span>
                        <nav class="space-y-1">
                            <!-- Organizer Verification (Superadmin & Verifier) -->
                            @if (Auth::user()->isSuperAdmin() || Auth::user()->isAdminVerifier())
                                @php
                                    $pendingCount = \App\Models\OrganizerRequests::where('status', 'pending')->count();
                                @endphp
                                <a href="{{ route('admin.organizers.index') }}" 
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.organizers.*') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span>Verifikasi Organizer</span>
                                    </div>
                                    @if ($pendingCount > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 font-black text-[10px]">
                                            {{ $pendingCount }}
                                        </span>
                                    @endif
                                </a>

                                @php
                                    $pendingEventsCount = \App\Models\Event::where('status', 'pending_review')->count();
                                @endphp
                                <a href="{{ route('admin.events.verification.index') }}" 
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.events.verification.*') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Verifikasi Izin Event</span>
                                    </div>
                                    @if ($pendingEventsCount > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-[#FF4F17] text-white font-black text-[10px] animate-pulse">
                                            {{ $pendingEventsCount }}
                                        </span>
                                    @endif
                                </a>
                            @endif

                            <!-- CS Support: Attendees & Tickets (Superadmin & CS) -->
                            @if (Auth::user()->isSuperAdmin() || Auth::user()->isAdminCs())
                                <a href="{{ route('admin.cs.participants') }}" 
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.cs.participants') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/></svg>
                                    <span>Bantuan Peserta & Tiket</span>
                                </a>

                                @php
                                    $unreadChatsCount = \App\Models\SupportChat::whereHas('messages', function ($q) {
                                        $q->where('sender_type', 'user')->where('is_read', false);
                                    })->count();
                                @endphp
                                <a href="{{ route('admin.cs.chats.index') }}" 
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.cs.chats.*') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        <span>Live Chat Support</span>
                                    </div>
                                    @if ($unreadChatsCount > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-500 text-white font-extrabold text-[10px] animate-pulse">
                                            {{ $unreadChatsCount }}
                                        </span>
                                    @endif
                                </a>

                                @php
                                    $openTicketsCount = \App\Models\SupportTicket::whereIn('status', ['open', 'in_progress'])->count();
                                @endphp
                                <a href="{{ route('admin.cs.tickets.index') }}" 
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.cs.tickets.*') ? 'bg-[#FF4F17] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
                                        </svg>
                                        <span>Tiket Aduan & Bantuan</span>
                                    </div>
                                    @if ($openTicketsCount > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 font-black text-[10px]">
                                            {{ $openTicketsCount }}
                                        </span>
                                    @endif
                                </a>
                            @endif

                            <!-- VIP Subscriptions & Midtrans Management -->
                            @php
                                $newVipCount = \App\Models\VipSubscription::whereNull('viewed_at')
                                    ->whereIn('status', ['paid', 'pending'])
                                    ->count();
                            @endphp
                            <a href="{{ route('admin.vip.index') }}" 
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ request()->routeIs('admin.vip.*') ? 'bg-amber-500 text-slate-950 font-black shadow-md shadow-amber-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm">👑</span>
                                    <span>Langganan VIP</span>
                                </div>
                                @if ($newVipCount > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-slate-950 font-black text-[10px] animate-pulse">
                                        {{ $newVipCount }}
                                    </span>
                                @endif
                            </a>
                        </nav>
                    </div>

                    <!-- Portals Switcher -->
                    <div>
                        <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-2">
                            PORTAL LAIN
                        </span>
                        <nav class="space-y-1">
                            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800/60 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Lihat Website PlanEvent ↗</span>
                            </a>
                        </nav>
                    </div>

                </div>

                <!-- Footer & Logout -->
                <div class="p-4 border-t border-slate-800/80">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-rose-900/60 text-slate-300 hover:text-rose-200 text-xs font-bold transition">
                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar dari Portal</span>
                        </button>
                    </form>
                </div>

            </div>
        </aside>

        <!-- Main Body Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- Top Navbar -->
            <header class="h-20 bg-white border-b border-slate-200/80 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
                <div class="flex items-center gap-4">
                    <button type="button" @click="mobileSidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                            @yield('page_title', 'Admin Portal')
                        </h2>
                        <p class="text-xs text-slate-500 font-medium">@yield('page_subtitle', 'Sistem Manajemen Internal PlanEvent')</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Sesi Staf Aktif</span>
                    </span>

                    <!-- Change Password Button -->
                    <button type="button" 
                            @click="openChangeMyPasswordModal = true" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition shadow-2xs"
                            title="Ganti kata sandi akun saya">
                        <svg class="w-3.5 h-3.5 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        <span>Ganti Sandi</span>
                    </button>

                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <!-- Alerts Container -->
            <div class="px-6 sm:px-8 pt-6">
                @if (session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs mb-4">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs mb-4">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-6 sm:p-8">
                @yield('content')
            </main>

            <!-- Admin Footer -->
            <footer class="p-6 border-t border-slate-200/80 bg-white text-center text-xs text-slate-400">
                © 2026 PlanEvent · Internal Administration & Governance Portal
            </footer>

        </div>

    </div>

    <!-- MODAL: Ganti Kata Sandi Sendiri -->
    <div x-show="openChangeMyPasswordModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openChangeMyPasswordModal" @click="openChangeMyPasswordModal = false" class="fixed inset-0 z-10 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="openChangeMyPasswordModal" class="relative z-20 inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200 p-6 sm:p-8 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#FFEAE3] text-[#FF4F17] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Ganti Kata Sandi Saya</h3>
                            <p class="text-xs text-slate-500">{{ Auth::user()->name }} ({{ Auth::user()->email }})</p>
                        </div>
                    </div>
                    <button type="button" @click="openChangeMyPasswordModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Current Password -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Kata Sandi Saat Ini</label>
                        <div class="relative">
                            <input :type="showOldPass ? 'text' : 'password'" 
                                   name="current_password" 
                                   required 
                                   placeholder="Masukkan kata sandi lama" 
                                   class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] outline-none">
                            <button type="button" 
                                    @click="showOldPass = !showOldPass" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <svg x-show="!showOldPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showOldPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Kata Sandi Baru (Min. 8 Karakter)</label>
                        <div class="relative">
                            <input :type="showNewPass ? 'text' : 'password'" 
                                   name="password" 
                                   required 
                                   minlength="8" 
                                   placeholder="Minimal 8 karakter baru" 
                                   class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] outline-none">
                            <button type="button" 
                                    @click="showNewPass = !showNewPass" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <svg x-show="!showNewPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showNewPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Ulangi Kata Sandi Baru</label>
                        <input type="password" 
                               name="password_confirmation" 
                               required 
                               placeholder="Ketik ulang kata sandi baru" 
                               class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] outline-none">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button type="button" @click="openChangeMyPasswordModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-bold text-xs sm:text-sm shadow-xs transition">
                            Perbarui Sandi Saya
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('partials.page-loader')
</body>
</html>
