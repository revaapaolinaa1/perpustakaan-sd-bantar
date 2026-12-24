<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar kategori buku dengan pencarian, jumlah buku, dan pagination.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['q'] ?? '');

        $categories = Kategori::query()
            ->withCount('buku')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->orderBy('nama_kategori')
            ->paginate(12)
            ->withQueryString();

        // Statistik ringkas untuk widget informasi atas
        $totalKategori = Kategori::count();
        $kategoriTerisi = Kategori::has('buku')->count();
        $totalBukuTerkategori = (int) Buku::whereNotNull('id_kategori')->count();

        return view('kategori.index', compact(
            'categories',
            'search',
            'totalKategori',
            'kategoriTerisi',
            'totalBukuTerkategori'
        ));
    }

    /**
     * Simpan kategori buku baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                'unique:kategori,nama_kategori',
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Kategori dengan nama tersebut sudah ada.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
        ]);

        Kategori::create([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori buku berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit kategori buku (jika dibuka via halaman).
     */
    public function edit(Kategori $kategori): View
    {
        $kategori->loadCount('buku');
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Perbarui data kategori buku.
     */
    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori'),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Kategori dengan nama tersebut sudah digunakan.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()->route('kategori.index')->with('success', 'Nama kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori buku dengan pencegahan penghapusan jika masih terhubung ke data buku.
     */
    public function destroy(Kategori $kategori): RedirectResponse
    {
        $jumlahBuku = $kategori->buku()->count();

        if ($jumlahBuku > 0) {
            return redirect()->route('kategori.index')->with(
                'error',
                "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahBuku} koleksi buku perpustakaan. Pindahkan atau hapus data buku terkait terlebih dahulu."
            );
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
