<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerificationMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->input('login');
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : (is_numeric($loginInput) ? 'nim' : 'username');

        $user = User::where($fieldType, $loginInput)->first();

        if (!$user || !Auth::validate([$fieldType => $loginInput, 'password' => $request->password])) {
            return back()->withErrors(['login' => 'NIM/Username/Email atau password salah.'])->withInput();
        }

        // Jika akun belum verifikasi OTP, kirim ulang OTP dan arahkan ke halaman verifikasi
        if (is_null($user->email_verified_at)) {
            $this->generateAndSendOtp($user);
            session(['otp_email' => $user->email]);
            return redirect()->route('otp.verify')->with('info', 'Akun belum diverifikasi. Kode OTP baru telah dikirim ke email kamu.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nim' => ['required', 'digits_between:10,15', 'unique:users,nim'],
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:30', 'unique:users,username'],
            'prodi' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nim.digits_between' => 'NIM UNPAM harus berupa 10 sampai 15 digit angka.',
            'nim.unique' => 'NIM ini sudah terdaftar di Unpamgram.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, garis bawah (_), atau strip (-).',
        ]);

        $user = User::create([
            'nim' => $validated['nim'],
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'prodi' => $validated['prodi'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
        ]);

        $this->generateAndSendOtp($user);
        session(['otp_email' => $user->email]);

        return redirect()->route('otp.verify')->with('success', 'Kode OTP telah dikirim ke ' . $user->email);
    }

    public function showVerifyOtp()
    {
        if (!session('otp_email')) {
            return redirect()->route('login');
        }
        return view('auth.verify-otp', ['email' => session('otp_email')]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $email = session('otp_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('register')->withErrors(['otp' => 'Sesi registrasi tidak ditemukan.']);
        }

        if ($user->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP tidak sesuai.']);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode.']);
        }

        $user->update([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        session()->forget('otp_email');
        Auth::login($user);

        return redirect()->route('home');
    }

    public function resendOtp()
    {
        $email = session('otp_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login');
        }

        $this->generateAndSendOtp($user);

        return back()->with('success', 'Kode OTP baru telah dikirim ulang ke ' . $user->email);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function generateAndSendOtp(User $user): void
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new OtpVerificationMail($otp, $user->name, $user->nim));
    }
}