<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel anggota menyimpan data anggota perpustakaan (siswa, guru, staff).
     * Anggota bisa punya atau tidak punya akun login (id_pengguna nullable).
     */
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id('id_anggota');

            // FK ke users.id — nullable karena anggota belum tentu punya akun login
            $table->foreignId('id_pengguna')
                  ->nullable()
                  ->constrained('users', 'id')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            // Nomor induk: NIS untuk siswa, NIP untuk guru/staff
            $table->string('nomor_induk', 20)->unique();

            $table->string('nama', 255);

            $table->enum('tipe_anggota', ['siswa', 'guru', 'staff']);

            // Diisi jika tipe_anggota = 'siswa', contoh: 6A, 4B
            $table->string('kelas', 10)->nullable();

            $table->string('no_hp', 20)->nullable();

            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel anggota.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
