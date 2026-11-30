<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - Unpamgram</title>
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

    <div class="w-full max-w-[420px] space-y-4">
        <div class="bg-navy-card border border-navy-border rounded-2xl p-6 sm:p-8 shadow-2xl">
            <div class="flex flex-col items-center text-center mb-5">
                <div class="flex items-center gap-2 text-unpam-blue text-xl font-extrabold">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span class="bg-gradient-to-r from-white to-unpam-blue bg-clip-text text-transparent">Unpamgram</span>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">Daftar menggunakan NIM aktif Universitas Pamulang</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-3">
                @csrf

                <!-- NIM -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">NIM Mahasiswa UNPAM</label>
                    <input type="text" name="nim" value="{{ old('nim') }}" inputmode="numeric" required
                           placeholder="Contoh: 231011400123"
                           class="w-full bg-navy-input border border-navy-border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 outline-none focus:border-unpam-blue transition">
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Nama sesuai KTM / SIAKAD"
                           class="w-full bg-navy-input border border-navy-border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 outline-none focus:border-unpam-blue transition">
                </div>

                <!-- Username & Prodi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                               placeholder="username_kamu"
                               class="w-full bg-navy-input border border-navy-border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 outline-none focus:border-unpam-blue transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Program Studi</label>
                        <select name="prodi" required
                                class="w-full bg-navy-input border border-navy-border rounded-xl px-3 py-2.5 text-xs sm:text-sm text-white outline-none focus:border-unpam-blue transition">
                            <option value="" disabled {{ old('prodi') ? '' : 'selected' }}>Pilih Prodi</option>
                            <option value="Teknik Informatika" {{ old('prodi') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                            <option value="Sistem Informasi" {{ old('prodi') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                            <option value="Manajemen" {{ old('prodi') == 'Manajemen' ? 'selected' : '' }}>Manajemen</option>
                            <option value="Akuntansi" {{ old('prodi') == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                            <option value="Ilmu Hukum" {{ old('prodi') == 'Ilmu Hukum' ? 'selected' : '' }}>Ilmu Hukum</option>
                            <option value="Teknik Industri" {{ old('prodi') == 'Teknik Industri' ? 'selected' : '' }}>Teknik Industri</option>
                            <option value="Teknik Elektro" {{ old('prodi') == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                            <option value="Sastra Inggris" {{ old('prodi') == 'Sastra Inggris' ? 'selected' : '' }}>Sastra Inggris</option>
                            <option value="Prodi Lainnya" {{ old('prodi') == 'Prodi Lainnya' ? 'selected' : '' }}>Prodi Lainnya</option>
                        </select>
                    </div>
                </div>

                <!-- Email Aktif -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Email Aktif (Untuk Kode OTP)</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@gmail.com"
                           class="w-full bg-navy-input border border-navy-border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 outline-none focus:border-unpam-blue transition">
                </div>

                <!-- Password & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Password</label>
                        <input type="password" name="password" required
                               placeholder="Min. 6 karakter"
                               class="w-full bg-navy-input border border-navy-border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 outline-none focus:border-unpam-blue transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Ulangi Password</label>
                        <input type="password" name="password_confirmation" required
                               placeholder="Konfirmasi password"
                               class="w-full bg-navy-input border border-navy-border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 outline-none focus:border-unpam-blue transition">
                    </div>
                </div>

                <button type="submit" class="w-full bg-unpam-blue hover:bg-unpam-hover text-white font-semibold text-sm py-3 rounded-xl transition shadow-lg shadow-unpam-blue/20 mt-2">
                    Daftar & Kirim OTP
                </button>
            </form>
        </div>

        <div class="bg-navy-card border border-navy-border rounded-2xl p-4 text-center text-xs text-slate-300">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-unpam-blue font-semibold hover:underline ml-1">Masuk sekarang</a>
        </div>
    </div>

</body>
</html>