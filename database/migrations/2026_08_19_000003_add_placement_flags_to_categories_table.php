<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Where a category appears. Three placements rather than two,
            // because the home page has two distinct treatments: a compact card
            // in the range grid, and a large alternating feature block. Adding
            // six feature blocks would make the home page enormous, so the two
            // are controlled separately.
            $table->boolean('show_in_menu')->default(true)->after('sort_order');
            $table->boolean('show_on_home')->default(true)->after('show_in_menu');
            $table->boolean('show_as_feature')->default(false)->after('show_on_home');
        });

        // The three original categories keep their full-width feature blocks.
        DB::table('categories')
            ->whereIn('slug', ['women', 'men', 'kids'])
            ->update(['show_as_feature' => true]);

        // Adding a category should not mean writing four paragraphs first — a
        // "Sale" or "Holiday" category may only ever need a name and an image.
        Schema::table('categories', function (Blueprint $table) {
            $table->string('eyebrow')->nullable()->change();
            $table->string('heading')->nullable()->change();
            $table->text('intro')->nullable()->change();
            $table->string('card_description')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['show_in_menu', 'show_on_home', 'show_as_feature']);
        });
    }
};
