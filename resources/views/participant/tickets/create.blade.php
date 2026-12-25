@extends('layouts.participant')

@section('title', 'Buat Tiket Aduan Baru - PlanEvent')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <a href="{{ route('participant.tickets.index') }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-indigo-600 transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Kembali ke Daftar Tiket Aduan</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-6">
        
        <div class="space-y-1 pb-4 border-b border-slate-100">
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Kirim Aduan / Tiket Bantuan
            </h1>
            <p class="text-xs text-slate-500 leading-relaxed">
                Jelaskan kendala Anda secara rinci agar tim Customer Support dapat segera memberikan solusi langsung di dalam tiket.
            </p>
        </div>

        <form action="{{ route('participant.tickets.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Category -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kategori Masalah: <span class="text-rose-500">*</span>
                </label>
                <select name="category" required class="w-full px-3.5 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer">
                    <option value="lupa_password">🔑 Lupa Kata Sandi / Permintaan Reset Password</option>
                    <option value="tiket_qr">🎟️ Kendala Tiket & QR Code</option>
                    <option value="verifikasi_organizer">📜 Verifikasi Dokumen Organizer</option>
                    <option value="pembayaran_refund">💰 Pembayaran & Pengajuan Refund</option>
                    <option value="kendala_akun">👤 Kendala Akun & Perubahan Data</option>
                    <option value="general">💬 Bantuan / Pertanyaan Umum Lainnya</option>
                </select>
            </div>

            <!-- Priority -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Urgensi Masalah:
                </label>
                <div class="grid grid-cols-3 gap-2.5">
                    <label class="p-3 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-indigo-50/50 cursor-pointer flex flex-col text-center space-y-1">
                        <input type="radio" name="priority" value="low" class="sr-only peer">
                        <span class="text-xs font-bold text-slate-700 peer-checked:text-indigo-600">Rendah</span>
                        <span class="text-[10px] text-slate-400">Pertanyaan santai</span>
                    </label>
                    <label class="p-3 rounded-2xl border border-indigo-200 bg-indigo-50/40 cursor-pointer flex flex-col text-center space-y-1">
                        <input type="radio" name="priority" value="medium" checked class="sr-only peer">
                        <span class="text-xs font-extrabold text-indigo-700">Sedang</span>
                        <span class="text-[10px] text-slate-500">Kendala standar</span>
                    </label>
                    <label class="p-3 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-rose-50/50 cursor-pointer flex flex-col text-center space-y-1">
                        <input type="radio" name="priority" value="urgent" class="sr-only peer">
                        <span class="text-xs font-bold text-slate-700 peer-checked:text-rose-600">Mendesak</span>
                        <span class="text-[10px] text-slate-400">Event hari ini / terkunci</span>
                    </label>
                </div>
            </div>

            <!-- Subject -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Judul Aduan: <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="subject" 
                       required 
                       placeholder="Contoh: Permintaan reset kata sandi akun karena lupa email pemulihan" 
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Rincian Masalah yang Dialami: <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" 
                          rows="4" 
                          required 
                          placeholder="Ceritakan kendala Anda secara lengkap. Jika terkait event atau tiket, cantumkan nama event yang bersangkutan..." 
                          class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition resize-none"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('participant.tickets.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs sm:text-sm shadow-md shadow-indigo-500/25 transition cursor-pointer">
                    Kirim Tiket Aduan
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
