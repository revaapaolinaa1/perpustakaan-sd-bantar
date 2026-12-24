<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel kategori menyimpan klasifikasi buku perpustakaan.
     * Contoh: Fiksi, Non-Fiksi, Sains, Agama, Ensiklopedia, dll.
     */
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');

            // Nama kategori harus unik untuk menghindari duplikasi
            $table->string('nama_kategori', 100)->unique();

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel kategori.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
