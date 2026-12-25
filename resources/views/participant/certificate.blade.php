<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Sertifikat - {{ $event->name }}</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-cert { font-family: 'Playfair Display', Georgia, serif; }
        @media print {
            @page { size: landscape A4; margin: 0; }
            body { background: white !important; margin: 0; padding: 0; }
            .no-print { display: none !important; }
            .cert-wrapper { box-shadow: none !important; margin: 0 !important; max-width: 100% !important; width: 100vw !important; height: 100vh !important; border-radius: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 flex flex-col items-center justify-center gap-6">

    <!-- Top Action Toolbar (Hidden when printing) -->
    <div class="no-print w-full max-w-4xl flex flex-wrap items-center justify-between gap-3 bg-white px-5 py-3.5 rounded-2xl border border-slate-200 shadow-sm">
        <a href="{{ route('participant.my-events') }}" class="text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
            <span>←</span>
            <span>Kembali ke My Events</span>
        </a>
        <div class="flex items-center gap-2.5">
            <span class="text-xs font-mono text-slate-400 hidden sm:inline">No: {{ $certificateNumber }}</span>
            <button type="button" onclick="window.print()"
                    class="px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white text-xs sm:text-sm font-extrabold shadow-sm transition cursor-pointer flex items-center gap-2">
                <span>🖨️ Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Certificate Canvas -->
    @if ($template === 'modern_webinar')
        <!-- Template 2: Modern Webinar -->
        <div class="cert-wrapper w-full max-w-4xl aspect-[1.414/1] bg-white rounded-3xl shadow-2xl border-8 border-slate-900 p-8 sm:p-14 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-72 h-72 bg-[#FF4F17]/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-indigo-500/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>

            <div class="flex items-center justify-between relative z-10">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#FF4F17] text-white flex items-center justify-center font-black">P</div>
                    <span class="text-sm font-black tracking-tight text-slate-900">PlanEvent</span>
                </div>
                <span class="text-xs font-mono font-bold text-slate-400">{{ $certificateNumber }}</span>
            </div>

            <div class="space-y-4 relative z-10 my-auto py-4">
                <span class="px-3 py-1 rounded-full bg-orange-50 text-[#FF4F17] border border-orange-200 text-xs font-extrabold uppercase tracking-widest inline-block">
                    Certificate of Participation
                </span>
                <p class="text-sm text-slate-500 font-medium">Diberikan dengan bangga kepada:</p>
                <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">
                    {{ $registration->participant->name }}
                </h1>
                <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                    Atas partisipasi aktif sebagai <strong>Peserta</strong> dalam acara
                    <strong class="text-slate-900">{{ $event->name }}</strong>
                    ({{ $event->category->name ?? 'Webinar / Seminar' }}) yang diselenggarakan pada
                    <strong>{{ $event->event_date ? $event->event_date->translatedFormat('d F Y') : '-' }}</strong>
                    di {{ $event->location }}.
                </p>
            </div>

            <div class="flex items-end justify-between border-t border-slate-200 pt-6 relative z-10">
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Penyelenggara Resmi</span>
                    <strong class="text-sm font-extrabold text-slate-900">{{ $event->organizer->name ?? 'PlanEvent Organizer' }}</strong>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase tracking-wider text-emerald-600 font-bold block">✓ Terverifikasi Sistem</span>
                    <span class="text-xs font-mono text-slate-500">{{ now()->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    @elseif ($template === 'elegant_gold')
        <!-- Template 3: Elegant Gold -->
        <div class="cert-wrapper w-full max-w-4xl aspect-[1.414/1] bg-gradient-to-br from-amber-50 via-white to-amber-50/70 rounded-2xl shadow-2xl p-5 sm:p-8 flex flex-col justify-between relative">
            <div class="w-full h-full border-4 border-amber-500 p-6 sm:p-10 flex flex-col justify-between relative">
                <div class="text-center space-y-1">
                    <span class="text-xs tracking-[0.3em] font-extrabold text-amber-700 uppercase block">Certificate of Appreciation</span>
                    <h2 class="text-2xl sm:text-3xl font-serif-cert font-bold text-amber-950">SERTIFIKAT PENGHARGAAN</h2>
                    <div class="w-24 h-1 bg-amber-500 mx-auto rounded-full mt-2"></div>
                </div>

                <div class="text-center space-y-3 my-auto py-4">
                    <p class="text-xs sm:text-sm text-slate-600 italic">Diberikan kepada:</p>
                    <h1 class="text-3xl sm:text-5xl font-serif-cert font-bold text-slate-900 border-b-2 border-amber-300 inline-block pb-2 px-6">
                        {{ $registration->participant->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-700 max-w-xl mx-auto leading-relaxed pt-2">
                        Telah mengikuti dan menyelesaikan seluruh rangkaian acara
                        <strong>"{{ $event->name }}"</strong>
                        pada tanggal {{ $event->event_date ? $event->event_date->translatedFormat('d F Y') : '-' }} bertempat di {{ $event->location }}.
                    </p>
                </div>

                <div class="flex items-end justify-between text-xs pt-4 border-t border-amber-200">
                    <div>
                        <span class="text-[10px] text-amber-800 uppercase font-bold block">Nomor Sertifikat</span>
                        <span class="font-mono font-bold text-slate-800">{{ $certificateNumber }}</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 rounded-full bg-amber-500/20 border-2 border-amber-500 flex items-center justify-center text-xl mx-auto mb-1">🏅</div>
                        <span class="text-[10px] font-bold text-amber-800">Verified by PlanEvent</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-amber-800 uppercase font-bold block">Penyelenggara</span>
                        <strong class="text-sm font-bold text-slate-900">{{ $event->organizer->name ?? 'PlanEvent Organizer' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Template 1 (Default): Classic Campus / Academic -->
        <div class="cert-wrapper w-full max-w-4xl aspect-[1.414/1] bg-slate-950 rounded-2xl shadow-2xl p-5 sm:p-8 flex flex-col justify-between text-white">
            <div class="w-full h-full border-2 border-amber-400/80 rounded-xl p-6 sm:p-10 flex flex-col justify-between bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900">
                <div class="flex items-center justify-between border-b border-amber-400/30 pb-4">
                    <div>
                        <span class="text-[10px] tracking-[0.25em] text-amber-300 font-extrabold uppercase block">SERTIFIKAT RESMI PESERTA</span>
                        <span class="text-xs text-slate-300 font-semibold">{{ $event->category->name ?? 'Event Kampus / Seminar' }}</span>
                    </div>
                    <span class="text-xs font-mono text-amber-200/80">{{ $certificateNumber }}</span>
                </div>

                <div class="text-center space-y-3 my-auto py-4">
                    <p class="text-xs sm:text-sm text-slate-300 uppercase tracking-widest">Dengan ini menyatakan bahwa</p>
                    <h1 class="text-3xl sm:text-5xl font-serif-cert font-bold text-amber-300 tracking-wide">
                        {{ $registration->participant->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200 max-w-xl mx-auto leading-relaxed pt-1">
                        Telah berpartisipasi aktif sebagai <strong class="text-white">Peserta</strong> dalam kegiatan
                        <strong class="text-amber-200">{{ $event->name }}</strong>
                        yang diselenggarakan pada {{ $event->event_date ? $event->event_date->translatedFormat('d F Y') : '-' }}
                        di {{ $event->location }}.
                    </p>
                </div>

                <div class="flex items-end justify-between border-t border-amber-400/30 pt-5 text-xs">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase block">Penyelenggara / Panitia</span>
                        <strong class="text-sm font-bold text-white">{{ $event->organizer->name ?? 'PlanEvent Organizer' }}</strong>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-emerald-400 font-bold uppercase block">✓ Tervalidasi Digital</span>
                        <span class="text-slate-300">{{ $event->completed_at ? $event->completed_at->format('d M Y') : now()->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

</body>
</html>
