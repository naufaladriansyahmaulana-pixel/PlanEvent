@extends('layouts.admin')

@section('title', 'Detail Tiket #' . $ticket->ticket_number . ' - Admin Portal PlanEvent')
@section('page_title', 'Tiket Aduan: #' . $ticket->ticket_number)
@section('page_subtitle', $ticket->subject . ' · Pelapor: ' . ($ticket->user ? $ticket->user->name : 'User'))

@section('content')
<div x-data="{ 
    passwordModalOpen: false, 
    statusModalOpen: false,
    newPassword: '', 
    resetReason: 'Permintaan reset kata sandi melalui Tiket Aduan #{{ $ticket->ticket_number }}' 
}" class="max-w-6xl mx-auto space-y-6">

    <!-- Top Navigation Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.cs.tickets.index') }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-400 hover:text-white transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Kembali ke Daftar Tiket Aduan</span>
        </a>

        @if ($ticket->support_chat_id)
            <a href="{{ route('admin.cs.chats.show', $ticket->support_chat_id) }}" 
               class="text-xs text-indigo-400 hover:text-indigo-300 font-bold flex items-center gap-1">
                <span>💬 Lihat Sesi Live Chat Asal</span>
                <span>↗</span>
            </a>
        @endif
    </div>

    <!-- Main Grid: Left Message Thread, Right Ticket Metadata & Admin Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT COLUMN: Conversation Thread inside Ticket (2 Cols) -->
        <div class="lg:col-span-2 space-y-4">
            
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs flex flex-col h-[700px] overflow-hidden">
                
                <!-- Ticket Thread Header -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-black text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200/80">
                                #{{ $ticket->ticket_number }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $ticket->priority_badge_class }}">
                                {{ $ticket->priority_label }}
                            </span>
                        </div>
                        <h2 class="text-sm font-extrabold text-slate-900 mt-1">{{ $ticket->subject }}</h2>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $ticket->status_badge_class }}">
                        <span>{{ $ticket->status_label }}</span>
                    </span>
                </div>

                <!-- Messages Stream -->
                <div class="flex-1 p-6 overflow-y-auto space-y-4 bg-slate-50/50">
                    
                    <!-- Original Complaint Description Card -->
                    <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between text-xs pb-1 border-b border-slate-100">
                            <span class="font-extrabold text-slate-900 flex items-center gap-1.5">
                                <span>📋 Rincian Aduan Awal Pengguna</span>
                            </span>
                            <span class="text-slate-400 text-[11px]">{{ $ticket->created_at->format('d M Y · H:i') }}</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $ticket->description }}</p>
                    </div>

                    <!-- Messages Loop -->
                    @forelse ($ticket->messages as $msg)
                        <div class="space-y-1">
                            
                            @if ($msg->is_internal_note)
                                <!-- Internal Admin Note (Yellow Callout) -->
                                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200/80 text-amber-900 text-xs space-y-1 my-2">
                                    <div class="flex items-center justify-between font-bold text-[11px]">
                                        <span class="flex items-center gap-1.5 text-amber-800">
                                            <span>🔒 Catatan Internal Tim Admin CS</span>
                                            <span class="text-slate-400 font-normal">({{ $msg->sender ? $msg->sender->name : 'Admin' }})</span>
                                        </span>
                                        <span class="text-amber-700/70 text-[10px]">{{ $msg->created_at->format('d M Y · H:i') }}</span>
                                    </div>
                                    <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                    <span class="text-[10px] text-amber-600 block italic">Hanya dapat dilihat oleh staf admin CS (tidak terlihat oleh user).</span>
                                </div>

                            @elseif ($msg->sender_role === 'user')
                                <!-- USER MESSAGE (Left Bubble) -->
                                <div class="flex items-start gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                        {{ strtoupper(substr($msg->sender ? $msg->sender->name : 'U', 0, 1)) }}
                                    </div>
                                    <div class="max-w-xl bg-white border border-slate-200/80 p-3.5 rounded-2xl rounded-tl-xs shadow-2xs space-y-1">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-[11px] font-extrabold text-slate-700 block">{{ $msg->sender ? $msg->sender->name : 'User' }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $msg->created_at->format('d M Y · H:i') }}</span>
                                        </div>
                                        <p class="text-xs text-slate-800 leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                    </div>
                                </div>

                            @else
                                <!-- ADMIN / CS MESSAGE (Right Bubble) -->
                                <div class="flex justify-end items-start gap-2.5">
                                    <div class="max-w-xl bg-indigo-600 text-white p-3.5 rounded-2xl rounded-tr-xs shadow-xs space-y-1">
                                        <div class="flex items-center justify-between gap-3 text-indigo-200">
                                            <span class="text-[11px] font-extrabold block">{{ $msg->sender ? $msg->sender->name : 'Tim CS Support' }}</span>
                                            <span class="text-[10px] text-indigo-300">{{ $msg->created_at->format('d M Y · H:i') }}</span>
                                        </div>
                                        <p class="text-xs leading-relaxed whitespace-pre-line text-slate-100">{{ $msg->message }}</p>
                                    </div>
                                    <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                        CS
                                    </div>
                                </div>
                            @endif

                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-xs">
                            Belum ada riwayat tanggapan lanjutan.
                        </div>
                    @endforelse

                </div>

                <!-- Reply Input Form -->
                <div class="p-4 bg-white border-t border-slate-200/80">
                    <form action="{{ route('admin.cs.tickets.reply', $ticket->id) }}" method="POST" class="space-y-3">
                        @csrf

                        <div>
                            <textarea name="message" 
                                      rows="3" 
                                      required 
                                      placeholder="Tuliskan balasan untuk pengguna atau catatan internal tim CS di sini..." 
                                      class="w-full p-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none"></textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="is_internal_note" value="1" class="w-4 h-4 rounded text-amber-600 focus:ring-amber-500 border-slate-300">
                                <span class="text-xs font-bold text-slate-600">Simpan sebagai Catatan Internal (Hanya Staf Admin)</span>
                            </label>

                            <button type="submit" 
                                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                                <span>Kirim Tanggapan Tiket</span>
                                <span>→</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

        <!-- RIGHT COLUMN: Ticket Meta, Assignment, and Password Reset Tool (1 Col) -->
        <div class="space-y-5">
            
            <!-- Ticket Info & Status Card -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Detail & Tim Penangan</h3>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>

                <!-- Update Status & Assigned Agent Form -->
                <form action="{{ route('admin.cs.tickets.status', $ticket->id) }}" method="POST" class="space-y-3.5">
                    @csrf
                    
                    <!-- Assigned Agent -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Tim CS Penanggung Jawab:
                        </label>
                        <select name="assigned_to_id" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
                            <option value="">-- Belum Ditugaskan --</option>
                            @foreach ($csAdmins as $adm)
                                <option value="{{ $adm->id }}" {{ $ticket->assigned_to_id == $adm->id ? 'selected' : '' }}>
                                    {{ $adm->name }} ({{ $adm->role }})
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[10px] text-slate-400 mt-1 block">
                            Anggota tim CS lain dapat mengambil alih tiket ini kapan saja.
                        </span>
                    </div>

                    <!-- Status Selector -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Status Progres Tiket:
                        </label>
                        <select name="status" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
                            <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>🟡 Menunggu Penanganan (Open)</option>
                            <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>🔵 Sedang Ditangani (In Progress)</option>
                            <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>🟢 Selesai / Teratasi (Resolved)</option>
                            <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>⚫ Ditutup (Closed)</option>
                        </select>
                    </div>

                    <!-- Resolution Notes -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Catatan Penyelesaian:
                        </label>
                        <textarea name="resolution_notes" rows="2" placeholder="Tuliskan ringkasan solusi..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none">{{ $ticket->resolution_notes }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-xs transition cursor-pointer">
                        Simpan Perubahan Status
                    </button>
                </form>
            </div>

            <!-- User Information & Direct Password Reset Tool -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Informasi Pengguna</h3>
                    <span class="text-xs font-mono px-2 py-0.5 rounded-md bg-slate-100 font-bold text-slate-600">ID: {{ $ticket->user_id }}</span>
                </div>

                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400 block font-medium">Nama Lengkap:</span>
                        <span class="font-extrabold text-slate-900 block">{{ $ticket->user ? $ticket->user->name : 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Alamat Email:</span>
                        <span class="font-bold text-indigo-700 block">{{ $ticket->user ? $ticket->user->email : 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Role Akun:</span>
                        <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-bold inline-block text-[11px] mt-0.5">
                            {{ $ticket->user ? ucfirst($ticket->user->role) : '-' }}
                        </span>
                    </div>
                </div>

                <!-- CRITICAL FEATURE: Change/Reset User Password Button -->
                <div class="pt-3 border-t border-slate-100">
                    <button type="button" 
                            @click="passwordModalOpen = true" 
                            class="w-full py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        <span>Ubah / Reset Password User</span>
                    </button>
                    <span class="text-[10px] text-slate-400 mt-1 block leading-tight text-center">
                        🔒 Seluruh aksi perubahan password dicatat dalam audit log SuperAdmin.
                    </span>
                </div>
            </div>

            <!-- Audit History Card (Password changes for this user) -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                <div class="flex items-center justify-between pb-1 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Rekam Jejak Reset Password</h3>
                    <span class="text-[10px] text-slate-400 font-bold">Audit Trail</span>
                </div>

                <div class="space-y-2 text-xs">
                    @forelse ($passwordLogs as $log)
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/60 space-y-1">
                            <div class="flex items-center justify-between text-[10px] text-slate-500">
                                <span class="font-bold text-slate-800">Oleh: {{ $log->user ? $log->user->name : 'Admin' }}</span>
                                <span>{{ $log->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <p class="text-[11px] text-slate-600 line-clamp-2 leading-tight">{{ $log->description }}</p>
                        </div>
                    @empty
                        <p class="text-slate-400 text-xs italic py-1">Belum pernah ada riwayat perubahan password dari staf CS.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

    <!-- MODAL: Ubah / Reset Password Pengguna -->
    <div x-show="passwordModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        
        <div @click.away="passwordModalOpen = false" 
             class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Ubah Password Pengguna</h3>
                        <p class="text-xs text-slate-500">{{ $ticket->user ? $ticket->user->email : '' }}</p>
                    </div>
                </div>
                <button type="button" @click="passwordModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.cs.tickets.change-password', $ticket->id) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Kata Sandi Baru:
                    </label>
                    <input type="text" 
                           name="new_password" 
                           x-model="newPassword" 
                           required 
                           minlength="8" 
                           placeholder="Masukkan kata sandi baru (min 8 karakter)..." 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-mono text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                    <span class="text-[10px] text-slate-400 mt-1 block">Pastikan kata sandi aman dan berikan ke pengguna secara pribadi.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Alasan / Catatan Perubahan:
                    </label>
                    <textarea name="reason" 
                              rows="2" 
                              x-model="resetReason" 
                              required 
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none resize-none"></textarea>
                    <span class="text-[10px] text-slate-400 mt-0.5 block">Alasan ini akan tersimpan permanen di History & Audit Log SuperAdmin.</span>
                </div>

                <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-xs">
                    ⚠️ <strong>Pemberitahuan Audit:</strong> Tindakan ini akan dicatat atas nama akun admin Anda dan terkirim otomatis ke notifikasi tiket pengguna.
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" 
                            @click="passwordModalOpen = false" 
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs shadow-xs transition cursor-pointer">
                        Simpan Password Baru
                    </button>
                </div>
            </form>

        </div>

    </div>

</div>
@endsection
