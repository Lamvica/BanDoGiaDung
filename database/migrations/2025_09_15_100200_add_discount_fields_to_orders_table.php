<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('coupon_code')->nullable()->after('notes');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('coupon_code');
            $table->decimal('shipping_fee', 12, 2)->nullable()->after('discount_amount');
            $table->decimal('grand_total', 12, 2)->nullable()->after('shipping_fee');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['coupon_code', 'discount_amount', 'shipping_fee', 'grand_total']);
        });
    }
};


