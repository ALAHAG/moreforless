<?php

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Go live: the product range is in, so lift the launch-page hold.
     *
     * Runs once. The switch stays in the admin under Site content, so the
     * holding page can still be turned back on without a deploy.
     *
     * Only on a site that already has content. A fresh install has no
     * categories at this point — they are seeded after migrating — and keeps
     * the holding page on by default until someone decides to launch it.
     */
    public function up(): void
    {
        if (Category::query()->exists()) {
            Setting::put('site.coming_soon', false);
        }
    }

    public function down(): void
    {
        Setting::put('site.coming_soon', true);
    }
};
