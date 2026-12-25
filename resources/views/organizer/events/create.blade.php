@extends('layouts.organizer')

@section('title', 'Buat Event Baru - PlanEvent Organizer')
@section('breadcrumb', 'Buat Event')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" 
     x-data="{ 
        imagePreview: null, 
        pdfFileName: null,
        pdfFileSize: null,
        statusChoice: 'published',
        hasCertificate: {{ old('has_certificate') ? 'true' : 'false' }},
        certificateTemplate: '{{ old('certificate_template', 'classic_campus') }}',
        eventDate: '{{ old('event_date', '') }}',
        startTime: '{{ old('start_time', '09:00') }}',
        endTime: '{{ old('end_time', '17:00') }}',
        today: '{{ date('Y-m-d') }}',
        timeError: '',
        ticketMode: 'multiple',
        tickets: [
            { name: 'Tiket Reguler / Biasa', price: 0, quota: '', description: 'Akses penuh ke seluruh rangkaian sesi event.' },
            { name: 'Tiket Premium / VIP', price: 50000, quota: 50, description: 'Tempat duduk prioritas baris depan, snack & merchandise eksklusif.' }
        ],
        addTicket(preset = null) {
            if (preset === 'vip') {
                this.tickets.push({ name: 'Tiket VIP / Premium', price: 100000, quota: 50, description: 'Akses area VIP baris depan, merchandise & snack.' });
            } else if (preset === 'early_bird') {
                this.tickets.push({ name: 'Tiket Early Bird', price: 25000, quota: 100, description: 'Promo harga spesial kuota terbatas untuk pembeli awal.' });
            } else if (preset === 'presale') {
                this.tickets.push({ name: 'Presale Tiket', price: 35000, quota: 100, description: 'Harga presale sebelum tiket reguler dibuka.' });
            } else {
                this.tickets.push({ name: '', price: 0, quota: '', description: '' });
            }
        },
        removeTicket(index) {
            if (this.tickets.length > 1) {
                this.tickets.splice(index, 1);
            }
        },
        appendPerk(ticket, perk) {
            if (!ticket.description || ticket.description.trim() === '') {
                ticket.description = perk;
            } else {
                const current = ticket.description.trim();
                if (!current.toLowerCase().includes(perk.toLowerCase())) {
                    ticket.description = current.replace(/[,;.\s]+$/, '') + ', ' + perk;
                }
            }
        },
        switchToSingle() {
            this.ticketMode = 'single';
            if (this.tickets.length > 1) {
                this.tickets = [this.tickets[0]];
            }
        },
        switchToMultiple() {
            this.ticketMode = 'multiple';
            if (this.tickets.length < 2) {
                this.tickets.push({ name: 'Tiket Premium / VIP', price: 50000, quota: 50, description: 'Tempat duduk prioritas, snack & merchandise eksklusif.' });
            }
        },
        validateEventDateTime(e) {
            this.timeError = '';
            if (this.eventDate && this.eventDate < this.today) {
                e.preventDefault();
                this.timeError = 'Tanggal pelaksanaan tidak boleh berada di masa lalu.';
                return false;
            }
            if (this.eventDate === this.today) {
                const now = new Date();
                const currentHour = String(now.getHours()).padStart(2, '0');
                const currentMinute = String(now.getMinutes()).padStart(2, '0');
                const currentTime = `${currentHour}:${currentMinute}`;
                if (this.startTime && this.startTime <= currentTime) {
                    e.preventDefault();
                    this.timeError = `Waktu mulai harus berada setelah waktu saat ini (${currentTime}).`;
                    return false;
                }
            }
            if (this.startTime && this.endTime && this.endTime <= this.startTime) {
                e.preventDefault();
                this.timeError = 'Waktu selesai harus lebih lambat dari waktu mulai.';
                return false;
            }
        },
        rundowns: [
            { title: 'Pembukaan & Registrasi', start_time: '08:00', end_time: '09:00', location: '', description: '' },
            { title: 'Sesi Acara Utama', start_time: '09:00', end_time: '12:00', location: '', description: '' }
        ],
        addRundown() {
            this.rundowns.push({ title: '', start_time: '13:00', end_time: '15:00', location: '', description: '' });
        },
        removeRundown(index) {
            this.rundowns.splice(index, 1);
        },
        handlePdf(e) {
            const file = e.target.files[0];
            if (file) {
                this.pdfFileName = file.name;
                this.pdfFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            } else {
                this.pdfFileName = null;
                this.pdfFileSize = null;
            }
        },
        removePdf() {
            if (this.$refs.guidebookInput) {
                this.$refs.guidebookInput.value = '';
            }
            this.pdfFileName = null;
            this.pdfFileSize = null;
        }
     }">

    <!-- Top Navigation Link -->
    <div>
        <a href="{{ route('organizer.events.index') }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Kembali ke Daftar Event</span>
        </a>
    </div>

    <!-- Page Title & Subtitle -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Buat Event Baru</h1>
        <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Lengkapi informasi detail untuk mempublikasikan event Anda ke calon peserta.</p>
    </div>

    <!-- Event Creation Form -->
    <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" @submit="validateEventDateTime($event)">
        @csrf

        <!-- Card 1: Informasi Utama -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Pokok Event</h2>

            <!-- Nama Event -->
            <div class="space-y-1.5">
                <label for="name" class="block text-xs font-bold text-slate-800">
                    Nama Event <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       placeholder="Contoh: Digital Product Design Summit 2026"
                       class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition placeholder-slate-400">
            </div>

            <!-- Kategori Event -->
            <div class="space-y-1.5">
                <label for="category_id" class="block text-xs font-bold text-slate-800">
                    Kategori Event <span class="text-rose-500">*</span>
                </label>
                <select id="category_id" 
                        name="category_id" 
                        required 
                        class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-[#FF4F17] outline-none transition">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Waktu & Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label for="event_date" class="block text-xs font-bold text-slate-800">
                        Tanggal Pelaksanaan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" 
                           id="event_date" 
                           name="event_date" 
                           min="{{ date('Y-m-d') }}"
                           x-model="eventDate"
                           value="{{ old('event_date') }}" 
                           required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    <span class="text-[11px] text-slate-400 font-medium block">Hanya hari ini atau setelahnya</span>
                </div>

                <div class="space-y-1.5">
                    <label for="start_time" class="block text-xs font-bold text-slate-800">
                        Waktu Mulai <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" 
                           id="start_time" 
                           name="start_time" 
                           x-model="startTime"
                           value="{{ old('start_time', '09:00') }}" 
                           required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>

                <div class="space-y-1.5">
                    <label for="end_time" class="block text-xs font-bold text-slate-800">
                        Waktu Selesai <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" 
                           id="end_time" 
                           name="end_time" 
                           x-model="endTime"
                           value="{{ old('end_time', '17:00') }}" 
                           required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <!-- Notice / Warning for DateTime -->
            <div x-show="timeError" class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span x-text="timeError"></span>
            </div>

            <!-- Lokasi -->
            <div class="space-y-1.5">
                <label for="location" class="block text-xs font-bold text-slate-800">
                    Lokasi / Venue <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="location" 
                       name="location" 
                       value="{{ old('location') }}" 
                       required 
                       placeholder="Contoh: Grand Ballroom Hotel Indonesia, Jakarta / Zoom Meeting Link"
                       class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition placeholder-slate-400">
            </div>

            <!-- Deskripsi -->
            <div class="space-y-1.5">
                <label for="description" class="block text-xs font-bold text-slate-800">
                    Deskripsi Lengkap Event <span class="text-rose-500">*</span>
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="4" 
                          required 
                          placeholder="Jelaskan mengenai agenda, pembicara, target peserta, dan benefit yang didapat..."
                          class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-normal leading-relaxed focus:ring-2 focus:ring-indigo-500 outline-none transition placeholder-slate-400 resize-none">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- Card 2: Pengaturan Jenis & Harga Tiket (Ticket Tiers) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span>🎟️</span>
                        <span>Jenis & Harga Tiket (Ticket Tiers)</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tentukan jenis tiket (misal: Tiket Biasa/Reguler, VIP/Premium, dsb.) dengan harga & kuota berbeda.</p>
                </div>

                <!-- Mode Switcher -->
                <div class="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200/80 self-start sm:self-auto text-xs font-bold">
                    <button type="button" 
                            @click="switchToMultiple()"
                            :class="ticketMode === 'multiple' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                            class="px-3 py-1.5 rounded-lg transition">
                        Banyak Kategori (Reguler, VIP, dll.)
                    </button>
                    <button type="button" 
                            @click="switchToSingle()"
                            :class="ticketMode === 'single' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                            class="px-3 py-1.5 rounded-lg transition">
                        Satu Harga
                    </button>
                </div>
            </div>

            <!-- Ketentuan & Kebijakan Info Alert -->
            <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200/80 text-amber-900 text-xs space-y-1.5">
                <div class="flex items-center gap-2 font-extrabold text-amber-950">
                    <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Ketentuan Pengaturan & Perubahan Harga Tiket:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-[11px] text-amber-900/90 leading-relaxed font-medium pl-1">
                    <li><strong class="font-bold">Sebelum Publish:</strong> Anda bebas mengubah nama tiket, harga, kuota, atau menghapus jenis tiket kapan saja.</li>
                    <li><strong class="font-bold">Setelah Publish (Ada Kesalahan Harga):</strong> Jika ada kekeliruan harga tiket, Anda tetap dapat mengubah harga. Harga baru otomatis berlaku untuk calon pembeli berikutnya, tanpa memengaruhi atau menagih selisih ke peserta yang sudah lunas.</li>
                    <li><strong class="font-bold">Proteksi Tiket Terjual:</strong> Jenis tiket yang sudah memiliki tiket terjual tidak dapat dihapus, dan kuotanya tidak dapat diturunkan di bawah jumlah yang sudah laku.</li>
                </ul>
            </div>

            <!-- Multi-Tier List -->
            <div class="space-y-4">
                <template x-for="(ticket, idx) in tickets" :key="idx">
                    <div class="p-4 sm:p-5 rounded-2xl border border-slate-200/90 bg-slate-50/70 hover:bg-slate-50 transition space-y-3.5 relative group">
                        <!-- Header Bar of Ticket Tier -->
                        <div class="flex items-center justify-between gap-2 border-b border-slate-200/60 pb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-[#FF4F17]/10 text-[#FF4F17] flex items-center justify-center font-black text-xs" x-text="idx + 1"></span>
                                <span class="text-xs font-bold text-slate-800" x-text="ticket.name ? ticket.name : ('Jenis Tiket #' + (idx + 1))"></span>
                                <template x-if="ticket.price == 0">
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-700 font-extrabold text-[10px]">Gratis</span>
                                </template>
                                <template x-if="ticket.price > 0">
                                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-bold text-[10px]" x-text="'Rp ' + Number(ticket.price).toLocaleString('id-ID')"></span>
                                </template>
                            </div>

                            <button type="button" 
                                    @click="removeTicket(idx)" 
                                    x-show="tickets.length > 1"
                                    class="text-xs font-semibold text-rose-500 hover:text-rose-700 hover:bg-rose-50 px-2.5 py-1 rounded-lg transition inline-flex items-center gap-1 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Hapus</span>
                            </button>
                        </div>

                        <!-- Ticket Inputs Layout -->
                        <div class="space-y-3.5">
                            <!-- Baris 1: Nama, Harga, Kuota -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                                <!-- Nama Jenis Tiket -->
                                <div class="sm:col-span-6 space-y-1">
                                    <label class="block text-[11px] font-bold text-slate-700">
                                        Nama Jenis Tiket <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" 
                                           :name="'tickets[' + idx + '][name]'" 
                                           x-model="ticket.name" 
                                           required 
                                           placeholder="Contoh: Tiket Reguler / Tiket VIP"
                                           class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-slate-900 text-xs font-semibold focus:ring-2 focus:ring-[#FF4F17] outline-none transition placeholder-slate-400">
                                </div>

                                <!-- Harga Tiket -->
                                <div class="sm:col-span-3 space-y-1">
                                    <label class="block text-[11px] font-bold text-slate-700">
                                        Harga (Rp) <span class="text-slate-400 font-normal">(0 = Gratis)</span>
                                    </label>
                                    <input type="number" 
                                           :name="'tickets[' + idx + '][price]'" 
                                           x-model.number="ticket.price" 
                                           required 
                                           min="0"
                                           step="1000"
                                           placeholder="0"
                                           class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-slate-900 text-xs font-semibold focus:ring-2 focus:ring-[#FF4F17] outline-none transition placeholder-slate-400">
                                </div>

                                <!-- Kuota Tiket -->
                                <div class="sm:col-span-3 space-y-1">
                                    <label class="block text-[11px] font-bold text-slate-700">
                                        Kuota Tiket <span class="text-slate-400 font-normal">(Opsional)</span>
                                    </label>
                                    <input type="number" 
                                           :name="'tickets[' + idx + '][quota]'" 
                                           x-model="ticket.quota" 
                                           min="1"
                                           placeholder="Tak Terbatas"
                                           class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-slate-900 text-xs font-semibold focus:ring-2 focus:ring-[#FF4F17] outline-none transition placeholder-slate-400">
                                </div>
                            </div>

                            <!-- Baris 2: Fasilitas & Benefit Khusus (Manual Text & Preset Cepat) -->
                            <div class="w-full space-y-2 pt-2.5 border-t border-slate-200/60">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                    <label class="block text-[11px] font-bold text-slate-800 flex items-center gap-1.5">
                                        <span>🎁</span>
                                        <span>Fasilitas & Benefit Khusus Jenis Tiket Ini</span>
                                        <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </label>
                                    <span class="text-[10px] text-slate-400 font-medium">Bisa ketik manual bebas atau klik preset di bawah</span>
                                </div>

                                <textarea :name="'tickets[' + idx + '][description]'" 
                                          x-model="ticket.description" 
                                          rows="2"
                                          placeholder="Ketik manual fasilitas khusus tiket ini (contoh: Free Welcome Drink & Snack, Akses VIP Lounge, Kursi Baris Depan, Sertifikat & Merchandise eksklusif...)"
                                          class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-xs font-normal leading-relaxed focus:ring-2 focus:ring-[#FF4F17] outline-none transition placeholder-slate-400 resize-y"></textarea>

                                <!-- Helper Preset Pills -->
                                <div class="flex items-center gap-1.5 flex-wrap pt-0.5">
                                    <span class="text-[10px] text-slate-400 font-bold flex items-center gap-1">
                                        <span>+ Preset cepat:</span>
                                    </span>
                                    <button type="button" 
                                            @click="appendPerk(ticket, 'Free Snack & Minuman')"
                                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-orange-300 hover:bg-orange-50 hover:text-[#FF4F17] text-slate-600 text-[10px] font-semibold transition cursor-pointer">
                                        + Snack & Minuman
                                    </button>
                                    <button type="button" 
                                            @click="appendPerk(ticket, 'Sertifikat Eksklusif')"
                                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-orange-300 hover:bg-orange-50 hover:text-[#FF4F17] text-slate-600 text-[10px] font-semibold transition cursor-pointer">
                                        + Sertifikat
                                    </button>
                                    <button type="button" 
                                            @click="appendPerk(ticket, 'Akses VIP Lounge')"
                                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-orange-300 hover:bg-orange-50 hover:text-[#FF4F17] text-slate-600 text-[10px] font-semibold transition cursor-pointer">
                                        + Akses VIP Lounge
                                    </button>
                                    <button type="button" 
                                            @click="appendPerk(ticket, 'Kursi Baris Depan')"
                                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-orange-300 hover:bg-orange-50 hover:text-[#FF4F17] text-slate-600 text-[10px] font-semibold transition cursor-pointer">
                                        + Baris Depan
                                    </button>
                                    <button type="button" 
                                            @click="appendPerk(ticket, 'Merchandise & Goodie Bag')"
                                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-orange-300 hover:bg-orange-50 hover:text-[#FF4F17] text-slate-600 text-[10px] font-semibold transition cursor-pointer">
                                        + Goodie Bag
                                    </button>
                                    <button type="button" 
                                            @click="appendPerk(ticket, 'Sesi Meet & Greet')"
                                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-orange-300 hover:bg-orange-50 hover:text-[#FF4F17] text-slate-600 text-[10px] font-semibold transition cursor-pointer">
                                        + Meet & Greet
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Action Buttons for Adding Tiers -->
            <div x-show="ticketMode === 'multiple'" class="pt-2 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100">
                <button type="button" 
                        @click="addTicket()" 
                        class="px-4 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#FF4F17] text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Tambah Jenis Tiket Kustom</span>
                </button>

                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] text-slate-400 font-semibold">Preset Cepat:</span>
                    <button type="button" @click="addTicket('vip')" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-600 text-xs font-bold transition cursor-pointer">
                        + Tiket VIP / Premium
                    </button>
                    <button type="button" @click="addTicket('early_bird')" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-700 text-slate-600 text-xs font-bold transition cursor-pointer">
                        + Early Bird
                    </button>
                    <button type="button" @click="addTicket('presale')" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-600 text-xs font-bold transition cursor-pointer">
                        + Presale
                    </button>
                </div>
            </div>
        </div>

        <!-- Card 3: Rundown / Susunan Sesi Acara -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Rundown & Jadwal Sesi Acara</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Susun jadwal acara agar langsung muncul pada detail event yang dilihat peserta.</p>
                </div>
                <button type="button" 
                        @click="addRundown()" 
                        class="px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Sesi</span>
                </button>
            </div>

            <div class="space-y-4">
                <template x-for="(rundown, idx) in rundowns" :key="idx">
                    <div class="p-4 sm:p-5 rounded-2xl border border-slate-200/80 bg-slate-50/60 space-y-3 relative group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-lg border border-indigo-100" x-text="'Sesi ' + (idx + 1)"></span>
                            <button type="button" 
                                    @click="removeRundown(idx)" 
                                    x-show="rundowns.length > 1"
                                    class="text-rose-500 hover:text-rose-700 p-1 rounded-lg hover:bg-rose-50 transition text-xs font-semibold inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Hapus Sesi</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                            <div class="sm:col-span-6 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-700">Nama / Judul Sesi <span class="text-rose-500">*</span></label>
                                <input type="text" 
                                       :name="'rundowns[' + idx + '][title]'" 
                                       x-model="rundown.title" 
                                       placeholder="Contoh: Registrasi & Welcome Coffee" 
                                       class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-700">Waktu Mulai <span class="text-rose-500">*</span></label>
                                <input type="time" 
                                       :name="'rundowns[' + idx + '][start_time]'" 
                                       x-model="rundown.start_time" 
                                       class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-700">Waktu Selesai <span class="text-rose-500">*</span></label>
                                <input type="time" 
                                       :name="'rundowns[' + idx + '][end_time]'" 
                                       x-model="rundown.end_time" 
                                       class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                            <div class="sm:col-span-5 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-700">Lokasi / Ruangan (Opsional)</label>
                                <input type="text" 
                                       :name="'rundowns[' + idx + '][location]'" 
                                       x-model="rundown.location" 
                                       placeholder="Contoh: Main Stage / Room 201" 
                                       class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div class="sm:col-span-7 space-y-1">
                                <label class="block text-[11px] font-bold text-slate-700">Deskripsi Singkat Sesi (Opsional)</label>
                                <input type="text" 
                                       :name="'rundowns[' + idx + '][description]'" 
                                       x-model="rundown.description" 
                                       placeholder="Contoh: Pembagian goodie bag dan sambutan pembuka" 
                                       class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Card 3: Gambar Banner & Status Publikasi -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Media Banner & Publikasi</h2>

            <!-- Banner Upload -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    Foto Banner Event
                </label>
                
                <label for="bannerInput" 
                       class="block border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-2xl p-6 sm:p-8 text-center cursor-pointer transition bg-slate-50/70 hover:bg-indigo-50/20 group"
                       @dragover.prevent="$el.classList.add('border-indigo-600', 'bg-indigo-50/40')"
                       @dragleave.prevent="$el.classList.remove('border-indigo-600', 'bg-indigo-50/40')"
                       @drop.prevent="$el.classList.remove('border-indigo-600', 'bg-indigo-50/40'); const file = $event.dataTransfer.files[0]; if (file && file.type.startsWith('image/')) { $refs.bannerInput.files = $event.dataTransfer.files; const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }">
                    
                    <div x-show="!imagePreview" class="space-y-3">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-105 transition-transform shadow-xs">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs sm:text-sm font-bold text-slate-800 block">Klik untuk memilih gambar atau seret & lepas ke sini</span>
                            <span class="text-[11px] text-slate-400 block mt-1">Format yang didukung: JPG, PNG, WEBP (Maksimal 4 MB)</span>
                        </div>
                    </div>

                    <div x-show="imagePreview" x-cloak class="space-y-3">
                        <img :src="imagePreview" alt="Preview Banner" class="max-h-56 rounded-xl mx-auto object-cover shadow-sm border border-slate-200">
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-3 py-1.5 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Ganti Gambar Banner</span>
                        </div>
                    </div>

                    <input type="file" 
                           id="bannerInput"
                           name="image" 
                           x-ref="bannerInput" 
                           accept="image/*" 
                           class="hidden" 
                           @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }">
                </label>
            </div>

            <!-- Buku Panduan Peserta (Guidebook PDF) -->
            <div class="space-y-2 pt-2 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <label class="block text-xs font-bold text-slate-800">
                            Buku Panduan Peserta (Guidebook PDF)
                        </label>
                        <p class="text-[11px] text-slate-500">Opsional: Lampirkan guidebook, booklet jadwal, atau juknis acara untuk diunduh oleh peserta.</p>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Maks. 15 MB</span>
                </div>

                <div class="relative">
                    <label for="guidebookInput" 
                           class="block border-2 border-dashed border-slate-300 hover:border-[#FF4F17] rounded-2xl p-5 text-center cursor-pointer transition bg-slate-50/70 hover:bg-[#FFEAE3]/30 group"
                           @dragover.prevent="$el.classList.add('border-[#FF4F17]', 'bg-[#FFEAE3]/40')"
                           @dragleave.prevent="$el.classList.remove('border-[#FF4F17]', 'bg-[#FFEAE3]/40')"
                           @drop.prevent="$el.classList.remove('border-[#FF4F17]', 'bg-[#FFEAE3]/40'); const file = $event.dataTransfer.files[0]; if (file && file.type === 'application/pdf') { $refs.guidebookInput.files = $event.dataTransfer.files; pdfFileName = file.name; pdfFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB'; }">
                        
                        <div x-show="!pdfFileName" class="space-y-2">
                            <div class="w-11 h-11 mx-auto rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center group-hover:scale-105 transition-transform shadow-2xs">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 13h6m-6 4h4"/>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs sm:text-sm font-bold text-slate-800 block">Klik untuk memilih file PDF atau seret & lepas ke sini</span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">Format file khusus .PDF (Maksimal 15 MB)</span>
                            </div>
                        </div>

                        <div x-show="pdfFileName" x-cloak class="flex items-center justify-between bg-white border border-[#E2E8F0] rounded-xl p-3 shadow-2xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 font-bold text-xs">
                                    PDF
                                </div>
                                <div class="text-left min-w-0">
                                    <p class="text-xs sm:text-sm font-bold text-[#141414] truncate" x-text="pdfFileName"></p>
                                    <p class="text-[11px] text-slate-400" x-text="pdfFileSize"></p>
                                </div>
                            </div>
                            <button type="button" 
                                    @click.stop="removePdf()" 
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" 
                                    title="Hapus file PDF">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <input type="file" 
                               id="guidebookInput"
                               name="guidebook" 
                               x-ref="guidebookInput" 
                               accept=".pdf,application/pdf" 
                               class="hidden" 
                               @change="handlePdf($event)">
                    </label>
                </div>
            </div>

            <!-- Status Publikasi -->
            <div class="space-y-2 pt-2">
                <label class="block text-xs font-bold text-slate-800">
                    Status Awal Event
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition"
                           :class="statusChoice === 'published' ? 'border-indigo-600 bg-indigo-50/40 text-indigo-900' : 'border-slate-200 text-slate-600'">
                        <input type="radio" name="status" value="published" x-model="statusChoice" class="text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <span class="text-xs font-bold block">Published (Langsung Terbit)</span>
                            <span class="text-[11px] text-slate-500 block">Event langsung dapat dilihat dan didaftar peserta.</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition"
                           :class="statusChoice === 'draft' ? 'border-indigo-600 bg-indigo-50/40 text-indigo-900' : 'border-slate-200 text-slate-600'">
                        <input type="radio" name="status" value="draft" x-model="statusChoice" class="text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <span class="text-xs font-bold block">Draft (Simpan Sementara)</span>
                            <span class="text-[11px] text-slate-500 block">Hanya Anda yang dapat melihat event ini.</span>
                        </div>
                    </label>
                </div>
            </div>

        </div>

        <!-- Card 4: E-Sertifikat Peserta (Webinar / Seminar / Event Kampus) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div class="space-y-1">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span>🎓</span>
                        <span>E-Sertifikat Peserta (Webinar / Event Kampus)</span>
                    </h2>
                    <p class="text-xs text-slate-500">
                        Aktifkan jika event ini menyediakan sertifikat (misal: webinar, seminar, workshop kampus). Jika event konser/hiburan, cukup nonaktifkan (peserta hanya mengisi feedback saja).
                    </p>
                </div>

                <!-- Toggle Button -->
                <div class="flex items-center gap-3 flex-shrink-0">
                    <input type="hidden" name="has_certificate" :value="hasCertificate ? 1 : 0">
                    <button type="button"
                            @click="hasCertificate = !hasCertificate"
                            :class="hasCertificate ? 'bg-[#FF4F17] text-white border-[#FF4F17]' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200'"
                            class="px-4 py-2.5 rounded-xl border text-xs font-extrabold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                        <span class="w-2.5 h-2.5 rounded-full" :class="hasCertificate ? 'bg-white' : 'bg-slate-400'"></span>
                        <span x-text="hasCertificate ? '✓ Sertifikat Aktif' : '+ Buat Sertifikat Peserta'"></span>
                    </button>
                </div>
            </div>

            <!-- Template Picker (Shown when hasCertificate is true) -->
            <div x-show="hasCertificate" x-cloak class="space-y-4">
                <div class="p-3.5 rounded-2xl bg-indigo-50/70 border border-indigo-200/80 text-xs text-indigo-900 flex items-start gap-2.5">
                    <span class="text-base flex-shrink-0">ℹ️</span>
                    <p class="leading-relaxed">
                        <strong>Syarat Klaim Sertifikat:</strong> Setelah event selesai, peserta <strong>wajib mengisi Feedback & Rating</strong> terlebih dahulu sebelum tombol unduh E-Sertifikat terbuka.
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-800">Pilih Template Desain E-Sertifikat:</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Template 1: Classic Campus -->
                        <label class="rounded-2xl border-2 p-4 cursor-pointer transition space-y-2.5 relative"
                               :class="certificateTemplate === 'classic_campus' ? 'border-[#FF4F17] bg-orange-50/40 ring-2 ring-[#FF4F17]/20' : 'border-slate-200 hover:border-slate-300 bg-white'">
                            <input type="radio" name="certificate_template" value="classic_campus" x-model="certificateTemplate" class="sr-only">
                            <div class="h-20 rounded-xl bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 border-2 border-amber-400 p-2.5 flex flex-col items-center justify-center text-center">
                                <span class="text-[8px] tracking-widest text-amber-300 font-bold uppercase">SERTIFIKAT KAMPUS</span>
                                <span class="text-[11px] font-serif font-bold text-white mt-0.5">Akademik Formal</span>
                                <div class="w-10 h-0.5 bg-amber-400 mt-1"></div>
                            </div>
                            <div>
                                <span class="text-xs font-extrabold text-slate-900 block">Akademik / Event Kampus</span>
                                <span class="text-[11px] text-slate-500 block leading-snug mt-0.5">Nuansa navy & bingkai emas resmi untuk seminar/kuliah umum.</span>
                            </div>
                        </label>

                        <!-- Template 2: Modern Webinar -->
                        <label class="rounded-2xl border-2 p-4 cursor-pointer transition space-y-2.5 relative"
                               :class="certificateTemplate === 'modern_webinar' ? 'border-[#FF4F17] bg-orange-50/40 ring-2 ring-[#FF4F17]/20' : 'border-slate-200 hover:border-slate-300 bg-white'">
                            <input type="radio" name="certificate_template" value="modern_webinar" x-model="certificateTemplate" class="sr-only">
                            <div class="h-20 rounded-xl bg-gradient-to-br from-white to-orange-50 border-2 border-[#FF4F17] p-2.5 flex flex-col items-center justify-center text-center">
                                <span class="text-[8px] tracking-widest text-[#FF4F17] font-extrabold uppercase">CERTIFICATE OF COMPLETION</span>
                                <span class="text-[11px] font-black text-slate-900 mt-0.5">Modern Webinar</span>
                                <div class="w-10 h-0.5 bg-[#FF4F17] mt-1"></div>
                            </div>
                            <div>
                                <span class="text-xs font-extrabold text-slate-900 block">Modern Webinar & Tech</span>
                                <span class="text-[11px] text-slate-500 block leading-snug mt-0.5">Desain bersih minimalis dengan aksen oranye modern.</span>
                            </div>
                        </label>

                        <!-- Template 3: Elegant Gold -->
                        <label class="rounded-2xl border-2 p-4 cursor-pointer transition space-y-2.5 relative"
                               :class="certificateTemplate === 'elegant_gold' ? 'border-[#FF4F17] bg-orange-50/40 ring-2 ring-[#FF4F17]/20' : 'border-slate-200 hover:border-slate-300 bg-white'">
                            <input type="radio" name="certificate_template" value="elegant_gold" x-model="certificateTemplate" class="sr-only">
                            <div class="h-20 rounded-xl bg-gradient-to-br from-amber-50 via-yellow-50 to-amber-100 border-2 border-amber-500 p-2.5 flex flex-col items-center justify-center text-center">
                                <span class="text-[8px] tracking-widest text-amber-700 font-bold uppercase">AWARD & APPRECIATION</span>
                                <span class="text-[11px] font-serif font-bold text-amber-950 mt-0.5">Eksekutif Gold</span>
                                <div class="w-10 h-0.5 bg-amber-600 mt-1"></div>
                            </div>
                            <div>
                                <span class="text-xs font-extrabold text-slate-900 block">Eksekutif Gold</span>
                                <span class="text-[11px] text-slate-500 block leading-snug mt-0.5">Bingkai ganda elegan bernuansa emas untuk penghargaan resmi.</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Submission Buttons -->
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" 
                    class="px-6 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                Simpan & Buat Event
            </button>
            <a href="{{ route('organizer.events.index') }}" 
               class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold shadow-2xs transition">
                Batal
            </a>
        </div>

    </form>

</div>
@endsection
