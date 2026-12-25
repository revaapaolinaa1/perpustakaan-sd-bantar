<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom cover (path gambar sampul buku) pada tabel buku.
     */
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('cover', 255)->nullable()->after('abstrak');
        });
    }

    /**
     * Hapus kolom cover dari tabel buku.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('cover');
        });
    }
};
