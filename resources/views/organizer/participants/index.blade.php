@extends('layouts.organizer')

@section('title', 'Peserta & Tiket - PlanEvent Organizer')
@section('breadcrumb', 'Peserta & Tiket')

@section('content')
<div class="space-y-6" x-data="{ broadcastModal: false }">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Peserta & Tiket Pendaftaran</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Kelola konfirmasi kehadiran, broadcast pengumuman, dan ekspor data peserta event.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('organizer.participants.export', array_filter(['event_id' => $eventId, 'status' => $status, 'search' => $search])) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/60 text-slate-700 hover:text-emerald-700 text-xs sm:text-sm font-bold shadow-2xs transition">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export CSV</span>
            </a>
            <button type="button"
                    @click="broadcastModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-bold shadow-xs transition active:scale-[0.98] cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                <span>Kirim Pengumuman</span>
            </button>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Status Tabs -->
        <div class="flex items-center gap-1 overflow-x-auto pb-1 md:pb-0 text-xs font-bold">
            <a href="{{ route('organizer.participants.index', array_filter(['event_id' => $eventId, 'search' => $search])) }}" 
               class="px-3 py-1.5 rounded-xl transition {{ empty($status) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('organizer.participants.index', array_filter(['status' => 'confirmed', 'event_id' => $eventId, 'search' => $search])) }}" 
               class="px-3 py-1.5 rounded-xl transition {{ $status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Confirmed ({{ $counts['confirmed'] }})
            </a>
            <a href="{{ route('organizer.participants.index', array_filter(['status' => 'pending', 'event_id' => $eventId, 'search' => $search])) }}" 
               class="px-3 py-1.5 rounded-xl transition {{ $status === 'pending' ? 'bg-amber-50 text-amber-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Pending ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('organizer.participants.index', array_filter(['status' => 'rejected', 'event_id' => $eventId, 'search' => $search])) }}" 
               class="px-3 py-1.5 rounded-xl transition {{ $status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' }}">
                Rejected ({{ $counts['rejected'] }})
            </a>
        </div>

        <!-- Filter Event & Search -->
        <form action="{{ route('organizer.participants.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <select name="event_id" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">Semua Event</option>
                @foreach ($myEvents as $ev)
                    <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>
                        {{ $ev->name }}
                    </option>
                @endforeach
            </select>

            <div class="relative w-full sm:w-60">
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}" 
                       placeholder="Cari nama / email..." 
                       class="w-full pl-8 pr-4 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition placeholder-slate-400">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            @if ($search || $eventId)
                <a href="{{ route('organizer.participants.index', array_filter(['status' => $status])) }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold">Reset</a>
            @endif
        </form>

    </div>

    <!-- Participants Table -->
    @if ($registrations->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-4">Peserta</th>
                        <th class="p-4">Event</th>
                        <th class="p-4">Jenis Tiket</th>
                        <th class="p-4">Waktu Daftar</th>
                        <th class="p-4">Pass Code Tiket</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($registrations as $reg)
                        <tr class="hover:bg-slate-50/50">
                            <!-- Peserta -->
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                        {{ strtoupper(substr($reg->participant->name ?? 'P', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h5 class="font-bold text-slate-900 block truncate">{{ $reg->participant->name ?? 'Peserta' }}</h5>
                                        <span class="text-slate-400 text-xs block truncate">{{ $reg->participant->email ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Event -->
                            <td class="p-4 font-semibold text-slate-800">
                                <span class="line-clamp-1 max-w-xs">{{ $reg->event->name ?? 'Event' }}</span>
                            </td>

                            <!-- Jenis Tiket -->
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-bold text-slate-800 text-xs border border-slate-200 whitespace-nowrap">
                                    {{ $reg->ticket_name ?? ($reg->ticket->name ?? 'Tiket Masuk') }}
                                </span>
                            </td>

                            <!-- Tanggal -->
                            <td class="p-4 text-slate-500 whitespace-nowrap">
                                {{ ($reg->registered_at ?? $reg->created_at)?->format('d M Y · H:i') ?? '-' }}
                            </td>

                            <!-- Pass Code -->
                            <td class="p-4">
                                @if ($reg->eventPass)
                                    <span class="px-2.5 py-1 rounded-lg bg-indigo-50 font-mono text-indigo-700 text-xs font-bold border border-indigo-100">
                                        {{ $reg->eventPass->pass_code }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs italic">Menunggu konfirmasi</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $reg->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : ($reg->status === 'pending' ? 'bg-amber-50 text-amber-700 border border-amber-200/60' : 'bg-rose-50 text-rose-700 border border-rose-200/60') }}">
                                    {{ $reg->status }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="p-4 text-right space-x-1.5 whitespace-nowrap">
                                @if ($reg->status !== 'confirmed')
                                    <form action="{{ route('organizer.participants.status', $reg->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold shadow-2xs transition">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @endif

                                @if ($reg->status !== 'rejected')
                                    <form action="{{ route('organizer.participants.status', $reg->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold shadow-2xs transition">
                                            Tolak
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $registrations->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <h3 class="text-base font-bold text-slate-800">Tidak ada data peserta ditemukan</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Peserta yang mendaftar ke event Anda akan muncul di halaman ini.</p>
        </div>
    @endif

    <!-- Broadcast Announcement Modal -->
    <div x-show="broadcastModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         @keydown.escape.window="broadcastModal = false">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden" @click.away="broadcastModal = false">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Kirim Pengumuman ke Peserta</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pesan akan masuk langsung ke halaman Notifikasi seluruh peserta target.</p>
                </div>
                <button type="button" @click="broadcastModal = false" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('organizer.participants.broadcast') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Pilih Event Tujuan *</label>
                    <select name="event_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-[#FF4F17] outline-none">
                        @if ($myEvents->isEmpty())
                            <option value="">Belum ada event tersedia</option>
                        @else
                            @foreach ($myEvents as $ev)
                                <option value="{{ $ev->id }}" {{ $eventId == $ev->id ? 'selected' : '' }}>{{ $ev->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Target Penerima *</label>
                    <select name="target_status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-[#FF4F17] outline-none">
                        <option value="confirmed">Peserta Terkonfirmasi (Confirmed)</option>
                        <option value="all">Semua Pendaftar Aktif (Confirmed & Pending)</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Judul Pengumuman *</label>
                    <input type="text" name="title" maxlength="120" required placeholder="Contoh: Perubahan Lokasi Ruangan / Info Registrasi Ulang" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-[#FF4F17] outline-none">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-800">Isi Pesan Pengumuman *</label>
                    <textarea name="message" rows="4" maxlength="2000" required placeholder="Tuliskan informasi penting untuk peserta event Anda..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs sm:text-sm resize-none focus:ring-2 focus:ring-[#FF4F17] outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="broadcastModal = false" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" {{ $myEvents->isEmpty() ? 'disabled' : '' }} class="px-5 py-2 bg-[#FF4F17] hover:bg-[#E03E0B] disabled:opacity-50 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">Kirim Sekarang</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
