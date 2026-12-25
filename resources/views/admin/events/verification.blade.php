@extends('layouts.admin')

@section('title', 'Verifikasi & Izin Publish Event - Admin Portal')
@section('breadcrumb', 'Verifikasi Izin Event')

@section('content')
<div class="space-y-6" x-data="{
    showRejectModal: false,
    rejectEventId: null,
    rejectEventName: '',
    rejectUrl: '',
    openReject(id, name) {
        this.rejectEventId = id;
        this.rejectEventName = name;
        this.rejectUrl = '{{ url('/admin/events-verification') }}/' + id + '/reject';
        this.showRejectModal = true;
    },
    closeReject() {
        this.showRejectModal = false;
        this.rejectEventId = null;
        this.rejectEventName = '';
    }
}">

    <!-- Top Banner Overview -->
    <div class="bg-gradient-to-r from-purple-950 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 border border-purple-400/30 text-purple-300 text-xs font-bold uppercase tracking-wider">
                    <span>🛡️ Modul Verifikasi & Perizinan</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Verifikasi Surat & Izin Publish Event
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Baca berkas surat izin, surat tempat, SPTJM bermaterai, dan proposal acara yang diunggah pihak penyelenggara sebelum memutuskan menyetujui event untuk tayang ke publik atau menolak.
                </p>
            </div>

            <!-- Pending Metric Pill -->
            <div class="p-5 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md flex items-center gap-4 flex-shrink-0">
                <div class="w-12 h-12 rounded-xl bg-purple-600 text-white flex items-center justify-center text-xl font-black shadow-lg shadow-purple-600/30">
                    {{ $counts['pending_review'] ?? 0 }}
                </div>
                <div>
                    <span class="text-xs font-bold text-purple-200 block">Menunggu Ditinjau</span>
                    <span class="text-xs text-slate-300">Wajib verifikasi surat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar: Status Filter Tabs & Search -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        
        <!-- Filter Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0 text-xs font-bold">
            <a href="{{ route('admin.events.verification.index', ['status' => 'pending_review']) }}" 
               class="px-3.5 py-2 rounded-xl transition whitespace-nowrap {{ $status === 'pending_review' ? 'bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs font-extrabold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Menunggu Review ({{ $counts['pending_review'] ?? 0 }})
            </a>

            <a href="{{ route('admin.events.verification.index', ['status' => 'published']) }}" 
               class="px-3.5 py-2 rounded-xl transition whitespace-nowrap {{ $status === 'published' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs font-extrabold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Disetujui / Tayang ({{ $counts['published'] ?? 0 }})
            </a>

            <a href="{{ route('admin.events.verification.index', ['status' => 'rejected']) }}" 
               class="px-3.5 py-2 rounded-xl transition whitespace-nowrap {{ $status === 'rejected' ? 'bg-rose-50 text-rose-800 border border-rose-200 shadow-2xs font-extrabold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Ditolak ({{ $counts['rejected'] ?? 0 }})
            </a>

            <a href="{{ route('admin.events.verification.index', ['status' => 'all']) }}" 
               class="px-3.5 py-2 rounded-xl transition whitespace-nowrap {{ $status === 'all' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 shadow-2xs font-extrabold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Semua Event ({{ $counts['all'] ?? 0 }})
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.events.verification.index') }}" method="GET" class="flex items-center gap-2 w-full lg:w-80">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative w-full">
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}" 
                       placeholder="Cari event / penyelenggara / lokasi..." 
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-purple-500 outline-none transition placeholder-slate-400">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            @if ($search)
                <a href="{{ route('admin.events.verification.index', ['status' => $status]) }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold whitespace-nowrap">Reset</a>
            @endif
        </form>

    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="py-4 px-6">Informasi Event</th>
                        <th class="py-4 px-6">Penyelenggara & PIC</th>
                        <th class="py-4 px-6">Berkas Surat Wajib</th>
                        <th class="py-4 px-6">Status Izin</th>
                        <th class="py-4 px-6 text-right">Keputusan Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $ev)
                        @php
                            $docs = collect($ev->legal_documents ?? [])->keyBy('key');
                            $docsCount = count($ev->legal_documents ?? []);
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition group">
                            
                            <!-- Col 1: Informasi Event -->
                            <td class="py-4 px-6">
                                <div class="flex items-start gap-3.5 max-w-sm">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
                                        @if ($ev->image)
                                            <img src="{{ asset('images/' . $ev->image) }}" alt="{{ $ev->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-tr from-purple-100 to-indigo-50 flex items-center justify-center text-purple-600 font-extrabold text-sm">
                                                {{ strtoupper(substr($ev->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 text-[10px] font-bold">
                                                {{ $ev->category->name ?? 'Event' }}
                                            </span>
                                            <span class="text-[10px] text-slate-400 font-semibold">
                                                ID #{{ $ev->id }}
                                            </span>
                                        </div>
                                        <h3 class="font-extrabold text-slate-900 text-sm tracking-tight truncate group-hover:text-purple-600 transition" title="{{ $ev->name }}">
                                            {{ $ev->name }}
                                        </h3>
                                        <div class="flex items-center gap-3 text-[11px] text-slate-500">
                                            <span>📅 {{ $ev->event_date ? $ev->event_date->format('d M Y') : '-' }}</span>
                                            <span class="truncate max-w-[120px]">📍 {{ $ev->location }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Col 2: Penyelenggara & PIC -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="space-y-1">
                                    <span class="font-bold text-slate-900 block text-xs">{{ $ev->organizer->name ?? 'Organizer' }}</span>
                                    <span class="text-[11px] text-slate-400 block">{{ $ev->organizer->email ?? '-' }}</span>

                                    <!-- PIC Badge -->
                                    <div class="pt-1 flex items-center gap-1.5 text-[11px]">
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[10px]">PIC:</span>
                                        <span class="font-bold text-slate-700">{{ $ev->pic_name ?: 'Belum diisi' }}</span>
                                        @if ($ev->pic_phone)
                                            @php
                                                $waPhone = preg_replace('/^0/', '62', preg_replace('/[^\d]/', '', $ev->pic_phone));
                                            @endphp
                                            <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 font-bold" title="Hubungi WhatsApp">
                                                💬 WA
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Col 3: Berkas Surat Wajib -->
                            <td class="py-4 px-6 min-w-[210px]">
                                <div class="space-y-2">
                                    <div class="flex items-center gap-1.5">
                                        @if ($docsCount >= 4)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>4/4 Surat Lengkap</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">
                                                <span>{{ $docsCount }}/4 Terunggah</span>
                                            </span>
                                        @endif
                                    </div>

                                    @if ($docsCount > 0)
                                        <div class="grid grid-cols-2 gap-1.5 max-w-[220px]">
                                            @if ($docs->has('surat_izin'))
                                                <a href="{{ route('admin.events.verification.document', [$ev->id, 'surat_izin']) }}" target="_blank" class="px-2 py-1 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-[10px] font-extrabold border border-indigo-200/80 transition flex items-center justify-between gap-1 shadow-2xs" title="Surat Izin Acara">
                                                    <span class="truncate">📑 Izin Acara</span>
                                                    <span class="text-[9px] opacity-70">↗</span>
                                                </a>
                                            @endif
                                            @if ($docs->has('surat_tempat'))
                                                <a href="{{ route('admin.events.verification.document', [$ev->id, 'surat_tempat']) }}" target="_blank" class="px-2 py-1 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 text-[10px] font-extrabold border border-purple-200/80 transition flex items-center justify-between gap-1 shadow-2xs" title="Surat Izin Tempat / Venue">
                                                    <span class="truncate">🏛️ Venue</span>
                                                    <span class="text-[9px] opacity-70">↗</span>
                                                </a>
                                            @endif
                                            @if ($docs->has('sptjm'))
                                                <a href="{{ route('admin.events.verification.document', [$ev->id, 'sptjm']) }}" target="_blank" class="px-2 py-1 rounded-lg bg-amber-50 text-amber-800 hover:bg-amber-100 text-[10px] font-extrabold border border-amber-200/80 transition flex items-center justify-between gap-1 shadow-2xs" title="SPTJM Bermaterai">
                                                    <span class="truncate">⚖️ SPTJM</span>
                                                    <span class="text-[9px] opacity-70">↗</span>
                                                </a>
                                            @endif
                                            @if ($docs->has('proposal'))
                                                <a href="{{ route('admin.events.verification.document', [$ev->id, 'proposal']) }}" target="_blank" class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-[10px] font-extrabold border border-slate-200 transition flex items-center justify-between gap-1 shadow-2xs" title="Proposal & Rundown">
                                                    <span class="truncate">📋 Proposal</span>
                                                    <span class="text-[9px] opacity-70">↗</span>
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Belum ada berkas</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Col 4: Status Izin -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($ev->status === 'published')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Disetujui (Tayang)</span>
                                    </span>
                                @elseif ($ev->status === 'pending_review')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold animate-pulse">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        <span>Menunggu Review</span>
                                    </span>
                                @elseif ($ev->status === 'rejected')
                                    <div class="space-y-1 max-w-[200px]">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Ditolak</span>
                                        </span>
                                        <p class="text-[10px] text-rose-600 truncate font-semibold" title="{{ $ev->rejection_reason }}">
                                            {{ $ev->rejection_reason }}
                                        </p>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold">
                                        Draft
                                    </span>
                                @endif

                                @if ($ev->verifier)
                                    <span class="text-[10px] text-slate-400 block mt-1">
                                        Oleh: {{ $ev->verifier->name }}
                                    </span>
                                @endif
                            </td>

                            <!-- Col 5: Keputusan Verifikasi -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Baca / Tinjau Lengkap -->
                                    <a href="{{ route('admin.events.verification.show', $ev->id) }}" 
                                       class="px-3 py-1.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-xs border border-purple-200/80 transition flex items-center gap-1 shadow-2xs">
                                        <span>Baca Surat</span>
                                        <span class="text-[10px]">↗</span>
                                    </a>

                                    @if ($ev->status === 'pending_review')
                                        <!-- Quick Approve -->
                                        <form action="{{ route('admin.events.verification.approve', $ev->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin menyetujui penerbitan event {{ addslashes($ev->name) }}?')">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-xs transition cursor-pointer">
                                                Setujui
                                            </button>
                                        </form>

                                        <!-- Reject with Modal -->
                                        <button type="button" 
                                                @click="openReject({{ $ev->id }}, '{{ addslashes($ev->name) }}')"
                                                class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-rose-50 hover:text-rose-600 text-slate-600 font-bold text-xs transition cursor-pointer">
                                            Tolak
                                        </button>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <span class="text-3xl block mb-2">📭</span>
                                <span class="font-bold">Tidak ada event yang ditemukan untuk filter ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($events->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $events->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Penolakan Event dengan Dropdown Template & Catatan Opsional -->
    <div x-show="showRejectModal" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity" 
             @click="closeReject()"></div>

        <!-- Dialog Box -->
        <div class="relative z-10 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-in fade-in zoom-in-95 duration-150">
            
            <!-- Header -->
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 text-lg font-bold">
                        ⚠️
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Tolak Permohonan Publish Event</h3>
                        <p class="text-xs text-slate-500">Event: <span class="font-bold text-slate-800" x-text="rejectEventName"></span></p>
                    </div>
                </div>
                <button type="button" @click="closeReject()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Form Penolakan -->
            <form :action="rejectUrl" method="POST" class="space-y-4">
                @csrf

                <!-- Dropdown Template Alasan Penolakan Wajib -->
                <div class="space-y-1.5">
                    <label for="rejection_reason" class="block text-xs font-bold text-slate-800">
                        Template Alasan Penolakan <span class="text-rose-500">*</span>
                    </label>
                    <select id="rejection_reason" 
                            name="rejection_reason" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition">
                        <option value="" disabled selected>-- Pilih Alasan Penolakan dari Template --</option>
                        <option value="Format surat permohonan izin penyelenggaraan belum lengkap / tidak bertanda tangan">📑 Format surat permohonan izin penyelenggaraan belum lengkap / tidak bertanda tangan</option>
                        <option value="Surat izin tempat/venue belum ada persetujuan & cap resmi pemilik lokasi">🏛️ Surat izin tempat/venue belum ada persetujuan & cap resmi pemilik lokasi</option>
                        <option value="Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) belum bermaterai resmi 10.000">📄 Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) belum bermaterai resmi 10.000</option>
                        <option value="Berkas surat/dokumen buram, terpotong, atau tidak terbaca dengan jelas">🔍 Berkas surat/dokumen buram, terpotong, atau tidak terbaca dengan jelas</option>
                        <option value="Data tanggal, waktu, atau lokasi pada surat berbeda dengan data event di aplikasi">📝 Data tanggal, waktu, atau lokasi pada surat berbeda dengan data event di aplikasi</option>
                        <option value="Rencana keamanan & protokol darurat acara tidak memenuhi standar keselamatan">⚠️ Rencana keamanan & protokol darurat acara tidak memenuhi standar keselamatan</option>
                        <option value="Identitas Penanggung Jawab (PIC) tidak valid atau kontak darurat tidak aktif">👤 Identitas Penanggung Jawab (PIC) tidak valid atau kontak darurat tidak aktif</option>
                        <option value="Lainnya (lihat catatan tambahan)">📌 Lainnya (lihat catatan tambahan)</option>
                    </select>
                    <span class="text-[11px] text-slate-400 block">
                        Template alasan ini akan otomatis dikirimkan ke notifikasi penyelenggara agar mereka dapat memperbaiki suratnya.
                    </span>
                </div>

                <!-- Catatan Tambahan Opsional -->
                <div class="space-y-1.5">
                    <label for="rejection_notes" class="block text-xs font-bold text-slate-800 flex items-center justify-between">
                        <span>Catatan Tambahan untuk Penyelenggara</span>
                        <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea id="rejection_notes" 
                              name="rejection_notes" 
                              rows="3" 
                              placeholder="Misal: Harap bubuhkan stempel basah pada lembar persetujuan venue dan unggah ulang scan PDF yang jelas..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-xs sm:text-sm focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition resize-none"></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" 
                            @click="closeReject()" 
                            class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold text-xs transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Konfirmasi Tolak</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
