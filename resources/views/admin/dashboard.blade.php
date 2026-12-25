@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard - Admin Portal PlanEvent')
@section('page_title', 'Ringkasan Dashboard Administrasi')
@section('page_subtitle', 'Pusat pantau tata kelola platform, aktivitas admin, dan verifikasi.')

@section('content')
<div class="space-y-8"
     x-data="{
        showRejectModal: false,
        targetId: null,
        targetName: '',
        rejectUrl: '',
        openRejectModal(id, name) {
            this.targetId = id;
            this.targetName = name;
            this.rejectUrl = '{{ url('admin/organizers') }}/' + id + '/reject';
            this.showRejectModal = true;
        },
        closeRejectModal() {
            this.showRejectModal = false;
        }
     }">

    <!-- Superadmin Welcome Banner -->
    @if ($currentUser->isSuperAdmin())
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6 border border-slate-700/60">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FF4F17]/20 text-[#FF7B54] text-xs font-bold uppercase tracking-wider border border-[#FF4F17]/30">
                    👑 Hak Akses Superadmin Aktif
                </div>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight">
                    Halo, {{ $currentUser->name }}
                </h3>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Sebagai Superadmin, Anda memiliki hak penuh untuk menambah/mengedit tugas admin lain dan memantau riwayat audit log seluruh aktivitas perubahan staf.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.staff.index') }}" class="px-5 py-3 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-bold text-xs sm:text-sm shadow-md transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>Kelola Akun Admin</span>
                </a>
                <a href="{{ route('admin.logs.index') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/10 transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Audit Log History</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Metrics 5-Card Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- Total Admin Staff -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs card-hover flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Staf Admin</span>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900">{{ $stats['total_admins'] }}</h3>
                <span class="text-xs text-purple-600 font-semibold">Superadmin & Staf</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>

        <!-- Pending Organizer Requests -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs card-hover flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Verifikasi Organizer</span>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900">{{ $stats['pending_organizer_requests'] }}</h3>
                <span class="text-xs text-amber-600 font-semibold">Menunggu Review</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
        </div>

        <!-- Pending Event Verifications -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs card-hover flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Verifikasi Izin Event</span>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900">{{ $stats['pending_event_verifications'] ?? 0 }}</h3>
                <span class="text-xs text-purple-600 font-semibold">Wajib Cek Surat</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- Total Registrations & Passes -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs card-hover flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pendaftaran & Tiket</span>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900">{{ $stats['total_registrations'] }}</h3>
                <span class="text-xs text-teal-600 font-semibold">{{ $stats['total_events'] }} Event Aktif</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/></svg>
            </div>
        </div>

        <!-- Total Activity Logs -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs card-hover flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Aktivitas Tercatat</span>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900">{{ $stats['total_activity_logs'] }}</h3>
                <span class="text-xs text-indigo-600 font-semibold">Audit Trail Log</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

    </div>

    <!-- 2 Columns: Audit Log Snippet & Organizer Verification -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Recent Activity Logs (8 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900">Aktivitas Terakhir Admin</h4>
                        <p class="text-[11px] text-slate-400 font-medium">Rekaman histori perubahan oleh staf internal</p>
                    </div>
                </div>

                @if ($currentUser->isSuperAdmin())
                    <a href="{{ route('admin.logs.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                        Lihat Semua ↗
                    </a>
                @endif
            </div>

            <!-- List of logs -->
            <div class="space-y-3">
                @forelse ($recentLogs as $log)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-start justify-between gap-3 text-xs">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-slate-900">{{ $log->user ? $log->user->name : 'Sistem' }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase
                                    @if($log->action === 'login') bg-emerald-100 text-emerald-800
                                    @elseif(str_contains($log->action, 'create')) bg-indigo-100 text-indigo-800
                                    @elseif(str_contains($log->action, 'delete')) bg-rose-100 text-rose-800
                                    @elseif(str_contains($log->action, 'update')) bg-purple-100 text-purple-800
                                    @elseif(str_contains($log->action, 'approve')) bg-teal-100 text-teal-800
                                    @else bg-slate-200 text-slate-700 @endif">
                                    {{ str_replace('_', ' ', $log->action) }}
                                </span>
                            </div>
                            <p class="text-slate-600 font-medium leading-relaxed">
                                {{ $log->description }}
                            </p>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap flex-shrink-0">
                            {{ $log->created_at->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">
                        Belum ada aktivitas tercatat.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Pending Organizer Requests (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900">Permohonan Organizer</h4>
                        <p class="text-[11px] text-slate-400 font-medium">Verifikasi akun penyelenggara baru</p>
                    </div>
                </div>

                @if ($currentUser->isSuperAdmin() || $currentUser->isAdminVerifier())
                    <a href="{{ route('admin.organizers.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                        Kelola ↗
                    </a>
                @endif
            </div>

            <!-- List of pending requests -->
            <div class="space-y-3">
                @forelse ($pendingRequests as $req)
                    <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200/60 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between">
                            <div>
                                <h5 class="font-extrabold text-slate-900">{{ $req->user ? $req->user->name : 'Peserta' }}</h5>
                                <span class="text-[11px] text-slate-500">{{ $req->user ? $req->user->email : '' }}</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[10px] uppercase">
                                Pending
                            </span>
                        </div>

                        <p class="text-slate-600 italic bg-white/70 p-2.5 rounded-xl border border-amber-100">
                            “{{ Str::limit($req->reason, 90) }}”
                        </p>

                        @php
                            $docs = $req->documents;
                            if (is_string($docs)) {
                                $docs = json_decode($docs, true) ?? [];
                            }
                        @endphp

                        @if (!empty($docs) && is_array($docs))
                            <div class="flex items-center gap-1.5 flex-wrap">
                                @foreach ($docs as $doc)
                                    <a href="{{ asset('storage/' . ($doc['path'] ?? '')) }}" 
                                       target="_blank" 
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-white text-[#FF4F17] border border-[#FFD2C4] text-[10px] font-bold hover:bg-[#FFEAE3] transition">
                                        <svg class="w-3 h-3 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        <span class="max-w-[120px] truncate">{{ $doc['name'] ?? 'Dokumen' }}</span>
                                        <span>↗</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        @if ($currentUser->isSuperAdmin() || $currentUser->isAdminVerifier())
                            <div class="flex items-center gap-2 pt-1">
                                <form action="{{ route('admin.organizers.approve', $req->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-3 rounded-lg text-xs transition">
                                        Setujui
                                    </button>
                                </form>
                                <button type="button" 
                                        @click="openRejectModal({{ $req->id }}, '{{ addslashes($req->user ? $req->user->name : 'Peserta') }}')"
                                        class="flex-1 bg-slate-200 hover:bg-rose-100 hover:text-rose-700 text-slate-700 font-bold py-1.5 px-3 rounded-lg text-xs transition">
                                    Tolak
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">
                        Tidak ada permohonan organizer yang menunggu review.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Modal Tolak Permohonan Organizer -->
    <div x-show="showRejectModal" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">
        
        <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity" 
             @click="closeRejectModal()"></div>

        <div class="relative z-10 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-in fade-in zoom-in-95 duration-200">
            
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Tolak Permohonan Organizer</h3>
                        <p class="text-xs text-slate-400">Pemohon: <span class="font-bold text-slate-700" x-text="targetName"></span></p>
                    </div>
                </div>
                <button type="button" @click="closeRejectModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="rejectUrl" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="dash_rejection_reason" class="block text-xs font-bold text-slate-800">
                        Alasan Penolakan <span class="text-rose-500">*</span>
                    </label>
                    <select id="dash_rejection_reason" 
                            name="rejection_reason" 
                            required 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition">
                        <option value="" disabled selected>-- Pilih Alasan Penolakan --</option>
                        <option value="Dokumen identitas/legalitas kurang lengkap">📄 Dokumen identitas/legalitas kurang lengkap</option>
                        <option value="Dokumen terindikasi palsu atau tidak valid">⚠️ Dokumen terindikasi palsu atau tidak valid</option>
                        <option value="Foto atau dokumen buram / tidak terbaca">🔍 Foto atau dokumen buram / tidak terbaca</option>
                        <option value="Nama pada dokumen tidak sesuai dengan pemohon">👤 Nama pada dokumen tidak sesuai dengan pemohon</option>
                        <option value="Profil organisasi tidak memenuhi kriteria PlanEvent">🏢 Profil organisasi tidak memenuhi kriteria PlanEvent</option>
                        <option value="Lainnya (lihat catatan tambahan)">📝 Lainnya (lihat catatan tambahan)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="dash_rejection_notes" class="block text-xs font-bold text-slate-800 flex items-center justify-between">
                        <span>Catatan Tambahan untuk Pemohon</span>
                        <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea id="dash_rejection_notes" 
                              name="rejection_notes" 
                              rows="3" 
                              placeholder="Misal: Harap lampirkan foto KTP asli yang jelas..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-xs sm:text-sm focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition resize-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" 
                            @click="closeRejectModal()" 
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
