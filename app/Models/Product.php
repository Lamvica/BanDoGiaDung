<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'quantity',
        'price',
        'features',
        'image'
    ];

    // Quan hệ 1 sản phẩm thuộc 1 category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Quan hệ 1 sản phẩm có nhiều đánh giá
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Quan hệ với đánh giá đã xác thực
    public function verifiedReviews()
    {
        return $this->hasMany(Review::class)->verified();
    }

    // Tính điểm đánh giá trung bình
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    // Đếm tổng số đánh giá
    public function getTotalReviewsAttribute()
    {
        return $this->reviews()->count();
    }

    // Lấy đánh giá mới nhất
    public function getLatestReviewsAttribute()
    {
        return $this->reviews()->with('user')->latest()->take(5)->get();
    }

    // Kiểm tra user đã đánh giá chưa (theo sản phẩm - giữ nguyên cho tương thích)
    public function hasUserReviewed($userId)
    {
        return $this->reviews()->where('user_id', $userId)->exists();
    }

    // Kiểm tra user đã đánh giá sản phẩm trong đơn hàng cụ thể chưa
    public function hasUserReviewedInOrder($userId, $orderId)
    {
        // Kiểm tra đánh giá theo đơn hàng cụ thể
        $reviewInOrder = $this->reviews()->where('user_id', $userId)->where('order_id', $orderId)->exists();
        
        // Nếu không có đánh giá theo đơn hàng, kiểm tra đánh giá cũ (không có order_id)
        if (!$reviewInOrder) {
            $reviewWithoutOrder = $this->reviews()->where('user_id', $userId)->whereNull('order_id')->exists();
            return $reviewWithoutOrder;
        }
        
        return $reviewInOrder;
    }

    // Quan hệ 1 sản phẩm có thể được nhiều user yêu thích
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    // Kiểm tra user đã yêu thích sản phẩm chưa
    public function isWishlistedBy($userId)
    {
        return $this->wishlists()->where('user_id', $userId)->exists();
    }
}
