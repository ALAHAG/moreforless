<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The site owner's administrator account.
 *
 * The password comes from OWNER_ADMIN_PASSWORD and is never written here:
 * this repository is public, and a committed password — or even its hash —
 * would hand out the admin login.
 *
 * Safe to re-run. The password is set only when the account is created, so a
 * password changed later in the admin is never reverted by seeding.
 */
class AdminUserSeeder extends Seeder
{
    public const EMAIL = 'alahag85@gmail.com';

    public function run(): void
    {
        $user = User::where('email', self::EMAIL)->first();

        if (! $user) {
            $password = (string) env('OWNER_ADMIN_PASSWORD');

            // Skipped rather than thrown, so a fresh `migrate --seed` without
            // the variable still completes.
            if (strlen($password) < 12) {
                $this->command?->warn('Skipped '.self::EMAIL.': set OWNER_ADMIN_PASSWORD (12+ characters) to create it.');

                return;
            }

            $user = new User([
                'email' => self::EMAIL,
                'name' => 'Ala Hag',
                'password' => $password,
            ]);
        }

        $user->role = UserRole::Admin;

        // Not fillable, so it must be written explicitly.
        $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();
    }
}
