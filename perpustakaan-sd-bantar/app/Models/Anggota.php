<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Anggota — data anggota perpustakaan (siswa, guru, staff).
 *
 * Tabel: `anggota`
 * PK: `id_anggota`
 * FK: `id_pengguna` → `users.id` (nullable)
 */
class Anggota extends Model
{
    protected $table = 'anggota';

    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'id_pengguna',
        'nomor_induk',
        'nama',
        'tipe_anggota',
        'kelas',
        'no_hp',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tipe_anggota' => 'string',
            'status' => 'string',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Anggota dimiliki oleh satu pengguna (opsional, bisa NULL).
     * FK: anggota.id_pengguna → users.id
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id');
    }

    /**
     * Satu anggota bisa memiliki banyak peminjaman.
     * FK: peminjaman.id_anggota → anggota.id_anggota
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_anggota', 'id_anggota');
    }
}
