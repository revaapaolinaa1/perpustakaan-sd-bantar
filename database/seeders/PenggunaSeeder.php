<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Membuat akun uji untuk masing-masing role (Admin, Petugas, Guru, dan Siswa).
     *
     * Menggunakan updateOrCreate dengan kunci unik `username` agar
     * Seeder aman dijalankan berulang kali tanpa membuat data duplikat.
     */
    public function run(): void
    {
        // ----------------------------------------------------------------
        // 1. Akun Admin
        // ----------------------------------------------------------------
        Pengguna::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@perpustakaan-bantar.sch.id',
                'password' => 'admin123',
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        // ----------------------------------------------------------------
        // 2. Akun Petugas
        // ----------------------------------------------------------------
        Pengguna::updateOrCreate(
            ['username' => 'petugas1'],
            [
                'name' => 'Petugas Perpustakaan',
                'email' => 'petugas@perpustakaan-bantar.sch.id',
                'password' => 'Petugas@1234',
                'role' => 'petugas',
                'status' => 'aktif',
            ]
        );

        // ----------------------------------------------------------------
        // 3. Akun Guru (terhubung ke data Anggota tipe guru)
        // ----------------------------------------------------------------
        $guru = Pengguna::updateOrCreate(
            ['username' => 'guru1'],
            [
                'name' => 'Siti Nurhaliza, S.Pd.',
                'email' => 'guru1@perpustakaan-bantar.sch.id',
                'password' => 'guru123',
                'role' => 'guru',
                'status' => 'aktif',
            ]
        );

        Anggota::updateOrCreate(
            ['nomor_induk' => '198504122010012001'],
            [
                'id_pengguna' => $guru->id,
                'nama' => $guru->name,
                'tipe_anggota' => 'guru',
                'kelas' => null,
                'status' => 'aktif',
            ]
        );

        // ----------------------------------------------------------------
        // 4. Akun Siswa (terhubung ke data Anggota tipe siswa)
        // ----------------------------------------------------------------
        $siswa = Pengguna::updateOrCreate(
            ['username' => 'siswa1'],
            [
                'name' => 'Ahmad Fauzan',
                'email' => 'siswa1@perpustakaan-bantar.sch.id',
                'password' => 'siswa123',
                'role' => 'siswa',
                'status' => 'aktif',
            ]
        );

        Anggota::updateOrCreate(
            ['nomor_induk' => '2026001'],
            [
                'id_pengguna' => $siswa->id,
                'nama' => $siswa->name,
                'tipe_anggota' => 'siswa',
                'kelas' => '5A',
                'status' => 'aktif',
            ]
        );

        $this->command->info('PenggunaSeeder: 4 akun uji (admin, petugas1, guru1, siswa1) berhasil dibuat/diperbarui.');
    }
}
