<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    /**
     * Tampilkan katalog & pencarian buku untuk seluruh pengguna terautentikasi (termasuk Guru & Siswa).
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', 'exists:kategori,id_kategori'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        $search = trim($validated['q'] ?? '');
        $kategoriDipilih = isset($validated['kategori']) ? (int) $validated['kategori'] : null;
        $hanyaTersedia = $request->boolean('tersedia');

        $books = Buku::query()
            ->with('kategori')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $subQuery) use ($search) {
                    $subQuery->where('kode_buku', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function (Builder $categoryQuery) use ($search) {
                            $categoryQuery->where('nama_kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->when($kategoriDipilih !== null, fn (Builder $query) => $query->where('id_kategori', $kategoriDipilih))
            ->when($hanyaTersedia, fn (Builder $query) => $query->where('jumlah_tersedia', '>', 0))
            ->orderBy('judul')
            ->paginate(12)
            ->withQueryString();

        $categories = Kategori::withCount('buku')
            ->orderBy('nama_kategori')
            ->get()
            ->filter(fn (Kategori $cat): bool => $cat->buku_count > 0 || $cat->id_kategori === $kategoriDipilih)
            ->values();

        return view('katalog.index', compact(
            'books',
            'categories',
            'search',
            'kategoriDipilih',
            'hanyaTersedia'
        ));
    }
}
