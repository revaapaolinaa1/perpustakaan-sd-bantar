<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjadikan kolom users.name nullable.
     *
     * Alasan: Dalam arsitektur aplikasi perpustakaan ini, nama lengkap
     * pengguna disimpan di tabel anggota.nama. Kolom users.name bawaan
     * Laravel tidak digunakan sebagai sumber utama nama pengguna, sehingga
     * wajib nullable agar pembuatan akun (admin, petugas) tidak tergantung
     * pada kolom yang tidak relevan.
     *
     * Atribut kolom yang dipertahankan: VARCHAR(255), karakter set utf8mb4.
     * Hanya atribut nullable yang diubah dari NOT NULL menjadi NULL.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
        });
    }

    /**
     * Kembalikan kolom users.name ke NOT NULL (kondisi awal bawaan Laravel).
     *
     * Sebelum mengubah kembali ke NOT NULL, migration ini memeriksa apakah
     * terdapat baris dengan name = NULL di database. Jika ada, data NULL
     * diisi dengan nilai placeholder agar MySQL tidak menolak perubahan tipe.
     *
     * Nilai placeholder: '[tidak diisi]' — dapat diubah sebelum rollback
     * jika diperlukan nilai yang lebih deskriptif.
     */
    public function down(): void
    {
        // Isi nilai NULL dengan placeholder sebelum mengubah kolom ke NOT NULL.
        // Tanpa langkah ini, MySQL akan menolak ALTER COLUMN jika ada baris NULL.
        $nullCount = DB::table('users')->whereNull('name')->count();

        if ($nullCount > 0) {
            DB::table('users')
                ->whereNull('name')
                ->update(['name' => '[tidak diisi]']);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable(false)->change();
        });
    }
};
