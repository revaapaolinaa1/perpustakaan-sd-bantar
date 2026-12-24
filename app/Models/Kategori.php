<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Kategori — klasifikasi buku perpustakaan.
 *
 * Tabel: `kategori`
 * PK: `id_kategori`
 */
class Kategori extends Model
{
    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
    ];

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Satu kategori memiliki banyak buku.
     * FK: buku.id_kategori → kategori.id_kategori
     */
    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class, 'id_kategori', 'id_kategori');
    }
}
