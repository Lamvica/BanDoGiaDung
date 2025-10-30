<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalUsers = User::count();
        
        // Tính toán tăng trưởng danh mục
        $currentMonthCategories = Category::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $previousMonthCategories = Category::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
        
        $categoryGrowth = 0;
        if ($previousMonthCategories > 0) {
            $categoryGrowth = (($currentMonthCategories - $previousMonthCategories) / $previousMonthCategories) * 100;
        }
        
        // Tính toán tăng trưởng sản phẩm
        $currentMonthProducts = Product::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $previousMonthProducts = Product::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
        
        $productGrowth = 0;
        if ($previousMonthProducts > 0) {
            $productGrowth = (($currentMonthProducts - $previousMonthProducts) / $previousMonthProducts) * 100;
        }
        
        // Tính toán tăng trưởng người dùng
        $currentMonthUsers = User::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $previousMonthUsers = User::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
        
        $userGrowth = 0;
        if ($previousMonthUsers > 0) {
            $userGrowth = (($currentMonthUsers - $previousMonthUsers) / $previousMonthUsers) * 100;
        }
        
        // Dữ liệu cho biểu đồ doanh thu 7 ngày qua
        $revenueData = $this->getRevenueData();
        
        // Dữ liệu trạng thái đơn hàng
        $orderStatusData = $this->getOrderStatusData();
        
        // Dữ liệu sản phẩm bán chạy
        $topProductsData = $this->getTopProductsData();
        
        // Dữ liệu tăng trưởng người dùng
        $userGrowthData = $this->getUserGrowthData();
        
        return view('admin.dashboard', compact(
            'totalCategories', 
            'totalProducts', 
            'totalUsers',
            'categoryGrowth',
            'productGrowth',
            'userGrowth',
            'revenueData',
            'orderStatusData',
            'topProductsData',
            'userGrowthData'
        ));
    }
    
    private function getRevenueData()
    {
        $last7Days = [];
        $revenueData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $last7Days[] = $date->format('d/m');
            
            $revenue = Order::where('orders.status', 'delivered')
                ->whereDate('orders.created_at', $date->format('Y-m-d'))
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->sum(DB::raw('order_items.price * order_items.quantity'));
                
            $revenueData[] = $revenue;
        }
        
        return [
            'labels' => $last7Days,
            'data' => $revenueData
        ];
    }
    
    private function getOrderStatusData()
    {
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $statusData = [];
        $statusLabels = [];
        
        foreach ($statuses as $status) {
            $count = Order::where('orders.status', $status)->count();
            if ($count > 0) {
                $statusData[] = $count;
                $statusLabels[] = $this->getStatusText($status);
            }
        }
        
        return [
            'labels' => $statusLabels,
            'data' => $statusData,
            'pendingOrders' => Order::where('orders.status', 'pending')->count(),
            'processingOrders' => Order::where('orders.status', 'processing')->count(),
            'shippedOrders' => Order::where('orders.status', 'shipped')->count(),
            'deliveredOrders' => Order::where('orders.status', 'delivered')->count(),
            'cancelledOrders' => Order::where('orders.status', 'cancelled')->count()
        ];
    }
    
    private function getTopProductsData()
    {
        $topProducts = OrderItem::select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'delivered')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();
            
        return [
            'labels' => $topProducts->pluck('name')->toArray(),
            'data' => $topProducts->pluck('total_sold')->toArray()
        ];
    }
    
    private function getUserGrowthData()
    {
        $last6Months = [];
        $userGrowthData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $last6Months[] = $date->format('M');
            
            $newUsers = User::whereMonth('users.created_at', $date->month)
                ->whereYear('users.created_at', $date->year)
                ->count();
                
            $userGrowthData[] = $newUsers;
        }
        
        return [
            'labels' => $last6Months,
            'data' => $userGrowthData
        ];
    }
    
    private function getStatusText($status)
    {
        $statusMap = [
            'pending' => 'Chờ xử lý',
            'processing' => 'Đang xử lý',
            'shipped' => 'Đã gửi hàng',
            'delivered' => 'Đã giao hàng',
            'cancelled' => 'Đã hủy'
        ];
        
        return $statusMap[$status] ?? $status;
    }
}
