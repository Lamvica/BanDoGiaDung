<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\UserAddress;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\ShippingService;

class PaymentController extends Controller
{
    /**
     * Xóa giỏ hàng của user sau khi thanh toán thành công
     */
    private function clearUserCart($userId)
    {
        try {
            $cart = Cart::where('user_id', $userId)->first();
            if ($cart) {
                $cart->items()->delete();
                $cart->delete();
                return true;
            }
            return false;
        } catch (\Exception $e) {
            \Log::error('Error clearing cart for user ' . $userId . ': ' . $e->getMessage());
            return false;
        }
    }
    public function index(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }
        return view('user.payment.index', compact('cart'));
    }

    public function checkout(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }
        $coupons = \App\Models\Coupon::available()->orderBy('created_at', 'desc')->get();
        
        // Lấy địa chỉ mặc định và danh sách địa chỉ của user
        $defaultAddress = Auth::user()->defaultAddress;
        $userAddresses = Auth::user()->addresses()->orderBy('is_default', 'desc')->get();
        
        // Ước tính phí vận chuyển
        $shippingService = new ShippingService();
        $estimatedShippingFee = $shippingService->calculateForCart($cart);
        $applied = session('applied_coupon');
        if ($applied && ($applied['free_shipping'] ?? false)) {
            $estimatedShippingFee = 0.0;
        }
        return view('user.payment.checkout', compact('cart', 'coupons', 'estimatedShippingFee', 'defaultAddress', 'userAddresses'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'selected_address_id' => 'required|exists:user_addresses,id',
            'payment_method' => 'required|in:cod,momo',
        ]);
        
        // Kiểm tra quyền sở hữu địa chỉ
        $selectedAddress = UserAddress::where('id', $request->selected_address_id)
            ->where('user_id', Auth::id())
            ->first();
            
        if (!$selectedAddress) {
            return redirect()->back()->withErrors(['selected_address_id' => 'Địa chỉ không hợp lệ.']);
        }
        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }
        if ($request->payment_method === 'cod') {
            // Tạo đơn hàng COD kèm kiểm tra và trừ tồn kho
            try {
                DB::beginTransaction();

                // Kiểm tra tồn kho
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

                // Tính tổng tiền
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
                $freeShippingApplied = false;
                if (session()->has('applied_coupon')) {
                    $applied = session('applied_coupon');
                    $couponCode = $applied['code'] ?? null;
                    $discountAmount = (float) ($applied['discount'] ?? 0);
                    $freeShippingApplied = (bool) ($applied['free_shipping'] ?? false);
                    $totalAmount = max(0, $totalAmount - $discountAmount);
                }

                // Tính phí vận chuyển và tổng thanh toán
                $shippingService = new ShippingService();
                $shippingFee = $freeShippingApplied ? 0.0 : $shippingService->calculateForCart($cart);
                $grandTotal = max(0, $totalAmount + $shippingFee);

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'coupon_code' => $couponCode,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'shipping_fee' => $shippingFee,
                    'grand_total' => $grandTotal,
                    'shipping_address' => $selectedAddress->full_address,
                    'phone' => $selectedAddress->phone,
                    'notes' => $request->notes,
                    'status' => 'pending',
                    'payment_method' => 'cod',
                    'payment_status' => 'pending',
                ]);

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

                // Ghi nhận lượt sử dụng mã (COD) sau khi tạo đơn thành công
                if ($couponCode) {
                    $coupon = \App\Models\Coupon::where('code', $couponCode)->first();
                    if ($coupon) {
                        \App\Models\CouponUsage::firstOrCreate([
                            'coupon_id' => $coupon->id,
                            'user_id' => (int) Auth::id(),
                            'order_id' => $order->id,
                        ], ['times' => 1]);
                        $coupon->increment('times_used');
                    }
                }

                $this->clearUserCart(Auth::id());
                session()->forget('applied_coupon');

                DB::commit();
                return redirect()->route('user.orders.show', $order)->with('success', 'Đặt hàng thành công!');
            } catch (\Throwable $e) {
                DB::rollBack();
                return redirect()->route('cart.index')->with('error', 'Có lỗi khi tạo đơn hàng: ' . $e->getMessage());
            }
        }

        // Thanh toán MoMo: gọi API MoMo và chuyển thẳng đến cổng MoMo
        if ($request->payment_method === 'momo') {
            // Lưu thông tin checkout để dùng ở IPN
            session([
                'checkout_shipping_address' => $selectedAddress->full_address,
                'checkout_phone' => $selectedAddress->phone,
                'checkout_notes' => $request->notes,
            ]);

            // Tạo đơn hàng pending và snapshot item trước khi chuyển sang MoMo
            try {
                DB::beginTransaction();
                $orderNumber = 'MOMO-' . time();
                // Tính tổng tiền sản phẩm
                $orderTotal = 0;
                foreach ($cart->items as $cartItem) {
                    $product = Product::find($cartItem->product_id);
                    if ($product) {
                        $orderTotal += $cartItem->quantity * $product->price;
                    }
                }
                // Áp dụng mã giảm giá nếu có
                $couponCode = null;
                $discountAmount = 0;
                $freeShippingApplied = false;
                if (session()->has('applied_coupon')) {
                    $applied = session('applied_coupon');
                    $couponCode = $applied['code'] ?? null;
                    $discountAmount = (float) ($applied['discount'] ?? 0);
                    $freeShippingApplied = (bool) ($applied['free_shipping'] ?? false);
                    $orderTotal = max(0, $orderTotal - $discountAmount);
                }

                // Tính phí vận chuyển và tổng thanh toán
                $shippingService = new ShippingService();
                $shippingFee = $freeShippingApplied ? 0.0 : $shippingService->calculateForCart($cart);
                $grandTotal = max(0, $orderTotal + $shippingFee);
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_number' => $orderNumber,
                    'coupon_code' => $couponCode,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $orderTotal,
                    'shipping_fee' => $shippingFee,
                    'grand_total' => $grandTotal,
                    'shipping_address' => $selectedAddress->full_address,
                    'phone' => $selectedAddress->phone,
                    'notes' => $request->notes,
                    'status' => 'pending',
                    'payment_method' => 'momo',
                    'payment_status' => 'pending',
                ]);
                foreach ($cart->items as $cartItem) {
                    $product = Product::find($cartItem->product_id);
                    if ($product) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $cartItem->product_id,
                            'quantity' => $cartItem->quantity,
                            'price' => $product->price,
                            'subtotal' => $cartItem->quantity * $product->price,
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
            // Thanh toán theo tổng cần thanh toán (grand_total nếu có, fallback total_amount)
            $amount = (string) ((int) ($order->grand_total ?? $order->total_amount));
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
                return redirect()->route('payment.index')->with('error', 'Không thể kết nối MoMo: ' . curl_error($ch));
            }
            curl_close($ch);

            $json = json_decode($result, true);
            if (!is_array($json) || empty($json['payUrl'])) {
                return redirect()->route('payment.index')->with('error', 'MoMo trả về không hợp lệ');
            }

            return redirect()->away($json['payUrl']);
        }
    }

    // Hiển thị trang thanh toán MoMo ATM và khởi tạo yêu cầu
    public function momoInit(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }

        $amount = $cart->items->sum(function($item) {
            return $item->quantity * $item->product->price;
        });

        // Sử dụng view đẹp có sẵn, post tới route xử lý MoMo
        return view('user.payment.momo', [
            'orderId' => 'ORD-' . strtoupper(Str::random(10)),
            'amount' => $amount,
        ]);
    }

    // Gửi yêu cầu sang MoMo (ATM)
    public function momoProcess(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'amount' => 'required|numeric|min:1000',
        ]);

        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
        $partnerCode = env('MOMO_PARTNER_CODE', 'MOMOBKUN20180529');
        $accessKey = env('MOMO_ACCESS_KEY', 'klm05TvNBzhg7h7j');
        $secretKey = env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa');
        $orderInfo = 'Thanh toán qua MoMo';
        $orderId = $request->input('order_id');
        $amount = (string) ((int) $request->input('amount'));
        $redirectUrl = route('payment.momo.return');
        $ipnUrl = route('payment.momo.ipn');
        $requestId = (string) time();
        $requestType = 'payWithATM';
        $extraData = '';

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
        // Local dev on Windows often lacks CA bundle; allow override via env or fallback to disabling verify on sandbox
        $cafile = env('CURL_CA_BUNDLE');
        if ($cafile) {
            curl_setopt($ch, CURLOPT_CAINFO, $cafile);
        } else {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        }
        $result = curl_exec($ch);
        if ($result === false) {
            return back()->with('error', 'Không thể kết nối MoMo: ' . curl_error($ch));
        }
        curl_close($ch);

        $json = json_decode($result, true);
        if (!is_array($json) || empty($json['payUrl'])) {
            return back()->with('error', 'MoMo trả về không hợp lệ');
        }

        return redirect()->away($json['payUrl']);
    }

    // Trang khách quay lại sau khi thanh toán ở MoMo
    public function momoReturn(Request $request)
    {
        // Log để debug
        \Log::info('MoMo Return Request:', $request->all());
        
        // Kiểm tra kỹ hơn về trạng thái thành công
        $resultCode = $request->input('resultCode', '');
        $errorCode = $request->input('errorCode', '');
        $message = $request->input('message', '');
        $localMessage = $request->input('localMessage', '');
        
        // Kiểm tra xem có thông báo giao dịch đang xử lý không
        $processingMessages = [
            'Giao dịch đang xử lý',
            'đang xử lý',
            'Transaction is being processed',
            'being processed',
            'processing',
            'Đang xử lý giao dịch',
            'Giao dịch đang được xử lý',
            'provider of the payment instrument',
            'payment instrument selected'
        ];
        
        $isProcessing = false;
        foreach ($processingMessages as $processingMsg) {
            if (stripos($message, $processingMsg) !== false || stripos($localMessage, $processingMsg) !== false) {
                $isProcessing = true;
                break;
            }
        }
        
        // Log chi tiết để debug
        \Log::info('MoMo Response Analysis:', [
            'resultCode' => $resultCode,
            'errorCode' => $errorCode,
            'message' => $message,
            'localMessage' => $localMessage,
            'isProcessing' => $isProcessing
        ]);
        
        // Lấy order trước để có thể sử dụng trong cả trường hợp processing và success
        $extraData = $request->input('extraData');
        $decoded = $extraData ? json_decode(base64_decode($extraData), true) : null;
        $orderIdInternal = is_array($decoded) ? ($decoded['order_id'] ?? null) : null;
        
        $order = null;
        if ($orderIdInternal) {
            $order = Order::find($orderIdInternal);
        }
        
        // Fallback dùng order_number
        if (!$order) {
            $orderNumber = $request->input('orderId');
            $order = $orderNumber ? Order::where('order_number', $orderNumber)->first() : null;
        }
        
        // Nếu đang xử lý, hiển thị thông báo phù hợp (ưu tiên cao nhất)
        if ($isProcessing) {
            if ($order) {
                return redirect()->route('user.orders.show', $order)->with('warning', 'Giao dịch đang được xử lý bởi MoMo. Vui lòng chờ xác nhận. Nếu tài khoản đã bị trừ tiền, tiền sẽ được hoàn lại trong vòng 48 giờ (trừ cuối tuần và ngày lễ).');
            } else {
                return redirect()->route('user.orders.index')->with('warning', 'Giao dịch đang được xử lý bởi MoMo. Vui lòng chờ xác nhận.');
            }
        }
        
        // Chỉ coi là thành công khi resultCode = '0' và errorCode = '0' hoặc rỗng
        $isSuccess = ($resultCode === '0') && ($errorCode === '0' || $errorCode === '' || $errorCode === null);
        
        if ($isSuccess) {
            if ($order) {
                if ($order->payment_status !== 'paid') {
                    // Trừ tồn kho và cập nhật trạng thái thanh toán
                    try {
                        DB::beginTransaction();
                        
                        // Load order items
                        $order->load('items');
                        
                        // Kiểm tra tồn kho trước khi trừ
                        foreach ($order->items as $orderItem) {
                            $product = Product::where('id', $orderItem->product_id)->lockForUpdate()->first();
                            if (!$product || $product->quantity < $orderItem->quantity) {
                                DB::rollBack();
                                return redirect()->route('user.orders.index')->with('error', 'Sản phẩm không đủ tồn kho.');
                            }
                        }
                        
                        // Trừ tồn kho
                        foreach ($order->items as $orderItem) {
                            $product = Product::where('id', $orderItem->product_id)->lockForUpdate()->first();
                            $product->quantity = $product->quantity - $orderItem->quantity;
                            $product->save();
                        }
                        
                        // Cập nhật trạng thái thanh toán và đơn hàng
                        $order->payment_status = 'paid';
                        $order->status = 'pending'; // Đơn hàng đã thanh toán thành công, chờ xử lý
                        $order->save();
                        
                        // Xóa giỏ hàng sau khi thanh toán thành công
                        $this->clearUserCart($order->user_id);
                        // Gỡ mã giảm giá trong session (nếu còn)
                        session()->forget('applied_coupon');

                        // Ghi nhận lượt sử dụng mã (MoMo) khi thanh toán thành công
                        if ($order->coupon_code) {
                            $coupon = Coupon::where('code', $order->coupon_code)->first();
                            if ($coupon) {
                                \App\Models\CouponUsage::firstOrCreate([
                                    'coupon_id' => $coupon->id,
                                    'user_id' => (int) $order->user_id,
                                    'order_id' => $order->id,
                                ], ['times' => 1]);
                                $coupon->increment('times_used');
                            }
                        }
                        
                        DB::commit();
                        
                        return redirect()->route('user.orders.show', $order)->with('success', 'Thanh toán thành công!');
                    } catch (\Throwable $e) {
                        DB::rollBack();
                        \Log::error('Error processing MoMo return: ' . $e->getMessage());
                        return redirect()->route('user.orders.index')->with('error', 'Có lỗi khi xử lý thanh toán.');
                    }
                } else {
                    // Đơn hàng đã được xử lý rồi, chỉ redirect
                    return redirect()->route('user.orders.show', $order)->with('success', 'Thanh toán thành công!');
                }
            }
            
            return redirect()->route('user.orders.index')->with('error', 'Không tìm thấy đơn hàng.');
        }
        
        // Xử lý trường hợp thanh toán thất bại
        $errorMessage = $message ?: $localMessage ?: 'Thanh toán thất bại';
        return redirect()->route('user.orders.index')->with('error', 'Thanh toán thất bại: ' . $errorMessage);
    }

    // IPN xác nhận thanh toán từ MoMo
    public function momoIpn(Request $request)
    {
        $partnerCode = $request->input('partnerCode');
        $accessKey = $request->input('accessKey');
        $orderId = $request->input('orderId');
        $localMessage = $request->input('localMessage');
        $message = $request->input('message');
        $transId = $request->input('transId');
        $orderInfo = $request->input('orderInfo');
        $amount = $request->input('amount');
        $errorCode = $request->input('errorCode');
        $responseTime = $request->input('responseTime');
        $requestId = $request->input('requestId');
        $extraData = $request->input('extraData');
        $payType = $request->input('payType');
        $orderType = $request->input('orderType');
        $m2signature = $request->input('signature');

        $secretKey = env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa');
        $rawHash = "partnerCode={$partnerCode}&accessKey={$accessKey}&requestId={$requestId}&amount={$amount}&orderId={$orderId}&orderInfo={$orderInfo}&orderType={$orderType}&transId={$transId}&message={$message}&localMessage={$localMessage}&responseTime={$responseTime}&errorCode={$errorCode}&payType={$payType}&extraData={$extraData}";
        $partnerSignature = hash_hmac('sha256', $rawHash, $secretKey);

        if ($m2signature !== $partnerSignature) {
            return response()->json(['message' => 'Invalid signature'], 200);
        }

        if ($errorCode === '0') {
            // Thành công: xác nhận thanh toán đơn đã tạo và trừ tồn kho
            $decoded = $extraData ? json_decode(base64_decode($extraData), true) : null;
            $orderIdInternal = is_array($decoded) ? ($decoded['order_id'] ?? null) : null;
            $order = $orderIdInternal ? Order::with('items')->find($orderIdInternal) : Order::with('items')->where('order_number', $orderId)->first();
            if ($order && $order->payment_status !== 'paid') {
                try {
                    DB::beginTransaction();
                    // Trừ tồn kho dựa trên OrderItems snapshot
                    foreach ($order->items as $orderItem) {
                        $product = Product::where('id', $orderItem->product_id)->lockForUpdate()->first();
                        if (!$product || $product->quantity < $orderItem->quantity) {
                            DB::rollBack();
                            return response()->json(['message' => 'Out of stock'], 200);
                        }
                    }
                    foreach ($order->items as $orderItem) {
                        $product = Product::where('id', $orderItem->product_id)->lockForUpdate()->first();
                        $product->quantity = $product->quantity - $orderItem->quantity;
                        $product->save();
                    }
                    $order->payment_status = 'paid';
                    $order->status = 'pending'; // Đơn hàng đã thanh toán thành công, chờ xử lý
                    $order->save();
                    // Tăng times_used cho coupon nếu có
                    if ($order->coupon_code) {
                        $coupon = \App\Models\Coupon::where('code', $order->coupon_code)->first();
                        if ($coupon) {
                            \App\Models\CouponUsage::firstOrCreate([
                                'coupon_id' => $coupon->id,
                                'user_id' => (int) $order->user_id,
                                'order_id' => $order->id,
                            ], ['times' => 1]);
                            $coupon->increment('times_used');
                        }
                    }
                    
                    // Xóa giỏ hàng sau khi thanh toán thành công
                    $this->clearUserCart($order->user_id);
                    
                    DB::commit();
                } catch (\Throwable $e) {
                    DB::rollBack();
                }
            }
        }

        return response()->json(['message' => 'OK'], 200);
    }

    // Xử lý thanh toán lại cho đơn hàng MoMo
    public function momoRetry(Order $order)
    {
        // Kiểm tra quyền truy cập
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('user.orders.index')->with('error', 'Bạn không có quyền truy cập đơn hàng này.');
        }

        // Kiểm tra đơn hàng có phải MoMo và chưa thanh toán
        if ($order->payment_method !== 'momo' || $order->payment_status !== 'pending') {
            return redirect()->route('user.orders.show', $order)->with('error', 'Đơn hàng này không thể thanh toán lại.');
        }

        // Sử dụng total_amount thay vì grand_total và kiểm tra amount
        $amount = $order->grand_total > 0 ? $order->grand_total : $order->total_amount;
        if ($amount < 1000) {
            return redirect()->route('user.orders.show', $order)->with('error', 'Số tiền thanh toán phải tối thiểu 1,000 VNĐ.');
        }

        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
        $partnerCode = env('MOMO_PARTNER_CODE', 'MOMOBKUN20180529');
        $accessKey = env('MOMO_ACCESS_KEY', 'klm05TvNBzhg7h7j');
        $secretKey = env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa');
        $orderInfo = 'Thanh toán lại đơn hàng #' . $order->order_number;
        // Tạo orderId mới để tránh trùng lặp với timestamp và random
        $orderId = $order->order_number . '_RETRY_' . time() . '_' . rand(1000, 9999);
        $amount = (string) ((int) $amount);
        $redirectUrl = route('payment.momo.return');
        $ipnUrl = route('payment.momo.ipn');
        $requestId = (string) (time() . rand(100, 999));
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

        // Log để debug
        \Log::info('MoMo Retry Request:', $payload);
        
        // Thêm delay nhỏ để tránh spam request
        usleep(500000); // 0.5 giây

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
            curl_close($ch);
            return redirect()->route('user.orders.show', $order)->with('error', 'Không thể kết nối MoMo: ' . curl_error($ch));
        }
        curl_close($ch);

        // Log response để debug
        \Log::info('MoMo Retry Response:', ['response' => $result]);

        $json = json_decode($result, true);
        if (!is_array($json)) {
            return redirect()->route('user.orders.show', $order)->with('error', 'MoMo trả về dữ liệu không hợp lệ: ' . $result);
        }

        if (empty($json['payUrl'])) {
            $errorMessage = $json['message'] ?? 'Không có URL thanh toán';
            
            // Xử lý các lỗi cụ thể
            if (strpos($errorMessage, 'Transaction is being processed') !== false) {
                return redirect()->route('user.orders.show', $order)->with('warning', 'Giao dịch đang được xử lý. Vui lòng đợi vài phút rồi thử lại.');
            } elseif (strpos($errorMessage, 'duplicate') !== false || strpos($errorMessage, 'trùng') !== false) {
                return redirect()->route('user.orders.show', $order)->with('error', 'Giao dịch bị trùng lặp. Vui lòng thử lại sau ít phút.');
            } else {
                return redirect()->route('user.orders.show', $order)->with('error', 'MoMo trả về lỗi: ' . $errorMessage);
            }
        }

        return redirect()->away($json['payUrl']);
    }
}
