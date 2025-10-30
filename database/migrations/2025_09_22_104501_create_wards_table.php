<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->string('code', 10)->primary();
            $table->string('name', 100);
            $table->string('name_en', 100)->nullable();
            $table->string('full_name', 200);
            $table->string('full_name_en', 200)->nullable();
            $table->string('code_name', 50)->nullable();
            $table->string('province_code', 10);
            $table->string('district_code', 10)->nullable();
            $table->string('administrative_unit_id', 10)->nullable();
            $table->timestamps();

            $table->index(['province_code', 'district_code', 'name']);
            $table->foreign('province_code')->references('code')->on('provinces')->onDelete('cascade');
            $table->foreign('district_code')->references('code')->on('districts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wards');
    }
}
