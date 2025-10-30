<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('wards')) {
            try {
                DB::statement("ALTER TABLE `wards` MODIFY `province_code` varchar(10) NULL");
            } catch (\Throwable $e) {
                // ignore if already nullable or column missing
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('wards')) {
            try {
                DB::statement("ALTER TABLE `wards` MODIFY `province_code` varchar(10) NOT NULL");
            } catch (\Throwable $e) {
                // ignore
            }
        }
    }
};




