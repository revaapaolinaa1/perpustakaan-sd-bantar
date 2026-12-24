<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Denda — pencatatan denda keterlambatan pengembalian buku.
 *
 * Tabel: `denda`
 * PK: `id_denda`
 * FK: `id_pengembalian` → `pengembalian.id_pengembalian` (UNIQUE, relasi 1:1)
 */
class Denda extends Model
{
    protected $table = 'denda';

    protected $primaryKey = 'id_denda';

    protected $fillable = [
        'id_pengembalian',
        'hari_terlambat',
        'jumlah_denda',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'hari_terlambat' => 'integer',
            'jumlah_denda' => 'decimal:2',
            'status_bayar' => 'string',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Denda mengacu pada satu pengembalian (relasi 1:1 inverse).
     * FK: denda.id_pengembalian → pengembalian.id_pengembalian
     */
    public function pengembalian(): BelongsTo
    {
        return $this->belongsTo(Pengembalian::class, 'id_pengembalian', 'id_pengembalian');
    }
}
