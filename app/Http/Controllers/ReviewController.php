<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    // Hiển thị form đánh giá
    public function create($productId, Request $request)
    {
        $product = Product::findOrFail($productId);
        $user = Auth::user();
        $orderId = $request->get('order_id');
        
        // Kiểm tra user có thể đánh giá sản phẩm không
        if (!$user->canReviewProduct($productId)) {
            return redirect()->back()->with('error', 'Bạn chỉ có thể đánh giá sản phẩm sau khi đã mua và nhận hàng!');
        }
        
        // Kiểm tra user đã đánh giá sản phẩm này chưa
        if ($product->hasUserReviewed(Auth::id())) {
            return redirect()->back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi!');
        }

        return view('reviews.create', compact('product'));
    }

    // Lưu đánh giá mới
    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $user = Auth::user();
        $orderId = $request->get('order_id');
        
        // Kiểm tra user có thể đánh giá sản phẩm không
        if (!$user->canReviewProduct($productId)) {
            return redirect()->back()->with('error', 'Bạn chỉ có thể đánh giá sản phẩm sau khi đã mua và nhận hàng!');
        }
        
        // Kiểm tra user đã đánh giá sản phẩm này chưa
        if ($product->hasUserReviewed(Auth::id())) {
            return redirect()->back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi!');
        }

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Tìm đơn hàng gần nhất của user có chứa sản phẩm này
        $latestOrder = Auth::user()->orders()
            ->where('status', 'delivered')
            ->whereHas('items', function($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->latest()
            ->first();

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $productId,
            'order_id' => $latestOrder ? $latestOrder->id : null, // Lưu order_id nếu tìm thấy
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_verified' => false // Mặc định chưa xác thực
        ]);

        return redirect()->route('user.products.show', $productId)
                        ->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }

    // Hiển thị tất cả đánh giá của sản phẩm
    public function index($productId)
    {
        $product = Product::with(['reviews.user', 'category'])->findOrFail($productId);
        
        $reviews = $product->reviews()
                           ->with(['user', 'helpfuls'])
                           ->latest()
                           ->paginate(10);

        return view('reviews.index', compact('product', 'reviews'));
    }

    // Cập nhật đánh giá (chỉ user đã đánh giá mới được sửa)
    public function edit($id)
    {
        $review = Review::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();

        return view('reviews.edit', compact('review'));
    }

    // Cập nhật đánh giá
    public function update(Request $request, $id)
    {
        $review = Review::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return redirect()->route('reviews.index', $review->product_id)
                        ->with('success', 'Đánh giá đã được cập nhật!');
    }

    // Xóa đánh giá
    public function destroy($id)
    {
        $review = Review::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();

        $productId = $review->product_id;
        $review->delete();

        return redirect()->route('reviews.index', $productId)
                        ->with('success', 'Đánh giá đã được xóa!');
    }

    // Like/Unlike đánh giá
    public function toggleHelpful($id)
    {
        $review = Review::findOrFail($id);
        $userId = Auth::id();
        
        // Kiểm tra user đã like chưa
        $isHelpful = $review->isHelpfulByUser($userId);
        
        if ($isHelpful) {
            // Nếu đã like thì unlike
            $review->helpfuls()->where('user_id', $userId)->delete();
            $review->decrement('helpful_count');
            $action = 'unliked';
        } else {
            // Nếu chưa like thì like
            $review->helpfuls()->create(['user_id' => $userId]);
            $review->increment('helpful_count');
            $action = 'liked';
        }

        return response()->json([
            'success' => true,
            'helpful_count' => $review->fresh()->helpful_count,
            'action' => $action
        ]);
    }

    // API: Lấy đánh giá theo sản phẩm (cho AJAX)
    public function getProductReviews($productId)
    {
        $reviews = Review::where('product_id', $productId)
                        ->with('user')
                        ->latest()
                        ->take(5)
                        ->get();

        return response()->json($reviews);
    }

    // API: Lấy thống kê đánh giá
    public function getReviewStats($productId)
    {
        $product = Product::findOrFail($productId);
        
        $stats = [
            'average_rating' => round($product->average_rating, 1),
            'total_reviews' => $product->total_reviews,
            'rating_distribution' => [
                5 => $product->reviews()->byRating(5)->count(),
                4 => $product->reviews()->byRating(4)->count(),
                3 => $product->reviews()->byRating(3)->count(),
                2 => $product->reviews()->byRating(2)->count(),
                1 => $product->reviews()->byRating(1)->count(),
            ]
        ];

        return response()->json($stats);
    }

    // Hiển thị trang quản lý đánh giá của user
    public function userReviews()
    {
        $user = Auth::user();
        
        // Lấy tất cả đơn hàng đã giao hàng của user
        $deliveredOrders = $user->orders()
            ->where('status', 'delivered')
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Lấy các sản phẩm có thể đánh giá (chưa đánh giá theo đơn hàng)
        $reviewableProducts = collect();
        $reviewedProducts = collect();
        $processedProducts = []; // Để theo dõi sản phẩm đã xử lý
        
        foreach ($deliveredOrders as $order) {
            foreach ($order->items as $item) {
                $product = $item->product;
                
                // Bỏ qua nếu đã xử lý sản phẩm này rồi
                if (in_array($product->id, $processedProducts)) {
                    continue;
                }
                
                // Kiểm tra user đã đánh giá sản phẩm này chưa (bất kỳ đơn hàng nào)
                if ($product->hasUserReviewed($user->id)) {
                    // Tìm review gần nhất
                    $review = $product->reviews()
                        ->where('user_id', $user->id)
                        ->latest()
                        ->first();
                    
                    $reviewedProducts->push([
                        'product' => $product,
                        'order' => $order, // Sử dụng đơn hàng đầu tiên tìm thấy
                        'review' => $review
                    ]);
                } else {
                    $reviewableProducts->push([
                        'product' => $product,
                        'order' => $order // Sử dụng đơn hàng đầu tiên tìm thấy
                    ]);
                }
                
                // Đánh dấu sản phẩm đã xử lý
                $processedProducts[] = $product->id;
            }
        }
        
        return view('user.reviews.index', compact('reviewableProducts', 'reviewedProducts'));
    }
}
