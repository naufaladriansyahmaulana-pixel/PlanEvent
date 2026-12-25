@extends('layouts.participant')

@section('title', 'Registration - ' . $event->name)
@section('breadcrumb', 'Registration')

@php
    $ticketsData = $event->tickets->map(function ($t) {
        return [
            'id' => $t->id,
            'name' => $t->name,
            'price' => (float) $t->price,
            'quota' => $t->quota,
            'is_sold_out' => $t->isSoldOut(),
            'remaining' => $t->remainingQuota(),
            'description' => $t->description ?? '',
        ];
    })->values();
@endphp

@section('content')
<div class="space-y-8 max-w-6xl mx-auto" x-data="{
    loading: false,
    errorMessage: '',
    phone: '{{ old('phone', $user->phone ?? '') }}',
    terms: true,
    tickets: {{ Js::from($ticketsData) }},
    selectedTicketId: {{ (int) request()->query('ticket_id', $event->tickets->first()?->id ?? 0) }},
    get currentTicket() {
        let t = this.tickets.find(item => item.id == this.selectedTicketId);
        if (t) return t;
        return this.tickets[0] || { id: 0, name: 'Tiket Masuk', price: {{ (float)$event->price }}, is_sold_out: false, remaining: null, description: '' };
    },
    selectTicket(id) {
        let t = this.tickets.find(item => item.id == id);
        if (t && t.is_sold_out) return;
        this.selectedTicketId = id;
    },
    submitCheckout() {
        if (!this.terms) {
            this.errorMessage = 'Anda harus menyetujui Syarat dan Ketentuan terlebih dahulu.';
            return;
        }

        this.loading = true;
        this.errorMessage = '';

        fetch('{{ route('participant.event-register.post', $event->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                ticket_id: this.selectedTicketId,
                phone: this.phone,
                terms: this.terms ? 'on' : ''
            })
        })
        .then(res => res.json())
        .then(data => {
            this.loading = false;
            if (!data.success) {
                this.errorMessage = data.message || 'Gagal memproses pendaftaran event.';
                return;
            }

            // Free Event Direct Redirect
            if (data.is_free && data.redirect_url) {
                window.location.href = data.redirect_url;
                return;
            }

            // Paid Event Simulation fallback
            if (data.simulated || !window.snap) {
                window.location.href = data.finish_url || ('{{ route('participant.event-ticket.finish') }}?order_id=' + data.order_id);
                return;
            }

            // Real Midtrans Snap Modal
            window.snap.pay(data.token, {
                onSuccess: function(result) {
                    window.location.href = data.finish_url || ('{{ route('participant.event-ticket.finish') }}?order_id=' + data.order_id);
                },
                onPending: function(result) {
                    window.location.href = data.finish_url || ('{{ route('participant.event-ticket.finish') }}?order_id=' + data.order_id);
                },
                onError: function(result) {
                    alert('Pembayaran gagal atau dibatalkan.');
                },
                onClose: function() {
                    // Participant closed modal without completing payment
                }
            });
        })
        .catch(err => {
            this.loading = false;
            this.errorMessage = 'Terjadi kendala saat menghubungi server.';
            console.error(err);
        });
    },
    submitSimulatedPayment() {
        if (!this.terms) {
            this.errorMessage = 'Anda harus menyetujui Syarat dan Ketentuan terlebih dahulu.';
            return;
        }

        this.loading = true;
        this.errorMessage = '';

        fetch('{{ route('participant.event-ticket.simulate', $event->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                ticket_id: this.selectedTicketId,
                phone: this.phone,
                terms: 'on'
            })
        })
        .then(res => res.json())
        .then(data => {
            this.loading = false;
            if (data.success && data.redirect_url) {
                window.location.href = data.redirect_url;
            } else {
                this.errorMessage = data.message || 'Gagal memproses simulasi pembayaran.';
            }
        })
        .catch(err => {
            this.loading = false;
            this.errorMessage = 'Terjadi kendala saat memproses simulasi pembayaran.';
            console.error(err);
        });
    }
}">
    
    <!-- Navigation Back Link -->
    <a href="{{ route('participant.event-detail', $event->id) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Back to {{ $event->name }}</span>
    </a>

    <!-- Page Heading -->
    <div class="space-y-1">
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
            You're one step away
        </h1>
        <p class="text-slate-500 text-sm font-medium">
            Complete your registration for {{ $event->name }}.
        </p>
    </div>

    <!-- Step Progress Indicator -->
    <div class="flex items-center gap-4 text-xs font-bold border-b border-slate-200/80 pb-4">
        <div class="flex items-center gap-2 text-orange-600">
            <span class="w-5 h-5 rounded-full bg-orange-600 text-white flex items-center justify-center text-[10px]">1</span>
            <span>Attendee & payment</span>
        </div>
        <span class="text-slate-300">></span>
        <div class="flex items-center gap-2 text-slate-400">
            <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px]">2</span>
            <span>Confirmation & ticket</span>
        </div>
    </div>

    <!-- Errors Display -->
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium space-y-1">
            @foreach ($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $error }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Form & Summary Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Registration Form -->
        <div class="lg:col-span-7 space-y-6">
            <form action="{{ route('participant.event-register.post', $event->id) }}" method="POST" class="space-y-6">
                @csrf

                <!-- Card 0: Pilihan Kategori Tiket -->
                @if ($event->tickets->count() > 1)
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-900">Pilih Jenis / Kategori Tiket</h3>
                                <p class="text-xs text-slate-400 font-medium">Tersedia {{ $event->tickets->count() }} tipe tiket dengan fasilitas berbeda.</p>
                            </div>
                            <span class="text-xs font-bold text-orange-600 bg-orange-50 px-3 py-1 rounded-full border border-orange-200">
                                {{ $event->tickets->count() }} Kategori
                            </span>
                        </div>

                        <div class="space-y-3">
                            <template x-for="t in tickets" :key="t.id">
                                <div @click="selectTicket(t.id)"
                                     :class="{
                                         'border-orange-500 bg-orange-50/40 ring-2 ring-orange-500/20': selectedTicketId == t.id && !t.is_sold_out,
                                         'border-slate-200 bg-white hover:border-slate-300': selectedTicketId != t.id && !t.is_sold_out,
                                         'border-slate-200 bg-slate-100/60 opacity-60 cursor-not-allowed': t.is_sold_out
                                     }"
                                     class="p-4 sm:p-5 rounded-2xl border transition cursor-pointer relative flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-5 h-5 rounded-full border-2 mt-0.5 flex items-center justify-center transition flex-shrink-0"
                                             :class="selectedTicketId == t.id && !t.is_sold_out ? 'border-orange-600 bg-orange-600' : 'border-slate-300 bg-white'">
                                            <div class="w-2 h-2 rounded-full bg-white" x-show="selectedTicketId == t.id && !t.is_sold_out"></div>
                                        </div>
                                        <div class="space-y-0.5">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h4 class="text-sm font-extrabold text-slate-900" x-text="t.name"></h4>
                                                <template x-if="t.is_sold_out">
                                                    <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-black">Habis</span>
                                                </template>
                                                <template x-if="!t.is_sold_out && t.remaining !== null">
                                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold" x-text="'Sisa ' + t.remaining + ' tiket'"></span>
                                                </template>
                                            </div>
                                            <template x-if="t.description">
                                                <div class="flex flex-wrap gap-1.5 pt-1">
                                                    <template x-for="perk in t.description.split(/[\n,]+/).map(p => p.trim()).filter(Boolean)" :key="perk">
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-orange-50 border border-orange-200/70 text-orange-700 text-[10px] font-semibold">
                                                            <svg class="w-2.5 h-2.5 text-orange-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                            <span x-text="perk"></span>
                                                        </span>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="text-left sm:text-right pl-8 sm:pl-0 flex-shrink-0">
                                        <span class="text-base sm:text-lg font-black text-slate-900" x-text="t.price > 0 ? ('Rp ' + Number(t.price).toLocaleString('id-ID')) : 'Gratis'"></span>
                                        <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">/ peserta</span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                @endif

                <!-- Card 1: Attendee Information -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-5">
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="text-lg font-extrabold text-slate-900">Attendee information</h3>
                        <p class="text-xs text-slate-400 font-medium">Your ticket will use the details below.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                                Full name *
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" readonly class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-700 font-semibold text-sm cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                                Email address *
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" readonly class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-700 font-semibold text-sm cursor-not-allowed">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="phone" class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                                Nomor WhatsApp / Telepon
                            </label>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Kontak Tiket</span>
                        </div>
                        <input type="tel" name="phone" id="phone" x-model="phone" placeholder="Contoh: 081234567890" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 font-medium text-sm focus:ring-2 focus:ring-orange-500 focus:bg-white transition">
                        <p class="text-[11px] text-slate-400 font-medium mt-1">Dicantumkan pada tiket digital & data manifest panitia untuk keperluan verifikasi/darurat di lokasi.</p>
                    </div>
                </div>

                <!-- Card 2: Payment Details (Midtrans Gateway) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900">Metode Pembayaran</h3>
                            <p class="text-xs text-slate-400 font-medium">Pembayaran resmi dan otomatis via Midtrans Gateway.</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-extrabold text-[11px] border border-emerald-200/60">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Midtrans Secure</span>
                        </span>
                    </div>

                    <!-- Midtrans Channel Info Banner (Shown for Paid Ticket) -->
                    <div x-show="currentTicket.price > 0" class="space-y-3">
                        <div class="p-4 rounded-2xl bg-gradient-to-r from-orange-50/80 to-amber-50/60 border border-orange-100/90 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-white shadow-2xs border border-orange-100 flex items-center justify-center text-sm font-black text-orange-600">
                                        💳
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-900 block">Midtrans Payment Gateway</span>
                                        <span class="text-[11px] text-slate-500 font-medium block">Pilih metode saat jendela pembayaran terbuka</span>
                                    </div>
                                </div>
                                <span class="text-[10px] font-black tracking-wider uppercase px-2 py-1 bg-white rounded-lg border border-orange-200/60 text-orange-700">
                                    Snap Pop-Up
                                </span>
                            </div>

                            <!-- Channel Badges -->
                            <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-orange-100/60">
                                <span class="px-2.5 py-1 rounded-lg bg-white text-[11px] font-bold text-slate-700 border border-slate-200/80 shadow-2xs">
                                    QRIS / GoPay / ShopeePay
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-white text-[11px] font-bold text-slate-700 border border-slate-200/80 shadow-2xs">
                                    BCA / Mandiri / BNI / BRI VA
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-white text-[11px] font-bold text-slate-700 border border-slate-200/80 shadow-2xs">
                                    Kartu Kredit / Debit
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-white text-[11px] font-bold text-slate-700 border border-slate-200/80 shadow-2xs">
                                    Alfamart / Indomaret
                                </span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 text-xs font-medium flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Setelah klik tombol bayar, pop-up pembayaran resmi Midtrans akan langsung terbuka di layar Anda.</span>
                        </div>
                    </div>

                    <!-- Free Ticket Notice (Shown for Free Ticket) -->
                    <div x-show="currentTicket.price <= 0" class="p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 flex items-center gap-3">
                        <span class="text-2xl">🎉</span>
                        <div>
                            <span class="text-xs font-bold text-emerald-900 block" x-text="'Tiket ' + currentTicket.name + ' Ini Gratis (Rp 0)'"></span>
                            <span class="text-[11px] text-emerald-700 block">Tidak memerlukan pembayaran. Tiket digital langsung diterbitkan seketika.</span>
                        </div>
                    </div>
                </div>

                <!-- Terms Checkbox -->
                <div class="pt-2">
                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="terms" id="terms" x-model="terms" required class="w-4 h-4 mt-0.5 rounded text-orange-600 focus:ring-orange-500 border-slate-300 transition">
                        <span class="text-xs text-slate-600 font-semibold leading-relaxed">
                            Saya menyetujui <a href="#" class="text-orange-600 underline">Syarat & Ketentuan</a> PlanEvent dan kebijakan penyelenggara. Tiket ini berlaku untuk 1 peserta.
                        </span>
                    </label>
                </div>

                <!-- Error Notice if any -->
                <div x-show="errorMessage" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    <span x-text="errorMessage"></span>
                </div>

                <!-- Submit Button -->
                <div class="space-y-3 pt-2">
                    <button type="button" 
                            @click="submitCheckout()" 
                            :disabled="loading"
                            class="w-full brand-btn-primary text-white font-bold py-4 rounded-xl shadow-lg text-base transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                        <template x-if="loading">
                            <div class="flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                <span>Menghubungkan Midtrans...</span>
                            </div>
                        </template>
                        <template x-if="!loading">
                            <div class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span x-text="currentTicket.price > 0 ? ('Bayar Rp ' + Number(currentTicket.price).toLocaleString('id-ID') + ' via Midtrans') : 'Konfirmasi Registrasi Gratis'">{{ $event->price > 0 ? 'Bayar Rp ' . number_format($event->price, 0, ',', '.') . ' via Midtrans' : 'Konfirmasi Registrasi Gratis' }}</span>
                            </div>
                        </template>
                    </button>

                    <!-- Sandbox QRIS Instant Simulation Button -->
                    <div class="pt-2" x-show="currentTicket.price > 0">
                        <button type="button" 
                                @click="submitSimulatedPayment()" 
                                :disabled="loading"
                                class="w-full py-3.5 px-4 rounded-xl font-black text-xs uppercase tracking-wider bg-amber-50 hover:bg-amber-100 text-amber-900 border-2 border-dashed border-amber-300 hover:border-amber-400 transition flex items-center justify-center gap-2 cursor-pointer shadow-xs disabled:opacity-50">
                            <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>⚡ Simulasi Pembayaran QRIS (Instant Sandbox Demo)</span>
                        </button>
                        <p class="text-[11px] text-slate-500 font-medium text-center mt-1.5">
                            Klik tombol di atas untuk langsung simulasi lunas QRIS tanpa perlu scan barcode atau aplikasi mobile banking.
                        </p>
                    </div>

                    <p class="text-[11px] text-slate-400 font-medium text-center">
                        Pembayaran aman terlindungi SSL. Tiket digital otomatis dikirim ke {{ $user->email }}.
                    </p>
                </div>
            </form>
        </div>

        <!-- Right Column: Order Summary -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Order Summary Card -->
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-md">
                <!-- Event Image Thumbnail Header -->
                <div class="relative h-44 bg-slate-900 overflow-hidden">
                    <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                    <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-orange-700 text-[11px] font-extrabold uppercase tracking-wider">
                        {{ $event->category->name ?? 'General' }}
                    </span>

                    <h3 class="text-xl font-extrabold text-slate-900 leading-tight">
                        {{ $event->name }}
                    </h3>

                    <div class="space-y-1.5 text-xs font-medium text-slate-500">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ $event->event_date->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ date('H:i', strtotime($event->start_time)) }} – {{ date('H:i', strtotime($event->end_time)) }} WIB</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                    </div>

                    <!-- Order Price Breakdown -->
                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Ringkasan Pesanan</h4>

                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span x-text="currentTicket.name + ' × 1'">{{ ($event->tickets->first()?->name ?? 'Tiket Masuk') . ' × 1' }}</span>
                            <span class="font-extrabold text-slate-900" x-text="currentTicket.price > 0 ? ('Rp ' + Number(currentTicket.price).toLocaleString('id-ID')) : 'Gratis'">{{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}</span>
                        </div>

                        <template x-if="currentTicket.remaining !== null">
                            <div class="flex justify-between text-xs font-semibold text-slate-600">
                                <span>Sisa Kuota Tiket</span>
                                <span class="font-bold text-orange-600" x-text="currentTicket.remaining + ' kursi tersisa'"></span>
                            </div>
                        </template>

                        <div class="flex justify-between text-xs font-semibold text-slate-600">
                            <span>Biaya Layanan / Booking</span>
                            <span class="font-bold text-emerald-600">Rp 0 (Gratis)</span>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-between text-sm font-black text-slate-900">
                            <span>Total Pembayaran</span>
                            <span class="text-lg font-black text-orange-600" x-text="currentTicket.price > 0 ? ('Rp ' + Number(currentTicket.price).toLocaleString('id-ID')) : 'Gratis'">{{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}</span>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 text-[11px] text-slate-500 font-semibold flex items-center justify-center gap-1.5 text-center">
                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Secure checkout · Instant digital ticket</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notice Info Card -->
            <div class="p-5 rounded-3xl bg-orange-50/70 border border-orange-100 flex gap-3 text-left">
                <div class="w-7 h-7 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0 mt-0.5 text-xs font-bold">
                    ℹ️
                </div>
                <div class="space-y-1">
                    <h4 class="text-xs font-extrabold text-slate-900">Kebijakan Pengembalian & Tiket</h4>
                    <p class="text-[11px] text-slate-600 font-medium leading-relaxed">
                        Tiket resmi diterbitkan otomatis setelah pembayaran sukses diverifikasi. Hubungi tim support jika membutuhkan bantuan.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Midtrans Snap JS Script -->
<script type="text/javascript" src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
@endsection
