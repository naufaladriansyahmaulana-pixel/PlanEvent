@extends('layouts.participant')

@section('title', $status === 'success' ? 'Pembayaran Berhasil - PlanEvent VIP' : 'Pembayaran Gagal - PlanEvent')
@section('breadcrumb', 'Status Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto py-8 space-y-8">

    @if ($status === 'success')
        <!-- Kartu Pembayaran Berhasil -->
        <div class="bg-white rounded-3xl border border-emerald-200/80 p-8 sm:p-12 shadow-xl text-center space-y-6 relative overflow-hidden">
            <div class="absolute -top-20 -right-20 w-60 h-60 rounded-full bg-amber-400/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -left-20 w-60 h-60 rounded-full bg-emerald-400/10 blur-2xl pointer-events-none"></div>

            <!-- Icon Sukses & Mahkota -->
            <div class="relative mx-auto w-24 h-24">
                <div class="w-24 h-24 rounded-3xl bg-gradient-to-tr from-amber-400 to-yellow-400 text-slate-950 flex items-center justify-center text-4xl shadow-lg shadow-amber-200/50">
                    👑
                </div>
                <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center border-2 border-white text-sm shadow">
                    ✓
                </div>
            </div>

            <div class="space-y-2">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-black uppercase tracking-wider">
                    <span>Pembayaran Terverifikasi Midtrans</span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    Selamat, Akun Anda Kini VIP!
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                    Transaksi berhasil diproses. Mahkota emas 👑 dan seluruh hak istimewa keanggotaan VIP aktif di akun Anda.
                </p>
            </div>

            <!-- Detail Transaksi Box -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 text-left space-y-3 text-xs">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200/60">
                    <span class="text-slate-500 font-medium">Paket Langganan</span>
                    <span class="font-bold text-slate-900">PlanEvent VIP (1 Bulan)</span>
                </div>
                @if ($orderId)
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200/60">
                        <span class="text-slate-500 font-medium">Order ID</span>
                        <span class="font-mono font-bold text-slate-800">{{ $orderId }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between pb-2 border-b border-slate-200/60">
                    <span class="text-slate-500 font-medium">Total Pembayaran</span>
                    <span class="font-black text-emerald-600 text-sm">Rp 49.000</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">Status Akun</span>
                    <span class="font-black text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                        👑 VIP MEMBER AKTIF
                    </span>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('participant.profile') }}" 
                   class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-yellow-400 hover:brightness-105 text-slate-950 font-black text-xs sm:text-sm shadow-md shadow-amber-200 transition flex items-center justify-center gap-2">
                    <span>Lihat Profil Saya</span>
                    <span>→</span>
                </a>
                <a href="{{ route('participant.discover') }}" 
                   class="w-full sm:w-auto px-6 py-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition">
                    Jelajahi Event Diskon
                </a>
            </div>
        </div>

    @else
        <!-- Kartu Pembayaran Gagal / Dibatalkan -->
        <div class="bg-white rounded-3xl border border-rose-200/80 p-8 sm:p-12 shadow-xl text-center space-y-6">
            <div class="w-20 h-20 rounded-3xl bg-rose-50 text-rose-500 border border-rose-100 flex items-center justify-center mx-auto text-3xl shadow-sm">
                ✕
            </div>

            <div class="space-y-2">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-800 text-xs font-black uppercase tracking-wider">
                    <span>Transaksi Belum Selesai / Gagal</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Pembayaran Tidak Berhasil
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                    Pembayaran dibatalkan, ditolak oleh bank/penyedia dompet digital, atau waktu pembayaran habis. Saldo Anda tidak terpotong.
                </p>
            </div>

            @if ($orderId)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs inline-block text-slate-600">
                    Order ID Referensi: <strong class="font-mono text-slate-900">{{ $orderId }}</strong>
                </div>
            @endif

            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('vip.index') }}" 
                   class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm shadow-md transition flex items-center justify-center gap-2">
                    <span>Coba Pembayaran Lagi</span>
                    <span>↺</span>
                </a>
                <button type="button" 
                        onclick="window.dispatchEvent(new CustomEvent('open-support-chat'))" 
                        class="w-full sm:w-auto px-6 py-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition">
                    Hubungi CS Bantuan
                </button>
            </div>
        </div>
    @endif

</div>
@endsection
