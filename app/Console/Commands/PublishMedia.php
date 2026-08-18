<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PublishMedia extends Command
{
    protected $signature = 'media:publish
                            {--from=public : Disk to copy from}
                            {--to= : Disk to copy to (defaults to site.media_disk)}
                            {--force : Overwrite files that already exist on the target}';

    protected $description = 'Copy stored images between disks (user uploads; bundled seed artwork is published by SiteContentSeeder)';

    public function handle(): int
    {
        $from = Storage::disk($this->option('from'));
        $toName = $this->option('to') ?: config('site.media_disk');
        $to = Storage::disk($toName);

        if ($this->option('from') === $toName) {
            $this->error("Source and target are the same disk ({$toName}). Nothing to do.");

            return self::FAILURE;
        }

        $files = collect($from->allFiles())
            // .gitignore placeholders and dotfiles are not media.
            ->reject(fn (string $path) => str_starts_with(basename($path), '.'));

        if ($files->isEmpty()) {
            $this->warn('No files found on the source disk.');

            return self::SUCCESS;
        }

        $this->info("Copying {$files->count()} file(s) from [{$this->option('from')}] to [{$toName}]...");

        $copied = $skipped = 0;

        foreach ($files as $path) {
            if (! $this->option('force') && $to->exists($path)) {
                $this->line("  skip    {$path} (already present)");
                $skipped++;

                continue;
            }

            $stream = $from->readStream($path);

            if ($stream === null) {
                $this->error("  FAILED  {$path} (could not read)");

                continue;
            }

            $to->writeStream($path, $stream);

            if (is_resource($stream)) {
                fclose($stream);
            }

            $this->line("  copied  {$path}");
            $copied++;
        }

        $this->newLine();
        $this->info("Done. {$copied} copied, {$skipped} skipped.");

        return self::SUCCESS;
    }
}
