<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pengembalian mencatat pengembalian per-item buku (per detail_peminjaman).
     * Relasi ke id_detail (bukan langsung ke id_peminjaman) memungkinkan
     * pelacakan kondisi dan keterlambatan tiap buku secara individual.
     */
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');

            // FK ke detail_peminjaman — relasi 1:1 (satu detail = satu pengembalian)
            $table->foreignId('id_detail')
                  ->unique()
                  ->constrained('detail_peminjaman', 'id_detail')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // FK ke users (petugas yang menerima pengembalian)
            $table->foreignId('id_petugas')
                  ->constrained('users', 'id')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // Tanggal aktual buku dikembalikan (dibandingkan batas_kembali untuk hitung denda)
            $table->date('tanggal_kembali');

            $table->enum('kondisi_buku', ['baik', 'rusak', 'hilang'])
                  ->default('baik');

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel pengembalian.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
