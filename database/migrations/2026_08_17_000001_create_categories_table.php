<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('eyebrow');
            $table->string('heading');
            $table->text('intro');
            $table->string('card_description');
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            // The three title/description tiles shown beside the section image.
            $table->json('highlight_cards')->nullable();
            // Layout flags carried over from the original ClothingSection props.
            $table->boolean('reverse')->default(false);
            $table->boolean('muted')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
