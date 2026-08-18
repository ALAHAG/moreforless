<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminUserCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_administrator_with_a_supplied_password(): void
    {
        $this->artisan('user:admin', [
            '--email' => 'owner@example.com',
            '--name' => 'Site Owner',
            '--password' => 'a-very-long-password',
        ])->assertSuccessful();

        $user = User::where('email', 'owner@example.com')->firstOrFail();

        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertSame('Site Owner', $user->name);
        $this->assertTrue(Hash::check('a-very-long-password', $user->password));
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_it_promotes_an_existing_user_and_keeps_their_name(): void
    {
        User::factory()->viewer()->create([
            'email' => 'existing@example.com',
            'name' => 'Already Here',
        ]);

        $this->artisan('user:admin', [
            '--email' => 'existing@example.com',
            '--password' => 'another-long-password',
        ])->assertSuccessful();

        $user = User::where('email', 'existing@example.com')->firstOrFail();

        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertSame('Already Here', $user->name);
        $this->assertTrue(Hash::check('another-long-password', $user->password));
        $this->assertSame(1, User::where('email', 'existing@example.com')->count());
    }

    public function test_it_rejects_a_short_password(): void
    {
        $this->artisan('user:admin', [
            '--email' => 'weak@example.com',
            '--password' => 'short',
        ])->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'weak@example.com']);
    }

    public function test_it_requires_an_email(): void
    {
        // ADMIN_EMAIL is unset in the test environment.
        $this->artisan('user:admin')->assertFailed();
    }
}
