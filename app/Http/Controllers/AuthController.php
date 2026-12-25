<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login menggunakan username/email dan password untuk seluruh role aktif.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($credentials['username']);
        $remember = $request->boolean('remember');

        $authenticated = Auth::attempt([
            'username' => $identifier,
            'password' => $credentials['password'],
            'status' => 'aktif',
        ], $remember);

        if (! $authenticated && filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $authenticated = Auth::attempt([
                'email' => $identifier,
                'password' => $credentials['password'],
                'status' => 'aktif',
            ], $remember);
        }

        if ($authenticated) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if (in_array($role, ['admin', 'petugas'], true)) {
                return redirect()->route('dashboard');
            }

            if (in_array($role, ['guru', 'siswa'], true)) {
                return redirect()->route('katalog.index');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Role akun belum didukung.',
            ])->onlyInput('username');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah, atau akun tidak aktif.',
        ])->onlyInput('username');
    }

    /**
     * Memproses logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
