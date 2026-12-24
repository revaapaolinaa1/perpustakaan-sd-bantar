<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Peminjaman — header transaksi peminjaman buku.
 *
 * Tabel: `peminjaman`
 * PK: `id_peminjaman`
 * FK: `id_anggota` → `anggota.id_anggota`
 * FK: `id_petugas` → `users.id`
 */
class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_anggota',
        'id_petugas',
        'tanggal_pinjam',
        'batas_kembali',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'batas_kembali' => 'date',
            'status' => 'string',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Peminjaman dimiliki oleh satu anggota.
     * FK: peminjaman.id_anggota → anggota.id_anggota
     */
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    /**
     * Peminjaman dilayani oleh satu petugas (pengguna).
     * FK: peminjaman.id_petugas → users.id
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_petugas', 'id');
    }

    /**
     * Satu peminjaman memiliki banyak detail (buku yang dipinjam).
     * FK: detail_peminjaman.id_peminjaman → peminjaman.id_peminjaman
     */
    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
}
