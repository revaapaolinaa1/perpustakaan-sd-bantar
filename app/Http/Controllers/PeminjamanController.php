<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan daftar transaksi peminjaman buku dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        // Otomatis sinkronisasi status keterlambatan untuk peminjaman aktif yang melewati batas tanggal
        Peminjaman::where('status', 'dipinjam')
            ->where('batas_kembali', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:dipinjam,terlambat,dikembalikan'],
        ]);

        $search = trim($validated['q'] ?? '');
        $statusDipilih = $validated['status'] ?? null;

        $peminjamanList = Peminjaman::query()
            ->with(['anggota', 'petugas', 'detailPeminjaman.buku'])
            ->when($search !== '', function ($query) use ($search) {
                // Bersihkan prefix #PMJ- jika dicari berdasarkan ID transaksi
                $cleanId = preg_replace('/[^0-9]/', '', $search);

                $query->where(function ($q) use ($search, $cleanId) {
                    if ($cleanId !== '') {
                        $q->where('id_peminjaman', (int) $cleanId);
                    }
                    $q->orWhereHas('anggota', function ($aq) use ($search) {
                        $aq->where('nama', 'like', "%{$search}%")
                            ->orWhere('nomor_induk', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                    })
                        ->orWhereHas('detailPeminjaman.buku', function ($bq) use ($search) {
                            $bq->where('judul', 'like', "%{$search}%")
                                ->orWhere('kode_buku', 'like', "%{$search}%");
                        });
                });
            })
            ->when($statusDipilih, fn ($q) => $q->where('status', $statusDipilih))
            ->orderByDesc('id_peminjaman')
            ->paginate(10)
            ->withQueryString();

        // Statistik peminjaman untuk widget ringkasan
        $totalTransaksi = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $terlambatKembali = Peminjaman::where('status', 'terlambat')->count();
        $sudahDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

        return view('peminjaman.index', compact(
            'peminjamanList',
            'search',
            'statusDipilih',
            'totalTransaksi',
            'sedangDipinjam',
            'terlambatKembali',
            'sudahDikembalikan'
        ));
    }

    /**
     * Tampilkan form pencatatan peminjaman baru.
     */
    public function create(Request $request): View
    {
        // Anggota aktif yang diizinkan meminjam
        $anggotaList = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        // Seluruh koleksi buku agar petugas juga dapat melihat status "Stok Habis" di pencarian
        $bukuList = Buku::with('kategori')
            ->orderByRaw('CASE WHEN jumlah_tersedia > 0 THEN 0 ELSE 1 END')
            ->orderBy('judul')
            ->get();

        // Pre-select anggota jika dikirim via query string
        $preselectedAnggota = $request->query('id_anggota');

        // Nilai default tanggal pinjam dan jatuh tempo (+7 hari)
        $defaultTglPinjam = Carbon::today()->format('Y-m-d');
        $defaultBatasKembali = Carbon::today()->addDays(7)->format('Y-m-d');

        return view('peminjaman.create', compact(
            'anggotaList',
            'bukuList',
            'preselectedAnggota',
            'defaultTglPinjam',
            'defaultBatasKembali'
        ));
    }

    /**
     * Simpan transaksi peminjaman baru ke database.
     * Menggunakan Database Transaction & Lock for Update untuk memastikan konsistensi stok.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_anggota' => ['required', 'integer', 'exists:anggota,id_anggota'],
            'tanggal_pinjam' => ['required', 'date'],
            'batas_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'buku' => ['required', 'array', 'min:1'],
            'buku.*.id_buku' => ['required', 'integer', 'exists:buku,id_buku', 'distinct'],
            'buku.*.jumlah' => ['required', 'integer', 'min:1', 'max:5'],
        ], [
            'id_anggota.required' => 'Pilih anggota peminjam buku.',
            'id_anggota.exists' => 'Data anggota tidak ditemukan.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'batas_kembali.required' => 'Batas waktu pengembalian wajib diisi.',
            'batas_kembali.after_or_equal' => 'Batas pengembalian tidak boleh sebelum tanggal pinjam.',
            'buku.required' => 'Pilih minimal satu buku untuk dipinjam.',
            'buku.*.id_buku.distinct' => 'Buku yang sama tidak boleh dipilih lebih dari satu kali dalam satu transaksi.',
            'buku.*.jumlah.min' => 'Jumlah buku minimal 1 eksemplar.',
        ]);

        $peminjaman = DB::transaction(function () use ($validated) {
            $anggota = Anggota::findOrFail($validated['id_anggota']);

            if ($anggota->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'id_anggota' => 'Anggota sedang berstatus Nonaktif dan tidak dapat meminjam buku.',
                ]);
            }

            // Validasi ketersediaan stok buku dengan pesimistik locking
            $booksToBorrow = [];
            foreach ($validated['buku'] as $item) {
                $buku = Buku::where('id_buku', $item['id_buku'])->lockForUpdate()->first();
                $qty = (int) $item['jumlah'];

                if (! $buku) {
                    throw ValidationException::withMessages([
                        'buku' => 'Buku yang dipilih tidak ditemukan dalam koleksi perpustakaan.',
                    ]);
                }

                if ($buku->jumlah_tersedia < $qty) {
                    throw ValidationException::withMessages([
                        'buku' => "Stok buku \"{$buku->judul}\" tidak mencukupi. Tersedia: {$buku->jumlah_tersedia} eksemplar, diminta: {$qty} eksemplar.",
                    ]);
                }

                $booksToBorrow[] = [
                    'buku' => $buku,
                    'jumlah' => $qty,
                ];
            }

            // Tentukan status awal transaksi
            $isOverdue = Carbon::parse($validated['batas_kembali'])->startOfDay()->isPast() &&
                         ! Carbon::parse($validated['batas_kembali'])->isToday();
            $status = $isOverdue ? 'terlambat' : 'dipinjam';

            // 1. Simpan Header Transaksi Peminjaman
            $peminjaman = Peminjaman::create([
                'id_anggota' => $anggota->id_anggota,
                'id_petugas' => Auth::id() ?? 1,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'batas_kembali' => $validated['batas_kembali'],
                'status' => $status,
            ]);

            // 2. Simpan Detail Transaksi dan Kurangi Stok Buku
            foreach ($booksToBorrow as $entry) {
                /** @var Buku $bukuModel */
                $bukuModel = $entry['buku'];
                $qty = $entry['jumlah'];

                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id_peminjaman,
                    'id_buku' => $bukuModel->id_buku,
                    'jumlah' => $qty,
                    'status_item' => 'dipinjam',
                ]);

                // Kurangi jumlah stok buku yang tersedia
                $bukuModel->decrement('jumlah_tersedia', $qty);
            }

            return $peminjaman;
        });

        $kode = '#PMJ-'.str_pad($peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT);

        return redirect()->route('peminjaman.show', $peminjaman)
            ->with('success', "Transaksi peminjaman {$kode} berhasil dicatat dan stok buku telah diperbarui.");
    }

    /**
     * Tampilkan detail transaksi peminjaman lengkap.
     */
    public function show(Peminjaman $peminjaman): View
    {
        $peminjaman->load([
            'anggota',
            'petugas',
            'detailPeminjaman.buku.kategori',
            'detailPeminjaman.pengembalian.petugas',
        ]);

        $today = Carbon::today();
        $isOverdue = $peminjaman->status === 'dipinjam' && $peminjaman->batas_kembali < $today;
        $hariTerlambat = $isOverdue ? $today->diffInDays($peminjaman->batas_kembali) : 0;
        $sisaHari = (! $isOverdue && $peminjaman->status === 'dipinjam')
            ? $today->diffInDays($peminjaman->batas_kembali, false)
            : 0;

        return view('peminjaman.show', compact(
            'peminjaman',
            'isOverdue',
            'hariTerlambat',
            'sisaHari'
        ));
    }
}
