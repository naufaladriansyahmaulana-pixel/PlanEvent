@extends('layouts.admin')

@section('title', 'Manajemen Tiket Aduan CS - Admin Portal PlanEvent')
@section('page_title', 'Pusat Manajemen Tiket Aduan & Eskalasi CS')
@section('page_subtitle', 'Pantau, delegasikan penanganan ke tim admin terkait, dan selesaikan kendala akun/tiket pengguna.')

@section('content')
<div class="space-y-6">

    <!-- Metrics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-xs">
            <span class="text-xs font-bold text-slate-400 block uppercase tracking-wider">Total Tiket</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $counts['all'] }}</span>
        </div>
        <div class="bg-white p-4 rounded-3xl border border-amber-200/80 bg-amber-50/20 shadow-xs">
            <span class="text-xs font-bold text-amber-600 block uppercase tracking-wider">Menunggu Penanganan</span>
            <span class="text-2xl font-black text-amber-600 mt-1 block">{{ $counts['open'] }}</span>
        </div>
        <div class="bg-white p-4 rounded-3xl border border-indigo-200/80 bg-indigo-50/20 shadow-xs">
            <span class="text-xs font-bold text-indigo-600 block uppercase tracking-wider">Sedang Ditangani</span>
            <span class="text-2xl font-black text-indigo-600 mt-1 block">{{ $counts['in_progress'] }}</span>
        </div>
        <div class="bg-white p-4 rounded-3xl border border-emerald-200/80 bg-emerald-50/20 shadow-xs">
            <span class="text-xs font-bold text-emerald-600 block uppercase tracking-wider">Selesai / Teratasi</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $counts['resolved'] }}</span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Status Filter Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 text-xs font-bold">
            <a href="{{ route('admin.cs.tickets.index', array_filter(['status' => 'all', 'category' => $category, 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.cs.tickets.index', array_filter(['status' => 'open', 'category' => $category, 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'open' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Menunggu ({{ $counts['open'] }})
            </a>
            <a href="{{ route('admin.cs.tickets.index', array_filter(['status' => 'in_progress', 'category' => $category, 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'in_progress' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Ditangani ({{ $counts['in_progress'] }})
            </a>
            <a href="{{ route('admin.cs.tickets.index', array_filter(['status' => 'resolved', 'category' => $category, 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'resolved' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Selesai ({{ $counts['resolved'] }})
            </a>
            <a href="{{ route('admin.cs.tickets.index', array_filter(['status' => 'closed', 'category' => $category, 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'closed' ? 'bg-slate-800 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Ditutup ({{ $counts['closed'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.cs.tickets.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <input type="hidden" name="status" value="{{ $status }}">
            <select name="category" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 outline-none">
                <option value="all">Semua Kategori</option>
                <option value="lupa_password" {{ $category === 'lupa_password' ? 'selected' : '' }}>Lupa / Reset Password</option>
                <option value="tiket_qr" {{ $category === 'tiket_qr' ? 'selected' : '' }}>Kendala Tiket & QR</option>
                <option value="verifikasi_organizer" {{ $category === 'verifikasi_organizer' ? 'selected' : '' }}>Verifikasi Organizer</option>
                <option value="pembayaran_refund" {{ $category === 'pembayaran_refund' ? 'selected' : '' }}>Pembayaran & Refund</option>
                <option value="kendala_akun" {{ $category === 'kendala_akun' ? 'selected' : '' }}>Kendala Akun & Login</option>
            </select>

            <div class="relative flex-1 md:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="No tiket, subjek, user..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none">
            </div>
        </form>

    </div>

    <!-- Table of Tickets -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/70">
                    <tr>
                        <th class="py-4 px-6">Tiket & Subjek</th>
                        <th class="py-4 px-6">Pelapor (User)</th>
                        <th class="py-4 px-6">Kategori & Prioritas</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Ditangani Oleh</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($tickets as $t)
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <!-- Ticket Number & Subject -->
                            <td class="py-4 px-6">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-extrabold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200/60">
                                            #{{ $t->ticket_number }}
                                        </span>
                                        @if ($t->support_chat_id)
                                            <span class="text-[10px] text-slate-400" title="Dieskalasi dari Live Chat">💬 Chat Terkait</span>
                                        @endif
                                    </div>
                                    <span class="font-bold text-slate-900 block leading-tight">{{ $t->subject }}</span>
                                    <span class="text-[11px] text-slate-400 block">Update: {{ $t->updated_at->diffForHumans() }}</span>
                                </div>
                            </td>

                            <!-- User -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="space-y-0.5">
                                    <span class="font-bold text-slate-900 block">{{ $t->user ? $t->user->name : 'User Dihapus' }}</span>
                                    <span class="text-xs text-slate-400 block">{{ $t->user ? $t->user->email : '-' }}</span>
                                </div>
                            </td>

                            <!-- Category & Priority -->
                            <td class="py-4 px-6 whitespace-nowrap space-y-1">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 block w-fit">
                                    {{ $t->category_label }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold inline-block {{ $t->priority_badge_class }}">
                                    Prioritas: {{ $t->priority_label }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $t->status_badge_class }}">
                                    @if ($t->status === 'open')
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    @elseif ($t->status === 'in_progress')
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                    @elseif ($t->status === 'resolved')
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    @endif
                                    <span>{{ $t->status_label }}</span>
                                </span>
                            </td>

                            <!-- Assigned Agent -->
                            <td class="py-4 px-6 whitespace-nowrap text-xs text-slate-500">
                                @if ($t->assignedTo)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-700 font-extrabold flex items-center justify-center text-[10px]">
                                            {{ strtoupper(substr($t->assignedTo->name, 0, 1)) }}
                                        </div>
                                        <span class="font-bold text-slate-800">{{ $t->assignedTo->name }}</span>
                                    </div>
                                @else
                                    <span class="text-amber-600 font-bold italic">⚠️ Belum Ada Tim</span>
                                @endif
                            </td>

                            <!-- Action -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('admin.cs.tickets.show', $t->id) }}" 
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition">
                                    <span>Buka Tiket & Tangani</span>
                                    <span>→</span>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                                Tidak ada tiket aduan yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
