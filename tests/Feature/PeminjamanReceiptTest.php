<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_peminjaman_show_displays_styled_receipt_and_indonesian_dates(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'Cerita Rakyat']);
        $buku = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'CRT-001',
            'judul' => 'Malin Kundang',
            'penulis' => 'Tim Redaksi',
            'tahun_terbit' => 2020,
            'jumlah_total' => 3,
            'jumlah_tersedia' => 2,
        ]);

        $anggota = Anggota::create([
            'nomor_induk' => '2026001',
            'nama' => 'Siti Aminah',
            'tipe_anggota' => 'siswa',
            'kelas' => '5A',
            'status' => 'aktif',
        ]);

        $createdAt = Carbon::create(2026, 12, 9, 9, 23, 0, 'Asia/Jakarta')->utc();

        $peminjaman = Peminjaman::create([
            'id_anggota' => $anggota->id_anggota,
            'id_petugas' => $admin->id,
            'tanggal_pinjam' => Carbon::create(2026, 12, 9),
            'batas_kembali' => Carbon::create(2026, 12, 16),
            'status' => 'dipinjam',
        ]);
        $peminjaman->created_at = $createdAt;
        $peminjaman->save();

        DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_buku' => $buku->id_buku,
            'jumlah' => 1,
            'status_item' => 'dipinjam',
        ]);

        $response = $this->actingAs($admin)->get(route('peminjaman.show', $peminjaman));

        $response->assertOk()
            ->assertSee('PERPUSTAKAAN SD NEGERI 1 BANTAR')
            ->assertSee('BUKTI TANDA TERIMA PEMINJAMAN BUKU')
            ->assertSee('#PMJ-'.str_pad((string) $peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT))
            ->assertSee('Dicatat: 09 Desember 2026, 09:23 WIB')
            ->assertSee('Rabu, 09 Desember 2026')
            ->assertSee('Rabu, 16 Desember 2026')
            ->assertDontSee('Wednesday')
            ->assertDontSee('December')
            ->assertSee('Siti Aminah')
            ->assertSee('Malin Kundang')
            ->assertSee('CRT-001')
            ->assertSee('Peminjam,')
            ->assertSee('Petugas Perpustakaan,')
            ->assertSee('Pengingat Pengembalian:')
            ->assertSee('#EFECE6', false)
            ->assertSee('#FAF8F5', false)
            ->assertSee('#1E3A5F', false)
            ->assertSee('print-color-adjust: exact', false);
    }
}
