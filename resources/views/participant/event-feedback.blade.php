@extends('layouts.participant')

@section('title', 'Feedback & Rating - ' . $event->name)
@section('breadcrumb', 'Feedback Event')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    rating: {{ (int) old('rating', $existingFeedback?->rating ?? 5) }},
    hoverRating: 0,
    quality: '{{ old('event_quality', $existingFeedback?->event_quality ?? 'Sangat Baik') }}',
    expectation: '{{ old('expectation_match', $existingFeedback?->expectation_match ?? 'Sangat Sesuai') }}'
}">

    <div>
        <a href="{{ route('participant.my-events') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-800 transition">
            <span>←</span>
            <span>Kembali ke My Events</span>
        </a>
    </div>

    @if ($event->hasCertificate() && !$existingFeedback)
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-start gap-3 shadow-2xs">
            <span class="text-xl flex-shrink-0">🎓</span>
            <div class="space-y-0.5">
                <strong class="font-extrabold block">Syarat Klaim E-Sertifikat</strong>
                <p class="leading-relaxed">Event ini menyediakan E-Sertifikat. Silakan isi feedback dan rating di bawah terlebih dahulu untuk membuka dan mengunduh E-Sertifikat Anda.</p>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="space-y-1.5 border-b border-slate-100 pb-4">
            <span class="px-2.5 py-1 rounded-full bg-slate-900 text-white text-[10px] font-extrabold uppercase tracking-wider inline-block">
                🏁 Event Selesai
            </span>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $event->name }}</h1>
            <p class="text-xs text-slate-500">
                Diselenggarakan oleh <strong class="text-slate-700">{{ $event->organizer->name ?? 'Organizer' }}</strong> · {{ $event->event_date ? $event->event_date->format('d M Y') : '-' }}
            </p>
        </div>

        <form action="{{ route('participant.event-feedback.submit', $registration->id) }}" method="POST" class="space-y-6">
            @csrf

            <!-- 1. Star Rating -->
            <div class="space-y-2.5 text-center p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                <label class="block text-xs sm:text-sm font-extrabold text-slate-900">
                    1. Bagaimana penilaian keseluruhan Anda untuk event ini? <span class="text-rose-500">*</span>
                </label>
                <input type="hidden" name="rating" :value="rating">

                <div class="flex items-center justify-center gap-2 pt-1">
                    @for ($star = 1; $star <= 5; $star++)
                        <button type="button"
                                @click="rating = {{ $star }}"
                                @mouseenter="hoverRating = {{ $star }}"
                                @mouseleave="hoverRating = 0"
                                class="text-3xl sm:text-4xl transition transform hover:scale-110 cursor-pointer focus:outline-none"
                                :class="(hoverRating >= {{ $star }} || (!hoverRating && rating >= {{ $star }})) ? 'text-amber-400' : 'text-slate-300'">
                            ★
                        </button>
                    @endfor
                </div>

                <p class="text-xs font-bold text-amber-600"
                   x-text="rating === 5 ? '5/5 — Luar Biasa!' : (rating === 4 ? '4/5 — Sangat Bagus' : (rating === 3 ? '3/5 — Cukup Baik' : (rating === 2 ? '2/5 — Kurang Memuaskan' : '1/5 — Perlu Banyak Perbaikan')))">
                </p>
                @error('rating')
                    <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Question: Event Quality -->
            <div class="space-y-2">
                <label class="block text-xs sm:text-sm font-extrabold text-slate-900">
                    2. Apakah event berjalan dengan baik dan lancar? <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach (['Sangat Baik', 'Baik', 'Cukup', 'Kurang'] as $opt)
                        <label class="p-3 rounded-xl border-2 text-center text-xs font-bold cursor-pointer transition"
                               :class="quality === '{{ $opt }}' ? 'border-[#FF4F17] bg-orange-50/60 text-[#FF4F17]' : 'border-slate-200 text-slate-600 hover:border-slate-300'">
                            <input type="radio" name="event_quality" value="{{ $opt }}" x-model="quality" class="sr-only">
                            <span>{{ $opt }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 3. Question: Expectation Match -->
            <div class="space-y-2">
                <label class="block text-xs sm:text-sm font-extrabold text-slate-900">
                    3. Apakah rangkaian acara / materi sesuai dengan ekspektasi Anda? <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach (['Sangat Sesuai', 'Sesuai', 'Cukup Sesuai', 'Kurang Sesuai'] as $opt)
                        <label class="p-3 rounded-xl border-2 text-center text-xs font-bold cursor-pointer transition"
                               :class="expectation === '{{ $opt }}' ? 'border-[#FF4F17] bg-orange-50/60 text-[#FF4F17]' : 'border-slate-200 text-slate-600 hover:border-slate-300'">
                            <input type="radio" name="expectation_match" value="{{ $opt }}" x-model="expectation" class="sr-only">
                            <span>{{ $opt }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 4. Optional Essay / Notes -->
            <div class="space-y-2">
                <label for="notes" class="block text-xs sm:text-sm font-extrabold text-slate-900">
                    4. Catatan, Kesan, atau Saran Tambahan <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <textarea id="notes"
                          name="notes"
                          rows="4"
                          placeholder="Tuliskan pengalaman Anda selama mengikuti event ini, hal yang paling berkesan, atau saran untuk penyelenggara (opsional)..."
                          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-[#FF4F17] outline-none transition resize-y">{{ old('notes', $existingFeedback?->notes) }}</textarea>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-extrabold shadow-md transition active:scale-[0.98] cursor-pointer">
                    {{ $event->hasCertificate() ? 'Kirim Feedback & Buka E-Sertifikat 🎓' : 'Kirim Feedback & Rating ⭐' }}
                </button>
                <a href="{{ route('participant.my-events') }}"
                   class="w-full sm:w-auto text-center px-5 py-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
