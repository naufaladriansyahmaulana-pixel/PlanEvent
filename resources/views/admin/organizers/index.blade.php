@extends('layouts.admin')

@section('title', 'Verifikasi Organizer - Admin Portal PlanEvent')
@section('page_title', 'Pusat Verifikasi Akun Organizer')
@section('page_subtitle', 'Review dan putuskan permohonan peserta yang ingin membuka event organizer.')

@section('content')
<div class="space-y-6" 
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

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Status Filter Tabs -->
        <div class="flex items-center gap-1 overflow-x-auto pb-1 md:pb-0 text-xs font-bold">
            <a href="{{ route('admin.organizers.index', array_filter(['status' => 'all', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.organizers.index', array_filter(['status' => 'pending', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 shadow-xs font-black' : 'text-slate-600 hover:bg-slate-100' }}">
                Menunggu Review ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.organizers.index', array_filter(['status' => 'approved', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'approved' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Disetujui ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.organizers.index', array_filter(['status' => 'rejected', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'rejected' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Ditolak ({{ $counts['rejected'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.organizers.index') }}" method="GET" class="relative w-full md:w-72">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, alasan..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none">
        </form>

    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/70">
                    <tr>
                        <th class="py-4 px-6">Peserta Pemohon</th>
                        <th class="py-4 px-6">Organisasi & Rencana</th>
                        <th class="py-4 px-6">Berkas Lampiran Verifikasi</th>
                        <th class="py-4 px-6">Status Permohonan</th>
                        <th class="py-4 px-6">Ditinjau Oleh</th>
                        <th class="py-4 px-6 text-right">Aksi Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($requests as $req)
                        @php
                            $docs = $req->documents;
                            if (is_string($docs)) {
                                $docs = json_decode($docs, true) ?? [];
                            }
                            if (!is_array($docs)) {
                                $docs = [];
                            }

                            $orgName = '';
                            $orgPhone = '';
                            $cleanReason = $req->reason;
                            if (preg_match('/Organization:\s*([^|]+)/', $req->reason, $m)) {
                                $orgName = trim($m[1]);
                            }
                            if (preg_match('/Phone:\s*([^|]+)/', $req->reason, $m)) {
                                $orgPhone = trim($m[1]);
                            }
                            if (str_contains($req->reason, '|')) {
                                $parts = explode('|', $req->reason);
                                $cleanReason = trim(end($parts));
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <!-- Applicant -->
                            <td class="py-4 px-6">
                                <div class="space-y-0.5">
                                    <span class="font-extrabold text-slate-900 block">{{ $req->user ? $req->user->name : 'Akun Terhapus' }}</span>
                                    <span class="text-xs text-slate-400">{{ $req->user ? $req->user->email : '-' }}</span>
                                    <span class="text-[10px] text-indigo-600 font-bold block pt-0.5">Role: {{ $req->user ? $req->user->role_label : '-' }}</span>
                                </div>
                            </td>

                            <!-- Organization & Reason -->
                            <td class="py-4 px-6 text-slate-600 max-w-xs leading-relaxed text-xs space-y-1.5">
                                @if ($orgName)
                                    <div>
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nama Organisasi:</span>
                                        <span class="font-bold text-slate-900">{{ $orgName }}</span>
                                    </div>
                                @endif
                                @if ($orgPhone)
                                    <div>
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Kontak / Telepon:</span>
                                        <span class="font-semibold text-slate-800">{{ $orgPhone }}</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Alasan Pengajuan:</span>
                                    <p class="text-slate-700 italic">“{{ $cleanReason }}”</p>
                                </div>
                            </td>

                            <!-- Dedicated Documents Column -->
                            <td class="py-4 px-6 min-w-[220px] max-w-sm">
                                @if (!empty($docs) && count($docs) > 0)
                                    <div class="space-y-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FFEAE3] text-[#FF4F17] text-[10px] font-extrabold uppercase tracking-wider">
                                            {{ count($docs) }} Berkas Diunggah
                                        </span>
                                        <div class="space-y-1.5">
                                            @foreach ($docs as $doc)
                                                @php
                                                    $docPath = $doc['path'] ?? '';
                                                    $docUrl = asset('storage/' . $docPath);
                                                    $docName = $doc['name'] ?? 'Dokumen';
                                                    $docMime = $doc['mime'] ?? '';
                                                    $isImg = str_starts_with($docMime, 'image/') || preg_match('/\.(jpg|jpeg|png)$/i', $docPath);
                                                    $fileSize = !empty($doc['size']) ? number_format($doc['size'] / 1024, 1) . ' KB' : '';
                                                @endphp
                                                <a href="{{ $docUrl }}" 
                                                   target="_blank" 
                                                   class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 hover:border-[#FF4F17] hover:bg-[#FAF9F6] transition shadow-2xs group">
                                                    @if ($isImg)
                                                        <div class="w-8 h-8 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-200">
                                                            <img src="{{ $docUrl }}" alt="Preview" class="w-full h-full object-cover">
                                                        </div>
                                                    @else
                                                        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 border border-rose-100">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0 flex-1">
                                                        <span class="text-xs font-bold text-slate-800 group-hover:text-[#FF4F17] block truncate" title="{{ $docName }}">{{ $docName }}</span>
                                                        <span class="text-[10px] text-slate-400 block">{{ $fileSize ? $fileSize . ' · ' : '' }}Klik untuk buka ↗</span>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    @php
                                        $docMatch = '';
                                        if (preg_match('/Document:\s*([^|]+)/', $req->reason, $m)) {
                                            $docMatch = trim($m[1]);
                                        }
                                    @endphp
                                    @if ($docMatch)
                                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-600 text-xs">
                                            <span class="text-[10px] text-slate-400 block font-bold">Nama Berkas:</span>
                                            <span class="font-medium truncate block">{{ $docMatch }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Tidak ada berkas lampiran</span>
                                    @endif
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($req->status === 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Disetujui</span>
                                    </span>
                                @elseif ($req->status === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Ditolak</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold animate-pulse">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        <span>Menunggu Review</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Reviewer info -->
                            <td class="py-4 px-6 whitespace-nowrap text-xs text-slate-500">
                                @if ($req->reviewer)
                                    <span class="font-bold text-slate-800 block">{{ $req->reviewer->name }}</span>
                                    <span class="text-[10px] text-slate-400 block">{{ $req->reviewed_at ? $req->reviewed_at->format('d M Y, H:i') : '' }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditinjau</span>
                                @endif
                            </td>

                            <!-- Decision Actions -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($req->status !== 'approved')
                                        <form action="{{ route('admin.organizers.approve', $req->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-xs transition">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if ($req->status !== 'rejected')
                                        <button type="button" 
                                                @click="openRejectModal({{ $req->id }}, '{{ addslashes($req->user ? $req->user->name : 'Pemohon') }}')"
                                                class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-rose-50 hover:text-rose-600 text-slate-600 font-bold text-xs transition">
                                            Tolak
                                        </button>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 font-medium">
                                Tidak ada data permohonan organizer yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($requests->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tolak Permohonan Organizer -->
    <div x-show="showRejectModal" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop with blur -->
        <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity" 
             @click="closeRejectModal()"></div>

        <!-- Modal Dialog Box -->
        <div class="relative z-10 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 max-w-lg w-full shadow-2xl space-y-5 animate-in fade-in zoom-in-95 duration-200">
            
            <!-- Header -->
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

            <!-- Form -->
            <form :action="rejectUrl" method="POST" class="space-y-4">
                @csrf

                <!-- Dropdown Alasan Wajib -->
                <div class="space-y-1.5">
                    <label for="rejection_reason" class="block text-xs font-bold text-slate-800">
                        Alasan Penolakan <span class="text-rose-500">*</span>
                    </label>
                    <select id="rejection_reason" 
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
                    <span class="text-[11px] text-slate-400 block">Keterangan ini akan tampil di dashboard status pemohon agar mereka bisa memperbaiki.</span>
                </div>

                <!-- Catatan Tambahan Opsional -->
                <div class="space-y-1.5">
                    <label for="rejection_notes" class="block text-xs font-bold text-slate-800 flex items-center justify-between">
                        <span>Catatan Tambahan untuk Pemohon</span>
                        <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea id="rejection_notes" 
                              name="rejection_notes" 
                              rows="3" 
                              placeholder="Misal: Harap lampirkan NIB terbaru dan foto KTP asli tanpa terpotong..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 text-xs sm:text-sm focus:ring-2 focus:ring-rose-500 focus:bg-white outline-none transition resize-none"></textarea>
                </div>

                <!-- Action Buttons -->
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
