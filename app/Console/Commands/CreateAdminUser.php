<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    protected $signature = 'user:admin
                            {--email= : Email address (defaults to ADMIN_EMAIL)}
                            {--name= : Display name}
                            {--password= : Password; omit to generate a strong one}';

    protected $description = 'Create an administrator, or promote and reset the password of an existing user';

    public function handle(): int
    {
        $email = $this->option('email') ?: env('ADMIN_EMAIL');

        if (blank($email)) {
            $this->error('No email given. Pass --email=you@example.com or set ADMIN_EMAIL.');

            return self::FAILURE;
        }

        $password = $this->option('password') ?: env('ADMIN_PASSWORD');
        $generated = false;

        if (blank($password)) {
            // 24 chars of base64-ish entropy; shown once, never stored in plain text.
            $password = Str::password(24);
            $generated = true;
        }

        if (strlen($password) < 12) {
            $this->error('Password must be at least 12 characters.');

            return self::FAILURE;
        }

        $existing = User::where('email', $email)->first();

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('name') ?: ($existing->name ?? 'Administrator'),
                'password' => Hash::make($password),
                'role' => UserRole::Admin,
            ]
        );

        // email_verified_at is not in the model fillable list, so mass
        // assignment silently drops it. Set it explicitly.
        $user->forceFill(["email_verified_at" => now()])->save();

        $this->newLine();
        $this->info($existing ? 'Existing user promoted to administrator.' : 'Administrator created.');
        $this->line("  email: <options=bold>{$user->email}</>");

        if ($generated) {
            $this->line("  password: <options=bold>{$password}</>");
            $this->newLine();
            $this->warn('This password is shown once and cannot be recovered. Save it now.');
        } else {
            $this->line('  password: (the one you supplied)');
        }

        $this->newLine();
        $this->line('Sign in at '.rtrim(config('app.url'), '/').'/admin');

        return self::SUCCESS;
    }
}
