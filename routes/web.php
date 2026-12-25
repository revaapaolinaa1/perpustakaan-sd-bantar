
<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RiwayatTransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/katalog/buku', [LandingController::class, 'catalog'])->name('catalog.search');

// Halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.authenticate');
});

// Fitur yang dapat diakses seluruh pengguna aktif (Admin, Petugas, Guru, Siswa)
Route::middleware(['auth', 'role:admin,petugas,guru,siswa'])->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/riwayat-transaksi', [RiwayatTransaksiController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat-transaksi/{peminjaman}', [RiwayatTransaksiController::class, 'show'])->name('riwayat.show');
});

// Seluruh modul dashboard dilindungi otentikasi dan otorisasi role di level server
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Buku: CRUD lengkap via BukuController ──────────────────────────
    Route::resource('books', BukuController::class);
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    // ── Kategori Buku: CRUD lengkap via KategoriController ─────────────
    Route::resource('kategori-buku', KategoriController::class)->names([
        'index' => 'kategori.index',
        'create' => 'kategori.create',
        'store' => 'kategori.store',
        'show' => 'kategori.show',
        'edit' => 'kategori.edit',
        'update' => 'kategori.update',
        'destroy' => 'kategori.destroy',
    ])->parameters(['kategori-buku' => 'kategori']);

    // ── Data Anggota: CRUD lengkap via AnggotaController ───────────────
    Route::resource('anggota', AnggotaController::class)->names([
        'index' => 'anggota.index',
        'create' => 'anggota.create',
        'store' => 'anggota.store',
        'show' => 'anggota.show',
        'edit' => 'anggota.edit',
        'update' => 'anggota.update',
        'destroy' => 'anggota.destroy',
    ])->parameters(['anggota' => 'anggota']);

    // ── Peminjaman: Transaksi via PeminjamanController ────────────────
    Route::resource('peminjaman', PeminjamanController::class)->names([
        'index' => 'peminjaman.index',
        'create' => 'peminjaman.create',
        'store' => 'peminjaman.store',
        'show' => 'peminjaman.show',
        'edit' => 'peminjaman.edit',
        'update' => 'peminjaman.update',
        'destroy' => 'peminjaman.destroy',
    ])->parameters(['peminjaman' => 'peminjaman']);

    // ── Pengembalian: Sirkulasi via PengembalianController ─────────────
    Route::resource('pengembalian', PengembalianController::class)->names([
        'index' => 'pengembalian.index',
        'create' => 'pengembalian.create',
        'store' => 'pengembalian.store',
        'show' => 'pengembalian.show',
        'edit' => 'pengembalian.edit',
        'update' => 'pengembalian.update',
        'destroy' => 'pengembalian.destroy',
    ])->parameters(['pengembalian' => 'pengembalian']);

    // ── Laporan: Rekapitulasi via LaporanController ───────────────────
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

    // ── Pengaturan Akun: Profil Pribadi (Bisa diakses Admin & Petugas) ──
    Route::get('/pengaturan-akun', [AkunController::class, 'index'])->name('akun.pengaturan');
    Route::put('/pengaturan-akun/profil', [AkunController::class, 'updateProfile'])->name('akun.profile.update');
    Route::put('/pengaturan-akun/password', [AkunController::class, 'updatePassword'])->name('akun.password.update');

    // ── Khusus Administrator: Manajemen Pengguna Sistem ──────────────
    Route::middleware('role:admin')->group(function () {
        Route::post('/pengaturan-akun/users', [AkunController::class, 'storeUser'])->name('akun.user.store');
        Route::put('/pengaturan-akun/users/{user}', [AkunController::class, 'updateUser'])->name('akun.user.update');
        Route::delete('/pengaturan-akun/users/{user}', [AkunController::class, 'destroyUser'])->name('akun.user.destroy');
    });
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
