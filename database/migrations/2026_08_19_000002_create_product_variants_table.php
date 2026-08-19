<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->string('sku')->nullable()->unique();

            // Plain columns rather than a generic option/value system: the range
            // varies on exactly these two axes, and a matrix would be machinery
            // without payoff. Another axis can be added later if it is ever real.
            $table->string('size')->nullable();
            $table->string('colour')->nullable();

            // All nullable overrides — the product's own values apply otherwise,
            // so a variant only carries what actually differs.
            $table->decimal('retail_price', 8, 2)->nullable();
            $table->decimal('compare_at_price', 8, 2)->nullable();
            $table->decimal('wholesale_price', 8, 2)->nullable();

            // Deliberately a boolean, not a stock count. Nothing decrements a
            // number without an order system, so it would drift and mislead
            // buyers. Numeric stock belongs with ordering.
            $table->boolean('is_available')->default(true);

            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            // One row per size/colour combination.
            $table->unique(['product_id', 'size', 'colour']);
            $table->index(['product_id', 'is_available', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
