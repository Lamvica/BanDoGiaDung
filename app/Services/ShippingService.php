<?php

namespace App\Services;

use App\Models\Cart;

class ShippingService
{
    /**
     * Calculate dynamic shipping fee based on cart size and subtotal.
     * - Base fee 15000 VNĐ
     * - +2000 VNĐ for each item beyond the first
     * - If subtotal >= 500000 VNĐ, discount shipping by 50%
     */
    public function calculateForCart(Cart $cart): float
    {
        $itemCount = $cart->items->sum('quantity');
        $subtotal = $cart->items->sum(function ($item) {
            return $item->quantity * ($item->product->price ?? 0);
        });

        $base = 15000.0;
        $extra = max(0, $itemCount - 1) * 2000.0;
        $fee = $base + $extra;

        if ($subtotal >= 500000) {
            $fee = $fee * 0.5;
        }

        return round($fee, 2);
    }
}


