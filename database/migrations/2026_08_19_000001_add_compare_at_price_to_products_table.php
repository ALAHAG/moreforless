<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // The "was" price. When set and higher than price, the site shows a
            // discount badge and strikes the original through. This is the
            // standard retail convention and means the discount is derived from
            // real numbers rather than a separately maintained label that can
            // drift out of step with the price.
            $table->decimal('compare_at_price', 8, 2)->nullable()->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('compare_at_price');
        });
    }
};
