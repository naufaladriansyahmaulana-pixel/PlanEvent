@extends('layouts.organizer')

@section('title', 'Events - PlanEvent Organizer')
@section('breadcrumb', 'Events')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Event</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Kelola seluruh event, status publikasi, dan peserta Anda.</p>
        </div>
        <a href="{{ route('organizer.events.create') }}" 
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span> Buat Event Baru</span>
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-3 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
        
        <!-- Status Tabs -->
        <div class="flex flex-wrap lg:flex-nowrap items-center gap-0.5 xl:gap-1 text-[11px] font-bold">
            <a href="{{ route('organizer.events.index') }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ empty($status) ? 'bg-[#FFF5F2] text-[#FF4F17]' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Semua ({{ $allCount }})
            </a>
            <a href="{{ route('organizer.events.index', ['status' => 'published']) }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ $status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Tayang ({{ $publishedCount }})
            </a>
            <a href="{{ route('organizer.events.index', ['status' => 'ongoing']) }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ $status === 'ongoing' ? 'bg-rose-50 text-rose-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Berlangsung ({{ $ongoingCount ?? 0 }})
            </a>
            <a href="{{ route('organizer.events.index', ['status' => 'pending_review']) }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ $status === 'pending_review' ? 'bg-amber-50 text-amber-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Review ({{ $pendingCount ?? 0 }})
            </a>
            <a href="{{ route('organizer.events.index', ['status' => 'rejected']) }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ $status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Ditolak ({{ $rejectedCount ?? 0 }})
            </a>
            <a href="{{ route('organizer.events.index', ['status' => 'draft']) }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ $status === 'draft' ? 'bg-slate-100 text-slate-800' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Draft ({{ $draftCount }})
            </a>
            <a href="{{ route('organizer.events.index', ['status' => 'completed']) }}" 
               class="px-2 py-1.5 rounded-lg whitespace-nowrap transition {{ $status === 'completed' ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Selesai ({{ $completedCount ?? 0 }})
            </a>
        </div>

        <!-- Search Bar Form -->
        <form action="{{ route('organizer.events.index') }}" method="GET" class="flex items-center gap-2 w-full lg:w-44 xl:w-48 shrink-0">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative w-full">
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}" 
                       placeholder="Cari nama event..." 
                       class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#FF4F17]/30 focus:border-[#FF4F17] outline-none transition placeholder-slate-400">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            @if ($search)
                <a href="{{ route('organizer.events.index', ['status' => $status]) }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold">Clear</a>
            @endif
        </form>

    </div>

    <!-- Events Grid -->
    @if ($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($events as $event)
                <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between">
                    
                    <div>
                        <!-- Event Banner Image -->
                        <div class="relative h-44 bg-slate-100 overflow-hidden">
                            @if ($event->image)
                                <img src="{{ asset('images/' . $event->image) }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-tr from-indigo-100 to-indigo-50 flex items-center justify-center text-indigo-400 font-extrabold text-2xl">
                                    {{ strtoupper(substr($event->name, 0, 2)) }}
                                </div>
                            @endif

                            <!-- Status Badge Overlay -->
                            <div class="absolute top-3 right-3">
                                @if ($event->status === 'published')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs bg-emerald-500 text-white">
                                        Tayang
                                    </span>
                                @elseif ($event->status === 'ongoing')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs bg-rose-600 text-white animate-pulse">
                                        ● Berlangsung
                                    </span>
                                @elseif ($event->status === 'pending_review' || ($event->status === 'draft' && $event->hasLegalDocuments()))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs bg-amber-500 text-slate-950 animate-pulse">
                                        Review
                                    </span>
                                @elseif ($event->status === 'rejected')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs bg-rose-600 text-white">
                                        Ditolak
                                    </span>
                                @elseif ($event->status === 'completed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs bg-slate-900 text-white">
                                        🏁 Selesai
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs bg-slate-700 text-white">
                                        Draft
                                    </span>
                                @endif
                            </div>

                            <!-- Category Badge -->
                            <div class="absolute bottom-3 left-3">
                                <span class="px-2.5 py-0.5 rounded-lg bg-black/50 text-white text-[11px] font-bold backdrop-blur-xs">
                                    {{ $event->category->name ?? 'Event' }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-5 space-y-3">
                            <h3 class="text-base font-bold text-slate-900 tracking-tight line-clamp-1">
                                {{ $event->name }}
                            </h3>

                            <p class="text-xs text-slate-500 font-normal line-clamp-2 leading-relaxed">
                                {{ $event->description }}
                            </p>

                            <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs text-slate-600 font-medium">
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400">📅</span>
                                    <span>{{ $event->event_date ? $event->event_date->format('d M Y') : '-' }} · {{ $event->start_time ? date('H:i', strtotime($event->start_time)) : '' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400">📍</span>
                                    <span class="truncate">{{ $event->location }}</span>
                                </div>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="font-bold text-[#FF4F17]">
                                        {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                                    </span>
                                    <span class="text-slate-600 font-bold text-[11px] bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200">
                                        👥 {{ $event->confirmedRegistrationsCount() }}{{ $event->hasQuota() ? '/' . $event->quota : '' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('organizer.events.show', $event->id) }}" 
                           class="flex-1 text-center py-2 px-3 rounded-xl bg-white border border-slate-200 hover:bg-orange-50 hover:text-orange-600 text-xs font-bold text-slate-700 shadow-2xs transition">
                            Kelola
                        </a>

                        <a href="{{ route('organizer.events.edit', $event->id) }}" 
                           class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 shadow-2xs transition"
                           title="Edit Event">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>

                        @if ($event->status !== 'completed')
                            <!-- Selesaikan Event Quick Action -->
                            <form action="{{ route('organizer.events.complete', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('Tandai event \'{{ addslashes($event->name) }}\' sebagai SELESAI? Pendaftaran peserta otomatis ditutup.')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-900 hover:text-white text-slate-700 shadow-2xs transition"
                                        title="Selesaikan Event (Tutup Pendaftaran)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </button>
                            </form>
                        @endif

                        @if ($event->status === 'published')
                            <!-- Toggle Unpublish -->
                            <form action="{{ route('organizer.events.publish', $event->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-amber-600 shadow-2xs transition"
                                        title="Ubah ke Draft (Nonaktifkan)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </form>
                        @elseif ($event->status === 'completed')
                            <span class="p-2 rounded-xl bg-slate-100 border border-slate-300 text-slate-800 text-[10px] font-extrabold" title="Event ini telah selesai diselenggarakan">
                                🏁 Selesai
                            </span>
                        @elseif ($event->status === 'pending_review' || ($event->status === 'draft' && $event->hasLegalDocuments()))
                            <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                               class="p-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 shadow-2xs transition"
                               title="Sedang Ditinjau Admin (Klik untuk periksa surat)">
                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </a>
                        @elseif ($event->status === 'rejected')
                            <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                               class="p-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 shadow-2xs transition"
                               title="Ditolak: Perbaiki Berkas Surat">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </a>
                        @elseif ($event->status === 'draft')
                            <a href="{{ route('organizer.events.publish-request', $event->id) }}" 
                               class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-emerald-50 text-emerald-600 shadow-2xs transition"
                               title="Ajukan Verifikasi & Terbitkan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </a>
                        @endif

                        <!-- Delete Event -->
                        <form action="{{ route('organizer.events.destroy', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event \'{{ addslashes($event->name) }}\'? Semua data jadwal, tugas, tiket, dan anggaran terkait akan dihapus secara permanen.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="p-2 rounded-xl bg-white border border-slate-200 hover:border-rose-300 hover:bg-rose-50 text-slate-400 hover:text-rose-600 shadow-2xs transition"
                                    title="Hapus Event">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $events->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <h3 class="text-base font-bold text-slate-800">Tidak ada event ditemukan</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Coba ubah filter pencarian atau buat event baru.</p>
            <a href="{{ route('organizer.events.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition">
                <span>+ Buat Event Baru</span>
            </a>
        </div>
    @endif

</div>
@endsection
