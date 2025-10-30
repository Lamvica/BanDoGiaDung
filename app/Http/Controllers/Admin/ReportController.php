<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Chỉ tính doanh thu cho đơn hàng đã giao hàng thành công
        $successStatus = 'delivered';
        
        // Lọc theo danh mục nếu có
        $categoryFilter = $request->get('category_id');
        // 1) Doanh thu theo danh mục
        $categoryRevenueQuery = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select(
                'products.category_id',
                'categories.name as category_name',
                DB::raw('SUM(order_items.price * order_items.quantity) AS total_revenue'),
                DB::raw('SUM(order_items.quantity) AS total_qty')
            )
            ->where('orders.status', $successStatus);
            
        if ($categoryFilter) {
            $categoryRevenueQuery->where('products.category_id', $categoryFilter);
        }
        
        $categoryRevenue = $categoryRevenueQuery->groupBy('products.category_id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();
        // 2) Tổng số đơn hàng
        $totalOrders = Order::count();
        // 3) Tổng số khách hàng
        $totalCustomers = DB::table('users')->where('role', 'user')->count();
        // 4) Doanh thu theo ngày
        $revenueByDateQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('DATE(orders.created_at) AS date, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('date');
        $revenueByDate = $revenueByDateQuery->get();
        // 5) Doanh thu theo tháng
        $revenueByMonthQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('DATE_FORMAT(orders.created_at, "%Y-%m") AS month, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy('month')
            ->orderBy('month');
        $revenueByMonth = $revenueByMonthQuery->get();
        // 6) Doanh thu theo năm
        $revenueByYearQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('YEAR(orders.created_at) AS year, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy('year')
            ->orderBy('year');
        $revenueByYear = $revenueByYearQuery->get();
        // 7) Doanh thu theo phương thức thanh toán
        $revenueByPaymentMethodQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('orders.payment_method AS payment_method, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy('orders.payment_method')
            ->orderByDesc('total_revenue');
        $revenueByPaymentMethod = $revenueByPaymentMethodQuery->get();
        // Tính toán tăng trưởng doanh thu
        $currentMonthRevenue = $revenueByMonth->where('month', now()->format('Y-m'))->first();
        $previousMonthRevenue = $revenueByMonth->where('month', now()->subMonth()->format('Y-m'))->first();
        
        $revenueGrowth = 0;
        if ($currentMonthRevenue && $previousMonthRevenue) {
            $revenueGrowth = (($currentMonthRevenue->total_revenue - $previousMonthRevenue->total_revenue) / $previousMonthRevenue->total_revenue) * 100;
        }
        
        // Tính toán tăng trưởng đơn hàng
        $currentMonthOrders = Order::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $previousMonthOrders = Order::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
            
        $orderGrowth = 0;
        if ($previousMonthOrders > 0) {
            $orderGrowth = (($currentMonthOrders - $previousMonthOrders) / $previousMonthOrders) * 100;
        }
        
        // Tính toán tăng trưởng khách hàng
        $currentMonthCustomers = DB::table('users')
            ->where('role', 'user')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $previousMonthCustomers = DB::table('users')
            ->where('role', 'user')
            ->whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
            
        $customerGrowth = 0;
        if ($previousMonthCustomers > 0) {
            $customerGrowth = (($currentMonthCustomers - $previousMonthCustomers) / $previousMonthCustomers) * 100;
        }
        
        // Tổng doanh thu hiện tại
        $totalRevenue = $categoryRevenue->sum('total_revenue');
        
        // Lấy danh sách categories cho filter
        $categories = Category::all();
        
        return view('admin.reports.index', compact(
            'categoryRevenue',
            'totalOrders',
            'totalCustomers',
            'revenueByDate',
            'revenueByMonth',
            'revenueByYear',
            'revenueByPaymentMethod',
            'categories',
            'categoryFilter',
            'totalRevenue',
            'revenueGrowth',
            'orderGrowth',
            'customerGrowth'
        ));
    }
    
    public function export(Request $request)
    {
        // Lấy dữ liệu báo cáo
        $successStatus = 'delivered';
        $categoryFilter = $request->get('category_id');
        
        // Doanh thu theo danh mục
        $categoryRevenueQuery = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select(
                'products.category_id',
                'categories.name as category_name',
                DB::raw('SUM(order_items.price * order_items.quantity) AS total_revenue'),
                DB::raw('SUM(order_items.quantity) AS total_qty')
            )
            ->where('orders.status', $successStatus);
            
        if ($categoryFilter) {
            $categoryRevenueQuery->where('products.category_id', $categoryFilter);
        }
        
        $categoryRevenue = $categoryRevenueQuery->groupBy('products.category_id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();
        
        // Tổng số đơn hàng và khách hàng
        $totalOrders = Order::count();
        $totalCustomers = DB::table('users')->where('role', 'user')->count();
        
        // Doanh thu theo ngày
        $revenueByDate = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('DATE(orders.created_at) AS date, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('date')
            ->get();
        
        // Doanh thu theo tháng
        $revenueByMonth = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('DATE_FORMAT(orders.created_at, "%Y-%m") AS month, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Doanh thu theo năm
        $revenueByYear = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('YEAR(orders.created_at) AS year, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy('year')
            ->orderBy('year')
            ->get();
        
        // Doanh thu theo phương thức thanh toán
        $revenueByPaymentMethod = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $successStatus)
            ->selectRaw('orders.payment_method AS payment_method, SUM(order_items.price * order_items.quantity) AS total_revenue, COUNT(DISTINCT orders.id) AS order_count')
            ->groupBy('orders.payment_method')
            ->orderByDesc('total_revenue')
            ->get();
        
        // Tạo file CSV
        $filename = 'bao-cao-thong-ke-' . now()->format('Y-m-d-H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($totalOrders, $totalCustomers, $categoryRevenue, $revenueByDate, $revenueByMonth, $revenueByYear, $revenueByPaymentMethod) {
            $file = fopen('php://output', 'w');
            
            // BOM để hiển thị tiếng Việt đúng
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Tiêu đề chính
            fputcsv($file, ['BÁO CÁO THỐNG KÊ DOANH THU']);
            fputcsv($file, []);
            
            // Tổng quan
            fputcsv($file, ['TỔNG QUAN']);
            fputcsv($file, ['Tổng số đơn hàng', $totalOrders]);
            fputcsv($file, ['Tổng số khách hàng', $totalCustomers]);
            fputcsv($file, ['Ngày xuất báo cáo', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []);
            
            // Doanh thu theo danh mục
            fputcsv($file, ['DOANH THU THEO DANH MỤC']);
            fputcsv($file, ['Danh mục', 'Tổng doanh thu (VNĐ)', 'Số lượng bán']);
            foreach ($categoryRevenue as $item) {
                fputcsv($file, [
                    $item->category_name ?? $item->category_id,
                    number_format($item->total_revenue, 0, ',', '.'),
                    $item->total_qty ?? 0
                ]);
            }
            fputcsv($file, []);
            
            // Doanh thu theo ngày
            fputcsv($file, ['DOANH THU THEO NGÀY']);
            fputcsv($file, ['Ngày', 'Tổng doanh thu (VNĐ)', 'Số đơn hàng']);
            foreach ($revenueByDate as $item) {
                fputcsv($file, [
                    $item->date,
                    number_format($item->total_revenue, 0, ',', '.'),
                    $item->order_count ?? 0
                ]);
            }
            fputcsv($file, []);
            
            // Doanh thu theo tháng
            fputcsv($file, ['DOANH THU THEO THÁNG']);
            fputcsv($file, ['Tháng', 'Tổng doanh thu (VNĐ)', 'Số đơn hàng']);
            foreach ($revenueByMonth as $item) {
                fputcsv($file, [
                    $item->month,
                    number_format($item->total_revenue, 0, ',', '.'),
                    $item->order_count ?? 0
                ]);
            }
            fputcsv($file, []);
            
            // Doanh thu theo năm
            fputcsv($file, ['DOANH THU THEO NĂM']);
            fputcsv($file, ['Năm', 'Tổng doanh thu (VNĐ)', 'Số đơn hàng']);
            foreach ($revenueByYear as $item) {
                fputcsv($file, [
                    $item->year,
                    number_format($item->total_revenue, 0, ',', '.'),
                    $item->order_count ?? 0
                ]);
            }
            fputcsv($file, []);
            
            // Doanh thu theo phương thức thanh toán
            fputcsv($file, ['DOANH THU THEO PHƯƠNG THỨC THANH TOÁN']);
            fputcsv($file, ['Phương thức', 'Tổng doanh thu (VNĐ)', 'Số đơn hàng']);
            foreach ($revenueByPaymentMethod as $item) {
                fputcsv($file, [
                    strtoupper($item->payment_method ?? 'other'),
                    number_format($item->total_revenue, 0, ',', '.'),
                    $item->order_count ?? 0
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
