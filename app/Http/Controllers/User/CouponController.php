<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    public function apply(Request $request, CouponService $couponService)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim($request->input('code')));
        $coupon = Coupon::available()->where('code', $code)->first();
        if (! $coupon) {
            // Kiểm tra xem coupon có tồn tại nhưng hết lượt sử dụng không
            $couponExists = Coupon::where('code', $code)->first();
            $errorMessage = $couponExists ? 'Mã giảm giá đã hết lượt sử dụng' : 'Mã không tồn tại';
            
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $errorMessage], 422);
            }
            return back()->with('error', $errorMessage);
        }

        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        if (! $cart || $cart->items->count() === 0) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Giỏ hàng trống'], 422);
            }
            return back()->with('error', 'Giỏ hàng trống');
        }

        // Kiểm tra nhóm khách hàng (nếu mã giới hạn nhóm)
        $user = Auth::user();
        if (is_array($coupon->included_user_groups) && count($coupon->included_user_groups)) {
            $userGroup = $user ? ($user->role ?: 'user') : 'user'; // tạm dùng cột role làm nhóm
            $groups = array_values(array_filter($coupon->included_user_groups, function($v){ return $v !== null && $v !== ''; }));
            $allowed = in_array('all', $groups, true) || in_array($userGroup, $groups, true);
            if (! $allowed) {
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => 'Mã không áp dụng cho nhóm khách hàng của bạn'], 422);
                }
                return back()->with('error', 'Mã không áp dụng cho nhóm khách hàng của bạn');
            }
        }

        $cartItems = $cart->items->map(function ($item) {
            return [
                'product' => $item->product,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ];
        })->toArray();

        $result = $couponService->validateAndCalculate($coupon, $cartItems, (int) Auth::id());
        if (! $result['ok']) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $result['error']], 422);
            }
            return back()->with('error', $result['error']);
        }

        session([
            'applied_coupon' => [
                'code' => $coupon->code,
                'type' => $coupon->type,
                'discount' => $result['discount'],
                'free_shipping' => $result['free_shipping'],
                'eligible_product_ids' => $result['eligible_product_ids'],
                'order_total' => $result['order_total'],
            ],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Áp dụng mã giảm giá thành công', 'data' => session('applied_coupon')]);
        }
        return back()->with('success', 'Áp dụng mã giảm giá thành công');
    }

    public function remove(Request $request)
    {
        $request->session()->forget('applied_coupon');
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Đã gỡ mã giảm giá']);
        }
        return back()->with('success', 'Đã gỡ mã giảm giá');
    }
}


