<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('product.category')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('user.wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id'
            ]);

            $userId = Auth::id();
            $productId = $request->product_id;

            $wishlist = Wishlist::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($wishlist) {
                // Đã yêu thích, xóa khỏi wishlist
                $wishlist->delete();
                $isWishlisted = false;
            } else {
                // Chưa yêu thích, thêm vào wishlist
                Wishlist::create([
                    'user_id' => $userId,
                    'product_id' => $productId
                ]);
                $isWishlisted = true;
            }

            return response()->json([
                'success' => true,
                'is_wishlisted' => $isWishlisted,
                'message' => $isWishlisted ? 'Đã thêm vào yêu thích' : 'Đã xóa khỏi yêu thích'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove(Request $request, $id)
    {
        $wishlist = Wishlist::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$wishlist) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm trong yêu thích'], 404);
            }
            return back()->with('error', 'Không tìm thấy sản phẩm trong yêu thích');
        }

        $wishlist->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa khỏi yêu thích']);
        }

        return back()->with('success', 'Đã xóa khỏi yêu thích');
    }
}