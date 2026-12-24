<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel denda mencatat denda keterlambatan pengembalian buku.
     * Relasi 1:1 dengan pengembalian — satu pengembalian menghasilkan satu record denda.
     * Tarif denda per hari dikonfigurasi di level aplikasi (.env / config).
     */
    public function up(): void
    {
        Schema::create('denda', function (Blueprint $table) {
            $table->id('id_denda');

            // FK ke pengembalian — relasi 1:1
            $table->foreignId('id_pengembalian')
                  ->unique()
                  ->constrained('pengembalian', 'id_pengembalian')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // Selisih antara tanggal_kembali aktual dan batas_kembali
            $table->smallInteger('hari_terlambat')->unsigned()->default(0);

            // Total denda = hari_terlambat × tarif_per_hari (tarif dari config/env)
            $table->decimal('jumlah_denda', 10, 2)->default(0.00);

            $table->enum('status_bayar', ['belum', 'lunas'])->default('belum');

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel denda.
     */
    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};
