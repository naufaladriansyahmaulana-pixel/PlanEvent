@php
    $unreadCsMessagesCount = 0;
    if (Auth::check()) {
        $unreadCsMessagesCount = \App\Models\SupportMessage::whereHas('chat', function ($q) {
            $q->where('user_id', Auth::id());
        })->where('sender_type', 'agent')->where('is_read', false)->count();
    }
@endphp

<div x-data="supportChatWidget()" 
     class="fixed bottom-6 right-6 z-50">

    <!-- Floating Launcher Trigger Button -->
    <button type="button" 
            @click="toggleChat()" 
            class="w-14 h-14 rounded-2xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white shadow-xl hover:scale-105 active:scale-95 transition-all duration-200 flex items-center justify-center relative group cursor-pointer"
            title="Pusat Bantuan CS Support">
        <svg x-show="!isOpen" class="w-6 h-6 transition-transform duration-200 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        <svg x-show="isOpen" x-cloak class="w-6 h-6 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>

        <!-- Unread Pulse Dot -->
        <span x-show="unreadCount > 0 && !isOpen" x-cloak class="absolute -top-1 -right-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-rose-500 text-[9px] font-black text-white items-center justify-center" x-text="unreadCount"></span>
        </span>
    </button>

    <!-- Chat Modal Window Box -->
    <div x-show="isOpen" 
         x-cloak 
         x-transition:enter="transition ease-out duration-250" 
         x-transition:enter-start="opacity-0 translate-y-6 scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
         x-transition:leave-end="opacity-0 translate-y-6 scale-95" 
         class="absolute bottom-18 right-0 w-[94vw] sm:w-[420px] max-w-md h-[580px] max-h-[85vh] bg-white rounded-3xl shadow-2xl border border-[#E5E5E0] flex flex-col overflow-hidden backdrop-blur-xl">

        <!-- Unified Modern Header -->
        <div class="px-5 py-4 bg-[#141414] text-white flex items-center justify-between border-b border-white/10 relative overflow-hidden flex-shrink-0">
            <!-- Subtle Glow Background -->
            <div class="absolute -right-8 -top-8 w-32 h-32 bg-[#FF4F17]/10 rounded-full blur-xl pointer-events-none"></div>

            <div class="flex items-center gap-3 relative z-10">
                <div class="w-10 h-10 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-black tracking-tight text-white flex items-center gap-1.5">
                        <span>Pusat Bantuan CS</span>
                    </h3>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[11px] text-slate-300 font-medium">Online · Siap Membantu Anda</span>
                    </div>
                </div>
            </div>

            <!-- Header Action Buttons (Clean & Consistent) -->
            <div class="flex items-center gap-1.5 relative z-10">
                <!-- Start New Chat Button -->
                <button type="button" 
                        @click="startNewChat()" 
                        class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white transition cursor-pointer"
                        title="Mulai Percakapan Baru">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                </button>

                <!-- Tickets Official Portal Link -->
                <a href="{{ route('participant.tickets.index') }}" 
                   class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white transition cursor-pointer"
                   title="Buka Tiket Aduan Resmi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/></svg>
                </a>

                <!-- Close Modal Button -->
                <button type="button" 
                        @click="closeChat()" 
                        class="p-2 rounded-xl bg-white/10 hover:bg-rose-500/80 text-slate-300 hover:text-white transition cursor-pointer" 
                        title="Tutup Chat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Modern Segmented Tab Switcher -->
        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between gap-3 flex-shrink-0">
            <div class="bg-slate-200/70 p-1 rounded-xl flex items-center gap-1 text-xs font-bold">
                <button type="button" 
                        @click="switchToChat()" 
                        :class="activeTab === 'chat' ? 'bg-white text-[#FF4F17] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1 rounded-lg transition duration-150 cursor-pointer flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span>Percakapan</span>
                </button>

                <button type="button" 
                        @click="switchToHistory()" 
                        :class="activeTab === 'history' ? 'bg-white text-[#FF4F17] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3 py-1 rounded-lg transition duration-150 cursor-pointer flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Riwayat</span>
                </button>
            </div>

            <!-- Current Session Status Indicator -->
            <div x-show="activeTab === 'chat'" class="text-[11px] font-bold">
                <span x-show="chatStatus === 'answered'" class="text-emerald-700 bg-emerald-100/80 border border-emerald-200 px-2.5 py-0.5 rounded-full inline-flex items-center gap-1.5 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Dibalas CS</span>
                </span>
                <span x-show="chatStatus === 'open'" class="text-[#FF4F17] bg-[#FFEAE3] border border-[#FFD2C4] px-2.5 py-0.5 rounded-full inline-flex items-center gap-1.5 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF4F17] animate-pulse"></span>
                    <span>Menunggu Balasan</span>
                </span>
                <span x-show="chatStatus === 'closed'" class="text-slate-600 bg-slate-200 px-2 py-0.5 rounded-full text-[10px]">
                    Selesai
                </span>
            </div>
        </div>

        <!-- TAB 1: ACTIVE CHAT CONVERSATION -->
        <div x-show="activeTab === 'chat'" class="flex-1 flex flex-col min-h-0 bg-slate-50/50">
            <!-- Chat Messages Container -->
            <div x-ref="chatMessagesContainer" class="flex-1 p-4 overflow-y-auto space-y-4 text-xs">
                
                <!-- Loading State -->
                <div x-show="isLoading" class="flex items-center justify-center py-10 text-slate-400 gap-2">
                    <svg class="w-4 h-4 animate-spin text-[#FF4F17]" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-xs font-semibold">Menghubungkan layanan...</span>
                </div>

                <!-- Messages Loop -->
                <template x-for="msg in messages" :key="msg.id">
                    <div class="space-y-1">
                        
                        <!-- SENDER: USER (Bubble Right) -->
                        <div x-show="msg.sender_type === 'user'" class="flex justify-end">
                            <div class="max-w-[84%] bg-[#FF4F17] text-white px-4 py-3 rounded-2xl rounded-tr-xs shadow-xs space-y-1">
                                <p class="text-xs leading-relaxed whitespace-pre-line font-medium" x-text="msg.message"></p>
                                <span class="text-[10px] text-white/80 block text-right font-medium" x-text="msg.time"></span>
                            </div>
                        </div>

                        <!-- SENDER: BOT or AGENT (Bubble Left) -->
                        <div x-show="msg.sender_type !== 'user'" class="flex justify-start items-start gap-2.5">
                            <!-- Avatar -->
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white flex-shrink-0 mt-0.5 shadow-xs"
                                 :class="msg.sender_type === 'agent' ? 'bg-[#141414] text-white border border-[#E5E5E0]' : 'bg-[#FF4F17] text-white'">
                                <template x-if="msg.sender_type === 'agent'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </template>
                                <template x-if="msg.sender_type !== 'agent'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </template>
                            </div>

                            <div class="max-w-[84%] bg-white border border-slate-200/90 text-slate-800 px-4 py-3 rounded-2xl rounded-tl-xs shadow-xs space-y-1.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider block text-[#FF4F17]"
                                          x-text="msg.sender_type === 'agent' ? (msg.sender_name + ' • CS Staff') : 'Asisten Virtual PlanEvent'"></span>
                                    <template x-if="msg.sender_type === 'agent'">
                                        <svg class="w-3.5 h-3.5 text-[#FF4F17]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    </template>
                                </div>
                                <div class="text-xs leading-relaxed text-slate-700 select-text space-y-1 font-normal" x-html="formatMarkdown(msg.message)"></div>
                                <span class="text-[10px] text-slate-400 block text-right font-medium" x-text="msg.time"></span>
                            </div>
                        </div>

                    </div>
                </template>

                <!-- Quick Action Chips (Topik Bantuan Terstruktur) -->
                <div x-show="messages.length <= 2" class="pt-3 space-y-2 border-t border-slate-200/60 mt-3">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block px-1">Topik Bantuan Cepat:</span>
                    <div class="grid grid-cols-1 gap-1.5">
                        <button type="button" 
                                @click="sendQuickQuestion('Bagaimana syarat dokumen untuk verifikasi akun organizer?')" 
                                class="text-left text-xs bg-white hover:bg-[#FAF9F6] border border-slate-200/90 hover:border-[#FF4F17] text-slate-700 hover:text-[#FF4F17] p-2.5 rounded-xl transition cursor-pointer flex items-center justify-between group shadow-2xs">
                            <span class="font-semibold">📄 Syarat dokumen verifikasi organizer</span>
                            <span class="text-slate-400 group-hover:text-[#FF4F17] group-hover:translate-x-0.5 transition">→</span>
                        </button>

                        <button type="button" 
                                @click="sendQuickQuestion('Berapa lama proses review pengajuan?')" 
                                class="text-left text-xs bg-white hover:bg-[#FAF9F6] border border-slate-200/90 hover:border-[#FF4F17] text-slate-700 hover:text-[#FF4F17] p-2.5 rounded-xl transition cursor-pointer flex items-center justify-between group shadow-2xs">
                            <span class="font-semibold">⏱️ Berapa lama estimasi review event?</span>
                            <span class="text-slate-400 group-hover:text-[#FF4F17] group-hover:translate-x-0.5 transition">→</span>
                        </button>

                        <button type="button" 
                                @click="sendQuickQuestion('Saya butuh bantuan kendala tiket dan pendaftaran event.')" 
                                class="text-left text-xs bg-white hover:bg-[#FAF9F6] border border-slate-200/90 hover:border-[#FF4F17] text-slate-700 hover:text-[#FF4F17] p-2.5 rounded-xl transition cursor-pointer flex items-center justify-between group shadow-2xs">
                            <span class="font-semibold">🎟️ Kendala tiket dan pembayaran QR</span>
                            <span class="text-slate-400 group-hover:text-[#FF4F17] group-hover:translate-x-0.5 transition">→</span>
                        </button>

                        <button type="button" 
                                @click="sendQuickQuestion('Saya ingin berbicara langsung dengan CS manusia.')" 
                                class="text-left text-xs bg-[#FFEAE3] hover:bg-[#FFD2C4] border border-[#FFD2C4] text-[#FF4F17] p-2.5 rounded-xl transition cursor-pointer flex items-center justify-between group shadow-2xs">
                            <span class="font-bold">🙋 Bicara langsung dengan Tim CS</span>
                            <span class="text-[#FF4F17] group-hover:translate-x-0.5 transition">→</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Escalation Notice & Formal Ticket Link -->
            <div class="px-4 py-2 bg-[#FAF9F6] border-t border-[#E5E5E0] flex items-center justify-between text-[11px] text-slate-600">
                <span class="font-medium">Perlu lampirkan bukti transfer?</span>
                <a href="{{ route('participant.tickets.create') }}" class="font-bold text-[#FF4F17] hover:underline transition">
                    Buat Tiket Resmi →
                </a>
            </div>

            <!-- Chat Input Form -->
            <div class="p-3.5 bg-white border-t border-slate-200/80">
                <form @submit.prevent="sendChatMessage()" class="flex items-center gap-2">
                    <input type="text" 
                           x-ref="chatInput" 
                           x-model="newMessage" 
                           :placeholder="chatStatus === 'closed' ? 'Kirim pesan untuk melanjutkan sesi ini...' : 'Ketik pertanyaan atau keluhan Anda...'" 
                           class="flex-1 px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-[#FF4F17]/30 focus:border-[#FF4F17] outline-none transition font-medium">
                    <button type="submit" 
                            :disabled="!newMessage.trim() || isSending" 
                            class="p-3 rounded-2xl brand-btn-primary disabled:opacity-40 text-white shadow-xs transition flex-shrink-0 cursor-pointer"
                            title="Kirim Pesan">
                        <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- TAB 2: HISTORY LIST OF CONVERSATIONS -->
        <div x-show="activeTab === 'history'" class="flex-1 p-4 overflow-y-auto bg-slate-50/50 space-y-3">
            
            <div class="flex items-center justify-between pb-1">
                <span class="text-xs font-black text-slate-800 uppercase tracking-wider">Riwayat Percakapan CS</span>
                <button type="button" 
                        @click="startNewChat()" 
                        class="text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B] flex items-center gap-1 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Mulai Baru</span>
                </button>
            </div>

            <div x-show="isLoadingHistory" class="flex items-center justify-center py-12 text-slate-400 gap-2">
                <svg class="w-4 h-4 animate-spin text-[#FF4F17]" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-xs font-semibold">Memuat riwayat...</span>
            </div>

            <template x-for="item in historyList" :key="item.id">
                <div @click="switchToChat(item.id)" 
                     class="p-4 bg-white border border-slate-200/90 hover:border-[#FF4F17] rounded-2xl shadow-2xs hover:shadow-sm transition cursor-pointer space-y-2 group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-900 group-hover:text-[#FF4F17] transition truncate max-w-[210px]" x-text="item.subject"></span>
                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full"
                              :class="{
                                  'bg-emerald-100 text-emerald-800': item.status === 'answered',
                                  'bg-amber-100 text-amber-800': item.status === 'open',
                                  'bg-slate-100 text-slate-600': item.status === 'closed'
                              }" 
                              x-text="item.status_label"></span>
                    </div>

                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed font-normal" x-text="item.last_message"></p>

                    <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[11px] text-slate-400 font-medium">
                        <span x-text="item.last_message_time"></span>
                        <span class="text-[#FF4F17] font-bold group-hover:translate-x-0.5 transition-transform flex items-center gap-1">
                            <span>Buka sesi</span>
                            <span>→</span>
                        </span>
                    </div>
                </div>
            </template>

            <div x-show="!isLoadingHistory && historyList.length === 0" class="text-center py-12 text-slate-400 text-xs">
                Belum ada riwayat percakapan sebelumnya.
            </div>

        </div>

    </div>

