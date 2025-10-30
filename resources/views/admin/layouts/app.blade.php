<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bảng điều khiển Quản trị') - Quản trị cửa hàng TruongSon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .top-navbar {
            background: white;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
        }
        
        /* Modern Stats Cards */
        .stats-card-modern {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stats-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stats-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .stats-card-categories {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stats-card-products {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .stats-card-users {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .stats-content {
            flex: 1;
        }
        
        .stats-number {
            font-size: 2.8rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        
        .stats-change {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .stats-change.positive {
            color: rgba(255,255,255,0.9);
        }
        
        .stats-change i {
            margin-right: 5px;
        }
        
        /* Modern Cards */
        .modern-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }
        
        .modern-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .modern-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            border: none;
            padding: 20px 25px;
        }
        
        .header-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
        }
        
        /* Modern List */
        .modern-list {
            margin: 0;
        }
        
        .modern-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .modern-list-item:last-child {
            border-bottom: none;
        }
        
        .modern-list-item:hover {
            background: #f8f9fa;
            margin: 0 -20px;
            padding: 15px 20px;
            border-radius: 10px;
        }
        
        .item-content {
            flex: 1;
        }
        
        .item-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .item-subtitle {
            color: #666;
            font-size: 0.9rem;
        }
        
        .item-badge {
            margin-left: 15px;
        }
        
        .price-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .role-admin {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
        }
        
        .role-user {
            background: linear-gradient(135deg, #2ed573 0%, #1e90ff 100%);
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        /* Modern Buttons */
        .btn-modern {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Quick Actions */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .quick-action-btn {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .quick-action-btn:hover {
            background: #e9ecef;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: #333;
        }
        
        .action-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
        }
        
        .action-text span {
            font-weight: 600;
            display: block;
            margin-bottom: 3px;
        }
        
        .action-text small {
            color: #666;
            font-size: 0.85rem;
        }
        
        /* Management Grid */
        .management-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .management-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 25px 20px;
            background: white;
            border-radius: 15px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            border: 2px solid #f0f0f0;
            position: relative;
            overflow: hidden;
        }
        
        .management-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            color: #333;
        }
        
        .create-card:hover {
            border-color: #28a745;
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        }
        
        .manage-card:hover {
            border-color: #007bff;
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        }
        
        .management-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 24px;
            color: white;
        }
        
        .create-card .management-icon {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .manage-card .management-icon {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
        }
        
        .management-content h6 {
            font-weight: 600;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .management-content p {
            font-size: 0.9rem;
            color: #666;
            text-align: center;
            margin: 0;
        }
        
        /* Ripple Effect */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        /* Dashboard Chart Styles */
        .chart-container {
            position: relative;
            height: 300px;
            margin: 0;
        }

        .chart-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .chart-actions select {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.85rem;
        }

        .chart-actions select option {
            background: #333;
            color: white;
        }

        .chart-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 15px;
        }

        .chart-summary .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .chart-summary .summary-item:last-child {
            border-bottom: none;
        }

        .chart-summary .summary-label {
            display: flex;
            align-items: center;
            font-weight: 500;
            color: #333;
            font-size: 0.9rem;
        }

        .chart-summary .summary-color {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .chart-summary .summary-value {
            font-weight: 600;
            color: #667eea;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .stats-card-modern {
                margin-bottom: 15px;
            }
            
            .stats-number {
                font-size: 2.2rem;
            }
            
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .management-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-container {
                height: 250px;
            }

            .chart-actions {
                flex-direction: column;
                gap: 8px;
            }
        }
        
        @media (max-width: 576px) {
            .management-grid {
                grid-template-columns: 1fr;
            }
            
            .modern-card-header {
                padding: 15px 20px;
            }
            
            .header-icon {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }

        /* Reports Specific Styles */
        .reports-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .header-subtitle {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .header-actions .form-select {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.9rem;
            min-width: 150px;
        }

        .header-actions .form-select option {
            background: #333;
            color: white;
        }

        .header-actions .form-select:focus {
            background: rgba(255,255,255,0.3);
            border-color: rgba(255,255,255,0.5);
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
        }

        /* Report Stats Cards */
        .report-stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .report-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .report-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .stat-orders::before {
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-customers::before {
            background: linear-gradient(90deg, #f093fb, #f5576c);
        }

        .stat-revenue::before {
            background: linear-gradient(90deg, #4facfe, #00f2fe);
        }

        .stat-growth::before {
            background: linear-gradient(90deg, #a8edea, #fed6e3);
        }

        .report-stat-card .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 24px;
            color: white;
        }

        .stat-orders .stat-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-customers .stat-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-revenue .stat-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-growth .stat-icon {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .report-stat-card .stat-content {
            flex: 1;
        }

        .report-stat-card .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 5px;
            color: #333;
        }

        .report-stat-card .stat-label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 8px;
        }

        .report-stat-card .stat-change {
            display: flex;
            align-items: center;
            font-size: 0.8rem;
            font-weight: 600;
            color: #28a745;
        }

        .report-stat-card .stat-change i {
            margin-right: 5px;
        }

        /* Chart Cards */
        .chart-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            overflow: hidden;
        }

        .chart-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chart-title h4, .chart-title h5 {
            margin: 0;
            font-weight: 600;
        }

        .chart-title p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .chart-actions {
            display: flex;
            gap: 10px;
        }

        .chart-filters select {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
        }

        .chart-filters select option {
            background: #333;
            color: white;
        }

        .chart-body {
            padding: 25px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .chart-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
        }

        .chart-summary h6 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .summary-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            display: flex;
            align-items: center;
            font-weight: 500;
            color: #333;
        }

        .summary-color {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .summary-value {
            font-weight: 600;
            color: #667eea;
        }

        /* Data Table Card */
        .data-table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .table-body {
            padding: 25px;
        }

        .modern-table {
            margin: 0;
        }

        .modern-table thead th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #333;
            padding: 15px;
        }

        .modern-table tbody td {
            border: none;
            padding: 15px;
            vertical-align: middle;
        }

        .modern-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .modern-table tbody tr:hover {
            background: #f8f9fa;
        }

        .payment-method-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8f9fa;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            color: #333;
        }

        .revenue-amount {
            font-weight: 600;
            color: #28a745;
        }

        .order-count {
            font-weight: 600;
            color: #667eea;
        }

        .progress-container {
            position: relative;
            background: #e9ecef;
            border-radius: 10px;
            height: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 0.8rem;
            font-weight: 600;
            color: #333;
        }

        /* Responsive for Reports */
        @media (max-width: 768px) {
            .reports-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .header-title {
                font-size: 1.5rem;
            }

            .report-stat-card {
                flex-direction: column;
                text-align: center;
            }

            .report-stat-card .stat-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .chart-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .chart-container {
                height: 250px;
            }
        }

        @media (max-width: 576px) {
            .chart-container {
                height: 200px;
            }

            .table-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="p-4 flex-grow-1">
            <h4 class="text-center mb-4">
                <i class="fas fa-cog"></i>
                Quản trị
            </h4>
            
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    Bảng điều khiển
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="fas fa-list"></i>
                    Danh mục
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    <i class="fas fa-box"></i>
                    Sản phẩm
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
                    <i class="fas fa-ticket-alt"></i>
                    Mã giảm giá
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                    <i class="fas fa-shopping-bag"></i>
                    Đơn hàng
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="fas fa-users"></i>
                    Người dùng
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
                    <i class="fas fa-star"></i>
                    Đánh giá
                </a>    
                <a class="nav-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}" href="{{ route('admin.chat.index') }}">
                    <i class="fas fa-comments"></i>
                    Chat
                    <span id="chatUnreadCount" class="badge bg-secondary ms-2">0</span>
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}" href="{{ route('admin.faq.index') }}">
                    <i class="fas fa-question-circle"></i>
                    FAQ
                </a>
                
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    <i class="fas fa-chart-bar"></i>
                    Báo cáo thống kê
                </a>
            </nav>
        </div>
        
        <!-- Footer sidebar với các nút cuối -->
        <div class="p-4 border-top" style="border-color: rgba(255,255,255,0.2) !important;">
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.show') }}">
                    <i class="fas fa-user-circle"></i>
                    Hồ sơ cá nhân
                </a>
                
                
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    Đăng xuất
                </a>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">@yield('title', 'Bảng điều khiển')</h4>
                <small class="text-muted">Chào mừng trở lại, {{ Auth::user()->name }}!</small>
            </div>
            <div>
                <span class="badge bg-primary">{{ Auth::user()->role == 'admin' ? 'Quản trị viên' : 'Người dùng' }}</span>
            </div>
        </div>

        <!-- Content -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Load unread chat count
        function loadChatUnreadCount() {
            fetch('{{ route("admin.chat.unread-count") }}')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    const badge = document.getElementById('chatUnreadCount');
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.className = 'badge bg-danger ms-2';
                    } else {
                        badge.textContent = '0';
                        badge.className = 'badge bg-secondary ms-2';
                    }
                })
                .catch(error => {
                    console.error('Error loading chat unread count:', error);
                    const badge = document.getElementById('chatUnreadCount');
                    if (badge) {
                        badge.textContent = '0';
                        badge.className = 'badge bg-secondary ms-2';
                    }
                });
        }

        // Load unread count on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadChatUnreadCount();
            
            // Auto refresh every 30 seconds
            setInterval(loadChatUnreadCount, 30000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>
