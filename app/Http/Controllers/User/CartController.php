<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getOrCreateCartId(int $userId): int
    {
        $cart = Cart::firstOrCreate(['user_id' => $userId]);
        return (int) $cart->id;
    }

    public function index(Request $request)
    {
        $userId = Auth::id();
        $cart = Cart::with(['items.product'])->where('user_id', $userId)->first();
        $items = [];
        $total = 0;

        if ($cart) {
            foreach ($cart->items as $item) {
                $price = $item->price ?? ($item->product->price ?? 0);
                $subtotal = $price * $item->quantity;
                $total += $subtotal;
                $items[] = [
                    'product' => $item->product,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('user.cart.index', compact('items', 'total'));
    }

    public function add(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cartId = $this->getOrCreateCartId(Auth::id());
        $item = CartItem::firstOrNew([
            'cart_id' => $cartId,
            'product_id' => $product->id,
        ]);
        $item->price = $item->price ?? $product->price; // snapshot first time
        $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
        if ($product->quantity !== null) {
            $item->quantity = min($item->quantity, (int) $product->quantity);
        }
        $item->save();

        // Return JSON response for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm sản phẩm vào giỏ hàng.',
                'cart_count' => $this->getCartItemCount(Auth::id())
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $quantity = max(0, (int) $request->input('quantity', 1));

        $cartId = $this->getOrCreateCartId(Auth::id());
        $item = CartItem::where('cart_id', $cartId)->where('product_id', $product->id)->first();

        if (! $item) {
            return back()->with('error', 'Sản phẩm không có trong giỏ.');
        }

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->quantity = $quantity;
            if ($product->quantity !== null) {
                $item->quantity = min($item->quantity, (int) $product->quantity);
            }
            $item->save();
        }

        return back()->with('success', 'Cập nhật giỏ hàng thành công.');
    }

    public function remove(Request $request, int $id)
    {
        $cartId = $this->getOrCreateCartId(Auth::id());
        CartItem::where('cart_id', $cartId)->where('product_id', $id)->delete();
        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    public function clear(Request $request)
    {
        $cartId = $this->getOrCreateCartId(Auth::id());
        CartItem::where('cart_id', $cartId)->delete();
        return back()->with('success', 'Đã làm trống giỏ hàng.');
    }

    // Get cart item count for AJAX requests
    public function count(Request $request)
    {
        $userId = Auth::id();
        $count = $this->getCartItemCount($userId);
        
        return response()->json(['count' => $count]);
    }

    // Helper method to get cart item count
    private function getCartItemCount(int $userId): int
    {
        $cart = Cart::where('user_id', $userId)->first();
        if (!$cart) {
            return 0;
        }
        
        return CartItem::where('cart_id', $cart->id)->sum('quantity');
    }
}


