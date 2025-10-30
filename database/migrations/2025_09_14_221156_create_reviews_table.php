<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('rating'); // 1-5 sao
            $table->text('comment')->nullable(); // Bình luận chi tiết
            $table->boolean('is_verified')->default(false); // Đánh giá đã xác thực
            $table->integer('helpful_count')->default(0); // Số lượt like
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            
            // Unique constraint: 1 user chỉ đánh giá 1 sản phẩm 1 lần
            $table->unique(['user_id', 'product_id']);
            
            // Index để tối ưu query
            $table->index(['product_id', 'rating']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reviews');
    }
}
