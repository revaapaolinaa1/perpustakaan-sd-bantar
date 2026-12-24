<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Denda;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengembalianReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_ontime_return_receipt_displays_styled_card_and_print_colors(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'Matematika']);
        $buku = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'MTK-002',
            'judul' => 'Asyik Belajar Matematika',
            'penulis' => 'Burhan',
            'tahun_terbit' => 2020,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 5,
        ]);

        $anggota = Anggota::create([
            'nomor_induk' => '2026001',
            'nama' => 'Siti Aminah',
            'tipe_anggota' => 'siswa',
            'kelas' => '5A',
            'status' => 'aktif',
        ]);

        $peminjaman = Peminjaman::create([
            'id_anggota' => $anggota->id_anggota,
            'id_petugas' => $admin->id,
            'tanggal_pinjam' => Carbon::create(2026, 12, 1),
            'batas_kembali' => Carbon::create(2026, 12, 8),
            'status' => 'dikembalikan',
        ]);

        $detail = DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_buku' => $buku->id_buku,
            'jumlah' => 1,
            'status_item' => 'dikembalikan',
        ]);

        $pengembalian = Pengembalian::create([
            'id_detail' => $detail->id_detail,
            'id_petugas' => $admin->id,
            'tanggal_kembali' => Carbon::create(2026, 12, 6),
            'kondisi_buku' => 'baik',
        ]);

        $response = $this->actingAs($admin)->get(route('pengembalian.show', $pengembalian));

        $response->assertOk()
            ->assertSee('PERPUSTAKAAN SD NEGERI 1 BANTAR')
            ->assertSee('BUKTI TANDA TERIMA PENGEMBALIAN BUKU')
            ->assertSee('#PMJ-'.str_pad((string) $peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT))
            ->assertSee('LUNAS / DIKEMBALIKAN TEPAT WAKTU')
            ->assertSee('Siti Aminah')
            ->assertSee('Asyik Belajar Matematika')
            ->assertSee('MTK-002')
            ->assertSee('01 Desember 2026')
            ->assertSee('06 Desember 2026')
            ->assertSee('Administrator')
            ->assertSee('Kembali ke Pengembalian')
            ->assertSee('Cetak Tanda Terima')
            ->assertSee('#EFECE6', false)
            ->assertSee('#FAF8F5', false)
            ->assertSee('#1E3A5F', false)
            ->assertSee('print-color-adjust: exact', false);
    }

    public function test_late_return_receipt_displays_late_badge_and_fine(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'IPA']);
        $buku = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'IPA-001',
            'judul' => 'IPA Terpadu',
            'penulis' => 'Haryanto',
            'tahun_terbit' => 2021,
            'jumlah_total' => 4,
            'jumlah_tersedia' => 4,
        ]);

        $anggota = Anggota::create([
            'nomor_induk' => '2026002',
            'nama' => 'Budi Santoso',
            'tipe_anggota' => 'siswa',
            'kelas' => '4B',
            'status' => 'aktif',
        ]);

        $peminjaman = Peminjaman::create([
            'id_anggota' => $anggota->id_anggota,
            'id_petugas' => $admin->id,
            'tanggal_pinjam' => Carbon::create(2026, 12, 1),
            'batas_kembali' => Carbon::create(2026, 12, 5),
            'status' => 'dikembalikan',
        ]);

        $detail = DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_buku' => $buku->id_buku,
            'jumlah' => 2,
            'status_item' => 'dikembalikan',
        ]);

        $pengembalian = Pengembalian::create([
            'id_detail' => $detail->id_detail,
            'id_petugas' => $admin->id,
            'tanggal_kembali' => Carbon::create(2026, 12, 8),
            'kondisi_buku' => 'baik',
        ]);

        Denda::create([
            'id_pengembalian' => $pengembalian->id_pengembalian,
            'hari_terlambat' => 3,
            'jumlah_denda' => 3000,
            'status_bayar' => 'lunas',
        ]);

        $this->actingAs($admin)
            ->get(route('pengembalian.show', $pengembalian))
            ->assertOk()
            ->assertSee('TERLAMBAT 3 HARI')
            ->assertSee('Rp 3.000');
    }
}
