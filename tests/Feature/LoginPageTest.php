<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_displays_updated_theme_and_back_to_catalog_link(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Kembali ke Beranda / Katalog')
            ->assertSee(route('home'), false)
            ->assertSee('#1E3A5F', false)
            ->assertSee('#FAF8F5', false)
            ->assertSee('autocomplete="off"', false)
            ->assertSee('name="username"', false)
            ->assertSee('value=""', false)
            ->assertSee('placeholder="Masukkan username petugas"', false)
            ->assertSee('name="password"', false)
            ->assertSee('placeholder="Masukkan password"', false)
            ->assertSee('autocomplete="new-password"', false)
            ->assertSee('id="togglePassword"', false);
    }

    public function test_petugas_can_authenticate_and_invalid_password_shows_error(): void
    {
        Pengguna::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->from(route('login'))
            ->post(route('login.authenticate'), [
                'username' => 'admin',
                'password' => 'salah123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->post(route('login.authenticate'), [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('dashboard'));
    }
}
