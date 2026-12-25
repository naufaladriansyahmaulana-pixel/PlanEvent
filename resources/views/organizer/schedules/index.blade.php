@extends('layouts.organizer')

@section('title', 'Rundown & Jadwal Acara - PlanEvent Organizer')
@section('breadcrumb', 'Rundown & Jadwal')

@section('content')
<div class="space-y-6" x-data="{ addModal: false }">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Rundown & Jadwal Acara</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Susun jadwal dan urutan kegiatan per sesi untuk kelancaran pelaksanaan event.</p>
        </div>
        <button type="button" 
                @click="addModal = true"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span> Tambah Sesi Acara</span>
        </button>
    </div>

    <!-- Filter by Event Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('organizer.schedules.index') }}" method="GET" class="flex items-center gap-3">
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
            Total Sesi: <strong class="text-slate-900">{{ $schedules->count() }}</strong>
        </span>
    </div>

    <!-- Schedules Timeline List -->
    @if ($schedules->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
            <div class="relative pl-6 sm:pl-8 space-y-8 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-indigo-100">
                @foreach ($schedules as $session)
                    <div class="relative group">
                        <!-- Timeline Dot -->
                        <div class="absolute -left-6 sm:-left-8 top-1 w-6 h-6 rounded-full bg-white border-2 border-indigo-600 flex items-center justify-center shadow-xs">
                            <div class="w-2 h-2 rounded-full bg-indigo-600"></div>
                        </div>

                        <!-- Card Content -->
                        <div class="bg-slate-50 hover:bg-indigo-50/30 border border-slate-200/70 rounded-2xl p-4 sm:p-5 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-md bg-indigo-100 text-indigo-700 text-xs font-extrabold">
                                        {{ date('H:i', strtotime($session->start_time)) }} - {{ date('H:i', strtotime($session->end_time)) }}
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-500 bg-white px-2 py-0.5 rounded-md border border-slate-200/60">
                                        {{ $session->event->name ?? 'Event' }}
                                    </span>
                                    <span class="text-[11px] text-slate-400">
                                        📅 {{ $session->schedule_date ? date('d M Y', strtotime($session->schedule_date)) : '' }}
                                    </span>
                                </div>

                                <h3 class="text-base font-bold text-slate-900">{{ $session->title }}</h3>
                                
                                @if ($session->description)
                                    <p class="text-xs text-slate-600 leading-relaxed max-w-2xl">{{ $session->description }}</p>
                                @endif

                                <div class="text-xs text-slate-500 font-medium pt-0.5 flex items-center gap-1.5">
                                    <span>📍 Ruangan / Lokasi:</span>
                                    <strong class="text-slate-800">{{ $session->location }}</strong>
                                </div>
                            </div>

                            <!-- Delete Action -->
                            <form action="{{ route('organizer.schedules.destroy', $session->id) }}" method="POST" onsubmit="return confirm('Hapus sesi ini dari rundown?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-rose-50 text-slate-400 hover:text-rose-600 shadow-2xs transition"
                                        title="Hapus Sesi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h3 class="text-base font-bold text-slate-800">Belum ada rundown acara</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Tambahkan susunan acara pertama untuk memandu kelancaran event Anda.</p>
            <button type="button" 
                    @click="addModal = true"
                    class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition">
                <span> Tambah Sesi Acara</span>
            </button>
        </div>
    @endif

    <!-- MODAL: TAMBAH SESI RUNDOWN -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-xl" @click.outside="addModal = false">
            <h3 class="text-base font-bold text-slate-900">Tambah Sesi Rundown Baru</h3>
            
            <form action="{{ route('organizer.schedules.store') }}" method="POST" class="space-y-4">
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

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Judul Sesi Acara *</label>
                    <input type="text" name="title" required placeholder="Contoh: Keynote Speech: Masa Depan AI" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Tanggal *</label>
                        <input type="date" name="schedule_date" value="{{ date('Y-m-d') }}" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Mulai *</label>
                        <input type="time" name="start_time" value="09:00" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-800">Selesai *</label>
                        <input type="time" name="end_time" value="10:30" required class="w-full px-2.5 py-2 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Lokasi / Ruangan *</label>
                    <input type="text" name="location" required placeholder="Contoh: Main Stage / Hall B" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Deskripsi / Catatan Sesi</label>
                    <textarea name="description" rows="2" placeholder="Catatan narasumber, perlengkapan yang disiapkan..." class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="addModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700">Simpan Sesi</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
