@extends('layouts.participant')

@section('title', 'Tiket #' . $ticket->ticket_number . ' - PlanEvent')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Navigation Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('participant.tickets.index') }}" 
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-indigo-600 transition group">
            <span class="group-hover:-translate-x-0.5 transition-transform">←</span>
            <span>Kembali ke Daftar Tiket Saya</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400 font-medium">Tiket Resmi</span>
            <span class="font-mono text-xs font-black text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200">
                #{{ $ticket->ticket_number }}
            </span>
        </div>
    </div>

    <!-- Ticket Card & Discussion Box -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm flex flex-col h-[700px] overflow-hidden">
        
        <!-- Header with Live Status -->
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200/90 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-extrabold text-slate-500">
                        {{ $ticket->category_label }}
                    </span>
                    <span>•</span>
                    <span class="text-xs text-slate-400">
                        Dibuat {{ $ticket->created_at->format('d M Y, H:i') }}
                    </span>
                </div>
                <h1 class="text-base sm:text-lg font-black text-slate-900 mt-0.5">
                    {{ $ticket->subject }}
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $ticket->status_badge_class }}">
                    @if ($ticket->status === 'open')
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>Menunggu Tanggapan CS</span>
                    @elseif ($ticket->status === 'in_progress')
                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                        <span>Ditangani oleh {{ $ticket->assignedTo ? $ticket->assignedTo->name : 'Tim CS' }}</span>
                    @elseif ($ticket->status === 'resolved')
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Selesai / Teratasi</span>
                    @else
                        <span>Ditutup</span>
                    @endif
                </span>
            </div>
        </div>

        <!-- Messages Stream -->
        <div class="flex-1 p-6 overflow-y-auto space-y-4 bg-slate-50/50">
            
            <!-- Original Description -->
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs space-y-1.5">
                <span class="text-xs font-extrabold text-slate-900 block">
                    📋 Aduan yang Anda Ajukan:
                </span>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $ticket->description }}
                </p>
            </div>

            <!-- Messages Stream -->
            @forelse ($ticket->messages as $msg)
                <div class="space-y-1">
                    
                    @if ($msg->sender_role === 'user')
                        <!-- USER MESSAGE (Right Bubble) -->
                        <div class="flex justify-end items-end gap-2.5">
                            <div class="max-w-[85%] sm:max-w-[75%] space-y-1">
                                <div class="bg-[#FF4F17] text-white px-4 py-3 rounded-2xl rounded-tr-xs shadow-xs text-xs sm:text-sm leading-relaxed whitespace-pre-line">
                                    <p>{{ $msg->message }}</p>
                                </div>
                                <div class="flex items-center justify-end gap-1.5 text-[10px] text-slate-400">
                                    <span>{{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}</span>
                                    <span>• Anda</span>
                                </div>
                            </div>
                            <div class="w-8 h-8 rounded-xl bg-slate-200 border border-slate-300 flex items-center justify-center text-xs font-bold text-slate-700 flex-shrink-0 mb-4">
                                <span>{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
                            </div>
                        </div>

                    @else
                        <!-- ADMIN / CS MESSAGE (Left Bubble) -->
                        <div class="flex justify-start items-start gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-[#141414] flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-1 shadow-sm">
                                <span>CS</span>
                            </div>
                            <div class="max-w-[90%] sm:max-w-[80%] space-y-1">
                                <div class="bg-white border border-slate-200/90 text-slate-800 px-4 py-3.5 rounded-2xl rounded-tl-xs shadow-2xs space-y-1">
                                    <div class="flex items-center justify-between pb-1 border-b border-slate-100 text-[10px]">
                                        <span class="font-extrabold text-[#FF4F17]">
                                            {{ $msg->sender ? $msg->sender->name : 'Tim CS Support' }}
                                        </span>
                                        <span class="text-slate-400">
                                            {{ $msg->created_at ? $msg->created_at->format('d M Y · H:i') : '' }}
                                        </span>
                                    </div>
                                    <div class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                        {{ $msg->message }}
                                    </div>
                                </div>
                                <div class="text-[10px] text-slate-400 pl-1">
                                    <span>Customer Support PlanEvent</span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center py-6 text-slate-400 text-xs">
                    Belum ada tanggapan lanjutan dari tim CS.
                </div>
            @endforelse

        </div>

        <!-- Reply Input Form -->
        <div class="p-4 bg-white border-t border-slate-200/90">
            <form action="{{ route('participant.tickets.reply', $ticket->id) }}" method="POST" class="space-y-3">
                @csrf

                <div class="relative">
                    <textarea name="message" 
                              rows="3" 
                              required 
                              placeholder="Ketik tanggapan atau informasi tambahan untuk tim CS di sini..." 
                              class="w-full p-3.5 bg-slate-50 border border-[#E2E8F0] rounded-2xl text-xs sm:text-sm text-[#141414] placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none transition resize-none"></textarea>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">
                        Tim CS kami akan menerima notifikasi balasan Anda.
                    </span>

                    <button type="submit" 
                            class="px-5 py-2.5 rounded-2xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-bold text-xs shadow-xs transition flex items-center gap-2 cursor-pointer active:scale-95">
                        <span>Kirim Balasan</span>
                        <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
