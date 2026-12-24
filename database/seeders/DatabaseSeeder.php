<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh Seeder aplikasi perpustakaan.
     *
     * Urutan pemanggilan penting karena ada dependency FK:
     * 1. PenggunaSeeder  — tidak bergantung tabel lain
     * 2. KategoriSeeder  — tidak bergantung tabel lain
     * 3. BukuSeeder      — bergantung pada kategori.id_kategori
     */
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,
            KategoriSeeder::class,
            BukuSeeder::class,
        ]);
    }
}
