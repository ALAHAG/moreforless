<?php

use Database\Seeders\CatalogueSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Adds the first real product range to an existing site.
     *
     * A migration rather than a deploy-time seeder so it runs exactly once:
     * a product an editor deletes afterwards stays deleted.
     *
     * On a fresh install the categories do not exist yet at this point — they
     * are seeded after migrating — so this finds nothing to attach to, and
     * DatabaseSeeder adds the range instead.
     */
    public function up(): void
    {
        (new CatalogueSeeder)->run();
    }

    public function down(): void
    {
        // Deliberately empty: by now the products may have been edited, given
        // variants or linked from elsewhere, and silently deleting a live
        // catalogue is worse than leaving it.
    }
};
