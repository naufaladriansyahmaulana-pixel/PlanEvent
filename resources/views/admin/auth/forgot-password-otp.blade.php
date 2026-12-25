<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi OTP Superadmin - PlanEvent Admin Portal</title>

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

        <a href="{{ route('admin.password.request') }}" class="text-xs font-bold text-slate-400 hover:text-white flex items-center gap-1.5 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Ganti Akun</span>
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-12"
          x-data="{
              digits: ['', '', '', '', '', ''],
              timer: {{ $remainingSeconds }},
              timerFormatted() {
                  const m = Math.floor(this.timer / 60).toString().padStart(2, '0');
                  const s = (this.timer % 60).toString().padStart(2, '0');
                  return `${m}:${s}`;
              },
              init() {
                  if (this.timer > 0) {
                      const interval = setInterval(() => {
                          if (this.timer > 0) {
                              this.timer--;
                          } else {
                              clearInterval(interval);
                          }
                      }, 1000);
                  }
                  this.$nextTick(() => {
                      const first = document.getElementById('digit-0');
                      if (first) first.focus();
                  });
              },
              handleInput(index, event) {
                  const val = event.target.value.replace(/[^0-9]/g, '');
                  this.digits[index] = val ? val.slice(-1) : '';

                  if (val && index < 5) {
                      const next = document.getElementById(`digit-${index + 1}`);
                      if (next) next.focus();
                  }

                  const fullCode = this.digits.join('');
                  if (fullCode.length === 6) {
                      this.$nextTick(() => {
                          document.getElementById('otp-form').submit();
                      });
                  }
              },
              handleKeyDown(index, event) {
                  if (event.key === 'Backspace' && !this.digits[index] && index > 0) {
                      const prev = document.getElementById(`digit-${index - 1}`);
                      if (prev) {
                          prev.focus();
                          this.digits[index - 1] = '';
                      }
                  }
              },
              handlePaste(event) {
                  event.preventDefault();
                  const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
                  if (!pasted) return;
                  for (let i = 0; i < 6; i++) {
                      this.digits[i] = pasted[i] || '';
                  }
                  const targetIndex = Math.min(pasted.length, 5);
                  const targetInput = document.getElementById(`digit-${targetIndex}`);
                  if (targetInput) targetInput.focus();

                  if (this.digits.join('').length === 6) {
                      this.$nextTick(() => {
                          document.getElementById('otp-form').submit();
                      });
                  }
              }
          }">
        <div class="w-full max-w-md space-y-6">

            <!-- Title -->
            <div class="text-center space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mx-auto shadow-inner">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Verifikasi OTP Superadmin
                </h1>
                <p class="text-slate-400 text-xs sm:text-sm">
                    Reset kata sandi staf <strong class="text-white">{{ $targetName }}</strong> ({{ $targetRole }})
                </p>
            </div>

            <!-- Card -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-xl space-y-6">

                <!-- Alert Messages -->
                @if (session('success'))
                    <div class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('info'))
                    <div class="p-3.5 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 text-xs font-medium space-y-1">
                        <span class="font-bold block">ℹ️ Informasi Pengujian Lokal:</span>
                        <span>{{ session('info') }}</span>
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

                <!-- Email Target Explanatory Box -->
                <div class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs space-y-1">
                    <p class="text-slate-300 text-[11px] leading-relaxed">
                        Kode 6 digit keamanan telah dikirimkan ke email Superadmin:
                    </p>
                    <p class="font-mono font-bold text-amber-300 text-xs">{{ $superadminEmail }}</p>
                    <p class="text-[10px] text-slate-400">
                        Admin tidak dapat mereset sandi tanpa kode dari Superadmin pemegang email tersebut.
                    </p>
                </div>

                <!-- OTP Form -->
                <form id="otp-form" action="{{ route('admin.password.otp.verify') }}" method="POST" class="space-y-6" @submit="document.getElementById('admin-hidden-otp').value = digits.join('')">
                    @csrf
                    <input type="hidden" name="otp" id="admin-hidden-otp" :value="digits.join('')">

                    <!-- 6 Digit Input Boxes -->
                    <div class="flex items-center justify-between gap-2 sm:gap-2.5" @paste="handlePaste($event)">
                        @for ($i = 0; $i < 6; $i++)
                            <input type="text" 
                                   name="digits[]"
                                   id="digit-{{ $i }}" 
                                   inputmode="numeric" 
                                   pattern="[0-9]*" 
                                   maxlength="1" 
                                   :value="digits[{{ $i }}]"
                                   @input="handleInput({{ $i }}, $event)"
                                   @keydown="handleKeyDown({{ $i }}, $event)"
                                   class="w-11 sm:w-12 h-14 sm:h-14 text-center text-xl sm:text-2xl font-black bg-slate-800/90 border border-slate-700/80 rounded-2xl text-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-slate-800 outline-none transition shadow-sm">
                        @endfor
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            :disabled="digits.join('').length < 6" 
                            class="w-full bg-amber-600 hover:bg-amber-500 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-amber-600/30 transition flex items-center justify-center gap-2 text-sm">
                        <span>Verifikasi Kode OTP</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <!-- Resend OTP Section -->
                <div class="pt-2 text-center text-xs text-slate-400 border-t border-slate-800/80">
                    <template x-if="timer > 0">
                        <p class="text-slate-400">
                            Kirim ulang kode dalam <span class="font-bold font-mono text-amber-400" x-text="timerFormatted()"></span>
                        </p>
                    </template>
                    <template x-if="timer === 0">
                        <form action="{{ route('admin.password.otp.resend') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="font-bold text-amber-400 hover:text-amber-300 underline transition">
                                Kirim ulang kode ke Superadmin
                            </button>
                        </form>
                    </template>
                </div>

            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs text-slate-600 border-t border-slate-900">
        © 2026 PlanEvent Administration Portal · Restricted Access Only
    </footer>

</body>
</html>
