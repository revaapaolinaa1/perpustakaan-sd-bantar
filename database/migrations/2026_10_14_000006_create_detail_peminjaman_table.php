<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel detail_peminjaman menyimpan buku-buku yang dipinjam dalam satu transaksi.
     * Satu peminjaman bisa memiliki beberapa buku (one-to-many dengan peminjaman).
     * Tabel ini menjadi acuan tabel pengembalian untuk pelacakan per-buku.
     */
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id('id_detail');

            // FK ke peminjaman — hapus detail jika induk peminjaman dihapus (CASCADE)
            $table->foreignId('id_peminjaman')
                  ->constrained('peminjaman', 'id_peminjaman')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // FK ke buku — tidak boleh hapus buku jika masih ada di detail
            $table->foreignId('id_buku')
                  ->constrained('buku', 'id_buku')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // Jumlah eksemplar buku yang dipinjam dalam satu baris ini
            $table->unsignedTinyInteger('jumlah')->default(1);

            // Status per-item buku dalam transaksi ini
            $table->enum('status_item', ['dipinjam', 'dikembalikan'])
                  ->default('dipinjam');

            // Satu buku tidak boleh muncul dua kali dalam satu transaksi peminjaman
            $table->unique(['id_peminjaman', 'id_buku'], 'uq_peminjaman_buku');

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel detail_peminjaman.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
