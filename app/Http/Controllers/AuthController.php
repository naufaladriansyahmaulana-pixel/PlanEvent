<?php

namespace App\Http\Controllers;

use App\Models\EmailOtp;
use App\Models\User;
use App\Services\PHPMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(Request $request, PHPMailerService $mailerService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Kombinasi email dan password tidak sesuai dengan data kami.',
            ])->onlyInput('email');
        }

        // Check if email has been verified
        if (is_null($user->email_verified_at)) {
            // Generate and send a fresh OTP valid for 10 minutes
            $otp = sprintf('%06d', random_int(100000, 999999));

            EmailOtp::where('email', $user->email)
                ->where('type', 'registration')
                ->delete();

            EmailOtp::create([
                'email' => $user->email,
                'otp' => $otp,
                'type' => 'registration',
                'expires_at' => now()->addMinutes(10),
            ]);

            $directVerifyUrl = URL::temporarySignedRoute(
                'verification.direct',
                now()->addMinutes(10),
                ['email' => $user->email, 'code' => $otp]
            );

            $mailResult = $mailerService->sendRegistrationOtp($user->email, $user->name, $otp, $directVerifyUrl);

            session(['verify_email' => $user->email]);

            $redirect = redirect()->route('verification.otp')
                ->with('info', 'Email Anda belum diverifikasi. Kami telah mengirimkan kode OTP ke email Anda untuk aktivasi akun.');

            if (! $mailResult['success'] && app()->environment('local')) {
                $redirect->with('info', "Email Anda belum diverifikasi. Kode OTP Anda untuk pengujian: {$otp} (SMTP lokal: {$mailResult['error']})");
            }

            return $redirect;
        }

        $remember = $request->boolean('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->isStaffAdmin()) {
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang di Admin Portal, '.$user->name.'!');
        }

        if ($user->isOrganizer()) {
            return redirect()->intended(route('organizer.dashboard'))->with('success', 'Selamat datang di Organizer Workspace, '.$user->name.'!');
        }

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(Request $request, PHPMailerService $mailerService): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'terms.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan.',
        ]);

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            // If user exists and is already verified, reject duplicate registration
            if (! is_null($existingUser->email_verified_at)) {
                return back()->withErrors([
                    'email' => 'Email ini sudah terdaftar. Silakan login ke akun Anda.',
                ])->withInput();
            }

            // If user exists but is unverified, update name and password to retry
            $existingUser->update([
                'name' => $request->name,
                'password' => Hash::make($request->password),
            ]);
            $user = $existingUser;
        } else {
            // Create new unverified user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'participant',
                'email_verified_at' => null,
            ]);
        }

        // Generate 6-digit OTP (valid for 10 minutes)
        $otp = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::where('email', $user->email)
            ->where('type', 'registration')
            ->delete();

        EmailOtp::create([
            'email' => $user->email,
            'otp' => $otp,
            'type' => 'registration',
            'expires_at' => now()->addMinutes(10),
        ]);

        // Generate direct 1-click verification signed URL (valid 10 minutes)
        $directVerifyUrl = URL::temporarySignedRoute(
            'verification.direct',
            now()->addMinutes(10),
            ['email' => $user->email, 'code' => $otp]
        );

        // Send OTP via PHPMailer
        $mailResult = $mailerService->sendRegistrationOtp($user->email, $user->name, $otp, $directVerifyUrl);

        session(['verify_email' => $user->email]);

        $redirect = redirect()->route('verification.otp')
            ->with('success', 'Akun Anda telah didaftarkan! Masukkan kode OTP yang telah dikirimkan ke email Anda untuk mengaktifkan akun.');

        if (! $mailResult['success'] && app()->environment('local')) {
            $redirect->with('info', "Catatan pengujian lokal: Koneksi SMTP di .env belum disetting ({$mailResult['error']}). Kode OTP Anda adalah: {$otp}. Kode juga tersimpan di log.");
        }

        return $redirect;
    }

    /**
     * Show the OTP verification form for registration.
     */
    public function showVerifyOtpForm(Request $request, PHPMailerService $mailerService): View|RedirectResponse
    {
        $email = session('verify_email') ?? $request->query('email');

        if (! $email) {
            return redirect()->route('register');
        }

        $user = User::where('email', $email)->first();

        if ($user && ! is_null($user->email_verified_at)) {
            return redirect()->route('login')->with('success', 'Email Anda sudah terverifikasi. Silakan login.');
        }

        $otpRecord = EmailOtp::where('email', $email)
            ->where('type', 'registration')
            ->latest()
            ->first();

        // If no OTP exists or current OTP is expired, generate and send a fresh 10-minute OTP immediately
        if (! $otpRecord || $otpRecord->isExpired()) {
            $otp = sprintf('%06d', random_int(100000, 999999));
            EmailOtp::where('email', $email)
                ->where('type', 'registration')
                ->delete();

            $otpRecord = EmailOtp::create([
                'email' => $email,
                'otp' => $otp,
                'type' => 'registration',
                'expires_at' => now()->addMinutes(10),
            ]);

            $directVerifyUrl = URL::temporarySignedRoute(
                'verification.direct',
                now()->addMinutes(10),
                ['email' => $email, 'code' => $otp]
            );

            $userName = $user ? $user->name : 'Pengguna PlanEvent';
            $mailResult = $mailerService->sendRegistrationOtp($email, $userName, $otp, $directVerifyUrl);

            session(['verify_email' => $email]);

            if (! $mailResult['success'] && app()->environment('local')) {
                session()->flash('info', "Kode OTP baru telah digenerate: {$otp} (SMTP lokal: {$mailResult['error']})");
            }
        }

        $remainingSeconds = max(0, (int) now()->diffInSeconds($otpRecord->expires_at, false));
        if ($remainingSeconds <= 0) {
            $remainingSeconds = 600;
        }

        $attemptsKey = 'otp_verify_attempts:'.$email;
        $maxAttempts = 3;
        $remainingAttempts = RateLimiter::remaining($attemptsKey, $maxAttempts);
        $isLocked = RateLimiter::tooManyAttempts($attemptsKey, $maxAttempts);
        $lockoutSeconds = $isLocked ? RateLimiter::availableIn($attemptsKey) : 0;

        return view('auth.verify-otp', [
            'email' => $email,
            'remainingSeconds' => $remainingSeconds,
            'remainingAttempts' => $remainingAttempts,
            'isLocked' => $isLocked,
            'lockoutSeconds' => $lockoutSeconds,
            'currentOtp' => app()->environment('local') ? ($otpRecord->otp ?? null) : null,
        ]);
    }

    /**
     * Process email OTP verification with rate limiting (max 3 attempts per 30 minutes).
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $otp = $request->input('otp');
        if (empty($otp) && $request->has('digits') && is_array($request->input('digits'))) {
            $otp = implode('', $request->input('digits'));
        }
        $otp = preg_replace('/\D/', '', (string) $otp);
        $request->merge(['otp' => $otp]);

        $request->validate([
            'email' => ['required', 'string', 'email'],
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $attemptsKey = 'otp_verify_attempts:'.$request->email;
        $maxAttempts = 3;

        // Check if locked out (3 attempts limit for 30 minutes)
        if (RateLimiter::tooManyAttempts($attemptsKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($attemptsKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'otp' => "Anda telah salah memasukkan OTP sebanyak 3 kali. Percobaan dikunci demi keamanan akun. Silakan coba lagi dalam {$minutes} menit.",
            ])->withInput();
        }

        $otpRecord = EmailOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('type', 'registration')
            ->latest()
            ->first();

        if (! $otpRecord || $otpRecord->isExpired()) {
            RateLimiter::hit($attemptsKey, 1800); // 30 minutes lockout
            $remaining = RateLimiter::remaining($attemptsKey, $maxAttempts);

            if ($remaining <= 0) {
                return back()->withErrors([
                    'otp' => 'Anda telah salah memasukkan kode OTP sebanyak 3 kali. Percobaan diblokir selama 30 menit demi keamanan akun.',
                ])->withInput();
            }

            return back()->withErrors([
                'otp' => "Kode OTP tidak valid atau sudah kedaluwarsa. Sisa kesempatan: {$remaining} dari 3 kali percobaan.",
            ])->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return redirect()->route('register')->withErrors([
                'email' => 'Data pengguna tidak ditemukan. Silakan lakukan pendaftaran kembali.',
            ]);
        }

        // Mark user as verified
        $user->update([
            'email_verified_at' => now(),
        ]);

        // Cleanup used OTP and reset attempts
        $otpRecord->delete();
        RateLimiter::clear($attemptsKey);
        RateLimiter::clear('otp_resend_attempts:'.$request->email);
        session()->forget('verify_email');

        // Log in user
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat, email Anda berhasil diverifikasi! Selamat datang di PlanEvent.');
    }

    /**
     * Process 1-click direct email verification via signed URL.
     */
    public function verifyDirectLink(Request $request): RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            return redirect()->route('verification.otp')->withErrors([
                'otp' => 'Tautan verifikasi instan tidak valid atau telah kedaluwarsa. Silakan masukkan kode OTP secara manual atau minta kode baru.',
            ]);
        }

        $email = (string) $request->query('email');
        $code = (string) $request->query('code');

        if (empty($email) || empty($code)) {
            return redirect()->route('verification.otp')->withErrors([
                'otp' => 'Parameter verifikasi tidak lengkap.',
            ]);
        }

        $otpRecord = EmailOtp::where('email', $email)
            ->where('otp', $code)
            ->where('type', 'registration')
            ->latest()
            ->first();

        if (! $otpRecord || $otpRecord->isExpired()) {
            return redirect()->route('verification.otp')->withErrors([
                'otp' => 'Tautan verifikasi instan telah kedaluwarsa. Silakan masukkan kode OTP yang masih aktif atau kirim ulang.',
            ]);
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Pengguna dengan email ini tidak ditemukan.',
            ]);
        }

        // Verify user email
        $user->email_verified_at = now();
        $user->save();

        // Remove OTP record and clear rate limits
        $otpRecord->delete();
        RateLimiter::clear('otp_verify_attempts:'.$email);
        session()->forget('verify_email');

        // Automatically log in the user
        Auth::login($user);
        $request->session()->regenerate();

        if (in_array($user->role, ['organizer', 'admin'])) {
            return redirect()->route('organizer.dashboard')
                ->with('success', 'Selamat, email Anda berhasil diverifikasi secara instan! Selamat datang di PlanEvent.');
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat, email Anda berhasil diverifikasi secara instan! Selamat datang di PlanEvent.');
    }

    /**
     * Resend verification OTP for account registration (max 3 resends per 30 minutes).
     */
    public function resendVerifyOtp(Request $request, PHPMailerService $mailerService): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
        ]);

        $resendKey = 'otp_resend_attempts:'.$request->email;
        if (RateLimiter::tooManyAttempts($resendKey, 3)) {
            $seconds = RateLimiter::availableIn($resendKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'email' => "Batas kirim ulang kode OTP tercapai (maksimal 3 kali). Silakan coba lagi setelah {$minutes} menit.",
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return redirect()->route('register')->withErrors([
                'email' => 'Pengguna tidak ditemukan. Silakan lakukan pendaftaran.',
            ]);
        }

        if (! is_null($user->email_verified_at)) {
            return redirect()->route('login')->with('info', 'Email Anda sudah terverifikasi sebelumnya. Silakan masuk.');
        }

        RateLimiter::hit($resendKey, 1800);

        // Generate new OTP (valid for 10 minutes)
        $otp = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::where('email', $user->email)
            ->where('type', 'registration')
            ->delete();

        EmailOtp::create([
            'email' => $user->email,
            'otp' => $otp,
            'type' => 'registration',
            'expires_at' => now()->addMinutes(10),
        ]);

        $directVerifyUrl = URL::temporarySignedRoute(
            'verification.direct',
            now()->addMinutes(10),
            ['email' => $user->email, 'code' => $otp]
        );

        $mailResult = $mailerService->sendRegistrationOtp($user->email, $user->name, $otp, $directVerifyUrl);

        session(['verify_email' => $user->email]);

        $redirect = back()->with('success', 'Kode OTP baru telah dikirimkan ke email Anda.');

        if (! $mailResult['success'] && app()->environment('local')) {
            $redirect->with('info', "Mode lokal: SMTP belum tersambung ({$mailResult['error']}). Kode OTP Anda adalah: {$otp}");
        }

        return $redirect;
    }

    /**
     * Show the forgot password email request form.
     */
    public function showForgotPasswordForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset OTP email.
     */
    public function sendResetOtp(Request $request, PHPMailerService $mailerService): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Kami tidak dapat menemukan akun dengan alamat email tersebut.',
            ])->onlyInput('email');
        }

        // Generate 6-digit OTP (valid for 10 minutes)
        $otp = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::where('email', $user->email)
            ->where('type', 'forgot_password')
            ->delete();

        EmailOtp::create([
            'email' => $user->email,
            'otp' => $otp,
            'type' => 'forgot_password',
            'expires_at' => now()->addMinutes(10),
        ]);

        $mailResult = $mailerService->sendPasswordResetOtp($user->email, $user->name, $otp);

        session(['reset_password_email' => $user->email]);

        $redirect = redirect()->route('password.otp')
            ->with('success', 'Kode OTP reset password telah dikirimkan ke email Anda.');

        if (! $mailResult['success'] && app()->environment('local')) {
            $redirect->with('info', "Mode pengujian lokal: Koneksi SMTP belum aktif ({$mailResult['error']}). Kode OTP Anda: {$otp}");
        }

        return $redirect;
    }

    /**
     * Show the forgot password OTP verification form.
     */
    public function showResetOtpForm(Request $request): View|RedirectResponse
    {
        $email = session('reset_password_email') ?? $request->query('email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $otpRecord = EmailOtp::where('email', $email)
            ->where('type', 'forgot_password')
            ->latest()
            ->first();

        $remainingSeconds = 0;
        if ($otpRecord && ! $otpRecord->isExpired()) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds($otpRecord->expires_at, false));
        }

        $attemptsKey = 'otp_reset_attempts:'.$email;
        $maxAttempts = 3;
        $remainingAttempts = RateLimiter::remaining($attemptsKey, $maxAttempts);
        $isLocked = RateLimiter::tooManyAttempts($attemptsKey, $maxAttempts);
        $lockoutSeconds = $isLocked ? RateLimiter::availableIn($attemptsKey) : 0;

        return view('auth.forgot-password-otp', [
            'email' => $email,
            'remainingSeconds' => $remainingSeconds,
            'remainingAttempts' => $remainingAttempts,
            'isLocked' => $isLocked,
            'lockoutSeconds' => $lockoutSeconds,
            'currentOtp' => app()->environment('local') ? ($otpRecord->otp ?? null) : null,
        ]);
    }

    /**
     * Verify the forgot password OTP (max 3 attempts per 30 minutes).
     */
    public function verifyResetOtp(Request $request): RedirectResponse
    {
        $otp = $request->input('otp');
        if (empty($otp) && $request->has('digits') && is_array($request->input('digits'))) {
            $otp = implode('', $request->input('digits'));
        }
        $otp = preg_replace('/\D/', '', (string) $otp);
        $request->merge(['otp' => $otp]);

        $request->validate([
            'email' => ['required', 'string', 'email'],
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $attemptsKey = 'otp_reset_attempts:'.$request->email;
        $maxAttempts = 3;

        if (RateLimiter::tooManyAttempts($attemptsKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($attemptsKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'otp' => "Anda telah salah memasukkan kode reset sebanyak 3 kali. Percobaan dikunci demi keamanan. Silakan coba lagi dalam {$minutes} menit.",
            ])->withInput();
        }

        $otpRecord = EmailOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('type', 'forgot_password')
            ->latest()
            ->first();

        if (! $otpRecord || $otpRecord->isExpired()) {
            RateLimiter::hit($attemptsKey, 1800); // 30 minutes lockout
            $remaining = RateLimiter::remaining($attemptsKey, $maxAttempts);

            if ($remaining <= 0) {
                return back()->withErrors([
                    'otp' => 'Anda telah salah memasukkan kode OTP sebanyak 3 kali. Percobaan dikunci selama 30 menit.',
                ])->withInput();
            }

            return back()->withErrors([
                'otp' => "Kode OTP tidak valid atau sudah kedaluwarsa. Sisa kesempatan: {$remaining} dari 3 kali percobaan.",
            ])->withInput();
        }

        // Cleanup OTP and authorize password reset in session
        $otpRecord->delete();
        RateLimiter::clear($attemptsKey);
        RateLimiter::clear('otp_reset_resend_attempts:'.$request->email);

        session([
            'password_reset_verified' => true,
            'reset_password_email' => $request->email,
        ]);

        return redirect()->route('password.reset')
            ->with('success', 'Kode OTP berhasil diverifikasi! Silakan tentukan password baru Anda.');
    }

    /**
     * Resend password reset OTP (max 3 resends per 30 minutes).
     */
    public function resendResetOtp(Request $request, PHPMailerService $mailerService): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
        ]);

        $resendKey = 'otp_reset_resend_attempts:'.$request->email;
        if (RateLimiter::tooManyAttempts($resendKey, 3)) {
            $seconds = RateLimiter::availableIn($resendKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'email' => "Batas kirim ulang kode reset tercapai (maksimal 3 kali). Silakan coba lagi setelah {$minutes} menit.",
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Akun tidak ditemukan.',
            ]);
        }

        RateLimiter::hit($resendKey, 1800);

        $otp = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::where('email', $user->email)
            ->where('type', 'forgot_password')
            ->delete();

        EmailOtp::create([
            'email' => $user->email,
            'otp' => $otp,
            'type' => 'forgot_password',
            'expires_at' => now()->addMinutes(10),
        ]);

        $mailResult = $mailerService->sendPasswordResetOtp($user->email, $user->name, $otp);

        session(['reset_password_email' => $user->email]);

        $redirect = back()->with('success', 'Kode OTP baru untuk reset password telah dikirimkan ke email Anda.');

        if (! $mailResult['success'] && app()->environment('local')) {
            $redirect->with('info', "Mode lokal: SMTP belum tersambung ({$mailResult['error']}). Kode OTP Anda adalah: {$otp}");
        }

        return $redirect;
    }

    /**
     * Show the set new password form after OTP verification.
     */
    public function showResetPasswordForm(): View|RedirectResponse
    {
        if (! session('password_reset_verified') || ! session('reset_password_email')) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Sesi verifikasi reset password Anda telah berakhir. Silakan masukkan email kembali.',
            ]);
        }

        return view('auth.reset-password', [
            'email' => session('reset_password_email'),
        ]);
    }

    /**
     * Handle updating password after reset OTP verification.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        if (! session('password_reset_verified') || ! session('reset_password_email')) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Sesi reset password tidak valid.',
            ]);
        }

        $email = session('reset_password_email');

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Pengguna tidak ditemukan.',
            ]);
        }

        // Update password and ensure email is verified
        $user->update([
            'password' => Hash::make($request->password),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ]);

        session()->forget(['password_reset_verified', 'reset_password_email']);

        return redirect()->route('login')->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}
