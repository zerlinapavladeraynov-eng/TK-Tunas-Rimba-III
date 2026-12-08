<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginLandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_root_is_beranda_with_topbar_masuk_and_daftar(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('data-login-open', false)
            ->assertSee('Daftar')
            ->assertSee('trLoginModal', false);
    }

    public function test_old_login_urls_open_modal_on_beranda(): void
    {
        $this->get('/login/admin')->assertRedirect(route('home'))->assertSessionHas('open_login', 'admin');
        $this->get('/login/orang-tua')->assertRedirect(route('home'))->assertSessionHas('open_login', 'orang_tua');
    }

    public function test_beranda_uses_left_sidebar_with_real_stats(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('tr-sidebar', false)
            ->assertSee('Tempat tumbuh, belajar, dan bermain bersama.')
            ->assertDontSee('tr-navbar', false);
    }

    public function test_login_per_role_and_logout_returns_to_login(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->post('/login', ['email' => $admin->email, 'password' => 'wrong', 'portal' => 'admin'])
            ->assertSessionHas('error');

        $this->actingAs($admin)->get('/login/admin')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->post('/logout')->assertRedirect(route('home'));
    }
}
