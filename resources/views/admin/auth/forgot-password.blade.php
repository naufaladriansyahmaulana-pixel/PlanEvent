<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi Staf - PlanEvent Admin Portal</title>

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
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .portal-glow {
            background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.15) 0%, rgba(15, 23, 42, 0) 70%);
        }
    </style>
</head>
<body class="h-full bg-slate-950 text-slate-100 antialiased selection:bg-indigo-500 selection:text-white flex flex-col justify-between portal-glow">

    <!-- Header bar -->
    <header class="py-6 px-6 sm:px-12 flex items-center justify-between border-b border-slate-800/80">
        <a href="{{ route('admin.login') }}" class="flex items-center gap-3 group">
            <div class="w-12 h-12 rounded-xl bg-black border border-slate-800 flex items-center justify-center overflow-hidden p-0.5 shadow-lg group-hover:scale-105 transition">
                <img src="{{ asset('images/planevent-logo.jpg') }}" alt="PlanEvent Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="text-lg font-black tracking-tight text-white block">PlanEvent</span>
                <span class="text-[10px] font-bold text-[#FF7B54] tracking-wider uppercase block">Staff & Administration</span>
            </div>
        </a>

        <a href="{{ route('admin.login') }}" class="text-xs font-bold text-slate-400 hover:text-white flex items-center gap-1.5 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Login Staf</span>
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-12">
        <div class="w-full max-w-md space-y-6">

            <!-- Security Badge & Title -->
            <div class="text-center space-y-2">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>Otorisasi Superadmin</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Reset Sandi Staf
                </h1>
                <p class="text-slate-400 text-xs sm:text-sm max-w-sm mx-auto">
                    Demi keamanan, kode verifikasi akan dikirimkan langsung ke email Superadmin Utama.
                </p>
            </div>

            <!-- Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-xl space-y-5">

                <!-- Alert Messages -->
                @if (session('error'))
                    <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs font-semibold space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Superadmin Guard Notice -->
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-300 text-xs space-y-1.5">
                    <div class="flex items-center gap-2 font-bold">
                        <span>🛡️</span>
                        <span>Kebijakan Keamanan Internal</span>
                    </div>
                    <p class="text-slate-300 text-[11px] leading-relaxed">
                        Akun admin tidak dapat mengubah kata sandi secara mandiri. Kode OTP hanya dikirimkan ke email Superadmin: <strong class="text-amber-300 font-mono">{{ $superadminEmail }}</strong>.
                    </p>
                </div>

                <form action="{{ route('admin.password.email') }}" method="POST" class="space-y-4 pt-1">
                    @csrf

                    <!-- Target Admin Username -->
                    <div class="space-y-1.5">
                        <label for="username" class="block text-xs font-bold text-slate-300">
                            Username Akun Admin
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   value="{{ old('username') }}" 
                                   required 
                                   autofocus
                                   placeholder="Contoh: zodiak6 atau nama staf" 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-800/80 border border-slate-700/80 rounded-xl text-white placeholder-slate-500 text-sm font-medium focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-amber-600 hover:bg-amber-500 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-amber-600/30 transition flex items-center justify-center gap-2 text-sm mt-3">
                        <span>Kirim OTP ke Superadmin</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

            </div>

            <!-- Login Link -->
            <p class="text-center text-xs text-slate-500">
                Sudah ingat kata sandi Anda? 
                <a href="{{ route('admin.login') }}" class="text-indigo-400 hover:text-indigo-300 font-bold underline">Masuk ke Portal Admin</a>.
            </p>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs text-slate-600 border-t border-slate-900">
        © 2026 PlanEvent Administration Portal · Restricted Access Only
    </footer>

</body>
</html>
