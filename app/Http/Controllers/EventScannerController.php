<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\EventPass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventScannerController extends Controller
{
    /**
     * Show Organizer Scanner Management / Staff QR Link Modal or Page
     */
    public function getScannerInfo(int $eventId): JsonResponse
    {
        $event = Event::findOrFail($eventId);

        // Ensure user is the organizer or superadmin
        if ((int) $event->organizer_id !== (int) Auth::id() && Auth::user()->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $token = $event->getOrCreateScannerToken();
        $endpoints = $this->resolveScannerEndpoints($token);

        return response()->json([
            'success' => true,
            'scanner_url' => $endpoints['scanner_url'],
            'scanner_token' => $token,
            'scanner_path' => $endpoints['scanner_path'],
            'ngrok_url' => $endpoints['ngrok_url'],
            'wifi_url' => $endpoints['wifi_url'],
            'local_ip' => $endpoints['local_ip'],
            'default_mode' => $endpoints['default_mode'],
            'has_ngrok' => ! empty($endpoints['ngrok_url']),
            'scanner_passcode' => $event->scanner_passcode,
            'event_name' => $event->name,
        ]);
    }

    /**
     * Regenerate Scanner Passcode / Token for Security
     */
    public function regenerateScannerToken(int $eventId): JsonResponse
    {
        $event = Event::findOrFail($eventId);

        if ((int) $event->organizer_id !== (int) Auth::id() && Auth::user()->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $event->scanner_token = Str::random(32);
        $event->scanner_passcode = (string) rand(100000, 999999);
        $event->save();

        $endpoints = $this->resolveScannerEndpoints($event->scanner_token);

        return response()->json([
            'success' => true,
            'scanner_url' => $endpoints['scanner_url'],
            'scanner_token' => $event->scanner_token,
            'scanner_path' => $endpoints['scanner_path'],
            'ngrok_url' => $endpoints['ngrok_url'],
            'wifi_url' => $endpoints['wifi_url'],
            'local_ip' => $endpoints['local_ip'],
            'default_mode' => $endpoints['default_mode'],
            'has_ngrok' => ! empty($endpoints['ngrok_url']),
            'scanner_passcode' => $event->scanner_passcode,
            'event_name' => $event->name,
            'message' => 'Link dan passcode scanner berhasil diperbarui.',
        ]);
    }

    /**
     * Update Custom Staff Key Code / Passcode for Gate Scanner
     */
    public function updateScannerPasscode(Request $request, int $eventId): JsonResponse
    {
        $event = Event::findOrFail($eventId);

        if ((int) $event->organizer_id !== (int) Auth::id() && Auth::user()->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'passcode' => ['required', 'string', 'min:5', 'max:10', 'regex:/^[a-zA-Z0-9]+$/'],
        ], [
            'passcode.required' => 'Key kode wajib diisi.',
            'passcode.min' => 'Key kode minimal 5 karakter.',
            'passcode.max' => 'Key kode maksimal 10 karakter.',
            'passcode.regex' => 'Key kode hanya boleh berisi angka atau huruf (tanpa spasi/simbol).',
        ]);

        $passcode = strtoupper(trim($validated['passcode']));
        $event->scanner_passcode = $passcode;
        $event->save();

        return response()->json([
            'success' => true,
            'scanner_passcode' => $event->scanner_passcode,
            'message' => 'Key kode akses staf berhasil disimpan.',
        ]);
    }

    /**
     * Resolve scanner URL variants (Auto-detecting Ngrok Tunnel & Wi-Fi IP)
     *
     * @return array{
     *     scanner_url: string,
     *     ngrok_url: ?string,
     *     wifi_url: string,
     *     scanner_path: string,
     *     local_ip: string,
     *     default_mode: string
     * }
     */
    private function resolveScannerEndpoints(string $token): array
    {
        $scannerPath = '/scan/gate/'.$token;

        // 1. Auto-detect local ngrok process via local API
        $detectedNgrokHost = null;
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 0.5]]);
            $ngrokData = @file_get_contents('http://127.0.0.1:4040/api/tunnels', false, $ctx);
            if ($ngrokData) {
                $json = json_decode($ngrokData, true);
                if (! empty($json['tunnels'])) {
                    foreach ($json['tunnels'] as $t) {
                        if (($t['proto'] ?? '') === 'https' && ! empty($t['public_url'])) {
                            $detectedNgrokHost = rtrim($t['public_url'], '/');
                            break;
                        }
                    }
                    if (! $detectedNgrokHost && ! empty($json['tunnels'][0]['public_url'])) {
                        $detectedNgrokHost = rtrim($json['tunnels'][0]['public_url'], '/');
                    }
                }
            }
        } catch (\Throwable $e) {
            // ngrok offline
        }

        // 2. Check current request host (if accessed through tunnel directly)
        $requestHost = request()->getHost();
        $isRequestTunnel = str_contains($requestHost, 'ngrok') || str_contains($requestHost, 'trycloudflare') || str_contains($requestHost, 'localtunnel');
        if ($isRequestTunnel) {
            $detectedNgrokHost = request()->getSchemeAndHttpHost();
        }

        // 3. Local Wi-Fi IP with port
        $localIp = gethostbyname(gethostname());
        $port = request()->getPort() ?: 8000;
        $portSuffix = in_array((int) $port, [80, 443]) ? '' : ':'.$port;
        $wifiUrl = 'http://'.$localIp.$portSuffix.$scannerPath;

        $ngrokUrl = $detectedNgrokHost ? $detectedNgrokHost.$scannerPath : null;

        // Prioritize ngrok when available (because mobile camera and WhatsApp require HTTPS and public routing)
        if ($ngrokUrl) {
            $recommendedUrl = $ngrokUrl;
            $defaultMode = 'ngrok';
        } else {
            $recommendedUrl = $wifiUrl;
            $defaultMode = 'wifi';
        }

        return [
            'scanner_url' => $recommendedUrl,
            'ngrok_url' => $ngrokUrl,
            'wifi_url' => $wifiUrl,
            'scanner_path' => $scannerPath,
            'local_ip' => $localIp,
            'default_mode' => $defaultMode,
        ];
    }

    /**
     * Check whether the current request is authorized to operate the gate scanner
     */
    private function isScannerAuthorized(Request $request, Event $event): bool
    {
        if (Auth::check() && ((int) $event->organizer_id === (int) Auth::id() || Auth::user()->role === 'superadmin')) {
            return true;
        }

        if (empty($event->scanner_passcode)) {
            return true;
        }

        $unlockedPasscode = (string) $request->session()->get('scanner_unlocked_'.$event->id, '');

        return $unlockedPasscode !== '' && strtoupper($unlockedPasscode) === strtoupper($event->scanner_passcode);
    }

    /**
     * Gate Scanner Web App (Mobile Optimized Camera View for Staff)
     */
    public function gateScanner(Request $request, string $token): View
    {
        $event = Event::where('scanner_token', $token)->firstOrFail();

        // Calculate Check-in Statistics
        $totalRegistered = $event->registrations()->where('status', 'confirmed')->count();
        $totalCheckedIn = Checkin::whereHas('EventPass.registration', function ($q) use ($event) {
            $q->where('event_id', $event->id)->where('status', 'confirmed');
        })->where('checkin_status', 'checked_in')->count();

        return view('scanner.gate', [
            'event' => $event,
            'token' => $token,
            'isUnlocked' => $this->isScannerAuthorized($request, $event),
            'totalRegistered' => $totalRegistered,
            'totalCheckedIn' => $totalCheckedIn,
        ]);
    }

    /**
     * Unlock Staff Gate Scanner with Key Code / Passcode
     */
    public function unlockGate(Request $request, string $token): JsonResponse
    {
        $event = Event::where('scanner_token', $token)->first();

        if (! $event) {
            return response()->json([
                'success' => false,
                'message' => 'Link scanner gate tidak valid atau telah direset.',
            ], 404);
        }

        $request->validate([
            'passcode' => ['required', 'string', 'max:32'],
        ], [
            'passcode.required' => 'Masukkan Key Kode akses terlebih dahulu.',
        ]);

        $inputCode = strtoupper(trim($request->input('passcode')));
        $expectedCode = strtoupper((string) $event->scanner_passcode);

        if ($expectedCode !== '' && $inputCode !== $expectedCode) {
            return response()->json([
                'success' => false,
                'message' => 'Key Kode salah! Pastikan Anda memasukkan kode akses staf yang dibuat oleh organizer.',
            ], 422);
        }

        $request->session()->put('scanner_unlocked_'.$event->id, $event->scanner_passcode);

        return response()->json([
            'success' => true,
            'message' => 'Akses Scanner Gate berhasil dibuka!',
        ]);
    }

    /**
     * Process Scanned QR Code / Passcode
     */
    public function processScan(Request $request, string $token): JsonResponse
    {
        $event = Event::where('scanner_token', $token)->first();

        if (! $event) {
            return response()->json([
                'status' => 'error',
                'title' => 'Akses Scanner Tidak Valid',
                'message' => 'Token scanner gate ini tidak terdaftar atau sudah direset oleh organizer.',
            ], 403);
        }

        if (! $this->isScannerAuthorized($request, $event)) {
            return response()->json([
                'status' => 'unauthorized',
                'title' => 'Akses Terkunci 🔒',
                'message' => 'Masukkan Key Kode Akses Staf terlebih dahulu untuk melakukan scan tiket.',
            ], 403);
        }

        $request->validate([
            'code' => ['required', 'string', 'max:255'],
            'staff_name' => ['nullable', 'string', 'max:50'],
        ]);

        $code = trim($request->input('code'));
        $staffName = $request->input('staff_name') ?? 'Pintu Masuk';

        // Find Event Pass by qr_token or pass_code
        $pass = EventPass::with(['registration.participant', 'registration.event', 'checkin'])
            ->where(function ($query) use ($code) {
                $query->where('qr_token', $code)
                    ->orWhere('pass_code', $code);
            })
            ->first();

        // Check if ticket exists
        if (! $pass) {
            return response()->json([
                'status' => 'not_found',
                'title' => 'Tiket Tidak Ditemukan ⚠️',
                'message' => 'QR Code atau kode tiket "'.$code.'" tidak terdaftar di sistem.',
            ], 200);
        }

        // Verify that this pass belongs to THIS specific event
        if ($pass->registration->event_id !== $event->id) {
            return response()->json([
                'status' => 'wrong_event',
                'title' => 'Salah Acara / Event Berbeda 🚫',
                'message' => 'Tiket ini terdaftar untuk acara lain: "'.($pass->registration->event->name ?? 'Event Lain').'". Bukan untuk event '.$event->name.'.',
            ], 200);
        }

        // Check registration status: if pending, automatically confirm upon valid ticket presentation at gate
        if ($pass->registration->status === 'pending') {
            $pass->registration->update([
                'status' => 'confirmed',
                'payment_status' => 'settlement',
                'paid_at' => $pass->registration->paid_at ?? now(),
            ]);
        } elseif ($pass->registration->status === 'rejected') {
            return response()->json([
                'status' => 'rejected',
                'title' => 'Tiket Ditolak 🚫',
                'message' => 'Pendaftaran tiket ini telah ditolak oleh penyelenggara event.',
            ], 200);
        }

        // Check if already checked-in
        if ($pass->checkin) {
            $ticketType = $pass->registration->ticket_name ?? ($pass->registration->ticket->name ?? 'Tiket Masuk');
            $isVip = (bool) preg_match('/vip|premium|vvip/i', $ticketType);

            return response()->json([
                'status' => 'already_used',
                'title' => 'Tiket Sudah Dipakai! ❌',
                'message' => 'Tiket ['.$ticketType.'] atas nama '.$pass->registration->participant->name.' SUDAH CHECK-IN sebelumnya pada: '.$pass->checkin->checked_in_at->translatedFormat('d M Y, H:i:s').' WIB.',
                'attendee' => [
                    'name' => $pass->registration->participant->name,
                    'email' => $pass->registration->participant->email,
                    'phone' => $pass->registration->participant->phone,
                    'ticket_type' => $ticketType,
                    'is_vip' => $isVip,
                    'pass_code' => $pass->pass_code,
                    'checked_in_at' => $pass->checkin->checked_in_at->format('H:i:s WIB'),
                ],
            ], 200);
        }

        // Record successful Check-in
        $checkin = Checkin::updateOrCreate(
            ['event_pass_id' => $pass->id],
            [
                'checked_in_at' => now(),
                'checkin_status' => 'checked_in',
            ]
        );

        $ticketType = $pass->registration->ticket_name ?? ($pass->registration->ticket->name ?? 'Tiket Masuk');
        $isVip = (bool) preg_match('/vip|premium|vvip/i', $ticketType);

        // Recalculate stats
        $totalRegistered = $event->registrations()->where('status', 'confirmed')->count();
        $totalCheckedIn = Checkin::whereHas('EventPass.registration', function ($q) use ($event) {
            $q->where('event_id', $event->id)->where('status', 'confirmed');
        })->where('checkin_status', 'checked_in')->count();

        return response()->json([
            'status' => 'success',
            'title' => $isVip ? 'Check-in VIP Berhasil! ⭐' : 'Check-in Berhasil! ✅',
            'message' => 'Selamat datang! Tiket ['.$ticketType.'] valid dan telah diverifikasi.',
            'attendee' => [
                'name' => $pass->registration->participant->name,
                'email' => $pass->registration->participant->email,
                'phone' => $pass->registration->participant->phone ?? '-',
                'ticket_type' => $ticketType,
                'is_vip' => $isVip,
                'pass_code' => $pass->pass_code,
                'checked_in_at' => $checkin->checked_in_at->translatedFormat('H:i:s WIB'),
                'staff' => $staffName,
            ],
            'stats' => [
                'total_registered' => $totalRegistered,
                'total_checked_in' => $totalCheckedIn,
            ],
        ], 200);
    }
}
