<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gate Scanner - {{ $event->name }}</title>
    <link rel="icon" type="image/png" href="{{ route('brand.logo') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <!-- Alpine.js (Core Requirement) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- HTML5 QR Code Scanner Library -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" crossorigin="anonymous"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        #qr-reader { border: none !important; width: 100% !important; }
        #qr-reader__scan_region { background: transparent !important; }
        #qr-reader__scan_region video { object-fit: cover !important; border-radius: 1.25rem !important; width: 100% !important; max-height: 380px !important; }
        #qr-reader__dashboard { display: none !important; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between selection:bg-indigo-500 selection:text-white"
      x-data="scannerApp('{{ $token }}', '{{ route('scanner.gate.process', $token) }}', '{{ route('scanner.gate.unlock', $token) }}', @json($isUnlocked), {{ $totalRegistered }}, {{ $totalCheckedIn }})">

    <!-- Top Gate Header -->
    <header class="bg-slate-900/95 backdrop-blur-md border-b border-slate-800 px-4 py-3 sticky top-0 z-30 shadow-md">
        <div class="max-w-5xl mx-auto flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#FF4F17] to-amber-500 flex items-center justify-center font-black text-white text-base shadow-md flex-shrink-0">
                    ⚡
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-[9px] font-extrabold uppercase tracking-widest text-[#FF4F17] block truncate leading-none">
                            STAFF GATE SCANNER
                        </span>
                        <span class="hidden sm:inline-block text-[9px] px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-400 font-bold border border-emerald-500/30">
                            Laptop / HP Active
                        </span>
                    </div>
                    <h1 class="text-xs sm:text-sm font-black text-white truncate leading-tight mt-0.5">
                        {{ $event->name }}
                    </h1>
                </div>
            </div>

            <!-- Gate Checkin Counter Badge -->
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-right flex-shrink-0">
                <div>
                    <span class="text-[9px] font-bold text-slate-400 block leading-none">Hadir</span>
                    <span class="text-xs sm:text-sm font-black text-emerald-400">
                        <span x-text="stats.checked_in"></span>/<span x-text="stats.registered"></span>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Responsive Scanner View Container (Mobile + Desktop/Laptop Optimized) -->
    <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-4 sm:py-6">
        
        <!-- WhatsApp / In-App Browser Notice -->
        <div x-show="isInAppBrowser" 
             x-cloak 
             class="mb-4 p-3.5 rounded-2xl bg-amber-500/15 border border-amber-500/40 text-amber-300 text-xs flex items-start gap-2.5">
            <span class="text-base flex-shrink-0">⚠️</span>
            <div class="space-y-1">
                <strong class="font-bold block text-white">Browser In-App Terdeteksi</strong>
                <p class="leading-relaxed text-[11px] text-amber-200/90">
                    Kamera biasanya diblokir oleh browser aplikasi. Ketuk titik tiga (⋮) di pojok kanan atas lalu pilih <strong>"Buka di Chrome"</strong> atau browser laptop Anda.
                </p>
            </div>
        </div>

        <!-- Staff Key Code Lock Screen (Shown when not yet unlocked) -->
        <div x-show="!isUnlocked" x-cloak class="max-w-md mx-auto my-8 sm:my-12">
            <div class="bg-slate-900 rounded-3xl p-6 sm:p-8 border-2 border-slate-800 shadow-2xl space-y-5 text-center">
                <div class="w-16 h-16 rounded-2xl bg-[#FF4F17]/15 text-[#FF4F17] flex items-center justify-center mx-auto text-3xl border border-[#FF4F17]/30 shadow-inner">
                    🔒
                </div>
                <div class="space-y-1.5">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#FF4F17] block">
                        AKSES TERBATAS STAF GATE
                    </span>
                    <h2 class="text-lg sm:text-xl font-black text-white">
                        Masukkan Key Kode Staf
                    </h2>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Portal scanner ini dilindungi untuk mencegah orang di luar staf melakukan scan. Masukkan Key Kode yang dibagikan oleh organizer.
                    </p>
                </div>

                <form @submit.prevent="unlockGate()" class="space-y-3 text-left">
                    <div>
                        <input type="text"
                               x-model="unlockPasscode"
                               autofocus
                               required
                               maxlength="12"
                               placeholder="Masukkan Key Kode (Contoh: GATE5)"
                               class="w-full px-4 py-3.5 bg-slate-950 border border-slate-700 rounded-2xl text-center text-base font-mono font-black tracking-widest text-white placeholder-slate-500 focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none uppercase">
                    </div>

                    <template x-if="unlockError">
                        <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs font-semibold text-center" x-text="unlockError"></div>
                    </template>

                    <button type="submit"
                            :disabled="isUnlocking || !unlockPasscode.trim()"
                            class="w-full py-3.5 rounded-2xl bg-[#FF4F17] hover:bg-[#E03E0B] disabled:opacity-40 text-white font-black text-sm shadow-lg transition active:scale-95 cursor-pointer flex items-center justify-center gap-2">
                        <span x-text="isUnlocking ? 'Memverifikasi...' : '🔓 Buka Akses Scanner'"></span>
                    </button>
                </form>
            </div>
        </div>

        <div x-show="isUnlocked" x-cloak class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
            
            <!-- Left Column: Camera Scanner & Manual Input (md:col-span-7) -->
            <div class="md:col-span-7 space-y-4">
                
                <!-- Camera Viewfinder Box -->
                <div class="relative rounded-3xl overflow-hidden bg-slate-900 border-2 border-slate-800 shadow-2xl flex flex-col items-center justify-center min-h-[280px] sm:min-h-[340px] md:min-h-[380px] w-full">
                    
                    <!-- Target Scanner Video Element -->
                    <div id="qr-reader" class="w-full"></div>

                    <!-- Viewfinder Crosshair Overlay -->
                    <div class="absolute inset-0 pointer-events-none flex items-center justify-center p-6" x-show="isCameraRunning">
                        <div class="w-52 h-52 sm:w-64 sm:h-64 border-2 border-[#FF4F17]/80 rounded-2xl relative animate-pulse shadow-[0_0_30px_rgba(255,79,23,0.25)]">
                            <!-- Laser Scanner Animation Line -->
                            <div class="w-full h-0.5 bg-gradient-to-r from-transparent via-[#FF4F17] to-transparent absolute top-1/2 -translate-y-1/2 animate-bounce"></div>
                            <!-- Corner Notches -->
                            <div class="absolute -top-1 -left-1 w-4 h-4 border-t-4 border-l-4 border-[#FF4F17] rounded-tl"></div>
                            <div class="absolute -top-1 -right-1 w-4 h-4 border-t-4 border-r-4 border-[#FF4F17] rounded-tr"></div>
                            <div class="absolute -bottom-1 -left-1 w-4 h-4 border-b-4 border-l-4 border-[#FF4F17] rounded-bl"></div>
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 border-b-4 border-r-4 border-[#FF4F17] rounded-br"></div>
                        </div>
                    </div>

                    <!-- Camera Idle / Permission Prompt -->
                    <div x-show="!isCameraRunning && !isStartingCamera" class="text-center p-6 space-y-3 z-10 w-full">
                        <div class="w-14 h-14 rounded-2xl bg-[#FF4F17]/15 text-[#FF4F17] flex items-center justify-center mx-auto text-2xl shadow-inner">
                            📷
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-white">Kamera Scanner Gate</h3>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed" x-text="cameraErrorMessage || 'Arahkan kamera laptop atau HP ke QR Code tiket peserta untuk validasi kehadiran instan.'"></p>
                        </div>
                        <div class="flex items-center justify-center gap-2 flex-wrap pt-1">
                            <button type="button" 
                                    @click="startCamera()" 
                                    class="px-5 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-extrabold text-xs shadow-lg transition active:scale-95 cursor-pointer flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>Aktifkan Kamera Laptop</span>
                            </button>
                            <!-- Upload QR Image Button -->
                            <label class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs border border-slate-700 flex items-center justify-center gap-2 cursor-pointer transition active:scale-95">
                                <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Scan File Gambar</span>
                                <input type="file" accept="image/*" class="hidden" @change="scanImageFile($event)">
                            </label>
                        </div>
                    </div>

                    <!-- Starting Camera Loading State -->
                    <div x-show="isStartingCamera" 
                         x-cloak
                         class="text-center p-6 space-y-2 z-10 w-full">
                        <svg class="animate-spin w-8 h-8 text-[#FF4F17] mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <p class="text-xs font-bold text-slate-300">Menghubungkan ke kamera...</p>
                    </div>

                    <!-- Processing Spinner Overlay -->
                    <div x-show="isProcessing" 
                         x-cloak
                         class="absolute inset-0 bg-slate-950/85 backdrop-blur-xs flex flex-col items-center justify-center gap-2 z-20">
                        <svg class="animate-spin w-8 h-8 text-[#FF4F17]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span class="text-xs font-bold text-white tracking-wider">Memverifikasi Tiket Peserta...</span>
                    </div>
                </div>

                <!-- Camera Controls & Switcher (Visible when multiple cameras / webcams found) -->
                <div class="flex items-center justify-between gap-2 px-1 flex-wrap text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full" :class="isCameraRunning ? 'bg-emerald-500 animate-pulse' : 'bg-slate-600'"></span>
                        <span class="text-[11px] font-bold text-slate-400" x-text="isCameraRunning ? 'Kamera Aktif & Siap Scan' : 'Kamera Mati'"></span>
                    </div>

                    <!-- Camera Device Selector Dropdown -->
                    <template x-if="cameras.length > 1">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[11px] text-slate-400 font-semibold">Ganti Kamera:</span>
                            <select x-model="selectedCameraId" 
                                    @change="startCamera($event.target.value)"
                                    class="px-2.5 py-1 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white outline-none focus:border-[#FF4F17] cursor-pointer">
                                <template x-for="cam in cameras" :key="cam.id">
                                    <option :value="cam.id" x-text="cam.label || ('Kamera ' + cam.id.substring(0, 6))"></option>
                                </template>
                            </select>
                        </div>
                    </template>
                </div>

                <!-- Manual Passcode Entry Form -->
                <div class="bg-slate-900 rounded-2xl p-3.5 border border-slate-800 space-y-2 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                            Ketik Kode Manual (Jika QR Code Peserta Rusak)
                        </span>
                        <span class="text-[10px] text-[#FF4F17] font-mono font-bold">PE-XXXX</span>
                    </div>

                    <form @submit.prevent="submitManualCode()" class="flex items-center gap-2">
                        <input type="text" 
                               x-model="manualCode"
                               placeholder="Contoh: PE-261029-0001"
                               class="flex-1 px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs sm:text-sm font-mono text-white placeholder-slate-500 focus:ring-2 focus:ring-[#FF4F17] focus:border-[#FF4F17] outline-none uppercase">
                        <button type="submit" 
                                :disabled="!manualCode.trim() || isProcessing"
                                class="px-5 py-2.5 bg-[#FF4F17] hover:bg-[#E03E0B] disabled:opacity-40 text-white font-extrabold text-xs rounded-xl shadow transition active:scale-95 cursor-pointer">
                            Check-in
                        </button>
                    </form>
                </div>

            </div>

            <!-- Right Column: Live Gate Status & Scanned Attendees Stream (md:col-span-5) -->
            <div class="md:col-span-5 space-y-4">
                
                <!-- Event Attendance Stats Card -->
                <div class="bg-slate-900 rounded-2xl p-4 border border-slate-800 space-y-3 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400">
                            RINGKASAN KEHADIRAN GATE
                        </span>
                        <span class="text-xs font-mono font-bold text-emerald-400"
                              x-text="stats.registered > 0 ? (Math.round((stats.checked_in / stats.registered) * 100) + '%') : '0%'">
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="p-3 rounded-xl bg-slate-950 border border-slate-800/80">
                            <span class="text-[10px] font-bold text-slate-400 block uppercase">Sudah Hadir</span>
                            <span class="text-xl sm:text-2xl font-black text-emerald-400 mt-0.5 block" x-text="stats.checked_in"></span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-950 border border-slate-800/80">
                            <span class="text-[10px] font-bold text-slate-400 block uppercase">Belum Hadir</span>
                            <span class="text-xl sm:text-2xl font-black text-amber-400 mt-0.5 block" x-text="Math.max(0, stats.registered - stats.checked_in)"></span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-gradient-to-r from-[#FF4F17] to-emerald-500 h-full rounded-full transition-all duration-500"
                             :style="'width: ' + (stats.registered > 0 ? ((stats.checked_in / stats.registered) * 100) : 0) + '%'">
                        </div>
                    </div>
                </div>

                <!-- Live Gate Scan Log Stream -->
                <div class="bg-slate-900 rounded-2xl p-4 border border-slate-800 space-y-3 shadow-sm">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                        <span class="text-[11px] font-black text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Riwayat Scan Gate Terkini</span>
                        </span>
                        <span class="text-[10px] text-slate-400" x-text="scanHistory.length + ' Peserta'"></span>
                    </div>

                    <!-- Empty State -->
                    <div x-show="scanHistory.length === 0" class="py-8 text-center text-slate-500 text-xs">
                        <p>Belum ada tiket yang di-scan pada sesi ini.</p>
                        <p class="text-[11px] text-slate-600 mt-0.5">Arahkan kamera ke QR tiket peserta untuk mulai memvalidasi.</p>
                    </div>

                    <!-- Stream List -->
                    <div x-show="scanHistory.length > 0" class="space-y-2 max-h-72 md:max-h-96 overflow-y-auto divide-y divide-slate-800/60 pr-1">
                        <template x-for="(item, idx) in scanHistory" :key="idx">
                            <div class="pt-2 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-white truncate max-w-[160px]" x-text="item.name"></span>
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase"
                                              :class="item.is_vip ? 'bg-amber-500 text-white shadow-xs' : 'bg-slate-800 text-slate-300 border border-slate-700'"
                                              x-text="item.is_vip ? '⭐ VIP' : 'Reguler'">
                                        </span>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-400 block truncate mt-0.5" x-text="item.pass_code + ' · ' + item.ticket_type"></span>
                                </div>
                                <span class="text-[10px] font-mono font-bold text-emerald-400 flex-shrink-0" x-text="item.time"></span>
                            </div>
                        </template>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- Scan Result Slide-Up Modal (Responsive Bottom Sheet / Dialog) -->
    <div x-show="resultModal.show" 
         x-cloak
         class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/80 backdrop-blur-sm transition"
         @click.self="closeResultModal()">
        
        <div class="w-full max-w-md rounded-t-3xl sm:rounded-3xl p-5 sm:p-6 shadow-2xl transition border space-y-4 max-h-[85vh] overflow-y-auto"
             :class="{
                 'bg-slate-900 border-emerald-500/50 text-white': resultModal.status === 'success',
                 'bg-slate-900 border-rose-500/50 text-white': resultModal.status !== 'success'
             }">
            
            <!-- Header Icon & Status -->
            <div class="flex items-start gap-3.5">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0"
                     :class="{
                         'bg-emerald-500/20 text-emerald-400': resultModal.status === 'success',
                         'bg-rose-500/20 text-rose-400': resultModal.status !== 'success'
                     }">
                    <span x-text="resultModal.status === 'success' ? '✅' : '❌'"></span>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] font-black uppercase tracking-wider block"
                          :class="resultModal.status === 'success' ? 'text-emerald-400' : 'text-rose-400'"
                          x-text="resultModal.status === 'success' ? 'TIKET VALID (CHECK-IN BERHASIL)' : 'VERIFIKASI GAGAL'">
                    </span>
                    <h2 class="text-base sm:text-lg font-black leading-tight mt-0.5" x-text="resultModal.title"></h2>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed" x-text="resultModal.message"></p>
                </div>
            </div>

            <!-- Attendee Details Card (If available) -->
            <template x-if="resultModal.attendee">
                <div class="p-3.5 rounded-2xl bg-slate-950 border border-slate-800 space-y-2.5 text-xs">
                    <!-- Ticket Category Highlight -->
                    <div class="p-2.5 rounded-xl border flex items-center justify-between gap-2"
                         :class="resultModal.attendee.is_vip ? 'bg-amber-500/15 border-amber-500/40 text-amber-300' : 'bg-slate-800 border-slate-700 text-slate-200'">
                        <span class="text-[10px] font-black uppercase tracking-wider">Kategori Tiket:</span>
                        <div class="flex items-center gap-1.5 font-black text-xs">
                            <span x-show="resultModal.attendee.is_vip">⭐ VIP</span>
                            <span x-show="!resultModal.attendee.is_vip">🎟️ REGULER</span>
                            <span>—</span>
                            <span x-text="resultModal.attendee.ticket_type"></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                        <span class="text-slate-400">Nama Peserta:</span>
                        <strong class="text-xs sm:text-sm font-extrabold text-white truncate max-w-[180px]" x-text="resultModal.attendee.name"></strong>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Pass Code:</span>
                        <span class="font-mono font-bold text-[#FF4F17]" x-text="resultModal.attendee.pass_code"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">WhatsApp / HP:</span>
                        <span class="text-slate-300 font-medium" x-text="resultModal.attendee.phone || '-'"></span>
                    </div>
                    <div class="flex justify-between items-center pt-1 border-t border-slate-800">
                        <span class="text-slate-400">Waktu Scan:</span>
                        <span class="text-emerald-400 font-bold" x-text="resultModal.attendee.checked_in_at"></span>
                    </div>
                </div>
            </template>

            <!-- Dismiss / Next Scan Button -->
            <button type="button" 
                    @click="closeResultModal()"
                    class="w-full py-3.5 rounded-2xl font-black text-xs sm:text-sm transition flex items-center justify-center gap-2 cursor-pointer active:scale-98 shadow-md"
                    :class="resultModal.status === 'success' ? 'bg-emerald-500 hover:bg-emerald-400 text-slate-950' : 'bg-slate-800 hover:bg-slate-700 text-white'">
                <span>Lanjut Scan Tiket Berikutnya</span>
                <span>➔</span>
            </button>
        </div>
    </div>

    <!-- Scanner Script Logic -->
    <script>
        function scannerApp(token, processUrl, unlockUrl, initialUnlocked, totalReg, totalCheck) {
            return {
                token: token,
                processUrl: processUrl,
                unlockUrl: unlockUrl,
                isUnlocked: !!initialUnlocked,
                unlockPasscode: '',
                unlockError: '',
                isUnlocking: false,
                isCameraRunning: false,
                isStartingCamera: false,
                isInAppBrowser: false,
                html5QrCode: null,
                cameraErrorMessage: '',
                manualCode: '',
                lastScannedCode: '',
                lastScanTimestamp: 0,
                cameras: [],
                selectedCameraId: '',
                stats: {
                    registered: totalReg,
                    checked_in: totalCheck
                },
                scanHistory: [],
                resultModal: {
                    show: false,
                    status: 'success',
                    title: '',
                    message: '',
                    attendee: null
                },

                init() {
                    const ua = navigator.userAgent || navigator.vendor || window.opera || '';
                    if (/FBAN|FBAV|Instagram|WhatsApp|Line|Twitter/i.test(ua)) {
                        this.isInAppBrowser = true;
                    }

                    // Auto-start camera only if already unlocked
                    if (this.isUnlocked) {
                        this.$nextTick(() => {
                            setTimeout(() => {
                                this.startCamera();
                            }, 350);
                        });
                    }
                },

                async unlockGate() {
                    const code = (this.unlockPasscode || '').trim();
                    if (!code) return;

                    this.unlockError = '';
                    this.isUnlocking = true;

                    try {
                        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
                        const response = await fetch(this.unlockUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'ngrok-skip-browser-warning': 'true',
                                'X-CSRF-TOKEN': csrfToken || ''
                            },
                            body: JSON.stringify({ passcode: code })
                        });

                        const data = await response.json();
                        this.isUnlocking = false;

                        if (!response.ok || !data.success) {
                            this.unlockError = data.message || 'Key Kode salah. Silakan coba lagi.';
                            this.playSound('sound-error');
                            return;
                        }

                        this.isUnlocked = true;
                        this.unlockPasscode = '';
                        this.playSound('sound-success');
                        this.$nextTick(() => {
                            setTimeout(() => {
                                this.startCamera();
                            }, 250);
                        });
                    } catch (err) {
                        this.isUnlocking = false;
                        this.unlockError = 'Gagal menghubungi server. Periksa koneksi internet Anda.';
                    }
                },

                async startCamera(preferredCameraId = null) {
                    if (this.isCameraRunning && !preferredCameraId) return;
                    this.cameraErrorMessage = '';
                    this.isStartingCamera = true;

                    // Verify mediaDevices support
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        this.isStartingCamera = false;
                        this.cameraErrorMessage = 'Browser membatasi akses streaming kamera. Pastikan membuka link via localhost, 127.0.0.1, atau HTTPS.';
                        return;
                    }

                    try {
                        // Stop previous instance if running
                        if (this.isCameraRunning && this.html5QrCode) {
                            try {
                                await this.html5QrCode.stop();
                            } catch(e) {}
                            this.isCameraRunning = false;
                        }

                        if (!this.html5QrCode) {
                            this.html5QrCode = new Html5Qrcode("qr-reader");
                        }

                        // Discover available cameras (e.g. laptop integrated webcam, external USB cam)
                        try {
                            const devices = await Html5Qrcode.getCameras();
                            if (devices && devices.length > 0) {
                                this.cameras = devices;
                                if (preferredCameraId) {
                                    this.selectedCameraId = preferredCameraId;
                                } else if (!this.selectedCameraId) {
                                    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
                                    if (isMobile) {
                                        const backCam = devices.find(d => /back|rear|environment/i.test(d.label));
                                        this.selectedCameraId = backCam ? backCam.id : devices[devices.length - 1].id;
                                    } else {
                                        // Desktop / Laptop: Use first camera (primary integrated webcam)
                                        this.selectedCameraId = devices[0].id;
                                    }
                                }
                            }
                        } catch (enumErr) {
                            console.warn("Device enumeration warn:", enumErr);
                        }

                        const config = {
                            fps: 15,
                            qrbox: (viewfinderWidth, viewfinderHeight) => {
                                const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
                                const qrboxSize = Math.floor(minEdge * 0.75);
                                return { width: qrboxSize, height: qrboxSize };
                            },
                            aspectRatio: 1.0
                        };

                        const cameraSource = this.selectedCameraId 
                            ? this.selectedCameraId 
                            : { facingMode: "user" };

                        await this.html5QrCode.start(
                            cameraSource,
                            config,
                            (decodedText) => this.onScanSuccess(decodedText),
                            (errorMessage) => {}
                        );

                        this.isCameraRunning = true;
                        this.isStartingCamera = false;
                        this.cameraErrorMessage = '';
                    } catch (err) {
                        console.warn("Kamera utama gagal di-start, mencoba fallback:", err);
                        
                        // Fallback attempt: try facingMode "user" or "environment"
                        try {
                            if (!this.html5QrCode) {
                                this.html5QrCode = new Html5Qrcode("qr-reader");
                            }
                            const config = {
                                fps: 15,
                                qrbox: { width: 220, height: 220 },
                                aspectRatio: 1.0
                            };
                            await this.html5QrCode.start(
                                { facingMode: "user" },
                                config,
                                (decodedText) => this.onScanSuccess(decodedText)
                            );
                            this.isCameraRunning = true;
                            this.isStartingCamera = false;
                            this.cameraErrorMessage = '';
                        } catch (e2) {
                            console.error("Akses kamera tidak dapat dimulai:", e2);
                            this.isCameraRunning = false;
                            this.isStartingCamera = false;
                            this.cameraErrorMessage = 'Akses kamera tidak diizinkan oleh browser atau perangkat. Silakan izinkan izin kamera pada browser Anda (klik ikon gembok/kamera di samping URL), atau gunakan tombol "Scan File Gambar" & "Ketik Kode Manual".';
                        }
                    }
                },

                async scanImageFile(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    this.isProcessing = true;
                    try {
                        if (!this.html5QrCode) {
                            this.html5QrCode = new Html5Qrcode("qr-reader");
                        }
                        const decodedText = await this.html5QrCode.scanFile(file, true);
                        this.onScanSuccess(decodedText);
                    } catch (err) {
                        console.error("Gagal mendeteksi QR dari gambar:", err);
                        this.isProcessing = false;
                        this.playSound('sound-error');
                        this.resultModal = {
                            show: true,
                            status: 'not_found',
                            title: 'QR Code Tidak Ditemukan',
                            message: 'Tidak dapat mendeteksi kode QR yang jelas dari foto yang diunggah. Pastikan gambar tidak buram atau gunakan input Pass Code manual.',
                            attendee: null
                        };
                    }
                    event.target.value = '';
                },

                onScanSuccess(code) {
                    const now = Date.now();
                    if (this.isProcessing || (this.lastScannedCode === code && (now - this.lastScanTimestamp < 2500))) {
                        return;
                    }

                    this.lastScannedCode = code;
                    this.lastScanTimestamp = now;
                    this.verifyTicket(code);
                },

                submitManualCode() {
                    const code = this.manualCode.trim();
                    if (!code) return;
                    this.verifyTicket(code);
                    this.manualCode = '';
                },

                async verifyTicket(code) {
                    this.isProcessing = true;

                    try {
                        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
                        const response = await fetch(this.processUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'ngrok-skip-browser-warning': 'true',
                                'X-CSRF-TOKEN': csrfToken || ''
                            },
                            body: JSON.stringify({
                                code: code,
                                staff_name: 'Pintu Gate Laptop'
                            })
                        });

                        const data = await response.json();
                        this.isProcessing = false;

                        if (data.status === 'success') {
                            this.playSound('sound-success');
                            if (data.stats) {
                                this.stats.checked_in = data.stats.total_checked_in;
                                this.stats.registered = data.stats.total_registered;
                            }
                            if (data.attendee) {
                                this.scanHistory.unshift({
                                    name: data.attendee.name,
                                    ticket_type: data.attendee.ticket_type,
                                    is_vip: !!data.attendee.is_vip,
                                    pass_code: data.attendee.pass_code,
                                    time: data.attendee.checked_in_at
                                });
                                if (this.scanHistory.length > 20) this.scanHistory.pop();
                            }
                        } else {
                            this.playSound('sound-error');
                        }

                        this.resultModal = {
                            show: true,
                            status: data.status,
                            title: data.title,
                            message: data.message,
                            attendee: data.attendee || null
                        };

                    } catch (err) {
                        this.isProcessing = false;
                        console.error('Scan verification error:', err);
                        this.playSound('sound-error');
                        this.resultModal = {
                            show: true,
                            status: 'error',
                            title: 'Koneksi Terputus',
                            message: 'Tidak dapat menghubungi server presensi. Periksa koneksi internet perangkat.',
                            attendee: null
                        };
                    }
                },

                playSound(type) {
                    try {
                        const AudioContext = window.AudioContext || window.webkitAudioContext;
                        if (!AudioContext) return;
                        const ctx = new AudioContext();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        
                        if (type === 'sound-success') {
                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(880, ctx.currentTime);
                            osc.frequency.exponentialRampToValueAtTime(1320, ctx.currentTime + 0.15);
                            gain.gain.setValueAtTime(0.2, ctx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                            osc.start(ctx.currentTime);
                            osc.stop(ctx.currentTime + 0.3);
                        } else {
                            osc.type = 'sawtooth';
                            osc.frequency.setValueAtTime(220, ctx.currentTime);
                            osc.frequency.setValueAtTime(165, ctx.currentTime + 0.15);
                            gain.gain.setValueAtTime(0.2, ctx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                            osc.start(ctx.currentTime);
                            osc.stop(ctx.currentTime + 0.35);
                        }
                    } catch(e) {}
                },

                closeResultModal() {
                    this.resultModal.show = false;
                }
            };
        }
    </script>
</body>
</html>
