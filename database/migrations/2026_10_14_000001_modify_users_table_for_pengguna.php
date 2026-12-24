<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Memperluas tabel users bawaan Laravel agar sesuai ERD tabel pengguna.
     * Kolom yang ditambahkan: username (login), role, status.
     * Kolom name dijadikan nullable karena nama lengkap disimpan di anggota.nama.
     * Kolom email dijadikan nullable karena login menggunakan username.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah username sebagai pengenal unik untuk login
            $table->string('username', 50)->unique()->after('id');

            // Role pengguna: admin, petugas (operator perpustakaan), guru, siswa
            $table->enum('role', ['admin', 'petugas', 'guru', 'siswa'])
                  ->default('siswa')
                  ->after('email');

            // Status akun pengguna
            $table->enum('status', ['aktif', 'nonaktif'])
                  ->default('aktif')
                  ->after('role');
        });

        // Ubah kolom bawaan Laravel secara terpisah menggunakan change()
        // Dipisah agar tidak konflik dengan operasi penambahan kolom di atas
        Schema::table('users', function (Blueprint $table) {
            // Email opsional: login menggunakan username, bukan email
            $table->string('email')->nullable()->change();

            // Name opsional: nama lengkap pengguna ada di anggota.nama
            // Untuk admin/petugas yang tidak terdaftar sebagai anggota,
            // name bisa diisi bebas atau dikosongkan
            $table->string('name')->nullable()->change();
        });
    }

    /**
     * Batalkan perubahan: hapus kolom yang ditambahkan dan kembalikan
     * email serta name ke NOT NULL seperti kondisi awal Laravel.
     */
    public function down(): void
    {
        // Hapus satu per satu agar aman jika salah satu kolom belum ada
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
        });

        // Kembalikan email dan name ke NOT NULL (kondisi default Laravel)
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('name')->nullable(false)->change();
        });
    }
};
