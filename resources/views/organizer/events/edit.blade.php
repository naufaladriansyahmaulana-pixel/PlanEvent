@extends('layouts.organizer')

@section('title', 'Edit Event - ' . $event->name)
@section('breadcrumb', 'Edit Event')

@php
    $ticketsData = $event->tickets->map(function ($t) {
        return [
            'id' => $t->id,
            'name' => $t->name,
            'price' => (float) $t->price,
            'original_price' => (float) $t->price,
            'quota' => $t->quota,
            'description' => $t->description ?? '',
            'sold_count' => $t->soldCount(),
            'can_delete' => $t->canDelete(),
        ];
    })->values();
@endphp

@section('content')
<div class="max-w-4xl mx-auto space-y-6" 
     x-data="{ 
        imagePreview: null, 
        pdfFileName: null,
        pdfFileSize: null,
        removeGuidebook: false,
        statusChoice: '{{ old('status', $event->status) }}',
        hasCertificate: {{ old('has_certificate', $event->has_certificate) ? 'true' : 'false' }},
        certificateTemplate: '{{ old('certificate_template', $event->certificate_template ?? 'classic_campus') }}',
        tickets: {{ Js::from($ticketsData) }},
        addTicket(preset = null) {
            if (preset === 'vip') {
                this.tickets.push({ id: null, name: 'Tiket VIP / Premium', price: 100000, original_price: 100000, quota: 50, description: 'Akses area VIP baris depan, merchandise & snack.', sold_count: 0, can_delete: true });
            } else if (preset === 'early_bird') {
                this.tickets.push({ id: null, name: 'Tiket Early Bird', price: 25000, original_price: 25000, quota: 100, description: 'Promo harga spesial kuota terbatas untuk pembeli awal.', sold_count: 0, can_delete: true });
            } else if (preset === 'presale') {
                this.tickets.push({ id: null, name: 'Presale Tiket', price: 35000, original_price: 35000, quota: 100, description: 'Harga presale sebelum tiket reguler dibuka.', sold_count: 0, can_delete: true });
            } else {
                this.tickets.push({ id: null, name: '', price: 0, original_price: 0, quota: '', description: '', sold_count: 0, can_delete: true });
            }
        },
        removeTicket(index) {
            if (this.tickets[index].sold_count > 0) {
                alert('Jenis tiket ini sudah memiliki tiket terjual (' + this.tickets[index].sold_count + ' tiket) sehingga tidak dapat dihapus.');
                return;
            }
            if (this.tickets.length > 1) {
                this.tickets.splice(index, 1);
            } else {
                alert('Event harus memiliki minimal 1 jenis tiket.');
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
        init() {
            if (!this.tickets || this.tickets.length === 0) {
                this.tickets = [{
                    id: null,
                    name: 'Tiket Masuk (Reguler)',
                    price: {{ (float)($event->price ?? 0) }},
                    original_price: {{ (float)($event->price ?? 0) }},
                    quota: {{ $event->quota ? $event->quota : "''" }},
                    description: 'Akses penuh seluruh sesi acara.',
                    sold_count: 0,
                    can_delete: true
                }];
            }
        },
        handlePdf(e) {
            const file = e.target.files[0];
            if (file) {
                this.pdfFileName = file.name;
                this.pdfFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                this.removeGuidebook = false;
            } else {
                this.pdfFileName = null;
                this.pdfFileSize = null;
            }
        },
        removeNewPdf() {
            if (this.$refs.guidebookInput) {
                this.$refs.guidebookInput.value = '';
            }
            this.pdfFileName = null;
            this.pdfFileSize = null;
        }
     }">

    <!-- Top Navigation Link -->
    <div>
        <a href="{{ route('organizer.events.show', $event->id) }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Kembali ke Detail Event</span>
        </a>
    </div>

    <!-- Page Title & Subtitle -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Edit Informasi Event</h1>
        <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Perbarui jadwal, venue, harga tiket atau deskripsi event.</p>
    </div>

    <!-- Event Edit Form -->
    <form action="{{ route('organizer.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Card 1: Informasi Pokok -->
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
                       value="{{ old('name', $event->name) }}" 
                       required 
                       class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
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
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>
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
                           value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d') : '') }}" 
                           required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>

                <div class="space-y-1.5">
                    <label for="start_time" class="block text-xs font-bold text-slate-800">
                        Waktu Mulai <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" 
                           id="start_time" 
                           name="start_time" 
                           value="{{ old('start_time', $event->start_time ? date('H:i', strtotime($event->start_time)) : '') }}" 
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
                           value="{{ old('end_time', $event->end_time ? date('H:i', strtotime($event->end_time)) : '') }}" 
                           required 
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>

            <!-- Lokasi -->
            <div class="space-y-1.5">
                <label for="location" class="block text-xs font-bold text-slate-800">
                    Lokasi / Venue <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="location" 
                       name="location" 
                       value="{{ old('location', $event->location) }}" 
                       required 
                       class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none transition">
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
                          class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-900 text-sm font-normal leading-relaxed focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none">{{ old('description', $event->description) }}</textarea>
            </div>
        </div>

        <!-- Card 2: Banner & Status -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Media Banner & Status</h2>

            <!-- Existing Banner & Upload -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-800">
                    Foto Banner Event
                </label>
                
                @if ($event->image)
                    <div class="mb-3">
                        <span class="text-[11px] text-slate-400 block mb-1">Banner saat ini:</span>
                        <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->name }}" class="h-36 rounded-xl object-cover shadow-xs border border-slate-200">
                    </div>
                @endif

                <label for="bannerInput" 
                       class="block border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-2xl p-6 sm:p-8 text-center cursor-pointer transition bg-slate-50/70 hover:bg-indigo-50/20 group"
                       @dragover.prevent="$el.classList.add('border-indigo-600', 'bg-indigo-50/40')"
                       @dragleave.prevent="$el.classList.remove('border-indigo-600', 'bg-indigo-50/40')"
                       @drop.prevent="$el.classList.remove('border-indigo-600', 'bg-indigo-50/40'); const file = $event.dataTransfer.files[0]; if (file && file.type.startsWith('image/')) { $refs.bannerInput.files = $event.dataTransfer.files; const reader = new FileReader(); reader.onload = (e) => { imagePreview = e.target.result; }; reader.readAsDataURL(file); }">
                    
                    <div x-show="!imagePreview" class="space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-105 transition-transform shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-xs sm:text-sm font-bold text-slate-800 block">Klik untuk mengunggah banner baru (Opsional)</span>
                            <span class="text-[11px] text-slate-400 block mt-1">Format: JPG, PNG, WEBP (Maksimal 4 MB)</span>
                        </div>
                    </div>

                    <div x-show="imagePreview" x-cloak class="space-y-3">
                        <img :src="imagePreview" alt="Preview Baru" class="max-h-48 rounded-xl mx-auto object-cover shadow-sm border border-slate-200">
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-3 py-1.5 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Ganti Pilihan Banner</span>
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
                        <p class="text-[11px] text-slate-500">Opsional: Lampirkan guidebook atau juknis acara untuk diunduh oleh peserta.</p>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Maks. 15 MB</span>
                </div>

                @if ($event->hasGuidebook())
                    <div x-show="!removeGuidebook" class="flex items-center justify-between p-3.5 rounded-xl border border-emerald-200 bg-emerald-50/60 mb-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                PDF
                            </div>
                            <div class="min-w-0 text-left">
                                <span class="text-xs font-bold text-emerald-950 block truncate">File Panduan Aktif</span>
                                <span class="text-[11px] text-emerald-700 block truncate">{{ basename($event->guidebook_path) }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="{{ $event->guidebook_url }}" 
                               target="_blank" 
                               class="px-3 py-1.5 rounded-lg bg-white border border-emerald-300 text-emerald-800 text-xs font-bold hover:bg-emerald-100 transition inline-flex items-center gap-1 shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Lihat PDF</span>
                            </a>
                            <button type="button" 
                                    @click="removeGuidebook = true; removeNewPdf()" 
                                    class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-bold hover:bg-rose-100 transition inline-flex items-center gap-1"
                                    title="Hapus buku panduan ini">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>

                    <!-- Hidden input if organizer removed existing guidebook -->
                    <input type="hidden" name="remove_guidebook" :value="removeGuidebook ? '1' : '0'">

                    <div x-show="removeGuidebook" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between mb-2">
                        <span>Buku panduan lama akan dihapus setelah Anda menyimpan perubahan.</span>
                        <button type="button" @click="removeGuidebook = false" class="text-xs font-bold text-amber-700 hover:underline">Batalkan</button>
                    </div>
                @endif

                <div class="relative">
                    <label for="guidebookInput" 
                           class="block border-2 border-dashed border-slate-300 hover:border-[#FF4F17] rounded-2xl p-5 text-center cursor-pointer transition bg-slate-50/70 hover:bg-[#FFEAE3]/30 group"
                           @dragover.prevent="$el.classList.add('border-[#FF4F17]', 'bg-[#FFEAE3]/40')"
                           @dragleave.prevent="$el.classList.remove('border-[#FF4F17]', 'bg-[#FFEAE3]/40')"
                           @drop.prevent="$el.classList.remove('border-[#FF4F17]', 'bg-[#FFEAE3]/40'); const file = $event.dataTransfer.files[0]; if (file && file.type === 'application/pdf') { $refs.guidebookInput.files = $event.dataTransfer.files; pdfFileName = file.name; pdfFileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB'; removeGuidebook = false; }">
                        
                        <div x-show="!pdfFileName" class="space-y-2">
                            <div class="w-10 h-10 mx-auto rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center group-hover:scale-105 transition-transform shadow-2xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 13h6m-6 4h4"/>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs sm:text-sm font-bold text-slate-800 block">
                                    {{ $event->hasGuidebook() ? 'Klik untuk mengganti dengan file PDF baru' : 'Klik untuk memilih file PDF atau seret & lepas ke sini' }}
                                </span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">Format file khusus .PDF (Maksimal 15 MB)</span>
                            </div>
                        </div>

                        <div x-show="pdfFileName" x-cloak class="flex items-center justify-between bg-white border border-[#E2E8F0] rounded-xl p-3 shadow-2xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 font-bold text-xs">
                                    PDF
                                </div>
                                <div class="text-left min-w-0">
                                    <p class="text-xs sm:text-sm font-bold text-[#141414] truncate" x-text="pdfFileName"></p>
                                    <p class="text-[11px] text-slate-400" x-text="pdfFileSize"></p>
                                </div>
                            </div>
                            <button type="button" 
                                    @click.stop="removeNewPdf()" 
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" 
                                    title="Batalkan file PDF baru">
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

            <!-- Status Choice -->
            <div class="space-y-2 pt-2">
                <label class="block text-xs font-bold text-slate-800 flex items-center justify-between">
                    <span>Status Event</span>
                    @if ($event->status === 'pending_review')
                        <span class="text-[11px] font-bold text-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">
                            ⏳ Sedang Ditinjau Admin
                        </span>
                    @endif
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @php
                        $statusOptions = ['draft' => 'Draft'];
                        if ($event->status === 'pending_review') {
                            $statusOptions['pending_review'] = 'Pending Review';
                        }
                        if ($event->verified_by || $event->status === 'published') {
                            $statusOptions['published'] = 'Published';
                        }
                        $statusOptions['completed'] = 'Completed';
                        $statusOptions['cancelled'] = 'Cancelled';
                    @endphp
                    @foreach ($statusOptions as $val => $lbl)
                        <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer text-xs font-bold transition"
                               :class="statusChoice === '{{ $val }}' ? 'border-[#FF4F17] bg-[#FFEAE3]/50 text-[#FF4F17]' : 'border-slate-200 text-slate-600'">
                            <input type="radio" name="status" value="{{ $val }}" x-model="statusChoice" class="text-[#FF4F17] focus:ring-[#FF4F17]">
                            <span>{{ $lbl }}</span>
                        </label>
                    @endforeach
                </div>
                @if ($event->status === 'pending_review')
                    <p class="text-[11px] text-amber-700 bg-amber-50 p-3 rounded-xl border border-amber-200">
                        ℹ️ Event ini sedang dalam proses peninjauan verifikator admin. Status tetap <strong>Pending Review</strong> saat Anda mengedit informasi event.
                    </p>
                @endif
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
                    <p class="text-xs text-slate-500 mt-0.5">Kelola tipe tiket, sesuaikan kuota, dan lakukan koreksi harga jika ada kesalahan.</p>
                </div>

                <div class="flex items-center gap-2">
                    @if ($event->isPublished())
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Event Published</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold">
                            {{ ucfirst($event->status) }}
                        </span>
                    @endif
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
                    <li><strong class="font-bold">Koreksi Kesalahan Harga:</strong> Jika ada kesalahan penetapan harga setelah event terbit, Anda tetap dapat mengubah harga tiket. Harga baru otomatis berlaku untuk calon pembeli berikutnya. Transaksi peserta yang telah lunas sebelumnya tidak berubah.</li>
                    <li><strong class="font-bold">Proteksi Tiket Terjual:</strong> Jenis tiket yang sudah memiliki penjualan tidak dapat dihapus, dan kuotanya tidak boleh diperkecil melebihi jumlah tiket yang sudah terjual.</li>
                </ul>
            </div>

            <!-- List of Ticket Tiers -->
            <div class="space-y-4">
                <template x-for="(ticket, idx) in tickets" :key="idx">
                    <div class="p-4 sm:p-5 rounded-2xl border border-slate-200/90 bg-slate-50/70 hover:bg-slate-50 transition space-y-3.5 relative group">
                        
                        <!-- Hidden ticket id if existing -->
                        <input type="hidden" :name="'tickets[' + idx + '][id]'" :value="ticket.id">

                        <!-- Header Bar of Ticket Tier -->
                        <div class="flex items-center justify-between gap-2 border-b border-slate-200/60 pb-2.5">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="w-6 h-6 rounded-lg bg-[#FF4F17]/10 text-[#FF4F17] flex items-center justify-center font-black text-xs" x-text="idx + 1"></span>
                                <span class="text-xs font-bold text-slate-800" x-text="ticket.name ? ticket.name : ('Jenis Tiket #' + (idx + 1))"></span>
                                
                                <template x-if="ticket.sold_count > 0">
                                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-extrabold text-[10px] border border-blue-200 flex items-center gap-1">
                                        <span>🔒</span>
                                        <span x-text="ticket.sold_count + ' Tiket Terjual'"></span>
                                    </span>
                                </template>
                                <template x-if="ticket.sold_count === 0 && ticket.id">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-200 text-slate-700 font-semibold text-[10px]">Belum ada penjualan</span>
                                </template>
                                <template x-if="!ticket.id">
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">Baru</span>
                                </template>
                            </div>

                            <div>
                                <template x-if="ticket.can_delete">
                                    <button type="button" 
                                            @click="removeTicket(idx)" 
                                            class="text-xs font-semibold text-rose-500 hover:text-rose-700 hover:bg-rose-50 px-2.5 py-1 rounded-lg transition inline-flex items-center gap-1 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </template>
                                <template x-if="!ticket.can_delete">
                                    <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 border border-slate-200 px-2 py-1 rounded-lg cursor-not-allowed inline-flex items-center gap-1" title="Tidak dapat dihapus karena sudah ada peserta yang terdaftar">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m11-4V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"/></svg>
                                        <span>Terkunci (Ada Peserta)</span>
                                    </span>
                                </template>
                            </div>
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
                                           :min="ticket.sold_count > 0 ? ticket.sold_count : 1"
                                           placeholder="Tak Terbatas"
                                           class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-slate-900 text-xs font-semibold focus:ring-2 focus:ring-[#FF4F17] outline-none transition placeholder-slate-400">
                                    <template x-if="ticket.sold_count > 0">
                                        <span class="text-[10px] text-blue-600 font-semibold block">
                                            Min: <strong x-text="ticket.sold_count"></strong> kursi (tiket terjual)
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <!-- Real-time Warning if Price was Modified for a Sold Ticket -->
                            <div x-show="ticket.id && ticket.sold_count > 0 && ticket.price != ticket.original_price">
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1">
                                    <div class="flex items-center gap-1.5 font-bold">
                                        <span>⚠️ Perhatian Koreksi Harga:</span>
                                    </div>
                                    <p class="text-[11px] font-medium text-amber-800 leading-relaxed">
                                        Harga jenis tiket ini sedang diubah dari <strong>Rp <span x-text="Number(ticket.original_price).toLocaleString('id-ID')"></span></strong> menjadi <strong>Rp <span x-text="Number(ticket.price).toLocaleString('id-ID')"></span></strong>.
                                        Harga baru akan otomatis berlaku untuk <em>calon pembeli berikutnya</em>. Transaksi <span x-text="ticket.sold_count"></span> peserta yang sudah lunas tidak akan terpengaruh.
                                    </p>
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
            <div class="pt-2 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100">
                <button type="button" 
                        @click="addTicket()" 
                        class="px-4 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#FF4F17] text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Tambah Jenis Tiket Baru</span>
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

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <div class="flex items-center gap-3">
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98]">
                    Simpan Perubahan
                </button>
                <a href="{{ route('organizer.events.show', $event->id) }}" 
                   class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold shadow-2xs transition">
                    Batal
                </a>
            </div>

            <!-- Delete Event Button -->
            <button type="button" 
                    onclick="if(confirm('PENTING: Apakah Anda benar-benar yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Semua data jadwal, tugas, tiket, dan anggaran akan dihapus secara permanen.')) { document.getElementById('delete-event-form').submit(); }"
                    class="px-5 py-3 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 text-xs sm:text-sm font-bold shadow-2xs transition flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                <span>Hapus Event</span>
            </button>
        </div>

    </form>

    <!-- Separate Delete Event Form -->
    <form id="delete-event-form" action="{{ route('organizer.events.destroy', $event->id) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Zona Bahaya: Hapus Event Card -->
    <div class="bg-rose-50/50 rounded-3xl border border-rose-200 p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mt-8">
        <div class="space-y-1">
            <h4 class="text-sm font-bold text-rose-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Zona Bahaya: Hapus Event</span>
            </h4>
            <p class="text-xs text-rose-700 leading-relaxed">
                Tindakan menghapus event ini tidak dapat dibatalkan. Seluruh data jadwal, rundown, tugas tim, tiket peserta, dan keuangan event akan dihapus permanen.
            </p>
        </div>
        <button type="button" 
                onclick="if(confirm('PENTING: Apakah Anda benar-benar yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Semua data jadwal, tugas, tiket, dan anggaran akan dihapus secara permanen.')) { document.getElementById('delete-event-form').submit(); }"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs flex items-center justify-center gap-2 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            <span>Hapus Event Ini</span>
        </button>
    </div>

</div>
@endsection
