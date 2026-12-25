<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Forgot Password - PlanEvent</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">
    <meta name="description" content="Reset your PlanEvent password using an OTP verification code.">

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
                    <span>ACCOUNT RECOVERY</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl xl:text-5xl font-black tracking-tight text-white leading-[1.15]">
                    Don't worry.<br>
                    We'll help you back in.
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-300 text-base leading-relaxed">
                    Forgot your credentials? It happens. Reset your password safely using an email verification code.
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

        <!-- Right Column: Forgot Password Form -->
        <div class="flex-1 flex flex-col justify-between p-6 sm:p-10 lg:p-16 xl:p-20 bg-white">
            
            <!-- Top Header Bar -->
            <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-slate-500">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-indigo-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Back to Log in</span>
                </a>
                <button type="button" id="auth-need-help-btn" onclick="window.dispatchEvent(new CustomEvent('open-auth-help', { detail: { tab: 'faq' } }))" class="text-slate-500 hover:text-slate-800 transition font-semibold cursor-pointer">Need help?</button>
            </div>

            <!-- Form Container -->
            <div class="w-full max-w-md mx-auto my-auto py-8">
                
                <!-- Heading -->
                <div class="mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900">
                        Forgot password?
                    </h2>
                    <p class="text-slate-500 text-sm font-medium mt-2 leading-relaxed">
                        Masukkan alamat email yang terdaftar di akun PlanEvent Anda. Kami akan mengirimkan 6 digit kode OTP untuk reset password.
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

                <!-- Forgot Password Form -->
                <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                            Alamat Email Terdaftar
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                value="{{ old('email') }}"
                                placeholder="masukkan email anda" 
                                required 
                                autofocus
                                class="w-full pl-10 pr-4 py-3 bg-slate-50/80 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:border-indigo-500 transition"
                            >
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full brand-btn-primary text-white font-bold py-3.5 rounded-xl shadow-md text-base transition flex items-center justify-center gap-2 mt-2">
                        <span>Kirim Kode OTP Reset</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Back to Login -->
                <div class="mt-8 text-center space-y-3">
                    <p class="text-xs sm:text-sm text-slate-600 font-medium">
                        Ingat kembali password Anda? 
                        <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">Kembali ke Log in</a>
                    </p>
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
</body>
</html>
