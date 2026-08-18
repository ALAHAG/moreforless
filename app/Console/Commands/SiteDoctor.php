<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\HeroSlide;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class SiteDoctor extends Command
{
    protected $signature = 'site:doctor';

    protected $description = 'Check that this environment is configured correctly, and that the images the database references actually exist';

    private int $failures = 0;

    public function handle(): int
    {
        $this->newLine();
        $this->line('Environment: <options=bold>'.app()->environment().'</>');
        $this->newLine();

        $this->checkEnvironment();
        $this->checkDatabase();
        $this->checkMediaDisk();
        $this->checkReferencedImages();
        $this->checkMail();

        $this->newLine();

        if ($this->failures > 0) {
            $this->error("{$this->failures} problem(s) found.");

            return self::FAILURE;
        }

        $this->info('All checks passed.');

        return self::SUCCESS;
    }

    private function good(string $label, string $detail = ''): void
    {
        $this->line("  <fg=green>OK</>    {$label}".($detail ? "  <fg=gray>{$detail}</>" : ''));
    }

    private function bad(string $label, string $fix): void
    {
        $this->failures++;
        $this->line("  <fg=red>FAIL</>  {$label}");
        $this->line("        <fg=yellow>{$fix}</>");
    }

    private function note(string $label, string $detail): void
    {
        $this->line("  <fg=yellow>WARN</>  {$label}");
        $this->line("        <fg=gray>{$detail}</>");
    }

    private function checkEnvironment(): void
    {
        if (app()->isProduction() && config('app.debug')) {
            $this->bad('APP_DEBUG is on in production', 'Set APP_DEBUG=false — it leaks stack traces and environment values.');
        } else {
            $this->good('APP_DEBUG', config('app.debug') ? 'on (non-production)' : 'off');
        }

        $url = (string) config('app.url');

        if ($url === '' || str_contains($url, 'localhost') || str_contains($url, '127.0.0.1')) {
            app()->isProduction()
                ? $this->bad('APP_URL is not a real URL', "Currently [{$url}]. Canonical tags, og: tags, the sitemap and image URLs all derive from it.")
                : $this->good('APP_URL', $url);
        } elseif (app()->isProduction() && ! str_starts_with($url, 'https://')) {
            $this->bad('APP_URL is not https', "Currently [{$url}].");
        } else {
            $this->good('APP_URL', $url);
        }

        if (app()->isProduction() && ! config('session.secure')) {
            $this->bad('SESSION_SECURE_COOKIE is off', 'Set SESSION_SECURE_COOKIE=true so the session cookie is HTTPS-only.');
        }
    }

    private function checkDatabase(): void
    {
        $driver = config('database.default');

        if (app()->isProduction() && $driver === 'sqlite') {
            $this->bad('Database is sqlite in production', 'Set DB_CONNECTION=mysql and DB_DATABASE, then redeploy to rebuild the config cache.');

            return;
        }

        try {
            DB::connection()->getPdo();
            $this->good('Database', $driver.' / '.DB::connection()->getDatabaseName());
        } catch (Throwable $e) {
            $this->bad('Cannot connect to the database', $e->getMessage());
        }
    }

    private function checkMediaDisk(): void
    {
        $disk = config('site.media_disk');

        if (app()->isProduction() && $disk === 'public') {
            if (config('site.allow_local_media_in_production')) {
                $this->note(
                    'MEDIA_DISK is "public" in production (acknowledged)',
                    'Correct on a persistent disk. On an ephemeral host (Laravel Cloud) editor uploads '
                    .'are lost on every deploy — only the bundled seed artwork is restored, and only if '
                    .'seeding runs as part of the deploy.'
                );
            } else {
                $this->bad(
                    'MEDIA_DISK is "public" in production',
                    'On a host with an ephemeral filesystem (Laravel Cloud) images 404 and uploads are lost on every deploy. '
                    .'Set MEDIA_DISK=s3. If this host has a persistent disk, or you accept the trade-off, set MEDIA_ALLOW_LOCAL=true.'
                );
            }
        } else {
            $this->good('MEDIA_DISK', (string) $disk);
        }

        if ($disk === 's3' && blank(config('filesystems.disks.s3.url'))) {
            $this->bad('AWS_URL is not set', 'Image src, og:image and JSON-LD are built from it. Set it to the bucket or CDN base URL.');
        }

        // The public disk is only reachable through the storage symlink.
        // file_exists(), not is_link()/is_dir(): Windows junctions — which is what
        // storage:link creates there — report false for both.
        if ($disk === "public" && ! file_exists(public_path("storage"))) {
            $this->bad(
                'public/storage link is missing',
                'Images will 404 even when the files exist. Run: php artisan storage:link'
            );
        }
    }

    private function checkReferencedImages(): void
    {
        $paths = collect([
            setting('site.logo'),
            setting('statement.image'),
        ])
            ->merge(Category::pluck('image_path'))
            ->merge(HeroSlide::pluck('image_path'))
            ->merge(HeroSlide::pluck('image_mobile_path'))
            ->filter()
            ->unique();

        if ($paths->isEmpty()) {
            $this->note('No images referenced yet', 'Has the site been seeded?');

            return;
        }

        $missing = $paths->reject(fn (string $p) => media_disk()->exists($p));

        if ($missing->isEmpty()) {
            $this->good('Referenced images', $paths->count().' present on the media disk');
        } else {
            $this->bad(
                $missing->count().' referenced image(s) missing from the media disk',
                'Missing: '.$missing->implode(', ').'  —  run: php artisan db:seed --class=SiteContentSeeder --force'
            );
        }
    }

    private function checkMail(): void
    {
        $mailer = config('mail.default');

        if (app()->isProduction() && in_array($mailer, ['log', 'array'], true)) {
            $this->bad("Mailer is [{$mailer}] in production", 'Contact form enquiries are silently discarded. Configure a real transport.');
        } else {
            $this->good('Mailer', (string) $mailer);
        }
    }
}
