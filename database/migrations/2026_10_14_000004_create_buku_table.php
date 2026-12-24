<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel buku menyimpan koleksi buku perpustakaan.
     * jumlah_tersedia diperbarui otomatis oleh logika aplikasi
     * saat terjadi peminjaman atau pengembalian.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id('id_buku');

            // FK ke kategori — tidak boleh hapus kategori jika masih ada buku
            $table->foreignId('id_kategori')
                  ->constrained('kategori', 'id_kategori')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // Kode unik buku (kode inventaris / kode rak)
            $table->string('kode_buku', 20)->unique();

            $table->string('judul', 255);
            $table->string('penulis', 255);
            $table->string('penerbit', 255)->nullable();

            // Tipe YEAR: menyimpan tahun dalam format 4 digit (misal: 2023)
            $table->year('tahun_terbit')->nullable();

            // Stok total seluruh eksemplar buku ini
            $table->unsignedSmallInteger('jumlah_total')->default(1);

            // Stok tersedia = jumlah_total dikurangi yang sedang dipinjam
            // Diupdate otomatis oleh aplikasi, tidak boleh < 0
            $table->unsignedSmallInteger('jumlah_tersedia')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel buku.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
