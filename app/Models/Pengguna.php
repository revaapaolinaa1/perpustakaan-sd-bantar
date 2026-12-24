<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model Pengguna — representasi ERD tabel pengguna.
 *
 * Tabel fisik di database adalah `users` (bawaan Laravel) yang telah
 * diperluas dengan kolom username, role, dan status. Model ini extends
 * Authenticatable agar kompatibel dengan sistem auth Laravel.
 *
 * Primary key di database: `id` (bukan `id_pengguna`).
 * ERD menyebut `id_pengguna`, namun karena tabel `users` menggunakan
 * konvensi Laravel ($table->id()), PK aktualnya tetap `id`.
 */
class Pengguna extends Authenticatable
{
    use Notifiable;

    /**
     * Tabel database yang digunakan oleh model ini.
     * Merujuk ke tabel `users` bawaan Laravel yang telah dimodifikasi.
     */
    protected $table = 'users';

    /**
     * Primary key tabel. Sesuai migration: $table->id() = kolom `id`.
     */
    protected $primaryKey = 'id';

    /**
     * Kolom yang boleh diisi secara mass assignment.
     * Sesuai migration: create_users_table + modify_users_table_for_pengguna.
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * Kolom yang disembunyikan dari serialisasi (JSON/array).
     * Password dan remember_token tidak boleh terekspos.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe casting untuk atribut.
     * Password otomatis di-hash oleh Laravel via cast 'hashed'.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===================================================================
    // RELASI
    // ===================================================================

    /**
     * Satu pengguna bisa terhubung ke satu atau banyak anggota.
     * FK: anggota.id_pengguna → users.id
     */
    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class, 'id_pengguna', 'id');
    }

    /**
     * Satu pengguna (petugas) bisa melayani banyak peminjaman.
     * FK: peminjaman.id_petugas → users.id
     */
    public function peminjamanSebagaiPetugas(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_petugas', 'id');
    }

    /**
     * Satu pengguna (petugas) bisa menerima banyak pengembalian.
     * FK: pengembalian.id_petugas → users.id
     */
    public function pengembalianSebagaiPetugas(): HasMany
    {
        return $this->hasMany(Pengembalian::class, 'id_petugas', 'id');
    }
}
