<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->orderBy('created_at', 'desc')->paginate(10);
        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        $order->load('items.product.category');
        
        return view('user.orders.show', compact('order'));
    }

    public function checkout()
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();
        
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }

        // Lấy địa chỉ mặc định của user
        $defaultAddress = auth()->user()->defaultAddress;
        $userAddresses = auth()->user()->addresses()->orderBy('is_default', 'desc')->get();

        return view('user.orders.checkout', compact('cart', 'defaultAddress', 'userAddresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required_with:address_option,custom|string|max:255',
            'phone' => 'required_with:address_option,custom|string|max:20',
            'selected_address' => 'required_with:address_option,default|exists:user_addresses,id',
            'address_option' => 'required|in:default,custom',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,momo'
        ]);

        // Xử lý địa chỉ giao hàng
        $shippingAddress = '';
        $phone = '';
        
        if ($request->address_option === 'default') {
            // Sử dụng địa chỉ đã lưu
            $selectedAddress = \App\Models\UserAddress::find($request->selected_address);
            if ($selectedAddress && $selectedAddress->user_id === auth()->id()) {
                $shippingAddress = $selectedAddress->full_address;
                $phone = $selectedAddress->phone;
            } else {
                return back()->withErrors(['selected_address' => 'Địa chỉ không hợp lệ.']);
            }
        } else {
            // Sử dụng địa chỉ nhập tay
            $shippingAddress = $request->shipping_address;
            $phone = $request->phone;
        }

        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();
        
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }

        // Nếu chọn MoMo: gọi API MoMo và chuyển thẳng đến cổng MoMo
        if ($request->payment_method === 'momo') {
            // Lưu thông tin checkout để IPN sử dụng
            session([
                'checkout_shipping_address' => $shippingAddress,
                'checkout_phone' => $phone,
                'checkout_notes' => $request->notes,
            ]);

            $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();
            // Tính tổng tiền cho MoMo
            $amount = 0;
            foreach ($cart->items as $cartItem) {
                $product = Product::find($cartItem->product_id);
                if ($product) {
                    $amount += $cartItem->quantity * $product->price;
                }
            }
            $amount = (string) $amount;

            // Tạo đơn hàng pending và snapshot item trước khi chuyển sang MoMo
            try {
                DB::beginTransaction();
                $orderNumber = 'MOMO-' . time();
                // Tính tổng tiền cho đơn hàng
                $orderTotal = 0;
                foreach ($cart->items as $cartItem) {
                    $product = Product::find($cartItem->product_id);
                    if ($product) {
                        $orderTotal += $cartItem->quantity * $product->price;
                    }
                }
                // Áp dụng mã giảm giá nếu có cho đơn MoMo
                $couponCode = null;
                $discountAmount = 0;
                if (session()->has('applied_coupon')) {
                    $applied = session('applied_coupon');
                    $couponCode = $applied['code'] ?? null;
                    $discountAmount = (float) ($applied['discount'] ?? 0);
                    $orderTotal = max(0, $orderTotal - $discountAmount);
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => $orderNumber,
                    'coupon_code' => $couponCode,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $orderTotal,
                    'shipping_address' => $shippingAddress,
                    'phone' => $phone,
                    'notes' => $request->notes,
                    'status' => 'pending',
                    'payment_method' => 'momo',
                    'payment_status' => 'pending'
                ]);
                foreach ($cart->items as $cartItem) {
                    $product = Product::find($cartItem->product_id);
                    if ($product) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $cartItem->product_id,
                            'quantity' => $cartItem->quantity,
                            'price' => $product->price,
                            'subtotal' => $cartItem->quantity * $product->price
                        ]);
                    }
                }
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()->route('cart.index')->with('error', 'Không thể tạo đơn hàng: ' . $e->getMessage());
            }

            $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
            $partnerCode = env('MOMO_PARTNER_CODE', 'MOMOBKUN20180529');
            $accessKey = env('MOMO_ACCESS_KEY', 'klm05TvNBzhg7h7j');
            $secretKey = env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa');
            $orderInfo = 'Thanh toán qua MoMo';
            $orderId = $order->order_number; // dùng order_number làm orderId MoMo
            $redirectUrl = route('payment.momo.return');
            $ipnUrl = route('payment.momo.ipn');
            $requestId = (string) time();
            $requestType = 'payWithATM';
            $extraData = base64_encode(json_encode(['order_id' => $order->id]));

            $rawHash = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}&orderId={$orderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";
            $signature = hash_hmac('sha256', $rawHash, $secretKey);

            $payload = [
                'partnerCode' => $partnerCode,
                'partnerName' => 'Test',
                'storeId' => 'MomoTestStore',
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $redirectUrl,
                'ipnUrl' => $ipnUrl,
                'lang' => 'vi',
                'extraData' => $extraData,
                'requestType' => $requestType,
                'signature' => $signature,
            ];

            $ch = curl_init($endpoint);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen(json_encode($payload)),
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            $cafile = env('CURL_CA_BUNDLE');
            if ($cafile) {
                curl_setopt($ch, CURLOPT_CAINFO, $cafile);
            } else {
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            }
            $result = curl_exec($ch);
            if ($result === false) {
                return redirect()->route('cart.index')->with('error', 'Không thể kết nối MoMo: ' . curl_error($ch));
            }
            curl_close($ch);

            $json = json_decode($result, true);
            if (!is_array($json) || empty($json['payUrl'])) {
                return redirect()->route('cart.index')->with('error', 'MoMo trả về không hợp lệ');
            }

            return redirect()->away($json['payUrl']);
        }

        // Tạo đơn hàng COD (kèm kiểm tra và trừ số lượng tồn kho)
        try {
            DB::beginTransaction();

            // Kiểm tra tồn kho cho tất cả sản phẩm trước
            foreach ($cart->items as $cartItem) {
                $product = Product::where('id', $cartItem->product_id)->lockForUpdate()->first();
                if (!$product) {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'Sản phẩm không tồn tại.');
                }
                if ($product->quantity < $cartItem->quantity) {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'Sản phẩm "' . $product->name . '" không đủ tồn kho.');
                }
            }

            // Tính tổng tiền cho COD
            $totalAmount = 0;
            foreach ($cart->items as $cartItem) {
                $product = Product::find($cartItem->product_id);
                if ($product) {
                    $totalAmount += $cartItem->quantity * $product->price;
                }
            }

            // Áp dụng mã giảm giá nếu có
            $discountAmount = 0;
            $couponCode = null;
            if (session()->has('applied_coupon')) {
                $applied = session('applied_coupon');
                $couponCode = $applied['code'] ?? null;
                $discountAmount = (float) ($applied['discount'] ?? 0);
                $totalAmount = max(0, $totalAmount - $discountAmount);
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'coupon_code' => $couponCode,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'shipping_address' => $shippingAddress,
                'phone' => $phone,
                'notes' => $request->notes,
                'status' => 'pending',
                'payment_method' => 'cod',
                'payment_status' => 'pending'
            ]);

            // Tạo các mục đơn hàng và trừ tồn kho
            foreach ($cart->items as $cartItem) {
                $product = Product::where('id', $cartItem->product_id)->lockForUpdate()->first();
                $product->quantity = $product->quantity - $cartItem->quantity;
                $product->save();

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $product->price,
                    'subtotal' => $cartItem->quantity * $product->price
                ]);
            }

            // Xóa giỏ hàng và mã giảm giá trong session
            $cart->items()->delete();
            $cart->delete();
            session()->forget('applied_coupon');

            DB::commit();

            // Ghi nhận lượt sử dụng mã (COD) sau khi tạo đơn thành công
            if ($couponCode) {
                $coupon = Coupon::where('code', $couponCode)->first();
                if ($coupon) {
                    \App\Models\CouponUsage::firstOrCreate([
                        'coupon_id' => $coupon->id,
                        'user_id' => (int) auth()->id(),
                        'order_id' => $order->id,
                    ], ['times' => 1]);
                    $coupon->increment('times_used');
                }
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Có lỗi khi tạo đơn hàng: ' . $e->getMessage());
        }

        return redirect()->route('user.orders.show', $order)
            ->with('success', 'Đặt hàng thành công!');
    }
}
