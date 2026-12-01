<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'a-long-enough-password';

    public function test_it_creates_an_admin(): void
    {
        $this->artisan('admin:create', ['--name' => 'Ada', '--email' => 'ada@example.com'])
            ->expectsQuestion('Password', self::PASSWORD)
            ->expectsQuestion('Repeat password', self::PASSWORD)
            ->assertSuccessful();

        $user = User::where('email', 'ada@example.com')->sole();
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
    }

    public function test_passwords_must_match(): void
    {
        $this->artisan('admin:create', ['--name' => 'Ada', '--email' => 'ada@example.com'])
            ->expectsQuestion('Password', self::PASSWORD)
            ->expectsQuestion('Repeat password', 'something-else-entirely')
            ->assertFailed();

        $this->assertSame(0, User::count());
    }

    public function test_short_passwords_are_refused(): void
    {
        $this->artisan('admin:create', ['--name' => 'Ada', '--email' => 'ada@example.com'])
            ->expectsQuestion('Password', 'short')
            ->expectsQuestion('Repeat password', 'short')
            ->assertFailed();

        $this->assertSame(0, User::count());
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->artisan('admin:create', ['--name' => 'Ada', '--email' => 'ada@example.com'])
            ->expectsQuestion('Password', self::PASSWORD)
            ->expectsQuestion('Repeat password', self::PASSWORD)
            ->assertFailed();
    }
}
