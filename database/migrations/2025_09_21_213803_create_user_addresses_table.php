<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Tên người nhận
            $table->string('phone'); // Số điện thoại
            $table->string('address'); // Địa chỉ chi tiết
            $table->string('city'); // Thành phố/Tỉnh
            $table->string('district'); // Quận/Huyện
            $table->string('ward')->nullable(); // Phường/Xã
            $table->string('type')->default('home'); // Loại địa chỉ: home, office, other
            $table->boolean('is_default')->default(false); // Địa chỉ mặc định
            $table->text('notes')->nullable(); // Ghi chú thêm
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
        Schema::dropIfExists('user_addresses');
    }
}
