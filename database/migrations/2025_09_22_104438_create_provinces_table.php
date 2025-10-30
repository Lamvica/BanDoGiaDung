<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('provinces')) {
            return; // Bảng đã được tạo ở migration trước đó
        }
        Schema::create('provinces', function (Blueprint $table) {
            $table->string('code', 10)->primary();
            $table->string('name', 100);
            $table->string('name_en', 100)->nullable();
            $table->string('full_name', 200);
            $table->string('full_name_en', 200)->nullable();
            $table->string('code_name', 50)->nullable();
            $table->string('administrative_unit_id', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('provinces')) {
            Schema::dropIfExists('provinces');
        }
    }
}
