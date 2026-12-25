<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

// Direct include fallback for PHPMailer classes from project root
if (! class_exists(PHPMailer::class)) {
    require_once base_path('PHPMailer-master/src/Exception.php');
    require_once base_path('PHPMailer-master/src/PHPMailer.php');
    require_once base_path('PHPMailer-master/src/SMTP.php');
}

class PHPMailerService
{
    /**
     * Send OTP for account registration verification.
     *
     * @return array{success: bool, message: string, error: ?string}
     */
    public function sendRegistrationOtp(string $toEmail, string $toName, string $otp, ?string $directVerifyUrl = null): array
    {
        return $this->sendOtp(
            toEmail: $toEmail,
            toName: $toName,
            otp: $otp,
            type: 'registration',
            subject: "Kode Verifikasi Akun PlanEvent: {$otp}",
            directVerifyUrl: $directVerifyUrl
        );
    }

    /**
     * Send OTP for password reset.
     *
     * @return array{success: bool, message: string, error: ?string}
     */
    public function sendPasswordResetOtp(string $toEmail, string $toName, string $otp): array
    {
        return $this->sendOtp(
            toEmail: $toEmail,
            toName: $toName,
            otp: $otp,
            type: 'forgot_password',
            subject: "Kode OTP Reset Password PlanEvent: {$otp}"
        );
    }

    /**
     * Send OTP for email address change.
     *
     * @return array{success: bool, message: string, error: ?string}
     */
    public function sendChangeEmailOtp(string $toEmail, string $toName, string $otp): array
    {
        return $this->sendOtp(
            toEmail: $toEmail,
            toName: $toName,
            otp: $otp,
            type: 'change_email',
            subject: "Kode OTP Perubahan Email PlanEvent: {$otp}"
        );
    }

    /**
     * Send an OTP email using PHPMailer.
     *
     * @return array{success: bool, message: string, error: ?string}
     */
    public function sendOtp(
        string $toEmail,
        string $toName,
        string $otp,
        string $type = 'registration',
        ?string $subject = null,
        ?string $directVerifyUrl = null
    ): array {
        // Always log OTP for development and audit trail
        Log::info("[OTP - {$type}] To: {$toEmail} ({$toName}) | Code: {$otp}".($directVerifyUrl ? " | DirectURL: {$directVerifyUrl}" : ''));

        $actionTitle = match ($type) {
            'registration' => 'Verifikasi Pendaftaran Akun',
            'forgot_password' => 'Reset Password Akun',
            'change_email' => 'Perubahan Alamat Email',
            default => 'Verifikasi Akun',
        };
        $subject = $subject ?: "Kode Verifikasi PlanEvent: {$otp}";

        // Strip dangerous tunnel / local URLs that trigger Google Gmail phishing/spam drop
        if ($directVerifyUrl && (
            str_contains($directVerifyUrl, 'ngrok') ||
            str_contains($directVerifyUrl, '.test') ||
            str_contains($directVerifyUrl, 'localhost') ||
            str_contains($directVerifyUrl, '127.0.0.1')
        )) {
            $directVerifyUrl = null;
        }

        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->Encoding = PHPMailer::ENCODING_BASE64;
            $mail->Timeout = 20;

            // Determine if SMTP should be used
            $host = config('mail.mailers.smtp.host') ?: env('MAIL_HOST', 'smtp.gmail.com');
            $port = (int) (config('mail.mailers.smtp.port') ?: env('MAIL_PORT', 587));
            $username = config('mail.mailers.smtp.username') ?: env('MAIL_USERNAME');
            $password = config('mail.mailers.smtp.password') ?: env('MAIL_PASSWORD');
            $encryption = env('MAIL_ENCRYPTION', 'tls');

            $mail->isSMTP();
            $mail->Host = $host;
            $mail->Port = $port;

            if (! empty($username) && ! empty($password)) {
                $mail->SMTPAuth = true;
                $mail->Username = $username;
                $mail->Password = $password;
            } else {
                $mail->SMTPAuth = false;
            }

            if ($encryption === 'ssl' || $port === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($encryption === 'tls' || $port === 587) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPAutoTLS = false;
            }

            // Options for local environments to bypass self-signed cert issues
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];

            // Sender and Recipient
            $fromAddress = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', 'noreply@planevent.test');
            $fromName = config('mail.from.name') ?: env('MAIL_FROM_NAME', config('app.name', 'PlanEvent'));
            $mail->setFrom($fromAddress, $fromName);
            $mail->addReplyTo($fromAddress, $fromName);
            $mail->addAddress($toEmail, $toName ?: 'Pengguna PlanEvent');

            // Quality of Service Headers
            $mail->Priority = 1;
            $mail->addCustomHeader('X-PlanEvent-Type', 'OTP-Verification');

            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;

            // Render Blade template for email
            $mail->Body = view('emails.otp', [
                'otp' => $otp,
                'name' => $toName ?: 'Pengguna PlanEvent',
                'type' => $type,
                'actionTitle' => $actionTitle,
                'expiresMinutes' => 10,
                'directVerifyUrl' => $directVerifyUrl,
            ])->render();

            $altContent = "Halo {$toName},\n\n"
                ."Kode OTP Anda untuk {$actionTitle} adalah: {$otp}\n"
                ."Kode ini berlaku selama 10 menit.\n\n";

            if ($directVerifyUrl) {
                $altContent .= "Atau Anda dapat langsung melakukan verifikasi instan dengan mengklik tautan berikut:\n"
                    ."{$directVerifyUrl}\n\n";
            }

            $altContent .= "Jangan bagikan kode ini kepada siapa pun.\n\n"
                ."Salam,\nTim PlanEvent";

            $mail->AltBody = $altContent;

            $mail->send();

            return [
                'success' => true,
                'message' => 'Email verifikasi dengan kode OTP telah berhasil dikirimkan.',
                'error' => null,
            ];
        } catch (PHPMailerException $e) {
            $errorMsg = $mail->ErrorInfo ?: $e->getMessage();
            Log::warning("[PHPMailer Error] Gagal mengirim ke {$toEmail}: {$errorMsg}");

            return [
                'success' => false,
                'message' => 'Gagal mengirim email verifikasi.',
                'error' => $errorMsg,
            ];
        } catch (Exception $e) {
            Log::warning("[PHPMailer General Error] Gagal mengirim ke {$toEmail}: ".$e->getMessage());

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses email verifikasi.',
                'error' => $e->getMessage(),
            ];
        }
    }
}
