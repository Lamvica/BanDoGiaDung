<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);
        
        // Debug: Log request parameters
        \Log::info('Order filter request:', $request->all());
        
        // Lọc theo ngày đặt
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
            \Log::info('Filtering by date_from:', ['date_from' => $request->date_from]);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
            \Log::info('Filtering by date_to:', ['date_to' => $request->date_to]);
        }
        
        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
            \Log::info('Filtering by status:', ['status' => $request->status]);
        }
        
        // Lọc theo hình thức thanh toán
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
            \Log::info('Filtering by payment_method:', ['payment_method' => $request->payment_method]);
        }
        
        // Lọc theo trạng thái thanh toán
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
            \Log::info('Filtering by payment_status:', ['payment_status' => $request->payment_status]);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Truyền các tham số lọc để giữ lại trong pagination
        $orders->appends($request->query());
        
        \Log::info('Orders count after filtering:', ['count' => $orders->count()]);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $validated = $request->validate([
            'shipping_status' => 'required|in:not_shipped,packaged,shipping,completed,cancelled'
        ]);
        $order->update([
            'shipping_status' => $validated['shipping_status']
        ]);
        return redirect()->back()->with('success', 'Cập nhật trạng thái giao hàng thành công!');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,cod_ordered,paid_momo',
        ]);
        
        $newStatus = $validated['status'];
        $oldStatus = $order->status;
        
        // Cập nhật trạng thái đơn hàng
        $order->update([
            'status' => $newStatus
        ]);
        
        // Tự động cập nhật trạng thái thanh toán cho đơn hàng COD
        $order->updatePaymentStatusOnStatusChange($newStatus);
        
        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

}
