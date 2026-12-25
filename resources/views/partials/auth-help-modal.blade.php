<style>
    [x-cloak] { display: none !important; }
</style>

<div x-data="{
        isOpen: false,
        activeTab: 'faq', // 'faq', 'ticket', 'cs'
        activeFaq: 'forgot-pass',
        form: {
            account_email: '',
            contact_email: '',
            phone: '',
            full_name: '',
            last_event_name: '',
            description: ''
        },
        isSubmitting: false,
        ticketSuccess: null,
        errorMessage: '',

        init() {
            window.addEventListener('open-auth-help', (event) => {
                this.isOpen = true;
                if (event.detail && event.detail.tab) {
                    this.activeTab = event.detail.tab;
                }
            });
        },

        closeModal() {
            this.isOpen = false;
        },

        async submitRecovery() {
            this.isSubmitting = true;
            this.errorMessage = '';

            try {
                const res = await fetch('{{ route('help.account-recovery') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    this.ticketSuccess = {
                        number: data.ticket_number,
                        message: data.message
                    };
                } else {
                    this.errorMessage = data.message || (data.errors ? Object.values(data.errors).flat().join('<br>') : 'Terjadi kendala saat mengirim tiket aduan. Silakan periksa kembali data Anda.');
                }
            } catch (err) {
                console.error(err);
                this.errorMessage = 'Gagal menghubungi server. Silakan coba sesaat lagi.';
            } finally {
                this.isSubmitting = false;
            }
        }
     }"
     @open-auth-help.window="isOpen = true; if ($event.detail && $event.detail.tab) activeTab = $event.detail.tab"
     x-cloak
     class="relative z-50">

    <!-- Modal Backdrop & Container -->
    <div x-show="isOpen" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6 overflow-y-auto">

        <!-- Modal Dialog Box -->
        <div @click.away="closeModal()" 
             x-show="isOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden my-auto max-h-[90vh] flex flex-col">

            <!-- Modal Header -->
            <div class="px-6 py-5 bg-[#141414] text-white flex items-center justify-between border-b border-white/10 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-[#FF4F17] flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-white">Pusat Bantuan & Pemulihan Akun</h3>
                        <p class="text-xs text-slate-300">Solusi lupa password, kendala OTP, dan aduan akun terkunci</p>
                    </div>
                </div>
                <button type="button" @click="closeModal()" class="text-slate-400 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Tab Buttons -->
            <div class="flex border-b border-slate-200 bg-slate-50 px-6 pt-3 gap-2 flex-shrink-0">
                <button type="button" 
                        @click="activeTab = 'faq'" 
                        :class="activeTab === 'faq' ? 'border-[#FF4F17] text-[#FF4F17] font-bold bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="px-4 py-2.5 border-b-2 text-xs sm:text-sm rounded-t-xl transition flex items-center gap-2 cursor-pointer">
                    <span>💡 Solusi Cepat (FAQ)</span>
                </button>
                <button type="button" 
                        @click="activeTab = 'ticket'" 
                        :class="activeTab === 'ticket' ? 'border-[#FF4F17] text-[#FF4F17] font-bold bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="px-4 py-2.5 border-b-2 text-xs sm:text-sm rounded-t-xl transition flex items-center gap-2 cursor-pointer">
                    <span>🎫 Buat Tiket Aduan</span>
                </button>
                <button type="button" 
                        @click="activeTab = 'cs'" 
                        :class="activeTab === 'cs' ? 'border-[#FF4F17] text-[#FF4F17] font-bold bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="px-4 py-2.5 border-b-2 text-xs sm:text-sm rounded-t-xl transition flex items-center gap-2 cursor-pointer">
                    <span>💬 Hubungi Live CS</span>
                </button>
            </div>

            <!-- Modal Body Content -->
            <div class="p-6 overflow-y-auto flex-1 space-y-6">

                <!-- TAB 1: FAQ INTERAKTIF -->
                <div x-show="activeTab === 'faq'" class="space-y-4">
                    <div class="bg-[#FAF9F6] border border-[#E5E5E0] rounded-2xl p-4 text-xs sm:text-sm text-[#141414] leading-relaxed">
                        Pilih salah satu kendala di bawah untuk melihat solusi otomatis yang sudah disiapkan sistem PlanEvent:
                    </div>

                    <!-- Accordion Item 1: Lupa Password -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                        <button type="button" 
                                @click="activeFaq = (activeFaq === 'forgot-pass' ? '' : 'forgot-pass')"
                                class="w-full px-5 py-4 text-left font-bold text-xs sm:text-sm text-slate-900 bg-white hover:bg-slate-50 flex items-center justify-between cursor-pointer">
                            <span class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-[#FFEAE3] text-[#FF4F17] flex items-center justify-center text-xs">🔑</span>
                                <span>Bagaimana cara reset jika lupa kata sandi akun?</span>
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition" :class="activeFaq === 'forgot-pass' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="activeFaq === 'forgot-pass'" class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-600 border-t border-slate-100 bg-slate-50/50 space-y-3">
                            <p class="leading-relaxed">
                                Jika Anda masih memiliki akses ke alamat email yang terdaftar, gunakan fitur <strong>Reset Password via OTP</strong> resmi kami. Cukup masukkan email, lalu sistem akan mengirimkan <strong>6 digit kode OTP verifikasi</strong> ke kotak masuk Anda.
                            </p>
                            <div class="flex items-center gap-2 pt-1">
                                <a href="{{ route('password.request') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs font-bold shadow-xs transition">
                                    <span>Buka Fitur Lupa Password</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 2: Tidak Menerima OTP -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                        <button type="button" 
                                @click="activeFaq = (activeFaq === 'no-otp' ? '' : 'no-otp')"
                                class="w-full px-5 py-4 text-left font-bold text-xs sm:text-sm text-slate-900 bg-white hover:bg-slate-50 flex items-center justify-between cursor-pointer">
                            <span class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs">✉️</span>
                                <span>Sudah meminta OTP tapi email kode tidak masuk?</span>
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition" :class="activeFaq === 'no-otp' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="activeFaq === 'no-otp'" class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-600 border-t border-slate-100 bg-slate-50/50 space-y-2">
                            <ol class="list-decimal pl-5 space-y-1.5 leading-relaxed">
                                <li>Periksa tab <strong>Spam</strong>, <strong>Junk</strong>, atau <strong>Promotions</strong> di aplikasi Gmail / email Anda.</li>
                                <li>Pastikan penulisan alamat email tidak salah ketik (typo).</li>
                                <li>Tunggu sekitar 30–60 detik, lalu klik tombol <strong>Kirim Ulang OTP</strong> pada layar verifikasi jika waktu hitung mundur telah selesai.</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Accordion Item 3: Email Lama Hilang / Akun Terkunci -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                        <button type="button" 
                                @click="activeFaq = (activeFaq === 'lost-email' ? '' : 'lost-email')"
                                class="w-full px-5 py-4 text-left font-bold text-xs sm:text-sm text-slate-900 bg-white hover:bg-slate-50 flex items-center justify-between cursor-pointer">
                            <span class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs">🚫</span>
                                <span>Email lama sudah mati atau tidak bisa diakses sama sekali?</span>
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition" :class="activeFaq === 'lost-email' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="activeFaq === 'lost-email'" class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-600 border-t border-slate-100 bg-slate-50/50 space-y-3">
                            <p class="leading-relaxed">
                                Jangan khawatir! Jika email lama Anda sudah hilang, <strong>Tim Admin CS Support PlanEvent dapat membantu memulihkan akun Anda secara manual</strong> setelah Anda membuktikan kepemilikan akun tersebut melalui tiket aduan resmi.
                            </p>
                            <button type="button" 
                                    @click="activeTab = 'ticket'" 
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-[#FF4F17] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                <span>Ajukan Tiket Pemulihan Akun Sekarang</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: FORMULIR TIKET PEMULIHAN AKUN -->
                <div x-show="activeTab === 'ticket'" class="space-y-4">
                    
                    <!-- SUCCESS CARD -->
                    <template x-if="ticketSuccess">
                        <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-center space-y-3">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-2xl">
                                🎫
                            </div>
                            <h4 class="text-base font-extrabold text-emerald-950">Tiket Aduan Pemulihan Berhasil Dibuat!</h4>
                            <div class="inline-block px-3 py-1 rounded-full bg-emerald-200 text-emerald-900 font-mono font-extrabold text-sm">
                                #<span x-text="ticketSuccess.number"></span>
                            </div>
                            <p class="text-xs sm:text-sm text-emerald-800 leading-relaxed max-w-md mx-auto" x-text="ticketSuccess.message"></p>
                            <div class="pt-2">
                                <button type="button" @click="closeModal(); ticketSuccess = null" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
                                    Tutup & Kembali ke Login
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- FORM -->
                    <template x-if="!ticketSuccess">
                        <form @submit.prevent="submitRecovery()" class="space-y-4">
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs leading-relaxed space-y-1">
                                <span class="font-bold block">🛡️ Verifikasi Kepemilikan Akun oleh Tim CS Support</span>
                                <p>Silakan isi informasi di bawah ini. Tim Admin CS kami akan memverifikasi jawaban Anda dengan data di database sebelum mereset kata sandi akun.</p>
                            </div>

                            <template x-if="errorMessage">
                                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold" x-html="errorMessage"></div>
                            </template>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Email Akun Bermasalah -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Email Akun Bermasalah <span class="text-rose-500">*</span></label>
                                    <input type="email" 
                                           x-model="form.account_email" 
                                           required 
                                           placeholder="email.lama@contoh.com" 
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none">
                                </div>

                                <!-- Email Baru / Aktif -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Email Baru yang Bisa Dihubungi <span class="text-rose-500">*</span></label>
                                    <input type="email" 
                                           x-model="form.contact_email" 
                                           required 
                                           placeholder="email.aktif.anda@gmail.com" 
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Nomor WhatsApp / HP -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">No. WhatsApp / Telepon Aktif <span class="text-rose-500">*</span></label>
                                    <input type="tel" 
                                           x-model="form.phone" 
                                           required 
                                           placeholder="08123456789" 
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none">
                                </div>

                                <!-- Nama Lengkap Terdaftar -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Nama Lengkap Terdaftar di Akun <span class="text-rose-500">*</span></label>
                                    <input type="text" 
                                           x-model="form.full_name" 
                                           required 
                                           placeholder="Contoh: Budi Santoso" 
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none">
                                </div>
                            </div>

                            <!-- Pertanyaan Bukti Kepemilikan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Nama Event Terakhir yang Diikuti / Dibuat</label>
                                <input type="text" 
                                       x-model="form.last_event_name" 
                                       placeholder="Contoh: Konser Jazz Jakarta 2026 / Workshop Desain" 
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none">
                                <span class="text-[11px] text-slate-400">Digunakan untuk mencocokkan riwayat transaksi Anda di sistem.</span>
                            </div>

                            <!-- Deskripsi & Bukti Tambahan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Deskripsi Kendala & Bukti Tambahan <span class="text-rose-500">*</span></label>
                                <textarea x-model="form.description" 
                                          rows="3" 
                                          required 
                                          placeholder="Jelaskan mengapa Anda tidak bisa mengakses akun dan informasi tambahan lain yang membuktikan kepemilikan akun Anda..." 
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-2 flex justify-end gap-2">
                                <button type="button" @click="activeTab = 'faq'" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        :disabled="isSubmitting"
                                        class="px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs font-bold shadow-xs transition flex items-center gap-2 cursor-pointer disabled:opacity-50">
                                    <svg x-show="isSubmitting" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <span x-text="isSubmitting ? 'Mengirim Tiket...' : 'Kirim Tiket Aduan Pemulihan Akun'"></span>
                                </button>
                            </div>
                        </form>
                    </template>
                </div>

                <!-- TAB 3: HUBUNGI LIVE CS -->
                <div x-show="activeTab === 'cs'" class="space-y-4">
                    <div class="p-6 rounded-2xl bg-[#FAF9F6] border border-[#E5E5E0] text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[#FF4F17] text-white flex items-center justify-center mx-auto text-xl shadow-xs">
                            💬
                        </div>
                        <h4 class="text-base font-extrabold text-slate-900">Butuh Bicara Langsung dengan Tim CS?</h4>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                            Tim CS Support PlanEvent siaga membantu Anda pada jam operasional kerja:
                        </p>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-800 shadow-2xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Senin – Sabtu: 08.00 – 22.00 WIB</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                        <div class="p-4 rounded-2xl border border-slate-200 bg-white space-y-1">
                            <span class="text-xs font-bold text-slate-400 block uppercase">Kontak Email Resmi</span>
                            <span class="font-extrabold text-slate-900 block">zodiak6@gmail.com</span>
                            <span class="text-[11px] text-slate-500">Respon dalam 1–2 jam kerja</span>
                        </div>
                        <div class="p-4 rounded-2xl border border-slate-200 bg-white space-y-1">
                            <span class="text-xs font-bold text-slate-400 block uppercase">WhatsApp Hotline CS</span>
                            <span class="font-extrabold text-emerald-600 block">+62 812-3456-7890</span>
                            <span class="text-[11px] text-slate-500">Obrolan teks cepat langsung</span>
                        </div>
                    </div>

                    <div class="pt-2 text-center">
                        <p class="text-xs text-slate-500">Jika akun Anda terkunci, kami sangat menyarankan untuk <button type="button" @click="activeTab = 'ticket'" class="text-[#FF4F17] font-bold underline cursor-pointer">membuat tiket aduan</button> agar seluruh proses verifikasi dan reset password tercatat resmi.</p>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500 flex-shrink-0">
                <span>PlanEvent Customer Support System</span>
                <button type="button" @click="closeModal()" class="font-bold text-slate-700 hover:text-[#FF4F17] cursor-pointer">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
