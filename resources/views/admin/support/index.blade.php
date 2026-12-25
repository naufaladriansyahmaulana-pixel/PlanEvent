@extends('layouts.admin')

@section('title', 'Live Chat Support - Admin Portal PlanEvent')
@section('page_title', 'Pusat Interaksi Live Chat Support')
@section('page_subtitle', 'Tanggapi pertanyaan langsung dari pengguna dan pemohon organizer.')

@section('content')
<div class="space-y-6">

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <div class="flex items-center gap-1 overflow-x-auto pb-1 md:pb-0 text-xs font-bold">
            <a href="{{ route('admin.cs.chats.index', array_filter(['status' => 'all', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua Percakapan ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.cs.chats.index', array_filter(['status' => 'open', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'open' ? 'bg-emerald-600 text-white shadow-xs font-black' : 'text-slate-600 hover:bg-slate-100' }}">
                Menunggu Tanggapan ({{ $counts['open'] }})
            </a>
            <a href="{{ route('admin.cs.chats.index', array_filter(['status' => 'answered', 'search' => $search])) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ $status === 'answered' ? 'bg-slate-800 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Sudah Dibalas ({{ $counts['answered'] }})
            </a>
        </div>

        <form action="{{ route('admin.cs.chats.index') }}" method="GET" class="relative w-full md:w-72">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none">
        </form>

    </div>

    <!-- Table of Chats -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/70">
                    <tr>
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Pesan Terakhir</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Ditangani Oleh</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse ($chats as $chat)
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <td class="py-4 px-6">
                                <div class="space-y-0.5">
                                    <span class="font-extrabold text-slate-900 block">{{ $chat->user ? $chat->user->name : 'Pengguna' }}</span>
                                    <span class="text-xs text-slate-400">{{ $chat->user ? $chat->user->email : '-' }}</span>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-slate-600 max-w-md leading-relaxed text-xs">
                                @if ($chat->latestMessage)
                                    <span class="font-bold text-slate-800">{{ $chat->latestMessage->sender_type === 'user' ? 'User:' : ($chat->latestMessage->sender_type === 'agent' ? 'Admin:' : 'Bot:') }}</span>
                                    {{ Str::limit($chat->latestMessage->message, 80) }}
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $chat->latestMessage->created_at ? $chat->latestMessage->created_at->diffForHumans() : '' }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ada pesan</span>
                                @endif
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                @php
                                    $hasUnreadUserMsg = $chat->messages->where('sender_type', 'user')->where('is_read', false)->isNotEmpty();
                                @endphp
                                @if ($hasUnreadUserMsg)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold shadow-xs animate-pulse">
                                        <span class="w-2 h-2 rounded-full bg-white"></span>
                                        <span>Pesan Baru (Perlu Dibalas)</span>
                                    </span>
                                @elseif ($chat->status === 'open')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        <span>Menunggu Respon</span>
                                    </span>
                                @elseif ($chat->status === 'answered')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        <span>Terjawab</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-50 text-slate-500 text-xs font-medium">
                                        <span>Ditutup</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap text-xs text-slate-500">
                                @if ($chat->assignedAgent)
                                    <span class="font-bold text-slate-800">{{ $chat->assignedAgent->name }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('admin.cs.chats.show', $chat->id) }}" 
                                   class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition">
                                    <span>Buka Percakapan</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 font-medium">
                                Tidak ada percakapan chat support yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($chats->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $chats->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
