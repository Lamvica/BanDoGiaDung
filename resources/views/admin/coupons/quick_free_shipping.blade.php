@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tạo nhanh mã Miễn phí vận chuyển</h4>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Quay lại</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.coupons.quick.free_shipping.store') }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Số lượt dùng tổng</label>
                    <input type="number" name="max_uses" class="form-control" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ngày hết hạn</label>
                    <input type="datetime-local" name="ends_at" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Mô tả (tùy chọn)</label>
                    <input type="text" name="description" class="form-control" placeholder="vd: Freeship tháng 9">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">Tạo mã Free Ship</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


