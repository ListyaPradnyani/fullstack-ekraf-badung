<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->user()) {
            return response()->view('auth.account', ['user' => $request->user()])
                ->header('Cache-Control', 'private, no-store');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ], ['email' => 'Email', 'password' => 'Password']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        $redirect = $request->string('redirect')->toString();
        if ($redirect && str_starts_with($redirect, url('/'))) {
            return redirect()->to($redirect);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ], ['name' => 'Nama', 'email' => 'Email', 'password' => 'Password']);

        $user = User::create($data + ['role' => 'user']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('umkm.create')->with('ok', 'Akun dibuat. Silakan lengkapi data UMKM kamu.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function lookupAccount(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'no_wa' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $email = trim($request->input('email'));
        $rawWa = trim($request->input('no_wa'));
        $cleanWa = preg_replace('/[^0-9+]/', '', $rawWa);
        $normWa = $cleanWa;
        if (str_starts_with($normWa, '0')) {
            $normWa = '+62' . substr($normWa, 1);
        } elseif (str_starts_with($normWa, '8')) {
            $normWa = '+628' . substr($normWa, 1);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withInput()->withErrors(['email' => 'Email tidak ditemukan di sistem.']);
        }

        // Cek apakah nomor WA cocok dengan user atau umkm miliknya
        $match = false;
        if (property_exists($user, 'no_wa') && $user->no_wa) {
            $uWa = preg_replace('/[^0-9+]/', '', $user->no_wa);
            if ($uWa === $cleanWa || $uWa === $normWa) {
                $match = true;
            }
        }
        if (!$match) {
            $umkms = $user->umkms;
            foreach ($umkms as $umkm) {
                if ($umkm->no_wa) {
                    $uWa = preg_replace('/[^0-9+]/', '', $umkm->no_wa);
                    if ($uWa === $cleanWa || $uWa === $normWa || str_contains($uWa, $cleanWa) || str_contains($cleanWa, $uWa)) {
                        $match = true;
                        break;
                    }
                }
            }
        }

        if (!$match) {
            return back()->withInput()->withErrors(['no_wa' => 'Nomor WhatsApp tidak cocok dengan data akun atau UMKM yang terdaftar untuk email ini.']);
        }

        $token = sha1($user->email . '|' . now());
        session(['reset_email' => $user->email, 'reset_token' => $token]);

        return redirect()->route('password.reset.form', ['token' => $token, 'email' => $user->email]);
    }

    public function showResetForm(Request $request)
    {
        $email = $request->query('email');
        $token = $request->query('token');

        if (!$email || !$token || session('reset_email') !== $email || session('reset_token') !== $token) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi verifikasi kadaluarsa atau tidak valid. Silakan ulangi proses.']);
        }

        return view('auth.reset-password', compact('email', 'token'));
    }

    public function resetPasswordStore(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $email = $request->input('email');
        $token = $request->input('token');

        if (session('reset_email') !== $email || session('reset_token') !== $token) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi verifikasi tidak valid.']);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('password.request')->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->forceFill([
            'password' => $request->input('password'),
        ])->save();

        session()->forget(['reset_email', 'reset_token']);

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui! Silakan masuk dengan password baru Anda.');
    }
}
