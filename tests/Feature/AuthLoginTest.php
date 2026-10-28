<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_a_password_visibility_toggle(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lihat kata sandi')
            ->assertSee('showPassword ? \'text\' : \'password\'', false)
            ->assertSee('type="button"', false);
    }

    public function test_database_seeder_creates_a_verified_admin_account(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@admin.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue(Hash::check('admin123', $admin->password));

        $this->post(route('login.store'), [
            'email' => 'admin@admin.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }
}
