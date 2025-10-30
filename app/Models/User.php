<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_activity' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    // Quan hệ 1 user có nhiều đánh giá
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Quan hệ 1 user có nhiều sản phẩm yêu thích
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    // Quan hệ 1 user có nhiều địa chỉ giao hàng
    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    // Lấy địa chỉ mặc định
    public function defaultAddress()
    {
        return $this->hasOne(UserAddress::class)->where('is_default', true);
    }

    /**
     * Kiểm tra xem user có thể đánh giá sản phẩm không
     * Chỉ được đánh giá khi đã mua hàng và đơn hàng có trạng thái 'delivered'
     */
    public function canReviewProduct($productId)
    {
        // Tìm đơn hàng đã giao hàng có chứa sản phẩm này
        $deliveredOrder = $this->orders()
            ->where('status', 'delivered')
            ->whereHas('items', function($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->first();

        return $deliveredOrder !== null;
    }

    /**
     * Lấy danh sách sản phẩm user có thể đánh giá
     */
    public function getReviewableProducts()
    {
        $deliveredOrders = $this->orders()->where('status', 'delivered')->get();
        $products = collect();

        foreach ($deliveredOrders as $order) {
            $products = $products->merge($order->getReviewableProducts());
        }

        return $products->unique('id');
    }

    /**
     * Kiểm tra xem user có đang online không
     * Online nếu last_activity trong vòng 5 phút
     */
    public function isOnline()
    {
        if (!$this->last_activity) {
            return false;
        }
        
        return $this->last_activity->isAfter(now()->subMinutes(5));
    }

    /**
     * Cập nhật thời gian hoạt động cuối
     */
    public function updateLastActivity()
    {
        $this->update(['last_activity' => now()]);
    }

    /**
     * Lấy trạng thái hoạt động dạng text
     */
    public function getActivityStatusAttribute()
    {
        if ($this->isOnline()) {
            return 'Đang hoạt động';
        }
        
        if (!$this->last_activity) {
            return 'Chưa hoạt động';
        }
        
        $diff = $this->last_activity->diffForHumans();
        return "Hoạt động {$diff}";
    }
}
