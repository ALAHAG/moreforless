<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Additional photos, grouped by colour:
            //   [{ "colour": null, "images": [...] }, { "colour": "Navy", ... }]
            // A null colour means the images apply to every colour.
            //
            // JSON rather than a product_images table because the admin is a
            // repeater of colour -> multiple images, which allows bulk upload
            // with drag-to-reorder; images are never queried independently of
            // their product. image_path remains the cover.
            $table->json('gallery')->nullable()->after('image_alt');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });
    }
};
