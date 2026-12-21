<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pengguna = Pengguna::where(
            'username',
            $credentials['username']
        )->first();

        if (
            !$pengguna ||
            !Hash::check($credentials['password'], $pengguna->password)
        ) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        if (!$pengguna->is_active) {
            return back()
                ->withErrors([
                    'username' => 'Akun tidak aktif. Hubungi pemilik.',
                ])
                ->onlyInput('username');
        }

        Auth::login($pengguna);

        $request->session()->regenerate();

        LogAktivitas::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'aktivitas' => 'Login',
            'modul' => 'Auth',
            'deskripsi' => 'Pengguna ' . $pengguna->nama_lengkap . ' berhasil login.',
            'created_at' => now(),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        $pengguna = Auth::user();

        if ($pengguna) {
            LogAktivitas::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'aktivitas' => 'Logout',
                'modul' => 'Auth',
                'deskripsi' => 'Pengguna ' . $pengguna->nama_lengkap . ' berhasil logout.',
                'created_at' => now(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}