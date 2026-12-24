<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_the_library_and_login_link(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Perpustakaan SD Negeri 1 Bantar')
            ->assertSee(route('login'), false)
            ->assertSee('Cari buku favoritmu');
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
}
