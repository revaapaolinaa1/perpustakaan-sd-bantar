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

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_indonesian_localization_and_shows_recent_transactions(): void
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
                'jumlah_tersedia' => 2,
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
                'tanggal_pinjam' => Carbon::today('Asia/Jakarta'),
                'batas_kembali' => Carbon::today('Asia/Jakarta')->addDays(7),
                'status' => 'dipinjam',
            ]);

            DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'id_buku' => $buku->id_buku,
                'jumlah' => 1,
                'status_item' => 'dipinjam',
            ]);

            $response = $this->actingAs($admin)->get(route('dashboard'));

            $response->assertOk()
                ->assertSee('Rabu, 09 Desember 2026')
                ->assertSee('#1E3A5F', false)
                ->assertSee('#2D6A4F', false)
                ->assertDontSee('Akses Cepat')
                ->assertDontSee('Wednesday')
                ->assertDontSee('>Thu<', false)
                ->assertDontSee('>Wed<', false)
                ->assertSee('>Kam<', false)
                ->assertSee('>Rab<', false)
                ->assertSee('Transaksi Peminjaman Terbaru')
                ->assertSee('Siti Aminah')
                ->assertSee('Malin Kundang');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_dashboard_shows_empty_state_when_no_transactions_exist(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Transaksi Peminjaman Terbaru')
            ->assertSee('Belum ada transaksi peminjaman atau pengembalian buku.');
    }
}

