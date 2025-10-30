<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReviewController extends Controller
{
    // Hiển thị danh sách tất cả đánh giá
    public function index(Request $request)
    {
        $query = Review::with(['user', 'product', 'order', 'helpfuls']);

        // Lọc theo sản phẩm
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Lọc theo rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Lọc theo trạng thái xác thực
        if ($request->filled('is_verified')) {
            $query->where('is_verified', $request->is_verified);
        }

        // Tìm kiếm theo tên sản phẩm hoặc tên user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $reviews = $query->latest()->paginate(15);
        
        // Lấy danh sách sản phẩm cho filter
        $products = Product::select('id', 'name')->get();
        
        // Thống kê
        $stats = [
            'total' => Review::count(),
            'verified' => Review::where('is_verified', true)->count(),
            'pending' => Review::where('is_verified', false)->count(),
            'avg_rating' => Review::avg('rating'),
            'helpful_reviews' => Review::where('helpful_count', '>', 0)->count()
        ];

        return view('admin.reviews.index', compact('reviews', 'products', 'stats'));
    }

    // Hiển thị chi tiết đánh giá
    public function show($id)
    {
        $review = Review::with(['user', 'product', 'order', 'helpfuls.user'])->findOrFail($id);
        return view('admin.reviews.show', compact('review'));
    }


    // Thống kê đánh giá
    public function stats()
    {
        $stats = [
            'total_reviews' => Review::count(),
            'verified_reviews' => Review::where('is_verified', true)->count(),
            'pending_reviews' => Review::where('is_verified', false)->count(),
            'average_rating' => round(Review::avg('rating'), 2),
            'rating_distribution' => Review::select('rating', DB::raw('count(*) as count'))
                ->groupBy('rating')
                ->orderBy('rating', 'desc')
                ->get(),
            'most_helpful_reviews' => Review::with(['user', 'product'])
                ->orderBy('helpful_count', 'desc')
                ->limit(10)
                ->get(),
            'recent_reviews' => Review::with(['user', 'product'])
                ->latest()
                ->limit(10)
                ->get()
        ];

        return view('admin.reviews.stats', compact('stats'));
    }

    // Đánh dấu đánh giá là spam
    public function markAsSpam(Review $review)
    {
        // Có thể thêm field is_spam vào bảng reviews
        // Hoặc tạo bảng spam_reports riêng
        $review->update(['is_spam' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu đánh giá là spam!'
        ]);
    }
}