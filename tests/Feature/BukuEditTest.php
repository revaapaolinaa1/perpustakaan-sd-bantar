<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengguna;
use Database\Seeders\PenggunaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BukuEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_book_edit_page_and_update_book_with_cover_and_abstract(): void
    {
        $this->seed(PenggunaSeeder::class);
        $admin = Pengguna::where('username', 'admin')->firstOrFail();

        $kategori = Kategori::create(['nama_kategori' => 'Cerita Anak']);
        $buku = Buku::create([
            'id_kategori' => $kategori->id_kategori,
            'kode_buku' => 'CRT-301',
            'judul' => 'Petualangan Kancil',
            'penulis' => 'Penulis Awal',
            'penerbit' => 'Balai Pustaka',
            'tahun_terbit' => 2022,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 4,
        ]);

        // Buka halaman edit (/books/{id}/edit) — harus 200 OK dan merender action books.update
        $this->actingAs($admin)
            ->get(route('books.edit', $buku))
            ->assertOk()
            ->assertSee(route('books.update', ['book' => $buku]), false)
            ->assertSee('Petualangan Kancil')
            ->assertSee('enctype="multipart/form-data"', false);

        Storage::fake('public');
        $coverFile = UploadedFile::fake()->image('sampul-kancil.jpg', 300, 420);

        // Submit form update beserta gambar sampul dan isi/abstrak baru
        $this->actingAs($admin)
            ->put(route('books.update', ['book' => $buku]), [
                'id_kategori' => $kategori->id_kategori,
                'kode_buku' => 'CRT-301',
                'judul' => 'Petualangan Kancil Revisi',
                'penulis' => 'Penulis Baru',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2025,
                'jumlah_total' => 6,
                'abstrak' => 'Ringkasan isi buku Petualangan Kancil yang telah diperbarui.',
                'cover' => $coverFile,
            ])
            ->assertRedirect(route('books.index'));

        $buku->refresh();

        $this->assertSame('Petualangan Kancil Revisi', $buku->judul);
        $this->assertSame('Penulis Baru', $buku->penulis);
        $this->assertSame('Ringkasan isi buku Petualangan Kancil yang telah diperbarui.', $buku->abstrak);
        $this->assertSame(6, $buku->jumlah_total);
        // Tetap mempertahankan 1 eksemplar yang sedang dipinjam (6 - 1 = 5)
        $this->assertSame(5, $buku->jumlah_tersedia);
        $this->assertNotNull($buku->cover);
        Storage::disk('public')->assertExists($buku->cover);

        // Hapus cover saat edit ulang
        $oldCover = $buku->cover;
        $this->actingAs($admin)
            ->put(route('books.update', ['book' => $buku]), [
                'id_kategori' => $kategori->id_kategori,
                'kode_buku' => 'CRT-301',
                'judul' => 'Petualangan Kancil Revisi',
                'penulis' => 'Penulis Baru',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2025,
                'jumlah_total' => 6,
                'abstrak' => 'Ringkasan isi buku Petualangan Kancil yang telah diperbarui.',
                'hapus_cover' => '1',
            ])
            ->assertRedirect(route('books.index'));

        $buku->refresh();
        $this->assertNull($buku->cover);
        Storage::disk('public')->assertMissing($oldCover);
    }
}
