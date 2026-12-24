
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Models\Buku;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $validated = $request->validate([
        'q' => ['nullable', 'string', 'max:100'],
    ]);
    $search = trim($validated['q'] ?? '');

    $books = Buku::query()
        ->with('kategori')
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('nama_kategori', 'like', "%{$search}%");
                    });
            });
        })
        ->orderBy('judul')
        ->limit(8)
        ->get();

    return view('welcome', compact('books', 'search'));
})->name('home');

// Halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.authenticate');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'nama' => Auth::user()->name
    ]);
})->middleware('auth')->name('dashboard');



// Halaman menu dashboard. Saat ini setiap menu sudah bisa dibuka;
// isi CRUD tiap modul dapat dikembangkan pada tahap berikutnya.
Route::middleware('auth')->group(function () {
    $modules = [
        ['path' => '/buku', 'name' => 'buku.index', 'title' => 'Data Buku', 'description' => 'Kelola koleksi buku perpustakaan sekolah.'],
        ['path' => '/kategori-buku', 'name' => 'kategori.index', 'title' => 'Kategori Buku', 'description' => 'Kelola kategori dan pengelompokan buku.'],
        ['path' => '/anggota', 'name' => 'anggota.index', 'title' => 'Data Anggota', 'description' => 'Kelola data siswa, guru, dan anggota perpustakaan.'],
        ['path' => '/peminjaman', 'name' => 'peminjaman.index', 'title' => 'Peminjaman', 'description' => 'Kelola transaksi peminjaman buku.'],
        ['path' => '/pengembalian', 'name' => 'pengembalian.index', 'title' => 'Pengembalian', 'description' => 'Kelola pengembalian buku dan status transaksi.'],
        ['path' => '/laporan', 'name' => 'laporan.index', 'title' => 'Laporan', 'description' => 'Lihat ringkasan dan laporan aktivitas perpustakaan.'],
        ['path' => '/pengaturan-akun', 'name' => 'akun.pengaturan', 'title' => 'Pengaturan Akun', 'description' => 'Kelola pengaturan akun administrator.'],
    ];

    foreach ($modules as $module) {
        Route::get($module['path'], function () use ($module) {
            return view('module', [
                'title' => $module['title'],
                'description' => $module['description'],
            ]);
        })->name($module['name']);
    }
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');