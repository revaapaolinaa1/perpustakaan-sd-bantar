<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Buku — koleksi buku perpustakaan.
 *
 * Tabel: `buku`
 * PK: `id_buku`
 * FK: `id_kategori` → `kategori.id_kategori`
 */
class Buku extends Model
{
    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'id_kategori',
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'abstrak',
        'cover',
        'jumlah_total',
        'jumlah_tersedia',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_buku';
    }

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'jumlah_total' => 'integer',
            'jumlah_tersedia' => 'integer',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Buku dimiliki oleh satu kategori.
     * FK: buku.id_kategori → kategori.id_kategori
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Satu buku bisa muncul di banyak detail peminjaman.
     * FK: detail_peminjaman.id_buku → buku.id_buku
     */
    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_buku', 'id_buku');
    }
}
