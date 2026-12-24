<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBukuFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_buku_page_filters_by_category_and_search_combined(): void
    {
        $admin = Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $catCerita = Kategori::create(['nama_kategori' => 'Cerita Rakyat']);
        $catMath = Kategori::create(['nama_kategori' => 'Matematika']);

        Buku::create([
            'id_kategori' => $catCerita->id_kategori,
            'kode_buku' => 'CRT-001',
            'judul' => 'Malin Kundang',
            'penulis' => 'Tim Redaksi',
            'tahun_terbit' => 2019,
            'jumlah_total' => 3,
            'jumlah_tersedia' => 3,
        ]);

        Buku::create([
            'id_kategori' => $catCerita->id_kategori,
            'kode_buku' => 'CRT-002',
            'judul' => 'Sangkuriang',
            'penulis' => 'Dian Rahayu',
            'tahun_terbit' => 2020,
            'jumlah_total' => 3,
            'jumlah_tersedia' => 3,
        ]);

        Buku::create([
            'id_kategori' => $catMath->id_kategori,
            'kode_buku' => 'MTK-001',
            'judul' => 'Matematika Kelas 5',
            'penulis' => 'Tim Erlangga',
            'tahun_terbit' => 2022,
            'jumlah_total' => 6,
            'jumlah_tersedia' => 6,
        ]);

        // 1. All books on /buku + option uses id_kategori
        $this->actingAs($admin)
            ->get(route('buku.index'))
            ->assertOk()
            ->assertSee('3 data buku ditemukan')
            ->assertSee('value="'.$catCerita->id_kategori.'"', false)
            ->assertSee('Malin Kundang')
            ->assertSee('Matematika Kelas 5');

        // 2. Category filter only
        $this->actingAs($admin)
            ->get(route('buku.index', ['kategori' => $catCerita->id_kategori]))
            ->assertOk()
            ->assertSee('2 data buku ditemukan')
            ->assertSee('Malin Kundang')
            ->assertSee('Sangkuriang')
            ->assertDontSee('Matematika Kelas 5');

        // 3. Combined category + search via AJAX JSON
        $ajaxResponse = $this->actingAs($admin)
            ->getJson(route('buku.index', [
                'kategori' => $catCerita->id_kategori,
                'q' => 'Dian',
            ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $ajaxResponse->assertOk()
            ->assertJson([
                'total' => 1,
                'total_label' => '1 data buku ditemukan',
                'has_filter' => true,
            ]);

        $tbodyHtml = $ajaxResponse->json('tbody_html');
        $this->assertStringContainsString('Sangkuriang', $tbodyHtml);
        $this->assertStringNotContainsString('Malin Kundang', $tbodyHtml);
        $this->assertStringNotContainsString('Matematika Kelas 5', $tbodyHtml);
    }
}
