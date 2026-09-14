<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The site owners' administrator accounts.
 *
 * New accounts get the password from OWNER_ADMIN_PASSWORD (via
 * config/site.php); it is never written here: this repository is public, and
 * a committed password — or even its hash — would hand out the admin login.
 * Change it after first signing in.
 *
 * Safe to re-run. The password is set only when an account is created, so a
 * password changed later in the admin is never reverted by seeding. To reset
 * one, use `php artisan user:admin`.
 */
class AdminUserSeeder extends Seeder
{
    /** email => display name */
    public const ADMINS = [
        'alahag85@gmail.com' => 'Ala Hag',
        'prodeakin@gmail.com' => 'Prodeakin',
    ];

    public function run(): void
    {
        foreach (self::ADMINS as $email => $name) {
            $this->seedAdmin($email, $name);
        }
    }

    private function seedAdmin(string $email, string $name): void
    {
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = UserRole::Admin;
            $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();

            // Said out loud: "ran the seeder, still can't log in" is almost
            // always this case, and silence made it look like success.
            $this->command?->warn("{$email} already exists: made administrator, password NOT changed.");
            $this->command?->line("  To set the password: php artisan user:admin --email={$email} --password='...'");

            return;
        }

        $password = (string) config('site.owner_admin_password');

        // Skipped rather than thrown, so a fresh `migrate --seed` without the
        // variable still completes.
        if (strlen($password) < 12) {
            $this->command?->error("Skipped {$email}: OWNER_ADMIN_PASSWORD is missing or under 12 characters.");
            $this->command?->line('  Set it, then run `php artisan optimize` (or redeploy) so the cached config picks it up.');

            return;
        }

        $user = new User([
            'email' => $email,
            'name' => $name,
            'password' => $password,
        ]);
        $user->role = UserRole::Admin;

        // Not fillable, so it must be written explicitly.
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->command?->info("Created administrator {$email}.");
    }
}
