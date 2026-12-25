@extends('layouts.admin')

@section('title', 'Percakapan Support - Admin Portal PlanEvent')
@section('page_title', 'Live Chat Support: ' . ($chat->user ? $chat->user->name : 'Pengguna'))
@section('page_subtitle', 'Email: ' . ($chat->user ? $chat->user->email : '-') . ' · Status: ' . ucfirst($chat->status))

@section('content')
<div x-data="{ escalateModalOpen: false }" class="max-w-4xl mx-auto space-y-4">

    <!-- Top Navigation Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.cs.chats.index') }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-400 hover:text-white transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Kembali ke Daftar Chat Support</span>
        </a>

        <!-- Escalate Button -->
        <button type="button" 
                @click="escalateModalOpen = true" 
                class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-black shadow-xs transition flex items-center gap-1.5 cursor-pointer">
            <span>🎫 Buat Tiket Aduan</span>
        </button>
    </div>

    <!-- Chat Box Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs flex flex-col h-[600px] overflow-hidden">
        
        <!-- Header -->
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-extrabold text-sm">
                    {{ strtoupper(substr($chat->user ? $chat->user->name : 'U', 0, 2)) }}
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ $chat->user ? $chat->user->name : 'Pengguna' }}</h3>
                    <span class="text-xs text-slate-400">{{ $chat->user ? $chat->user->email : '' }}</span>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <button type="button" 
                        @click="escalateModalOpen = true" 
                        class="px-3 py-1 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                    <span>🎫 Buat Tiket</span>
                </button>

                @if ($chat->status === 'open')
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                        Menunggu Respon
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                        Terjawab
                    </span>
                @endif
            </div>
        </div>

        <!-- Messages Stream -->
        <div class="flex-1 p-6 overflow-y-auto space-y-4 bg-slate-50/50">
            @forelse ($chat->messages as $msg)
                <div class="space-y-1">
                    
                    @if ($msg->sender_type === 'user')
                        <!-- User message (Left bubble for admin perspective) -->
                        <div class="flex items-start gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                User
                            </div>
                            <div class="max-w-xl bg-white border border-slate-200/80 p-3.5 rounded-2xl rounded-tl-xs shadow-2xs space-y-1">
                                <span class="text-[11px] font-extrabold text-slate-700 block">{{ $chat->user ? $chat->user->name : 'Pengguna' }}</span>
                                <p class="text-xs text-slate-800 leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                <span class="text-[10px] text-slate-400 block text-right">{{ $msg->created_at ? $msg->created_at->format('d M Y · H:i') : '' }}</span>
                            </div>
                        </div>

                    @elseif ($msg->sender_type === 'bot')
                        <!-- Automated Bot message (Center badge) -->
                        <div class="flex items-start gap-2.5 max-w-xl mx-auto my-1">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                AI
                            </div>
                            <div class="flex-1 bg-emerald-50/80 border border-emerald-200/70 p-3.5 rounded-2xl shadow-2xs space-y-1">
                                <span class="text-[11px] font-extrabold text-emerald-800 block">Pesan Otomatis / Template Bot</span>
                                <p class="text-xs text-emerald-900 leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                <span class="text-[10px] text-emerald-600 block text-right">{{ $msg->created_at ? $msg->created_at->format('d M Y · H:i') : '' }}</span>
                            </div>
                        </div>

                    @else
                        <!-- Agent / Admin reply (Right bubble) -->
                        <div class="flex justify-end items-start gap-2.5">
                            <div class="max-w-xl bg-indigo-600 text-white p-3.5 rounded-2xl rounded-tr-xs shadow-xs space-y-1">
                                <span class="text-[11px] font-extrabold text-indigo-200 block">Anda ({{ $msg->sender ? $msg->sender->name : 'Admin CS' }})</span>
                                <p class="text-xs leading-relaxed whitespace-pre-line text-slate-100">{{ $msg->message }}</p>
                                <span class="text-[10px] text-indigo-300 block text-right">{{ $msg->created_at ? $msg->created_at->format('d M Y · H:i') : '' }}</span>
                            </div>
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                CS
                            </div>
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-12 text-slate-400 text-xs">
                    Belum ada riwayat pesan.
                </div>
            @endforelse
        </div>

        <!-- Reply Input Form -->
        <div class="p-4 bg-white border-t border-slate-200">
            <form action="{{ route('admin.cs.chats.reply', $chat->id) }}" method="POST" class="space-y-3">
                @csrf
                <div class="space-y-1">
                    <label for="message" class="block text-xs font-bold text-slate-700">Tulis Balasan sebagai Tim CS Support:</label>
                    <textarea id="message" 
                              name="message" 
                              rows="3" 
                              required 
                              placeholder="Ketik balasan untuk membantu pengguna..." 
                              class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none"></textarea>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Pesan akan langsung terbaca oleh pengguna pada widget live chat.</span>
                    <button type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Kirim Balasan</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- MODAL: Eskalasi Chat ke Tiket Aduan -->
    <div x-show="escalateModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        
        <div @click.away="escalateModalOpen = false" 
             class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Eskalasi ke Tiket Aduan Resmi</h3>
                        <p class="text-xs text-slate-500">Pengguna: {{ $chat->user ? $chat->user->name : 'User' }} ({{ $chat->user ? $chat->user->email : '' }})</p>
                    </div>
                </div>
                <button type="button" @click="escalateModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.cs.chats.escalate', $chat->id) }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Masalah:</label>
                    <select name="category" required class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                        <option value="lupa_password">Lupa / Reset Password Akun</option>
                        <option value="tiket_qr">Kendala Tiket & QR Code</option>
                        <option value="verifikasi_organizer">Verifikasi Dokumen Organizer</option>
                        <option value="pembayaran_refund">Pembayaran & Refund Tiket</option>
                        <option value="kendala_akun">Kendala Akun & Login</option>
                        <option value="general">Pertanyaan / Bantuan Umum</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Prioritas:</label>
                        <select name="priority" required class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                            <option value="low">Rendah</option>
                            <option value="medium" selected>Sedang</option>
                            <option value="high">Tinggi</option>
                            <option value="urgent">Mendesak / Darurat</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ditugaskan Ke:</label>
                        <select name="assigned_to_id" class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                            <option value="{{ Auth::id() }}">Saya ({{ Auth::user()->name }})</option>
                            @php
                                $otherAdmins = \App\Models\User::whereIn('role', ['admin', 'superadmin'])->where('id', '!=', Auth::id())->get();
                            @endphp
                            @foreach ($otherAdmins as $other)
                                <option value="{{ $other->id }}">{{ $other->name }} ({{ $other->role }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Subjek Tiket:</label>
                    <input type="text" 
                           name="subject" 
                           required 
                           value="{{ $chat->subject ?: 'Kendala Akun / Tiket Pengguna ' . ($chat->user ? $chat->user->name : '') }}" 
                           class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-semibold focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Rincian / Catatan Aduan Masalah:</label>
                    <textarea name="description" 
                              rows="3" 
                              required 
                              placeholder="Rincikan masalah yang dialami pengguna agar tim CS lain dapat segera menindaklanjuti..." 
                              class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-amber-500 outline-none resize-none">{{ $chat->latestMessage ? $chat->latestMessage->message : '' }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" @click="escalateModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs shadow-xs transition cursor-pointer">
                        Buat Tiket & Alihkan
                    </button>
                </div>
            </form>

        </div>

    </div>

</div>
@endsection
