<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The site owner's administrator account.
 *
 * The password comes from OWNER_ADMIN_PASSWORD (via config/site.php) and is
 * never written here: this repository is public, and a committed password —
 * or even its hash — would hand out the admin login.
 *
 * Safe to re-run. The password is set only when the account is created, so a
 * password changed later in the admin is never reverted by seeding. To reset
 * it, use `php artisan user:admin`.
 */
class AdminUserSeeder extends Seeder
{
    public const EMAIL = 'alahag85@gmail.com';

    public function run(): void
    {
        $user = User::where('email', self::EMAIL)->first();

        if ($user) {
            $user->role = UserRole::Admin;
            $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();

            // Said out loud: "ran the seeder, still can't log in" is almost
            // always this case, and silence made it look like success.
            $this->command?->warn(self::EMAIL.' already exists: made administrator, password NOT changed.');
            $this->command?->line('  To set the password: php artisan user:admin --email='.self::EMAIL." --password='...'");

            return;
        }

        $password = (string) config('site.owner_admin_password');

        // Skipped rather than thrown, so a fresh `migrate --seed` without the
        // variable still completes.
        if (strlen($password) < 12) {
            $this->command?->error('Skipped '.self::EMAIL.': OWNER_ADMIN_PASSWORD is missing or under 12 characters.');
            $this->command?->line('  Set it, then run `php artisan optimize` (or redeploy) so the cached config picks it up.');

            return;
        }

        $user = new User([
            'email' => self::EMAIL,
            'name' => 'Ala Hag',
            'password' => $password,
        ]);
        $user->role = UserRole::Admin;

        // Not fillable, so it must be written explicitly.
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->command?->info('Created administrator '.self::EMAIL.'.');
    }
}
