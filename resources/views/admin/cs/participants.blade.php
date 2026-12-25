@extends('layouts.admin')

@section('title', 'Layanan CS: Peserta & Tiket - Admin Portal PlanEvent')
@section('page_title', 'Pusat Layanan Peserta & Tiket Pass (CS Support)')
@section('page_subtitle', 'Bantu peserta jika mengalami kendala tiket, cek status transaksi pendaftaran, atau verifikasi tiket manual.')

@section('content')
<div class="space-y-6">

    <!-- Filters & Search Toolbar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Status Tabs -->
        <div class="flex items-center gap-1 overflow-x-auto pb-1 md:pb-0 text-xs font-bold">
            <a href="{{ route('admin.cs.participants', array_filter(['status' => 'all', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'all' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua Pendaftaran
            </a>
            <a href="{{ route('admin.cs.participants', array_filter(['status' => 'confirmed', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'confirmed' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Terkonfirmasi (Aktif)
            </a>
            <a href="{{ route('admin.cs.participants', array_filter(['status' => 'pending', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Pending / Belum Terbit
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.cs.participants') }}" method="GET" class="relative w-full md:w-80">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, event, kode pass..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none">
        </form>

    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/70">
                    <tr>
                        <th class="py-4 px-6">Peserta & Kontak</th>
                        <th class="py-4 px-6">Event Terdaftar</th>
                        <th class="py-4 px-6">Kode Tiket Pass</th>
                        <th class="py-4 px-6">Status Pendaftaran</th>
                        <th class="py-4 px-6 text-right">Aksi CS Support</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($registrations as $reg)
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <!-- Participant -->
                            <td class="py-4 px-6">
                                <div class="space-y-0.5">
                                    <span class="font-extrabold text-slate-900 block">{{ $reg->participant ? $reg->participant->name : 'Peserta' }}</span>
                                    <span class="text-xs text-slate-400">{{ $reg->participant ? $reg->participant->email : '-' }}</span>
                                    <span class="text-[10px] text-slate-400 block">ID Reg: #REG-{{ str_pad($reg->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </td>

                            <!-- Event -->
                            <td class="py-4 px-6">
                                <div class="space-y-0.5 max-w-xs">
                                    <span class="font-bold text-slate-900 block truncate">{{ $reg->event ? $reg->event->name : '-' }}</span>
                                    <span class="text-xs text-slate-500 font-normal block">{{ $reg->event && $reg->event->event_date ? $reg->event->event_date->format('d M Y') : '' }} • {{ $reg->event ? $reg->event->location : '' }}</span>
                                </div>
                            </td>

                            <!-- Pass Code -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($reg->eventPass)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-100 font-mono font-bold text-slate-800 text-xs border border-slate-200">
                                        <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/></svg>
                                        <span>{{ $reg->eventPass->pass_code }}</span>
                                    </div>
                                @else
                                    <span class="text-xs text-amber-600 font-bold bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200">
                                        Belum Diterbitkan
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($reg->status === 'confirmed')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Confirmed</span>
                                    </span>
                                @elseif ($reg->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                                        <span>Pending / Bayar</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        <span>{{ ucfirst($reg->status) }}</span>
                                    </span>
                                @endif
                            </td>

                            <!-- CS Actions -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                @if ($reg->status !== 'confirmed' || ! $reg->eventPass)
                                    <form action="{{ route('admin.cs.confirm', $reg->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Konfirmasi & Terbitkan</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 font-semibold inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Tiket Siap Pakai</span>
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 font-medium">
                                Tidak ada data pendaftaran peserta yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
