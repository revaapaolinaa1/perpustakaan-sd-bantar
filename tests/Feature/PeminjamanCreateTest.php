<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_peminjaman_create_displays_searchable_member_and_book_inputs(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        Anggota::create([
            'nomor_induk' => '2026001',
            'nama' => 'Budi Santoso',
            'tipe_anggota' => 'siswa',
            'kelas' => '4B',
            'status' => 'aktif',
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'Matematika']);

        Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'MTK-002',
            'judul' => 'Asyik Belajar Matematika',
            'penulis' => 'Burhan',
            'tahun_terbit' => 2020,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 5,
        ]);

        Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'MTK-003',
            'judul' => 'Matematika Habis',
            'penulis' => 'Burhan',
            'tahun_terbit' => 2020,
            'jumlah_total' => 2,
            'jumlah_tersedia' => 0,
        ]);

        $response = $this->actingAs($admin)->get(route('peminjaman.create'));

        $response->assertOk()
            ->assertSee('id="anggotaSearchInput"', false)
            ->assertSee('name="id_anggota"', false)
            ->assertSee('id="btnChangeAnggota"', false)
            ->assertSee('name="buku[0][id_buku]"', false)
            ->assertSee('book-search-input', false)
            ->assertSee('Budi Santoso')
            ->assertSee('MTK-002')
            ->assertSee('MTK-003')
            ->assertSee('Stok fisik buku di katalog akan otomatis berkurang setelah transaksi disimpan.');
    }

    public function test_petugas_can_store_loan_using_hidden_member_and_book_inputs(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $anggota = Anggota::create([
            'nomor_induk' => '2026002',
            'nama' => 'Rina Sari',
            'tipe_anggota' => 'siswa',
            'kelas' => '6A',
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

        $this->actingAs($admin)
            ->post(route('peminjaman.store'), [
                'id_anggota' => $anggota->id_anggota,
                'tanggal_pinjam' => now()->toDateString(),
                'batas_kembali' => now()->addDays(7)->toDateString(),
                'buku' => [
                    ['id_buku' => $buku->id_buku, 'jumlah' => 2],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('peminjaman', [
            'id_anggota' => $anggota->id_anggota,
            'status' => 'dipinjam',
        ]);

        $this->assertSame(3, $buku->fresh()->jumlah_tersedia);
    }
}

