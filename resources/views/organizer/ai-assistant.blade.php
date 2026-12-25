@extends('layouts.organizer')

@section('title', 'Organizer AI Financial Advisor')

@section('content')
<style>
/* 3D Embossed Typography Animation for Organizer Welcome Greeting */
@keyframes timbulPopOrg {
    0% {
        opacity: 0;
        transform: scale(0.85) translateY(24px);
    }
    60% {
        opacity: 1;
        transform: scale(1.03) translateY(-4px);
    }
    100% {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@keyframes floatOrg {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-8px);
    }
}

@keyframes textShimmerOrg {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

.huruf-timbul-title-org {
    display: inline-block;
    background: linear-gradient(135deg, #047857 0%, #10B981 35%, #059669 65%, #0D9488 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 2px 2px rgba(255, 255, 255, 0.9)) 
            drop-shadow(0 6px 12px rgba(16, 185, 129, 0.28)) 
            drop-shadow(0 14px 28px rgba(16, 185, 129, 0.20));
    animation: timbulPopOrg 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards, 
               floatOrg 4s ease-in-out infinite 0.9s,
               textShimmerOrg 6s ease-in-out infinite;
}

.huruf-timbul-badge-org {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 1rem;
    border-radius: 9999px;
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    box-shadow: 
        0 4px 10px rgba(16, 185, 129, 0.12),
        inset 0 1px 1px rgba(255, 255, 255, 0.9),
        inset 0 -2px 4px rgba(16, 185, 129, 0.15);
    animation: timbulPopOrg 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>

<div x-data="organizerAiApp()" x-init="init()" class="max-w-7xl mx-auto space-y-6">

    <!-- Hero Card Header & Real-Time Financial Quick Stats -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-teal-950 to-emerald-950 text-white p-6 sm:p-8 shadow-xl border border-emerald-500/20">
        <!-- Ambient Glow -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-3">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-600 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span>Organizer AI Assistant</span>
                </h1>

                <p class="text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Tanyakan langsung performa keuangan event Anda: analisa perbandingan <strong>untung vs rugi</strong>, ringkasan pendapatan tiket, hingga evaluasi efisiensi pos pengeluaran anggaran.
                </p>
            </div>
        </div>
    </div>

    <!-- Organizer Prompt Templates -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm space-y-3.5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                    Template Pertanyaan Penyelenggara
                </h3>
            </div>
            <span class="text-[11px] text-slate-400 font-medium">Klik tombol di bawah untuk bertanya secara instan tanpa mengetik:</span>
        </div>

        <!-- Category Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
            <button type="button" 
                    @click="activeCategory = 'all'" 
                    :class="activeCategory === 'all' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex-shrink-0 cursor-pointer">
                Semua Kategori
            </button>
            @foreach($faqCategories as $categoryName => $items)
                <button type="button" 
                        @click="activeCategory = '{{ $categoryName }}'" 
                        :class="activeCategory === '{{ $categoryName }}' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex-shrink-0 cursor-pointer">
                    {{ $categoryName }}
                </button>
            @endforeach
        </div>

        <!-- Prompts Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 pt-1">
            @foreach($faqCategories as $categoryName => $items)
                @foreach($items as $faq)
                    <button type="button" 
                            x-show="activeCategory === 'all' || activeCategory === '{{ $categoryName }}'"
                            @click="sendQuickPrompt('{{ addslashes($faq['question']) }}')" 
                            :disabled="isLoading"
                            class="text-left p-3 rounded-2xl border border-slate-200 hover:border-emerald-300 bg-slate-50/70 hover:bg-emerald-50/50 transition-all duration-200 group cursor-pointer flex items-start gap-2.5">
                        <span class="text-base flex-shrink-0 p-1.5 rounded-xl bg-white border border-slate-100 shadow-2xs group-hover:scale-110 transition">
                            {{ $faq['icon'] }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 block line-clamp-1 transition">
                                {{ $faq['short'] }}
                            </span>
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5 leading-tight">
                                {{ $faq['question'] }}
                            </p>
                        </div>
                    </button>
                @endforeach
            @endforeach
        </div>
    </div>

    <!-- MAIN CHAT & CONVERSATION HISTORY SPLIT LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- LEFT COLUMN: CONVERSATION HISTORY SIDEBAR (4 Cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-4 flex flex-col h-[650px] overflow-hidden">
            <!-- New Chat Primary Action -->
            <button type="button" 
                    @click="startNewChat()" 
                    class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-emerald-500/20 transition flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span> Percakapan Baru</span>
            </button>

            <!-- Section Title -->
            <div class="flex items-center justify-between px-2 pt-4 pb-2 border-b border-slate-100">
                <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Riwayat Analisis AI</span>
                </span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-100">
                    <span x-text="conversations.length"></span> Sesi
                </span>
            </div>

            <!-- Scrollable Conversation List -->
            <div class="flex-1 overflow-y-auto space-y-1.5 pt-3 pr-1">
                <!-- Empty State -->
                <template x-if="conversations.length === 0">
                    <div class="text-center py-12 px-4 space-y-2 text-slate-400">
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto text-lg text-slate-500">
                            📊
                        </div>
                        <p class="text-xs font-semibold text-slate-600">Belum ada riwayat analisis</p>
                        <p class="text-[11px] leading-relaxed">Ketik pertanyaan keuangan pertama Anda untuk memulai sesi.</p>
                    </div>
                </template>

                <!-- Conversation Items Loop -->
                <template x-for="conv in conversations" :key="conv.id">
                    <div @click="selectConversation(conv)"
                         :class="activeConversationId === conv.id ? 'bg-emerald-50/90 border-emerald-300 ring-1 ring-emerald-400/40 text-emerald-950' : 'bg-slate-50/70 border-slate-200/80 hover:bg-slate-100 hover:border-slate-300 text-slate-700'"
                         class="group p-3 rounded-2xl border transition-all duration-200 cursor-pointer flex items-center justify-between gap-2.5">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5 mb-0.5">
                                <span class="w-1.5 h-1.5 rounded-full" :class="activeConversationId === conv.id ? 'bg-emerald-600' : 'bg-slate-300'"></span>
                                <span class="text-xs font-bold truncate block" x-text="conv.title || 'Analisis Keuangan'"></span>
                            </div>
                            <span class="text-[10px] text-slate-400 block pl-3">
                                Terakhir update
                            </span>
                        </div>

                        <!-- Delete Button -->
                        <button type="button" 
                                @click="deleteConv(conv.id, $event)" 
                                title="Hapus riwayat obrolan ini"
                                class="opacity-0 group-hover:opacity-100 p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer flex-shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- RIGHT COLUMN: MAIN CHAT WINDOW AREA (8 Cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/90 shadow-sm flex flex-col h-[650px] overflow-hidden">
            
            <!-- Chat Header Bar -->
            <div class="px-6 py-3.5 bg-slate-50 border-b border-slate-200/90 flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative flex-shrink-0">
                        <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center font-bold shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 border-2 border-white"></span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-xs sm:text-sm font-extrabold text-slate-900 truncate" x-text="activeTitle || 'Konsultasi AI Finansial Acara'"></h2>
                        <div class="flex items-center gap-2 text-[11px] text-slate-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span>Live Analisis Aktif</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat Messages Container -->
            <div x-ref="messagesContainer" class="flex-1 p-6 overflow-y-auto space-y-5 bg-[#FAFAFC] flex flex-col">
                
                <!-- Sleek Animated Welcome Greeting Card (Shown when messages are empty) -->
                <div x-show="messages.length === 0" 
                     x-transition:enter="transition ease-out duration-400 transform"
                     x-transition:enter-start="opacity-0 scale-90 translate-y-6"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-300 transform"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-90 -translate-y-6"
                     class="flex flex-col items-center justify-center my-auto py-12 px-4 text-center select-none relative">
                    
                    <!-- Ambient Glow Background -->
                    <div class="absolute w-80 h-80 rounded-full bg-gradient-to-tr from-emerald-500/15 via-teal-500/10 to-indigo-500/15 blur-3xl pointer-events-none -z-10 animate-pulse"></div>

                    <div class="space-y-4 max-w-xl mx-auto">
                        <!-- 3D Embossed Typography Title -->
                        <h2 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">
                            <span class="huruf-timbul-title-org">Selamat Datang di<br>Organizer AI Assistant ✨</span>
                        </h2>

                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed font-medium">
                            Saya siap membantu menganalisa performa keuangan acara Anda, perbandingan untung rugi, serta efisiensi anggaran kepanitiaan.
                        </p>
                    </div>
                </div>

                <!-- Messages Loop -->
                <template x-for="(msg, index) in messages" :key="index">
                    <div class="space-y-1">
                        
                        <!-- USER MESSAGE (Right) -->
                        <div x-show="msg.role === 'user'" class="flex justify-end items-end gap-2.5">
                            <div class="max-w-[85%] sm:max-w-[75%] space-y-1">
                                <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-4 py-3 rounded-2xl rounded-tr-xs shadow-md shadow-emerald-500/20 text-xs sm:text-sm leading-relaxed whitespace-pre-line">
                                    <p x-text="msg.message"></p>
                                </div>
                                <div class="flex items-center justify-end gap-1.5 text-[10px] text-slate-400">
                                    <span x-text="msg.time || 'Baru saja'"></span>
                                    <span>• Anda</span>
                                </div>
                            </div>
                            <div class="w-8 h-8 rounded-xl bg-slate-200 border border-slate-300 flex items-center justify-center text-xs font-bold text-slate-700 flex-shrink-0 mb-4">
                                <span>{{ strtoupper(substr(Auth::user()->name ?? 'O', 0, 1)) }}</span>
                            </div>
                        </div>

                        <!-- AI ASSISTANT MESSAGE (Left) -->
                        <div x-show="msg.role === 'assistant'" class="flex justify-start items-start gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-emerald-600 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-1 shadow-sm">
                                <span>AI</span>
                            </div>
                            <div class="max-w-[90%] sm:max-w-[80%] space-y-1.5">
                                <div class="bg-white border border-slate-200/90 text-slate-800 px-4 py-3.5 rounded-2xl rounded-tl-xs shadow-2xs space-y-2">
                                    
                                    <div class="flex items-center justify-between pb-1 border-b border-slate-100">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                            <span>📊 Analisa Keuangan Terkini</span>
                                        </span>

                                        <!-- Copy Button -->
                                        <button type="button" 
                                                @click="copyText(msg.message, index)" 
                                                class="text-[11px] text-slate-400 hover:text-emerald-600 transition flex items-center gap-1 cursor-pointer"
                                                title="Salin analisa">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                            <span x-text="copiedIndex === index ? 'Tersalin!' : 'Salin'"></span>
                                        </button>
                                    </div>

                                    <!-- Message Text (Markdown Formatted without raw asterisks) -->
                                    <div class="text-xs sm:text-sm text-slate-700 leading-relaxed select-text space-y-1" x-html="formatMarkdown(msg.message)"></div>
                                </div>

                                <div class="text-[10px] text-slate-400 pl-1">
                                    <span x-text="msg.time || 'Baru saja'"></span>
                                    <span>• PlanEvent AI Financial Advisor</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </template>

                <!-- Loading Indicator (Typing Dots) -->
                <div x-show="isLoading" x-cloak style="display: none;" class="flex items-start gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 animate-pulse">
                        <span>AI</span>
                    </div>
                    <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-xs px-4 py-3 shadow-2xs flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-bounce" style="animation-delay: 300ms"></span>
                        <span class="text-xs text-slate-500 font-medium pl-1">AI sedang menganalisis data acara Anda...</span>
                    </div>
                </div>

            </div>

            <!-- Sticky Chat Input Form -->
            <div class="p-4 bg-white border-t border-slate-200/90">
                <form @submit.prevent="sendMessage()" class="flex items-center gap-3">
                    <div class="relative flex-1">
                        <input type="text" 
                               x-ref="messageInput"
                               x-model="inputMessage" 
                               :disabled="isLoading"
                               placeholder="Tanyakan pendapatan, untung/rugi, atau analisa acara..." 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition pr-10">
                        
                        <button type="button" 
                                x-show="inputMessage.trim()" 
                                @click="inputMessage = ''" 
                                class="absolute right-3 top-3 text-slate-400 hover:text-slate-600 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Send Button -->
                    <button type="submit" 
                            :disabled="isLoading || !inputMessage.trim()"
                            class="px-5 py-3 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-emerald-500/20 transition flex items-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex-shrink-0 active:scale-95">
                        <span>Kirim</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>

<script>
function organizerAiApp() {
    return {
        conversations: @json($conversations ?? []),
        activeSessionId: '{{ $activeSessionId }}',
        activeConversationId: {{ $activeConversation ? $activeConversation->id : 'null' }},
        activeTitle: '{{ $activeConversation ? addslashes($activeConversation->title) : 'Analisis Finansial Baru' }}',
        messages: @json($formattedMessages ?? []),
        inputMessage: '',
        isLoading: false,
        copiedIndex: null,
        activeCategory: 'all',

        init() {
            this.scrollToBottom();
            this.$nextTick(() => {
                if (this.$refs.messageInput) {
                    this.$refs.messageInput.focus();
                }
            });
        },

        async startNewChat() {
            try {
                const res = await fetch('{{ route('organizer.ai-assistant.new') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    this.activeSessionId = data.session_id;
                    this.activeConversationId = null;
                    this.activeTitle = 'Analisis Finansial Baru';
                    this.messages = [];
                    this.$nextTick(() => {
                        if (this.$refs.messageInput) this.$refs.messageInput.focus();
                    });
                }
            } catch (e) {
                console.error('Error starting new organizer chat:', e);
            }
        },

        async selectConversation(conv) {
            if (this.isLoading) return;
            this.isLoading = true;

            try {
                const res = await fetch(`/organizer/ai-assistant/conversations/${conv.id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    this.activeSessionId = data.conversation.session_id;
                    this.activeConversationId = data.conversation.id;
                    this.activeTitle = data.conversation.title;
                    this.messages = data.messages || [];
                    this.scrollToBottom();
                }
            } catch (e) {
                console.error('Error loading organizer conversation:', e);
            } finally {
                this.isLoading = false;
                this.$nextTick(() => {
                    if (this.$refs.messageInput) this.$refs.messageInput.focus();
                });
            }
        },

        async deleteConv(convId, event) {
            event.stopPropagation();
            if (!confirm('Hapus sesi analisis ini dari riwayat?')) return;

            try {
                const res = await fetch(`/organizer/ai-assistant/conversations/${convId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    this.conversations = this.conversations.filter(c => c.id !== convId);
                    if (this.activeConversationId === convId) {
                        if (this.conversations.length > 0) {
                            this.selectConversation(this.conversations[0]);
                        } else {
                            this.startNewChat();
                        }
                    }
                }
            } catch (e) {
                console.error('Delete conversation error:', e);
            }
        },

        typewriter(fullText, targetIndex) {
            if (!fullText) return;
            const words = fullText.split(/(\s+)/);
            let currentText = '';
            let i = 0;
            const speed = 12; // ms per chunk (smooth & responsif ala ChatGPT)

            const interval = setInterval(() => {
                if (i < words.length) {
                    currentText += words[i];
                    if (this.messages[targetIndex]) {
                        this.messages[targetIndex].message = currentText;
                    }
                    this.scrollToBottom();
                    i++;
                } else {
                    clearInterval(interval);
                    if (this.messages[targetIndex]) {
                        this.messages[targetIndex].message = fullText;
                    }
                    this.scrollToBottom();
                }
            }, speed);
        },

        async sendMessage() {
            const text = this.inputMessage.trim();
            if (!text || this.isLoading) return;

            this.messages.push({
                role: 'user',
                message: text,
                time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
            });

            this.inputMessage = '';
            this.isLoading = true;
            this.scrollToBottom();

            try {
                const response = await fetch('{{ route('organizer.ai-assistant.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        message: text,
                        session_id: this.activeSessionId 
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    this.isLoading = false;

                    const assistantIndex = this.messages.length;
                    this.messages.push({
                        role: 'assistant',
                        message: '',
                        time: data.time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                    });

                    // Efek mengetik per kata/baris ala ChatGPT
                    this.typewriter(data.answer, assistantIndex);

                    // Update active conversation details
                    if (data.session_id) {
                        this.activeSessionId = data.session_id;
                    }
                    if (data.conversation_id) {
                        this.activeConversationId = data.conversation_id;
                    }
                    if (data.conversation_title) {
                        this.activeTitle = data.conversation_title;
                    }

                    // Update or insert into conversation list
                    const existingIdx = this.conversations.findIndex(c => c.id === this.activeConversationId);
                    if (existingIdx !== -1) {
                        this.conversations[existingIdx].title = this.activeTitle;
                        const item = this.conversations.splice(existingIdx, 1)[0];
                        this.conversations.unshift(item);
                    } else if (data.conversation_id) {
                        this.conversations.unshift({
                            id: data.conversation_id,
                            session_id: this.activeSessionId,
                            title: this.activeTitle
                        });
                    }
                } else {
                    this.messages.push({
                        role: 'assistant',
                        message: 'Mohon maaf, terjadi kendala saat memproses analisa acara. Silakan coba kembali.',
                        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                    });
                }
            } catch (err) {
                console.error('Organizer AI error:', err);
                this.messages.push({
                    role: 'assistant',
                    message: 'Koneksi terputus. Silakan periksa jaringan internet Anda.',
                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                });
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
                this.$nextTick(() => {
                    if (this.$refs.messageInput) {
                        this.$refs.messageInput.focus();
                    }
                });
            }
        },

        sendQuickPrompt(questionText) {
            this.inputMessage = questionText;
            this.sendMessage();
        },

        async clearHistory() {
            if (!confirm('Apakah Anda yakin ingin membersihkan pesan obrolan ini?')) {
                return;
            }

            try {
                const response = await fetch('{{ route('organizer.ai-assistant.clear') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ session_id: this.activeSessionId })
                });

                if (response.ok) {
                    this.messages = [];
                }
            } catch (err) {
                console.error('Clear error:', err);
            }
        },

        copyText(text, index) {
            navigator.clipboard.writeText(text).then(() => {
                this.copiedIndex = index;
                setTimeout(() => {
                    this.copiedIndex = null;
                }, 2000);
            });
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },

        formatMarkdown(text) {
            if (!text) return '';
            let html = text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');

            // Headers
            html = html.replace(/^### (.*$)/gim, '<h4 class="text-xs sm:text-sm font-black text-slate-900 mt-3 mb-1 flex items-center gap-1.5">$1</h4>');
            html = html.replace(/^## (.*$)/gim, '<h3 class="text-sm sm:text-base font-black text-slate-900 mt-3 mb-1.5">$1</h3>');
            html = html.replace(/^# (.*$)/gim, '<h2 class="text-base sm:text-lg font-black text-slate-900 mt-3.5 mb-2">$1</h2>');

            // Bold + Italic: ***text***
            html = html.replace(/\*\*\*(.*?)\*\*\*/g, '<strong class="font-extrabold text-slate-900"><em class="italic">$1</em></strong>');

            // Bold: **text**
            html = html.replace(/\*\*(.*?)\*\*/g, '<strong class="font-extrabold text-slate-900">$1</strong>');

            // Italic: *text*
            html = html.replace(/(^|[^\*])\*([^\*\n]+)\*/g, '$1<em class="italic text-slate-800">$2</em>');

            // Unordered list items: "- item" or "* item"
            html = html.replace(/^\s*[\-\*]\s+(.*$)/gim, '<div class="flex items-start gap-2 my-1 pl-1"><span class="text-emerald-500 font-bold mt-0.5">•</span><div class="flex-1 text-slate-700 leading-relaxed">$1</div></div>');

            // Ordered list items: "1. item"
            html = html.replace(/^\s*(\d+)\.\s+(.*$)/gim, '<div class="flex items-start gap-2 my-1 pl-1"><span class="w-5 h-5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-extrabold flex items-center justify-center flex-shrink-0 mt-0.5">$1</span><div class="flex-1 text-slate-700 leading-relaxed">$2</div></div>');

            // Line breaks
            html = html.replace(/\n\n+/g, '<div class="h-2"></div>');
            html = html.replace(/\n/g, '<br>');

            return html;
        }
    };
}
</script>
@endsection
