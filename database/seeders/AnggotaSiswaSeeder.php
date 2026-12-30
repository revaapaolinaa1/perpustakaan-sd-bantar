<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnggotaSiswaSeeder extends Seeder
{
    /**
     * Menambahkan 7 data anggota siswa beserta akun pengguna (role: siswa)
     * tanpa menghapus data anggota yang sudah ada.
     */
    public function run(): void
    {
        $defaultPassword = 'siswa123';

        $siswaList = [
            ['nomor_induk' => '240112101', 'nama' => 'Aditya Pratama', 'kelas' => '6A'],
            ['nomor_induk' => '240112102', 'nama' => 'Aulia Rahma Putri', 'kelas' => '6A'],
            ['nomor_induk' => '240112103', 'nama' => 'Bagas Saputra', 'kelas' => '6B'],
            ['nomor_induk' => '240112104', 'nama' => 'Citra Ayu Lestari', 'kelas' => '6B'],
            ['nomor_induk' => '240112105', 'nama' => 'Dimas Dwi Nugroho', 'kelas' => '5A'],
            ['nomor_induk' => '240112106', 'nama' => 'Kayla Nisa Azzahra', 'kelas' => '5A'],
            ['nomor_induk' => '240112107', 'nama' => 'Muhammad Rizki Fadillah', 'kelas' => '5B'],
        ];

        DB::transaction(function () use ($siswaList, $defaultPassword): void {
            foreach ($siswaList as $siswa) {
                $pengguna = Pengguna::updateOrCreate(
                    ['username' => $siswa['nomor_induk']],
                    [
                        'name' => $siswa['nama'],
                        'email' => null,
                        'password' => $defaultPassword,
                        'role' => 'siswa',
                        'status' => 'aktif',
                    ]
                );

                Anggota::updateOrCreate(
                    ['nomor_induk' => $siswa['nomor_induk']],
                    [
                        'id_pengguna' => $pengguna->id,
                        'nama' => $siswa['nama'],
                        'tipe_anggota' => 'siswa',
                        'kelas' => $siswa['kelas'],
                        'status' => 'aktif',
                    ]
                );
            }
        });

        $this->command->info('AnggotaSiswaSeeder: 7 data anggota siswa dan akun pengguna berhasil dibuat/diperbarui.');
    }
}
