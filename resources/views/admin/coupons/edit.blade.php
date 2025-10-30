@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Sửa mã giảm giá</h4>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label class="form-label">Mã</label>
                    <input type="text" name="code" class="form-control" value="{{ $coupon->code }}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Mô tả</label>
                    <input type="text" name="description" class="form-control" value="{{ $coupon->description }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Loại</label>
                    <select name="type" class="form-select" required>
                        <option value="percent" {{ $coupon->type==='percent'?'selected':'' }}>Theo %</option>
                        <option value="fixed" {{ $coupon->type==='fixed'?'selected':'' }}>Số tiền cố định</option>
                        <option value="free_shipping" {{ $coupon->type==='free_shipping'?'selected':'' }}>Miễn phí vận chuyển</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Giá trị</label>
                    <input type="number" step="0.01" name="value" class="form-control" value="{{ $coupon->value }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Đơn tối thiểu</label>
                    <input type="number" step="0.01" name="min_order_total" class="form-control" value="{{ $coupon->min_order_total }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tổng lượt dùng</label>
                    <input type="number" name="max_uses" class="form-control" value="{{ $coupon->max_uses }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bắt đầu</label>
                    <input type="datetime-local" name="starts_at" class="form-control" value="{{ optional($coupon->starts_at)->format('Y-m-d\TH:i') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kết thúc</label>
                    <input type="datetime-local" name="ends_at" class="form-control" value="{{ optional($coupon->ends_at)->format('Y-m-d\TH:i') }}">
                </div>

                <div class="col-12">
                    <button class="btn btn-primary">Lưu</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