</div>

<script>
    window.openSupportChat = function() {
        window.dispatchEvent(new CustomEvent('open-support-chat'));
    };

    function supportChatWidget() {
        return {
            isOpen: false,
            unreadCount: {{ $unreadCsMessagesCount }},
            activeTab: 'chat', // 'chat' or 'history'
            currentChatId: null,
            chatStatus: 'open',
            assignedAgent: null,
            messages: [],
            historyList: [],
            newMessage: '',
            isLoading: false,
            isLoadingHistory: false,
            isSending: false,
            pollInterval: null,

            init() {
                window.addEventListener('open-support-chat', () => {
                    this.openChat();
                });

                window.addEventListener('load-chat-messages', () => {
                    this.openChat();
                });
            },

            openChat() {
                this.isOpen = true;
                this.unreadCount = 0;
                this.activeTab = 'chat';
                this.loadMessages();
                this.startPolling();
                this.$nextTick(() => {
                    if (this.$refs.chatInput) {
                        this.$refs.chatInput.focus();
                    }
                });
            },

            closeChat() {
                this.isOpen = false;
                if (this.pollInterval) {
                    clearInterval(this.pollInterval);
                    this.pollInterval = null;
                }
            },

            toggleChat() {
                if (this.isOpen) {
                    this.closeChat();
                } else {
                    this.openChat();
                }
            },

            startPolling() {
                if (!this.pollInterval) {
                    this.pollInterval = setInterval(() => {
                        if (this.isOpen && this.activeTab === 'chat') {
                            this.loadMessages(false);
                        }
                    }, 4000);
                }
            },

            async loadMessages(showLoading = true) {
                if (showLoading && this.messages.length === 0) {
                    this.isLoading = true;
                }
                try {
                    const url = this.currentChatId 
                        ? `{{ route('participant.support.chat') }}?chat_id=${this.currentChatId}` 
                        : '{{ route('participant.support.chat') }}';

                    const res = await fetch(url, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.currentChatId = data.chat_id;
                        this.chatStatus = data.status || 'open';
                        this.assignedAgent = data.assigned_agent || null;
                        const prevCount = this.messages.length;
                        this.messages = data.messages || [];
                        if (this.messages.length > prevCount) {
                            this.scrollToBottom();
                        }
                    }
                } catch (e) {
                    console.error('Chat load error:', e);
                } finally {
                    this.isLoading = false;
                }
            },

            async loadHistory() {
                this.isLoadingHistory = true;
                try {
                    const res = await fetch('{{ route('participant.support.history') }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.historyList = data.chats || [];
                    }
                } catch (e) {
                    console.error('History load error:', e);
                } finally {
                    this.isLoadingHistory = false;
                }
            },

            switchToHistory() {
                this.activeTab = 'history';
                this.loadHistory();
            },

            switchToChat(chatId = null) {
                if (chatId && chatId !== this.currentChatId) {
                    this.currentChatId = chatId;
                    this.messages = [];
                }
                this.activeTab = 'chat';
                this.loadMessages(true);
                this.$nextTick(() => {
                    if (this.$refs.chatInput) {
                        this.$refs.chatInput.focus();
                    }
                });
            },

            async startNewChat() {
                if (this.isSending) return;
                this.isLoading = true;
                try {
                    const res = await fetch('{{ route('participant.support.new') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ subject: 'Bantuan CS PlanEvent #' + Date.now().toString().slice(-4) })
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.currentChatId = data.chat_id;
                        this.messages = [];
                        this.activeTab = 'chat';
                        await this.loadMessages(true);
                    }
                } catch (e) {
                    console.error('New chat error:', e);
                } finally {
                    this.isLoading = false;
                }
            },

            async sendChatMessage() {
                const text = this.newMessage.trim();
                if (!text || this.isSending) return;

                this.isSending = true;
                this.newMessage = '';

                try {
                    const res = await fetch('{{ route('participant.support.send') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ 
                            message: text,
                            chat_id: this.currentChatId 
                        })
                    });

                    if (res.ok) {
                        const data = await res.json();
                        if (data.chat_id) {
                            this.currentChatId = data.chat_id;
                        }
                        await this.loadMessages(false);
                    }
                } catch (e) {
                    console.error('Chat send error:', e);
                } finally {
                    this.isSending = false;
                    this.scrollToBottom();
                }
            },

            sendQuickQuestion(text) {
                this.newMessage = text;
                this.sendChatMessage();
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const container = this.$refs.chatMessagesContainer;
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
                html = html.replace(/^### (.*$)/gim, '<h4 class="text-xs font-black text-slate-900 mt-2 mb-1 flex items-center gap-1">$1</h4>');
                html = html.replace(/^## (.*$)/gim, '<h3 class="text-xs sm:text-sm font-black text-slate-900 mt-2 mb-1">$1</h3>');

                // Bold
                html = html.replace(/\*\*(.*?)\*\*/g, '<strong class="font-extrabold text-slate-900">$1</strong>');
                // Italic
                html = html.replace(/(^|[^\*])\*([^\*\n]+)\*/g, '$1<em class="italic text-slate-800">$2</em>');

                // Lists
                html = html.replace(/^\s*[\-\*•]\s+(.*$)/gim, '<div class="flex items-start gap-1.5 my-1 pl-0.5"><span class="text-[#FF4F17] font-bold">•</span><div>$1</div></div>');
                html = html.replace(/^\s*(\d+)\.\s+(.*$)/gim, '<div class="flex items-start gap-1.5 my-1 pl-0.5"><span class="text-[10px] font-bold text-slate-500">$1.</span><div>$2</div></div>');

                html = html.replace(/\n\n+/g, '<div class="h-2"></div>');
                html = html.replace(/\n/g, '<br>');

                return html;
            }
        };
    }
</script>
