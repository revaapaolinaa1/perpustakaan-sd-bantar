<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use Carbon\Carbon;
use Database\Seeders\PenggunaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AnggotaAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_routes_are_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pendaftar Liar',
            'username' => 'pendaftar_liar',
            'email' => 'liar@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertNotFound();
    }

    public function test_admin_can_create_siswa_with_login_account_and_siswa_can_login_with_rbac_isolation(): void
    {
        $this->seed(PenggunaSeeder::class);

        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $petugas = Pengguna::where('username', 'petugas1')->firstOrFail();
        $guru = Pengguna::where('username', 'guru1')->firstOrFail();
        $anggotaGuru = Anggota::where('id_pengguna', $guru->id)->firstOrFail();

        $kategori = Kategori::create(['nama_kategori' => 'Cerita Anak']);
        $buku = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'CRT-010',
            'judul' => 'Dongeng Nusantara',
            'penulis' => 'Nadia',
            'tahun_terbit' => 2024,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 4,
        ]);

        // Transaksi milik Guru untuk menguji isolasi data siswa baru
        $pinjamGuru = Peminjaman::create([
            'id_anggota' => $anggotaGuru->id_anggota,
            'id_petugas' => $petugas->id,
            'tanggal_pinjam' => Carbon::today()->subDays(2),
            'batas_kembali' => Carbon::today()->addDays(5),
            'status' => 'dipinjam',
        ]);
        DetailPeminjaman::create([
            'id_peminjaman' => $pinjamGuru->id_peminjaman,
            'id_buku' => $buku->id_buku,
            'jumlah' => 1,
            'status_item' => 'dipinjam',
        ]);

        // Admin menambahkan Siswa baru sekaligus membuatkan akun login (username otomatis dari NIS)
        $response = $this->actingAs($admin)->post(route('anggota.store'), [
            'nomor_induk' => '2026099',
            'nama' => 'Raka Pratama',
            'tipe_anggota' => 'siswa',
            'kelas' => '4A',
            'no_hp' => '081234500099',
            'status' => 'aktif',
            'buat_akun' => '1',
            'account_username' => '',
            'account_email' => 'raka.siswa@sdn1bantar.sch.id',
            'account_password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('anggota.index'));

        $siswaAnggota = Anggota::with('pengguna')->where('nomor_induk', '2026099')->firstOrFail();
        $this->assertNotNull($siswaAnggota->pengguna);
        $this->assertSame('2026099', $siswaAnggota->pengguna->username);
        $this->assertSame('siswa', $siswaAnggota->pengguna->role);
        $this->assertTrue(Hash::check('rahasia123', $siswaAnggota->pengguna->password));

        Auth::logout();

        // Siswa baru login menggunakan NIS/username -> masuk ke Katalog
        $this->post(route('login.authenticate'), [
            'username' => '2026099',
            'password' => 'rahasia123',
        ])->assertRedirect(route('katalog.index'));

        $this->get(route('katalog.index', ['q' => 'Dongeng']))
            ->assertOk()
            ->assertSee('Dongeng Nusantara');

        // Riwayat transaksi siswa baru bersih (tidak melihat transaksi milik Guru)
        $this->get(route('riwayat.index'))
            ->assertOk()
            ->assertDontSee('Dongeng Nusantara');

        $this->get(route('riwayat.show', $pinjamGuru))
            ->assertForbidden();

        // Siswa baru ditolak dari fitur staf/admin
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('peminjaman.index'))->assertForbidden();
        $this->get(route('pengembalian.index'))->assertForbidden();
        $this->get(route('anggota.index'))->assertForbidden();
        $this->get(route('buku.index'))->assertForbidden();
        $this->get(route('laporan.index'))->assertForbidden();
    }

    public function test_petugas_can_create_guru_with_login_account_and_guru_can_login_with_email_or_username(): void
    {
        $this->seed(PenggunaSeeder::class);

        $petugas = Pengguna::where('username', 'petugas1')->firstOrFail();

        $this->actingAs($petugas)->post(route('anggota.store'), [
            'nomor_induk' => '198807152014022003',
            'nama' => 'Siti Aminah, S.Pd.',
            'tipe_anggota' => 'guru',
            'no_hp' => '081399900112',
            'status' => 'aktif',
            'buat_akun' => '1',
            'account_username' => 'siti_guru',
            'account_email' => 'siti.aminah@sdn1bantar.sch.id',
            'account_password' => 'guruaman123',
        ])->assertRedirect(route('anggota.index'));

        $guruAnggota = Anggota::with('pengguna')->where('nomor_induk', '198807152014022003')->firstOrFail();
        $this->assertNotNull($guruAnggota->pengguna);
        $this->assertSame('siti_guru', $guruAnggota->pengguna->username);
        $this->assertSame('guru', $guruAnggota->pengguna->role);

        Auth::logout();

        // Login menggunakan email yang didaftarkan petugas
        $this->post(route('login.authenticate'), [
            'username' => 'siti.aminah@sdn1bantar.sch.id',
            'password' => 'guruaman123',
        ])->assertRedirect(route('katalog.index'));

        $this->get(route('katalog.index'))->assertOk();
        $this->get(route('riwayat.index'))->assertOk();
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('peminjaman.index'))->assertForbidden();
    }

    public function test_admin_can_reset_member_account_password_and_reject_portal_account_for_staff(): void
    {
        $this->seed(PenggunaSeeder::class);

        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $siswa = Pengguna::where('username', 'siswa1')->firstOrFail();
        $anggotaSiswa = Anggota::where('id_pengguna', $siswa->id)->firstOrFail();

        // Reset password melalui form Edit Data Anggota
        $this->actingAs($admin)->put(route('anggota.update', $anggotaSiswa), [
            'nomor_induk' => $anggotaSiswa->nomor_induk,
            'nama' => $anggotaSiswa->nama,
            'tipe_anggota' => 'siswa',
            'kelas' => $anggotaSiswa->kelas,
            'no_hp' => $anggotaSiswa->no_hp,
            'status' => 'aktif',
            'account_username' => 'siswa1',
            'account_email' => $siswa->email,
            'account_password' => 'passwordbaru99',
        ])->assertRedirect(route('anggota.index'));

        $siswa->refresh();
        $this->assertTrue(Hash::check('passwordbaru99', $siswa->password));
        $this->assertFalse(Hash::check('siswa123', $siswa->password));

        // Tipe anggota staff tidak diperbolehkan membuat akun portal guru/siswa
        $this->actingAs($admin)->post(route('anggota.store'), [
            'nomor_induk' => 'STF-001',
            'nama' => 'Pak Penjaga Sekolah',
            'tipe_anggota' => 'staff',
            'status' => 'aktif',
            'buat_akun' => '1',
            'account_password' => 'staff123',
        ])->assertSessionHasErrors('buat_akun');
    }
}
