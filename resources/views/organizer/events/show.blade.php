@extends('layouts.organizer')

@section('title', $event->name . ' - PlanEvent Organizer')
@section('breadcrumb', 'Detail Event')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'overview', scheduleModal: false, taskModal: false, budgetModal: false }">

    <!-- Top Back Link & Status Alerts -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <a href="{{ route('organizer.events.index') }}" 
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition group">
                <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
                <span>Kembali ke Semua Event</span>
            </a>

            @if ($event->status === 'published')
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Terverifikasi & Tayang</span>
                </span>
            @elseif ($event->status === 'ongoing')
                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold flex items-center gap-1.5 animate-pulse">
                    <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                    <span>Sedang Berlangsung (LIVE)</span>
                </span>
            @elseif ($event->status === 'pending_review' || ($event->status === 'draft' && $event->hasLegalDocuments()))
                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold flex items-center gap-1.5 animate-pulse">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Menunggu Review Admin</span>
                </span>
            @elseif ($event->status === 'rejected')
                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Publish Ditolak</span>
                </span>
            @elseif ($event->status === 'completed')
                <span class="px-3 py-1 rounded-full bg-slate-900 text-white border border-slate-800 text-xs font-bold flex items-center gap-1.5 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Event Selesai 🏁</span>
                </span>
            @else
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                    Draft
                </span>
            @endif
        </div>

        @if ($event->status === 'rejected')
            <div class="p-5 rounded-3xl bg-rose-50 border-2 border-rose-200 text-rose-900 flex flex-col sm:flex-row items-start justify-between gap-4 shadow-xs">
                <div class="flex items-start gap-3">
                    <span class="text-2xl flex-shrink-0">⚠️</span>
                    <div class="space-y-1">
                        <h4 class="text-sm font-extrabold text-rose-900">Pengajuan Publish Event Ini Ditolak Admin Verifikator</h4>
                        <p class="text-xs text-rose-700 font-bold">Alasan: {{ $event->rejection_reason }}</p>
                        @if ($event->rejection_notes)
                            <p class="text-xs text-slate-700 italic">Catatan: "{{ $event->rejection_notes }}"</p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                   class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition whitespace-nowrap self-stretch sm:self-center text-center">
                    Perbaiki Berkas Surat ↗
                </a>
            </div>
        @elseif ($event->status === 'pending_review' || ($event->status === 'draft' && $event->hasLegalDocuments()))
            <div class="p-4 rounded-3xl bg-amber-50 border border-amber-200 text-amber-900 flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3">
                    <span class="text-xl">⏳</span>
                    <p class="text-xs font-semibold text-amber-900">
                        Berkas surat sedang diperiksa oleh Admin Verifikator PlanEvent sebelum event dapat dipublikasikan ke publik.
                    </p>
                </div>
                <a href="{{ route('organizer.events.publish-request', $event->id) }}" class="text-xs font-bold text-amber-900 underline whitespace-nowrap">
                    Lihat Berkas ↗
                </a>
            </div>
        @endif
    </div>

    <!-- Event Hero Overview Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col lg:flex-row gap-6 items-start justify-between">
            
            <div class="flex flex-col sm:flex-row gap-5 items-start">
                <!-- Event Image Thumbnail -->
                <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
                    @if ($event->image)
                        <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-tr from-indigo-100 to-indigo-50 flex items-center justify-center text-indigo-500 font-extrabold text-2xl">
                            {{ strtoupper(substr($event->name, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <!-- Info Header -->
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($event->status === 'published')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                ● Tayang (Published)
                            </span>
                        @elseif ($event->status === 'ongoing')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200 animate-pulse">
                                🔴 Sedang Berlangsung
                            </span>
                        @elseif ($event->status === 'pending_review' || ($event->status === 'draft' && $event->hasLegalDocuments()))
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-amber-50 text-amber-800 border border-amber-200 animate-pulse">
                                ⏳ Menunggu Review Admin
                            </span>
                        @elseif ($event->status === 'completed')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-900 text-white border border-slate-800">
                                🏁 Selesai
                            </span>
                        @elseif ($event->status === 'rejected')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                ⚠️ Ditolak
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-100 text-slate-700">
                                Draft
                            </span>
                        @endif
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                            {{ $event->category->name ?? 'Event' }}
                        </span>
                        @if ($event->hasCertificate())
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-extrabold">
                                🎓 E-Sertifikat Aktif
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $event->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 pt-1">
                        <div class="flex items-center gap-1.5">
                            <span>📅</span>
                            <span>{{ $event->event_date ? $event->event_date->format('l, d F Y') : '-' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span>⏱️</span>
                            <span>{{ $event->start_time ? date('H:i', strtotime($event->start_time)) : '' }} - {{ $event->end_time ? date('H:i', strtotime($event->end_time)) : '' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span>📍</span>
                            <span>{{ $event->location }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 font-bold text-orange-600">
                            <span>🎟️</span>
                            <span>{{ $event->formattedPriceRange() }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 font-bold text-slate-700 bg-slate-100 px-2.5 py-0.5 rounded-lg border border-slate-200">
                            <span>👥</span>
                            <span>Kuota: {{ $event->hasQuota() ? $event->confirmedRegistrationsCount() . ' / ' . $event->quota . ' Peserta' : 'Tak Terbatas' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 w-full lg:w-auto flex-wrap">
                <a href="{{ route('organizer.events.edit', $event->id) }}" 
                   class="flex-1 lg:flex-none text-center px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl shadow-2xs transition">
                    Edit Info
                </a>

                <!-- Delete Event Button -->
                <form action="{{ route('organizer.events.destroy', $event->id) }}" 
                      method="POST" 
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Semua jadwal, tugas, tiket, dan anggaran terkait akan dihapus secara permanen.')"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-3.5 py-2.5 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 text-xs font-bold shadow-2xs transition flex items-center justify-center gap-1.5"
                            title="Hapus Event Ini">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Hapus Event</span>
                    </button>
                </form>
                
                <a href="{{ route('organizer.checkin.index', ['event_id' => $event->id]) }}" 
                   class="flex-1 lg:flex-none text-center px-4 py-2.5 bg-gradient-to-r from-slate-900 to-slate-800 hover:from-black hover:to-slate-900 text-white text-xs font-extrabold rounded-xl shadow-xs transition flex items-center justify-center gap-1.5">
                    <span>⚡ Scanner Gate</span>
                </a>

                <a href="{{ route('participant.event-detail', $event->id) }}" 
                   target="_blank"
                   class="flex-1 lg:flex-none text-center px-4 py-2.5 bg-orange-50 hover:bg-orange-100 text-orange-700 text-xs font-bold rounded-xl transition">
                    Lihat di Web ↗
                </a>

                <!-- Mulai Event Button (When Published) -->
                @if ($event->status === 'published')
                    <form action="{{ route('organizer.events.start', $event->id) }}" method="POST"
                          onsubmit="return confirm('Mulai pelaksanaan event \'{{ addslashes($event->name) }}\' sekarang? Status akan berubah menjadi Sedang Berlangsung.')"
                          class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1.5 shadow-xs cursor-pointer"
                                title="Tandai event sudah dimulai dan sedang berlangsung">
                            <span>▶ Mulai Event</span>
                        </button>
                    </form>
                @endif

                <!-- Hentikan / Selesaikan Event Button (When Published or Ongoing) -->
                @if (in_array($event->status, ['published', 'ongoing'], true))
                    <form action="{{ route('organizer.events.complete', $event->id) }}" method="POST"
                          onsubmit="return confirm('Hentikan & tandai event \'{{ addslashes($event->name) }}\' sebagai SELESAI? Pendaftaran akan ditutup dan link feedback bintang otomatis aktif untuk peserta.')"
                          class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition {{ $event->status === 'ongoing' ? 'bg-rose-600 hover:bg-rose-700 text-white animate-pulse' : 'bg-slate-900 hover:bg-black text-white' }} flex items-center gap-1.5 shadow-xs cursor-pointer"
                                title="Hentikan event jika sudah selesai">
                            <span>⏹ {{ $event->status === 'ongoing' ? 'Hentikan & Selesaikan Event' : 'Selesaikan Event' }}</span>
                        </button>
                    </form>
                @elseif ($event->status === 'completed')
                    <span class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-800 border border-slate-300 flex items-center gap-1.5">
                        <span>🏁 Event Selesai</span>
                    </span>
                @endif

                <!-- Publish / Review / Draft Action Buttons -->
                @if ($event->status === 'published')
                    <form action="{{ route('organizer.events.publish', $event->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="px-4 py-2.5 rounded-xl text-xs font-bold transition bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200">
                            Jadikan Draft
                        </button>
                    </form>
                @elseif ($event->status === 'pending_review' || ($event->status === 'draft' && $event->hasLegalDocuments()))
                    <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                       class="px-4 py-2.5 rounded-xl text-xs font-bold transition bg-amber-500 hover:bg-amber-600 text-white flex items-center gap-1.5 shadow-xs"
                       title="Event sedang dalam peninjauan verifikator admin. Klik untuk melihat berkas surat.">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>⏳ Menunggu Review</span>
                    </a>
                @elseif ($event->status === 'rejected')
                    <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                       class="px-4 py-2.5 rounded-xl text-xs font-bold transition bg-rose-600 hover:bg-rose-700 text-white flex items-center gap-1.5 shadow-xs">
                        <span>⚠️ Perbaiki Surat (Ditolak)</span>
                    </a>
                @elseif ($event->status === 'draft')
                    <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                       class="px-4 py-2.5 rounded-xl text-xs font-bold transition bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1.5 shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Ajukan Publish</span>
                    </a>
                @endif
            </div>

        </div>

        <!-- 4 Quick Stats Pills -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100 text-center">
            <div class="p-3 bg-slate-50 rounded-2xl">
                <span class="text-xs text-slate-500 font-medium block">Peserta Mendaftar</span>
                <span class="text-lg sm:text-xl font-extrabold text-slate-900 block mt-0.5">
                    {{ $event->registration->count() }} Orang
                </span>
            </div>
            <div class="p-3 bg-slate-50 rounded-2xl">
                <span class="text-xs text-slate-500 font-medium block">Sesi Rundown</span>
                <span class="text-lg sm:text-xl font-extrabold text-slate-900 block mt-0.5">
                    {{ $event->schedules->count() }} Sesi
                </span>
            </div>
            <div class="p-3 bg-slate-50 rounded-2xl">
                <span class="text-xs text-slate-500 font-medium block">Tugas Selesai</span>
                <span class="text-lg sm:text-xl font-extrabold text-slate-900 block mt-0.5">
                    {{ $event->tasks->where('status', 'completed')->count() }}/{{ $event->tasks->count() }}
                </span>
            </div>
            <div class="p-3 bg-slate-50 rounded-2xl">
                <span class="text-xs text-slate-500 font-medium block">Saldo Kas Event</span>
                <span class="text-lg sm:text-xl font-extrabold {{ $budgetBalance >= 0 ? 'text-emerald-600' : 'text-rose-600' }} block mt-0.5">
                    Rp {{ number_format($budgetBalance, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    @if ($event->status === 'completed')
        @php
            $feedbackCount = $event->feedbacks->count();
            $avgRating = $feedbackCount > 0 ? round($event->feedbacks->avg('rating'), 1) : 0;
            $feedbackShareUrl = route('participant.event-feedback.by-event', $event->id);
        @endphp
        <!-- Completed Event: Feedback Link & Rating Summary -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-5" x-data="{ copiedFb: false }">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">⭐</span>
                        <h2 class="text-base font-extrabold text-slate-900">Feedback, Rating & Evaluasi Peserta</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-black">
                            {{ $avgRating }} / 5.0 ({{ $feedbackCount }} Ulasan)
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">
                        Event telah selesai. Bagikan link feedback di bawah kepada peserta{{ $event->hasCertificate() ? ' — peserta wajib mengisi feedback untuk membuka E-Sertifikat.' : '.' }}
                    </p>
                </div>

                <div class="flex items-center gap-2 flex-shrink-0">
                    <input type="text" readonly value="{{ $feedbackShareUrl }}"
                           class="w-48 sm:w-64 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-[11px] font-mono text-slate-700 select-all outline-none">
                    <button type="button"
                            @click="navigator.clipboard.writeText('{{ $feedbackShareUrl }}'); copiedFb = true; setTimeout(() => copiedFb = false, 2000)"
                            class="px-3.5 py-2 bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs font-bold rounded-xl shadow-2xs transition cursor-pointer">
                        <span x-text="copiedFb ? '✅ Tersalin' : '📋 Salin Link'"></span>
                    </button>
                </div>
            </div>

            @if ($feedbackCount > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-72 overflow-y-auto pr-1">
                    @foreach ($event->feedbacks->sortByDesc('created_at') as $fb)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-slate-900 truncate">{{ $fb->participant->name ?? 'Peserta' }}</span>
                                <span class="text-xs font-black text-amber-500 flex-shrink-0">
                                    {{ str_repeat('★', $fb->rating) }}{{ str_repeat('☆', 5 - $fb->rating) }}
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-1.5 text-[10px] font-bold">
                                @if ($fb->event_quality)
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Pelaksanaan: {{ $fb->event_quality }}
                                    </span>
                                @endif
                                @if ($fb->expectation_match)
                                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        Ekspektasi: {{ $fb->expectation_match }}
                                    </span>
                                @endif
                            </div>
                            @if ($fb->notes)
                                <p class="text-xs text-slate-600 italic leading-relaxed">"{{ $fb->notes }}"</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6 text-xs text-slate-400">
                    Belum ada peserta yang mengirimkan feedback untuk event ini.
                </div>
            @endif
        </div>
    @endif

    <!-- Tabbed Navigation Bar -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-6 overflow-x-auto text-xs sm:text-sm font-bold pb-px">
            <button type="button" 
                    @click="activeTab = 'overview'" 
                    :class="activeTab === 'overview' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap">
                Deskripsi & Ringkasan
            </button>
            <button type="button" 
                    @click="activeTab = 'tickets'" 
                    :class="activeTab === 'tickets' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap flex items-center gap-1.5">
                <span>Jenis Tiket</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] text-slate-600">{{ $event->tickets->count() }}</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'schedules'" 
                    :class="activeTab === 'schedules' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap flex items-center gap-1.5">
                <span>Rundown Acara</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] text-slate-600">{{ $event->schedules->count() }}</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'tasks'" 
                    :class="activeTab === 'tasks' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap flex items-center gap-1.5">
                <span>Tugas Panitia</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] text-slate-600">{{ $event->tasks->count() }}</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'budgets'" 
                    :class="activeTab === 'budgets' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap flex items-center gap-1.5">
                <span>Anggaran Keuangan</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] text-slate-600">{{ $event->BudgetRecords->count() }}</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'participants'" 
                    :class="activeTab === 'participants' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap flex items-center gap-1.5">
                <span>Daftar Peserta</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-[10px] text-slate-600">{{ $event->registration->count() }}</span>
            </button>
            <button type="button" 
                    @click="activeTab = 'documents'" 
                    :class="activeTab === 'documents' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-slate-500 hover:text-slate-800'"
                    class="py-3 px-1 transition whitespace-nowrap flex items-center gap-1.5">
                <span>Berkas Surat & Legalitas</span>
                <span class="px-2 py-0.5 rounded-full {{ $event->hasLegalDocuments() ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }} text-[10px]">
                    {{ count($event->legal_documents ?? []) }}/4
                </span>
            </button>
        </nav>
    </div>

    <!-- TAB 1: OVERVIEW -->
    <div x-show="activeTab === 'overview'" class="space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900">Tentang Event Ini</h3>
            <p class="text-sm text-slate-600 font-normal leading-relaxed whitespace-pre-line">
                {{ $event->description }}
            </p>
        </div>

        <!-- Card: Rincian Jenis & Kategori Tiket -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span>🎟️</span>
                        <span>Jenis & Kategori Tiket Acara</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar tipe tiket aktif, harga, jumlah tiket terjual, dan kapasitas kuota.</p>
                </div>
                <a href="{{ route('organizer.events.edit', $event->id) }}" class="px-3.5 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#FF4F17] text-xs font-bold transition inline-flex items-center gap-1.5 shadow-2xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    <span>Edit / Koreksi Harga Tiket</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="p-3.5">Nama Jenis Tiket</th>
                            <th class="p-3.5">Harga Tiket</th>
                            <th class="p-3.5">Kuota / Kapasitas</th>
                            <th class="p-3.5">Tiket Terjual</th>
                            <th class="p-3.5">Sisa Kuota</th>
                            <th class="p-3.5">Total Pendapatan</th>
                            <th class="p-3.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach ($event->tickets as $ticket)
                            @php
                                $sold = $ticket->soldCount();
                                $income = $ticket->registrations()->where('status', 'confirmed')->sum('amount');
                                $isSold = $ticket->isSoldOut();
                            @endphp
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-3.5">
                                    <div class="space-y-0.5">
                                        <span class="font-extrabold text-slate-900 block">{{ $ticket->name }}</span>
                                        @if ($ticket->description)
                                            <span class="text-[11px] text-slate-500 block truncate max-w-xs">{{ $ticket->description }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-3.5 font-bold text-slate-900">
                                    {{ $ticket->price > 0 ? 'Rp ' . number_format($ticket->price, 0, ',', '.') : 'Gratis' }}
                                </td>
                                <td class="p-3.5 text-slate-600">
                                    {{ $ticket->quota ? $ticket->quota . ' kursi' : 'Tak terbatas' }}
                                </td>
                                <td class="p-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ $sold > 0 ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $sold }} tiket
                                    </span>
                                </td>
                                <td class="p-3.5">
                                    @if ($ticket->hasQuota())
                                        <span class="font-bold {{ $isSold ? 'text-rose-600' : 'text-emerald-600' }}">
                                            {{ $ticket->remainingQuota() }} tiket
                                        </span>
                                    @else
                                        <span class="text-slate-400">Tak terbatas</span>
                                    @endif
                                </td>
                                <td class="p-3.5 font-extrabold text-emerald-600">
                                    Rp {{ number_format($income, 0, ',', '.') }}
                                </td>
                                <td class="p-3.5 text-right">
                                    @if ($isSold)
                                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-black border border-rose-200">
                                            Habis (Sold Out)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                                            Aktif / Tersedia
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Buku Panduan Peserta (Guidebook PDF) Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-12 h-12 rounded-2xl {{ $event->hasGuidebook() ? 'bg-rose-50 text-rose-600 border border-rose-100' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center font-bold text-xs flex-shrink-0 shadow-2xs">
                    PDF
                </div>
                <div class="min-w-0">
                    <h4 class="text-sm font-bold text-slate-900">Buku Panduan Peserta (Guidebook)</h4>
                    @if ($event->hasGuidebook())
                        <p class="text-xs text-slate-500 mt-0.5 truncate max-w-md">
                            File panduan aktif: <span class="font-bold text-slate-700">{{ basename($event->guidebook_path) }}</span>
                        </p>
                    @else
                        <p class="text-xs text-slate-400 mt-0.5">Belum ada file panduan PDF yang diunggah untuk event ini.</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0 w-full sm:w-auto">
                @if ($event->hasGuidebook())
                    <a href="{{ $event->guidebook_url }}" 
                       target="_blank" 
                       download
                       class="flex-1 sm:flex-none text-center px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition inline-flex items-center justify-center gap-1.5 shadow-xs">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh PDF</span>
                    </a>
                @endif
                <a href="{{ route('organizer.events.edit', $event->id) }}" 
                   class="flex-1 sm:flex-none text-center px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition inline-flex items-center justify-center gap-1.5 shadow-2xs">
                    <span>{{ $event->hasGuidebook() ? 'Ganti PDF' : '+ Unggah Guidebook' }}</span>
                </a>
            </div>
        </div>

        <!-- Zona Bahaya: Hapus Event -->
        <div class="bg-rose-50/50 rounded-3xl border border-rose-200 p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h4 class="text-sm font-bold text-rose-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Zona Bahaya: Hapus Event</span>
                </h4>
                <p class="text-xs text-rose-700 leading-relaxed">
                    Menghapus event ini bersifat permanen. Seluruh data susunan acara, tugas tim, tiket peserta, dan anggaran yang tercatat di event ini akan dihapus.
                </p>
            </div>
            <form action="{{ route('organizer.events.destroy', $event->id) }}" 
                  method="POST" 
                  onsubmit="return confirm('PENTING: Apakah Anda benar-benar yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Tindakan ini tidak dapat dibatalkan.')" 
                  class="flex-shrink-0 w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Hapus Event Ini</span>
                </button>
            </form>
        </div>
    </div>

    <!-- TAB: TICKETS -->
    <div x-show="activeTab === 'tickets'" class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
                <h3 class="text-base font-bold text-slate-900">Manajemen Jenis Tiket & Harga</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola tipe tiket, kuota masing-masing kategori, dan koreksi kesalahan harga.</p>
            </div>
            <a href="{{ route('organizer.events.edit', $event->id) }}" class="px-4 py-2 bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs font-bold rounded-xl shadow-xs transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Edit / Tambah Tiket</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($event->tickets as $ticket)
                @php
                    $sold = $ticket->soldCount();
                    $income = $ticket->registrations()->where('status', 'confirmed')->sum('amount');
                    $isSold = $ticket->isSoldOut();
                @endphp
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="w-7 h-7 rounded-xl bg-orange-50 text-[#FF4F17] flex items-center justify-center font-black text-xs">
                                🎟️
                            </span>
                            @if ($isSold)
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-black border border-rose-200">
                                    Habis (Sold Out)
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                                    Aktif
                                </span>
                            @endif
                        </div>

                        <h4 class="text-base font-extrabold text-slate-900">{{ $ticket->name }}</h4>
                        
                        <div class="flex items-baseline gap-1">
                            @if ($ticket->price > 0)
                                <span class="text-2xl font-black text-[#FF4F17]">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-2xl font-black text-emerald-600">Gratis</span>
                            @endif
                            <span class="text-xs text-slate-400 font-semibold">/ orang</span>
                        </div>

                        @if ($ticket->description)
                            <div class="space-y-1.5 bg-slate-50 p-3 rounded-xl border border-slate-100">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Fasilitas & Benefit:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach(preg_split('/[\r\n,]+/', $ticket->description) as $perk)
                                        @if(trim($perk))
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 text-[11px] font-medium">
                                                <svg class="w-2.5 h-2.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ trim($perk) }}</span>
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between text-slate-600 font-medium">
                            <span>Kuota:</span>
                            <span class="font-bold text-slate-900">{{ $ticket->quota ? $ticket->quota . ' kursi' : 'Tak terbatas' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600 font-medium">
                            <span>Tiket Terjual:</span>
                            <span class="font-extrabold text-blue-600">{{ $sold }} tiket</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600 font-medium">
                            <span>Total Pendapatan:</span>
                            <span class="font-extrabold text-emerald-600">Rp {{ number_format($income, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- TAB 2: RUNDOWN / SCHEDULES -->
    <div x-show="activeTab === 'schedules'" class="space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Susunan Acara / Rundown</h3>
            <button type="button" 
                    @click="scheduleModal = true"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                 Tambah Sesi Acara
            </button>
        </div>

        @if ($event->schedules->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs divide-y divide-slate-100">
                @foreach ($event->schedules->sortBy('start_time') as $item)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-16 text-center font-bold text-indigo-600 text-xs bg-indigo-50 py-1.5 rounded-lg flex-shrink-0">
                                {{ date('H:i', strtotime($item->start_time)) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">{{ $item->title }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $item->description }}</p>
                                <div class="flex items-center gap-3 text-[11px] text-slate-400 mt-1">
                                    <span>📍 {{ $item->location }}</span>
                                    <span>⏱️ {{ date('H:i', strtotime($item->start_time)) }} - {{ date('H:i', strtotime($item->end_time)) }}</span>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('organizer.schedules.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus sesi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Hapus Sesi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
                <p class="text-xs text-slate-400">Belum ada sesi rundown untuk event ini.</p>
                <button type="button" @click="scheduleModal = true" class="mt-3 text-xs font-bold text-indigo-600 hover:underline">
                     Tambah sesi pertama
                </button>
            </div>
        @endif
    </div>

    <!-- TAB 3: TASKS / TUGAS PANITIA -->
    <div x-show="activeTab === 'tasks'" class="space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Manajemen Tugas Panitia</h3>
            <button type="button" 
                    @click="taskModal = true"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                + Tambah Tugas
            </button>
        </div>

        @if ($event->tasks->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($event->tasks as $task)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <h4 class="text-sm font-bold text-slate-900">{{ $task->title }}</h4>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $task->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($task->status === 'in_progress' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ str_replace('_', ' ', $task->status) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $task->description }}</p>

                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] text-slate-500">
                                <span>Progress</span>
                                <span class="font-bold">{{ $task->progress }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5">
                                <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $task->progress }}%"></div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-3 flex items-center justify-between text-xs text-slate-500">
                            <span>👤 {{ $task->assignee->name ?? 'Panitia' }}</span>
                            <form action="{{ route('organizer.tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-rose-600 text-xs">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
                <p class="text-xs text-slate-400">Belum ada tugas yang dibagikan untuk event ini.</p>
                <button type="button" @click="taskModal = true" class="mt-3 text-xs font-bold text-indigo-600 hover:underline">
                    + Buat tugas panitia
                </button>
            </div>
        @endif
    </div>

    <!-- TAB 4: BUDGET & FINANCE -->
    <div x-show="activeTab === 'budgets'" class="space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Buku Kas & Anggaran Event</h3>
            <button type="button" 
                    @click="budgetModal = true"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                 Catat Transaksi
            </button>
        </div>

        @if ($event->BudgetRecords->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Nama Transaksi</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Tipe</th>
                            <th class="p-4 text-right">Jumlah</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($event->BudgetRecords as $record)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-4 text-slate-500">{{ $record->transaction_date ? $record->transaction_date->format('d/m/Y') : '-' }}</td>
                                <td class="p-4 font-bold text-slate-900">{{ $record->transaction_name }}</td>
                                <td class="p-4 text-slate-600">{{ $record->category->name ?? '-' }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $record->type === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $record->type }}
                                    </span>
                                </td>
                                <td class="p-4 text-right font-extrabold {{ $record->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $record->type === 'income' ? '+' : '-' }} Rp {{ number_format($record->amount, 0, ',', '.') }}
                                </td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('organizer.budgets.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-600">✕</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
                <p class="text-xs text-slate-400">Belum ada catatan anggaran untuk event ini.</p>
                <button type="button" @click="budgetModal = true" class="mt-3 text-xs font-bold text-indigo-600 hover:underline">
                     Catat transaksi baru
                </button>
            </div>
        @endif
    </div>

    <!-- TAB 5: PARTICIPANTS -->
    <div x-show="activeTab === 'participants'" class="space-y-6">
        <h3 class="text-base font-bold text-slate-900">Daftar Pendaftar Tiket Event</h3>

        @if ($event->registration->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="p-4">Nama Peserta</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Jenis Tiket</th>
                            <th class="p-4">Waktu Daftar</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($event->registration as $reg)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-4 font-bold text-slate-900">{{ $reg->participant->name ?? 'Peserta' }}</td>
                                <td class="p-4 text-slate-500">{{ $reg->participant->email ?? '-' }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 text-[11px] font-bold text-slate-800 border border-slate-200">
                                        {{ $reg->ticket_name ?? ($reg->ticket->name ?? 'Tiket Masuk') }}
                                    </span>
                                </td>
                                <td class="p-4 text-slate-500">{{ ($reg->registered_at ?? $reg->created_at)?->format('d M Y · H:i') ?? '-' }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold capitalize {{ $reg->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : ($reg->status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $reg->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-right space-x-1">
                                    @if ($reg->status !== 'confirmed')
                                        <form action="{{ route('organizer.participants.status', $reg->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-bold hover:bg-emerald-100 transition">
                                                Konfirmasi
                                            </button>
                                        </form>
                                    @endif
                                    @if ($reg->status !== 'rejected')
                                        <form action="{{ route('organizer.participants.status', $reg->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-100 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
                <p class="text-xs text-slate-400">Belum ada peserta yang mendaftar ke event ini.</p>
            </div>
        @endif
    </div>

    <!-- TAB 6: LEGAL DOCUMENTS & LETTERS -->
    <div x-show="activeTab === 'documents'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Berkas Surat & Format Perizinan Acara</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Seluruh dokumen legalitas dan surat resmi yang diunggah untuk verifikasi publish event.</p>
                </div>
                <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                   class="px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Kelola & Ganti Berkas Surat</span>
                </a>
            </div>

            <!-- PIC Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                <div>
                    <span class="font-bold text-slate-400 uppercase text-[10px] block">Penanggung Jawab (PIC) Event:</span>
                    <span class="font-extrabold text-slate-800 text-sm">{{ $event->pic_name ?: '-' }}</span>
                </div>
                <div>
                    <span class="font-bold text-slate-400 uppercase text-[10px] block">Kontak WhatsApp / Telp PIC:</span>
                    <span class="font-extrabold text-slate-800 text-sm">{{ $event->pic_phone ?: '-' }}</span>
                </div>
            </div>

            <!-- Documents Grid -->
            @php
                $docs = collect($event->legal_documents ?? [])->keyBy('key');
                $standardKeys = [
                    'surat_izin' => ['title' => 'Surat Permohonan Izin Kegiatan', 'icon' => '📑'],
                    'surat_tempat' => ['title' => 'Surat Izin Penggunaan Tempat / Venue', 'icon' => '🏛️'],
                    'sptjm' => ['title' => 'SPTJM Bermaterai 10.000', 'icon' => '⚖️'],
                    'proposal' => ['title' => 'Proposal & Susunan Acara Resmi', 'icon' => '📋'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($standardKeys as $k => $info)
                    @php $item = $docs->get($k); @endphp
                    <div class="p-4 rounded-2xl border {{ $item ? 'bg-emerald-50/30 border-emerald-200' : 'bg-slate-50 border-slate-200' }} flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="text-2xl flex-shrink-0">{{ $info['icon'] }}</span>
                            <div class="min-w-0">
                                <h4 class="text-xs font-bold text-slate-800 truncate">{{ $info['title'] }}</h4>
                                @if ($item)
                                    <p class="text-[11px] text-slate-500 truncate" title="{{ $item['original_name'] ?? '' }}">
                                        {{ $item['original_name'] ?? 'Berkas Terunggah' }} · {{ isset($item['size']) ? round($item['size'] / 1024) . ' KB' : '' }}
                                    </p>
                                @else
                                    <p class="text-[11px] text-amber-600 font-semibold italic">Belum diunggah</p>
                                @endif
                            </div>
                        </div>

                        @if ($item && !empty($item['url']))
                            <a href="{{ $item['url'] }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-indigo-50 text-indigo-600 text-xs font-bold transition whitespace-nowrap shadow-2xs">
                                Baca Surat ↗
                            </a>
                        @else
                            <a href="{{ route('organizer.events.publish-request', $event->id) }}" class="px-3 py-1.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition whitespace-nowrap">
                                Unggah
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Zona Bahaya: Hapus Event -->
        <div class="bg-rose-50/50 rounded-3xl border border-rose-200 p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h4 class="text-sm font-bold text-rose-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Zona Bahaya: Hapus Event</span>
                </h4>
                <p class="text-xs text-rose-700 leading-relaxed">
                    Menghapus event ini bersifat permanen. Seluruh data susunan acara, tugas tim, tiket peserta, dan anggaran yang tercatat di event ini akan dihapus.
                </p>
            </div>
            <form action="{{ route('organizer.events.destroy', $event->id) }}" 
                  method="POST" 
                  onsubmit="return confirm('PENTING: Apakah Anda benar-benar yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Tindakan ini tidak dapat dibatalkan.')" 
                  class="flex-shrink-0 w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Hapus Event Ini</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH SESI RUNDOWN -->
    <div x-show="scheduleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-xl" @click.outside="scheduleModal = false">
            <h3 class="text-base font-bold text-slate-900">Tambah Sesi Rundown</h3>
            
            <form action="{{ route('organizer.schedules.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Judul Sesi *</label>
                    <input type="text" name="title" required placeholder="Contoh: Registrasi & Welcome Coffee" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tanggal *</label>
                        <input type="date" name="schedule_date" value="{{ $event->event_date ? $event->event_date->format('Y-m-d') : date('Y-m-d') }}" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Mulai *</label>
                        <input type="time" name="start_time" value="09:00" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Selesai *</label>
                        <input type="time" name="end_time" value="10:00" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Lokasi / Ruangan *</label>
                    <input type="text" name="location" value="{{ $event->location }}" required class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Deskripsi Sesi</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="scheduleModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700">Simpan Sesi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: TAMBAH TUGAS -->
    <div x-show="taskModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-xl" @click.outside="taskModal = false">
            <h3 class="text-base font-bold text-slate-900">Tambah Tugas Panitia</h3>
            
            <form action="{{ route('organizer.tasks.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Judul Tugas *</label>
                    <input type="text" name="title" required placeholder="Contoh: Konfirmasi sound system & mic" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tenggat Waktu *</label>
                        <input type="date" name="deadline" value="{{ $event->event_date ? $event->event_date->format('Y-m-d') : date('Y-m-d') }}" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tugaskan Kepada *</label>
                        <select name="assigned_to" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                            @foreach ($teamMembers as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Deskripsi Detail</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none"></textarea>
                </div>

                <input type="hidden" name="status" value="pending">
                <input type="hidden" name="progress" value="0">

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="taskModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: CATAT TRANSAKSI -->
    <div x-show="budgetModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-xl" @click.outside="budgetModal = false">
            <h3 class="text-base font-bold text-slate-900">Catat Transaksi Anggaran</h3>
            
            <form action="{{ route('organizer.budgets.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tipe Transaksi *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                            <option value="income">Pemasukan (Income)</option>
                            <option value="expense">Pengeluaran (Expense)</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Kategori *</label>
                        <select name="category_id" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                            @foreach ($budgetCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Nama Transaksi *</label>
                    <input type="text" name="transaction_name" required placeholder="Contoh: Tiket Masuk / Sewa Proyektor" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Nominal (Rp) *</label>
                        <input type="number" name="amount" min="0" step="1000" required placeholder="0" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tanggal *</label>
                        <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Keterangan Tambahan</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="budgetModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
