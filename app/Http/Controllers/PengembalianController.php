<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Denda;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    /**
     * Tampilkan riwayat pengembalian buku dengan pencarian, filter kondisi, dan pagination.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q'          => ['nullable', 'string', 'max:100'],
            'kondisi'    => ['nullable', 'string', 'in:baik,rusak,hilang'],
            'tgl_mulai'  => ['nullable', 'date'],
            'tgl_selesai'=> ['nullable', 'date'],
        ]);

        $search       = trim($validated['q'] ?? '');
        $kondisi      = $validated['kondisi'] ?? null;
        $tglMulai     = $validated['tgl_mulai'] ?? null;
        $tglSelesai   = $validated['tgl_selesai'] ?? null;

        $pengembalianList = Pengembalian::query()
            ->with([
                'detailPeminjaman.buku.kategori',
                'detailPeminjaman.peminjaman.anggota',
                'petugas',
                'denda',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('detailPeminjaman.peminjaman.anggota', function ($aq) use ($search) {
                        $aq->where('nama', 'like', "%{$search}%")
                           ->orWhere('nomor_induk', 'like', "%{$search}%");
                    })
                    ->orWhereHas('detailPeminjaman.buku', function ($bq) use ($search) {
                        $bq->where('judul', 'like', "%{$search}%")
                           ->orWhere('kode_buku', 'like', "%{$search}%");
                    });
                });
            })
            ->when($kondisi, fn ($q) => $q->where('kondisi_buku', $kondisi))
            ->when($tglMulai, fn ($q) => $q->whereDate('tanggal_kembali', '>=', $tglMulai))
            ->when($tglSelesai, fn ($q) => $q->whereDate('tanggal_kembali', '<=', $tglSelesai))
            ->orderByDesc('id_pengembalian')
            ->paginate(12)
            ->withQueryString();

        // Statistik pengembalian
        $totalPengembalian = Pengembalian::count();
        $kondisiBaik       = Pengembalian::where('kondisi_buku', 'baik')->count();
        $kondisiRusak      = Pengembalian::where('kondisi_buku', 'rusak')->count();
        $kondisiHilang     = Pengembalian::where('kondisi_buku', 'hilang')->count();
        $totalDenda        = (float) Denda::sum('jumlah_denda');

        return view('pengembalian.index', compact(
            'pengembalianList',
            'search',
            'kondisi',
            'tglMulai',
            'tglSelesai',
            'totalPengembalian',
            'kondisiBaik',
            'kondisiRusak',
            'kondisiHilang',
            'totalDenda'
        ));
    }

    /**
     * Tampilkan formulir pencatatan pengembalian buku.
     */
    public function create(Request $request): View
    {
        $selectedIdPeminjaman = $request->query('id_peminjaman');

        // Cari transaksi peminjaman aktif yang masih memiliki buku belum dikembalikan
        $activeLoans = Peminjaman::with(['anggota', 'detailPeminjaman' => function ($q) {
                $q->where('status_item', 'dipinjam')->with('buku');
            }])
            ->whereHas('detailPeminjaman', function ($q) {
                $q->where('status_item', 'dipinjam');
            })
            ->orderByDesc('id_peminjaman')
            ->get();

        $selectedLoan = null;
        if ($selectedIdPeminjaman) {
            $selectedLoan = Peminjaman::with(['anggota', 'detailPeminjaman' => function ($q) {
                $q->where('status_item', 'dipinjam')->with('buku');
            }])->find($selectedIdPeminjaman);
        }

        $defaultTglKembali = Carbon::today()->format('Y-m-d');

        return view('pengembalian.create', compact(
            'activeLoans',
            'selectedLoan',
            'defaultTglKembali'
        ));
    }

    /**
     * Simpan proses pengembalian buku, perbarui stok secara konsisten,
     * hitung denda keterlambatan, dan cegah pengembalian ganda.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_peminjaman'        => ['required', 'integer', 'exists:peminjaman,id_peminjaman'],
            'tanggal_kembali'      => ['required', 'date'],
            'items'                => ['required', 'array', 'min:1'],
            'items.*.id_detail'    => ['required', 'integer', 'exists:detail_peminjaman,id_detail'],
            'items.*.kondisi_buku' => ['required', 'string', 'in:baik,rusak,hilang'],
            'items.*.denda'        => ['nullable', 'numeric', 'min:0'],
            'items.*.status_bayar' => ['nullable', 'string', 'in:belum,lunas'],
        ], [
            'id_peminjaman.required'        => 'Pilih transaksi peminjaman yang akan dikembalikan.',
            'tanggal_kembali.required'      => 'Tanggal pengembalian wajib diisi.',
            'items.required'                => 'Pilih minimal satu buku untuk diproses pengembaliannya.',
            'items.*.kondisi_buku.required' => 'Kondisi buku saat dikembalikan wajib ditentukan.',
        ]);

        $tglKembali = Carbon::parse($validated['tanggal_kembali']);

        DB::transaction(function () use ($validated, $tglKembali) {
            /** @var Peminjaman $peminjaman */
            $peminjaman = Peminjaman::where('id_peminjaman', $validated['id_peminjaman'])
                ->lockForUpdate()
                ->firstOrFail();

            $batasKembali = Carbon::parse($peminjaman->batas_kembali)->startOfDay();
            $tglKembaliDay = $tglKembali->copy()->startOfDay();
            $hariTerlambat = $tglKembaliDay->gt($batasKembali)
                ? (int) abs($tglKembaliDay->diffInDays($batasKembali))
                : 0;

            foreach ($validated['items'] as $item) {
                /** @var DetailPeminjaman $detail */
                $detail = DetailPeminjaman::where('id_detail', $item['id_detail'])
                    ->where('id_peminjaman', $peminjaman->id_peminjaman)
                    ->lockForUpdate()
                    ->firstOrFail();

                // CEGAH PENGEMBALIAN GANDA
                if ($detail->status_item === 'dikembalikan' || $detail->pengembalian()->exists()) {
                    throw ValidationException::withMessages([
                        'items' => "Buku \"{$detail->buku->judul}\" sudah pernah dikembalikan sebelumnya.",
                    ]);
                }

                // 1. Simpan pencatatan pengembalian
                $pengembalian = Pengembalian::create([
                    'id_detail'       => $detail->id_detail,
                    'id_petugas'      => Auth::id() ?? 1,
                    'tanggal_kembali' => $validated['tanggal_kembali'],
                    'kondisi_buku'    => $item['kondisi_buku'],
                ]);

                // 2. Tentukan denda jika terlambat atau ada nominal denda
                $nominalDenda = isset($item['denda']) && $item['denda'] !== ''
                    ? (float) $item['denda']
                    : ($hariTerlambat * 500 * $detail->jumlah);

                if ($hariTerlambat > 0 || $nominalDenda > 0) {
                    Denda::create([
                        'id_pengembalian' => $pengembalian->id_pengembalian,
                        'hari_terlambat'  => $hariTerlambat,
                        'jumlah_denda'    => $nominalDenda,
                        'status_bayar'    => $item['status_bayar'] ?? ($nominalDenda > 0 ? 'lunas' : 'lunas'),
                    ]);
                }

                // 3. Update status item pada detail_peminjaman
                $detail->update([
                    'status_item' => 'dikembalikan',
                ]);

                // 4. Update stok buku secara konsisten:
                // Jika kondisi 'baik' atau 'rusak', buku fisik kembali ke rak/koleksi -> stok tersedia bertambah
                // Jika kondisi 'hilang', buku fisik hilang -> stok tersedia tidak dikembalikan
                if ($item['kondisi_buku'] !== 'hilang') {
                    $detail->buku()->increment('jumlah_tersedia', $detail->jumlah);
                }
            }

            // 5. Cek apakah seluruh buku dalam transaksi ini sudah dikembalikan
            $sisaBukuDipinjam = $peminjaman->detailPeminjaman()
                ->where('status_item', 'dipinjam')
                ->count();

            if ($sisaBukuDipinjam === 0) {
                $peminjaman->update([
                    'status' => 'dikembalikan',
                ]);
            }
        });

        return redirect()->route('pengembalian.index')->with(
            'success',
            'Pengembalian buku berhasil diproses. Stok buku telah disesuaikan dan data transaksi tersimpan dengan konsisten.'
        );
    }

    /**
     * Tampilkan detail tanda bukti pengembalian.
     */
    public function show(Pengembalian $pengembalian): View
    {
        $pengembalian->load([
            'detailPeminjaman.buku.kategori',
            'detailPeminjaman.peminjaman.anggota',
            'petugas',
            'denda',
        ]);

        return view('pengembalian.show', compact('pengembalian'));
    }
}
