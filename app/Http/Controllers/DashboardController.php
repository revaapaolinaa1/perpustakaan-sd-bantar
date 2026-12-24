<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private const HARI_PANJANG = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private const HARI_PENDEK = [
        1 => 'Sen',
        2 => 'Sel',
        3 => 'Rab',
        4 => 'Kam',
        5 => 'Jum',
        6 => 'Sab',
        7 => 'Min',
    ];

    private const BULAN_PANJANG = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index()
    {
        $pengguna = Auth::user();
        $nowWib = Carbon::now('Asia/Jakarta');

        $tanggalHariIni = sprintf(
            '%s, %02d %s %d',
            self::HARI_PANJANG[$nowWib->dayOfWeekIso],
            $nowWib->day,
            self::BULAN_PANJANG[$nowWib->month],
            $nowWib->year
        );

        // ── Statistik Buku ───────────────────────────────────────────────
        $totalJudulBuku = Buku::count();
        $totalEksemplar = (int) Buku::sum('jumlah_total');
        $totalTersedia = (int) Buku::sum('jumlah_tersedia');

        // ── Statistik Anggota ────────────────────────────────────────────
        $totalAnggotaAktif = Anggota::where('status', 'aktif')->count();

        // Peminjaman yang statusnya masih berjalan (dipinjam / terlambat)
        $peminjamanBerjalan = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();

        // Terlambat: status 'terlambat' ATAU batas_kembali sudah lewat hari ini
        $terlambat = Peminjaman::where('status', 'terlambat')
            ->orWhere(function ($q) {
                $q->where('status', 'dipinjam')->where('batas_kembali', '<', Carbon::today());
            })
            ->count();

        // Pengembalian hari ini
        $pengembalianHariIni = Pengembalian::whereDate('tanggal_kembali', Carbon::today())->count();

        // ── Transaksi Peminjaman & Pengembalian Terbaru (5 terakhir) ─────
        $aktivitasTerbaru = Peminjaman::with(['anggota', 'detailPeminjaman.buku'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id_peminjaman')
            ->limit(5)
            ->get();

        // ── Grafik Peminjaman 7 Hari Terakhir (Label Indonesia) ──────────
        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = $nowWib->copy()->startOfDay()->subDays($i);
            $grafikData[] = [
                'label' => self::HARI_PENDEK[$tgl->dayOfWeekIso],
                'jumlah' => Peminjaman::whereDate('tanggal_pinjam', $tgl)->count(),
            ];
        }

        // ── Buku Paling Banyak Dipinjam (Top 5) ─────────────────────────
        $bukuPopuler = Buku::withCount('detailPeminjaman')
            ->orderByDesc('detail_peminjaman_count')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'pengguna',
            'tanggalHariIni',
            'totalJudulBuku',
            'totalEksemplar',
            'totalTersedia',
            'totalAnggotaAktif',
            'peminjamanBerjalan',
            'terlambat',
            'pengembalianHariIni',
            'aktivitasTerbaru',
            'grafikData',
            'bukuPopuler',
        ));
    }
}
