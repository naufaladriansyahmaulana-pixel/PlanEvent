@extends('layouts.participant')

@section('title', 'Notifications - PlanEvent')
@section('breadcrumb', 'Notifications')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="notificationApp()">

    <!-- Page Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ __('You’re up to date') }}</h1>
        </div>

        <button type="button" 
                @click="markAllAsRead()"
                class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 text-xs sm:text-sm font-semibold text-slate-800 hover:text-slate-900 hover:bg-slate-50 hover:border-slate-300 shadow-xs transition active:scale-[0.98]">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ __('Mark all as read') }}</span>
        </button>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-6 border-b border-slate-100 pb-1">
        <button type="button" 
                @click="activeTab = 'all'"
                class="pb-3 text-sm font-bold transition relative"
                :class="activeTab === 'all' ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-700'">
            <span>{{ __('All notifications') }}</span>
            <span x-show="activeTab === 'all'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-600 rounded-full"></span>
        </button>

        <button type="button" 
                @click="activeTab = 'unread'"
                class="pb-3 text-sm font-semibold transition relative"
                :class="activeTab === 'unread' ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-700'">
            <span>{{ __('Unread') }} (<span x-text="unreadCount"></span>)</span>
            <span x-show="activeTab === 'unread'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-600 rounded-full"></span>
        </button>
    </div>

    <!-- Notifications List -->
    <div class="space-y-3.5">
        <template x-for="item in filteredNotifications" :key="item.id">
            <div class="bg-[#F8FAFC] border border-slate-200/50 hover:border-slate-200 rounded-2xl p-5 sm:p-6 transition flex items-start justify-between gap-4 group"
                 :class="{ 'opacity-80': !item.unread }">
                
                <div class="flex items-start gap-4 flex-1 min-w-0">
                    <!-- Notification Icon -->
                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center flex-shrink-0"
                         :class="item.iconColor">
                        
                        <!-- Ticket Icon -->
                        <template x-if="item.type === 'ticket'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5zM5 14a2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2H5z"/>
                            </svg>
                        </template>

                        <!-- Clock Icon -->
                        <template x-if="item.type === 'clock'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </template>

                        <!-- Calendar Icon -->
                        <template x-if="item.type === 'calendar'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </template>

                        <!-- Sparkles Icon -->
                        <template x-if="item.type === 'sparkles'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </template>

                        <!-- Sprout / Leaf Icon -->
                        <template x-if="item.type === 'sprout'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 20h10M12 20v-8M12 12c0-3.5 2.5-6 6-6 0 3.5-2.5 6-6 6zM12 15c0-3-2-5-5-5 0 3 2 5 5 5z"/>
                            </svg>
                        </template>
                    </div>

                    <!-- Notification Content Details -->
                    <div class="space-y-1 flex-1 min-w-0">
                        <h3 class="text-sm sm:text-[15px] font-bold text-slate-900" x-text="item.title"></h3>
                        <p class="text-xs sm:text-sm text-slate-500 font-normal leading-relaxed" x-text="item.desc"></p>
                        
                        <div class="pt-1">
                            <template x-if="item.isStatusModal">
                                <button type="button" 
                                        @click="statusModalOpen = true; markAsRead(item)"
                                        class="text-xs sm:text-sm font-bold text-[#FF4F17] hover:text-[#E03E0B] inline-flex items-center gap-1 group/btn">
                                    <span x-text="item.actionText"></span>
                                    <span class="group-hover/btn:translate-x-0.5 transition-transform">→</span>
                                </button>
                            </template>
                            
                            <template x-if="!item.isStatusModal">
                                <a :href="item.actionUrl" 
                                   @click="markAsRead(item)"
                                   class="text-xs sm:text-sm font-bold text-[#FF4F17] hover:text-[#E03E0B] inline-flex items-center gap-1 group/btn">
                                    <span x-text="item.actionText"></span>
                                    <span class="group-hover/btn:translate-x-0.5 transition-transform">→</span>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Right Timestamp and Unread Indicator -->
                <div class="flex flex-col items-end gap-2.5 flex-shrink-0 pt-0.5">
                    <span class="text-xs text-slate-400 font-medium whitespace-nowrap" x-text="item.time"></span>
                    <span x-show="item.unread" 
                          class="w-2 h-2 rounded-full bg-[#FF4F17] shadow-xs ring-4 ring-[#FFEAE3]" 
                          title="Unread"></span>
                </div>

            </div>
        </template>

        <!-- Empty State for Unread Tab -->
        <div x-show="filteredNotifications.length === 0" 
             class="bg-white rounded-2xl border border-dashed border-slate-200 p-10 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h4 class="text-base font-bold text-slate-900">All caught up!</h4>
            <p class="text-xs sm:text-sm text-slate-500 max-w-sm mx-auto">
                You have no unread notifications right now. Check back later for updates.
            </p>
        </div>
    </div>

    <!-- Application Status Modal for Notification 2 -->
    <div x-show="statusModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true">
        
        <!-- Backdrop -->
        <div x-show="statusModalOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" 
             @click="statusModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="statusModalOpen" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Application Status</h3>
                            <p class="text-xs text-slate-500">ID: ORG-2026-0148</p>
                        </div>
                    </div>
                    <button type="button" @click="statusModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="py-5 space-y-4">
                    <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200/60 flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="text-xs font-bold text-amber-900">Under Review by PlanEvent Team</h4>
                            <p class="text-xs text-amber-800/90 mt-1 leading-relaxed">
                                Your application for <strong>Studio North</strong> submitted on October 6, 2026 is currently being verified. Review typically takes 1-3 business days.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs text-slate-600">
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Organization Name</span>
                            <span class="font-bold text-slate-800">Studio North</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Current Role</span>
                            <span class="font-bold text-slate-800">Participant</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-400">Submitted</span>
                            <span class="font-bold text-slate-800">Oct 6, 2026 · 2:34 PM</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="button" @click="statusModalOpen = false" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function notificationApp() {
    return {
        activeTab: 'all',
        notifications: @json($notifications),
        statusModalOpen: false,
        get unreadCount() {
            return this.notifications.filter(n => n.unread).length;
        },
        get filteredNotifications() {
            if (this.activeTab === 'unread') {
                return this.notifications.filter(n => n.unread);
            }
            return this.notifications;
        },
        markAllAsRead() {
            this.notifications.forEach(n => n.unread = false);
            fetch('{{ route('participant.notifications.mark-all-read') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).catch(e => console.error(e));
        },
        markAsRead(item) {
            item.unread = false;
            if (item.db_id) {
                fetch(`/notifications/${item.db_id}/read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).catch(e => console.error(e));
            }
        }
    };
}
</script>
@endsection
