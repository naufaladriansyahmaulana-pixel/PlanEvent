@extends('layouts.participant')

@section('title', 'PlanEvent VIP Membership - Exclusive Experience')
@section('breadcrumb', 'VIP Membership')

@section('content')
<div class="max-w-5xl mx-auto space-y-10" x-data="{
    loading: false,
    errorMessage: '',
    payWithMidtrans() {
        this.loading = true;
        this.errorMessage = '';

        fetch('{{ route('vip.checkout') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            this.loading = false;
            if (!data.success) {
                this.errorMessage = data.message || 'Gagal memulai pembayaran Midtrans.';
                return;
            }

            if (data.simulated || !window.snap) {
                // If in simulated demo mode or snap script not yet ready, redirect to finish simulation
                window.location.href = '{{ route('vip.finish') }}?order_id=' + data.order_id;
                return;
            }

            // Real Midtrans Snap Popup
            window.snap.pay(data.token, {
                onSuccess: function(result) {
                    window.location.href = '{{ route('vip.finish') }}?order_id=' + data.order_id;
                },
                onPending: function(result) {
                    window.location.href = '{{ route('vip.finish') }}?order_id=' + data.order_id;
                },
                onError: function(result) {
                    window.location.href = '{{ route('vip.unfinish') }}?order_id=' + data.order_id;
                },
                onClose: function() {
                    window.location.href = '{{ route('vip.unfinish') }}?order_id=' + data.order_id;
                }
            });
        })
        .catch(err => {
            this.loading = false;
            this.errorMessage = 'Terjadi kesalahan koneksi ke server.';
            console.error(err);
        });
    }
}">

    <!-- Hero Banner Card -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-white p-8 sm:p-12 shadow-2xl border border-amber-500/20">
        <!-- Glow Orbs -->
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-amber-500/15 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-indigo-500/15 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl space-y-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-gradient-to-r from-amber-400/20 via-yellow-400/20 to-amber-500/20 border border-amber-400/40 text-amber-300 text-xs font-black tracking-widest uppercase">
                <span>👑</span>
                <span>PlanEvent VIP Experience</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight text-white">
                Buka Akses Istimewa dengan <span class="bg-gradient-to-r from-amber-300 via-yellow-200 to-amber-400 bg-clip-text text-transparent">Mahkota VIP</span>
            </h1>

            <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                Tingkatkan profil Anda menjadi anggota eksklusif. Nikmati mahkota emas di samping username, potongan harga tiket event, dan akses prioritas pertama.
            </p>

            @if ($isVip)
                <div class="pt-4 flex items-center gap-3 flex-wrap">
                    <div class="px-4 py-2 rounded-xl bg-amber-500/20 border border-amber-400/60 text-amber-200 text-xs sm:text-sm font-bold flex items-center gap-2">
                        <span>👑</span>
                        <span>Status VIP Anda Aktif hingga: {{ $user->subscription_expires_at ? $user->subscription_expires_at->format('d F Y') : 'Aktif' }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Pricing & Comparison Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">
        
        <!-- Left: Feature Highlights (7 cols) -->
        <div class="md:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-8 shadow-xs space-y-6">
            <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <span>Keistimewaan Anggota VIP</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold">Resmi</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center font-bold text-lg shadow-sm">
                        👑
                    </div>
                    <h4 class="text-sm font-bold text-slate-900">Mahkota Emas Profil</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Lencana mahkota VIP muncul di samping nama akun Anda di header, dashboard, profil, dan forum tiket.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        🎟️
                    </div>
                    <h4 class="text-sm font-bold text-slate-900">Diskon Tiket Event</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Dapatkan penawaran potongan harga khusus untuk event musik, seminar, festival, dan workshop mitra.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        ⚡
                    </div>
                    <h4 class="text-sm font-bold text-slate-900">Early Access & Presale</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pesan tiket lebih awal sebelum kuota publik dibuka agar tidak kehabisan kursi idaman Anda.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        🛡️
                    </div>
                    <h4 class="text-sm font-bold text-slate-900">Priority Support 24/7</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Jalur cepat penanganan kendala tiket dan verifikasi akun langsung oleh tim CS Senior.
                    </p>
                </div>
            </div>

            <!-- Trust Badge -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="flex items-center gap-1.5 font-semibold text-slate-600">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Didukung Pembayaran Aman Midtrans
                </span>
                <span class="font-bold text-slate-400">QRIS • GoPay • Transfer Bank • Kartu Kredit</span>
            </div>
        </div>

        <!-- Right: Subscription Plan Card (5 cols) -->
        <div class="md:col-span-5 bg-gradient-to-b from-amber-500/10 via-white to-amber-500/5 rounded-3xl border-2 border-amber-400 p-6 sm:p-8 shadow-xl flex flex-col justify-between relative overflow-hidden">
            
            <div class="space-y-6">
                <!-- Header with Clean Flex Layout (No overlapping) -->
                <div class="flex items-start justify-between gap-3 flex-wrap">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-amber-800 uppercase tracking-wider block">Langganan VIP</span>
                        <h3 class="text-2xl font-black text-slate-900">PlanEvent VIP Pass</h3>
                        <p class="text-xs text-slate-500">Aktif selama 1 bulan penuh sejak aktivasi.</p>
                    </div>

                    <div class="px-3 py-1.5 rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 text-slate-950 text-[11px] font-black uppercase tracking-wider shadow-sm flex items-center gap-1 flex-shrink-0">
                        <span>👑</span>
                        <span>Paket Bulanan</span>
                    </div>
                </div>

                <!-- Price Display -->
                <div class="p-5 rounded-2xl bg-white border border-amber-200/80 shadow-xs space-y-1">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-3xl sm:text-4xl font-black text-slate-950">Rp 49.000</span>
                        <span class="text-xs text-slate-500 font-bold">/ bulan</span>
                    </div>
                    <p class="text-[11px] text-amber-700 font-semibold">Bebas perpanjang kapan saja. Tanpa komitmen jangka panjang.</p>
                </div>

                <!-- Benefit list checklist -->
                <ul class="space-y-2.5 text-xs font-semibold text-slate-700">
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Lencana Mahkota Emas 👑 di samping username</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Prioritas check-in event di lokasi</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Potongan harga khusus event terpilih</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Dukungan CS Prioritas 24 jam</span>
                    </li>
                </ul>

                <!-- Error Notice if any -->
                <div x-show="errorMessage" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                    <span x-text="errorMessage"></span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 space-y-3">
                <button type="button" 
                        @click="payWithMidtrans()" 
                        :disabled="loading"
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500 hover:brightness-105 active:scale-[0.98] text-slate-950 font-black text-sm sm:text-base shadow-lg shadow-amber-300/40 transition flex items-center justify-center gap-2.5 cursor-pointer disabled:opacity-50">
                    <template x-if="loading">
                        <div class="flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4 text-slate-950" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <span>Menyiapkan Midtrans...</span>
                        </div>
                    </template>
                    <template x-if="!loading">
                        <div class="flex items-center gap-2">
                            <span>👑</span>
                            <span>{{ $isVip ? 'Perpanjang VIP (Rp 49.000)' : 'Aktifkan VIP Sekarang' }}</span>
                        </div>
                    </template>
                </button>

                <p class="text-[11px] text-slate-400 text-center font-medium">
                    Proses instan via Midtrans Gateway. Faktur resmi diterbitkan otomatis.
                </p>
            </div>
        </div>

    </div>

</div>

<!-- Midtrans Snap JS Script -->
<script type="text/javascript" src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
@endsection
