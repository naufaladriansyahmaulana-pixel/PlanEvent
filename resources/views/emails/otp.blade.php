<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Kode Verifikasi PlanEvent' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; padding: 40px 16px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 520px; background-color: #ffffff; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);">
                    
                    <!-- Header with Gradient Accent -->
                    <tr>
                        <td style="padding: 36px 36px 24px 36px; text-align: left; background: #141414;">
                            <table role="presentation" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="vertical-align: middle;">
                                        <!-- Logo icon box -->
                                        <div style="width: 44px; height: 44px; background-color: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 12px; text-align: center; line-height: 44px; display: inline-block;">
                                            <span style="font-size: 22px; color: #FF4F17;">✦</span>
                                        </div>
                                    </td>
                                    <td style="padding-left: 14px; vertical-align: middle;">
                                        <h1 style="margin: 0; font-size: 22px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px;">PlanEvent</h1>
                                        <p style="margin: 2px 0 0 0; font-size: 11px; font-weight: 700; color: #FF4F17; text-transform: uppercase; letter-spacing: 1px;">Good People · Great Experiences</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 36px 28px 36px;">
                            <h2 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 800; color: #0f172a; letter-spacing: -0.3px;">
                                {{ $actionTitle }}
                            </h2>

                            <p style="margin: 0 0 20px 0; font-size: 15px; line-height: 1.6; color: #475569;">
                                Halo <strong>{{ $name }}</strong>,
                            </p>

                            <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                @if($type === 'registration')
                                    Terima kasih telah mendaftar di PlanEvent! Gunakan kode One-Time Password (OTP) berikut untuk memverifikasi alamat email Anda dan mengaktifkan akun:
                                @else
                                    Kami menerima permintaan untuk mereset kata sandi akun PlanEvent Anda. Gunakan kode One-Time Password (OTP) berikut untuk melanjutkan proses reset:
                                @endif
                            </p>

                            <!-- OTP Code Box -->
                            <div style="background-color: #FAF9F6; border: 2px dashed #E5E5E0; border-radius: 16px; padding: 22px 20px; text-align: center; margin-bottom: 20px;">
                                <div style="font-size: 11px; font-weight: 800; color: #141414; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px;">
                                    {{ !empty($directVerifyUrl) ? 'OPSI 1 · KODE VERIFIKASI 6 DIGIT' : 'KODE VERIFIKASI 6 DIGIT' }}
                                </div>
                                <div style="font-size: 36px; font-weight: 900; letter-spacing: 10px; color: #FF4F17; font-family: 'Courier New', Courier, monospace; padding-left: 10px;">
                                    {{ $otp }}
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 8px; font-weight: 600;">
                                    ⏱️ Berlaku selama <strong>{{ $expiresMinutes }} menit</strong>
                                </div>
                            </div>

                            @if(!empty($directVerifyUrl))
                                <!-- Divider OR -->
                                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin: 20px 0;">
                                    <tr>
                                        <td style="border-bottom: 1px solid #E5E5E0; width: 35%;"></td>
                                        <td align="center" style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; padding: 0 10px; white-space: nowrap;">
                                            ATAU VERIFIKASI INSTAN
                                        </td>
                                        <td style="border-bottom: 1px solid #E5E5E0; width: 35%;"></td>
                                    </tr>
                                </table>

                                <!-- Option 2: 1-Click Instant Button -->
                                <div style="text-align: center; margin-bottom: 26px; background-color: #FFF5F2; border: 1px solid #FFD2C4; border-radius: 16px; padding: 22px 18px;">
                                    <div style="font-size: 11px; font-weight: 800; color: #FF4F17; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
                                        OPSI 2 · VERIFIKASI OTOMATIS (1-KLIK)
                                    </div>
                                    <a href="{{ $directVerifyUrl }}" 
                                       target="_blank"
                                       style="display: inline-block; background: #FF4F17; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 800; padding: 14px 28px; border-radius: 12px; box-shadow: 0 4px 12px rgba(255, 79, 23, 0.25); letter-spacing: 0.3px;">
                                        🚀 Verifikasi Akun Saya Secara Instan
                                    </a>
                                    <p style="margin: 12px 0 0 0; font-size: 12px; line-height: 1.5; color: #475569;">
                                        Buka email di perangkat yang sama? Klik tombol di atas untuk langsung mengaktifkan akun dan login tanpa perlu mengetik angka.
                                    </p>
                                </div>
                            @endif

                            <!-- Warning / Tips -->
                            <div style="background-color: #fef2f2; border-left: 4px solid #ef4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px;">
                                <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #991b1b;">
                                    <strong>Penting:</strong> Jangan berikan kode OTP ini kepada siapa pun, termasuk pihak yang mengatasnamakan PlanEvent.
                                </p>
                            </div>

                            <p style="margin: 0 0 8px 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Jika Anda tidak merasa melakukan permintaan ini, Anda dapat mengabaikan email ini dengan aman. Akun Anda tetap terlindungi.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding: 24px 36px 36px 36px; border-top: 1px solid #f1f5f9; background-color: #fcfcfd; text-align: center;">
                            <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #64748b;">
                                PlanEvent Indonesia
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8;">
                                Platform Manajemen & Pemesanan Tiket Event Terpercaya · © 2026 PlanEvent
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
