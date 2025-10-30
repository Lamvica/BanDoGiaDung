<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('wards') && Schema::hasColumn('wards', 'province_code')) {
            // Chỉ chạy change() khi Doctrine DBAL khả dụng, nếu không thì bỏ qua
            if (method_exists(DB::connection(), 'isDoctrineAvailable') && DB::connection()->isDoctrineAvailable()) {
                Schema::table('wards', function (Blueprint $table) {
                    $table->string('province_code', 10)->nullable()->change();
                });
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('wards') && Schema::hasColumn('wards', 'province_code')) {
            if (method_exists(DB::connection(), 'isDoctrineAvailable') && DB::connection()->isDoctrineAvailable()) {
                Schema::table('wards', function (Blueprint $table) {
                    $table->string('province_code', 10)->nullable(false)->change();
                });
            }
        }
    }
};


