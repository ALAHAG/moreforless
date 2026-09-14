<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $this->setPassword(null);

        parent::tearDown();
    }

    /** env() reads all three, and a local .env may already have set one. */
    private function setPassword(?string $password): void
    {
        foreach (['_ENV', '_SERVER'] as $global) {
            if ($password === null) {
                unset($GLOBALS[$global]['OWNER_ADMIN_PASSWORD']);
            } else {
                $GLOBALS[$global]['OWNER_ADMIN_PASSWORD'] = $password;
            }
        }

        putenv($password === null ? 'OWNER_ADMIN_PASSWORD' : "OWNER_ADMIN_PASSWORD={$password}");
    }

    public function test_it_creates_the_owner_as_a_verified_administrator(): void
    {
        $this->setPassword('a-long-enough-password');

        $this->seed(AdminUserSeeder::class);

        $user = User::where('email', AdminUserSeeder::EMAIL)->firstOrFail();
        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('a-long-enough-password', $user->password));
    }

    public function test_it_skips_without_a_usable_password(): void
    {
        $this->setPassword('short');

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => AdminUserSeeder::EMAIL]);
    }

    public function test_re_running_never_resets_a_changed_password(): void
    {
        $this->setPassword('a-long-enough-password');
        $this->seed(AdminUserSeeder::class);

        User::where('email', AdminUserSeeder::EMAIL)->firstOrFail()
            ->update(['password' => 'changed-in-the-admin', 'role' => UserRole::Viewer]);

        $this->seed(AdminUserSeeder::class);

        $user = User::where('email', AdminUserSeeder::EMAIL)->firstOrFail();
        $this->assertTrue(Hash::check('changed-in-the-admin', $user->password));
        $this->assertSame(UserRole::Admin, $user->role);
    }
}
