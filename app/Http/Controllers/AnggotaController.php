<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    /**
     * Tampilkan daftar anggota perpustakaan dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'tipe'   => ['nullable', 'string', 'in:siswa,guru,staff'],
            'status' => ['nullable', 'string', 'in:aktif,nonaktif'],
        ]);

        $search       = trim($validated['q'] ?? '');
        $tipeDipilih   = $validated['tipe'] ?? null;
        $statusDipilih = $validated['status'] ?? null;

        $anggotaList = Anggota::query()
            ->withCount('peminjaman')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_induk', 'like', "%{$search}%")
                      ->orWhere('nama', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when($tipeDipilih, fn ($q) => $q->where('tipe_anggota', $tipeDipilih))
            ->when($statusDipilih, fn ($q) => $q->where('status', $statusDipilih))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        // Statistik untuk panel ringkasan
        $totalAnggota   = Anggota::count();
        $totalSiswa     = Anggota::where('tipe_anggota', 'siswa')->count();
        $totalGuruStaff = Anggota::whereIn('tipe_anggota', ['guru', 'staff'])->count();
        $totalAktif     = Anggota::where('status', 'aktif')->count();

        return view('anggota.index', compact(
            'anggotaList',
            'search',
            'tipeDipilih',
            'statusDipilih',
            'totalAnggota',
            'totalSiswa',
            'totalGuruStaff',
            'totalAktif'
        ));
    }

    /**
     * Tampilkan form penambahan anggota baru.
     */
    public function create(): View
    {
        return view('anggota.create');
    }

    /**
     * Simpan data anggota baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        // Jika bukan siswa, kolom kelas dikosongkan
        if ($data['tipe_anggota'] !== 'siswa') {
            $data['kelas'] = null;
        }

        Anggota::create($data);

        return redirect()->route('anggota.index')->with('success', 'Anggota perpustakaan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail anggota beserta riwayat transaksi peminjaman.
     */
    public function show(Anggota $anggota): View
    {
        $anggota->load([
            'peminjaman' => function ($q) {
                $q->with(['petugas', 'detailPeminjaman.buku'])->orderByDesc('id_peminjaman');
            },
        ]);

        $totalPinjam    = $anggota->peminjaman->count();
        $sedangDipinjam = $anggota->peminjaman->where('status', 'dipinjam')->count();
        $terlambat      = $anggota->peminjaman->where('status', 'terlambat')->count();
        $selesai        = $anggota->peminjaman->where('status', 'dikembalikan')->count();

        return view('anggota.show', compact(
            'anggota',
            'totalPinjam',
            'sedangDipinjam',
            'terlambat',
            'selesai'
        ));
    }

    /**
     * Tampilkan form edit data anggota.
     */
    public function edit(Anggota $anggota): View
    {
        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Perbarui data anggota perpustakaan.
     */
    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $data = $this->validatedData($request, $anggota);

        if ($data['tipe_anggota'] !== 'siswa') {
            $data['kelas'] = null;
        }

        $anggota->update($data);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Hapus anggota perpustakaan dengan proteksi riwayat transaksi.
     */
    public function destroy(Anggota $anggota): RedirectResponse
    {
        $riwayatCount = $anggota->peminjaman()->count();

        // Lindungi riwayat transaksi anggota
        if ($riwayatCount > 0) {
            return redirect()->route('anggota.index')->with(
                'error',
                "Anggota \"{$anggota->nama}\" (Nomor Induk: {$anggota->nomor_induk}) tidak dapat dihapus karena memiliki {$riwayatCount} riwayat transaksi peminjaman di perpustakaan. Untuk menonaktifkannya, ubah status anggota menjadi 'Nonaktif'."
            );
        }

        $nama = $anggota->nama;
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', "Data anggota \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Validasi input anggota perpustakaan berdasarkan skema database.
     */
    private function validatedData(Request $request, ?Anggota $anggota = null): array
    {
        return $request->validate([
            'nomor_induk' => [
                'required',
                'string',
                'max:20',
                Rule::unique('anggota', 'nomor_induk')->ignore($anggota?->id_anggota, 'id_anggota'),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'tipe_anggota' => ['required', 'string', 'in:siswa,guru,staff'],
            'kelas' => [
                'nullable',
                'string',
                'max:10',
                Rule::requiredIf(fn () => $request->input('tipe_anggota') === 'siswa'),
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'string', 'in:aktif,nonaktif'],
        ], [
            'nomor_induk.required'   => 'Nomor Induk (NIS/NIP) wajib diisi.',
            'nomor_induk.unique'     => 'Nomor Induk sudah terdaftar untuk anggota lain.',
            'nomor_induk.max'        => 'Nomor Induk maksimal 20 karakter.',
            'nama.required'          => 'Nama anggota wajib diisi.',
            'tipe_anggota.required'  => 'Tipe anggota wajib dipilih.',
            'tipe_anggota.in'        => 'Tipe anggota harus berupa Siswa, Guru, atau Staff.',
            'kelas.required_if'      => 'Kelas wajib diisi untuk anggota bertipe Siswa (contoh: 1A, 4B, 6).',
            'status.required'        => 'Status keaktifan anggota wajib dipilih.',
        ]);
    }
}
