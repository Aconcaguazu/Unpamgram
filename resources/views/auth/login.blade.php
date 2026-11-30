<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Unpamgram</title>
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

    <div class="w-full max-w-[380px] space-y-4">
        <!-- Card Utama -->
        <div class="bg-navy-card border border-navy-border rounded-2xl p-6 sm:p-8 shadow-2xl">
            <div class="flex flex-col items-center text-center mb-6">
                <div class="w-12 h-12 rounded-2xl bg-unpam-blue/15 border border-unpam-blue/30 flex items-center justify-center text-unpam-blue text-2xl mb-3">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h1 class="text-2xl font-extrabold bg-gradient-to-r from-white to-unpam-blue bg-clip-text text-transparent">
                    Unpamgram
                </h1>
                <p class="text-xs text-slate-400 mt-1">Komunitas Internal Mahasiswa Universitas Pamulang</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <input type="text" name="login" value="{{ old('login') }}" required autofocus
                           placeholder="NIM, Username, atau Email"
                           class="w-full bg-navy-input border border-navy-border rounded-xl px-4 py-3 text-xs sm:text-sm text-white placeholder-slate-400 outline-none focus:border-unpam-blue transition">
                </div>

                <div>
                    <input type="password" name="password" required
                           placeholder="Password"
                           class="w-full bg-navy-input border border-navy-border rounded-xl px-4 py-3 text-xs sm:text-sm text-white placeholder-slate-400 outline-none focus:border-unpam-blue transition">
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-navy-input border-navy-border text-unpam-blue focus:ring-0">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-unpam-blue hover:bg-unpam-hover text-white font-semibold text-sm py-3 rounded-xl transition shadow-lg shadow-unpam-blue/20 mt-2">
                    Masuk
                </button>
            </form>
        </div>

        <!-- Card Link Register -->
        <div class="bg-navy-card border border-navy-border rounded-2xl p-4 text-center text-xs text-slate-300">
            Belum punya akun mahasiswa?
            <a href="{{ route('register') }}" class="text-unpam-blue font-semibold hover:underline ml-1">Daftar dengan NIM</a>
        </div>

        <p class="text-center text-[11px] text-slate-500 uppercase tracking-wider pt-2">
            © 2026 UNPAMGRAM • KHUSUS MAHASISWA UNPAM
        </p>
    </div>

</body>
</html>