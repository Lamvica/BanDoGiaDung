@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4>Chi tiết đơn hàng #{{ $order->order_number }}</h4>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Quay lại</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Thông tin đơn hàng</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Mã đơn hàng:</strong></td>
                                    <td>{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Khách hàng:</strong></td>
                                    <td>{{ $order->user->name }} ({{ $order->user->email }})</td>
                                </tr>
                                <tr>
                                    <td><strong>Ngày đặt:</strong></td>
                                    <td>{{ $order->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }} (GMT+7)</td>
                                </tr>
                                <tr>
                                    <td><strong>Trạng thái đơn hàng:</strong></td>
                                    <td>
                                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="form-select form-select-sm d-inline-block w-auto me-2" onchange="this.form.submit()">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Đã gửi hàng</option>
                                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Đã giao hàng</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Hình thức thanh toán:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $order->payment_method == 'momo' ? 'info' : 'secondary' }}">
                                            {{ $order->payment_method == 'momo' ? 'MoMo' : 'COD' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Trạng thái thanh toán:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'secondary' }}" style="{{ $order->payment_status == 'pending' ? 'background-color: #959592 !important;' : '' }}">
                                            {{ $order->payment_status_text }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tổng tiền sản phẩm:</strong></td>
                                    <td>{{ number_format($order->total_amount) }} VNĐ</td>
                                </tr>
                                @if($order->shipping_fee > 0)
                                <tr>
                                    <td><strong>Phí vận chuyển:</strong></td>
                                    <td>{{ number_format($order->shipping_fee) }} VNĐ</td>
                                </tr>
                                @endif
                                @if($order->discount_amount > 0)
                                <tr>
                                    <td><strong>Giảm giá ({{ $order->coupon_code }}):</strong></td>
                                    <td class="text-success">-{{ number_format($order->discount_amount) }} VNĐ</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Tổng cộng:</strong></td>
                                    <td><strong class="text-primary">{{ number_format($order->grand_total) }} VNĐ</strong></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Thông tin giao hàng</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Địa chỉ:</strong></td>
                                    <td>{{ $order->shipping_address }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Số điện thoại:</strong></td>
                                    <td>{{ $order->phone }}</td>
                                </tr>
                                @if($order->notes)
                                <tr>
                                    <td><strong>Ghi chú:</strong></td>
                                    <td>{{ $order->notes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h5>Chi tiết sản phẩm</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Danh mục</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product->image)
                                                <img src="{{ asset('images/' . $item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                <small class="text-muted">{{ Str::limit($item->product->description, 50) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->product->category->name }}</td>
                                    <td>{{ number_format($item->price) }} VNĐ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->subtotal) }} VNĐ</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Tổng tiền sản phẩm:</strong></td>
                                    <td><strong>{{ number_format($order->total_amount) }} VNĐ</strong></td>
                                </tr>
                                @if($order->shipping_fee > 0)
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Phí vận chuyển:</strong></td>
                                    <td><strong>{{ number_format($order->shipping_fee) }} VNĐ</strong></td>
                                </tr>
                                @endif
                                @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Giảm giá ({{ $order->coupon_code }}):</strong></td>
                                    <td><strong class="text-success">-{{ number_format($order->discount_amount) }} VNĐ</strong></td>
                                </tr>
                                @endif
                                <tr class="table-primary">
                                    <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td><strong class="text-primary">{{ number_format($order->grand_total) }} VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



