@extends('layouts.organizer')

@section('title', 'Check-in Attendance - PlanEvent Organizer')
@section('breadcrumb', 'Check-in Scanner')

@section('content')
<div class="space-y-8" x-data="{ 
    code: '',
    staffModal: false,
    loadingScanner: false,
    scannerUrl: '',
    ngrokUrl: '',
    wifiUrl: '',
    customTunnel: '',
    activeMode: 'ngrok',
    hasNgrok: false,
    scannerToken: '{{ $scannerToken ?? '' }}',
    scannerPath: '{{ $scannerPath ?? '' }}',
    scannerPasscode: '',
    passcodeInput: '',
    savingPasscode: false,
    passcodeSuccess: '',
    passcodeError: '',
    eventName: '',
    localIp: '',
    copied: false,

    get effectiveUrl() {
        if (this.activeMode === 'ngrok') {
            if (this.customTunnel) {
                return this.customTunnel.replace(/\/+$/, '') + this.scannerPath;
            }
            if (this.ngrokUrl) {
                return this.ngrokUrl;
            }
        }
        if (this.activeMode === 'wifi') {
            return this.wifiUrl || (window.location.origin + this.scannerPath);
        }
        return this.scannerUrl || this.ngrokUrl || this.wifiUrl || (window.location.origin + this.scannerPath);
    },

    applyScannerData(data) {
        this.scannerToken = data.scanner_token || '';
        this.scannerPath = data.scanner_path || '';
        this.scannerPasscode = data.scanner_passcode || '';
        this.passcodeInput = this.scannerPasscode;
        this.passcodeSuccess = '';
        this.passcodeError = '';
        this.eventName = data.event_name || '';
        this.ngrokUrl = data.ngrok_url || '';
        this.wifiUrl = data.wifi_url || '';
        this.localIp = data.local_ip || '';
        this.hasNgrok = !!data.has_ngrok;
        this.activeMode = data.default_mode || (this.hasNgrok ? 'ngrok' : 'wifi');
        this.scannerUrl = data.scanner_url || this.ngrokUrl || this.wifiUrl;
    },

    randomizePasscode() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let result = '';
        for (let i = 0; i < 6; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        this.passcodeInput = result;
        this.passcodeError = '';
        this.passcodeSuccess = '';
    },

    saveCustomPasscode(eventId) {
        this.passcodeError = '';
        this.passcodeSuccess = '';
        const cleaned = (this.passcodeInput || '').trim().toUpperCase();

        if (!/^[A-Z0-9]{5,10}$/.test(cleaned)) {
            this.passcodeError = 'Key kode harus 5-10 karakter (angka atau campuran huruf, tanpa spasi/simbol).';
            return;
        }

        this.savingPasscode = true;
        fetch(`/organizer/events/${eventId}/scanner-passcode`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ passcode: cleaned })
        })
        .then(async res => {
            const data = await res.json();
            this.savingPasscode = false;
            if (!res.ok) {
                this.passcodeError = data.message || 'Gagal menyimpan key kode.';
                return;
            }
            if (data.success) {
                this.scannerPasscode = data.scanner_passcode;
                this.passcodeInput = data.scanner_passcode;
                this.passcodeSuccess = 'Key kode akses staf berhasil disimpan!';
                setTimeout(() => this.passcodeSuccess = '', 3000);
            }
        })
        .catch(() => {
            this.savingPasscode = false;
            this.passcodeError = 'Terjadi kesalahan jaringan saat menyimpan key kode.';
        });
    },

    openDirectScanner(eventId) {
        // Direct scanner on laptop must ALWAYS use window.location.origin to keep HTTPS / localhost secure context for webcam access
        if (this.scannerPath) {
            window.open(window.location.origin + this.scannerPath, '_blank');
            return;
        }
        fetch(`/organizer/events/${eventId}/scanner-info`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.applyScannerData(data);
                    const directUrl = window.location.origin + (data.scanner_path || ('/scan/gate/' + data.scanner_token));
                    window.open(directUrl, '_blank');
                }
            });
    },

    openStaffModal(eventId) {
        this.staffModal = true;
        this.loadingScanner = true;
        this.copied = false;

        fetch(`/organizer/events/${eventId}/scanner-info`)
            .then(res => res.json())
            .then(data => {
                this.loadingScanner = false;
                if (data.success) {
                    this.applyScannerData(data);
                }
            })
            .catch(err => {
                this.loadingScanner = false;
                console.error(err);
            });
    },

    regenerateToken(eventId) {
        if (!confirm('Reset link scanner? Link lama tidak akan bisa dipakai lagi oleh staf gate.')) return;
        this.loadingScanner = true;

        fetch(`/organizer/events/${eventId}/scanner-regenerate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            this.loadingScanner = false;
            if (data.success) {
                this.applyScannerData(data);
                alert('Link scanner staf gate berhasil direset!');
            }
        });
    },

    copyLink() {
        if (!this.effectiveUrl) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(this.effectiveUrl)
                .then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                })
                .catch(() => this.fallbackCopy(this.effectiveUrl));
        } else {
            this.fallbackCopy(this.effectiveUrl);
        }
    },

    fallbackCopy(text) {
        try {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        } catch (e) {
            alert('Silakan salin teks link secara manual.');
        }
    },

    shareWhatsApp() {
        if (!this.effectiveUrl) return;
        const msg = 'Halo Tim Gate Staf,\n\nBerikut link portal scanner kamera untuk event *' + (this.eventName || 'Acara') + '*:\n\n' + this.effectiveUrl + '\n\n🔑 *Key Kode Akses Staf:* `' + (this.scannerPasscode || '-') + '`\n\nSilakan buka link di atas di browser HP Anda (Chrome/Safari) lalu masukkan Key Kode tersebut untuk mulai scan tiket peserta (tanpa login akun organizer).';
        window.open('https://api.whatsapp.com/send?text=' + encodeURIComponent(msg), '_blank');
    }
}">

    <!-- Header Section -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Presensi & Scanner Check-in</h1>
        <p class="text-xs sm:text-sm text-slate-500 font-normal mt-1">Validasi tiket masuk dan catat kehadiran peserta event di lokasi secara real-time.</p>
    </div>

    <!-- Scanner / Fast Code Entry Box -->
    <div class="bg-[#141414] border border-[#E2E8F0] rounded-3xl p-6 sm:p-10 text-white shadow-xs space-y-6">
        <div class="max-w-2xl mx-auto text-center space-y-2">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Validasi Pass Code Tiket
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 font-normal">
                Scan kode QR tiket digital peserta atau ketik Pass Code 16 karakter (Contoh: <code class="bg-black/30 px-2 py-0.5 rounded font-mono">PE-261001-0001</code>).
            </p>
        </div>

        <form action="{{ route('organizer.checkin.process') }}" method="POST" class="max-w-xl mx-auto flex flex-col sm:flex-row items-center gap-3">
            @csrf
            <div class="relative w-full">
                <input type="text" 
                       name="pass_code" 
                       x-model="code"
                       autofocus
                       required
                       placeholder="Masukkan Pass Code..." 
                       class="w-full pl-12 pr-4 py-3.5 bg-white text-slate-900 rounded-2xl text-sm sm:text-base font-mono font-bold tracking-wider placeholder:font-sans placeholder:font-normal placeholder-slate-400 focus:ring-4 focus:ring-indigo-300 outline-none shadow-md">
                
                <div class="absolute left-4 top-3.5 text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </div>
            </div>

            <button type="submit" 
                    class="w-full sm:w-auto px-6 py-3.5 bg-emerald-500 hover:bg-emerald-400 text-slate-900 text-sm font-extrabold rounded-2xl shadow-md transition active:scale-[0.98] whitespace-nowrap cursor-pointer">
                Check-in Sekarang
            </button>
        </form>

        @if ($selectedEventId)
            <!-- Staff Gate Mobile Scanner Link Action -->
            <div class="pt-4 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2 text-slate-300 text-left">
                    <span class="text-lg">💻</span>
                    <span>Gunakan kamera laptop Anda langsung untuk validasi gate, atau bagikan link ke HP staf.</span>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button" 
                            @click="openDirectScanner({{ $selectedEventId }})"
                            class="px-4 py-2.5 rounded-xl bg-[#FF4F17] hover:bg-[#E03E0B] text-white font-extrabold text-xs shadow-xs transition active:scale-95 flex items-center gap-2 cursor-pointer flex-shrink-0"
                            title="Buka scanner dengan kamera laptop ini">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Buka Scanner Gate (Kamera Laptop)</span>
                    </button>
                    <button type="button" 
                            @click="openStaffModal({{ $selectedEventId }})"
                            class="px-4 py-2.5 rounded-xl bg-white text-[#141414] font-extrabold text-xs shadow-xs hover:bg-[#F1F5F9] border border-[#E2E8F0] transition active:scale-95 flex items-center gap-2 cursor-pointer flex-shrink-0"
                            title="Bagikan link ke HP staf agar staf bisa scan dari HP masing-masing">
                        <svg class="w-4 h-4 text-[#FF4F17]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        <span>Bagikan Link ke HP Staf</span>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- 3 Quick Check-in Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Tiket Terkonfirmasi</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $totalConfirmed }}</div>
            <p class="text-[11px] text-slate-400 mt-1">Total peserta berhak hadir</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Sudah Hadir (Checked-in)</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalCheckedIn }}</div>
            <p class="text-[11px] text-slate-400 mt-1">Telah divalidasi di lokasi</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Belum Hadir</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $totalRemaining }}</div>
            <p class="text-[11px] text-slate-400 mt-1">Menunggu kedatangan peserta</p>
        </div>
    </div>

    <!-- Breakdown Presensi per Jenis Tiket (VIP & Reguler) -->
    @if (!empty($ticketStats))
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                        <span>Statistik Kehadiran per Jenis Tiket</span>
                        <span class="text-xs font-bold text-slate-400">({{ count($ticketStats) }} Kategori Tiket)</span>
                    </h2>
                    <p class="text-[11px] text-slate-500">Pantau perbandingan peserta yang sudah di-scan antara tiket VIP dan tiket reguler/biasa.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($ticketStats as $stat)
                    <div class="bg-white rounded-2xl border p-4 shadow-2xs space-y-3 transition hover:shadow-xs {{ $stat['is_vip'] ? 'border-amber-300/80 bg-gradient-to-br from-amber-50/40 via-white to-white' : 'border-slate-200/80' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-0.5 min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @if ($stat['is_vip'])
                                        <span class="px-2 py-0.5 rounded-md bg-amber-500 text-white text-[10px] font-black uppercase tracking-wider flex items-center gap-1 shadow-2xs">
                                            <span>⭐ VIP</span>
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase tracking-wider border border-indigo-100">
                                            <span>🎟️ Reguler</span>
                                        </span>
                                    @endif
                                    <h4 class="text-xs font-black text-slate-900 truncate" title="{{ $stat['name'] }}">
                                        {{ $stat['name'] }}
                                    </h4>
                                </div>
                                <span class="text-[11px] text-slate-400 block font-medium">
                                    {{ $stat['price'] > 0 ? 'Rp ' . number_format($stat['price'], 0, ',', '.') : 'Gratis' }}
                                    @if($stat['quota']) · Kuota: {{ $stat['quota'] }} @endif
                                </span>
                            </div>

                            <span class="text-xs font-black px-2 py-1 rounded-lg {{ $stat['percentage'] == 100 && $stat['total_confirmed'] > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $stat['percentage'] }}%
                            </span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="h-2 rounded-full transition-all duration-500 {{ $stat['is_vip'] ? 'bg-gradient-to-r from-amber-400 to-amber-500' : 'bg-gradient-to-r from-indigo-500 to-emerald-500' }}" style="width: {{ $stat['percentage'] }}%"></div>
                        </div>

                        <!-- 3 Mini Stats -->
                        <div class="grid grid-cols-3 gap-2 pt-1 border-t border-slate-100 text-center">
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Total</span>
                                <span class="text-xs font-extrabold text-slate-800">{{ $stat['total_confirmed'] }}</span>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-emerald-600 uppercase block">Hadir</span>
                                <span class="text-xs font-extrabold text-emerald-600">{{ $stat['total_checked_in'] }}</span>
                            </div>
                            <div>
                                <span class="text-[9px] font-bold text-amber-600 uppercase block">Sisa</span>
                                <span class="text-xs font-extrabold text-amber-600">{{ $stat['total_remaining'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Log Riwayat Scan Terkini (Activity Stream) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div class="space-y-0.5">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Log Riwayat Scan Terkini</span>
                </h3>
                <p class="text-xs text-slate-400">Catatan waktu dan rincian jenis tiket peserta yang telah berhasil di-scan oleh staf gate atau admin.</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-50 border border-slate-200 px-3 py-1 rounded-xl self-start sm:self-auto">
                {{ $recentLogs->count() }} Scan Terakhir
            </span>
        </div>

        @if ($recentLogs->count() > 0)
            <div class="divide-y divide-slate-100 overflow-hidden">
                @foreach ($recentLogs as $log)
                    @php
                        $participant = $log->eventPass->registration->participant ?? null;
                        $tName = $log->eventPass->registration->ticket_name ?? ($log->eventPass->registration->ticket->name ?? 'Tiket Reguler / Biasa');
                        $isVipLog = (bool) preg_match('/vip|premium|vvip/i', $tName);
                    @endphp
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/60 rounded-xl px-2 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <!-- Icon / Avatar -->
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-xs flex-shrink-0 {{ $isVipLog ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                {{ $isVipLog ? '⭐' : '✓' }}
                            </div>

                            <div class="min-w-0 space-y-0.5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <strong class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">
                                        {{ $participant->name ?? 'Peserta' }}
                                    </strong>
                                    <!-- Jenis Tiket Badge -->
                                    @if ($isVipLog)
                                        <span class="px-2 py-0.5 rounded-md bg-amber-500 text-white text-[10px] font-black uppercase tracking-wider shadow-2xs">
                                            VIP · {{ $tName }}
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase tracking-wider border border-indigo-100">
                                            Reguler · {{ $tName }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 font-mono">
                                    <span>{{ $log->eventPass->pass_code }}</span>
                                    <span>·</span>
                                    <span class="text-slate-500 font-sans">{{ $participant->email ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 self-end sm:self-auto flex-shrink-0">
                            <span class="text-xs font-mono font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                                {{ $log->checked_in_at->translatedFormat('H:i:s') }} WIB
                            </span>
                            <span class="inline-flex items-center gap-1 text-[11px] font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 rounded-lg">
                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Berhasil Di-scan</span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-6 text-slate-400 text-xs">
                Belum ada aktivitas presensi scan untuk event ini. Tiket yang dipindai akan langsung tercatat pada log ini secara otomatis.
            </div>
        @endif
    </div>

    <!-- Filter by Event Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('organizer.checkin.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3 flex-wrap">
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-slate-600">Event:</label>
                <select name="event_id" onchange="this.form.submit()" class="px-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                    @foreach ($myEvents as $ev)
                        <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>
                            {{ $ev->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($eventTickets->isNotEmpty())
                <div class="flex items-center gap-2">
                    <label class="text-xs font-bold text-slate-600">Kategori Tiket:</label>
                    <select name="ticket_id" onchange="this.form.submit()" class="px-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Semua Jenis Tiket</option>
                        @foreach ($eventTickets as $ticket)
                            <option value="{{ $ticket->id }}" {{ ($ticketFilter ?? '') == $ticket->id ? 'selected' : '' }}>
                                {{ $ticket->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="relative w-full sm:w-60">
                <input type="text" 
                       name="search" 
                       value="{{ $search ?? '' }}" 
                       placeholder="Cari Pass Code / Peserta..." 
                       class="w-full pl-8 pr-4 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition placeholder-slate-400">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            @if ($search || $ticketFilter)
                <a href="{{ route('organizer.checkin.index', ['event_id' => $selectedEventId]) }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold">Clear Filter</a>
            @endif
        </form>
    </div>

    <!-- Attendees Check-in Table -->
    @if ($passes->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-4">Pass Code Tiket</th>
                        <th class="p-4">Nama Peserta</th>
                        <th class="p-4">Jenis Tiket</th>
                        <th class="p-4">Event</th>
                        <th class="p-4">Status Kehadiran</th>
                        <th class="p-4 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($passes as $pass)
                        @php
                            $rowTicketName = $pass->registration->ticket_name ?? ($pass->registration->ticket->name ?? 'Tiket Reguler / Biasa');
                            $isRowVip = (bool) preg_match('/vip|premium|vvip/i', $rowTicketName);
                        @endphp
                        <tr class="hover:bg-slate-50/50">
                            <!-- Pass Code -->
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-lg bg-indigo-50 font-mono text-indigo-700 text-xs font-bold border border-indigo-100/80">
                                    {{ $pass->pass_code }}
                                </span>
                            </td>

                            <!-- Peserta -->
                            <td class="p-4">
                                <h5 class="font-bold text-slate-900 block">{{ $pass->registration->participant->name ?? 'Peserta' }}</h5>
                                <span class="text-slate-400 text-xs block">{{ $pass->registration->participant->email ?? '-' }}</span>
                            </td>

                            <!-- Jenis Tiket -->
                            <td class="p-4">
                                @if ($isRowVip)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-300 font-extrabold text-xs shadow-2xs">
                                        <span>⭐</span>
                                        <span>{{ $rowTicketName }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 font-bold text-xs">
                                        <span>🎟️</span>
                                        <span>{{ $rowTicketName }}</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Event -->
                            <td class="p-4 text-slate-700 font-medium">
                                <span class="line-clamp-1 max-w-xs">{{ $pass->registration->event->name ?? '-' }}</span>
                            </td>

                            <!-- Status -->
                            <td class="p-4">
                                @if ($pass->checkin)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/60">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Hadir · {{ $pass->checkin->checked_in_at->format('H:i') }}</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                        <span>Belum Check-in</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="p-4 text-right">
                                @if (! $pass->checkin)
                                    <form action="{{ route('organizer.checkin.process') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="pass_code" value="{{ $pass->pass_code }}">
                                        <button type="submit" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-2xs transition active:scale-[0.98]">
                                            Check-in
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 font-medium italic">Tuntas</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $passes->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            <h3 class="text-base font-bold text-slate-800">Tidak ada tiket terkonfirmasi</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Tiket yang telah berstatus terkonfirmasi akan siap dipindai di halaman ini.</p>
        </div>
    @endif

    <!-- Modal: Bagikan Link Scanner Staf Gate -->
    <div x-show="staffModal" 
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition">
        
        <div class="bg-white w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl border border-slate-200/90 space-y-5 text-slate-800 max-h-[90vh] overflow-y-auto"
             @click.away="staffModal = false">
            
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-black flex-shrink-0">
                        📱
                    </div>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-indigo-600 block">
                            PORTAL GATE STAF
                        </span>
                        <h3 class="text-lg font-black text-slate-900 leading-tight">
                            Link Scanner Kamera untuk Staf
                        </h3>
                    </div>
                </div>

                <button type="button" @click="staffModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-xl hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1.5 leading-relaxed">
                <p class="font-bold text-slate-800">💡 Cara Penggunaan di Lapangan:</p>
                <ol class="list-decimal pl-4 space-y-1 text-slate-600">
                    <li>Atur <strong>Key Kode Akses Staf</strong> (min. 5 angka/huruf) agar orang di luar staf tidak bisa mengakses scanner.</li>
                    <li>Bagikan link beserta Key Kode tersebut ke WhatsApp staf / panitia jaga pintu masuk.</li>
                    <li>Staf membuka link di browser HP mereka (Chrome/Safari) dan memasukkan Key Kode tanpa perlu login akun organizer.</li>
                </ol>
            </div>

            <!-- Loading State -->
            <div x-show="loadingScanner" class="py-10 text-center space-y-2">
                <svg class="animate-spin w-8 h-8 text-indigo-600 mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                <span class="text-xs font-bold text-slate-500">Menyiapkan link scanner aman...</span>
            </div>

            <!-- Content when loaded -->
            <div x-show="!loadingScanner" class="space-y-4">

                <!-- Custom Staff Key Code / Passcode Section -->
                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <label class="text-[11px] font-extrabold text-amber-900 uppercase tracking-wider flex items-center gap-1.5">
                            <span>🔑 Key Kode Akses Staf</span>
                        </label>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-white text-amber-800 border border-amber-200 font-mono">
                            Aktif: <strong x-text="scannerPasscode || '-'"></strong>
                        </span>
                    </div>

                    <p class="text-[11px] text-amber-900/80 leading-relaxed">
                        Buat kode khusus (5–10 karakter angka atau campuran huruf, contoh: <code class="bg-white/80 px-1 rounded font-mono font-bold">GATE5</code> atau <code class="bg-white/80 px-1 rounded font-mono font-bold">20261</code>) sebelum dikirim ke staf.
                    </p>

                    <div class="flex items-center gap-2">
                        <input type="text"
                               x-model="passcodeInput"
                               maxlength="10"
                               placeholder="Contoh: GATE5 / 12345"
                               @keydown.enter.prevent="saveCustomPasscode({{ $selectedEventId ?? 'null' }})"
                               class="flex-1 px-3 py-2 bg-white border border-amber-300 rounded-xl text-xs font-mono font-bold uppercase tracking-wider text-slate-900 placeholder-slate-400 outline-none focus:ring-2 focus:ring-[#FF4F17]">
                        <button type="button"
                                @click="randomizePasscode()"
                                title="Acak Kode"
                                class="px-3 py-2 bg-white hover:bg-amber-100 text-amber-900 border border-amber-300 font-bold text-xs rounded-xl transition cursor-pointer flex-shrink-0">
                            🎲 Acak
                        </button>
                        <button type="button"
                                @click="saveCustomPasscode({{ $selectedEventId ?? 'null' }})"
                                :disabled="savingPasscode"
                                class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 disabled:opacity-50 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer flex-shrink-0">
                            <span x-text="savingPasscode ? 'Menyimpan...' : 'Simpan Kode'"></span>
                        </button>
                    </div>

                    <template x-if="passcodeError">
                        <p class="text-[11px] font-bold text-rose-600" x-text="passcodeError"></p>
                    </template>
                    <template x-if="passcodeSuccess">
                        <p class="text-[11px] font-bold text-emerald-700" x-text="'✅ ' + passcodeSuccess"></p>
                    </template>
                </div>
                
                <!-- Mode Selector: Ngrok Online vs Wi-Fi Lokal -->
                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                        Pilih Jalur Akses HP Staf:
                    </label>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <!-- Pilihan 1: Ngrok / Online (HTTPS & WhatsApp) -->
                        <button type="button" 
                                @click="activeMode = 'ngrok'"
                                :class="activeMode === 'ngrok' ? 'bg-[#FF4F17]/10 text-[#FF4F17] border-[#FF4F17] font-bold ring-2 ring-[#FF4F17]/20' : 'bg-slate-50 text-slate-600 border-slate-200'"
                                class="p-2.5 rounded-xl border text-left transition cursor-pointer relative">
                            <div class="flex items-center justify-between">
                                <span class="font-bold flex items-center gap-1">🌐 Online (Ngrok)</span>
                                <template x-if="hasNgrok">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" title="Ngrok Aktif Otomatis"></span>
                                </template>
                            </div>
                            <span class="text-[10px] text-slate-400 block mt-0.5 truncate" x-text="hasNgrok ? 'Otomatis Ngrok Aktif' : 'Internet / HTTPS'"></span>
                        </button>

                        <!-- Pilihan 2: Wi-Fi Lokal -->
                        <button type="button" 
                                @click="activeMode = 'wifi'"
                                :class="activeMode === 'wifi' ? 'bg-[#FF4F17]/10 text-[#FF4F17] border-[#FF4F17] font-bold ring-2 ring-[#FF4F17]/20' : 'bg-slate-50 text-slate-600 border-slate-200'"
                                class="p-2.5 rounded-xl border text-left transition cursor-pointer">
                            <span class="block font-bold">📶 Wi-Fi Lokal</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5 truncate" x-text="localIp ? ('IP: ' + localIp) : 'Wi-Fi Sama'"></span>
                        </button>
                    </div>

                    <!-- Custom input if ngrok wasn't detected automatically -->
                    <template x-if="activeMode === 'ngrok' && !hasNgrok">
                        <div class="pt-1.5 space-y-1">
                            <input type="text" 
                                   x-model="customTunnel" 
                                   placeholder="Tempel link ngrok Anda (contoh: https://xxxx.ngrok-free.dev)" 
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono text-slate-800 placeholder-slate-400 outline-none focus:ring-2 focus:ring-[#FF4F17]">
                            <span class="text-[10px] text-slate-400 block">Kamera HP memerlukan link HTTPS agar browser HP mengizinkan scan kamera.</span>
                        </div>
                    </template>
                </div>

                <!-- Link & Fast Copy/Open/Share Buttons -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Link Scanner Kamera (Staf Gate)
                        </label>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md"
                              :class="activeMode === 'ngrok' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600'"
                              x-text="activeMode === 'ngrok' ? 'HTTPS Online (Klik di WA Biru)' : 'Jaringan Wi-Fi'">
                        </span>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <input type="text" 
                               readonly
                               :value="effectiveUrl"
                               class="flex-1 px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-mono text-slate-700 select-all outline-none">
                        
                        <!-- Buka di Tab Baru -->
                        <a :href="effectiveUrl" 
                           target="_blank"
                           class="px-3.5 py-2.5 bg-slate-900 hover:bg-slate-800 active:scale-95 text-white font-bold text-xs rounded-xl shadow transition flex items-center gap-1.5 flex-shrink-0 cursor-pointer"
                           title="Buka langsung di tab baru">
                            <span>🚀 Buka</span>
                        </a>

                        <!-- Salin Link -->
                        <button type="button" 
                                @click="copyLink()"
                                class="px-3.5 py-2.5 bg-[#FF4F17] hover:bg-[#E03E0B] active:scale-95 text-white font-bold text-xs rounded-xl shadow transition flex items-center gap-1.5 flex-shrink-0 cursor-pointer">
                            <span x-text="copied ? '✅ Tersalin' : '📋 Salin'"></span>
                        </button>
                    </div>

                    <!-- Kirim ke WhatsApp Button -->
                    <button type="button" 
                            @click="shareWhatsApp()"
                            class="w-full py-2.5 bg-[#25D366] hover:bg-[#20bd5a] active:scale-[0.99] text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 fill-current flex-shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>Kirim Link ke WhatsApp Staf Gate</span>
                    </button>
                </div>

                <!-- QR Code for fast Phone Setup -->
                <div class="p-4 rounded-2xl bg-orange-50/60 border border-orange-100 flex items-center gap-4">
                    <template x-if="effectiveUrl">
                        <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=' + encodeURIComponent(effectiveUrl)" 
                             alt="Scanner QR" 
                             class="w-20 h-20 rounded-xl border border-white shadow-xs bg-white p-1 flex-shrink-0">
                    </template>
                    <div class="min-w-0 flex-1 space-y-1">
                        <span class="text-xs font-black text-slate-900 block">Scan QR untuk Buka di HP Staf</span>
                        <p class="text-[11px] text-slate-500 leading-tight">
                            Staf bisa scan QR ini langsung dengan kamera HP mereka untuk membuka scanner tanpa login.
                        </p>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                    <button type="button" 
                            @click="regenerateToken({{ $selectedEventId ?? 'null' }})"
                            class="text-xs font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Reset Link & Passcode</span>
                    </button>

                    <button type="button" 
                            @click="staffModal = false"
                            class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
