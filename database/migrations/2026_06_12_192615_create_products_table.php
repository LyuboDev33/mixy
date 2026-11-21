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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Product information
            $table->string('name');
            $table->string('sku')->unique();
            $table->string('slug')->unique();
            $table->text('description');
            $table->integer('discount')->nullable();

            // Inventory
            $table->unsignedInteger('stock')->default(1);


            // Pricing
            $table->decimal('purchase_price', 10, 2);
            $table->decimal('retailer_price', 10, 2);
            $table->decimal('price', 10, 2);

            // Additional information
            $table->text('video_link')->nullable();

            // Category
            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            // Images
            $table->string('main_image');
            $table->json('gallery');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
