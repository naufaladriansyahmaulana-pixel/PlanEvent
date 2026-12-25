@extends('layouts.participant')

@section('title', 'Tiket Aduan & Bantuan - PlanEvent')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <!-- Top Hero Card (Light, Clean, Uncluttered) -->
    <div class="relative overflow-hidden rounded-3xl bg-white/90 backdrop-blur-md border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <!-- Subtle Ambient Indigo Glow -->
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-indigo-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-2xl">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Tiket Bantuan & Aduan
                </h1>
            </div>

            <div class="flex-shrink-0">
                <a href="{{ route('participant.tickets.create') }}" 
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-bold text-xs sm:text-sm shadow-xs transition active:scale-95 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Buat Tiket Baru</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Tickets List Card -->
    <div class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <div class="px-6 py-4 sm:px-8 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">
                Daftar Tiket Aduan Anda
            </h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                {{ $tickets->total() }} Tiket
            </span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($tickets as $t)
                <div class="group p-6 sm:p-7 hover:bg-slate-50/80 transition flex flex-col md:flex-row md:items-center justify-between gap-5">
                    
                    <div class="space-y-2.5 flex-1 min-w-0">
                        <!-- Badges Row -->
                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Status Badge -->
                            @if ($t->status === 'open')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Menunggu Penanganan CS
                                </span>
                            @elseif ($t->status === 'in_progress')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                    Sedang Ditangani
                                </span>
                            @elseif ($t->status === 'resolved')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai / Teratasi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200/70">
                                    Ditutup
                                </span>
                            @endif

                            <!-- Ticket Number -->
                            <span class="font-mono text-xs font-medium text-slate-600 bg-slate-100/80 px-2.5 py-1 rounded-lg">
                                #{{ $t->ticket_number }}
                            </span>

                            <!-- Category -->
                            <span class="text-xs font-medium text-slate-500 bg-slate-50 border border-slate-200/60 px-2.5 py-1 rounded-lg">
                                {{ $t->category_label }}
                            </span>
                        </div>

                        <!-- Ticket Subject -->
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition">
                            <a href="{{ route('participant.tickets.show', $t->id) }}">
                                {{ $t->subject }}
                            </a>
                        </h3>

                        <!-- Excerpt -->
                        <p class="text-xs sm:text-sm text-slate-500 line-clamp-2 leading-relaxed">
                            {{ $t->latestMessage ? $t->latestMessage->message : $t->description }}
                        </p>

                        <!-- Meta Info -->
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400 pt-0.5">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Dibuat: {{ $t->created_at->format('d M Y, H:i') }}</span>
                            </span>
                            @if ($t->last_replied_at)
                                <span class="text-slate-300">•</span>
                                <span>Update: {{ $t->last_replied_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="flex items-center gap-2 flex-shrink-0 self-start md:self-center">
                        <a href="{{ route('participant.tickets.show', $t->id) }}" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-indigo-600 text-slate-700 hover:text-white font-bold text-xs border border-slate-200 hover:border-indigo-600 shadow-2xs hover:shadow-md hover:shadow-indigo-500/20 transition duration-200 group/btn">
                            <span>Buka Percakapan</span>
                            <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>

                </div>
            @empty
                <div class="p-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto text-xl">
                        🎫
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-800">Belum Ada Tiket Aduan</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto leading-relaxed">
                        Jika Anda mengalami kendala akun (seperti lupa kata sandi), kendala tiket, atau verifikasi, silakan buat tiket aduan baru.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('participant.tickets.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition">
                            <span>+ Buat Tiket Aduan Baru</span>
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($tickets->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tickets->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
