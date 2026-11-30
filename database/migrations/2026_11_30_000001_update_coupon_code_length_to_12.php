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
        Schema::table('coupons', function (Blueprint $table) {
            $table->string('code', 12)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('coupon_code', 12)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->string('code', 11)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('coupon_code', 11)->change();
        });
    }
};
