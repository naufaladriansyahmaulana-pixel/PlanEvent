@extends('layouts.admin')

@section('title', 'History & Audit Log - Admin Portal PlanEvent')
@section('page_title', 'History & Audit Log Aktivitas Admin')
@section('page_subtitle', 'Pantau seluruh rekam jejak aksi dan perubahan yang dilakukan oleh staf administrasi.')

@section('content')
<div class="space-y-6">

    <!-- Filters Bar -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
        <form action="{{ route('admin.logs.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            
            <!-- Search Keyword -->
            <div class="relative flex-1 min-w-[220px]">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari deskripsi atau IP address..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none">
            </div>

            <!-- Filter Admin -->
            <select name="admin_id" onchange="this.form.submit()" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none cursor-pointer">
                <option value="">Semua Staf Admin</option>
                @foreach ($adminUsers as $admin)
                    <option value="{{ $admin->id }}" {{ $adminId == $admin->id ? 'selected' : '' }}>
                        {{ $admin->name }} ({{ $admin->role_label }})
                    </option>
                @endforeach
            </select>

            <!-- Filter Action Type -->
            <select name="action" onchange="this.form.submit()" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none cursor-pointer">
                <option value="">Semua Tipe Aksi</option>
                <option value="login" {{ $actionFilter === 'login' ? 'selected' : '' }}>Login Masuk</option>
                <option value="logout" {{ $actionFilter === 'logout' ? 'selected' : '' }}>Logout Keluar</option>
                <option value="create_admin" {{ $actionFilter === 'create_admin' ? 'selected' : '' }}>Buat Admin Baru</option>
                <option value="update_admin" {{ $actionFilter === 'update_admin' ? 'selected' : '' }}>Edit Data/Tugas Admin</option>
                <option value="delete_admin" {{ $actionFilter === 'delete_admin' ? 'selected' : '' }}>Hapus Akun Admin</option>
                <option value="approve_organizer" {{ $actionFilter === 'approve_organizer' ? 'selected' : '' }}>Setujui Organizer</option>
                <option value="reject_organizer" {{ $actionFilter === 'reject_organizer' ? 'selected' : '' }}>Tolak Organizer</option>
                <option value="confirm_ticket_cs" {{ $actionFilter === 'confirm_ticket_cs' ? 'selected' : '' }}>Konfirmasi Tiket CS</option>
            </select>

            @if ($search || $adminId || $actionFilter)
                <a href="{{ route('admin.logs.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition py-2 px-2">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- Logs Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/70">
                    <tr>
                        <th class="py-4 px-6">Waktu Kejadian</th>
                        <th class="py-4 px-6">Staf Admin</th>
                        <th class="py-4 px-6">Tipe Aksi</th>
                        <th class="py-4 px-6">Detail Perubahan / Deskripsi</th>
                        <th class="py-4 px-6 text-right">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <!-- Timestamp -->
                            <td class="py-4 px-6 whitespace-nowrap text-xs text-slate-600">
                                <span class="font-bold text-slate-900 block">{{ $log->created_at->format('d M Y, H:i:s') }}</span>
                                <span class="text-[11px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                            </td>

                            <!-- Actor Admin -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl font-extrabold flex items-center justify-center text-xs
                                        @if($log->user && $log->user->isSuperAdmin()) bg-purple-100 text-purple-700
                                        @elseif($log->user && $log->user->isAdminCs()) bg-teal-100 text-teal-700
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $log->user ? substr($log->user->name, 0, 1) : '?' }}
                                    </div>
                                    <div>
                                        <span class="font-extrabold text-slate-900 block">{{ $log->user ? $log->user->name : 'Akun Terhapus' }}</span>
                                        <span class="text-[11px] text-slate-400 block">{{ $log->user ? $log->user->role_label : '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Action Badge -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase
                                    @if($log->action === 'login') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($log->action === 'logout') bg-slate-100 text-slate-600 border border-slate-200
                                    @elseif(str_contains($log->action, 'create')) bg-indigo-50 text-indigo-700 border border-indigo-200
                                    @elseif(str_contains($log->action, 'delete')) bg-rose-50 text-rose-700 border border-rose-200
                                    @elseif(str_contains($log->action, 'update')) bg-purple-50 text-purple-700 border border-purple-200
                                    @elseif(str_contains($log->action, 'approve')) bg-teal-50 text-teal-700 border border-teal-200
                                    @elseif(str_contains($log->action, 'reject')) bg-amber-50 text-amber-800 border border-amber-200
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ str_replace('_', ' ', $log->action) }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td class="py-4 px-6 text-slate-700 leading-relaxed max-w-md">
                                {{ $log->description }}
                            </td>

                            <!-- IP Address & User Agent -->
                            <td class="py-4 px-6 text-right whitespace-nowrap text-xs font-mono text-slate-400">
                                <span>{{ $log->ip_address ?? '-' }}</span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 font-medium">
                                Belum ada catatan histori log aktivitas yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
