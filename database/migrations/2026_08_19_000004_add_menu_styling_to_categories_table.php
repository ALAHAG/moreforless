<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Optional accent for the navigation link, so a campaign category
            // like "Sale" can stand out. Null means it inherits the normal
            // menu styling.
            $table->string('menu_colour', 9)->nullable()->after('show_as_feature');

            // Renders the link as a filled pill in that colour rather than
            // just recolouring the text. Far more eye-catching, and the text
            // colour is chosen automatically for contrast.
            $table->boolean('menu_highlight')->default(false)->after('menu_colour');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['menu_colour', 'menu_highlight']);
        });
    }
};
