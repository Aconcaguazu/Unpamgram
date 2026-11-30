<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Unpamgram</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #070d19; color: #f8fafc; padding: 30px;">
    <div style="max-width: 480px; margin: 0 auto; background-color: #0f172a; border: 1px solid #1e293b; border-radius: 12px; padding: 28px;">
        <h2 style="color: #008DDA; margin-top: 0;">Unpamgram</h2>
        <p style="font-size: 14px; color: #cbd5e1;">Halo <strong>{{ $nama }}</strong> (NIM: {{ $nim }}),</p>
        <p style="font-size: 14px; color: #cbd5e1;">Gunakan kode OTP di bawah ini untuk memverifikasi registrasi akun mahasiswa Universitas Pamulang kamu:</p>
        
        <div style="background-color: #070d19; border: 1px dashed #008DDA; border-radius: 8px; padding: 16px; text-align: center; margin: 24px 0;">
            <span style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #ffffff;">{{ $otp }}</span>
        </div>

        <p style="font-size: 12px; color: #94a3b8;">Kode ini berlaku selama <strong>10 menit</strong>. Jangan bagikan kode ini kepada siapapun.</p>
    </div>
</body>
</html>