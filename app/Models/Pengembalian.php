<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Pengembalian — pencatatan pengembalian per-item buku.
 *
 * Tabel: `pengembalian`
 * PK: `id_pengembalian`
 * FK: `id_detail` → `detail_peminjaman.id_detail` (UNIQUE, relasi 1:1)
 * FK: `id_petugas` → `users.id`
 */
class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $primaryKey = 'id_pengembalian';

    protected $fillable = [
        'id_detail',
        'id_petugas',
        'tanggal_kembali',
        'kondisi_buku',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kembali' => 'date',
            'kondisi_buku' => 'string',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Pengembalian mengacu pada satu detail peminjaman (relasi 1:1 inverse).
     * FK: pengembalian.id_detail → detail_peminjaman.id_detail
     */
    public function detailPeminjaman(): BelongsTo
    {
        return $this->belongsTo(DetailPeminjaman::class, 'id_detail', 'id_detail');
    }

    /**
     * Pengembalian diterima oleh satu petugas (pengguna).
     * FK: pengembalian.id_petugas → users.id
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_petugas', 'id');
    }

    /**
     * Satu pengembalian dapat memiliki satu denda (relasi 1:1).
     * FK: denda.id_pengembalian → pengembalian.id_pengembalian (UNIQUE)
     */
    public function denda(): HasOne
    {
        return $this->hasOne(Denda::class, 'id_pengembalian', 'id_pengembalian');
    }
}
