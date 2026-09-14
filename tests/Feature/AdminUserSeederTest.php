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

    private const OWNER = 'alahag85@gmail.com';

    public function test_it_creates_every_owner_as_a_verified_administrator(): void
    {
        config(['site.owner_admin_password' => 'a-long-enough-password']);

        $this->seed(AdminUserSeeder::class);

        foreach (array_keys(AdminUserSeeder::ADMINS) as $email) {
            $user = User::where('email', $email)->firstOrFail();
            $this->assertSame(UserRole::Admin, $user->role);
            $this->assertNotNull($user->email_verified_at);
            $this->assertTrue(Hash::check('a-long-enough-password', $user->password));
        }
    }

    public function test_it_skips_without_a_usable_password(): void
    {
        config(['site.owner_admin_password' => 'short']);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => self::OWNER]);
    }

    public function test_re_running_never_resets_a_changed_password(): void
    {
        config(['site.owner_admin_password' => 'a-long-enough-password']);
        $this->seed(AdminUserSeeder::class);

        User::where('email', self::OWNER)->firstOrFail()
            ->update(['password' => 'changed-in-the-admin', 'role' => UserRole::Viewer]);

        $this->seed(AdminUserSeeder::class);

        $user = User::where('email', self::OWNER)->firstOrFail();
        $this->assertTrue(Hash::check('changed-in-the-admin', $user->password));
        $this->assertSame(UserRole::Admin, $user->role);
    }

    public function test_the_user_admin_command_resets_the_password_of_a_seeded_owner(): void
    {
        config(['site.owner_admin_password' => 'a-long-enough-password']);
        $this->seed(AdminUserSeeder::class);

        $this->artisan('user:admin', ['--email' => self::OWNER, '--password' => 'Ala***Hag-example-99'])
            ->assertSuccessful();

        $this->assertTrue(Hash::check(
            'Ala***Hag-example-99',
            User::where('email', self::OWNER)->value('password')
        ));
    }
}
