@extends('layouts.organizer')

@section('title', 'Rekap Feedback Peserta - PlanEvent Organizer')
@section('breadcrumb', 'Rekap Feedback')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Rekap Feedback & Ulasan Peserta</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Pantau skor kepuasan, distribusi rating bintang, dan masukan langsung dari peserta event Anda.</p>
        </div>

        <form action="{{ route('organizer.feedbacks.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <select name="event_id" onchange="this.form.submit()" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-[#FF4F17] outline-none shadow-2xs">
                <option value="">Semua Event</option>
                @foreach ($myEvents as $ev)
                    <option value="{{ $ev->id }}" {{ (string) $eventId === (string) $ev->id ? 'selected' : '' }}>
                        {{ $ev->name }}
                    </option>
                @endforeach
            </select>

            <select name="rating" onchange="this.form.submit()" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-[#FF4F17] outline-none shadow-2xs">
                <option value="">Semua Rating</option>
                @for ($s = 5; $s >= 1; $s--)
                    <option value="{{ $s }}" {{ (string) $rating === (string) $s ? 'selected' : '' }}>
                        {{ $s }} Bintang
                    </option>
                @endfor
            </select>

            @if ($eventId || $rating)
                <a href="{{ route('organizer.feedbacks.index') }}" class="px-3 py-2 text-xs font-bold text-slate-500 hover:text-slate-800">Reset</a>
            @endif
        </form>
    </div>

    <!-- Summary Cards + Rating Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Rata-Rata Rating</span>
                <div class="flex items-baseline gap-2.5 mt-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format($averageRating, 1) }}</span>
                    <span class="text-xs font-bold text-amber-500">/ 5.0</span>
                </div>
                <div class="flex items-center gap-1 mt-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= round($averageRating) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                    <span class="text-xs text-slate-500 ml-1">({{ $totalFeedbacks }} ulasan)</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Tingkat Kepuasan (≥ 4 Bintang)</span>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ $positivePercentage }}%</span>
                    <span class="text-xs font-semibold text-slate-500">({{ $positiveCount }} dari {{ $totalFeedbacks }} ulasan)</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1.5">Menunjukkan persentase peserta yang merasa puas atau sangat puas.</p>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs flex flex-col justify-center">
            <h2 class="text-sm font-extrabold text-slate-900 mb-4">Distribusi Rating Bintang</h2>
            <div class="space-y-3">
                @foreach ($ratingDistribution as $star => $dist)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-16 font-bold text-slate-700 shrink-0">{{ $star }} Bintang</span>
                        <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-400 rounded-full transition-all duration-300" style="width: {{ $dist['percentage'] }}%"></div>
                        </div>
                        <span class="w-20 text-right font-semibold text-slate-500 shrink-0">{{ $dist['count'] }} ({{ $dist['percentage'] }}%)</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Feedback List -->
    @if ($feedbacks->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($feedbacks as $fb)
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-orange-50 border border-orange-200/70 text-[#FF4F17] flex items-center justify-center font-extrabold text-xs shrink-0">
                                    {{ strtoupper(substr($fb->participant?->name ?? 'P', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ $fb->participant?->name ?? 'Peserta' }}</h3>
                                    <p class="text-[11px] text-slate-500 truncate">
                                        {{ $fb->event?->name ?? 'Event' }}
                                        @if ($fb->registration?->ticket?->name || $fb->registration?->ticket_name)
                                            • {{ $fb->registration->ticket_name ?? $fb->registration->ticket->name }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-0.5 shrink-0 bg-amber-50 border border-amber-200/60 px-2 py-1 rounded-lg">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= $fb->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>

                        @if ($fb->event_quality || $fb->expectation_match)
                            <div class="flex flex-wrap gap-1.5 text-[11px]">
                                @if ($fb->event_quality)
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">Kualitas: {{ $fb->event_quality }}</span>
                                @endif
                                @if ($fb->expectation_match)
                                    <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold">Ekspektasi: {{ $fb->expectation_match }}</span>
                                @endif
                            </div>
                        @endif

                        @if ($fb->notes)
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed bg-slate-50/80 rounded-xl p-3 border border-slate-100">
                                "{{ $fb->notes }}"
                            </p>
                        @else
                            <p class="text-xs text-slate-400 italic">Peserta tidak meninggalkan catatan tertulis.</p>
                        @endif
                    </div>

                    <div class="text-[11px] text-slate-400 flex items-center justify-between pt-2 border-t border-slate-100">
                        <span>Dikirim {{ $fb->created_at?->diffForHumans() }}</span>
                        <span>{{ $fb->created_at?->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $feedbacks->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            <h3 class="text-base font-bold text-slate-800">Belum ada feedback peserta</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Ulasan dan rating bintang dari peserta setelah event selesai akan otomatis direkap di halaman ini.</p>
        </div>
    @endif

</div>
@endsection
