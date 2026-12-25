@extends('layouts.participant')

@section('title', 'Discover Events - PlanEvent')
@section('breadcrumb', 'Discover Events')

@section('content')
<div class="space-y-8" x-data="{ 
    q: '{{ request('q', '') }}',
    selectedLocation: '{{ request('location', '') }}',
    selectedPrice: '{{ request('price', '') }}',
    selectedCategory: '{{ request('category', '') }}',
    bookmarks: {},
    toggleBookmark(id) {
        this.bookmarks[id] = !this.bookmarks[id];
    },
    setQuickTag(tag) {
        this.q = tag;
        this.$nextTick(() => {
            this.$refs.searchForm.submit();
        });
    }
}">
    
    <!-- Hero Header with Ambient Glow -->
    <div class="relative scroll-pop">
        <div class="space-y-2 max-w-2xl">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                Find your next <span class="brand-gradient-text">great event</span>
            </h1>
        </div>
    </div>

    <!-- Advanced Glassmorphic Search & Filter Console -->
    <div class="glass-panel rounded-3xl p-5 sm:p-7 border border-white/90 shadow-xl shadow-indigo-500/5 relative overflow-hidden scroll-pop-scale delay-75">
        <!-- Subtle Grid Accent -->
        <div class="absolute inset-0 bg-[radial-gradient(#FF4F17_1px,transparent_1px)] [background-size:24px_24px] opacity-[0.035] pointer-events-none"></div>

        <form x-ref="searchForm" action="{{ route('participant.discover') }}" method="GET" class="space-y-4 relative z-10">
            <!-- Hidden inputs to preserve category if selected via pills -->
            <input type="hidden" name="category" :value="selectedCategory">

            <!-- Main Input Row -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <!-- Search Query -->
                <div class="flex-1 min-w-0 relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           name="q" 
                           x-model="q" 
                           placeholder="Cari event, topik, atau venue..." 
                           class="w-full pl-11 pr-10 py-3.5 bg-white/80 border border-slate-200/80 rounded-2xl text-slate-800 placeholder-slate-400 text-sm font-semibold focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 focus:bg-white shadow-xs transition duration-200">
                    <button type="button" 
                            x-show="q.length > 0" 
                            @click="q = ''; $refs.searchForm.submit()" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Location Selector -->
                <div class="w-full md:w-44 relative shrink-0">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <select name="location" 
                            x-model="selectedLocation"
                            class="w-full pl-10 pr-9 py-3.5 bg-white/80 border border-slate-200/80 rounded-2xl text-slate-800 text-sm font-semibold focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 focus:bg-white cursor-pointer appearance-none shadow-xs transition duration-200">
                        <option value="">Semua Lokasi</option>
                        <option value="Karawang" {{ request('location') == 'Karawang' ? 'selected' : '' }}>Karawang</option>
                        <option value="Jakarta" {{ request('location') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                        <option value="Bandung" {{ request('location') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                        <option value="Bekasi" {{ request('location') == 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                        <option value="Online" {{ request('location') == 'Online' ? 'selected' : '' }}>Online / Remote</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Price Filter Selector -->
                <div class="w-full md:w-44 relative shrink-0">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <select name="price" 
                            x-model="selectedPrice"
                            class="w-full pl-10 pr-9 py-3.5 bg-white/80 border border-slate-200/80 rounded-2xl text-slate-800 text-sm font-semibold focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 focus:bg-white cursor-pointer appearance-none shadow-xs transition duration-200">
                        <option value="">Semua Harga</option>
                        <option value="free" {{ request('price') == 'free' ? 'selected' : '' }}>Gratis (Free)</option>
                        <option value="paid" {{ request('price') == 'paid' ? 'selected' : '' }}>Berbayar</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="shrink-0">
                    <button type="submit" class="w-full md:w-auto brand-btn-primary text-white font-extrabold px-6 py-3.5 rounded-2xl shadow-md shadow-indigo-500/20 hover:shadow-indigo-500/40 transition duration-200 flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Cari Event</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Divider -->
        <div class="my-4 border-t border-slate-200/60"></div>

        <!-- Category Filter Pills Bar -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori Event</span>
                @if (request('category') || request('q') || request('location') || request('price'))
                    <a href="{{ route('participant.discover') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Reset Semua Filter</span>
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                <a href="{{ route('participant.discover', array_merge(request()->except(['category', 'page']), [])) }}" 
                   class="px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition duration-200 {{ !request('category') ? 'brand-btn-primary text-white shadow-md shadow-indigo-500/25 ring-2 ring-indigo-400/30' : 'bg-white/80 hover:bg-white text-slate-600 hover:text-slate-900 border border-slate-200/80 backdrop-blur-sm' }}">
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('participant.discover', array_merge(request()->except('page'), ['category' => $cat->id])) }}" 
                       class="px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition duration-200 {{ request('category') == $cat->id ? 'brand-btn-primary text-white shadow-md shadow-indigo-500/25 ring-2 ring-indigo-400/30' : 'bg-white/80 hover:bg-white text-slate-600 hover:text-slate-900 border border-slate-200/80 backdrop-blur-sm' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Active Filter Pills (If any active) -->
        @if (request('q') || request('location') || request('price') || request('category'))
            <div class="flex flex-wrap items-center gap-2 pt-3 mt-3 border-t border-slate-100 text-xs">
                <span class="text-slate-400 font-semibold">Filter aktif:</span>
                
                @if (request('q'))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-indigo-50 text-indigo-700 font-bold border border-indigo-200/80">
                        <span>Pencarian: "{{ request('q') }}"</span>
                        <a href="{{ route('participant.discover', request()->except('q')) }}" class="hover:text-rose-600">✕</a>
                    </span>
                @endif

                @if (request('location'))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-indigo-50 text-indigo-700 font-bold border border-indigo-200/80">
                        <span>Lokasi: {{ request('location') }}</span>
                        <a href="{{ route('participant.discover', request()->except('location')) }}" class="hover:text-rose-600">✕</a>
                    </span>
                @endif

                @if (request('price'))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 font-bold border border-emerald-200/80">
                        <span>Harga: {{ request('price') === 'free' ? 'Gratis' : 'Berbayar' }}</span>
                        <a href="{{ route('participant.discover', request()->except('price')) }}" class="hover:text-rose-600">✕</a>
                    </span>
                @endif

                @if (request('category'))
                    @php $activeCategory = $categories->firstWhere('id', request('category')); @endphp
                    @if ($activeCategory)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-violet-50 text-violet-700 font-bold border border-violet-200/80">
                            <span>Kategori: {{ $activeCategory->name }}</span>
                            <a href="{{ route('participant.discover', request()->except('category')) }}" class="hover:text-rose-600">✕</a>
                        </span>
                    @endif
                @endif
            </div>
        @endif
    </div>

    <!-- Results Count Bar -->
    <div class="flex items-center justify-between text-xs sm:text-sm font-bold text-slate-500 px-1 scroll-pop delay-100">
        <div>
            Menampilkan <span class="text-slate-900 font-extrabold">{{ $events->total() }}</span> event
            @if(request('location')) di {{ request('location') }} @endif
        </div>
        <div class="text-xs text-slate-400">
            Halaman {{ $events->currentPage() }} dari {{ max(1, $events->lastPage()) }}
        </div>
    </div>

    <!-- Events Grid (Cards) with Interactive Hover & Pop Animation -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($events as $index => $event)
            <div class="bg-white/90 backdrop-blur-md rounded-3xl overflow-hidden border border-white/80 shadow-md shadow-indigo-500/5 card-hover flex flex-col group scroll-pop delay-{{ ($index % 3 + 1) * 100 }}">
                <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                    <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    
                    <!-- Date Badge Top Left -->
                    <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-md rounded-xl px-2.5 py-1 text-center shadow-md">
                        <span class="block text-[10px] font-extrabold text-indigo-600 uppercase tracking-wider">{{ $event->event_date->translatedFormat('M') }}</span>
                        <span class="block text-sm font-black text-slate-900 leading-none">{{ $event->event_date->format('d') }}</span>
                    </div>

                    <!-- Bookmark Button -->
                    <button type="button" @click="toggleBookmark('event_{{ $event->id }}')" 
                        class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/80 hover:bg-white backdrop-blur-md flex items-center justify-center text-slate-600 hover:text-indigo-600 transition shadow">
                        <svg class="w-4 h-4" :class="bookmarks['event_{{ $event->id }}'] ? 'fill-indigo-600 text-indigo-600' : 'none'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                    </button>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">{{ $event->category->name ?? 'General' }}</span>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition mt-1 line-clamp-2">
                            {{ $event->name }}
                        </h3>

                        <div class="mt-3 space-y-1.5 text-xs font-medium text-slate-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $event->event_date->translatedFormat('D, d M Y') }} • {{ date('H:i', strtotime($event->start_time)) }} WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            @if ($event->price > 0)
                                <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400 font-medium"> / orang</span>
                            @else
                                <span class="text-base font-extrabold text-emerald-600">Gratis</span>
                                <span class="text-xs text-slate-400 font-medium"> / orang</span>
                            @endif
                        </div>
                        <a href="{{ route('participant.event-detail', $event->id) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 group-hover:translate-x-0.5 transition">
                            <span>View event</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full glass-panel rounded-3xl p-12 text-center space-y-4 border border-white/80 shadow-md">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-500 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-lg font-extrabold text-slate-900">Tidak ada event yang ditemukan</h3>
                    <p class="text-xs sm:text-sm font-medium text-slate-500 max-w-md mx-auto">
                        Coba sesuaikan kata kunci pencarian, ubah filter lokasi atau kategori, atau reset semua filter.
                    </p>
                </div>
                <div>
                    <a href="{{ route('participant.discover') }}" class="inline-flex items-center gap-2 brand-btn-primary text-white font-bold px-6 py-2.5 rounded-xl text-xs shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($events->hasPages())
        <div class="pt-6 border-t border-slate-200/60 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-bold text-slate-500 scroll-pop">
            <div>
                Menampilkan {{ $events->firstItem() ?? 0 }}–{{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} events
            </div>

            <div class="flex items-center gap-1.5">
                {{ $events->links() }}
            </div>
        </div>
    @endif

</div>
@endsection
