<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa otorisasi role pengguna (admin, petugas) pada rute backend.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Pastikan akun aktif
        if ($user->status !== 'aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'username' => 'Akun Anda berstatus Nonaktif. Hubungi administrator.',
            ]);
        }

        // Periksa apakah peran pengguna terdaftar dalam roles yang diizinkan
        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki wewenang untuk mengakses modul atau tindakan ini.');
        }

        return $next($request);
    }
}
