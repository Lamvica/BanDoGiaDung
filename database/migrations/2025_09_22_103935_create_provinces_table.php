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
        Schema::create('provinces', function (Blueprint $table) {
            $table->string('code', 10)->primary(); // Mã tỉnh/thành phố
            $table->string('name', 100); // Tên tỉnh/thành phố
            $table->string('name_en', 100)->nullable(); // Tên tiếng Anh
            $table->string('full_name', 200); // Tên đầy đủ
            $table->string('full_name_en', 200)->nullable(); // Tên đầy đủ tiếng Anh
            $table->string('code_name', 50)->nullable(); // Mã tên
            $table->string('administrative_unit_id', 10)->nullable(); // Mã đơn vị hành chính
            $table->timestamps();
            
            // Index
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('provinces');
    }
}
