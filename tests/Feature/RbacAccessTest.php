<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Pengguna;
use Carbon\Carbon;
use Database\Seeders\PenggunaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAccessTest extends TestCase
{
    use RefreshDatabase;

    private function seedRolesAndSampleData(): array
    {
        $this->seed(PenggunaSeeder::class);

        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $petugas = Pengguna::where('username', 'petugas1')->firstOrFail();
        $guru = Pengguna::where('username', 'guru1')->firstOrFail();
        $siswa = Pengguna::where('username', 'siswa1')->firstOrFail();

        $anggotaGuru = Anggota::where('id_pengguna', $guru->id)->firstOrFail();
        $anggotaSiswa = Anggota::where('id_pengguna', $siswa->id)->firstOrFail();

        $kategori = Kategori::create(['nama_kategori' => 'Ilmu Pengetahuan Alam']);

        $bukuGuru = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'IPA-101',
            'judul' => 'Panduan Sains Guru',
            'penulis' => 'Haryanto',
            'tahun_terbit' => 2022,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 4,
        ]);

        $bukuSiswa = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'IPA-102',
            'judul' => 'Petualangan Sains Siswa',
            'penulis' => 'Azmiyawati',
            'tahun_terbit' => 2023,
            'jumlah_total' => 4,
            'jumlah_tersedia' => 3,
        ]);

        $pinjamGuru = Peminjaman::create([
            'id_anggota' => $anggotaGuru->id_anggota,
            'id_petugas' => $petugas->id,
            'tanggal_pinjam' => Carbon::today()->subDays(3),
            'batas_kembali' => Carbon::today()->addDays(4),
            'status' => 'dipinjam',
        ]);

        DetailPeminjaman::create([
            'id_peminjaman' => $pinjamGuru->id_peminjaman,
            'id_buku' => $bukuGuru->id_buku,
            'jumlah' => 1,
            'status_item' => 'dipinjam',
        ]);

        $pinjamSiswa = Peminjaman::create([
            'id_anggota' => $anggotaSiswa->id_anggota,
            'id_petugas' => $petugas->id,
            'tanggal_pinjam' => Carbon::today()->subDays(5),
            'batas_kembali' => Carbon::today()->addDays(2),
            'status' => 'dikembalikan',
        ]);

        $detailSiswa = DetailPeminjaman::create([
            'id_peminjaman' => $pinjamSiswa->id_peminjaman,
            'id_buku' => $bukuSiswa->id_buku,
            'jumlah' => 1,
            'status_item' => 'dikembalikan',
        ]);

        $pengembalianSiswa = Pengembalian::create([
            'id_detail' => $detailSiswa->id_detail,
            'id_petugas' => $petugas->id,
            'tanggal_kembali' => Carbon::today()->subDay(),
            'kondisi_buku' => 'baik',
        ]);

        return compact(
            'admin',
            'petugas',
            'guru',
            'siswa',
            'anggotaGuru',
            'anggotaSiswa',
            'kategori',
            'bukuGuru',
            'bukuSiswa',
            'pinjamGuru',
            'pinjamSiswa',
            'pengembalianSiswa'
        );
    }

    public function test_guru_and_siswa_can_login_and_redirect_to_katalog(): void
    {
        $this->seed(PenggunaSeeder::class);

        $this->post(route('login.authenticate'), [
            'username' => 'guru1',
            'password' => 'guru123',
        ])->assertRedirect(route('katalog.index'));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->post(route('login.authenticate'), [
            'username' => 'siswa1',
            'password' => 'siswa123',
        ])->assertRedirect(route('katalog.index'));

        // Already-authenticated siswa visiting /login redirects to /katalog (not /dashboard)
        $this->get(route('login'))->assertRedirect(route('katalog.index'));
    }

    public function test_guru_and_siswa_can_access_catalog_search_and_only_their_own_transaction_history(): void
    {
        $data = $this->seedRolesAndSampleData();

        // ── SISWA ──
        $this->actingAs($data['siswa'])->get(route('home'))->assertOk();
        $this->actingAs($data['siswa'])->getJson(route('catalog.search', ['q' => 'IPA-102']))->assertOk()->assertJsonCount(1, 'books');

        $katalogSiswa = $this->actingAs($data['siswa'])->get(route('katalog.index', ['q' => 'Petualangan']));
        $katalogSiswa->assertOk()
            ->assertSee('Petualangan Sains Siswa')
            ->assertDontSee('Panduan Sains Guru')
            ->assertDontSee('href="'.route('dashboard').'"', false)
            ->assertDontSee('href="'.route('peminjaman.index').'"', false)
            ->assertDontSee('href="'.route('pengembalian.index').'"', false)
            ->assertDontSee('href="'.route('anggota.index').'"', false)
            ->assertDontSee('href="'.route('laporan.index').'"', false)
            ->assertDontSee('href="'.route('akun.pengaturan').'"', false);

        // Siswa hanya melihat transaksinya sendiri
        $this->actingAs($data['siswa'])
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Petualangan Sains Siswa')
            ->assertDontSee('Panduan Sains Guru');

        // Siswa boleh melihat detail transaksinya sendiri (read-only)
        $this->actingAs($data['siswa'])
            ->get(route('riwayat.show', $data['pinjamSiswa']))
            ->assertOk()
            ->assertSee('Petualangan Sains Siswa');

        // Siswa DITOLAK melihat detail transaksi milik Guru
        $this->actingAs($data['siswa'])
            ->get(route('riwayat.show', $data['pinjamGuru']))
            ->assertForbidden();

        // ── GURU ──
        $this->actingAs($data['guru'])
            ->get(route('katalog.index', ['kategori' => $data['kategori']->id_kategori]))
            ->assertOk()
            ->assertSee('Panduan Sains Guru');

        $this->actingAs($data['guru'])
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Panduan Sains Guru')
            ->assertDontSee('Petualangan Sains Siswa');

        $this->actingAs($data['guru'])
            ->get(route('riwayat.show', $data['pinjamGuru']))
            ->assertOk()
            ->assertSee('Panduan Sains Guru');

        $this->actingAs($data['guru'])
            ->get(route('riwayat.show', $data['pinjamSiswa']))
            ->assertForbidden();
    }

    public function test_guru_and_siswa_receive_403_on_all_restricted_staff_and_admin_routes(): void
    {
        $data = $this->seedRolesAndSampleData();

        $restrictedGetUrls = [
            route('dashboard'),
            route('buku.index'),
            route('books.index'),
            route('books.create'),
            route('kategori.index'),
            route('anggota.index'),
            route('anggota.create'),
            route('anggota.show', $data['anggotaSiswa']),
            route('peminjaman.index'),
            route('peminjaman.create'),
            route('peminjaman.show', $data['pinjamSiswa']),
            route('pengembalian.index'),
            route('pengembalian.create'),
            route('pengembalian.show', $data['pengembalianSiswa']),
            route('laporan.index'),
            route('laporan.export'),
            route('akun.pengaturan'),
        ];

        foreach (['guru', 'siswa'] as $roleKey) {
            $user = $data[$roleKey];

            foreach ($restrictedGetUrls as $url) {
                $this->actingAs($user)
                    ->get($url)
                    ->assertForbidden();
            }

            $this->actingAs($user)->post(route('peminjaman.store'), [])->assertForbidden();
            $this->actingAs($user)->post(route('pengembalian.store'), [])->assertForbidden();
            $this->actingAs($user)->post(route('books.store'), [])->assertForbidden();
            $this->actingAs($user)->post(route('anggota.store'), [])->assertForbidden();
            $this->actingAs($user)->post(route('akun.user.store'), [])->assertForbidden();
        }
    }

    public function test_admin_and_petugas_have_full_access_to_all_modules(): void
    {
        $data = $this->seedRolesAndSampleData();

        $staffUrls = [
            route('dashboard'),
            route('katalog.index'),
            route('buku.index'),
            route('kategori.index'),
            route('anggota.index'),
            route('peminjaman.index'),
            route('peminjaman.create'),
            route('pengembalian.index'),
            route('pengembalian.create'),
            route('riwayat.index'),
            route('laporan.index'),
            route('akun.pengaturan'),
        ];

        foreach (['admin', 'petugas'] as $staffKey) {
            foreach ($staffUrls as $url) {
                $this->actingAs($data[$staffKey])->get($url)->assertOk();
            }
        }

        // Admin & Petugas melihat riwayat semua anggota
        $this->actingAs($data['petugas'])
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Panduan Sains Guru')
            ->assertSee('Petualangan Sains Siswa');

        // Manajemen hak akses pengguna khusus Admin
        $this->actingAs($data['petugas'])->post(route('akun.user.store'), [])->assertForbidden();
        $this->actingAs($data['admin'])
            ->post(route('akun.user.store'), [
                'username' => 'siswa_baru',
                'name' => 'Siswa Baru',
                'role' => 'siswa',
                'status' => 'aktif',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('akun.pengaturan'));
    }
}
