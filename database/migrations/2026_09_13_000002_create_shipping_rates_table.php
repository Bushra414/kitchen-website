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
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('shipping_rates')) {
            Schema::create('shipping_rates', function (Blueprint $table) {
                $table->id();
                $table->string('governorate_code')->unique();
                $table->string('name_en');
                $table->string('name_ar');
                $table->decimal('fee', 10, 2)->default(75.00);
                $table->decimal('free_shipping_threshold', 10, 2)->nullable()->default(1000.00);
                $table->boolean('is_active')->default(true);
                $table->integer('estimated_days_min')->default(1);
                $table->integer('estimated_days_max')->default(3);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
        Schema::dropIfExists('settings');
    }
};
