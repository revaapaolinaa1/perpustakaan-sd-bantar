<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model DetailPeminjaman — baris per-buku dalam transaksi peminjaman.
 *
 * Tabel: `detail_peminjaman`
 * PK: `id_detail`
 * FK: `id_peminjaman` → `peminjaman.id_peminjaman`
 * FK: `id_buku` → `buku.id_buku`
 * Unique: (id_peminjaman, id_buku) — satu buku per transaksi
 */
class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_peminjaman',
        'id_buku',
        'jumlah',
        'status_item',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'status_item' => 'string',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Detail dimiliki oleh satu transaksi peminjaman.
     * FK: detail_peminjaman.id_peminjaman → peminjaman.id_peminjaman
     */
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    /**
     * Detail mengacu pada satu buku.
     * FK: detail_peminjaman.id_buku → buku.id_buku
     */
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    /**
     * Satu detail peminjaman dapat memiliki satu pengembalian (relasi 1:1).
     * FK: pengembalian.id_detail → detail_peminjaman.id_detail (UNIQUE)
     */
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'id_detail', 'id_detail');
    }
}
