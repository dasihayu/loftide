<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('short_products', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('category')->default('Digital Product');
            $table->unsignedBigInteger('price')->default(0);
            $table->unsignedBigInteger('original_price')->nullable();
            $table->boolean('is_free')->default(false);
            $table->string('thumbnail')->nullable();
            $table->string('badge')->nullable();
            $table->unsignedInteger('stock_left')->nullable();
            $table->unsignedInteger('sold_count')->default(0);
            $table->decimal('rating', 2, 1)->nullable()->default(4.9);
            $table->text('description');
            $table->json('highlights');
            $table->string('delivery_url')->nullable();
            $table->string('whatsapp_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('short_products');
    }
};
