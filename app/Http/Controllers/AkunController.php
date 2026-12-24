<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AkunController extends Controller
{
    /**
     * Tampilkan halaman pengaturan akun pribadi (dan manajemen pengguna jika admin).
     */
    public function index(Request $request): View
    {
        /** @var Pengguna $user */
        $user = Auth::user();

        // Jika admin, sediakan daftar seluruh pengguna sistem
        $usersList = null;
        if ($user->role === 'admin') {
            $usersList = Pengguna::orderBy('role')
                ->orderBy('username')
                ->get();
        }

        return view('akun.index', compact('user', 'usersList'));
    }

    /**
     * Perbarui data profil akun pengguna yang sedang login.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var Pengguna $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
        ]);

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('akun.pengaturan')->with('success', 'Profil akun Anda berhasil diperbarui.');
    }

    /**
     * Ubah kata sandi akun pengguna yang sedang login.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var Pengguna $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min'                     => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'               => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('akun.pengaturan')->with('success', 'Kata sandi berhasil diperbarui.');
    }

    // ===================================================================
    // AKSI MANAJEMEN PENGGUNA (KHUSUS ADMIN)
    // ===================================================================

    /**
     * Tambah akun pengguna baru (Operator / Admin Perpustakaan).
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'name'     => ['nullable', 'string', 'max:255'],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', 'string', 'in:admin,petugas'],
            'status'   => ['required', 'string', 'in:aktif,nonaktif'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'username.required'   => 'Username wajib diisi.',
            'username.unique'     => 'Username tersebut sudah terdaftar.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'password.min'        => 'Password minimal 6 karakter.',
        ]);

        Pengguna::create($validated);

        return redirect()->route('akun.pengaturan')->with('success', "Akun pengguna '{$validated['username']}' berhasil didaftarkan.");
    }

    /**
     * Perbarui data akun pengguna lain oleh Administrator.
     */
    public function updateUser(Request $request, Pengguna $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['nullable', 'string', 'max:255'],
            'email'    => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'     => ['required', 'string', 'in:admin,petugas'],
            'status'   => ['required', 'string', 'in:aktif,nonaktif'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        // Pencegahan bunuh diri akun admin utama
        if ($user->id === Auth::id()) {
            if ($validated['status'] === 'nonaktif' || $validated['role'] !== 'admin') {
                return redirect()->route('akun.pengaturan')->with(
                    'error',
                    'Anda tidak dapat menonaktifkan atau mencabut peran Admin pada akun yang sedang Anda gunakan.'
                );
            }
        }

        $updateData = [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'role'   => $validated['role'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        $user->update($updateData);

        return redirect()->route('akun.pengaturan')->with('success', "Data akun pengguna '{$user->username}' berhasil diperbarui.");
    }

    /**
     * Hapus akun pengguna sistem dengan pengecekan integritas riwayat.
     */
    public function destroyUser(Pengguna $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('akun.pengaturan')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Cek riwayat peminjaman / pengembalian yang dilayani oleh akun ini
        $riwayatPinjam = $user->peminjamanSebagaiPetugas()->count();
        $riwayatKembali = $user->pengembalianSebagaiPetugas()->count();

        if ($riwayatPinjam > 0 || $riwayatKembali > 0) {
            return redirect()->route('akun.pengaturan')->with(
                'error',
                "Akun '{$user->username}' tidak dapat dihapus karena tercatat pernah melayani {$riwayatPinjam} transaksi peminjaman dan {$riwayatKembali} transaksi pengembalian. Silakan ubah status akun menjadi 'Nonaktif'."
            );
        }

        $username = $user->username;
        $user->delete();

        return redirect()->route('akun.pengaturan')->with('success', "Akun '{$username}' berhasil dihapus dari sistem.");
    }
}
