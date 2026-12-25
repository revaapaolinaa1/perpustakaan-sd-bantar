<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatTransaksiController extends Controller
{
    /**
     * Tampilkan riwayat transaksi peminjaman & pengembalian (read-only).
     * Untuk role Guru dan Siswa, query difilter ketat hanya untuk akun milik user login.
     */
    public function index(Request $request): View
    {
        /** @var Pengguna $user */
        $user = Auth::user();
        $isStaff = in_array($user->role, ['admin', 'petugas'], true);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:dipinjam,terlambat,dikembalikan'],
        ]);

        $search = trim($validated['q'] ?? '');
        $statusDipilih = $validated['status'] ?? null;

        $scopedBase = Peminjaman::query()
            ->when(! $isStaff, function (Builder $query) use ($user) {
                $query->whereHas('anggota', function (Builder $anggotaQuery) use ($user) {
                    $anggotaQuery->where('id_pengguna', $user->id);
                });
            });

        $totalTransaksi = (clone $scopedBase)->count();
        $sedangDipinjam = (clone $scopedBase)->where('status', 'dipinjam')->count();
        $terlambat = (clone $scopedBase)->where(function (Builder $query) {
            $query->where('status', 'terlambat')
                ->orWhere(function (Builder $q) {
                    $q->where('status', 'dipinjam')
                        ->where('batas_kembali', '<', Carbon::today());
                });
        })->count();
        $sudahDikembalikan = (clone $scopedBase)->where('status', 'dikembalikan')->count();

        $riwayatList = (clone $scopedBase)
            ->with(['anggota', 'petugas', 'detailPeminjaman.buku', 'detailPeminjaman.pengembalian.denda'])
            ->when($search !== '', function (Builder $query) use ($search, $isStaff) {
                $cleanId = preg_replace('/[^0-9]/', '', $search);

                $query->where(function (Builder $subQuery) use ($search, $cleanId, $isStaff) {
                    if ($cleanId !== '') {
                        $subQuery->where('id_peminjaman', (int) $cleanId);
                    }

                    $subQuery->orWhereHas('detailPeminjaman.buku', function (Builder $bq) use ($search) {
                        $bq->where('judul', 'like', "%{$search}%")
                            ->orWhere('kode_buku', 'like', "%{$search}%");
                    });

                    if ($isStaff) {
                        $subQuery->orWhereHas('anggota', function (Builder $aq) use ($search) {
                            $aq->where('nama', 'like', "%{$search}%")
                                ->orWhere('nomor_induk', 'like', "%{$search}%");
                        });
                    }
                });
            })
            ->when($statusDipilih, fn (Builder $query) => $query->where('status', $statusDipilih))
            ->orderByDesc('id_peminjaman')
            ->paginate(10)
            ->withQueryString();

        $profilAnggota = $user->anggota()->first();

        return view('riwayat.index', compact(
            'riwayatList',
            'isStaff',
            'profilAnggota',
            'search',
            'statusDipilih',
            'totalTransaksi',
            'sedangDipinjam',
            'terlambat',
            'sudahDikembalikan'
        ));
    }

    /**
     * Tampilkan rincian read-only satu transaksi milik akun sendiri (atau semua untuk Admin/Petugas).
     */
    public function show(Peminjaman $peminjaman): View
    {
        /** @var Pengguna $user */
        $user = Auth::user();
        $isStaff = in_array($user->role, ['admin', 'petugas'], true);

        $peminjaman->load([
            'anggota',
            'petugas',
            'detailPeminjaman.buku.kategori',
            'detailPeminjaman.pengembalian.denda',
        ]);

        if (! $isStaff) {
            $ownerId = $peminjaman->anggota?->id_pengguna;
            if ($ownerId === null || (int) $ownerId !== (int) $user->id) {
                abort(403, 'Akses ditolak: Anda hanya diperbolehkan melihat riwayat transaksi milik akun Anda sendiri.');
            }
        }

        $today = Carbon::today();
        $isOverdue = $peminjaman->status === 'terlambat'
            || ($peminjaman->status === 'dipinjam' && $peminjaman->batas_kembali < $today);
        $hariTerlambat = $isOverdue ? (int) abs($today->diffInDays($peminjaman->batas_kembali)) : 0;

        return view('riwayat.show', compact(
            'peminjaman',
            'isStaff',
            'isOverdue',
            'hariTerlambat'
        ));
    }
}
