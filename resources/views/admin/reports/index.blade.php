@extends('admin.layouts.app')
@section('title', 'Báo cáo thống kê')
@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="reports-header">
                <div class="header-content">
                    <h2 class="header-title">
                        <i class="fas fa-chart-line me-3"></i>
                        Báo cáo thống kê
                    </h2>
                    <p class="header-subtitle">Phân tích doanh thu và hiệu suất kinh doanh</p>
                </div>
                <div class="header-actions">
                    <!-- <form method="GET" action="{{ route('admin.reports.index') }}" class="d-inline me-3">
                        <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $categoryFilter == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </form> -->
                    <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-modern btn-outline-primary">
                        <i class="fas fa-file-csv me-2"></i>
                        Xuất CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-stat-card stat-orders">
                <div class="stat-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" data-count="{{ $totalOrders }}">0</div>
                    <div class="stat-label">Tổng đơn hàng</div>
                    <div class="stat-change {{ $orderGrowth >= 0 ? 'positive' : 'negative' }}">
                        <i class="fas fa-arrow-{{ $orderGrowth >= 0 ? 'up' : 'down' }}"></i>
                        <span>{{ $orderGrowth >= 0 ? '+' : '' }}{{ number_format($orderGrowth, 1) }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-stat-card stat-customers">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" data-count="{{ $totalCustomers }}">0</div>
                    <div class="stat-label">Khách hàng</div>
                    <div class="stat-change {{ $customerGrowth >= 0 ? 'positive' : 'negative' }}">
                        <i class="fas fa-arrow-{{ $customerGrowth >= 0 ? 'up' : 'down' }}"></i>
                        <span>{{ $customerGrowth >= 0 ? '+' : '' }}{{ number_format($customerGrowth, 1) }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-stat-card stat-revenue">
                <div class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" data-count="{{ $totalRevenue }}">0</div>
                    <div class="stat-label">Tổng doanh thu (VNĐ)</div>
                    <div class="stat-change {{ $revenueGrowth >= 0 ? 'positive' : 'negative' }}">
                        <i class="fas fa-arrow-{{ $revenueGrowth >= 0 ? 'up' : 'down' }}"></i>
                        <span>{{ $revenueGrowth >= 0 ? '+' : '' }}{{ number_format($revenueGrowth, 1) }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="report-stat-card stat-growth">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ number_format(($revenueGrowth + $orderGrowth + $customerGrowth) / 3, 1) }}%</div>
                    <div class="stat-label">Tăng trưởng TB</div>
                    <div class="stat-change {{ (($revenueGrowth + $orderGrowth + $customerGrowth) / 3) >= 0 ? 'positive' : 'negative' }}">
                        <i class="fas fa-arrow-{{ (($revenueGrowth + $orderGrowth + $customerGrowth) / 3) >= 0 ? 'up' : 'down' }}"></i>
                        <span>{{ (($revenueGrowth + $orderGrowth + $customerGrowth) / 3) >= 0 ? '+' : '' }}{{ number_format(($revenueGrowth + $orderGrowth + $customerGrowth) / 3, 1) }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Charts Section -->
    <div class="row mb-5">
        <!-- Category Revenue Chart -->
        <div class="col-12 mb-5">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <h4><i class="fas fa-chart-bar me-2"></i>Doanh thu theo danh mục</h4>
                        <p>Phân tích doanh thu từng danh mục sản phẩm</p>
                    </div>
                    <div class="chart-actions">
                        <div class="chart-filters">
                            <!-- <select class="form-select form-select-sm" id="categoryFilter">
                                <option value="all">Tất cả danh mục</option>
                                @foreach($categoryRevenue as $revenue)
                                    <option value="{{ $revenue->category_id }}">{{ $revenue->category_name ?? $revenue->category_id }}</option>
                                @endforeach
                            </select> -->
                            <form method="GET" action="{{ route('admin.reports.index') }}" class="d-inline me-3">
                                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">Tất cả danh mục</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $categoryFilter == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="chart-container">
                                <canvas id="categoryRevenueChart"></canvas>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="chart-summary">
                                <h6>Thống kê chi tiết</h6>
                                <div class="summary-list">
                                    @foreach($categoryRevenue as $revenue)
                                    <div class="summary-item">
                                        <div class="summary-label">
                                            <span class="summary-color color-{{ $loop->index % 6 }}"></span>
                                            {{ $revenue->category_name ?? $revenue->category_id }}
                                        </div>
                                        <div class="summary-value">{{ number_format((float) $revenue->total_revenue, 0) }} VNĐ</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Revenue by Date Chart -->
        <div class="col-lg-6 mb-4">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <h5><i class="fas fa-calendar-day me-2"></i>Doanh thu theo ngày</h5>
                        <p>Xu hướng doanh thu hàng ngày</p>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="chart-container">
                        <canvas id="revenueByDateChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue by Month Chart -->
        <div class="col-lg-6 mb-4">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <h5><i class="fas fa-calendar-alt me-2"></i>Doanh thu theo tháng</h5>
                        <p>Phân tích doanh thu theo tháng</p>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="chart-container">
                        <canvas id="revenueByMonthChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue by Year Chart -->
        <div class="col-lg-6 mb-4">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <h5><i class="fas fa-calendar me-2"></i>Doanh thu theo năm</h5>
                        <p>Tổng quan doanh thu theo năm</p>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="chart-container">
                        <canvas id="revenueByYearChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Chart -->
        <div class="col-lg-6 mb-4">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <h5><i class="fas fa-credit-card me-2"></i>Phương thức thanh toán</h5>
                        <p>Phân tích doanh thu theo phương thức thanh toán</p>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="chart-container">
                        <canvas id="revenueByPaymentMethodChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Section -->
    <div class="row">
        <div class="col-12">
            <div class="data-table-card">
                <div class="table-header">
                    <h5><i class="fas fa-table me-2"></i>Chi tiết dữ liệu</h5>
                    <div class="table-actions">
                        <button class="btn btn-modern btn-outline-primary btn-sm" onclick="toggleTable('paymentTable')">
                            <i class="fas fa-eye me-1"></i>
                            Hiện/Ẩn bảng
                        </button>
                    </div>
                </div>
                <div class="table-body" id="paymentTable">
                    <div class="table-responsive">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-credit-card me-1"></i>Phương thức</th>
                                    <th><i class="fas fa-dollar-sign me-1"></i>Doanh thu</th>
                                    <th><i class="fas fa-shopping-bag me-1"></i>Số đơn</th>
                                    <th><i class="fas fa-percentage me-1"></i>Tỷ lệ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($revenueByPaymentMethod as $pm)
                                <tr>
                                    <td>
                                        <span class="payment-method-badge">
                                            <i class="fas fa-{{ $pm->payment_method === 'cash' ? 'money-bill' : 'credit-card' }}"></i>
                                            {{ strtoupper($pm->payment_method ?? 'other') }}
                                        </span>
                                    </td>
                                    <td class="revenue-amount">{{ number_format((float) $pm->total_revenue, 0) }} VNĐ</td>
                                    <td class="order-count">{{ $pm->order_count }}</td>
                                    <td>
                                        <div class="progress-container">
                                            @php
                                                $totalRevenueAll = max(1, (float) $revenueByPaymentMethod->sum('total_revenue'));
                                                $percent = ($pm->total_revenue / $totalRevenueAll) * 100;
                                            @endphp
                                            <div class="progress-bar" data-width="{{ sprintf('%.2f', (float) $percent) }}"></div>
                                            <span class="progress-text">{{ number_format($percent, 1) }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Apply progress widths from data-width to avoid inline style parsing issues
        document.querySelectorAll('.progress-bar[data-width]').forEach(function(el){
            const w = parseFloat(el.getAttribute('data-width')) || 0;
            el.style.width = w.toFixed(2) + '%';
        });
        // Animated counter for stats
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString('vi-VN');
            }, 20);
        }

        // Animate all counters
        document.querySelectorAll('.stat-number[data-count]').forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            animateCounter(counter, target);
        });

        // Chart colors
        const chartColors = {
            primary: ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'],
            gradient: {
                blue: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                pink: 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                cyan: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                orange: 'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)',
                green: 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)'
            }
        };

        // Category Revenue - Enhanced Bar Chart
        const categoryRevenue = JSON.parse(String.raw`{!! json_encode($categoryRevenue, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`);
        const catLabels = categoryRevenue.map(i => i.category_name || i.category_id);
        const catValues = categoryRevenue.map(i => Number(i.total_revenue));
        const catCtx = document.getElementById('categoryRevenueChart');

        if (catCtx && catLabels.length) {
            new Chart(catCtx, {
                type: 'bar',
                data: {
                    labels: catLabels,
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: catValues,
                        backgroundColor: chartColors.primary.map(color => color + '80'),
                        borderColor: chartColors.primary,
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: '#667eea',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#666'
                            }
                        },
                        y: {
                            grid: {
                                color: '#f0f0f0'
                            },
                            ticks: {
                                color: '#666',
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }

        // Revenue by Date - Enhanced Line Chart
        const byDate = JSON.parse(String.raw`{!! json_encode($revenueByDate, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`);
        const dateLabels = byDate.map(i => i.date);
        const dateValues = byDate.map(i => Number(i.total_revenue));
        const dateCtx = document.getElementById('revenueByDateChart');

        if (dateCtx && dateLabels.length) {
            new Chart(dateCtx, {
                type: 'line',
                data: {
                    labels: dateLabels,
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: dateValues,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: '#10B981',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#666'
                            }
                        },
                        y: {
                            grid: {
                                color: '#f0f0f0'
                            },
                            ticks: {
                                color: '#666',
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }

        // Revenue by Month - Enhanced Bar Chart
        const byMonth = JSON.parse(String.raw`{!! json_encode($revenueByMonth, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`);
        const monthLabels = byMonth.map(i => i.month);
        const monthValues = byMonth.map(i => Number(i.total_revenue));
        const monthCtx = document.getElementById('revenueByMonthChart');

        if (monthCtx && monthLabels.length) {
            new Chart(monthCtx, {
                type: 'bar',
                data: {
                    labels: monthLabels,
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: monthValues,
                        backgroundColor: chartColors.primary.map(color => color + '80'),
                        borderColor: chartColors.primary,
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: '#F59E0B',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#666'
                            }
                        },
                        y: {
                            grid: {
                                color: '#f0f0f0'
                            },
                            ticks: {
                                color: '#666',
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }

        // Revenue by Year - Enhanced Bar Chart
        const byYear = JSON.parse(String.raw`{!! json_encode($revenueByYear, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`);
        const yearLabels = byYear.map(i => i.year);
        const yearValues = byYear.map(i => Number(i.total_revenue));
        const yearCtx = document.getElementById('revenueByYearChart');

        if (yearCtx && yearLabels.length) {
            new Chart(yearCtx, {
                type: 'bar',
                data: {
                    labels: yearLabels,
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: yearValues,
                        backgroundColor: chartColors.primary.map(color => color + '80'),
                        borderColor: chartColors.primary,
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: '#8B5CF6',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#666'
                            }
                        },
                        y: {
                            grid: {
                                color: '#f0f0f0'
                            },
                            ticks: {
                                color: '#666',
                                callback: function(value) {
                                    return value.toLocaleString('vi-VN') + ' VNĐ';
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }
        // Payment Method - Enhanced Pie Chart
        const paymentData = JSON.parse(String.raw`{!! json_encode($revenueByPaymentMethod, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`);
        const labels = paymentData.map(i => (i.payment_method || 'other').toUpperCase());
        const values = paymentData.map(i => Number(i.total_revenue));

        const ctx = document.getElementById('revenueByPaymentMethodChart');
        if (ctx && labels.length) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: chartColors.primary,
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverBorderWidth: 5,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: '#667eea',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${label}: ${value.toLocaleString('vi-VN')} VNĐ (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }

        // Utility functions
        function toggleTable(tableId) {
            const table = document.getElementById(tableId);
            if (table.style.display === 'none') {
                table.style.display = 'block';
            } else {
                table.style.display = 'none';
            }
        }
    });
</script>
@endpush
@endsection

@push('styles')
<style>
.summary-color.color-0 { background-color: #667eea; }
.summary-color.color-1 { background-color: #764ba2; }
.summary-color.color-2 { background-color: #f093fb; }
.summary-color.color-3 { background-color: #f5576c; }
.summary-color.color-4 { background-color: #4facfe; }
.summary-color.color-5 { background-color: #00f2fe; }
.stat-change.negative {
    color: #dc3545 !important;
}

.stat-change.negative i {
    color: #dc3545 !important;
}

.stat-change.positive {
    color: #28a745 !important;
}

.stat-change.positive i {
    color: #28a745 !important;
}
</style>
@endpush