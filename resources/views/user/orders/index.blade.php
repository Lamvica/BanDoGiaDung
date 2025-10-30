@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>Đơn hàng của tôi</h4>
                        <a href="{{ route('user.reviews.index') }}" class="btn btn-outline-warning">
                            <i class="fas fa-star"></i> Đánh giá
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Mã đơn hàng</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th>Hình thức thanh toán</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</td>
                                        <td>{{ number_format($order->grand_total) }} VNĐ</td>
                                        <td>
                                            @php
                                                $badgeClass = 'secondary';
                                                $isMomoPending = $order->payment_method == 'momo' && $order->payment_status == 'pending';
                                                
                                                if ($isMomoPending) {
                                                    $badgeClass = 'secondary';
                                                } else {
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
                                                        default:
                                                            $badgeClass = 'danger';
                                                    }
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $badgeClass }}" @if($isMomoPending) style="background-color: #959592 !important;" @endif>
                                                {{ $order->display_status }}
                                            </span>
                                        </td>
                                        <td>{{ $order->payment_method == 'momo' ? 'Momo' : 'COD' }}</td>
                                        <td>
                                            <a href="{{ route('user.orders.show', $order) }}" class="btn btn-sm btn-primary">Xem chi tiết</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center">
                            {{ $orders->appends(request()->query())->links('pagination::simple-bootstrap-4') }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <h5>Bạn chưa có đơn hàng nào</h5>
                            <p class="text-muted">Hãy mua sắm và đặt hàng ngay!</p>
                            <a href="{{ route('user.products.index') }}" class="btn btn-primary">Mua sắm ngay</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



