@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Chi tiết mã: {{ $coupon->code }}</h4>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><strong>Loại:</strong> {{ $coupon->type }}</div>
                <div class="col-md-4"><strong>Giá trị:</strong>
                    {{ $coupon->type==='percent' ? ($coupon->value.'%') : ($coupon->type==='fixed' ? number_format($coupon->value).' VNĐ' : 'Miễn phí vận chuyển') }}
                </div>
                <div class="col-md-4"><strong>Trạng thái:</strong> 
                    @php
                        $now = now();
                        $status = 'active';
                        if ($coupon->ends_at && $coupon->ends_at->isPast()) {
                            $status = 'expired';
                        } elseif ($coupon->max_uses && $coupon->times_used >= $coupon->max_uses) {
                            $status = 'out_of_uses';
                        } elseif ($coupon->starts_at && $coupon->starts_at->isFuture()) {
                            $status = 'not_started';
                        } elseif (!$coupon->is_active) {
                            $status = 'inactive';
                        }
                    @endphp
                    @if($status === 'active')
                        <span class="badge bg-success">Đang hoạt động</span>
                    @elseif($status === 'expired')
                        <span class="badge bg-danger">Hết hạn</span>
                    @elseif($status === 'out_of_uses')
                        <span class="badge bg-warning">Hết lượt</span>
                    @elseif($status === 'not_started')
                        <span class="badge bg-info">Chưa bắt đầu</span>
                    @else
                        <span class="badge bg-secondary">Tắt</span>
                    @endif
                </div>
                <div class="col-md-6"><strong>Mô tả:</strong> {{ $coupon->description }}</div>
                <div class="col-md-6"><strong>Hiệu lực:</strong> {{ optional($coupon->starts_at)->format('d/m/Y H:i') }} - {{ optional($coupon->ends_at)->format('d/m/Y H:i') }}</div>
                <div class="col-md-6"><strong>Đơn tối thiểu:</strong> {{ $coupon->min_order_total ? number_format($coupon->min_order_total) . ' VNĐ' : 'Không giới hạn' }}</div>
                <div class="col-md-6"><strong>Lượt dùng:</strong> {{ $coupon->times_used }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</div>
                <div class="col-md-6"><strong>Tạo bởi:</strong> {{ $coupon->created_by }}</div>
            </div>
        </div>
    </div>
</div>
@endsection


