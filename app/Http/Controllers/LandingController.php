<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Jam operasional perpustakaan berdasarkan hari (1 = Senin .. 7 = Minggu).
     *
     * @var array<int, array{open: string, close: string, label: string, piket: string}>
     */
    private const JADWAL_LAYANAN = [
        1 => ['open' => '07:30', 'close' => '13:30', 'label' => '07.30 – 13.30 WIB', 'piket' => 'Kunjungan Kelas 1 & 2'],
        2 => ['open' => '07:30', 'close' => '13:30', 'label' => '07.30 – 13.30 WIB', 'piket' => 'Kunjungan Kelas 3 & 4'],
        3 => ['open' => '07:30', 'close' => '13:30', 'label' => '07.30 – 13.30 WIB', 'piket' => 'Kunjungan Kelas 5 & 6'],
        4 => ['open' => '07:30', 'close' => '13:30', 'label' => '07.30 – 13.30 WIB', 'piket' => 'Pojok Baca & Kliping Siswa'],
        5 => ['open' => '07:30', 'close' => '11:00', 'label' => '07.30 – 11.00 WIB', 'piket' => 'Jumat Literasi Bersama'],
    ];

    /**
     * Tampilkan halaman depan perpustakaan (portal publik sebelum login).
     */
    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);
        $books = $this->buildBookQuery(
            $filters['search'],
            $filters['kategori'],
            $filters['tersedia_saja']
        )->get();

        $formattedBooks = $books->map(fn (Buku $book): array => $this->formatBookData($book));

        $totalJudulBuku = Buku::count();
        $totalEksemplar = (int) Buku::sum('jumlah_total');
        $totalTersedia = (int) Buku::sum('jumlah_tersedia');
        $totalKategori = Kategori::count();

        $dipinjamAktif = (int) DetailPeminjaman::where('status_item', 'dipinjam')->sum('jumlah');
        $bukuSedangDipinjam = max($dipinjamAktif, max(0, $totalEksemplar - $totalTersedia));

        $allCategories = Kategori::withCount('buku')->orderBy('nama_kategori')->get();
        $activeCategories = $allCategories->filter(
            fn (Kategori $category): bool => $category->buku_count > 0 || (string) $category->id_kategori === $filters['kategori']
        )->values();

        $featuredBook = $this->resolveFeaturedBook($books, $filters['search'], $filters['kategori']);
        $libraryStatus = $this->resolveLibraryStatus();

        return view('welcome', [
            'books' => $formattedBooks,
            'search' => $filters['search'],
            'selectedCategory' => $filters['kategori'],
            'onlyAvailable' => $filters['tersedia_saja'],
            'totalJudulBuku' => $totalJudulBuku,
            'totalEksemplar' => $totalEksemplar,
            'totalKategori' => $totalKategori,
            'bukuSedangDipinjam' => $bukuSedangDipinjam,
            'allCategories' => $allCategories,
            'activeCategories' => $activeCategories,
            'featuredBook' => $featuredBook,
            'libraryStatus' => $libraryStatus,
        ]);
    }

    /**
     * Endpoint JSON untuk pencarian dan filter katalog buku secara real-time (AJAX / Fetch API).
     */
    public function catalog(Request $request): JsonResponse
    {
        $filters = $this->validateFilters($request);

        $books = $this->buildBookQuery(
            $filters['search'],
            $filters['kategori'],
            $filters['tersedia_saja']
        )->get();

        $kategoriNama = null;
        if ($filters['kategori'] !== '') {
            if (is_numeric($filters['kategori'])) {
                $kategoriNama = Kategori::where('id_kategori', (int) $filters['kategori'])->value('nama_kategori');
            } else {
                $kategoriNama = $filters['kategori'];
            }
        }

        return response()->json([
            'books' => $books->map(fn (Buku $book): array => $this->formatBookData($book))->values(),
            'meta' => [
                'total_filtered' => $books->count(),
                'total_all' => Buku::count(),
                'search' => $filters['search'],
                'kategori' => $filters['kategori'],
                'kategori_nama' => $kategoriNama,
                'tersedia_saja' => $filters['tersedia_saja'],
            ],
        ]);
    }

    /**
     * Validasi parameter filter pencarian dan kategori.
     *
     * @return array{search: string, kategori: string, tersedia_saja: bool}
     */
    private function validateFilters(Request $request): array
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        return [
            'search' => trim($validated['q'] ?? ''),
            'kategori' => trim($validated['kategori'] ?? ''),
            'tersedia_saja' => $request->boolean('tersedia'),
        ];
    }

    /**
     * Bangun query koleksi buku berdasarkan pencarian, kategori, dan ketersediaan.
     */
    private function buildBookQuery(string $search, string $selectedCategory, bool $onlyAvailable): Builder
    {
        $query = Buku::query()->with('kategori');

        if ($search !== '') {
            $query->where(function (Builder $subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%")
                    ->orWhere('kode_buku', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function (Builder $categoryQuery) use ($search) {
                        $categoryQuery->where('nama_kategori', 'like', "%{$search}%");
                    });
            });
        }

        if ($selectedCategory !== '') {
            $query->where(function (Builder $subQuery) use ($selectedCategory) {
                if (is_numeric($selectedCategory)) {
                    $subQuery->where('id_kategori', (int) $selectedCategory);
                } else {
                    $subQuery->whereHas('kategori', function (Builder $catQuery) use ($selectedCategory) {
                        $catQuery->where('nama_kategori', $selectedCategory);
                    });
                }
            });
        }

        if ($onlyAvailable) {
            $query->where('jumlah_tersedia', '>', 0);
        }

        return $query->orderBy('judul');
    }

    /**
     * Pilih buku unggulan minggu ini secara dinamis tanpa membocorkan hasil di luar filter aktif.
     *
     * @return array<string, mixed>|null
     */
    private function resolveFeaturedBook(Collection $filteredBooks, string $search, string $selectedCategory): ?array
    {
        if ($search !== '' || $selectedCategory !== '') {
            $book = $filteredBooks->first();

            return $book ? $this->formatBookData($book) : null;
        }

        $book = Buku::query()
            ->with('kategori')
            ->withCount('detailPeminjaman')
            ->orderByDesc('detail_peminjaman_count')
            ->orderByDesc('jumlah_tersedia')
            ->orderBy('id_buku')
            ->first();

        return $book ? $this->formatBookData($book) : null;
    }

    /**
     * Format entitas Buku menjadi payload seragam untuk Blade dan JSON API.
     *
     * @return array<string, mixed>
     */
    private function formatBookData(Buku $book): array
    {
        $kategoriNama = $book->kategori?->nama_kategori ?? 'Umum';
        $total = (int) $book->jumlah_total;
        $tersedia = (int) $book->jumlah_tersedia;
        $dipinjam = max(0, $total - $tersedia);
        $lokasiRak = $this->resolveShelfLocation($book->kode_buku, $kategoriNama);
        $abstrak = filled($book->abstrak) ? trim((string) $book->abstrak) : 'Abstrak belum tersedia.';

        return [
            'id_buku' => $book->id_buku,
            'kode_buku' => $book->kode_buku,
            'lokasi_rak' => $lokasiRak,
            'judul' => $book->judul,
            'penulis' => $book->penulis,
            'penerbit' => $book->penerbit ?? 'Penerbit Sekolah',
            'tahun_terbit' => $book->tahun_terbit ? (string) $book->tahun_terbit : '—',
            'id_kategori' => $book->id_kategori,
            'kategori' => $kategoriNama,
            'jumlah_total' => $total,
            'jumlah_tersedia' => $tersedia,
            'jumlah_dipinjam' => $dipinjam,
            'tersedia' => $tersedia > 0,
            'status_badge' => $tersedia > 0 ? "Tersedia ({$tersedia} Eksemplar)" : 'Sedang Dipinjam',
            'status_peminjaman' => $this->formatBorrowStatus($tersedia, $total, $dipinjam),
            'abstrak' => $abstrak,
            'sinopsis' => $abstrak,
            'cover_tone' => $this->resolveCoverTone($kategoriNama),
            'cover_icon' => $this->resolveCoverIconKey($kategoriNama),
            'cover_url' => $this->resolveCoverUrl($book),
        ];
    }

    /**
     * Ambil URL gambar sampul jika kolom `cover` atau `gambar` tersedia dan filenya ada.
     */
    private function resolveCoverUrl(Buku $book): ?string
    {
        $rawCover = $book->getAttribute('cover') ?? $book->getAttribute('gambar');
        if (! is_string($rawCover) || trim($rawCover) === '') {
            return null;
        }

        $path = trim($rawCover);
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanRelative = ltrim($path, '/');
        if (file_exists(public_path($cleanRelative))) {
            return asset($cleanRelative);
        }

        if (file_exists(public_path('storage/'.$cleanRelative)) || Storage::disk('public')->exists($cleanRelative)) {
            return asset('storage/'.$cleanRelative);
        }

        return null;
    }

    /**
     * Tentukan kunci ikon kategori untuk desain sampul buku minimalis.
     */
    private function resolveCoverIconKey(string $kategoriNama): string
    {
        $lower = strtolower($kategoriNama);

        if (str_contains($lower, 'agama')) {
            return 'religion';
        }
        if (str_contains($lower, 'bahasa')) {
            return 'language';
        }
        if (str_contains($lower, 'cerita') || str_contains($lower, 'novel') || str_contains($lower, 'fiksi')) {
            return 'story';
        }
        if (str_contains($lower, 'ensiklopedia') || str_contains($lower, 'kamus') || str_contains($lower, 'referensi')) {
            return 'globe';
        }
        if (str_contains($lower, 'alam') || str_contains($lower, 'ipa')) {
            return 'science';
        }
        if (str_contains($lower, 'matematika')) {
            return 'math';
        }
        if (str_contains($lower, 'seni')) {
            return 'art';
        }
        if (str_contains($lower, 'olahraga')) {
            return 'sport';
        }

        return 'book';
    }

    /**
     * Tentukan lokasi rak berdasarkan prefix kode buku dan nama kategori.
     */
    private function resolveShelfLocation(string $kodeBuku, string $kategoriNama): string
    {
        $prefix = strtoupper(strtok($kodeBuku, '-') ?: substr($kodeBuku, 0, 3));

        $rakMap = [
            'AGM' => 'Rak A1 · Sudut Budi Pekerti',
            'BIN' => 'Rak B1 · Zona Bahasa & Literasi',
            'BIG' => 'Rak B2 · Bahasa Asing',
            'CRT' => 'Rak C1 · Pojok Cerita Rakyat',
            'FIK' => 'Rak C2 · Pojok Fiksi & Novel Anak',
            'ENS' => 'Rak D1 · Zona Ensiklopedia',
            'REF' => 'Rak D2 · Referensi & Kamus',
            'IPA' => 'Rak E1 · Zona Sains & Alam',
            'MTK' => 'Rak E2 · Zona Matematika',
            'IPS' => 'Rak F1 · Pengetahuan Sosial',
            'PKN' => 'Rak F2 · Kewarganegaraan',
            'SEN' => 'Rak G1 · Kesenian & Budaya',
            'OLG' => 'Rak G2 · Olahraga & Kesehatan',
        ];

        return $rakMap[$prefix] ?? "Rak Koleksi · {$kategoriNama}";
    }

    /**
     * Tentukan palet warna sampul organik berdasarkan kategori buku.
     */
    private function resolveCoverTone(string $kategoriNama): string
    {
        $lower = strtolower($kategoriNama);

        if (str_contains($lower, 'cerita') || str_contains($lower, 'novel') || str_contains($lower, 'fiksi')) {
            return 'terracotta';
        }
        if (str_contains($lower, 'alam') || str_contains($lower, 'ipa') || str_contains($lower, 'olahraga')) {
            return 'forest';
        }
        if (str_contains($lower, 'ensiklopedia') || str_contains($lower, 'kamus') || str_contains($lower, 'agama')) {
            return 'ochre';
        }
        if (str_contains($lower, 'seni') || str_contains($lower, 'bahasa')) {
            return 'sage';
        }

        return 'navy';
    }

    /**
     * Susun ringkasan status peminjaman untuk modal detail buku.
     */
    private function formatBorrowStatus(int $tersedia, int $total, int $dipinjam): string
    {
        if ($tersedia <= 0) {
            return "Seluruh {$total} eksemplar sedang dipinjam";
        }

        if ($dipinjam > 0) {
            return "Tersedia {$tersedia} dari {$total} eksemplar ({$dipinjam} sedang dipinjam)";
        }

        return "Tersedia {$tersedia} eksemplar di rak";
    }

    /**
     * Buat sinopsis singkat yang informatif dan ramah anak berdasarkan metadata buku.
     */
    private function buildShortSynopsis(
        string $judul,
        string $penulis,
        string $kategori,
        ?string $penerbit,
        mixed $tahunTerbit
    ): string {
        $penerbitText = $penerbit ? " terbitan {$penerbit}" : '';
        $tahunText = $tahunTerbit ? " ({$tahunTerbit})" : '';
        $lower = strtolower($kategori);

        if (str_contains($lower, 'cerita') || str_contains($lower, 'novel') || str_contains($lower, 'fiksi')) {
            return "Kisah bacaan pilihan dalam kategori {$kategori} yang ditulis oleh {$penulis}{$penerbitText}{$tahunText}. Buku \"{$judul}\" mengajak siswa berimajinasi sekaligus memetik pesan moral yang baik untuk keseharian.";
        }

        if (str_contains($lower, 'ensiklopedia') || str_contains($lower, 'kamus') || str_contains($lower, 'referensi')) {
            return "Buku rujukan kategori {$kategori} karya {$penulis}{$penerbitText}{$tahunText}. Dirancang dengan bahasa yang mudah dipahami siswa SD untuk membantu mencari istilah, fakta menarik, dan wawasan baru.";
        }

        return "Koleksi bacaan kategori {$kategori} berjudul \"{$judul}\" karya {$penulis}{$penerbitText}{$tahunText}. Bermanfaat sebagai pendamping belajar di kelas maupun bahan bacaan mandiri di pojok literasi SD Negeri 1 Bantar.";
    }

    /**
     * Hitung status buka/tutup perpustakaan dan jadwal kunjungan kelas hari ini (WIB).
     *
     * @return array<string, mixed>
     */
    private function resolveLibraryStatus(): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $dayOfWeek = $now->dayOfWeekIso; // 1 = Senin .. 7 = Minggu
        $hariNama = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ][$dayOfWeek];

        $schedule = self::JADWAL_LAYANAN[$dayOfWeek] ?? null;

        if ($schedule === null) {
            return [
                'is_open' => false,
                'status_text' => 'Tutup (Akhir Pekan)',
                'hari' => $hariNama,
                'jam_sekarang' => $now->format('H.i').' WIB',
                'jam_hari_ini' => 'Libur Sekolah',
                'piket_hari_ini' => 'Layanan kembali buka hari Senin pukul 07.30 WIB',
            ];
        }

        $openTime = $now->copy()->setTimeFromTimeString($schedule['open']);
        $closeTime = $now->copy()->setTimeFromTimeString($schedule['close']);
        $isOpen = $now->betweenIncluded($openTime, $closeTime);

        if ($isOpen) {
            $statusText = 'Buka Sekarang';
        } elseif ($now->lt($openTime)) {
            $statusText = 'Belum Buka';
        } else {
            $statusText = 'Sudah Tutup';
        }

        return [
            'is_open' => $isOpen,
            'status_text' => $statusText,
            'hari' => $hariNama,
            'jam_sekarang' => $now->format('H.i').' WIB',
            'jam_hari_ini' => $schedule['label'],
            'piket_hari_ini' => $schedule['piket'],
        ];
    }
}
