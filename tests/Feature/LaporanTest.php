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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_peminjaman_shows_official_kop_indonesian_dates_and_return_date(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0, 'Asia/Jakarta'));

        try {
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
                'jumlah_tersedia' => 3,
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

            Pengembalian::create([
                'id_detail' => $detail->id_detail,
                'id_petugas' => $admin->id,
                'tanggal_kembali' => Carbon::create(2026, 12, 6),
                'kondisi_buku' => 'baik',
            ]);

            $response = $this->actingAs($admin)->get(route('laporan.index', [
                'tab' => 'peminjaman',
                'tgl_mulai' => '2026-12-01',
                'tgl_selesai' => '2026-12-09',
            ]));

            $response->assertOk()
                ->assertSee('PEMERINTAH KABUPATEN BANYUMAS')
                ->assertSee('DINAS PENDIDIKAN')
                ->assertSee('PERPUSTAKAAN SD NEGERI 1 BANTAR')
                ->assertSee('LAPORAN REKAPITULASI SIRKULASI PERPUSTAKAAN')
                ->assertSee('Jl. Raya Bantar, Kec. Jatilawang, Kab. Banyumas')
                ->assertSee('Periode: 01 Desember 2026 s/d 09 Desember 2026')
                ->assertSee('Bantar, 09 Desember 2026')
                ->assertSee('Kepala Sekolah')
                ->assertSee('Ibu Khusnul Khotimah, S.Pd., Gr.')
                ->assertSee('Petugas Perpustakaan')
                ->assertSee('#EFECE6', false)
                ->assertSee('#FAF8F5', false)
                ->assertSee('#1E3A5F', false)
                ->assertSee('#F3EFE7', false)
                ->assertSee('print-color-adjust: exact', false)
                ->assertDontSee('id="jenisLaporanSelect"', false)
                ->assertSee('Laporan Sirkulasi')
                ->assertSee('whitespace-nowrap', false)
                ->assertSee('Tgl Dikembalikan')
                ->assertSee('06/12/2026')
                ->assertSee('Cetak Laporan')
                ->assertSee('Export CSV');

            $csvResponse = $this->actingAs($admin)->get(route('laporan.export', [
                'tab' => 'peminjaman',
                'tgl_mulai' => '2026-12-01',
                'tgl_selesai' => '2026-12-09',
            ]));

            $csvResponse->assertOk();
            $csvContent = $csvResponse->streamedContent();
            $this->assertStringContainsString('Tgl Dikembalikan', $csvContent);
            $this->assertStringContainsString('2026-12-06', $csvContent);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_laporan_inventaris_buku_displays_year_and_filtered_csv(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $catMath = Kategori::create(['nama_kategori' => 'Matematika']);
        $catIpa = Kategori::create(['nama_kategori' => 'IPA']);

        Buku::create([
            'id_kategori' => $catMath->id_kategori,
            'kode_buku' => 'MTK-001',
            'judul' => 'Matematika Kelas 5',
            'penulis' => 'Tim Erlangga',
            'tahun_terbit' => 2022,
            'jumlah_total' => 6,
            'jumlah_tersedia' => 4,
        ]);

        Buku::create([
            'id_kategori' => $catIpa->id_kategori,
            'kode_buku' => 'IPA-001',
            'judul' => 'Sains Anak',
            'penulis' => 'Haryanto',
            'tahun_terbit' => 2021,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 5,
        ]);

        $this->actingAs($admin)
            ->get(route('laporan.index', ['tab' => 'buku', 'kategori' => $catMath->id_kategori]))
            ->assertOk()
            ->assertSee('LAPORAN INVENTARIS KOLEKSI BUKU')
            ->assertSee('Tahun')
            ->assertSee('Total Eksemplar')
            ->assertSee('Sisa Stok Tersedia')
            ->assertSee('MTK-001')
            ->assertSee('2022')
            ->assertDontSee('IPA-001');

        $csvResponse = $this->actingAs($admin)
            ->get(route('laporan.export', ['tab' => 'buku', 'kategori' => $catMath->id_kategori]));

        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('MTK-001', $csvContent);
        $this->assertStringNotContainsString('IPA-001', $csvContent);
    }
}
