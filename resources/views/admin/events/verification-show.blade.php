@extends('layouts.admin')

@section('title', 'Tinjau Berkas Surat - ' . $event->name . ' - Admin Portal')
@section('breadcrumb', 'Tinjau Berkas Surat Event')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto" x-data="{
    previewModal: false,
    previewUrl: '',
    previewTitle: '',
    previewIsPdf: false,
    previewIsImage: false,
    showRejectModal: false,
    openPreview(url, title, mime) {
        this.previewUrl = url;
        this.previewTitle = title;
        this.previewIsPdf = mime.includes('pdf');
        this.previewIsImage = mime.includes('image') || mime.includes('png') || mime.includes('jpeg') || mime.includes('jpg');
        this.previewModal = true;
    },
    closePreview() {
        this.previewModal = false;
        this.previewUrl = '';
    }
}">

    <!-- Top Navigation & Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('admin.events.verification.index') }}" 
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-900 transition group">
            <span class="group-hover:-translate-x-1 transition-transform">←</span>
            <span>Kembali ke Daftar Verifikasi</span>
        </a>

        <!-- Status Pill -->
        <div class="flex items-center gap-2">
            @if ($event->status === 'published')
                <span class="px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-2 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Telah Disetujui & Tayang</span>
                </span>
            @elseif ($event->status === 'pending_review')
                <span class="px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold flex items-center gap-2 animate-pulse shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Menunggu Keputusan Verifikasi</span>
                </span>
            @elseif ($event->status === 'rejected')
                <span class="px-3.5 py-1.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold flex items-center gap-2 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Pengajuan Ditolak</span>
                </span>
            @else
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                    Draft
                </span>
            @endif
        </div>
    </div>

    <!-- Rejection Info Alert if rejected -->
    @if ($event->status === 'rejected')
        <div class="p-6 rounded-3xl bg-rose-50 border-2 border-rose-200 text-rose-900 space-y-2 shadow-xs">
            <div class="flex items-start gap-3">
                <span class="text-2xl flex-shrink-0">⚠️</span>
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-rose-950">Status Saat Ini: Ditolak</h3>
                    <p class="text-xs sm:text-sm text-rose-800 font-semibold">
                        Alasan Penolakan: <span class="font-extrabold text-rose-900">{{ $event->rejection_reason }}</span>
                    </p>
                    @if ($event->rejection_notes)
                        <p class="text-xs text-slate-700 italic mt-1">Catatan Tambahan: "{{ $event->rejection_notes }}"</p>
                    @endif
                    @if ($event->verifier)
                        <p class="text-[11px] text-slate-400 pt-1">
                            Ditolak oleh: {{ $event->verifier->name }} ({{ $event->verified_at ? $event->verified_at->format('d M Y, H:i') : '' }})
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Event & Organizer Split Header Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col lg:flex-row gap-6 items-start justify-between">
            
            <!-- Left: Event Hero Details -->
            <div class="flex flex-col sm:flex-row gap-5 items-start flex-1 min-w-0">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200 shadow-2xs">
                    @if ($event->image)
                        <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-tr from-purple-100 to-indigo-50 flex items-center justify-center text-purple-600 font-extrabold text-2xl">
                            {{ strtoupper(substr($event->name, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <div class="space-y-2 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 text-[10px] font-extrabold uppercase">
                            {{ $event->category->name ?? 'Event' }}
                        </span>
                        <span class="text-xs font-bold text-slate-400">
                            ID Event: #{{ $event->id }}
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                        {{ $event->name }}
                    </h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1.5 text-xs text-slate-600 pt-1">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400">📅</span>
                            <span>{{ $event->event_date ? $event->event_date->format('l, d F Y') : '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400">⏱️</span>
                            <span>{{ $event->start_time ? date('H:i', strtotime($event->start_time)) : '' }} - {{ $event->end_time ? date('H:i', strtotime($event->end_time)) : '' }} WIB</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400">📍</span>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                        <div class="flex items-center gap-2 font-bold text-indigo-600">
                            <span class="text-slate-400">🎟️</span>
                            <span>{{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Tiket Gratis' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Decision Buttons -->
            <div class="flex flex-col sm:flex-row lg:flex-col gap-2 w-full lg:w-48 flex-shrink-0 pt-2 lg:pt-0">
                @if ($event->status === 'pending_review')
                    <form action="{{ route('admin.events.verification.approve', $event->id) }}" 
                          method="POST" 
                          class="w-full"
                          onsubmit="return confirm('Apakah Anda yakin dokumen surat sudah valid dan mengizinkan event ini PUBLISH ke publik?')">
                        @csrf
                        <button type="submit" 
                                class="w-full py-3 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-md shadow-emerald-600/25 transition flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Setujui & Terbitkan</span>
                        </button>
                    </form>

                    <button type="button" 
                            @click="showRejectModal = true"
                            class="w-full py-3 px-4 rounded-2xl border-2 border-rose-200 hover:bg-rose-50 hover:border-rose-300 text-rose-600 font-extrabold text-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Tolak Pengajuan</span>
                    </button>
                @elseif ($event->status === 'published')
                    <div class="w-full p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-1.5 text-center shadow-xs">
                        <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center mx-auto shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h4 class="text-xs font-black text-emerald-950">Resmi Disetujui</h4>
                        <p class="text-[11px] text-emerald-700 font-medium leading-tight">Event ini telah tayang dan dapat diakses publik.</p>
                        @if ($event->verifier)
                            <span class="text-[10px] text-slate-400 block pt-0.5">Oleh: {{ $event->verifier->name }}</span>
                        @endif
                    </div>
                @elseif ($event->status === 'rejected')
                    <div class="w-full p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 space-y-1.5 text-center shadow-xs">
                        <div class="w-8 h-8 rounded-full bg-rose-600 text-white flex items-center justify-center mx-auto shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        <h4 class="text-xs font-black text-rose-950">Pengajuan Ditolak</h4>
                        <p class="text-[11px] text-rose-700 font-medium leading-tight">Menunggu perbaikan berkas dari organizer.</p>
                        @if ($event->verifier)
                            <span class="text-[10px] text-slate-400 block pt-0.5">Oleh: {{ $event->verifier->name }}</span>
                        @endif
                    </div>
                @endif
            </div>

        </div>

        <!-- PIC & Organizer Contact Row -->
        <div class="pt-5 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4">
            
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Penyelenggara (Akun)</span>
                <span class="font-extrabold text-slate-900 text-xs sm:text-sm block">{{ $event->organizer->name ?? '-' }}</span>
                <span class="text-[11px] text-slate-500 block">{{ $event->organizer->email ?? '-' }}</span>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Penanggung Jawab (PIC) Event</span>
                <span class="font-extrabold text-slate-900 text-xs sm:text-sm block">{{ $event->pic_name ?: 'Tidak tercatat' }}</span>
                @if ($event->pic_phone)
                    @php
                        $waPhone = preg_replace('/^0/', '62', preg_replace('/[^\d]/', '', $event->pic_phone));
                    @endphp
                    <div class="flex items-center gap-2 pt-0.5">
                        <span class="text-xs font-mono text-slate-600 font-bold">{{ $event->pic_phone }}</span>
                        <a href="https://wa.me/{{ $waPhone }}?text=Halo%20{{ urlencode($event->pic_name) }},%20kami%20dari%20Tim%20Verifikasi%20PlanEvent%20mengenai%20event%20{{ urlencode($event->name) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[10px] font-extrabold transition">
                            <span>Buka WA ↗</span>
                        </a>
                    </div>
                @else
                    <span class="text-[11px] text-slate-400 italic">No kontak tidak diisi</span>
                @endif
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Catatan Pengajuan Penyelenggara</span>
                <p class="text-xs text-slate-700 italic leading-relaxed">
                    {{ $event->submission_notes ? '"' . $event->submission_notes . '"' : 'Tidak ada catatan tambahan.' }}
                </p>
            </div>

        </div>
    </div>

    <!-- Mandatory Documents Section: "admin verifikasi dia bisa membaca surat yang di upload" -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>📑 Berkas Surat & Dokumen Legalitas Wajib</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 text-xs font-extrabold">
                        {{ count($event->legal_documents ?? []) }}/4 Surat
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Klik tombol <strong>"Baca Surat"</strong> pada masing-masing dokumen di bawah ini untuk meninjau format dan tanda tangan secara langsung.
                </p>
            </div>
        </div>

        @php
            $docs = collect($event->legal_documents ?? [])->keyBy('key');
            $requiredDocs = [
                'surat_izin' => [
                    'title' => '1. Surat Permohonan Izin Kegiatan Resmi',
                    'icon' => '📑',
                    'desc' => 'Surat permohonan resmi penyelenggaraan kegiatan dari ketua panitia pelaksana/EO.',
                ],
                'surat_tempat' => [
                    'title' => '2. Surat Izin Penggunaan Tempat / Venue',
                    'icon' => '🏛️',
                    'desc' => 'Surat persetujuan dan izin pemakaian lokasi acara resmi dari pemilik tempat / pengelola venue.',
                ],
                'sptjm' => [
                    'title' => '3. Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)',
                    'icon' => '⚖️',
                    'desc' => 'Surat komitmen ketertiban, keamanan, keselamatan, dan ganti rugi bermaterai asli Rp 10.000.',
                ],
                'proposal' => [
                    'title' => '4. Proposal & Susunan Acara (Rundown) Resmi',
                    'icon' => '📋',
                    'desc' => 'Konsep teknis kegiatan acara, susunan rundown jam ke jam, serta data kepanitiaan.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($requiredDocs as $key => $meta)
                @php 
                    $docItem = $docs->get($key); 
                    $mime = $docItem['mime'] ?? 'application/pdf';
                @endphp
                <div class="bg-white rounded-3xl border-2 {{ $docItem ? 'border-indigo-100 hover:border-purple-200' : 'border-dashed border-slate-200' }} p-6 space-y-4 shadow-xs transition">
                    
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl {{ $docItem ? 'bg-purple-50 text-purple-600' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center text-2xl flex-shrink-0">
                                {{ $meta['icon'] }}
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm">{{ $meta['title'] }}</h3>
                                <p class="text-[11px] text-slate-500 leading-tight mt-0.5">{{ $meta['desc'] }}</p>
                            </div>
                        </div>

                        @if ($docItem)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold whitespace-nowrap">
                                ✓ Terunggah
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold whitespace-nowrap">
                                Belum ada berkas
                            </span>
                        @endif
                    </div>

                    @if ($docItem)
                        <!-- Document Metadata Box -->
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-slate-700 font-bold truncate max-w-[240px]" title="{{ $docItem['original_name'] ?? 'Berkas' }}">
                                    📎 {{ $docItem['original_name'] ?? 'Berkas Surat' }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-bold">
                                    {{ isset($docItem['size']) ? round($docItem['size'] / 1024) . ' KB' : '-' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-[10px] text-slate-400">
                                <span>Tipe: {{ $docItem['mime'] ?? 'file' }}</span>
                                <span>Diunggah: {{ isset($docItem['uploaded_at']) ? date('d M Y, H:i', strtotime($docItem['uploaded_at'])) : '-' }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons to Read / Preview / Download -->
                        @php
                            $safeDocUrl = route('admin.events.verification.document', [$event->id, $key]);
                        @endphp
                        <div class="flex items-center gap-2 pt-1">
                            <button type="button" 
                                    @click="openPreview('{{ $safeDocUrl }}', '{{ addslashes($meta['title']) }}', '{{ $mime }}')"
                                    class="flex-1 py-2.5 px-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs shadow-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Baca Surat di Layar</span>
                            </button>

                            <a href="{{ $safeDocUrl }}" 
                               target="_blank" 
                               class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition" 
                               title="Buka di tab baru">
                                ↗
                            </a>

                            <a href="{{ $safeDocUrl }}" 
                               class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition"
                               title="Unduh Berkas Asli">
                                📥
                            </a>
                        </div>
                    @else
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                            <p class="text-xs text-amber-700 font-bold">Surat ini belum diunggah oleh penyelenggara.</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Event tidak dapat disetujui sampai seluruh 4 surat wajib terpenuhi.</p>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>
    </div>

    <!-- Description & Rundown Tabs Overview -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-5 shadow-xs">
        <h3 class="text-base font-extrabold text-slate-900 tracking-tight">Deskripsi Acara</h3>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-2xl border border-slate-100">
            {{ $event->description }}
        </p>

        @if ($event->schedules && $event->schedules->count() > 0)
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Susunan Rundown Acara di Sistem ({{ $event->schedules->count() }} Sesi)</h4>
                <div class="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden text-xs">
                    @foreach ($event->schedules as $sched)
                        <div class="p-3.5 flex items-center justify-between hover:bg-slate-50 transition">
                            <div class="space-y-0.5">
                                <span class="font-extrabold text-slate-900">{{ $sched->title }}</span>
                                <p class="text-[11px] text-slate-500">{{ $sched->location ?: $event->location }} · {{ $sched->description ?: '-' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-indigo-50 font-bold text-indigo-700 text-[11px] whitespace-nowrap">
                                {{ date('H:i', strtotime($sched->start_time)) }} - {{ date('H:i', strtotime($sched->end_time)) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Modal Document Viewer: "admin verifikasi dia bisa membaca surat yang di upload" -->
    <div x-show="previewModal" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 overflow-hidden" 
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" 
             @click="closePreview()"></div>

        <!-- Full Viewer Container -->
        <div class="relative z-10 bg-white rounded-3xl border border-slate-200 max-w-4xl w-full h-[90vh] flex flex-col shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            
            <!-- Viewer Header -->
            <div class="p-4 px-6 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-3">
                    <span class="text-xl">📄</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900" x-text="previewTitle"></h3>
                        <p class="text-[11px] text-slate-400">Pratinjau Berkas Surat Verifikasi</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a :href="previewUrl" target="_blank" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition">
                        Buka Tab Baru ↗
                    </a>
                    <button type="button" @click="closePreview()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Viewer Body -->
            <div class="flex-1 bg-slate-900 overflow-auto flex items-center justify-center p-2">
                <template x-if="previewIsPdf">
                    <iframe :src="previewUrl" class="w-full h-full rounded-xl bg-white border-0"></iframe>
                </template>
                <template x-if="previewIsImage">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-xl shadow-lg">
                </template>
                <template x-if="!previewIsPdf && !previewIsImage">
                    <div class="text-center p-8 text-white space-y-3">
                        <span class="text-4xl block">📄</span>
                        <p class="text-sm font-bold">Berkas format DOC/DOCX tidak dapat ditampilkan langsung di browser.</p>
                        <a :href="previewUrl" download class="inline-block px-5 py-2.5 rounded-xl bg-purple-600 text-white font-bold text-xs hover:bg-purple-700 transition">
                            Unduh Dokumen untuk Membaca
                        </a>
                    </div>
                </template>
            </div>

            <!-- Viewer Footer -->
            <div class="p-3 px-6 border-t border-slate-200 bg-white flex items-center justify-between text-xs text-slate-500">
                <span>PlanEvent Verification Document Viewer</span>
                <button type="button" @click="closePreview()" class="font-bold text-slate-700 hover:underline">
                    Tutup Pratinjau
                </button>
            </div>

        </div>
    </div>

    <!-- Modal Penolakan Event dengan Dropdown Template & Catatan Opsional -->
    <div x-show="showRejectModal" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">
        
        <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity" 
             @click="showRejectModal = false"></div>

        <div class="relative z-10 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-in fade-in zoom-in-95 duration-150">
            
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 text-lg font-bold">
                        ⚠️
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Tolak Permohonan Publish Event</h3>
                        <p class="text-xs text-slate-500">Event: <span class="font-bold text-slate-800">{{ $event->name }}</span></p>
                    </div>
                </div>
                <button type="button" @click="showRejectModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.events.verification.reject', $event->id) }}" method="POST" class="space-y-4">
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
                              placeholder="Misal: Harap lampirkan surat persetujuan lokasi yang telah dibubuhi stempel pengelola gedung..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-xs sm:text-sm focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" 
                            @click="showRejectModal = false" 
                            class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold text-xs transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Konfirmasi Tolak Event</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
