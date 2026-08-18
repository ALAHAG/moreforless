<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    // Deliberately NOT using WithoutModelEvents: Setting relies on its saved()
    // hook to invalidate the settings cache when re-seeding an existing site.

    public function run(): void
    {
        // Never let a production database end up with the development password.
        if (app()->isProduction() && blank(env('ADMIN_PASSWORD'))) {
            throw new RuntimeException(
                'Refusing to seed: set ADMIN_PASSWORD in .env before seeding in production.'
            );
        }

        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@moreforless.com.au')],
            [
                'name' => 'More For Less Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'role' => UserRole::Admin,
            ]
        );

        // Not fillable, so it must be written explicitly.
        $admin->forceFill(["email_verified_at" => now()])->save();

        $this->call([
            SiteContentSeeder::class,
            // Placeholder products and slides — delete this line once real content exists.
            DemoContentSeeder::class,
        ]);

        Cache::forget(Setting::CACHE_KEY);
    }
}
