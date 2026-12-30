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
use Tests\TestCase;

class PengembalianComboboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengembalian_create_renders_empty_state_when_no_active_loans(): void
    {
        $this->seed(PenggunaSeeder::class);
        $petugas = Pengguna::where('username', 'petugas1')->firstOrFail();

        $this->actingAs($petugas)
            ->get(route('pengembalian.create'))
            ->assertOk()
            ->assertSee('id="loan_search_input"', false)
            ->assertSee('Kembali ke Daftar Pengembalian')
            ->assertSee('Semua buku sudah dikembalikan')
            ->assertSee('Catat Peminjaman Baru')
            ->assertSee('Kebijakan Denda:')
            ->assertSee('Panduan Proses Pengembalian');
    }

    public function test_pengembalian_create_renders_searchable_loan_payload_and_selected_summary(): void
    {
        $this->seed(PenggunaSeeder::class);
        $petugas = Pengguna::where('username', 'petugas1')->firstOrFail();
        $siswa = Pengguna::where('username', 'siswa1')->firstOrFail();
        $anggota = Anggota::where('id_pengguna', $siswa->id)->firstOrFail();

        $kategori = Kategori::create(['nama_kategori' => 'Matematika']);
        $buku = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'MTK-777',
            'judul' => 'Pintar Berhitung Cepat',
            'penulis' => 'Pak Guru',
            'tahun_terbit' => 2024,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 4,
        ]);

        $loan = Peminjaman::create([
            'id_anggota' => $anggota->id_anggota,
            'id_petugas' => $petugas->id,
            'tanggal_pinjam' => Carbon::today()->subDays(2),
            'batas_kembali' => Carbon::today()->addDays(5),
            'status' => 'dipinjam',
        ]);

        $detail = DetailPeminjaman::create([
            'id_peminjaman' => $loan->id_peminjaman,
            'id_buku' => $buku->id_buku,
            'jumlah' => 1,
            'status_item' => 'dipinjam',
        ]);

        $kodeTransaksi = 'PMJ-'.str_pad((string) $loan->id_peminjaman, 5, '0', STR_PAD_LEFT);

        // Tanpa pilihan awal: memuat combobox searchable dengan kode, nama, NIS, judul buku, dan kartu Peminjaman Aktif
        $this->actingAs($petugas)
            ->get(route('pengembalian.create'))
            ->assertOk()
            ->assertSee('id="loanCombobox"', false)
            ->assertSee('id="activeLoanList"', false)
            ->assertSee('Peminjaman Aktif')
            ->assertSee('Panduan Proses Pengembalian')
            ->assertSee($kodeTransaksi)
            ->assertSee($anggota->nama)
            ->assertSee($anggota->nomor_induk)
            ->assertSee('Pintar Berhitung Cepat');

        // Dengan pilihan ?id_peminjaman=... : menyinkronkan ringkasan transaksi & input hidden id_peminjaman
        $this->actingAs($petugas)
            ->get(route('pengembalian.create', ['id_peminjaman' => $loan->id_peminjaman]))
            ->assertOk()
            ->assertSee('name="id_peminjaman" value="'.$loan->id_peminjaman.'"', false)
            ->assertSee('Transaksi #'.$kodeTransaksi)
            ->assertSee('Bersihkan Pilihan');

        // Submit pengembalian tetap berfungsi normal
        $this->actingAs($petugas)
            ->post(route('pengembalian.store'), [
                'id_peminjaman' => $loan->id_peminjaman,
                'tanggal_kembali' => Carbon::today()->format('Y-m-d'),
                'items' => [
                    [
                        'id_detail' => $detail->id_detail,
                        'kondisi_buku' => 'baik',
                        'denda' => 0,
                    ],
                ],
            ])
            ->assertRedirect(route('pengembalian.index'));

        $buku->refresh();
        $this->assertSame(5, $buku->jumlah_tersedia);
    }
}
