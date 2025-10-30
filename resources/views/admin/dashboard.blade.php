@extends('admin.layouts.app')

@section('title', 'Bảng điều khiển')

@section('content')
<!-- Modern Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="stats-card-modern stats-card-categories">
            <div class="stats-icon">
                <i class="fas fa-list-alt"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number" data-count="{{ $totalCategories }}">0</div>
                <div class="stats-label">Danh mục</div>
                <div class="stats-change {{ $categoryGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $categoryGrowth >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ $categoryGrowth >= 0 ? '+' : '' }}{{ number_format($categoryGrowth, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="stats-card-modern stats-card-products">
            <div class="stats-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number" data-count="{{ $totalProducts }}">0</div>
                <div class="stats-label">Sản phẩm</div>
                <div class="stats-change {{ $productGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $productGrowth >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ $productGrowth >= 0 ? '+' : '' }}{{ number_format($productGrowth, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="stats-card-modern stats-card-users">
            <div class="stats-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number" data-count="{{ $totalUsers }}">0</div>
                <div class="stats-label">Người dùng</div>
                <div class="stats-change {{ $userGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $userGrowth >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ $userGrowth >= 0 ? '+' : '' }}{{ number_format($userGrowth, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Overview -->
<div class="row mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card modern-card">
            <div class="card-header modern-card-header">
                <div class="d-flex align-items-center">
                    <div class="header-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Doanh thu 7 ngày qua</h5>
                        <small class="text-white-50">Xu hướng doanh thu gần đây</small>
                    </div>
                </div>
               
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Orders Status Chart -->
    <div class="col-lg-4 mb-4">
        <div class="card modern-card">
            <div class="card-header modern-card-header">
                <div class="d-flex align-items-center">
                    <div class="header-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Trạng thái đơn hàng</h5>
                        <small class="text-white-50">Phân bố đơn hàng</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="ordersStatusChart"></canvas>
                </div>
                <div class="chart-summary mt-3">
                    <div class="summary-item">
                        <span class="summary-label">
                            <span class="summary-color" style="background: #FFC107;"></span>
                            Chờ xử lý
                        </span>
                        <span class="summary-value">{{ $orderStatusData['pendingOrders'] ?? 0 }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">
                            <span class="summary-color" style="background: #0DCAF0;"></span>
                            Đang xử lý
                        </span>
                        <span class="summary-value">{{ $orderStatusData['processingOrders'] ?? 0 }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">
                            <span class="summary-color" style="background: #0D6EFD;"></span>
                            Đã gửi hàng
                        </span>
                        <span class="summary-value">{{ $orderStatusData['shippedOrders'] ?? 0 }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">
                            <span class="summary-color" style="background: #198754;"></span>
                            Đã giao hàng
                        </span>
                        <span class="summary-value">{{ $orderStatusData['deliveredOrders'] ?? 0 }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">
                            <span class="summary-color" style="background: #DC3545;"></span>
                            Đã hủy
                        </span>
                        <span class="summary-value">{{ $orderStatusData['cancelledOrders'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Charts -->
<div class="row mb-4">
    <!-- Top Products Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card modern-card">
            <div class="card-header modern-card-header">
                <div class="d-flex align-items-center">
                    <div class="header-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Sản phẩm bán chạy</h5>
                        <small class="text-white-50">Top 5 sản phẩm được mua nhiều nhất</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- User Growth Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card modern-card">
            <div class="card-header modern-card-header">
                <div class="d-flex align-items-center">
                    <div class="header-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Tăng trưởng người dùng</h5>
                        <small class="text-white-50">Số lượng người dùng mới theo tháng</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Management Actions -->
<div class="row">
    <div class="col-12">
        <div class="card modern-card">
            <div class="card-header modern-card-header">
                <div class="d-flex align-items-center">
                    <div class="header-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Quản lý hệ thống</h5>
                        <small class="text-white-50">Các chức năng quản lý chính</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="management-grid">
                    <a href="{{ route('admin.categories.create') }}" class="management-card create-card">
                        <div class="management-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="management-content">
                            <h6>Thêm danh mục</h6>
                            <p>Tạo danh mục sản phẩm mới</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.products.create') }}" class="management-card create-card">
                        <div class="management-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="management-content">
                            <h6>Thêm sản phẩm</h6>
                            <p>Tạo sản phẩm mới</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.categories.index') }}" class="management-card manage-card">
                        <div class="management-icon">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="management-content">
                            <h6>Quản lý danh mục</h6>
                            <p>Xem và chỉnh sửa danh mục</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.products.index') }}" class="management-card manage-card">
                        <div class="management-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="management-content">
                            <h6>Quản lý sản phẩm</h6>
                            <p>Xem và chỉnh sửa sản phẩm</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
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
            element.textContent = Math.floor(current);
        }, 20);
    }

    // Animate all counters
    document.querySelectorAll('.stats-number').forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        animateCounter(counter, target);
    });

    // Chart colors
    const chartColors = {
        primary: ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'],
        success: '#28a745',
        warning: '#ffc107',
        danger: '#dc3545',
        info: '#17a2b8'
    };

    // Revenue Chart (Line Chart)
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const revenueData = {
            labels: JSON.parse(String.raw`{!! json_encode($revenueData['labels'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: JSON.parse(String.raw`{!! json_encode($revenueData['data'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        };

        new Chart(revenueCtx, {
            type: 'line',
            data: revenueData,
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

    // Orders Status Chart (Doughnut Chart)
    const ordersStatusCtx = document.getElementById('ordersStatusChart');
    if (ordersStatusCtx) {
        const ordersData = {
            labels: JSON.parse(String.raw`{!! json_encode($orderStatusData['labels'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
            datasets: [{
                data: JSON.parse(String.raw`{!! json_encode($orderStatusData['data'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
                backgroundColor: ['#FFC107', '#0DCAF0', '#0D6EFD', '#198754', '#DC3545'],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverBorderWidth: 5,
                hoverOffset: 10
            }]
        };

        new Chart(ordersStatusCtx, {
            type: 'doughnut',
            data: ordersData,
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
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} đơn (${percentage}%)`;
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

    // Top Products Chart (Horizontal Bar Chart)
    const topProductsCtx = document.getElementById('topProductsChart');
    if (topProductsCtx) {
        const topProductsData = {
            labels: JSON.parse(String.raw`{!! json_encode($topProductsData['labels'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
            datasets: [{
                label: 'Số lượng bán',
                data: JSON.parse(String.raw`{!! json_encode($topProductsData['data'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
                backgroundColor: chartColors.primary.map(color => color + '80'),
                borderColor: chartColors.primary,
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        };

        new Chart(topProductsCtx, {
            type: 'bar',
            data: topProductsData,
            options: {
                indexAxis: 'y',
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
                                return 'Đã bán: ' + context.parsed.x + ' sản phẩm';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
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

    // User Growth Chart (Bar Chart)
    const userGrowthCtx = document.getElementById('userGrowthChart');
    if (userGrowthCtx) {
        const userGrowthData = {
            labels: JSON.parse(String.raw`{!! json_encode($userGrowthData['labels'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
            datasets: [{
                label: 'Người dùng mới',
                data: JSON.parse(String.raw`{!! json_encode($userGrowthData['data'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}`),
                backgroundColor: chartColors.primary.map(color => color + '80'),
                borderColor: chartColors.primary,
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        };

        new Chart(userGrowthCtx, {
            type: 'bar',
            data: userGrowthData,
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
                                return 'Người dùng mới: ' + context.parsed.y + ' người';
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
                            color: '#666'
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

    // Add hover effects to cards
    document.querySelectorAll('.stats-card-modern').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Add click animations to management cards
    document.querySelectorAll('.management-card').forEach(card => {
        card.addEventListener('click', function(e) {
            // Create ripple effect
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});
</script>
@endpush
@endsection

@push('styles')
<style>
.stats-change.negative {
    color: #dc3545 !important;
}

.stats-change.negative i {
    color: #dc3545 !important;
}

.stats-change.positive {
    color: #28a745 !important;
}

.stats-change.positive i {
    color: #28a745 !important;
}
</style>
@endpush
