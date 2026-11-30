<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Unpamgram</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        navy: { bg: '#070d19', card: '#0f172a', input: '#111c30', border: '#1e293b' },
                        unpam: { blue: '#008DDA', hover: '#0071b3' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-navy-bg text-slate-50 min-h-screen flex flex-col justify-center items-center px-4 py-8">

    <div class="w-full max-w-[380px] bg-navy-card border border-navy-border rounded-2xl p-6 sm:p-8 shadow-2xl text-center">
        <div class="w-14 h-14 mx-auto rounded-full bg-unpam-blue/15 border border-unpam-blue/30 flex items-center justify-center text-unpam-blue text-2xl mb-4">
            <i class="fa-solid fa-envelope-circle-check"></i>
        </div>

        <h1 class="text-lg font-bold text-white">Masukkan Kode Verifikasi</h1>
        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
            Kami telah mengirimkan 6 digit kode OTP ke email:<br>
            <strong class="text-slate-200">{{ $email }}</strong>
        </p>

        @if(session('success'))
            <div class="mt-4 p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mt-4 p-2.5 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('otp.check') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <input type="text" name="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required autofocus
                   placeholder="000000"
                   class="w-full bg-navy-input border border-navy-border rounded-xl py-3.5 text-center text-2xl font-extrabold tracking-[0.5em] text-white placeholder-slate-600 outline-none focus:border-unpam-blue transition">

            <button type="submit" class="w-full bg-unpam-blue hover:bg-unpam-hover text-white font-semibold text-sm py-3 rounded-xl transition">
                Verifikasi Akun
            </button>
        </form>

        <form action="{{ route('otp.resend') }}" method="POST" class="mt-4">
            @csrf
            <span class="text-xs text-slate-400">Tidak menerima email?</span>
            <button type="submit" class="text-xs text-unpam-blue font-semibold hover:underline ml-1">
                Kirim Ulang OTP
            </button>
        </form>
    </div>

</body>
</html>