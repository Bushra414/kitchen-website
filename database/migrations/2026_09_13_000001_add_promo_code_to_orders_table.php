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
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'promo_code')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('promo_code')->nullable()->after('discount');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'promo_code')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('promo_code');
            });
        }
    }
};
