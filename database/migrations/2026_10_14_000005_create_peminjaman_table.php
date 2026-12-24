<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel peminjaman menyimpan header transaksi peminjaman buku.
     * Detail buku yang dipinjam disimpan di tabel detail_peminjaman.
     * id_petugas merujuk ke users.id dengan role 'admin' atau 'petugas'.
     */
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');

            // FK ke anggota — tidak boleh hapus anggota yang masih punya riwayat pinjam
            $table->foreignId('id_anggota')
                  ->constrained('anggota', 'id_anggota')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // FK ke users (petugas perpustakaan yang melayani)
            // Validasi bahwa user memiliki role 'admin' atau 'petugas' dilakukan di aplikasi
            $table->foreignId('id_petugas')
                  ->constrained('users', 'id')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->date('tanggal_pinjam');

            // Batas waktu pengembalian (default: 7 hari dari tanggal_pinjam, diatur di aplikasi)
            $table->date('batas_kembali');

            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])
                  ->default('dipinjam');

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel peminjaman.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
