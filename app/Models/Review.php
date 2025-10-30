<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'rating',
        'comment',
        'is_verified',
        'helpful_count'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'rating' => 'integer',
        'helpful_count' => 'integer'
    ];

    // Quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Quan hệ với Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Quan hệ với Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Quan hệ với ReviewHelpful
    public function helpfuls()
    {
        return $this->hasMany(ReviewHelpful::class);
    }

    // Kiểm tra user đã like chưa
    public function isHelpfulByUser($userId)
    {
        return $this->helpfuls()->where('user_id', $userId)->exists();
    }

    // Scope để lấy đánh giá đã xác thực
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    // Scope để lấy đánh giá theo rating
    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    // Scope để sắp xếp theo hữu ích nhất
    public function scopeMostHelpful($query)
    {
        return $query->orderBy('helpful_count', 'desc');
    }

    // Scope để sắp xếp theo mới nhất
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Accessor để format rating
    public function getRatingStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    // Accessor để format ngày tạo
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d/m/Y');
    }
}
