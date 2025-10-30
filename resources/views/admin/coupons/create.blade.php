@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">Tạo mã giảm giá</h4>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.coupons.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">Mã</label>
                    <div class="input-group">
                        <input type="text" name="code" id="coupon-code" class="form-control" required>
                        <button type="button" id="btn-generate" class="btn btn-outline-secondary">Tạo tự động</button>
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Mô tả</label>
                    <input type="text" name="description" class="form-control" placeholder="Mô tả ngắn gọn cho mã">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Loại</label>
                    <select name="type" class="form-select" required>
                        <option value="percent">Theo %</option>
                        <option value="fixed">Số tiền cố định</option>
                        <option value="free_shipping">Miễn phí vận chuyển</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Giá trị</label>
                    <input type="number" step="0.01" name="value" class="form-control" placeholder="vd: 10 hoặc 50000">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Đơn tối thiểu</label>
                    <input type="number" step="0.01" name="min_order_total" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tổng lượt dùng</label>
                    <input type="number" name="max_uses" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bắt đầu</label>
                    <input type="datetime-local" name="starts_at" id="starts_at" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kết thúc</label>
                    <input type="datetime-local" name="ends_at" id="ends_at" class="form-control">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const genBtn = document.getElementById('btn-generate');
    const codeInput = document.getElementById('coupon-code');
    const starts = document.getElementById('starts_at');
    const ends = document.getElementById('ends_at');

    if (genBtn && codeInput) {
        genBtn.addEventListener('click', function(){
            const rand = Math.random().toString(36).substring(2, 8).toUpperCase();
            codeInput.value = 'CPN-' + rand;
        });
    }

    function syncMinEnd() {
        if (starts && ends && starts.value) {
            ends.min = starts.value;
        }
    }
    if (starts && ends) {
        starts.addEventListener('change', syncMinEnd);
        // Khởi tạo min cho ends nếu đã chọn starts
        syncMinEnd();
    }
});
</script>
@endpush
