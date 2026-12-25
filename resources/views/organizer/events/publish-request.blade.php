@extends('layouts.organizer')

@section('title', 'Verifikasi Surat & Izin Publish Event - ' . $event->name)
@section('breadcrumb', 'Verifikasi & Izin Publish Event')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Back Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('organizer.events.show', $event->id) }}" 
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-900 transition group">
            <span class="group-hover:-translate-x-1 transition-transform">←</span>
            <span>Kembali ke Detail Event</span>
        </a>

        <div class="flex items-center gap-2">
            <!-- Delete Event Button -->
            <form action="{{ route('organizer.events.destroy', $event->id) }}" 
                  method="POST" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Semua berkas dan data terkait akan dihapus secara permanen.')"
                  class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-3 py-1.5 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 text-xs font-bold shadow-2xs transition flex items-center gap-1.5"
                        title="Hapus Event Ini">
                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Hapus Event</span>
                </button>
            </form>

            @if ($event->status === 'published')
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Telah Disetujui & Tayang</span>
                </span>
            @elseif ($event->status === 'pending_review')
                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold flex items-center gap-1.5 animate-pulse">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Sedang Ditinjau Admin</span>
                </span>
            @elseif ($event->status === 'rejected')
                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Pengajuan Ditolak</span>
                </span>
            @else
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                    Draft (Belum Diajukan)
                </span>
            @endif
        </div>
    </div>

    <!-- Alert Status Penolakan (Jika Ada) -->
    @if ($event->status === 'rejected')
        <div class="p-5 sm:p-6 rounded-3xl bg-rose-50 border-2 border-rose-200 text-rose-900 space-y-3 shadow-xs">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 text-xl font-bold">
                    ⚠️
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-rose-900">
                        Pengajuan Penerbitan Event Ini Belum Disetujui Admin
                    </h3>
                    <p class="text-xs sm:text-sm text-rose-700 font-medium leading-relaxed">
                        Mohon perbaiki berkas surat-surat resmi sesuai catatan di bawah ini, kemudian unggah kembali untuk diverifikasi ulang oleh tim verifikator PlanEvent.
                    </p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-white/80 border border-rose-200/80 space-y-2 text-xs sm:text-sm">
                <div>
                    <span class="font-bold text-slate-600 uppercase text-[11px] block">Alasan Penolakan:</span>
                    <span class="font-extrabold text-rose-700">{{ $event->rejection_reason }}</span>
                </div>
                @if ($event->rejection_notes)
                    <div class="pt-2 border-t border-rose-100">
                        <span class="font-bold text-slate-600 uppercase text-[11px] block">Catatan Tambahan Verifikator:</span>
                        <p class="text-slate-800 italic mt-0.5 whitespace-pre-line">{{ $event->rejection_notes }}</p>
                    </div>
                @endif
                @if ($event->verified_at)
                    <div class="pt-1 text-[11px] text-slate-400">
                        Ditinjau pada: {{ $event->verified_at->format('d M Y, H:i') }} WIB
                    </div>
                @endif
            </div>
        </div>
    @elseif ($event->status === 'pending_review')
        <div class="p-5 sm:p-6 rounded-3xl bg-amber-50 border-2 border-amber-200 text-amber-900 space-y-2 shadow-xs">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 text-xl font-bold">
                    ⏳
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-amber-950">
                        Berkas Surat Sedang Ditinjau oleh Tim Verifikator
                    </h3>
                    <p class="text-xs sm:text-sm text-amber-800 font-medium leading-relaxed">
                        Terima kasih telah melampirkan berkas permohonan. Admin verifikator kami sedang membaca dan memverifikasi keabsahan surat-surat event Anda. Anda tetap dapat mengunggah berkas pengganti di bawah jika ada dokumen terbaru.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Event Summary Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 flex flex-col sm:flex-row items-center gap-5 shadow-xs">
        <div class="w-20 h-20 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
            @if ($event->image)
                <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-indigo-50 flex items-center justify-center text-indigo-500 font-extrabold text-xl">
                    {{ strtoupper(substr($event->name, 0, 2)) }}
                </div>
            @endif
        </div>
        <div class="space-y-1 flex-1 text-center sm:text-left">
            <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                {{ $event->category->name ?? 'Event' }}
            </span>
            <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                {{ $event->name }}
            </h2>
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 text-xs text-slate-500">
                <span>📅 {{ $event->event_date ? $event->event_date->format('d M Y') : '-' }}</span>
                <span>📍 {{ $event->location }}</span>
                <span class="font-bold text-indigo-600">🎟️ {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}</span>
            </div>
        </div>
    </div>

    <!-- Instructions & Format Templates Banner -->
    <div class="bg-gradient-to-br from-indigo-900 via-indigo-950 to-slate-900 text-white rounded-3xl p-6 sm:p-8 space-y-5 shadow-xl relative overflow-hidden">
        <div class="relative z-10 space-y-2">
            <span class="px-3 py-1 rounded-full bg-indigo-500/30 text-indigo-300 text-xs font-bold border border-indigo-400/30 uppercase tracking-wider">
                Persyaratan Wajib Publikasi Event
            </span>
            <h3 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                Validasi Berkas Surat & Perizinan Acara
            </h3>
            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                Untuk menjamin keamanan peserta, legalitas kegiatan, dan kepercayaan publik, seluruh penyelenggara wajib melampirkan <strong>4 format surat resmi</strong> sebelum event dapat disetujui untuk terbit di platform PlanEvent.
            </p>
        </div>

        <!-- Download Template Action Pills -->
        <div class="relative z-10 pt-2 border-t border-white/10 space-y-3">
            <span class="text-xs font-bold text-indigo-200 block">
                📥 Unduh Format / Template Surat Resmi (Tinggal Isi & Tanda Tangan):
            </span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="{{ route('organizer.events.template', 'surat_izin') }}" 
                   class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-semibold transition group">
                    <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 group-hover:scale-105 transition-transform">📄</span>
                    <div class="min-w-0">
                        <span class="font-bold block truncate">1. Template Surat Izin</span>
                        <span class="text-[10px] text-indigo-200">Format Permohonan Acara</span>
                    </div>
                </a>

                <a href="{{ route('organizer.events.template', 'surat_tempat') }}" 
                   class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-semibold transition group">
                    <span class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 group-hover:scale-105 transition-transform">🏛️</span>
                    <div class="min-w-0">
                        <span class="font-bold block truncate">2. Template Izin Venue</span>
                        <span class="text-[10px] text-purple-200">Persetujuan Lokasi Acara</span>
                    </div>
                </a>

                <a href="{{ route('organizer.events.template', 'sptjm') }}" 
                   class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-semibold transition group">
                    <span class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center text-sm font-bold flex-shrink-0 group-hover:scale-105 transition-transform">⚖️</span>
                    <div class="min-w-0">
                        <span class="font-bold block truncate">3. Format SPTJM Materai</span>
                        <span class="text-[10px] text-amber-200">Pernyataan Tanggung Jawab</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Form Pengajuan Verifikasi & Upload Surat -->
    <form action="{{ route('organizer.events.publish-submit', $event->id) }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-6">
        @csrf

        @php
            $existingDocs = collect($event->legal_documents ?? [])->keyBy('key');
        @endphp

        <!-- Section 1: Data PIC Penanggung Jawab Event -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-5 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-7 h-7 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs font-extrabold">1</span>
                    <span>Data Penanggung Jawab Event (PIC)</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Admin verifikator akan menghubungi kontak PIC ini jika diperlukan konfirmasi mendadak atau pengecekan berkas lapangan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Nama PIC -->
                <div class="space-y-1.5">
                    <label for="pic_name" class="block text-xs font-bold text-slate-800">
                        Nama Lengkap Penanggung Jawab <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="pic_name" 
                           name="pic_name" 
                           required 
                           value="{{ old('pic_name', $event->pic_name ?? Auth::user()->name) }}" 
                           placeholder="Misal: Budi Santoso, S.Kom"
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition @error('pic_name') border-rose-500 @enderror">
                    @error('pic_name')
                        <p class="text-xs text-rose-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No Telepon / WA PIC -->
                <div class="space-y-1.5">
                    <label for="pic_phone" class="block text-xs font-bold text-slate-800">
                        Nomor HP / WhatsApp Aktif <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="pic_phone" 
                           name="pic_phone" 
                           required 
                           value="{{ old('pic_phone', $event->pic_phone ?? Auth::user()->phone ?? '') }}" 
                           placeholder="Misal: 081234567890"
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition @error('pic_phone') border-rose-500 @enderror">
                    @error('pic_phone')
                        <p class="text-xs text-rose-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Catatan Pengajuan (Opsional) -->
            <div class="space-y-1.5 pt-2">
                <label for="submission_notes" class="block text-xs font-bold text-slate-800 flex items-center justify-between">
                    <span>Catatan Tambahan untuk Admin Verifikator</span>
                    <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <textarea id="submission_notes" 
                          name="submission_notes" 
                          rows="2" 
                          placeholder="Misal: Surat izin dari kepolisian setempat sedang dalam proses cetak nomor registrasi..."
                          class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-900 text-xs sm:text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition resize-none">{{ old('submission_notes', $event->submission_notes) }}</textarea>
            </div>
        </div>

        <!-- Section 2: Upload 4 Surat Wajib -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-7 h-7 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs font-extrabold">2</span>
                    <span>Format Surat-Surat Wajib Diunggah</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Format file yang didukung: PDF, JPG, PNG, DOC, atau DOCX (Maksimal 10 MB per berkas).
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- 1. Surat Permohonan Izin Kegiatan -->
                @php $doc1 = $existingDocs->get('surat_izin'); @endphp
                <div class="p-5 rounded-2xl border {{ $doc1 ? 'bg-emerald-50/40 border-emerald-200' : 'bg-slate-50 border-slate-200' }} space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">📑</span>
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">
                                    1. Surat Izin Penyelenggaraan Acara <span class="text-rose-500">*</span>
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    Surat permohonan resmi panitia bertanda tangan & stempel.
                                </p>
                            </div>
                        </div>
                        @if ($doc1)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                Terunggah
                            </span>
                        @endif
                    </div>

                    @if ($doc1)
                        <div class="p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between text-xs">
                            <span class="truncate max-w-[200px] font-semibold text-slate-700" title="{{ $doc1['original_name'] ?? 'Dokumen' }}">
                                📎 {{ $doc1['original_name'] ?? 'Berkas Surat Izin' }}
                            </span>
                            <a href="{{ $doc1['url'] ?? '#' }}" target="_blank" class="text-indigo-600 hover:underline font-bold text-[11px]">
                                Lihat ↗
                            </a>
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">
                            {{ $doc1 ? 'Ganti Berkas (Opsional):' : 'Pilih Berkas Surat:' }}
                        </label>
                        <input type="file" 
                               name="doc_surat_izin" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                               {{ $doc1 ? '' : 'required' }}
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        @error('doc_surat_izin')
                            <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 2. Surat Izin Tempat / Venue -->
                @php $doc2 = $existingDocs->get('surat_tempat'); @endphp
                <div class="p-5 rounded-2xl border {{ $doc2 ? 'bg-emerald-50/40 border-emerald-200' : 'bg-slate-50 border-slate-200' }} space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">🏛️</span>
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">
                                    2. Surat Izin Tempat / Venue <span class="text-rose-500">*</span>
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    Persetujuan tertulis pemakaian lokasi dari pemilik/pengelola gedung.
                                </p>
                            </div>
                        </div>
                        @if ($doc2)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                Terunggah
                            </span>
                        @endif
                    </div>

                    @if ($doc2)
                        <div class="p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between text-xs">
                            <span class="truncate max-w-[200px] font-semibold text-slate-700" title="{{ $doc2['original_name'] ?? 'Dokumen' }}">
                                📎 {{ $doc2['original_name'] ?? 'Berkas Izin Venue' }}
                            </span>
                            <a href="{{ $doc2['url'] ?? '#' }}" target="_blank" class="text-indigo-600 hover:underline font-bold text-[11px]">
                                Lihat ↗
                            </a>
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">
                            {{ $doc2 ? 'Ganti Berkas (Opsional):' : 'Pilih Berkas Surat:' }}
                        </label>
                        <input type="file" 
                               name="doc_surat_tempat" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                               {{ $doc2 ? '' : 'required' }}
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        @error('doc_surat_tempat')
                            <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 3. Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Bermaterai -->
                @php $doc3 = $existingDocs->get('sptjm'); @endphp
                <div class="p-5 rounded-2xl border {{ $doc3 ? 'bg-emerald-50/40 border-emerald-200' : 'bg-slate-50 border-slate-200' }} space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">⚖️</span>
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">
                                    3. Format SPTJM Bermaterai 10.000 <span class="text-rose-500">*</span>
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    Surat komitmen keamanan, ketertiban, dan keselamatan bertanda tangan.
                                </p>
                            </div>
                        </div>
                        @if ($doc3)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                Terunggah
                            </span>
                        @endif
                    </div>

                    @if ($doc3)
                        <div class="p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between text-xs">
                            <span class="truncate max-w-[200px] font-semibold text-slate-700" title="{{ $doc3['original_name'] ?? 'Dokumen' }}">
                                📎 {{ $doc3['original_name'] ?? 'Berkas SPTJM' }}
                            </span>
                            <a href="{{ $doc3['url'] ?? '#' }}" target="_blank" class="text-indigo-600 hover:underline font-bold text-[11px]">
                                Lihat ↗
                            </a>
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">
                            {{ $doc3 ? 'Ganti Berkas (Opsional):' : 'Pilih Berkas Surat:' }}
                        </label>
                        <input type="file" 
                               name="doc_sptjm" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                               {{ $doc3 ? '' : 'required' }}
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        @error('doc_sptjm')
                            <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 4. Proposal & Susunan Acara Resmi -->
                @php $doc4 = $existingDocs->get('proposal'); @endphp
                <div class="p-5 rounded-2xl border {{ $doc4 ? 'bg-emerald-50/40 border-emerald-200' : 'bg-slate-50 border-slate-200' }} space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="text-2xl">📋</span>
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">
                                    4. Proposal & Rundown Acara Resmi <span class="text-rose-500">*</span>
                                </h4>
                                <p class="text-[11px] text-slate-500">
                                    Konsep teknis acara, rundown per sesi, serta susunan kepanitiaan.
                                </p>
                            </div>
                        </div>
                        @if ($doc4)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                Terunggah
                            </span>
                        @endif
                    </div>

                    @if ($doc4)
                        <div class="p-2.5 rounded-xl bg-white border border-emerald-200/80 flex items-center justify-between text-xs">
                            <span class="truncate max-w-[200px] font-semibold text-slate-700" title="{{ $doc4['original_name'] ?? 'Dokumen' }}">
                                📎 {{ $doc4['original_name'] ?? 'Berkas Proposal' }}
                            </span>
                            <a href="{{ $doc4['url'] ?? '#' }}" target="_blank" class="text-indigo-600 hover:underline font-bold text-[11px]">
                                Lihat ↗
                            </a>
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">
                            {{ $doc4 ? 'Ganti Berkas (Opsional):' : 'Pilih Berkas Surat:' }}
                        </label>
                        <input type="file" 
                               name="doc_proposal" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                               {{ $doc4 ? '' : 'required' }}
                               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        @error('doc_proposal')
                            <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        <!-- Submit & Terms Agreement -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-4 shadow-xs">
            <div class="flex items-start gap-3">
                <input type="checkbox" 
                       id="agree_terms" 
                       required 
                       class="mt-1 rounded text-indigo-600 focus:ring-indigo-500">
                <label for="agree_terms" class="text-xs text-slate-600 leading-relaxed font-medium">
                    Saya menyatakan bahwa seluruh format surat dan dokumen yang diunggah adalah <strong>asli, sah, dan dapat dipertanggungjawabkan di hadapan hukum</strong>. Saya memahami bahwa admin verifikator PlanEvent berhak menolak atau mencabut izin publikasi acara apabila ditemukan ketidaksesuaian dokumen.
                </label>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('organizer.events.show', $event->id) }}" 
                   class="w-full sm:w-auto px-5 py-3 rounded-2xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition text-center">
                    Batal & Simpan Sebagai Draft
                </a>

                <button type="submit" 
                        class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 text-white text-xs sm:text-sm font-extrabold shadow-lg shadow-indigo-600/25 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Ajukan Verifikasi & Terbitkan Event</span>
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
