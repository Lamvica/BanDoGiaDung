@extends('admin.layouts.app')

@section('title', 'Thêm FAQ mới')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Thêm FAQ mới</h3>
                    <a href="{{ route('admin.faq.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.faq.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="cau_hoi" class="form-label">Câu hỏi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('cau_hoi') is-invalid @enderror" 
                                           id="cau_hoi" name="cau_hoi" value="{{ old('cau_hoi') }}" 
                                           placeholder="Nhập câu hỏi..." required>
                                    @error('cau_hoi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="cau_tra_loi" class="form-label">Câu trả lời <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('cau_tra_loi') is-invalid @enderror" 
                                              id="cau_tra_loi" name="cau_tra_loi" rows="6" 
                                              placeholder="Nhập câu trả lời..." required>{{ old('cau_tra_loi') }}</textarea>
                                    @error('cau_tra_loi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Cài đặt</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                                       value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Hiển thị trong chatbox
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Thứ tự hiển thị</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" 
                                                   min="0" placeholder="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Số nhỏ hơn sẽ hiển thị trước</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Câu hỏi mẫu</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                    data-question="Giờ làm việc của shop là gì?" 
                                                    data-answer="Shop hoạt động từ 8h sáng đến 17h chiều, thứ 2 đến thứ 6. Thứ 7 và Chủ nhật từ 9h sáng đến 16h chiều.">
                                                Giờ làm việc
                                            </button>
                                            <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                    data-question="Phí ship bao nhiêu?" 
                                                    data-answer="Phí ship nội thành: 30.000 VNĐ. Phí ship ngoại thành: 50.000 VNĐ. Miễn phí ship cho đơn hàng từ 500.000 VNĐ.">
                                                Phí ship
                                            </button>
                                            <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                    data-question="Chính sách đổi trả như thế nào?" 
                                                    data-answer="Chúng tôi hỗ trợ đổi trả trong vòng 7 ngày kể từ ngày nhận hàng. Sản phẩm phải còn nguyên vẹn, chưa sử dụng.">
                                                Chính sách đổi trả
                                            </button>
                                            <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                    data-question="Làm sao để liên hệ hỗ trợ?" 
                                                    data-answer="Bạn có thể liên hệ qua hotline: 0123456789, email: support@shop.com hoặc sử dụng chatbox trên website.">
                                                Liên hệ hỗ trợ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu FAQ
                            </button>
                            <a href="{{ route('admin.faq.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Template buttons
    document.querySelectorAll('.template-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const question = this.dataset.question;
            const answer = this.dataset.answer;
            
            document.getElementById('cau_hoi').value = question;
            document.getElementById('cau_tra_loi').value = answer;
        });
    });
});
</script>
@endsection
