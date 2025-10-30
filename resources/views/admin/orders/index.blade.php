@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header với gradient -->
            <div class="card mb-3" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px 8px 0 0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-star me-2"></i>
                            <h4 class="mb-0">Quản lý đơn hàng</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bộ lọc -->
            <div class="card" style="border: 1px solid #dee2e6;">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-filter me-2"></i>
                        <h6 class="mb-0">Bộ lọc</h6>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-end" id="filterForm">
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label for="date_from" class="form-label fw-bold">Từ ngày</label>
                            <input type="date" class="form-control form-control-sm" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label for="date_to" class="form-label fw-bold">Đến ngày</label>
                            <input type="date" class="form-control form-control-sm" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label for="status" class="form-label fw-bold">Trạng thái</label>
                            <select class="form-select form-select-sm" id="status" name="status">
                                <option value="">Tất cả trạng thái</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Đã giao hàng</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Đã nhận hàng</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                                <!-- <option value="cod_ordered" {{ request('status') == 'cod_ordered' ? 'selected' : '' }}>Đã đặt hàng COD</option>
                                <option value="paid_momo" {{ request('status') == 'paid_momo' ? 'selected' : '' }}>Đã thanh toán MoMo</option> -->
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label for="payment_method" class="form-label fw-bold">Hình thức thanh toán</label>
                            <select class="form-select form-select-sm" id="payment_method" name="payment_method">
                                <option value="">Tất cả</option>
                                <option value="momo" {{ request('payment_method') == 'momo' ? 'selected' : '' }}>MoMo</option>
                                <option value="cod" {{ request('payment_method') == 'cod' ? 'selected' : '' }}>COD</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label for="payment_status" class="form-label fw-bold">Trạng thái thanh toán</label>
                            <select class="form-select form-select-sm" id="payment_status" name="payment_status">
                                <option value="">Tất cả</option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Chưa thanh toán</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 d-flex gap-2">
                            <button type="submit" class="btn btn-sm" style="background: #667eea; color: white; border: none;">
                                <i class="fas fa-search me-1"></i>
                                Lọc
                            </button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm" style="background: white; color: #6c757d; border: 1px solid #dee2e6;">
                                <i class="fas fa-times me-1"></i>
                                Xóa lọc
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nội dung chính -->
            <div class="card mt-3" style="border: 1px solid #dee2e6;">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12 text-end">
                            <span class="text-muted">Tổng: {{ $orders->count() }} đơn hàng</span>
                        </div>
                    </div>

                    @if($orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead style="background-color: white; color: black;">
                                    <tr>
                                        <th style="width: 12%; color: black; font-weight: bold;">Mã đơn hàng</th>
                                        <th style="width: 15%; color: black; font-weight: bold;">Khách hàng</th>
                                        <th style="width: 12%; color: black; font-weight: bold;">Ngày đặt</th>
                                        <th style="width: 12%; color: black; font-weight: bold;">Tổng tiền</th>
                                        <th style="width: 15%; color: black; font-weight: bold;">Trạng thái đơn hàng</th>
                                        <th style="width: 15%; color: black; font-weight: bold;">Trạng thái thanh toán</th>
                                        <th style="width: 12%; color: black; font-weight: bold;">Hình thức thanh toán</th>
                                        <th style="width: 7%; text-align: center; color: black; font-weight: bold;">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td>{{ $order->user->name }}</td>
                                        <td>{{ $order->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</td>
                                        <td><strong>{{ number_format($order->grand_total) }} VNĐ</strong></td>
                                        <td>
                                            @php
                                                $badgeClass = 'secondary';
                                                switch($order->status) {
                                                    case 'pending':
                                                        $badgeClass = 'warning';
                                                        break;
                                                    case 'processing':
                                                        $badgeClass = 'info';
                                                        break;
                                                    case 'shipped':
                                                        $badgeClass = 'primary';
                                                        break;
                                                    case 'delivered':
                                                        $badgeClass = 'success';
                                                        break;
                                                    case 'cancelled':
                                                        $badgeClass = 'danger';
                                                        break;
                                                    case 'cod_ordered':
                                                        $badgeClass = 'secondary';
                                                        break;
                                                    case 'paid_momo':
                                                        $badgeClass = 'success';
                                                        break;
                                                    default:
                                                        $badgeClass = 'secondary';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $badgeClass }}">
                                                {{ $order->status_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'secondary' }}" style="{{ $order->payment_status == 'pending' ? 'background-color: #959592 !important;' : '' }}">
                                                {{ $order->payment_status_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $order->payment_method == 'momo' ? 'info' : 'secondary' }}">
                                                {{ $order->payment_method == 'momo' ? 'MoMo' : 'COD' }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Xem chi tiết" style="border-color: #0dcaf0;">
                                                <i class="fas fa-eye" style="color: #0dcaf0;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    @if ($orders->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $orders->appends(request()->query())->previousPageUrl() }}" rel="prev">Previous</a>
                                        </li>
                                    @endif

                                    @if ($orders->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $orders->appends(request()->query())->nextPageUrl() }}" rel="next">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <h5>Chưa có đơn hàng nào</h5>
                            <p class="text-muted">Khách hàng sẽ đặt hàng và hiển thị ở đây</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateFromInput = document.getElementById('date_from');
    const dateToInput = document.getElementById('date_to');
    const statusSelect = document.getElementById('status');
    const paymentMethodSelect = document.getElementById('payment_method');
    const paymentStatusSelect = document.getElementById('payment_status');
    const form = document.getElementById('filterForm');
    
    // Validate date range
    function validateDateRange() {
        const dateFrom = dateFromInput.value;
        const dateTo = dateToInput.value;
        
        if (dateFrom && dateTo && dateFrom > dateTo) {
            alert('Từ ngày không được lớn hơn đến ngày!');
            dateToInput.value = '';
            return false;
        }
        return true;
    }
    
    // Auto-submit form when filters change
    function autoSubmit() {
        console.log('Auto-submit triggered');
        if (validateDateRange()) {
            console.log('Submitting form...');
            form.submit();
        }
    }
    
    // Add event listeners
    if (dateFromInput) {
        dateFromInput.addEventListener('change', function() {
            if (this.value && dateToInput) {
                dateToInput.min = this.value;
            }
            validateDateRange();
        });
    }
    
    if (dateToInput) {
        dateToInput.addEventListener('change', function() {
            if (dateFromInput && dateFromInput.value) {
                this.min = dateFromInput.value;
            }
            validateDateRange();
        });
    }
    
    // Auto-submit disabled to prevent logout issues
    // Users need to click "Lọc" button to apply filters
    // if (statusSelect) {
    //     statusSelect.addEventListener('change', function() {
    //         setTimeout(autoSubmit, 100);
    //     });
    // }
    
    // if (paymentMethodSelect) {
    //     paymentMethodSelect.addEventListener('change', function() {
    //         setTimeout(autoSubmit, 100);
    //     });
    // }
    
    // if (paymentStatusSelect) {
    //     paymentStatusSelect.addEventListener('change', function() {
    //         setTimeout(autoSubmit, 100);
    //     });
    // }
    
    // Form submission validation
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted with data:', new FormData(form));
            if (!validateDateRange()) {
                e.preventDefault();
                return false;
            }
            
            // Ensure we're submitting to the correct route
            console.log('Submitting to:', form.action);
            console.log('Method:', form.method);
            
            // Add loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang lọc...';
            }
        });
    }
    
    // Clear filters functionality
    const clearFiltersBtn = document.querySelector('a[href="{{ route('admin.orders.index') }}"]');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Clear all form inputs
            if (dateFromInput) dateFromInput.value = '';
            if (dateToInput) dateToInput.value = '';
            if (statusSelect) statusSelect.value = '';
            if (paymentMethodSelect) paymentMethodSelect.value = '';
            if (paymentStatusSelect) paymentStatusSelect.value = '';
            // Submit form
            form.submit();
        });
    }
});
</script>
@endpush



