<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
            'q' => ['nullable', 'string', 'max:100'],
            'tipe' => ['nullable', 'string', 'in:siswa,guru,staff'],
            'status' => ['nullable', 'string', 'in:aktif,nonaktif'],
        ]);

        $search = trim($validated['q'] ?? '');
        $tipeDipilih = $validated['tipe'] ?? null;
        $statusDipilih = $validated['status'] ?? null;

        $anggotaList = Anggota::query()
            ->with('pengguna')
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
        $totalAnggota = Anggota::count();
        $totalSiswa = Anggota::where('tipe_anggota', 'siswa')->count();
        $totalGuruStaff = Anggota::whereIn('tipe_anggota', ['guru', 'staff'])->count();
        $totalAktif = Anggota::where('status', 'aktif')->count();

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
        $validated = $this->validatedData($request);
        $memberData = $this->extractMemberData($validated);

        $createdAccount = null;

        DB::transaction(function () use ($request, $validated, &$memberData, &$createdAccount) {
            if ($request->boolean('buat_akun')) {
                $createdAccount = $this->createLinkedAccount($memberData, $validated);
                $memberData['id_pengguna'] = $createdAccount->id;
            }

            Anggota::create($memberData);
        });

        $message = $createdAccount
            ? "Anggota perpustakaan berhasil ditambahkan beserta akun login (@{$createdAccount->username})."
            : 'Anggota perpustakaan berhasil ditambahkan.';

        return redirect()->route('anggota.index')->with('success', $message);
    }

    /**
     * Tampilkan detail anggota beserta riwayat transaksi peminjaman.
     */
    public function show(Anggota $anggota): View
    {
        $anggota->load([
            'pengguna',
            'peminjaman' => function ($q) {
                $q->with(['petugas', 'detailPeminjaman.buku'])->orderByDesc('id_peminjaman');
            },
        ]);

        $totalPinjam = $anggota->peminjaman->count();
        $sedangDipinjam = $anggota->peminjaman->where('status', 'dipinjam')->count();
        $terlambat = $anggota->peminjaman->where('status', 'terlambat')->count();
        $selesai = $anggota->peminjaman->where('status', 'dikembalikan')->count();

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
        $anggota->load('pengguna');

        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Perbarui data anggota perpustakaan dan kelola akun login portal (opsional).
     */
    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $anggota->load('pengguna');
        $validated = $this->validatedData($request, $anggota);
        $memberData = $this->extractMemberData($validated);
        $passwordReset = filled($validated['account_password'] ?? null);
        $createdAccount = null;

        DB::transaction(function () use ($request, $anggota, $validated, &$memberData, &$createdAccount) {
            if ($anggota->pengguna !== null) {
                $this->syncLinkedAccount($anggota->pengguna, $memberData, $validated);
            } elseif ($request->boolean('buat_akun')) {
                $createdAccount = $this->createLinkedAccount($memberData, $validated);
                $memberData['id_pengguna'] = $createdAccount->id;
            }

            $anggota->update($memberData);
        });

        $message = 'Data anggota berhasil diperbarui.';
        if ($createdAccount !== null) {
            $message = "Data anggota diperbarui dan akun login (@{$createdAccount->username}) berhasil dibuat.";
        } elseif ($passwordReset && $anggota->pengguna !== null) {
            $message = "Data anggota dan password akun login (@{$anggota->pengguna->username}) berhasil diperbarui.";
        }

        return redirect()->route('anggota.index')->with('success', $message);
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
        $anggota->load('pengguna');

        DB::transaction(function () use ($anggota) {
            $pengguna = $anggota->pengguna;
            $anggota->delete();

            if ($pengguna !== null && in_array($pengguna->role, ['guru', 'siswa'], true)) {
                $pengguna->delete();
            }
        });

        return redirect()->route('anggota.index')->with('success', "Data anggota \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Validasi input anggota perpustakaan beserta akun login portal Guru/Siswa.
     *
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Anggota $anggota = null): array
    {
        $pengguna = $anggota?->pengguna;
        $wantsAccount = $request->boolean('buat_akun');

        $validator = Validator::make($request->all(), [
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
            'buat_akun' => ['nullable', 'boolean'],
            'account_username' => [
                'nullable',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($pengguna?->id),
            ],
            'account_email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna?->id),
            ],
            'account_password' => [
                Rule::requiredIf(fn () => $wantsAccount && $pengguna === null),
                'nullable',
                'string',
                'min:6',
            ],
        ], [
            'nomor_induk.required' => 'Nomor Induk (NIS/NIP) wajib diisi.',
            'nomor_induk.unique' => 'Nomor Induk sudah terdaftar untuk anggota lain.',
            'nomor_induk.max' => 'Nomor Induk maksimal 20 karakter.',
            'nama.required' => 'Nama anggota wajib diisi.',
            'tipe_anggota.required' => 'Tipe anggota wajib dipilih.',
            'tipe_anggota.in' => 'Tipe anggota harus berupa Siswa, Guru, atau Staff.',
            'kelas.required_if' => 'Kelas wajib diisi untuk anggota bertipe Siswa (contoh: 1A, 4B, 6).',
            'status.required' => 'Status keaktifan anggota wajib dipilih.',
            'account_username.alpha_dash' => 'Username akun hanya boleh berisi huruf, angka, strip (-), dan garis bawah (_).',
            'account_username.unique' => 'Username akun sudah digunakan oleh pengguna lain.',
            'account_username.max' => 'Username akun maksimal 50 karakter.',
            'account_email.email' => 'Format email akun tidak valid.',
            'account_email.unique' => 'Email akun sudah digunakan oleh pengguna lain.',
            'account_password.required' => 'Password awal wajib diisi saat membuat akun login portal.',
            'account_password.min' => 'Password akun minimal 6 karakter.',
        ]);

        $validator->after(function ($validator) use ($request, $pengguna, $wantsAccount): void {
            $tipe = (string) $request->input('tipe_anggota', '');

            if ($wantsAccount && $tipe === 'staff') {
                $validator->errors()->add('buat_akun', 'Akun login portal hanya tersedia untuk anggota bertipe Siswa atau Guru.');
            }

            if ($wantsAccount && $pengguna === null && in_array($tipe, ['siswa', 'guru'], true)) {
                $resolvedUsername = $this->resolveUsername(
                    $request->input('account_username'),
                    (string) $request->input('nomor_induk', '')
                );

                if ($resolvedUsername === '' || ! preg_match('/^[A-Za-z0-9_-]+$/', $resolvedUsername)) {
                    $validator->errors()->add('account_username', 'Username akun wajib berupa huruf, angka, strip (-), atau garis bawah (_).');

                    return;
                }

                if (Pengguna::query()->where('username', $resolvedUsername)->exists()) {
                    $validator->errors()->add('account_username', "Username akun '{$resolvedUsername}' sudah terdaftar.");
                }
            }
        });

        return $validator->validate();
    }

    /**
     * Ekstrak kolom biodata tabel anggota dari hasil validasi.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function extractMemberData(array $validated): array
    {
        return [
            'nomor_induk' => $validated['nomor_induk'],
            'nama' => $validated['nama'],
            'tipe_anggota' => $validated['tipe_anggota'],
            'kelas' => $validated['tipe_anggota'] === 'siswa' ? ($validated['kelas'] ?? null) : null,
            'no_hp' => $validated['no_hp'] ?? null,
            'status' => $validated['status'],
        ];
    }

    /**
     * Buat akun Pengguna baru (role guru/siswa) yang tertaut ke data anggota.
     *
     * @param  array<string, mixed>  $memberData
     * @param  array<string, mixed>  $validated
     */
    private function createLinkedAccount(array $memberData, array $validated): Pengguna
    {
        $username = $this->resolveUsername(
            $validated['account_username'] ?? null,
            (string) $memberData['nomor_induk']
        );

        return Pengguna::create([
            'username' => $username,
            'name' => $memberData['nama'],
            'email' => filled($validated['account_email'] ?? null) ? $validated['account_email'] : null,
            'password' => $validated['account_password'],
            'role' => $memberData['tipe_anggota'],
            'status' => $memberData['status'],
        ]);
    }

    /**
     * Sinkronkan data akun Pengguna yang sudah tertaut saat data anggota diperbarui.
     *
     * @param  array<string, mixed>  $memberData
     * @param  array<string, mixed>  $validated
     */
    private function syncLinkedAccount(Pengguna $pengguna, array $memberData, array $validated): void
    {
        $updates = [
            'name' => $memberData['nama'],
            'status' => $memberData['tipe_anggota'] === 'staff' ? 'nonaktif' : $memberData['status'],
        ];

        if (in_array($memberData['tipe_anggota'], ['guru', 'siswa'], true)) {
            $updates['role'] = $memberData['tipe_anggota'];
        }

        if (filled($validated['account_username'] ?? null)) {
            $updates['username'] = trim((string) $validated['account_username']);
        }

        if (array_key_exists('account_email', $validated)) {
            $updates['email'] = filled($validated['account_email']) ? trim((string) $validated['account_email']) : null;
        }

        if (filled($validated['account_password'] ?? null)) {
            $updates['password'] = $validated['account_password'];
        }

        $pengguna->update($updates);
    }

    /**
     * Tentukan username akun dari input eksplisit atau fallback ke Nomor Induk.
     */
    private function resolveUsername(?string $explicitUsername, string $nomorInduk): string
    {
        $trimmed = trim((string) $explicitUsername);

        if ($trimmed !== '') {
            return $trimmed;
        }

        return preg_replace('/\s+/', '', trim($nomorInduk)) ?? '';
    }
}
