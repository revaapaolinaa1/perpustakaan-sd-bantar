<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private const BULAN_PANJANG = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    /**
     * Tampilkan halaman laporan perpustakaan terpadu.
     */
    public function index(Request $request): View
    {
        $tab = $this->resolveValidTab($request->query('tab', 'peminjaman'));

        // Parameter filter tanggal (default: 30 hari terakhir)
        $tglMulai = $request->query('tgl_mulai', Carbon::today('Asia/Jakarta')->subDays(30)->format('Y-m-d'));
        $tglSelesai = $request->query('tgl_selesai', Carbon::today('Asia/Jakarta')->format('Y-m-d'));

        $statusPeminjaman = $request->query('status');
        $kondisiKembali = $request->query('kondisi');
        $idKategori = $request->query('kategori');
        $tipeAnggota = $request->query('tipe');

        $categories = Kategori::orderBy('nama_kategori')->get();

        // Data berdasarkan Tab yang dipilih
        $dataPeminjaman = null;
        $dataPengembalian = null;
        $dataBuku = null;
        $dataAnggota = null;

        // Widget ringkasan dinamis
        $summary = [];

        if ($tab === 'peminjaman') {
            $query = Peminjaman::with(['anggota', 'petugas', 'detailPeminjaman.buku', 'detailPeminjaman.pengembalian'])
                ->when($tglMulai, fn ($q) => $q->whereDate('tanggal_pinjam', '>=', $tglMulai))
                ->when($tglSelesai, fn ($q) => $q->whereDate('tanggal_pinjam', '<=', $tglSelesai))
                ->when($statusPeminjaman, fn ($q) => $q->where('status', $statusPeminjaman))
                ->orderByDesc('id_peminjaman');

            $summary['total'] = (clone $query)->count();
            $summary['dipinjam'] = (clone $query)->where('status', 'dipinjam')->count();
            $summary['terlambat'] = (clone $query)->where('status', 'terlambat')->count();
            $summary['dikembalikan'] = (clone $query)->where('status', 'dikembalikan')->count();

            $dataPeminjaman = $query->paginate(20)->withQueryString();
        } elseif ($tab === 'pengembalian') {
            $query = Pengembalian::with([
                'detailPeminjaman.buku',
                'detailPeminjaman.peminjaman.anggota',
                'petugas',
                'denda',
            ])
                ->when($tglMulai, fn ($q) => $q->whereDate('tanggal_kembali', '>=', $tglMulai))
                ->when($tglSelesai, fn ($q) => $q->whereDate('tanggal_kembali', '<=', $tglSelesai))
                ->when($kondisiKembali, fn ($q) => $q->where('kondisi_buku', $kondisiKembali))
                ->orderByDesc('id_pengembalian');

            $summary['total'] = (clone $query)->count();
            $summary['baik'] = (clone $query)->where('kondisi_buku', 'baik')->count();
            $summary['rusak'] = (clone $query)->where('kondisi_buku', 'rusak')->count();
            $summary['hilang'] = (clone $query)->where('kondisi_buku', 'hilang')->count();
            $summary['denda'] = (clone $query)->join('denda', 'pengembalian.id_pengembalian', '=', 'denda.id_pengembalian')->sum('denda.jumlah_denda');

            $dataPengembalian = $query->paginate(20)->withQueryString();
        } elseif ($tab === 'buku') {
            $query = Buku::with('kategori')
                ->when($idKategori, fn ($q) => $q->where('id_kategori', $idKategori))
                ->orderBy('judul');

            $summary['total_judul'] = (clone $query)->count();
            $summary['total_eksemplar'] = (int) (clone $query)->sum('jumlah_total');
            $summary['total_tersedia'] = (int) (clone $query)->sum('jumlah_tersedia');
            $summary['total_dipinjam'] = max(0, $summary['total_eksemplar'] - $summary['total_tersedia']);

            $dataBuku = $query->paginate(20)->withQueryString();
        } elseif ($tab === 'anggota') {
            $query = Anggota::withCount('peminjaman')
                ->when($tipeAnggota, fn ($q) => $q->where('tipe_anggota', $tipeAnggota))
                ->orderBy('nama');

            $summary['total'] = (clone $query)->count();
            $summary['siswa'] = (clone $query)->where('tipe_anggota', 'siswa')->count();
            $summary['guru_staff'] = (clone $query)->whereIn('tipe_anggota', ['guru', 'staff'])->count();
            $summary['aktif'] = (clone $query)->where('status', 'aktif')->count();

            $dataAnggota = $query->paginate(20)->withQueryString();
        }

        $periodeMulaiId = $this->formatTanggalIndonesia($tglMulai);
        $periodeSelesaiId = $this->formatTanggalIndonesia($tglSelesai);
        $tanggalCetakId = $this->formatTanggalIndonesia(Carbon::now('Asia/Jakarta'));

        return view('laporan.index', compact(
            'tab',
            'tglMulai',
            'tglSelesai',
            'statusPeminjaman',
            'kondisiKembali',
            'idKategori',
            'tipeAnggota',
            'categories',
            'summary',
            'dataPeminjaman',
            'dataPengembalian',
            'dataBuku',
            'dataAnggota',
            'periodeMulaiId',
            'periodeSelesaiId',
            'tanggalCetakId'
        ));
    }

    /**
     * Ekspor data laporan dalam format CSV yang kompatibel dengan Microsoft Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        $tab = $this->resolveValidTab($request->query('tab', 'peminjaman'));
        $tglMulai = $request->query('tgl_mulai');
        $tglSelesai = $request->query('tgl_selesai');
        $statusPeminjaman = $request->query('status');
        $kondisiKembali = $request->query('kondisi');
        $idKategori = $request->query('kategori');
        $tipeAnggota = $request->query('tipe');

        $filename = "laporan_{$tab}_".date('Ymd_His').'.csv';

        return response()->streamDownload(function () use (
            $tab,
            $tglMulai,
            $tglSelesai,
            $statusPeminjaman,
            $kondisiKembali,
            $idKategori,
            $tipeAnggota
        ) {
            $handle = fopen('php://output', 'w');
            // Menulis UTF-8 BOM agar Excel menampilkan aksen dan karakter Indonesia dengan benar
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($tab === 'peminjaman') {
                fputcsv($handle, [
                    'No',
                    'ID Transaksi',
                    'Peminjam',
                    'Nomor Induk',
                    'Kelas',
                    'Buku Dipinjam',
                    'Tgl Pinjam',
                    'Batas Kembali',
                    'Tgl Dikembalikan',
                    'Status',
                    'Petugas',
                ]);

                $records = Peminjaman::with(['anggota', 'petugas', 'detailPeminjaman.buku', 'detailPeminjaman.pengembalian'])
                    ->when($tglMulai, fn ($q) => $q->whereDate('tanggal_pinjam', '>=', $tglMulai))
                    ->when($tglSelesai, fn ($q) => $q->whereDate('tanggal_pinjam', '<=', $tglSelesai))
                    ->when($statusPeminjaman, fn ($q) => $q->where('status', $statusPeminjaman))
                    ->orderBy('id_peminjaman')
                    ->get();

                foreach ($records as $i => $row) {
                    $bukuList = $row->detailPeminjaman
                        ->map(fn ($d) => ($d->buku->judul ?? 'Buku')." ({$d->jumlah} eks)")
                        ->implode(', ');

                    $tglDikembalikan = $this->resolveActualReturnDate($row, 'Y-m-d');

                    fputcsv($handle, [
                        $i + 1,
                        '#PMJ-'.str_pad($row->id_peminjaman, 5, '0', STR_PAD_LEFT),
                        $row->anggota->nama ?? '—',
                        $row->anggota->nomor_induk ?? '—',
                        $row->anggota->kelas ?? '—',
                        $bukuList,
                        $row->tanggal_pinjam->format('Y-m-d'),
                        $row->batas_kembali->format('Y-m-d'),
                        $tglDikembalikan,
                        ucfirst($row->status),
                        $row->petugas->name ?? $row->petugas->username ?? 'Petugas',
                    ]);
                }
            } elseif ($tab === 'pengembalian') {
                fputcsv($handle, ['No', 'ID Kembali', 'ID Pinjam', 'Peminjam', 'Nomor Induk', 'Buku', 'Tgl Kembali', 'Kondisi Buku', 'Denda (Rp)', 'Petugas']);
                $records = Pengembalian::with(['detailPeminjaman.buku', 'detailPeminjaman.peminjaman.anggota', 'petugas', 'denda'])
                    ->when($tglMulai, fn ($q) => $q->whereDate('tanggal_kembali', '>=', $tglMulai))
                    ->when($tglSelesai, fn ($q) => $q->whereDate('tanggal_kembali', '<=', $tglSelesai))
                    ->when($kondisiKembali, fn ($q) => $q->where('kondisi_buku', $kondisiKembali))
                    ->orderBy('id_pengembalian')
                    ->get();

                foreach ($records as $i => $row) {
                    $detail = $row->detailPeminjaman;
                    $pinjam = $detail?->peminjaman;
                    fputcsv($handle, [
                        $i + 1,
                        '#RTN-'.str_pad($row->id_pengembalian, 5, '0', STR_PAD_LEFT),
                        '#PMJ-'.str_pad($pinjam->id_peminjaman ?? 0, 5, '0', STR_PAD_LEFT),
                        $pinjam->anggota->nama ?? '—',
                        $pinjam->anggota->nomor_induk ?? '—',
                        $detail->buku->judul ?? '—',
                        $row->tanggal_kembali->format('Y-m-d'),
                        ucfirst($row->kondisi_buku),
                        $row->denda->jumlah_denda ?? 0,
                        $row->petugas->name ?? $row->petugas->username ?? 'Petugas',
                    ]);
                }
            } elseif ($tab === 'buku') {
                fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Kategori', 'Pengarang', 'Penerbit', 'Tahun', 'Total Eksemplar', 'Sisa Stok Tersedia', 'Sedang Dipinjam']);
                $records = Buku::with('kategori')
                    ->when($idKategori, fn ($q) => $q->where('id_kategori', $idKategori))
                    ->orderBy('judul')
                    ->get();

                foreach ($records as $i => $row) {
                    $dipinjam = max(0, $row->jumlah_total - $row->jumlah_tersedia);
                    fputcsv($handle, [
                        $i + 1,
                        $row->kode_buku,
                        $row->judul,
                        $row->kategori->nama_kategori ?? '—',
                        $row->penulis,
                        $row->penerbit ?? '—',
                        $row->tahun_terbit ?? '—',
                        $row->jumlah_total,
                        $row->jumlah_tersedia,
                        $dipinjam,
                    ]);
                }
            } elseif ($tab === 'anggota') {
                fputcsv($handle, ['No', 'Nomor Induk', 'Nama Lengkap', 'Tipe Anggota', 'Kelas', 'No. HP', 'Status', 'Total Pinjam']);
                $records = Anggota::withCount('peminjaman')
                    ->when($tipeAnggota, fn ($q) => $q->where('tipe_anggota', $tipeAnggota))
                    ->orderBy('nama')
                    ->get();

                foreach ($records as $i => $row) {
                    fputcsv($handle, [
                        $i + 1,
                        $row->nomor_induk,
                        $row->nama,
                        ucfirst($row->tipe_anggota),
                        $row->kelas ?? '—',
                        $row->no_hp ?? '—',
                        ucfirst($row->status),
                        $row->peminjaman_count,
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Pastikan parameter jenis laporan valid.
     */
    private function resolveValidTab(?string $tab): string
    {
        return in_array($tab, ['peminjaman', 'pengembalian', 'buku', 'anggota'], true)
            ? $tab
            : 'peminjaman';
    }

    /**
     * Format tanggal ke Bahasa Indonesia (contoh: 09 Desember 2026).
     */
    private function formatTanggalIndonesia(Carbon|string|null $date): string
    {
        if (! $date) {
            return '—';
        }

        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);

        return sprintf('%02d %s %d', $carbon->day, self::BULAN_PANJANG[$carbon->month], $carbon->year);
    }

    /**
     * Ambil tanggal pengembalian aktual dari detail transaksi peminjaman.
     */
    private function resolveActualReturnDate(Peminjaman $peminjaman, string $format = 'd/m/Y'): string
    {
        $returnDates = $peminjaman->detailPeminjaman
            ->map(fn ($detail) => $detail->pengembalian?->tanggal_kembali)
            ->filter()
            ->sortDesc();

        if ($returnDates->isEmpty()) {
            return '—';
        }

        $latest = $returnDates->first();
        $formatted = $latest instanceof Carbon ? $latest->format($format) : Carbon::parse($latest)->format($format);

        if ($peminjaman->status !== 'dikembalikan') {
            return $formatted.' (Sebagian)';
        }

        return $formatted;
    }
}
