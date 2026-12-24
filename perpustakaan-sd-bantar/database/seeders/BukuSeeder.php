<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Mengisi tabel buku dengan data contoh realistis untuk perpustakaan SD.
     *
     * Menggunakan firstOrCreate dengan kunci unik `kode_buku` agar
     * Seeder aman dijalankan berulang kali tanpa membuat data duplikat.
     *
     * id_kategori diambil secara dinamis berdasarkan nama_kategori
     * untuk menghindari hardcode ID yang bisa berubah.
     */
    public function run(): void
    {
        // Ambil semua kategori yang ada, di-index berdasarkan nama
        $kategori = Kategori::all()->keyBy('nama_kategori');

        // Validasi: KategoriSeeder harus dijalankan lebih dulu
        if ($kategori->isEmpty()) {
            $this->command->error('BukuSeeder: Tabel kategori kosong. Jalankan KategoriSeeder terlebih dahulu.');
            return;
        }

        // ----------------------------------------------------------------
        // Data buku contoh — dikelompokkan per kategori
        // ----------------------------------------------------------------
        $bukuList = [

            // --- Agama ---
            [
                'kode_buku'       => 'AGM-001',
                'nama_kategori'   => 'Agama',
                'judul'           => 'Pendidikan Agama Islam dan Budi Pekerti Kelas 4',
                'penulis'         => 'Faisal Ghozali',
                'penerbit'        => 'Erlangga',
                'tahun_terbit'    => 2021,
                'jumlah_total'    => 5,
                'jumlah_tersedia' => 5,
            ],
            [
                'kode_buku'       => 'AGM-002',
                'nama_kategori'   => 'Agama',
                'judul'           => 'Pendidikan Agama Islam dan Budi Pekerti Kelas 6',
                'penulis'         => 'Achmad Hasim',
                'penerbit'        => 'Kemdikbud',
                'tahun_terbit'    => 2022,
                'jumlah_total'    => 4,
                'jumlah_tersedia' => 4,
            ],

            // --- Bahasa Indonesia ---
            [
                'kode_buku'       => 'BIN-001',
                'nama_kategori'   => 'Bahasa Indonesia',
                'judul'           => 'Bahasa Indonesia Kelas 5 SD',
                'penulis'         => 'Nur Aidah',
                'penerbit'        => 'Gramedia',
                'tahun_terbit'    => 2022,
                'jumlah_total'    => 6,
                'jumlah_tersedia' => 6,
            ],
            [
                'kode_buku'       => 'BIN-002',
                'nama_kategori'   => 'Bahasa Indonesia',
                'judul'           => 'Pandai Berbahasa Indonesia Kelas 3',
                'penulis'         => 'Siti Rahayu',
                'penerbit'        => 'Intan Pariwara',
                'tahun_terbit'    => 2020,
                'jumlah_total'    => 4,
                'jumlah_tersedia' => 4,
            ],

            // --- Cerita Rakyat ---
            [
                'kode_buku'       => 'CRT-001',
                'nama_kategori'   => 'Cerita Rakyat',
                'judul'           => 'Malin Kundang dan Legenda Nusantara',
                'penulis'         => 'Tim Redaksi',
                'penerbit'        => 'Balai Pustaka',
                'tahun_terbit'    => 2019,
                'jumlah_total'    => 3,
                'jumlah_tersedia' => 3,
            ],
            [
                'kode_buku'       => 'CRT-002',
                'nama_kategori'   => 'Cerita Rakyat',
                'judul'           => 'Sangkuriang dan Cerita Rakyat Jawa Barat',
                'penulis'         => 'Dian Rahayu',
                'penerbit'        => 'Erlangga',
                'tahun_terbit'    => 2020,
                'jumlah_total'    => 3,
                'jumlah_tersedia' => 3,
            ],

            // --- Ensiklopedia ---
            [
                'kode_buku'       => 'ENS-001',
                'nama_kategori'   => 'Ensiklopedia',
                'judul'           => 'Ensiklopedia Anak Indonesia Jilid 1',
                'penulis'         => 'Tim Redaksi Gramedia',
                'penerbit'        => 'Gramedia',
                'tahun_terbit'    => 2018,
                'jumlah_total'    => 2,
                'jumlah_tersedia' => 2,
            ],
            [
                'kode_buku'       => 'ENS-002',
                'nama_kategori'   => 'Ensiklopedia',
                'judul'           => 'Ensiklopedia Sains untuk Anak Jilid 2',
                'penulis'         => 'Tim Redaksi Gramedia',
                'penerbit'        => 'Gramedia',
                'tahun_terbit'    => 2019,
                'jumlah_total'    => 2,
                'jumlah_tersedia' => 2,
            ],

            // --- Ilmu Pengetahuan Alam ---
            [
                'kode_buku'       => 'IPA-001',
                'nama_kategori'   => 'Ilmu Pengetahuan Alam',
                'judul'           => 'IPA Terpadu Kelas 4 SD',
                'penulis'         => 'Haryanto',
                'penerbit'        => 'Erlangga',
                'tahun_terbit'    => 2021,
                'jumlah_total'    => 5,
                'jumlah_tersedia' => 5,
            ],
            [
                'kode_buku'       => 'IPA-002',
                'nama_kategori'   => 'Ilmu Pengetahuan Alam',
                'judul'           => 'Sains SD Kelas 6',
                'penulis'         => 'Azmiyawati',
                'penerbit'        => 'Pusat Perbukuan Kemdikbud',
                'tahun_terbit'    => 2022,
                'jumlah_total'    => 4,
                'jumlah_tersedia' => 4,
            ],

            // --- Matematika ---
            [
                'kode_buku'       => 'MTK-001',
                'nama_kategori'   => 'Matematika',
                'judul'           => 'Matematika Kelas 5 SD',
                'penulis'         => 'Tim Penulis Erlangga',
                'penerbit'        => 'Erlangga',
                'tahun_terbit'    => 2022,
                'jumlah_total'    => 6,
                'jumlah_tersedia' => 6,
            ],
            [
                'kode_buku'       => 'MTK-002',
                'nama_kategori'   => 'Matematika',
                'judul'           => 'Asyik Belajar Matematika Kelas 3',
                'penulis'         => 'Burhan Mustaqim',
                'penerbit'        => 'Intan Pariwara',
                'tahun_terbit'    => 2020,
                'jumlah_total'    => 4,
                'jumlah_tersedia' => 4,
            ],

            // --- Novel & Fiksi Anak ---
            [
                'kode_buku'       => 'FIK-001',
                'nama_kategori'   => 'Novel & Fiksi Anak',
                'judul'           => 'Petualangan Budi di Hutan Belantara',
                'penulis'         => 'Andrea Hirata',
                'penerbit'        => 'Bentang Pustaka',
                'tahun_terbit'    => 2021,
                'jumlah_total'    => 3,
                'jumlah_tersedia' => 3,
            ],
            [
                'kode_buku'       => 'FIK-002',
                'nama_kategori'   => 'Novel & Fiksi Anak',
                'judul'           => 'Lima Sekawan: Rahasia Pulau Misterius',
                'penulis'         => 'Enid Blyton (terjemahan)',
                'penerbit'        => 'Gramedia',
                'tahun_terbit'    => 2019,
                'jumlah_total'    => 3,
                'jumlah_tersedia' => 3,
            ],

            // --- Referensi & Kamus ---
            [
                'kode_buku'       => 'REF-001',
                'nama_kategori'   => 'Referensi & Kamus',
                'judul'           => 'Kamus Besar Bahasa Indonesia untuk Pelajar SD',
                'penulis'         => 'Tim Penyusun KBBI',
                'penerbit'        => 'Balai Pustaka',
                'tahun_terbit'    => 2020,
                'jumlah_total'    => 2,
                'jumlah_tersedia' => 2,
            ],
            [
                'kode_buku'       => 'REF-002',
                'nama_kategori'   => 'Referensi & Kamus',
                'judul'           => 'Kamus Bahasa Inggris - Indonesia untuk Anak SD',
                'penulis'         => 'John Echols & Hassan Shadily (adaptasi)',
                'penerbit'        => 'Gramedia',
                'tahun_terbit'    => 2021,
                'jumlah_total'    => 2,
                'jumlah_tersedia' => 2,
            ],
        ];

        $berhasil = 0;
        $dilewati = 0;

        foreach ($bukuList as $data) {
            // Dapatkan id_kategori secara dinamis
            $namaKategori = $data['nama_kategori'];

            if (! isset($kategori[$namaKategori])) {
                $this->command->warn("BukuSeeder: Kategori '{$namaKategori}' tidak ditemukan, buku '{$data['kode_buku']}' dilewati.");
                $dilewati++;
                continue;
            }

            $idKategori = $kategori[$namaKategori]->id_kategori;

            Buku::firstOrCreate(
                // Kunci unik: kode_buku
                ['kode_buku' => $data['kode_buku']],
                // Nilai yang dibuat jika belum ada
                [
                    'id_kategori'     => $idKategori,
                    'judul'           => $data['judul'],
                    'penulis'         => $data['penulis'],
                    'penerbit'        => $data['penerbit'],
                    'tahun_terbit'    => $data['tahun_terbit'],
                    'jumlah_total'    => $data['jumlah_total'],
                    'jumlah_tersedia' => $data['jumlah_tersedia'],
                ]
            );

            $berhasil++;
        }

        $this->command->info("BukuSeeder: {$berhasil} buku berhasil dibuat, {$dilewati} dilewati.");
    }
}
