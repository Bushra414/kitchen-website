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
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('material_en')->nullable();
            $table->string('material_ar')->nullable();
            $table->string('brand_en')->default('Ebadah Company');
            $table->string('brand_ar')->default('شركة عباده للأجهزة الكهربائية');
            $table->string('badge_en')->nullable();
            $table->string('badge_ar')->nullable();
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('specs')->nullable();
            $table->integer('stock')->default(15);
            $table->decimal('rating', 2, 1)->default(4.9);
            $table->integer('review_count')->default(25);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_atelier')->default(false);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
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
