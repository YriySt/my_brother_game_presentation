<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-battery';

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin/content')->assertRedirect('/admin/login');
        $this->get('/admin/media')->assertRedirect('/admin/login');
        $this->put('/admin/content')->assertRedirect('/admin/login');
    }

    public function test_login_page_is_not_indexed(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('noindex', false);
    }

    public function test_admin_can_sign_in(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->post('/admin/login', ['email' => $user->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->from('/admin/login')
            ->post('/admin/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_account_is_locked_after_five_failed_attempts(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        foreach (range(1, 5) as $attempt) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong-password']);
        }

        // Even the right password is refused while the lock is active.
        $this->post('/admin/login', ['email' => $user->email, 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_signed_in_admin_skips_the_login_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_sign_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
