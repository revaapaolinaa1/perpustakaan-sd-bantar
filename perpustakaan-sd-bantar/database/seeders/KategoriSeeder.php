<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Mengisi tabel kategori dengan klasifikasi buku yang relevan
     * untuk perpustakaan Sekolah Dasar.
     *
     * Menggunakan firstOrCreate dengan kunci unik `nama_kategori` agar
     * Seeder aman dijalankan berulang kali tanpa membuat data duplikat.
     */
    public function run(): void
    {
        $kategoriList = [
            ['nama_kategori' => 'Agama'],
            ['nama_kategori' => 'Bahasa Indonesia'],
            ['nama_kategori' => 'Bahasa Inggris'],
            ['nama_kategori' => 'Cerita Rakyat'],
            ['nama_kategori' => 'Ensiklopedia'],
            ['nama_kategori' => 'Ilmu Pengetahuan Alam'],
            ['nama_kategori' => 'Ilmu Pengetahuan Sosial'],
            ['nama_kategori' => 'Kesenian & Budaya'],
            ['nama_kategori' => 'Matematika'],
            ['nama_kategori' => 'Novel & Fiksi Anak'],
            ['nama_kategori' => 'Olahraga & Kesehatan'],
            ['nama_kategori' => 'Pendidikan Kewarganegaraan'],
            ['nama_kategori' => 'Referensi & Kamus'],
        ];

        foreach ($kategoriList as $data) {
            Kategori::firstOrCreate(
                ['nama_kategori' => $data['nama_kategori']]
            );
        }

        $this->command->info('KategoriSeeder: ' . count($kategoriList) . ' kategori berhasil dibuat/diverifikasi.');
    }
}
