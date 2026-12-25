<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Set New Password - PlanEvent</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">
    <meta name="description" content="Choose a new, secure password for your PlanEvent account.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .brand-btn-primary {
            background-color: #FF4F17;
            transition: all 0.2s ease-in-out;
        }
        .brand-btn-primary:hover {
            background-color: #E03E0B;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 79, 23, 0.25);
        }

        .glass-pill {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
        }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full font-sans antialiased text-slate-900 bg-white selection:bg-indigo-500 selection:text-white">

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <!-- Left Column: Hero Visual Sidebar -->
        <div class="lg:w-[48%] relative hidden lg:flex flex-col justify-between p-10 xl:p-14 bg-slate-950 overflow-hidden text-white">
            <!-- Background Image with Overlay -->
            <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1200&auto=format&fit=crop&q=80" alt="Rooftop event gathering" class="absolute inset-0 w-full h-full object-cover object-center opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-slate-950/20"></div>

            <!-- Top Brand Logo -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                    <div class="w-12 h-12 flex items-center justify-center overflow-hidden group-hover:scale-105 transition duration-200">
                        <img src="{{ route('brand.logo') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white">PlanEvent</span>
                </a>
            </div>

            <!-- Middle Text Content -->
            <div class="relative z-10 space-y-6 my-auto max-w-lg">
                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 backdrop-blur-md text-indigo-900 font-extrabold text-[11px] uppercase tracking-wider shadow-sm">
                    <span>SECURITY & RECOVERY</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl xl:text-5xl font-black tracking-tight text-white leading-[1.15]">
                    A fresh start.<br>
                    Secure your account.
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-300 text-base leading-relaxed">
                    Set a strong, new password to keep your events, tickets, and profile safe and protected.
                </p>

                <!-- Social Proof -->
                <div class="flex items-center gap-2 pt-2 text-slate-300 text-sm font-semibold">
                    <div class="flex text-amber-400 gap-1">
                        <span>✦</span><span>✦</span><span>✦</span>
                    </div>
                    <span>Join 12,000+ curious people</span>
                </div>
            </div>

            <!-- Footer Text -->
            <div class="relative z-10 pt-6 border-t border-white/10 text-xs text-slate-400 font-medium">
                © 2026 PlanEvent by Zodiak Grup · All rights reserved.
            </div>
        </div>

        <!-- Right Column: Reset Password Form -->
        <div class="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-16 xl:p-20 bg-white">
            
            <!-- Top Header Bar -->
            <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-slate-500">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-indigo-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Back to Log in</span>
                </a>
                <a href="#" class="text-slate-500 hover:text-slate-800 transition">Need help?</a>
            </div>

            <!-- Form Container -->
            <div class="w-full max-w-md mx-auto my-auto py-8">
                
                <!-- Heading -->
                <div class="mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900">
                        Set new password
                    </h2>
                    <p class="text-slate-500 text-sm font-medium mt-2 leading-relaxed">
                        Identitas email <span class="font-bold text-slate-800">{{ $email }}</span> berhasil diverifikasi. Masukkan kata sandi baru untuk akun Anda.
                    </p>
                </div>

                <!-- Session Flash Messages / Errors -->
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- New Password -->
                    <div x-data="{ showPassword: false }">
                        <label for="password" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                            Password Baru *
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input 
                                :type="showPassword ? 'text' : 'password'" 
                                name="password" 
                                id="password" 
                                placeholder="••••••••••••" 
                                required 
                                minlength="8"
                                autofocus
                                class="w-full pl-10 pr-11 py-3 bg-slate-50/80 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:border-indigo-500 transition"
                            >
                            <button 
                                type="button" 
                                @click="showPassword = !showPassword" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition"
                                tabindex="-1"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            >
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium mt-1.5">
                            Minimal 8 karakter. Disarankan perpaduan huruf, angka, dan simbol.
                        </p>
                    </div>

                    <!-- Confirm Password -->
                    <div x-data="{ showConfirmPassword: false }">
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                            Konfirmasi Password Baru *
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input 
                                :type="showConfirmPassword ? 'text' : 'password'" 
                                name="password_confirmation" 
                                id="password_confirmation" 
                                placeholder="••••••••••••" 
                                required 
                                minlength="8"
                                class="w-full pl-10 pr-11 py-3 bg-slate-50/80 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:border-indigo-500 transition"
                            >
                            <button 
                                type="button" 
                                @click="showConfirmPassword = !showConfirmPassword" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition"
                                tabindex="-1"
                                :aria-label="showConfirmPassword ? 'Hide password' : 'Show password'"
                            >
                                <svg x-show="!showConfirmPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showConfirmPassword" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full brand-btn-primary text-white font-bold py-3.5 rounded-xl shadow-md text-base transition flex items-center justify-center gap-2 mt-2">
                        <span>Simpan Password Baru</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </form>

            </div>

            <!-- Footer links -->
            <div class="flex items-center justify-center gap-4 text-xs font-medium text-slate-400">
                <a href="#" class="hover:text-slate-600 transition">Privacy policy</a>
                <span>·</span>
                <a href="#" class="hover:text-slate-600 transition">Terms of service</a>
            </div>

        </div>

    </div>

</body>
</html>
