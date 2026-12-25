@extends('layouts.organizer')

@section('title', 'Anggaran & Keuangan - PlanEvent Organizer')
@section('breadcrumb', 'Anggaran & Keuangan')

@section('content')
<div class="space-y-6" x-data="{ addBudgetModal: false }">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Anggaran & Keuangan Event</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Pantau arus kas pemasukan tiket, sponsor, serta pos pengeluaran operasional.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
            <a href="{{ route('organizer.budgets.export', array_filter(['event_id' => $eventId])) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/60 text-slate-700 hover:text-emerald-700 text-xs sm:text-sm font-bold shadow-2xs transition whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export Laporan Excel</span>
            </a>
            <button type="button" 
                    @click="addBudgetModal = true"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] whitespace-nowrap cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Catat Transaksi Baru</span>
            </button>
        </div>
    </div>

    <!-- 3 Summary Financial Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        
        <!-- Total Income -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Pemasukan</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-2">
                + Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
            <div class="flex items-center gap-2 mt-2 flex-wrap text-[11px]">
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/70">
                    Tiket: Rp {{ number_format($totalTicketIncome, 0, ',', '.') }} ({{ $totalTicketsSold }} tiket)
                </span>
                @if ($totalManualIncome > 0)
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold">
                        Manual: Rp {{ number_format($totalManualIncome, 0, ',', '.') }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Total Expense -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Pengeluaran</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-2">
                - Rp {{ number_format($totalExpense, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Biaya venue, konsumsi, & operasional (Manual)</p>
        </div>

        <!-- Net Balance -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Sisa Saldo Kas</span>
            <div class="text-2xl sm:text-3xl font-extrabold {{ $netBalance >= 0 ? 'text-indigo-600' : 'text-rose-600' }} mt-2">
                Rp {{ number_format($netBalance, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Laba bersih / saldo kas tersedia</p>
        </div>

    </div>

    <!-- Rincian Penjualan Tiket & Sisa Kuota Stok -->
    @if (!empty($ticketTiersStats))
        <div class="bg-white/75 rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                        <span>Pemasukan Penjualan Tiket & Sisa Kuota Stok</span>
                        <span class="text-xs font-bold text-emerald-600">(Otomatis Sistem)</span>
                    </h2>
                    <p class="text-[11px] text-slate-500">Setiap tiket berhasil dibeli, kuota/stok berkurang dan uang pemasukan otomatis masuk ke kas event.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($ticketTiersStats as $tier)
                    <div class="bg-white rounded-2xl border p-4 shadow-2xs flex flex-col justify-between gap-3 {{ $tier['is_vip'] ? 'border-amber-300/80 bg-gradient-to-br from-amber-50/30 via-white to-white' : 'border-slate-200/80' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div>
                                    @if ($tier['is_vip'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-500 text-white text-[10px] font-black uppercase">⭐ VIP</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase border border-indigo-100">🎟️ Reguler</span>
                                    @endif
                                </div>
                                <h4 class="text-xs font-black text-slate-900 truncate" title="{{ $tier['name'] }}">{{ $tier['name'] }}</h4>
                                <span class="text-[11px] text-slate-400 block truncate">{{ $tier['event_name'] }}</span>
                            </div>

                            <span class="text-xs font-black text-emerald-600 bg-emerald-50 border border-emerald-200/80 px-2 py-1 rounded-lg flex-shrink-0">
                                + Rp {{ number_format($tier['revenue'], 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- 3 Mini Stats: Terjual, Sisa Kuota, Harga Satuan -->
                        <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                            <div>
                                <span class="text-[9px] font-bold text-emerald-600 uppercase block">Terjual</span>
                                <span class="text-xs font-extrabold text-emerald-700">{{ $tier['sold_count'] }} tiket</span>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Sisa Stok</span>
                                <span class="text-xs font-extrabold {{ !is_null($tier['remaining_quota']) && $tier['remaining_quota'] <= 5 ? 'text-rose-600' : 'text-slate-800' }}">
                                    {{ !is_null($tier['remaining_quota']) ? $tier['remaining_quota'] : '∞' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Harga</span>
                                <span class="text-xs font-extrabold text-slate-700">Rp {{ number_format($tier['price'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Log Riwayat Pemasukan Tiket Otomatis -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="space-y-0.5">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Log Transaksi Penjualan Tiket (Otomatis)</span>
                </h3>
                <p class="text-xs text-slate-400">Pemasukan langsung dari pembayaran tiket peserta yang telah terkonfirmasi.</p>
            </div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-xl self-start sm:self-auto">
                Total: + Rp {{ number_format($totalTicketIncome, 0, ',', '.') }}
            </span>
        </div>

        @if (!empty($ticketSalesLogs) && $ticketSalesLogs->count() > 0)
            <div class="divide-y divide-slate-100 overflow-hidden">
                @foreach ($ticketSalesLogs as $sale)
                    @php
                        $buyerName = $sale->participant->name ?? 'Peserta';
                        $buyerEmail = $sale->participant->email ?? '-';
                        $tName = $sale->ticket_name ?? ($sale->ticket->name ?? 'Tiket Masuk');
                        $isVipSale = (bool) preg_match('/vip|premium|vvip/i', $tName);
                    @endphp
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/60 rounded-xl px-2 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-xs flex-shrink-0 {{ $isVipSale ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                {{ $isVipSale ? '⭐' : '🎟️' }}
                            </div>
                            <div class="min-w-0 space-y-0.5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">{{ $buyerName }}</strong>
                                    @if ($isVipSale)
                                        <span class="px-2 py-0.5 rounded-md bg-amber-500 text-white text-[10px] font-black uppercase">VIP · {{ $tName }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase border border-indigo-100">Reguler · {{ $tName }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400">
                                    <span>{{ $sale->event->name ?? 'Event' }}</span>
                                    <span>·</span>
                                    <span>Order #{{ $sale->order_id ?? $sale->id }}</span>
                                    <span>·</span>
                                    <span class="font-mono text-slate-500">{{ $sale->paid_at ? $sale->paid_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 self-end sm:self-auto flex-shrink-0">
                            <span class="text-xs font-mono font-extrabold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                                + Rp {{ number_format($sale->amount, 0, ',', '.') }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Lunas</span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-6 text-slate-400 text-xs">
                Belum ada transaksi penjualan tiket yang terkonfirmasi untuk event ini.
            </div>
        @endif
    </div>

    <!-- Manual Transactions & Filter Toolbar Section -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">
                    Catatan Keuangan Operasional (Manual)
                </h3>
                <p class="text-xs text-slate-500">Catat biaya pengeluaran venue, konsumsi, dan perlengkapan, serta pemasukan manual seperti sponsor.</p>
            </div>
            <button type="button" 
                    @click="addBudgetModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition active:scale-[0.98] self-start sm:self-auto">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span> Catat Pos Biaya Baru</span>
            </button>
        </div>

        <!-- Filter by Event Toolbar -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <form action="{{ route('organizer.budgets.index') }}" method="GET" class="flex items-center gap-3">
                <label class="text-xs font-bold text-slate-600">Filter Event:</label>
                <select name="event_id" onchange="this.form.submit()" class="px-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">Semua Event Saya</option>
                    @foreach ($myEvents as $ev)
                        <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                            {{ $ev->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <span class="text-xs text-slate-500 font-medium">
                Total Transaksi Manual: <strong class="text-slate-900">{{ $records->total() }}</strong>
            </span>
        </div>
    </div>

    <!-- Transactions Table -->
    @if ($records->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Event</th>
                        <th class="p-4">Nama Transaksi</th>
                        <th class="p-4">Kategori Pos</th>
                        <th class="p-4">Tipe</th>
                        <th class="p-4 text-right">Nominal (Rp)</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($records as $record)
                        <tr class="hover:bg-slate-50/50">
                            <td class="p-4 text-slate-500 whitespace-nowrap">
                                {{ $record->transaction_date ? $record->transaction_date->format('d/m/Y') : '-' }}
                            </td>
                            <td class="p-4 font-semibold text-slate-800 truncate max-w-xs">
                                {{ $record->event->name ?? 'Event' }}
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-slate-900 block">{{ $record->transaction_name }}</span>
                                @if ($record->description)
                                    <span class="text-xs text-slate-400 block line-clamp-1">{{ $record->description }}</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-600">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                    {{ $record->category->name ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $record->type === 'income' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-rose-50 text-rose-700 border border-rose-200/60' }}">
                                    {{ $record->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td class="p-4 text-right font-extrabold whitespace-nowrap {{ $record->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $record->type === 'income' ? '+' : '-' }} Rp {{ number_format($record->amount, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-center">
                                <form action="{{ route('organizer.budgets.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus catatan transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $records->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h3 class="text-base font-bold text-slate-800">Belum ada catatan keuangan</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Catat pemasukan atau biaya operasional pertama untuk event Anda.</p>
            <button type="button" 
                    @click="addBudgetModal = true"
                    class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition">
                <span>Catat Transaksi Baru</span>
            </button>
        </div>
    @endif

    <!-- MODAL: CATAT TRANSAKSI ANGGARAN -->
    <div x-show="addBudgetModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-xl" @click.outside="addBudgetModal = false">
            <h3 class="text-base font-bold text-slate-900">Catat Transaksi Anggaran Baru</h3>
            
            <form action="{{ route('organizer.budgets.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Pilih Event *</label>
                    <select name="event_id" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                        @foreach ($myEvents as $ev)
                            <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                                {{ $ev->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tipe Transaksi *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                            <option value="income">Pemasukan (Income)</option>
                            <option value="expense">Pengeluaran (Expense)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Kategori Biaya *</label>
                        <select name="category_id" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Nama Transaksi *</label>
                    <input type="text" name="transaction_name" required placeholder="Contoh: Tiket Masuk / Sewa Lighting" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Nominal (Rp) *</label>
                        <input type="number" name="amount" min="0" step="1000" required placeholder="0" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tanggal Transaksi *</label>
                        <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Keterangan Tambahan</label>
                    <textarea name="description" rows="2" placeholder="Nomor invoice, nama vendor, atau bukti bayar..." class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="addBudgetModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
