<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom abstrak (ringkasan isi buku) pada tabel buku.
     */
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->text('abstrak')->nullable()->after('tahun_terbit');
        });
    }

    /**
     * Hapus kolom abstrak dari tabel buku.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('abstrak');
        });
    }
};
