<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Membuat akun Admin dan Petugas awal untuk pengujian.
     *
     * Menggunakan updateOrCreate dengan kunci unik `username` agar
     * Seeder aman dijalankan berulang kali tanpa membuat data duplikat.
     *
     * Password di-hash otomatis oleh cast 'hashed' pada model Pengguna.
     * Pastikan password di sini DIGANTI sebelum deployment ke produksi.
     */
    public function run(): void
    {
        // ----------------------------------------------------------------
        // Akun Admin
        // ----------------------------------------------------------------
        Pengguna::updateOrCreate(
            // Kunci pencarian unik
            ['username' => 'admin'],
            // Nilai yang dibuat atau diperbarui
            [
                'name'     => 'Administrator',
                'email'    => 'admin@perpustakaan-bantar.sch.id',
                'password' => 'Admin@1234',   // akan di-hash oleh cast 'hashed'
                'role'     => 'admin',
                'status'   => 'aktif',
            ]
        );

        // ----------------------------------------------------------------
        // Akun Petugas
        // ----------------------------------------------------------------
        Pengguna::updateOrCreate(
            ['username' => 'petugas1'],
            [
                'name'     => 'Petugas Perpustakaan',
                'email'    => 'petugas@perpustakaan-bantar.sch.id',
                'password' => 'Petugas@1234',  // akan di-hash oleh cast 'hashed'
                'role'     => 'petugas',
                'status'   => 'aktif',
            ]
        );

        $this->command->info('PenggunaSeeder: 2 akun (admin, petugas) berhasil dibuat/diperbarui.');
    }
}
