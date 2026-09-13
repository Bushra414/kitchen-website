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
        Schema::table('products', function (Blueprint $table) {
            $table->index(['is_active', 'is_featured'], 'idx_products_active_featured');
            $table->index(['is_active', 'category_id'], 'idx_products_active_category');
            $table->index(['is_active', 'is_atelier'], 'idx_products_active_atelier');
            $table->index(['is_active', 'rating'], 'idx_products_active_rating');
        });

        Schema::table('deals', function (Blueprint $table) {
            $table->index(['is_active', 'starts_at', 'ends_at'], 'idx_deals_active_dates');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->index(['is_active', 'starts_at', 'ends_at'], 'idx_promotions_active_dates');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['order_id', 'product_id'], 'idx_order_items_order_product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_active_featured');
            $table->dropIndex('idx_products_active_category');
            $table->dropIndex('idx_products_active_atelier');
            $table->dropIndex('idx_products_active_rating');
        });

        Schema::table('deals', function (Blueprint $table) {
            $table->dropIndex('idx_deals_active_dates');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropIndex('idx_promotions_active_dates');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_order_items_order_product');
        });
    }
};
