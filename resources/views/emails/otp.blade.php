<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kode OTP Vibe Crew Indonesia</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #0a0a0a; color: #ffffff; padding: 30px;">
    <div style="max-width: 500px; margin: 0 auto; background-color: #171717; border: 1px solid #262626; border-radius: 16px; padding: 30px; text-align: center;">
        <h2 style="color: #fbbf24; margin-bottom: 10px;">Vibe Crew Indonesia</h2>
        <p style="color: #d4d4d4; font-size: 14px;">Halo, <strong>{{ $userName }}</strong>!</p>
        <p style="color: #a3a3a3; font-size: 13px; line-height: 1.5;">
            Gunakan kode verifikasi OTP di bawah ini untuk mengaktifkan akun Anda. Kode ini berlaku selama <strong>10 menit</strong>.
        </p>
        <div style="margin: 25px 0; padding: 15px; background-color: #0a0a0a; border: 1px dashed #fbbf24; border-radius: 12px; font-size: 28px; font-weight: bold; letter-spacing: 8px; color: #fbbf24;">
            {{ $otp }}
        </div>
        <p style="color: #737373; font-size: 11px;">Jika Anda tidak merasa mendaftar di Vibe Crew Indonesia, abaikan email ini.</p>
    </div>
</body>
</html>