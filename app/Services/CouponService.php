<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CouponService
{
    public function validateAndCalculate(Coupon $coupon, array $cartItems, int $userId): array
    {
        $now = now();
        if (!$coupon->is_active) {
            return ['ok' => false, 'error' => 'Mã đã bị vô hiệu hóa'];
        }
        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return ['ok' => false, 'error' => 'Mã chưa đến thời gian áp dụng'];
        }
        if ($coupon->ends_at && $coupon->ends_at->isPast()) {
            return ['ok' => false, 'error' => 'Mã đã hết hạn'];
        }
        if ($coupon->max_uses && $coupon->times_used >= $coupon->max_uses) {
            return ['ok' => false, 'error' => 'Mã đã hết lượt sử dụng'];
        }
        if ($coupon->max_uses_per_user) {
            $usedByUser = CouponUsage::where('coupon_id', $coupon->id)->where('user_id', $userId)->sum('times');
            if ($usedByUser >= $coupon->max_uses_per_user) {
                return ['ok' => false, 'error' => 'Bạn đã dùng mã này tối đa số lần cho phép'];
            }
        }

        $total = 0;
        $eligibleTotal = 0;
        $eligibleProductIds = collect();
        foreach ($cartItems as $item) {
            $product = $item['product'] ?? Product::find($item['product_id']);
            if (!$product) { continue; }
            $line = $item['quantity'] * $product->price;
            $total += $line;

            $isEligible = true;
            if (is_array($coupon->included_category_ids) && count($coupon->included_category_ids)) {
                $isEligible = in_array($product->category_id, $coupon->included_category_ids);
            }
            if ($isEligible && is_array($coupon->included_product_ids) && count($coupon->included_product_ids)) {
                $isEligible = in_array($product->id, $coupon->included_product_ids);
            }
            // User groups can be validated at controller-level if needed; here we focus on items
            if ($isEligible) {
                $eligibleTotal += $line;
                $eligibleProductIds->push($product->id);
            }
        }

        if ($coupon->min_order_total && $total < $coupon->min_order_total) {
            return ['ok' => false, 'error' => 'Đơn hàng chưa đủ giá trị tối thiểu'];
        }

        $discount = 0;
        $freeShipping = false;
        if ($coupon->type === 'percent') {
            $discount = round($eligibleTotal * ((float)$coupon->value) / 100, 2);
        } elseif ($coupon->type === 'fixed') {
            $discount = min($eligibleTotal, (float)$coupon->value);
        } elseif ($coupon->type === 'free_shipping') {
            $freeShipping = true;
        }

        return [
            'ok' => true,
            'discount' => $discount,
            'free_shipping' => $freeShipping,
            'eligible_product_ids' => $eligibleProductIds->unique()->values()->all(),
            'order_total' => $total,
        ];
    }
}


