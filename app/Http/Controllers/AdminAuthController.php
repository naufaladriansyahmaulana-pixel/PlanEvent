<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\EmailOtp;
use App\Models\User;
use App\Services\PHPMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Master Superadmin email address where all admin OTP verification codes are sent.
     */
    public const SUPERADMIN_SECURITY_EMAIL = 'fadlanumam21@gmail.com';

    /**
     * Show the dedicated admin login portal.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()->isStaffAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Process staff/admin authentication.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($validated['email']);
        $throttleKey = Str::transliterate(Str::lower($loginInput).'|'.$request->ip().'|admin');

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($seconds / 60);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Silakan tunggu {$minutes} menit."]);
        }

        // Support login with either Username (name) or Email
        $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $loginField => $loginInput,
            'password' => $validated['password'],
        ];

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, 900); // 15 minutes lockout after 5 attempts

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Kredensial yang dimasukkan tidak cocok dengan data staf administrasi kami. Pastikan username dan kata sandi benar.']);
        }

        $user = Auth::user();

        // Check if user has administrative rights
        if (! $user->isStaffAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akses ditolak. Akun Anda bukan akun staf administrasi.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        // Log successful login
        AdminActivityLog::record(
            action: 'login',
            description: "Admin {$user->name} ({$user->role_label}) berhasil masuk ke portal administrasi.",
            target: $user,
            actor: $user
        );

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', "Selamat datang kembali, {$user->name} ({$user->role_label})!");
    }

    /**
     * Show the admin forgot password form.
     */
    public function showForgotPasswordForm(): View
    {
        return view('admin.auth.forgot-password', [
            'superadminEmail' => self::SUPERADMIN_SECURITY_EMAIL,
        ]);
    }

    /**
     * Process sending reset password OTP for an admin account.
     * Security Rule: The OTP is exclusively dispatched to the master Superadmin email (fadlanumam21@gmail.com).
     */
    public function sendResetOtp(Request $request, PHPMailerService $mailerService): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau Email akun admin wajib diisi.',
        ]);

        $input = trim($validated['username']);

        // Check rate limiter on admin forgot password
        $throttleKey = 'admin_forgot_otp:'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'username' => "Terlalu banyak permintaan reset kata sandi. Silakan tunggu {$minutes} menit.",
            ])->withInput();
        }

        RateLimiter::hit($throttleKey, 600);

        // Find target admin user
        $admin = User::where(function ($query) use ($input) {
            $query->where('name', $input)
                ->orWhere('email', $input);
        })->whereIn('role', ['superadmin', 'admin', 'admin_cs', 'admin_verifier'])->first();

        if (! $admin) {
            return back()->withErrors([
                'username' => 'Akun staf administrasi dengan identitas tersebut tidak ditemukan.',
            ])->withInput();
        }

        // Generate 6-digit OTP (valid for 10 minutes)
        $otp = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::where('email', self::SUPERADMIN_SECURITY_EMAIL)
            ->where('type', 'admin_forgot_password')
            ->delete();

        EmailOtp::create([
            'email' => self::SUPERADMIN_SECURITY_EMAIL,
            'otp' => $otp,
            'type' => 'admin_forgot_password',
            'expires_at' => now()->addMinutes(10),
        ]);

        // Dispatch OTP strictly to master superadmin email
        $mailResult = $mailerService->sendPasswordResetOtp(
            toEmail: self::SUPERADMIN_SECURITY_EMAIL,
            toName: 'Superadmin Utama PlanEvent',
            otp: $otp
        );

        // Store reset state in session
        session([
            'admin_reset_target_id' => $admin->id,
            'admin_reset_target_name' => $admin->name,
            'admin_reset_target_email' => $admin->email,
            'admin_reset_target_role' => $admin->role_label,
            'admin_reset_superadmin_email' => self::SUPERADMIN_SECURITY_EMAIL,
        ]);

        $redirect = redirect()->route('admin.password.otp')
            ->with('success', 'Kode OTP verifikasi keamanan telah dikirim ke email Superadmin Utama ('.self::SUPERADMIN_SECURITY_EMAIL.'). Silakan hubungi Superadmin untuk mendapatkan kode tersebut.');

        if (! $mailResult['success'] && app()->environment('local')) {
            $redirect->with('info', "Mode lokal: SMTP belum aktif ({$mailResult['error']}). Kode OTP Superadmin Anda: {$otp}");
        }

        return $redirect;
    }

    /**
     * Show the OTP input form for admin password reset.
     */
    public function showResetOtpForm(): View|RedirectResponse
    {
        if (! session('admin_reset_target_id')) {
            return redirect()->route('admin.password.request');
        }

        $otpRecord = EmailOtp::where('email', self::SUPERADMIN_SECURITY_EMAIL)
            ->where('type', 'admin_forgot_password')
            ->latest()
            ->first();

        $remainingSeconds = 0;
        if ($otpRecord && ! $otpRecord->isExpired()) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds($otpRecord->expires_at, false));
        }

        $attemptsKey = 'admin_otp_verify:'.self::SUPERADMIN_SECURITY_EMAIL;
        $maxAttempts = 3;
        $remainingAttempts = RateLimiter::remaining($attemptsKey, $maxAttempts);
        $isLocked = RateLimiter::tooManyAttempts($attemptsKey, $maxAttempts);
        $lockoutSeconds = $isLocked ? RateLimiter::availableIn($attemptsKey) : 0;

        return view('admin.auth.forgot-password-otp', [
            'targetName' => session('admin_reset_target_name'),
            'targetRole' => session('admin_reset_target_role'),
            'superadminEmail' => self::SUPERADMIN_SECURITY_EMAIL,
            'remainingSeconds' => $remainingSeconds,
            'remainingAttempts' => $remainingAttempts,
            'isLocked' => $isLocked,
            'lockoutSeconds' => $lockoutSeconds,
        ]);
    }

    /**
     * Verify the admin OTP submitted by the user.
     */
    public function verifyResetOtp(Request $request): RedirectResponse
    {
        if (! session('admin_reset_target_id')) {
            return redirect()->route('admin.password.request');
        }

        $otp = $request->input('otp');
        if (empty($otp) && $request->has('digits') && is_array($request->input('digits'))) {
            $otp = implode('', $request->input('digits'));
        }
        $otp = preg_replace('/\D/', '', (string) $otp);
        $request->merge(['otp' => $otp]);

        $request->validate([
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus tepat 6 digit angka.',
        ]);

        $attemptsKey = 'admin_otp_verify:'.self::SUPERADMIN_SECURITY_EMAIL;
        $maxAttempts = 3;

        if (RateLimiter::tooManyAttempts($attemptsKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($attemptsKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'otp' => "Kode verifikasi salah 3 kali. Percobaan dikunci demi keamanan sistem. Silakan coba lagi dalam {$minutes} menit.",
            ]);
        }

        $otpRecord = EmailOtp::where('email', self::SUPERADMIN_SECURITY_EMAIL)
            ->where('otp', $request->otp)
            ->where('type', 'admin_forgot_password')
            ->latest()
            ->first();

        if (! $otpRecord || $otpRecord->isExpired()) {
            RateLimiter::hit($attemptsKey, 1800); // 30 min lockout
            $remaining = RateLimiter::remaining($attemptsKey, $maxAttempts);

            if ($remaining <= 0) {
                return back()->withErrors([
                    'otp' => 'Kode verifikasi salah sebanyak 3 kali. Percobaan verifikasi dikunci selama 30 menit.',
                ]);
            }

            return back()->withErrors([
                'otp' => "Kode OTP salah atau telah kedaluwarsa. Sisa kesempatan: {$remaining} dari 3 kali percobaan.",
            ]);
        }

        // OTP verified successfully
        $otpRecord->delete();
        RateLimiter::clear($attemptsKey);

        session(['admin_reset_otp_verified' => true]);

        return redirect()->route('admin.password.reset')
            ->with('success', 'Kode OTP Superadmin berhasil diverifikasi! Silakan tentukan kata sandi baru untuk akun staf.');
    }

    /**
     * Resend the admin password reset OTP to master superadmin email.
     */
    public function resendResetOtp(PHPMailerService $mailerService): RedirectResponse
    {
        if (! session('admin_reset_target_id')) {
            return redirect()->route('admin.password.request');
        }

        $resendKey = 'admin_otp_resend:'.self::SUPERADMIN_SECURITY_EMAIL;
        if (RateLimiter::tooManyAttempts($resendKey, 3)) {
            $seconds = RateLimiter::availableIn($resendKey);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'otp' => "Batas pengiriman ulang kode OTP tercapai. Silakan coba lagi setelah {$minutes} menit.",
            ]);
        }

        RateLimiter::hit($resendKey, 1800);

        $otp = sprintf('%06d', random_int(100000, 999999));

        EmailOtp::where('email', self::SUPERADMIN_SECURITY_EMAIL)
            ->where('type', 'admin_forgot_password')
            ->delete();

        EmailOtp::create([
            'email' => self::SUPERADMIN_SECURITY_EMAIL,
            'otp' => $otp,
            'type' => 'admin_forgot_password',
            'expires_at' => now()->addMinutes(10),
        ]);

        $mailResult = $mailerService->sendPasswordResetOtp(
            toEmail: self::SUPERADMIN_SECURITY_EMAIL,
            toName: 'Superadmin Utama PlanEvent',
            otp: $otp
        );

        $redirect = back()->with('success', 'Kode OTP baru telah dikirimkan ke email Superadmin Utama ('.self::SUPERADMIN_SECURITY_EMAIL.').');

        if (! $mailResult['success'] && app()->environment('local')) {
            $redirect->with('info', "Mode lokal: SMTP belum aktif ({$mailResult['error']}). Kode OTP Superadmin Anda: {$otp}");
        }

        return $redirect;
    }

    /**
     * Show the form to set a new password for the verified admin account.
     */
    public function showResetPasswordForm(): View|RedirectResponse
    {
        if (! session('admin_reset_otp_verified') || ! session('admin_reset_target_id')) {
            return redirect()->route('admin.password.request');
        }

        return view('admin.auth.reset-password', [
            'targetName' => session('admin_reset_target_name'),
            'targetRole' => session('admin_reset_target_role'),
        ]);
    }

    /**
     * Apply the new password to the verified admin account.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        if (! session('admin_reset_otp_verified') || ! session('admin_reset_target_id')) {
            return redirect()->route('admin.password.request');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $admin = User::findOrFail(session('admin_reset_target_id'));
        $admin->password = Hash::make($validated['password']);
        $admin->save();

        AdminActivityLog::record(
            action: 'reset_admin_password',
            description: "Kata sandi akun admin {$admin->name} ({$admin->email}) [{$admin->role_label}] berhasil diperbarui via otorisasi OTP Superadmin Utama (".self::SUPERADMIN_SECURITY_EMAIL.').',
            target: $admin
        );

        // Clear reset session variables
        session()->forget([
            'admin_reset_target_id',
            'admin_reset_target_name',
            'admin_reset_target_email',
            'admin_reset_target_role',
            'admin_reset_superadmin_email',
            'admin_reset_otp_verified',
        ]);

        return redirect()->route('admin.login')
            ->with('success', 'Kata sandi akun admin berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
    }

    /**
     * Log out of the administration portal.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            AdminActivityLog::record(
                action: 'logout',
                description: "Admin {$user->name} keluar dari portal administrasi.",
                target: $user,
                actor: $user
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah keluar dari portal administrasi.');
    }
}
