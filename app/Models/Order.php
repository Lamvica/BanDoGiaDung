<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'shipping_address',
        'phone',
        'notes',
        'payment_method',
        'payment_status',
        'shipping_status',
        // Discounts and shipping
        'coupon_code',
        'discount_amount',
        'shipping_fee',
        'grand_total',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusTextAttribute()
    {
        $statusMap = [
            'pending' => 'Chờ xử lý',
            'processing' => 'Đang xử lý',
            'shipped' => 'Đã giao hàng',
            'delivered' => 'Đã nhận hàng',
            'cancelled' => 'Đã hủy',
            'cod_ordered' => 'Đã đặt hàng COD',
            'paid_momo' => 'Đã thanh toán MoMo'
        ];

        return $statusMap[$this->status] ?? $this->status;
    }

    public function getPaymentStatusTextAttribute()
    {
        $paymentStatusMap = [
            'pending' => 'Chưa thanh toán',
            'paid' => 'Đã thanh toán',
            'failed' => 'Thanh toán thất bại',
            'cancelled' => 'Đã hủy thanh toán'
        ];

        return $paymentStatusMap[$this->payment_status] ?? $this->payment_status;
    }

    public function getDisplayStatusAttribute()
    {
        // Nếu là đơn hàng MoMo và chưa thanh toán
        if ($this->payment_method === 'momo' && $this->payment_status === 'pending') {
            return 'Chưa thanh toán';
        }
        
        // Nếu đã thanh toán thành công, hiển thị trạng thái đơn hàng
        if ($this->payment_status === 'paid') {
            return $this->status_text;
        }
        
        // Các trường hợp khác
        return $this->status_text;
    }

    public function getActionTextAttribute()
    {
        // Nếu là đơn hàng MoMo và chưa thanh toán
        if ($this->payment_method === 'momo' && $this->payment_status === 'pending') {
            return 'Thanh toán lại';
        }
        
        // Các trường hợp khác
        return 'Xem chi tiết';
    }

    /**
     * Kiểm tra xem user có thể đánh giá sản phẩm không
     * Chỉ được đánh giá khi đơn hàng có trạng thái 'delivered'
     */
    public function canUserReviewProduct($productId)
    {
        // Kiểm tra đơn hàng có trạng thái 'delivered' không
        if ($this->status !== 'delivered') {
            return false;
        }

        // Kiểm tra sản phẩm có trong đơn hàng không
        return $this->items()->where('product_id', $productId)->exists();
    }

    /**
     * Lấy danh sách sản phẩm user có thể đánh giá
     */
    public function getReviewableProducts()
    {
        if ($this->status !== 'delivered') {
            return collect();
        }

        return $this->items()->with('product')->get()->pluck('product');
    }

    /**
     * Tự động cập nhật trạng thái thanh toán khi trạng thái đơn hàng thay đổi
     */
    public function updatePaymentStatusOnStatusChange($newStatus)
    {
        // Chỉ xử lý cho đơn hàng COD
        if ($this->payment_method !== 'cod') {
            return;
        }

        // Nếu đơn hàng chuyển thành "delivered" và chưa thanh toán
        if ($newStatus === 'delivered' && $this->payment_status === 'pending') {
            $this->update(['payment_status' => 'paid']);
            
            \Log::info('COD order payment status automatically updated to paid', [
                'order_id' => $this->id,
                'order_number' => $this->order_number,
                'new_status' => $newStatus
            ]);
        }
    }
}
