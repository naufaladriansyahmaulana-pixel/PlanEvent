@extends('layouts.admin')

@section('title', 'Manajemen Langganan VIP & Midtrans - Admin PlanEvent')
@section('breadcrumb', 'Langganan VIP')

@section('content')
<div class="space-y-8" x-data="{
    cancelModal: false,
    grantModal: false,
    selectedUser: null,
    cancelReason: 'Dibatalkan oleh administrator karena transaksi tidak sah/tidak valid.',
    grantMonths: 1,
    openCancel(user) {
        this.selectedUser = user;
        this.cancelModal = true;
    },
    openGrant(user) {
        this.selectedUser = user;
        this.grantModal = true;
    }
}">

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <span>👑</span>
                <span>Manajemen Langganan VIP & Midtrans</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                Pantau anggota VIP aktif, verifikasi pembayaran Midtrans, dan batalkan hak akses VIP jika ditemukan ketidaksesuaian/transaksi tidak sah.
            </p>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-xs space-y-2">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">VIP Member Aktif</span>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-amber-600 flex items-center gap-1.5">
                    <span>👑</span>
                    <span>{{ number_format($stats['total_active_vip']) }}</span>
                </span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-bold">Bulanan</span>
            </div>
            <p class="text-[11px] text-slate-400">Pengguna dengan mahkota aktif</p>
        </div>

        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-xs space-y-2">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Transaksi VIP</span>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-slate-900">{{ number_format($stats['total_subscriptions_recorded']) }}</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold">Midtrans</span>
            </div>
            <p class="text-[11px] text-slate-400">Total riwayat pesanan tercatat</p>
        </div>

        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-xs space-y-2">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Estimasi Pendapatan VIP</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-black text-emerald-600">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">Gross</span>
            </div>
            <p class="text-[11px] text-slate-400">Akumulasi pembayaran sukses</p>
        </div>

        <div class="p-6 rounded-3xl bg-white border border-slate-200/80 shadow-xs space-y-2">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">VIP Dibatalkan</span>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-rose-600">{{ number_format($stats['total_cancelled']) }}</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-bold">Revoked</span>
            </div>
            <p class="text-[11px] text-slate-400">Dibatalkan admin / tidak sah</p>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
            <a href="{{ route('admin.vip.index', ['status' => 'all', 'search' => $search]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Data
            </a>
            <a href="{{ route('admin.vip.index', ['status' => 'active', 'search' => $search]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'active' ? 'bg-amber-500 text-slate-950 font-black shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                👑 Sedang Aktif
            </a>
            <a href="{{ route('admin.vip.index', ['status' => 'cancelled', 'search' => $search]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'cancelled' ? 'bg-rose-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Dibatalkan (Revoked)
            </a>
            <a href="{{ route('admin.vip.index', ['status' => 'expired', 'search' => $search]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $status === 'expired' ? 'bg-slate-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Kedaluwarsa
            </a>
        </div>

        <!-- Search Box -->
        <form method="GET" action="{{ route('admin.vip.index') }}" class="flex items-center gap-2 w-full md:w-80">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1">
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari nama atau email..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-medium focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('admin.vip.index', ['status' => $status]) }}" class="px-3 py-2.5 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-bold">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table of VIP Users -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60 text-slate-500 font-extrabold uppercase tracking-wider text-[11px]">
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Status VIP</th>
                        <th class="py-4 px-6">Masa Berlaku</th>
                        <th class="py-4 px-6">Transaksi Terakhir</th>
                        <th class="py-4 px-6 text-right">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/60 transition">
                            <!-- User Details -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        @if ($u->avatar_url)
                                            <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="w-10 h-10 rounded-full object-cover border {{ $u->isVip() ? 'border-amber-400 ring-2 ring-amber-300' : 'border-slate-200' }}">
                                        @else
                                            <div class="w-10 h-10 rounded-full {{ $u->isVip() ? 'bg-gradient-to-tr from-amber-400 to-yellow-500 text-slate-950 ring-2 ring-amber-300' : 'bg-slate-100 text-slate-600' }} font-bold flex items-center justify-center text-xs">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        @if ($u->isVip())
                                            <span class="absolute -top-1.5 -right-1 text-xs">👑</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                                            <span>{{ $u->name }}</span>
                                            @if ($u->isVip())
                                                <span class="text-xs" title="VIP Member Aktif">👑</span>
                                            @endif
                                        </div>
                                        <div class="text-slate-400 text-[11px]">{{ $u->email }}</div>
                                        <div class="text-[10px] text-slate-400 capitalize font-medium">{{ $u->role }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- VIP Status Badge -->
                            <td class="py-4 px-6">
                                @if ($u->isVip())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-300 font-black text-[11px] shadow-2xs">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                        <span>VIP AKTIF 👑</span>
                                    </span>
                                @elseif ($u->subscription_expires_at && $u->subscription_expires_at->isPast())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                                        Kedaluwarsa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold">
                                        Nonaktif / Dibatalkan
                                    </span>
                                @endif
                            </td>

                            <!-- Expiry Date -->
                            <td class="py-4 px-6">
                                @if ($u->subscription_expires_at)
                                    <div class="font-bold text-slate-800">
                                        {{ $u->subscription_expires_at->format('d M Y, H:i') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $u->subscription_expires_at->isFuture() ? $u->subscription_expires_at->diffForHumans() : 'Sudah lewat' }}
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <!-- Latest Transaction -->
                            <td class="py-4 px-6">
                                @if ($u->latestVipSubscription)
                                    <div class="font-semibold text-slate-800">{{ $u->latestVipSubscription->order_id }}</div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $u->latestVipSubscription->payment_type ?? 'midtrans' }} • 
                                        Rp {{ number_format($u->latestVipSubscription->amount, 0, ',', '.') }}
                                    </div>
                                    @if ($u->latestVipSubscription->isCancelled())
                                        <span class="text-[10px] text-rose-600 font-bold block mt-0.5" title="{{ $u->latestVipSubscription->cancellation_reason }}">
                                            Dibatalkan: {{ Str::limit($u->latestVipSubscription->cancellation_reason, 25) }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Tidak ada order</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($u->isVip())
                                        <!-- Cancel VIP Button (Red / Danger) -->
                                        <button type="button" 
                                                @click="openCancel({{ json_encode(['id' => $u->id, 'name' => $u->name, 'email' => $u->email]) }})"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                            <span>✕</span>
                                            <span>Batalkan VIP</span>
                                        </button>
                                    @else
                                        <!-- Grant / Activate VIP Button -->
                                        <button type="button" 
                                                @click="openGrant({{ json_encode(['id' => $u->id, 'name' => $u->name, 'email' => $u->email]) }})"
                                                class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 font-bold text-xs transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                            <span>👑</span>
                                            <span>Aktifkan VIP</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="text-3xl mb-2">👑</div>
                                <p class="text-sm font-semibold">Tidak ada data pengguna VIP yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Cancel VIP Confirmation Modal -->
    <div x-show="cancelModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="cancelModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-xl flex-shrink-0">
                        ⚠️
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Batalkan Hak Akses VIP</h3>
                        <p class="text-xs text-slate-500 font-medium">Tindakan ini akan mencabut lencana mahkota VIP dan seluruh benefitnya.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="text-xs font-bold text-slate-700">Akun Pengguna:</div>
                    <div class="text-sm font-black text-slate-900" x-text="selectedUser?.name"></div>
                    <div class="text-xs text-slate-500" x-text="selectedUser?.email"></div>
                </div>

                <form :action="'{{ url('/admin/vip') }}/' + (selectedUser?.id || 0) + '/cancel'" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                            Alasan Pembatalan VIP (Wajib Diisi):
                        </label>
                        <select name="reason_template" 
                                @change="if ($event.target.value) cancelReason = $event.target.value"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold focus:ring-2 focus:ring-rose-500 outline-none mb-2">
                            <option value="">-- Pilih Template Alasan Pembatalan --</option>
                            <option value="Dibatalkan karena bukti transfer/transaksi Midtrans tidak sah atau terindikasi fraud.">Transaksi Midtrans tidak sah / terindikasi fraud</option>
                            <option value="Pembayaran dibatalkan atau direfund atas permintaan pengguna.">Pembayaran dibatalkan / refund</option>
                            <option value="Pelanggaran syarat & ketentuan komunitas PlanEvent.">Pelanggaran ketentuan PlanEvent</option>
                            <option value="Dibatalkan oleh administrator setelah investigasi akun.">Keputusan peninjauan tim verifikasi</option>
                        </select>
                        <textarea name="reason" 
                                  x-model="cancelReason" 
                                  rows="3" 
                                  required
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-rose-500 outline-none"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="cancelModal = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black shadow-md shadow-rose-200 transition">
                            Ya, Cabut VIP Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Grant VIP Modal -->
    <div x-show="grantModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="grantModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-xl flex-shrink-0">
                        👑
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Aktifkan Status VIP Manual</h3>
                        <p class="text-xs text-slate-500 font-medium">Berikan akses VIP langsung ke akun pengguna.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="text-xs font-bold text-slate-700">Akun Pengguna:</div>
                    <div class="text-sm font-black text-slate-900" x-text="selectedUser?.name"></div>
                    <div class="text-xs text-slate-500" x-text="selectedUser?.email"></div>
                </div>

                <form :action="'{{ url('/admin/vip') }}/' + (selectedUser?.id || 0) + '/grant'" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-1.5">
                            Durasi Masa Aktif VIP:
                        </label>
                        <select name="months" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-amber-500 outline-none">
                            <option value="1">1 Bulan (Perbulan - Default)</option>
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                            <option value="12">12 Bulan (1 Tahun)</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="grantModal = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Tutup
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-yellow-500 text-slate-950 text-xs font-black shadow-md shadow-amber-200 transition">
                            Aktifkan VIP 👑
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
