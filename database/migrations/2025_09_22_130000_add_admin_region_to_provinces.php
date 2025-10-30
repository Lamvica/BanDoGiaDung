<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('provinces') && !Schema::hasColumn('provinces', 'administrative_region_id')) {
            Schema::table('provinces', function (Blueprint $table) {
                $table->integer('administrative_region_id')->nullable()->after('administrative_unit_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('provinces') && Schema::hasColumn('provinces', 'administrative_region_id')) {
            Schema::table('provinces', function (Blueprint $table) {
                $table->dropColumn('administrative_region_id');
            });
        }
    }
};


