<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', 'exists:kategori,id_kategori'],
        ]);

        $search = trim($validated['q'] ?? '');
        $kategoriDipilih = isset($validated['kategori']) ? (int) $validated['kategori'] : null;

        $books = Buku::query()
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_buku', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('nama_kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->when($kategoriDipilih !== null, fn ($query) => $query->where('id_kategori', $kategoriDipilih))
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'total' => $books->total(),
                'total_label' => "{$books->total()} data buku ditemukan",
                'has_filter' => $search !== '' || $kategoriDipilih !== null,
                'tbody_html' => view('buku._table_rows', compact('books'))->render(),
                'pagination_html' => $books->hasPages() ? $books->links()->toHtml() : '',
            ]);
        }

        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('buku.index', compact('books', 'categories', 'search', 'kategoriDipilih'));
    }

    public function create(): View
    {
        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('buku.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['jumlah_tersedia'] = $data['jumlah_total'];
        unset($data['hapus_cover']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $book): View
    {
        $categories = Kategori::orderBy('nama_kategori')->get();

        return view('buku.edit', [
            'book' => $book,
            'buku' => $book,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Buku $book): RedirectResponse
    {
        $data = $this->validatedData($request, $book);
        $hapusCover = $request->boolean('hapus_cover');
        unset($data['hapus_cover']);

        // Pertahankan jumlah eksemplar yang sedang dipinjam saat total stok diubah.
        $sedangDipinjam = max(0, (int) $book->jumlah_total - (int) $book->jumlah_tersedia);
        if ($data['jumlah_total'] < $sedangDipinjam) {
            return back()->withInput()->withErrors([
                'jumlah_total' => "Jumlah total tidak boleh kurang dari {$sedangDipinjam}, karena ada buku yang sedang dipinjam.",
            ]);
        }

        if ($request->hasFile('cover')) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } elseif ($hapusCover) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = null;
        } else {
            unset($data['cover']);
        }

        $data['jumlah_tersedia'] = $data['jumlah_total'] - $sedangDipinjam;
        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $book): RedirectResponse
    {
        if ($book->detailPeminjaman()->exists()) {
            return redirect()->route('books.index')->with('error', 'Buku tidak dapat dihapus karena sudah tercatat dalam riwayat peminjaman.');
        }

        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'kode_buku' => [
                'required', 'string', 'max:20',
                Rule::unique('buku', 'kode_buku')->ignore($buku?->id_buku, 'id_buku'),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['nullable', 'string', 'max:255'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'abstrak' => ['nullable', 'string', 'max:3000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_cover' => ['nullable', 'boolean'],
            'jumlah_total' => ['required', 'integer', 'min:1', 'max:65535'],
        ], [
            'kode_buku.unique' => 'Kode buku sudah digunakan. Gunakan kode yang berbeda.',
            'id_kategori.exists' => 'Kategori yang dipilih tidak tersedia.',
            'cover.image' => 'File sampul harus berupa gambar.',
            'cover.mimes' => 'Format sampul harus JPG, JPEG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'jumlah_total.min' => 'Jumlah buku minimal 1 eksemplar.',
        ]);
    }
}
