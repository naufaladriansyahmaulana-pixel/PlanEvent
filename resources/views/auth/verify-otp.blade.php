<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Verify Email - PlanEvent</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">
    <meta name="description" content="Verify your email address with the OTP code sent to your inbox.">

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
                    <span>SECURITY & VERIFICATION</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl xl:text-5xl font-black tracking-tight text-white leading-[1.15]">
                    Verify your email.<br>
                    Unlock your experiences.
                </h1>

                <!-- Subtitle -->
                <p class="text-slate-300 text-base leading-relaxed">
                    We keep our community authentic and secure by verifying every account. Just one quick step left.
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

        <!-- Right Column: Verification Form -->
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
                
                <!-- Email Icon Badge -->
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <!-- Heading -->
                <div class="mb-6">
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900">
                        Check your inbox
                    </h2>
                    <p class="text-slate-500 text-sm font-medium mt-2 leading-relaxed">
                        Kami telah mengirimkan 6 digit kode OTP ke <span class="font-bold text-slate-800">{{ $email }}</span>. Masukkan kode di bawah untuk mengaktifkan akun Anda.
                    </p>

                    <!-- Gmail Guidance Banner -->
                    <div class="mt-4 p-3.5 rounded-2xl bg-amber-50/90 border border-amber-200/90 text-amber-950 text-xs flex items-start gap-2.5 shadow-2xs">
                        <span class="text-base flex-shrink-0 mt-0.5">💡</span>
                        <div class="leading-relaxed">
                            <span class="font-bold text-amber-900 block">Belum menerima email di Inbox utama?</span>
                            <span>Silakan periksa tab <strong class="text-amber-800">Promosi / Update</strong> atau folder <strong class="text-amber-800">Spam / Sampah</strong> di Gmail Anda. Jika ada di Spam, pilih <em class="font-semibold text-amber-900">"Bukan Spam"</em> agar pengiriman berikutnya selalu lancar ke kotak masuk utama.</span>
                        </div>
                    </div>

                    @if(!empty($currentOtp))
                        <!-- Local Dev Helper -->
                        <div class="mt-3 p-3 rounded-xl bg-slate-900 text-white text-xs flex items-center justify-between shadow-xs">
                            <span class="text-slate-400 font-mono">Kode OTP Anda (Mode Lokal):</span>
                            <span class="px-2.5 py-1 rounded bg-indigo-500 font-black tracking-widest text-sm text-white font-mono">{{ $currentOtp }}</span>
                        </div>
                    @endif
                </div>

                <!-- Session Flash Messages / Errors -->
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-6 p-4 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-sm font-medium flex items-start gap-2">
                        <svg class="w-5 h-5 text-indigo-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info') }}</span>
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

                <!-- OTP Form with Alpine.js -->
                <form 
                    action="{{ route('verification.otp.submit') }}" 
                    method="POST" 
                    class="space-y-6"
                    x-ref="otpForm"
                    @submit="updateOtp()"
                    x-data="{
                        digits: ['', '', '', '', '', ''],
                        otp: '',
                        otpTimer: {{ $remainingSeconds ?? 600 }},
                        isExpired: {{ ($remainingSeconds ?? 600) <= 0 ? 'true' : 'false' }},
                        isLocked: {{ ($isLocked ?? false) ? 'true' : 'false' }},
                        isSubmitting: false,
                        get formattedTime() {
                            const minutes = Math.floor(this.otpTimer / 60);
                            const seconds = this.otpTimer % 60;
                            return String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                        },
                        init() {
                            this.$nextTick(() => {
                                this.$refs.input0?.focus();
                            });
                            if (this.otpTimer > 0) {
                                const countdown = setInterval(() => {
                                    if (this.otpTimer > 0) {
                                        this.otpTimer--;
                                    } else {
                                        this.isExpired = true;
                                        clearInterval(countdown);
                                    }
                                }, 1000);
                            } else {
                                this.isExpired = true;
                            }
                        },
                        updateOtp() {
                            this.otp = this.digits.join('');
                            if (this.$refs.hiddenOtp) {
                                this.$refs.hiddenOtp.value = this.otp;
                            }
                        },
                        checkAndAutoSubmit() {
                            this.updateOtp();
                            if (this.otp.length === 6 && !this.isSubmitting && !this.isLocked) {
                                this.isSubmitting = true;
                                this.$nextTick(() => {
                                    if (this.$refs.hiddenOtp) {
                                        this.$refs.hiddenOtp.value = this.otp;
                                    }
                                    this.$refs.otpForm.submit();
                                });
                            }
                        },
                        handleInput(index, event) {
                            const val = event.target.value.replace(/\D/g, '');
                            this.digits[index] = val ? val.slice(-1) : '';
                            this.checkAndAutoSubmit();
                            if (val && index < 5 && this.otp.length < 6) {
                                this.$nextTick(() => {
                                    this.$refs['input' + (index + 1)]?.focus();
                                    this.$refs['input' + (index + 1)]?.select();
                                });
                            }
                        },
                        handleKeyDown(index, event) {
                            if (event.key === 'Backspace') {
                                if (!this.digits[index] && index > 0) {
                                    this.digits[index - 1] = '';
                                    this.updateOtp();
                                    this.$nextTick(() => {
                                        this.$refs['input' + (index - 1)]?.focus();
                                    });
                                }
                            } else if (event.key === 'ArrowLeft' && index > 0) {
                                this.$refs['input' + (index - 1)]?.focus();
                            } else if (event.key === 'ArrowRight' && index < 5) {
                                this.$refs['input' + (index + 1)]?.focus();
                            }
                        },
                        handlePaste(event) {
                            event.preventDefault();
                            const pasteData = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                            if (pasteData) {
                                for (let i = 0; i < 6; i++) {
                                    this.digits[i] = pasteData[i] || '';
                                }
                                this.checkAndAutoSubmit();
                                if (this.otp.length < 6) {
                                    const nextIndex = Math.min(pasteData.length, 5);
                                    this.$nextTick(() => {
                                        this.$refs['input' + nextIndex]?.focus();
                                    });
                                }
                            }
                        }
                    }"
                >
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <input type="hidden" name="otp" id="hidden_otp" x-ref="hiddenOtp" :value="otp" x-model="otp" required>

                    <!-- 10-Minute Expiration Countdown & Attempts Notice -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <!-- Countdown Timer -->
                        <div class="flex items-center gap-1.5 font-bold" :class="otpTimer > 60 ? 'text-indigo-600' : (otpTimer > 0 ? 'text-amber-600 animate-pulse' : 'text-rose-600')">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-show="!isExpired">Sisa Waktu: <span x-text="formattedTime" class="font-mono text-sm tracking-wide"></span></span>
                            <span x-show="isExpired" style="display: none;" class="text-rose-600 font-extrabold">Kode Kedaluwarsa (10 Menit)</span>
                        </div>

                        <!-- Attempts Limit Indicator -->
                        <div class="flex items-center gap-1 text-slate-500 font-medium">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Maks. 3x coba / 30 mnt</span>
                            @if(isset($remainingAttempts) && $remainingAttempts < 3)
                                <span class="text-rose-600 font-bold">({{ $remainingAttempts }}x tersisa)</span>
                            @endif
                        </div>
                    </div>

                    <!-- Expiration Alert if Expired -->
                    <div x-show="isExpired" style="display: none;" class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span class="font-medium">Waktu 10 menit habis. Silakan klik kirim ulang jika kode tidak berlaku.</span>
                        </div>
                    </div>

                    <!-- Digit Boxes (Directly Clickable & Keyboard Accessible) -->
                    <div>
                        <div class="flex items-center justify-between mb-3 px-1">
                            <label class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                                Masukkan 6 Digit Kode OTP
                            </label>
                            <span class="text-[11px] text-indigo-600 font-semibold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Auto-verifikasi aktif
                            </span>
                        </div>
                        <div class="flex items-center justify-center gap-2 sm:gap-3" @paste="handlePaste($event)">
                            @for ($i = 0; $i < 6; $i++)
                                <input 
                                    type="text" 
                                    name="digits[]"
                                    inputmode="numeric" 
                                    maxlength="1" 
                                    id="otp-digit-{{ $i }}"
                                    x-ref="input{{ $i }}"
                                    x-model="digits[{{ $i }}]"
                                    :disabled="isLocked || isSubmitting"
                                    @focus="$event.target.select()"
                                    @input="handleInput({{ $i }}, $event)"
                                    @keydown="handleKeyDown({{ $i }}, $event)"
                                    class="w-12 h-14 sm:w-14 sm:h-16 text-center text-2xl font-black text-slate-900 bg-slate-50 border-2 border-slate-200 rounded-xl focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition selection:bg-indigo-100 disabled:opacity-50 disabled:bg-slate-100 cursor-text shadow-sm"
                                    autocomplete="one-time-code"
                                >
                            @endfor
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full brand-btn-primary text-white font-bold py-3.5 rounded-xl shadow-md text-base transition flex items-center justify-center gap-2 cursor-pointer"
                        :disabled="otp.length !== 6 || isLocked || isSubmitting"
                        :class="(otp.length !== 6 || isLocked || isSubmitting) ? 'opacity-60 cursor-not-allowed' : ''"
                    >
                        <template x-if="!isSubmitting">
                            <span class="inline-flex items-center gap-2">
                                <span>Verifikasi & Aktifkan Akun</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="inline-flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Memverifikasi kode...</span>
                            </span>
                        </template>
                    </button>
                </form>

                <!-- Resend OTP Section -->
                <div 
                    class="mt-8 pt-6 border-t border-slate-100 text-center"
                    x-data="{
                        timer: {{ ($remainingSeconds ?? 600) <= 0 ? 0 : 60 }},
                        canResend: {{ ($remainingSeconds ?? 600) <= 0 ? 'true' : 'false' }},
                        init() {
                            if (!this.canResend) {
                                const interval = setInterval(() => {
                                    if (this.timer > 0) {
                                        this.timer--;
                                    } else {
                                        this.canResend = true;
                                        clearInterval(interval);
                                    }
                                }, 1000);
                            }
                        }
                    }"
                >
                    <p class="text-xs sm:text-sm text-slate-600 font-medium mb-3">
                        Tidak menerima kode di kotak masuk atau folder spam?
                    </p>

                    <form action="{{ route('verification.otp.resend') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button 
                            type="submit" 
                            :disabled="!canResend"
                            class="text-xs sm:text-sm font-bold text-indigo-600 hover:text-indigo-800 disabled:text-slate-400 disabled:cursor-not-allowed transition"
                        >
                            <span x-show="!canResend">Kirim ulang kode dalam <span x-text="timer" class="font-mono"></span> detik</span>
                            <span x-show="canResend" class="underline">Kirim Ulang Kode OTP Sekarang</span>
                        </button>
                    </form>
                </div>

                <!-- Footer change account -->
                <div class="mt-6 text-center">
                    <a href="{{ route('register') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                        Salah memasukkan email? <span class="text-indigo-600">Daftar ulang</span>
                    </a>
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

</body>
</html>
