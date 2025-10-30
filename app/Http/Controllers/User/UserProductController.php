<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        // Filter by category if provided
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        
        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->paginate(12);
        $categories = Category::withCount('products')->get();
        
        // Load wishlist status for authenticated users
        if (auth()->check()) {
            $wishlistProductIds = auth()->user()->wishlists()->pluck('product_id')->toArray();
            $products->getCollection()->transform(function ($product) use ($wishlistProductIds) {
                $product->is_wishlisted = in_array($product->id, $wishlistProductIds);
                return $product;
            });
        }
        
        return view('user.products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'reviews.user'])->findOrFail($id);
        $relatedProducts = Product::where('category_id', $product->category_id)
                                 ->where('id', '!=', $id)
                                 ->take(4)
                                 ->get();
        
        return view('user.products.show', compact('product', 'relatedProducts'));
    }
}
