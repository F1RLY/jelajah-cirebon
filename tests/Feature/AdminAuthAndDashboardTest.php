<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Culture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdminAuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard_stats(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@jelajahcirebon.id',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        $category = Category::factory()->create(['type' => 'culture']);
        Culture::factory()->create(['category_id' => $category->id, 'status' => 'published']);
        Article::factory()->create(['title' => 'Berita Cirebon', 'status' => 'published']);

        $this->get(route('admin.login'))->assertOk();

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee('Berita Cirebon')
            ->assertSee('Budaya')
            ->assertSee('Destinasi');
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@jelajahcirebon.id',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'admin@jelajahcirebon.id',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_login_to_admin(): void
    {
        User::factory()->create([
            'email' => 'visitor@jelajahcirebon.id',
            'password' => 'secret123',
            'role' => 'visitor',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'visitor@jelajahcirebon.id',
                'password' => 'secret123',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_logout(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_request_and_reset_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->get(route('admin.password.request'))->assertOk();

        $this->post(route('admin.password.email'), [
            'email' => $admin->email,
        ])->assertSessionHas('status');

        $token = Password::createToken($admin);

        $this->get(route('password.reset', ['token' => $token, 'email' => $admin->email]))
            ->assertOk();

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('new-password-123', $admin->fresh()->password));
    }
}
