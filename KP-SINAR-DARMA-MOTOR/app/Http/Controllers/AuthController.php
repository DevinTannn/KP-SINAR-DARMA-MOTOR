<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pengguna = Pengguna::where('username', $credentials['username'])->first();

        if (!$pengguna || !Hash::check($credentials['password'], $pengguna->password)) {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->onlyInput('username');
        }

        if (!$pengguna->is_active) {
            return back()->withErrors([
                'username' => 'Akun tidak aktif. Hubungi pemilik.',
            ])->onlyInput('username');
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        LogAktivitas::catat(
            'Login',
            'Auth',
            'Pengguna ' . $pengguna->nama_lengkap . ' berhasil login.'
        );

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $pengguna = Auth::user();

        if ($pengguna) {
            LogAktivitas::catat(
                'Logout',
                'Auth',
                'Pengguna ' . $pengguna->nama_lengkap . ' berhasil logout.'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}