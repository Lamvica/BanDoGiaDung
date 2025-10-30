@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa FAQ')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Chỉnh sửa FAQ #{{ $faq->faq_id }}</h3>
                    <a href="{{ route('admin.faq.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.faq.update', $faq->faq_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="cau_hoi" class="form-label">Câu hỏi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('cau_hoi') is-invalid @enderror" 
                                           id="cau_hoi" name="cau_hoi" value="{{ old('cau_hoi', $faq->cau_hoi) }}" 
                                           placeholder="Nhập câu hỏi..." required>
                                    @error('cau_hoi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="cau_tra_loi" class="form-label">Câu trả lời <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('cau_tra_loi') is-invalid @enderror" 
                                              id="cau_tra_loi" name="cau_tra_loi" rows="6" 
                                              placeholder="Nhập câu trả lời..." required>{{ old('cau_tra_loi', $faq->cau_tra_loi) }}</textarea>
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
                                                       value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Hiển thị trong chatbox
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Thứ tự hiển thị</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', $faq->sort_order) }}" 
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
                                        <h6 class="mb-0">Thông tin FAQ</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>ID:</strong> {{ $faq->faq_id }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Tạo lúc:</strong> {{ $faq->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Cập nhật:</strong> {{ $faq->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Trạng thái:</strong>
                                            @if($faq->is_active)
                                                <span class="badge bg-success">Hoạt động</span>
                                            @else
                                                <span class="badge bg-secondary">Tắt</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập nhật FAQ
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
@endsection
