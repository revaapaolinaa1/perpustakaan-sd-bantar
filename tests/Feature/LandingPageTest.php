<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengguna;
use Database\Seeders\PenggunaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_the_library_and_login_link(): void
    {
        $emptyCategory = Kategori::create(['nama_kategori' => 'Bahasa Inggris']);
        $filledCategory = Kategori::create(['nama_kategori' => 'Ensiklopedia']);

        Buku::create([
            'id_kategori' => $filledCategory->id_kategori,
            'kode_buku' => 'ENS-001',
            'judul' => 'Ensiklopedia Anak',
            'penulis' => 'Tim Redaksi',
            'tahun_terbit' => 2022,
            'jumlah_total' => 2,
            'jumlah_tersedia' => 2,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Perpustakaan SD Negeri 1 Bantar')
            ->assertSee(route('login'), false)
            ->assertSee('Login Petugas')
            ->assertSee('Jelajahi Koleksi Buku')
            ->assertSee('Ensiklopedia (1)')
            ->assertDontSee('Bahasa Inggris (0)')
            ->assertDontSee('Masuk Petugas')
            ->assertDontSee('Pilih Berdasarkan Kategori')
            ->assertDontSee('href="#kategori"', false)
            ->assertDontSee('id="hero-search-input"', false)
            ->assertDontSee('catalog-category-select', false)
            ->assertDontSee('cover-book-title', false)
            ->assertDontSee('cover-book-icon', false)
            ->assertSee('Cari buku favoritmu')
            ->assertSee('Buku Sedang Dipinjam');
    }

    public function test_search_filters_books_by_title_author_or_category(): void
    {
        $category = Kategori::create(['nama_kategori' => 'Cerita Rakyat']);

        Buku::create([
            'id_kategori' => $category->id_kategori,
            'kode_buku' => 'CRT-TEST',
            'judul' => 'Legenda Nusantara',
            'penulis' => 'Dian Rahayu',
            'tahun_terbit' => 2020,
            'jumlah_total' => 3,
            'jumlah_tersedia' => 2,
        ]);

        Buku::create([
            'id_kategori' => $category->id_kategori,
            'kode_buku' => 'CRT-TEST-2',
            'judul' => 'Petualangan Sahabat',
            'penulis' => 'Siti Rahayu',
            'tahun_terbit' => 2021,
            'jumlah_total' => 2,
            'jumlah_tersedia' => 2,
        ]);

        $this->get('/?q=Legenda')
            ->assertOk()
            ->assertSee('Legenda Nusantara')
            ->assertDontSee('Petualangan Sahabat');

        $this->get('/?q=Dian')
            ->assertOk()
            ->assertSee('Legenda Nusantara')
            ->assertDontSee('Petualangan Sahabat');

        $this->get('/?q=Cerita%20Rakyat')
            ->assertOk()
            ->assertSee('Legenda Nusantara')
            ->assertSee('Petualangan Sahabat');
    }

    public function test_ajax_catalog_endpoint_filters_and_returns_book_details(): void
    {
        $catCerita = Kategori::create(['nama_kategori' => 'Cerita Rakyat']);
        $catSains = Kategori::create(['nama_kategori' => 'Ilmu Pengetahuan Alam']);

        Buku::create([
            'id_kategori' => $catCerita->id_kategori,
            'kode_buku' => 'CRT-001',
            'judul' => 'Malin Kundang',
            'penulis' => 'Tim Redaksi',
            'penerbit' => 'Balai Pustaka',
            'tahun_terbit' => 2019,
            'jumlah_total' => 3,
            'jumlah_tersedia' => 3,
        ]);

        Buku::create([
            'id_kategori' => $catSains->id_kategori,
            'kode_buku' => 'IPA-001',
            'judul' => 'Sains Anak Ceria',
            'penulis' => 'Haryanto',
            'penerbit' => 'Erlangga',
            'tahun_terbit' => 2022,
            'jumlah_total' => 2,
            'jumlah_tersedia' => 0,
        ]);

        $this->getJson(route('catalog.search', ['kategori' => $catCerita->id_kategori]))
            ->assertOk()
            ->assertJsonCount(1, 'books')
            ->assertJsonPath('books.0.kode_buku', 'CRT-001')
            ->assertJsonPath('books.0.status_badge', 'Tersedia (3 Eksemplar)')
            ->assertJsonStructure([
                'books' => [
                    ['id_buku', 'kode_buku', 'lokasi_rak', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'sinopsis', 'status_peminjaman'],
                ],
                'meta' => ['total_filtered', 'total_all'],
            ]);

        $this->getJson(route('catalog.search', ['tersedia' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'books')
            ->assertJsonPath('books.0.kode_buku', 'CRT-001');

        $this->getJson(route('catalog.search', ['q' => 'IPA-001']))
            ->assertOk()
            ->assertJsonCount(1, 'books')
            ->assertJsonPath('books.0.status_badge', 'Sedang Dipinjam');
    }

    public function test_homepage_shows_dynamic_borrowed_book_stat(): void
    {
        $category = Kategori::create(['nama_kategori' => 'Matematika']);

        Buku::create([
            'id_kategori' => $category->id_kategori,
            'kode_buku' => 'MTK-001',
            'judul' => 'Matematika Hebat',
            'penulis' => 'Budi',
            'tahun_terbit' => 2022,
            'jumlah_total' => 5,
            'jumlah_tersedia' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tersedia (2 Eksemplar)')
            ->assertSee('Buku Sedang Dipinjam')
            ->assertSee('3');
    }

    public function test_book_abstract_modal_payload_and_fallback_work_across_public_and_member_catalogs(): void
    {
        $this->seed(PenggunaSeeder::class);
        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $guru = Pengguna::where('username', 'guru1')->firstOrFail();
        $siswa = Pengguna::where('username', 'siswa1')->firstOrFail();

        $category = Kategori::create(['nama_kategori' => 'Cerita Rakyat']);

        // Admin menambahkan buku dengan Isi / Abstrak lewat form Manajemen Buku
        $this->actingAs($admin)->post(route('books.store'), [
            'id_kategori' => $category->id_kategori,
            'kode_buku' => 'CRT-200',
            'judul' => 'Kancil dan Buaya',
            'penulis' => 'Nusantara',
            'penerbit' => 'Balai Pustaka',
            'tahun_terbit' => 2024,
            'jumlah_total' => 4,
            'abstrak' => 'Kisah kecerdikan kancil saat menyeberangi sungai.',
        ])->assertRedirect(route('books.index'));

        Buku::create([
            'id_kategori' => $category->id_kategori,
            'kode_buku' => 'CRT-201',
            'judul' => 'Buku Tanpa Abstrak',
            'penulis' => 'Anonim',
            'tahun_terbit' => 2023,
            'jumlah_total' => 2,
            'jumlah_tersedia' => 0,
        ]);

        // Katalog Publik (/) & JSON Endpoint
        $this->get('/')
            ->assertOk()
            ->assertSee('Isi / Abstrak')
            ->assertSee('Kisah kecerdikan kancil saat menyeberangi sungai.')
            ->assertSee('Abstrak belum tersedia.')
            ->assertDontSee(route('books.create'), false)
            ->assertDontSee(route('peminjaman.index'), false);

        $this->getJson(route('catalog.search', ['q' => 'Kancil']))
            ->assertOk()
            ->assertJsonPath('books.0.abstrak', 'Kisah kecerdikan kancil saat menyeberangi sungai.');

        $this->getJson(route('catalog.search', ['q' => 'Tanpa Abstrak']))
            ->assertOk()
            ->assertJsonPath('books.0.abstrak', 'Abstrak belum tersedia.');

        // Portal Siswa & Guru (/katalog)
        foreach ([$siswa, $guru] as $member) {
            $this->actingAs($member)
                ->get(route('katalog.index'))
                ->assertOk()
                ->assertSee('Isi / Abstrak')
                ->assertSee('Kisah kecerdikan kancil saat menyeberangi sungai.')
                ->assertSee('Abstrak belum tersedia.');
        }
    }
}
