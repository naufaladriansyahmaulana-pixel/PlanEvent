@extends('layouts.participant')

@section('title', 'Participant Dashboard - PlanEvent')
@section('breadcrumb', 'Participant Dashboard')

@section('content')
<div class="space-y-8" x-data="{ 
    bookmarks: {},
    toggleBookmark(id) {
        this.bookmarks[id] = !this.bookmarks[id];
    }
}">
    
    <!-- Greeting Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 scroll-pop">
        <div>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                Good morning, {{ explode(' ', $user->name ?? 'Maya')[0] }}
            </h1>
        </div>
        <div class="glass-badge px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-bold text-slate-600 shadow-xs self-start sm:self-auto border border-white/80 bg-white/70 backdrop-blur-md">
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    <!-- 3D Interactive Perspective Tilt Hero Card Banner -->
    <div class="scroll-pop-scale delay-75 perspective-1000"
         x-data="{
            tiltX: 0,
            tiltY: 0,
            mouseX: 0,
            mouseY: 0,
            isHovering: false,
            handleMove(e) {
                const rect = this.$refs.bannerRef.getBoundingClientRect();
                this.mouseX = e.clientX - rect.left;
                this.mouseY = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                this.tiltX = ((this.mouseY - centerY) / centerY) * -5;
                this.tiltY = ((this.mouseX - centerX) / centerX) * 5;
                this.isHovering = true;
            },
            handleLeave() {
                this.tiltX = 0;
                this.tiltY = 0;
                this.isHovering = false;
            }
         }">
        <div x-ref="bannerRef"
             @mousemove="handleMove($event)"
             @mouseleave="handleLeave()"
             :style="`transform: perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale3d(${isHovering ? 1.012 : 1}, ${isHovering ? 1.012 : 1}, 1); transition: ${isHovering ? 'transform 0.08s ease-out' : 'transform 0.5s cubic-bezier(0.16, 1, 0.3, 1)'};`"
             class="relative rounded-3xl p-6 sm:p-8 lg:p-10 overflow-hidden flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 shadow-xs border border-[#E2E8F0] bg-white group cursor-pointer">
            
            <div class="space-y-3 max-w-2xl relative z-10">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#141414] tracking-tight leading-tight">
                    Big ideas. <span class="text-[#FF4F17]">New people.</span> Better weekends.
                </h2>
                <p class="text-slate-600 text-sm sm:text-base font-medium leading-relaxed">
                    Explore experiences picked for your interests, right here in Karawang.
                </p>
            </div>

            <!-- Compass Icon Circle Badge -->
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#FF4F17] shadow-xs flex items-center justify-center text-white flex-shrink-0 relative z-10 animate-float">
                <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.243 7.757l-2.121 6.364-6.364 2.121 2.121-6.364 6.364-2.121z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Section: Recommended For You -->
    <div class="space-y-6">
        <div class="flex items-center justify-between scroll-pop delay-100">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-[#141414] tracking-tight">
                    Recommended for you
                </h2>
            </div>
            <a href="{{ route('participant.discover') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#E2E8F0] hover:border-[#141414] bg-white text-[#141414] hover:text-[#FF4F17] text-xs sm:text-sm font-bold shadow-xs transition">
                <span>Discover all events</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <!-- 3 Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($recommendedEvents as $index => $event)
                <div class="bg-white rounded-3xl overflow-hidden border border-[#E2E8F0] shadow-xs card-hover flex flex-col group scroll-pop delay-{{ ($index + 1) * 100 }}">
                    <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                        <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        
                        <!-- Date Badge Top Left -->
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-md rounded-xl px-2.5 py-1 text-center shadow-xs border border-[#E2E8F0]">
                            <span class="block text-[10px] font-extrabold text-[#FF4F17] uppercase tracking-wider">{{ $event->event_date->translatedFormat('M') }}</span>
                            <span class="block text-sm font-black text-[#141414] leading-none">{{ $event->event_date->format('d') }}</span>
                        </div>

                        <!-- Bookmark Button -->
                        <button type="button" @click="toggleBookmark('event_{{ $event->id }}')" 
                            class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/80 hover:bg-white backdrop-blur-md flex items-center justify-center text-slate-600 hover:text-[#FF4F17] transition shadow-xs">
                            <svg class="w-4 h-4" :class="bookmarks['event_{{ $event->id }}'] ? 'fill-[#FF4F17] text-[#FF4F17]' : 'none'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <span class="text-xs font-bold text-[#FF4F17] uppercase tracking-wider">{{ $event->category->name ?? 'General' }}</span>
                            <h3 class="text-base sm:text-lg font-bold text-[#141414] group-hover:text-[#FF4F17] transition mt-1">
                                {{ $event->name }}
                            </h3>

                            <div class="mt-3 space-y-1.5 text-xs font-medium text-slate-500">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $event->event_date->translatedFormat('D, d M') }} • {{ date('H:i', strtotime($event->start_time)) }} WIB</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate">{{ $event->location }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-between">
                            <div>
                                @if ($event->price > 0)
                                    <span class="text-base font-extrabold text-[#141414]">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-400 font-medium"> / orang</span>
                                @else
                                    <span class="text-base font-extrabold text-emerald-600">Gratis</span>
                                    <span class="text-xs text-slate-400 font-medium"> / orang</span>
                                @endif
                            </div>
                            <a href="{{ route('participant.event-detail', $event->id) }}" class="text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B] flex items-center gap-1">
                                <span>View event</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bottom Split Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-4">
        
        <!-- Left: Your Next Event Card -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-8 border border-[#E2E8F0] shadow-xs scroll-pop delay-250 flex flex-col justify-between space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-extrabold text-[#141414]">Your next event</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Tiket agenda mendatang Anda.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                    Registered
                </span>
            </div>

            @if ($nextRegistration)
                <div class="flex flex-col sm:flex-row items-center gap-5">
                    <img src="{{ asset($nextRegistration->event->image ?? 'images/featured_event.jpg') }}" alt="Event thumbnail" class="w-full sm:w-36 h-28 rounded-2xl object-cover shadow-xs border border-[#E2E8F0]">
                    
                    <div class="space-y-2 flex-1 text-left">
                        <h4 class="text-base sm:text-lg font-extrabold text-[#141414]">
                            {{ $nextRegistration->event->name }}
                        </h4>
                        <div class="space-y-1 text-xs font-medium text-slate-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $nextRegistration->event->event_date->format('M j, Y') }} • {{ date('g:i A', strtotime($nextRegistration->event->start_time)) }} WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $nextRegistration->event->location }}</span>
                            </div>
                        </div>
                        <div class="pt-2">
                            <a href="{{ route('participant.my-events') }}" class="text-xs font-bold text-[#FF4F17] hover:text-[#E03E0B] inline-flex items-center gap-1">
                                <span>View your ticket</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="p-6 rounded-2xl bg-[#F1F5F9] border border-[#E2E8F0] text-center space-y-3">
                    <p class="text-sm font-semibold text-slate-600">Belum ada tiket event aktif.</p>
                    <a href="{{ route('participant.discover') }}" class="brand-btn-primary text-white font-bold px-5 py-2.5 rounded-xl text-xs inline-block">
                        Jelajahi Event
                    </a>
                </div>
            @endif
        </div>

        <!-- Right: Organizer Banner Card -->
        <div class="lg:col-span-4 bg-[#141414] text-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between space-y-6 border border-[#141414] shadow-xs scroll-pop delay-300 relative overflow-hidden group">
            <div class="space-y-3 relative z-10">
                <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                    Bring your community together
                </h3>
                <p class="text-slate-300 text-xs sm:text-sm font-medium leading-relaxed">
                    Apply for organizer access and make your event idea a reality.
                </p>
            </div>

            <a href="{{ route('participant.become-organizer') }}" class="bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-extrabold px-5 py-3 rounded-xl text-xs text-center shadow-xs transition relative z-10">
                Become an Organizer
            </a>
        </div>

    </div>

</div>
@endsection
