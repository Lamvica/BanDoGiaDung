@extends('admin.layouts.app')

@section('title', 'Chi tiết Tin nhắn')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Chi tiết Tin nhắn #{{ $chat->chat_id }}</h3>
                    <a href="{{ route('admin.chat.index') }}" class="btn" style="background: #6c757d; color: white; border: none; transition: all 0.3s ease;" onmouseover="this.style.background='#5a6268'; this.style.transform='translateY(-1px)'" onmouseout="this.style.background='#6c757d'; this.style.transform='translateY(0)'">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <!-- Thông tin tin nhắn -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Tin nhắn từ khách hàng</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-sm-3"><strong>Khách hàng:</strong></div>
                                        <div class="col-sm-9">{{ $chat->user_name ?: 'Khách' }}</div>
                                    </div>
                                    @if($chat->user_email)
                                        <div class="row mb-3">
                                            <div class="col-sm-3"><strong>Email:</strong></div>
                                            <div class="col-sm-9">{{ $chat->user_email }}</div>
                                        </div>
                                    @endif
                                    <div class="row mb-3">
                                        <div class="col-sm-3"><strong>Thời gian:</strong></div>
                                        <div class="col-sm-9">{{ $chat->created_at->format('d/m/Y H:i:s') }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-3"><strong>Nội dung:</strong></div>
                                        <div class="col-sm-9">
                                            <div class="border p-3 bg-light rounded">
                                                {{ $chat->noi_dung }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Trả lời -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Trả lời khách hàng</h5>
                                </div>
                                <div class="card-body">
                                    @if($chat->tra_loi_admin)
                                        <div class="alert alert-success">
                                            <strong>Đã trả lời:</strong>
                                            <div class="mt-2 p-3 bg-white rounded border">
                                                {{ $chat->tra_loi_admin }}
                                            </div>
                                        </div>
                                    @endif

                                    <form action="{{ route('admin.chat.reply', $chat->chat_id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="tra_loi_admin" class="form-label">
                                                {{ $chat->tra_loi_admin ? 'Cập nhật câu trả lời:' : 'Nhập câu trả lời:' }}
                                            </label>
                                            <textarea class="form-control @error('tra_loi_admin') is-invalid @enderror" 
                                                      id="tra_loi_admin" name="tra_loi_admin" rows="5" 
                                                      placeholder="Nhập câu trả lời cho khách hàng..." required>{{ old('tra_loi_admin', $chat->tra_loi_admin) }}</textarea>
                                            @error('tra_loi_admin')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-paper-plane"></i> 
                                                {{ $chat->tra_loi_admin ? 'Cập nhật trả lời' : 'Gửi trả lời' }}
                                            </button>
                                            @if($chat->tra_loi_admin)
                                                <button type="button" class="btn btn-outline-secondary" 
                                                        onclick="document.getElementById('tra_loi_admin').value = ''">
                                                    <i class="fas fa-eraser"></i> Xóa trả lời
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Thông tin bổ sung -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Thông tin bổ sung</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Trạng thái:</strong>
                                        @if(!$chat->is_read)
                                            <span class="badge bg-warning">Chưa đọc</span>
                                        @else
                                            <span class="badge bg-success">Đã đọc</span>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Trả lời:</strong>
                                        @if($chat->tra_loi_admin)
                                            <span class="badge bg-success">Đã trả lời</span>
                                        @else
                                            <span class="badge bg-warning">Chưa trả lời</span>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <strong>Thời gian tạo:</strong>
                                        <br><small class="text-muted">{{ $chat->created_at->format('d/m/Y H:i:s') }}</small>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Cập nhật lần cuối:</strong>
                                        <br><small class="text-muted">{{ $chat->updated_at->format('d/m/Y H:i:s') }}</small>
                                    </div>

                                    <hr>

                                    <div class="d-grid gap-2">
                                        <form action="{{ route('admin.chat.destroy', $chat->chat_id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Bạn có chắc muốn xóa tin nhắn này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="fas fa-trash"></i> Xóa tin nhắn
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Câu trả lời mẫu -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Câu trả lời mẫu</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                data-template="Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.">
                                            Cảm ơn liên hệ
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                data-template="Xin chào! Chúng tôi đã nhận được tin nhắn của bạn và sẽ trả lời trong giờ hành chính (8h-17h).">
                                            Xác nhận nhận tin nhắn
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm template-btn" 
                                                data-template="Cảm ơn bạn đã quan tâm đến sản phẩm của chúng tôi. Bạn có thể xem thêm thông tin tại website hoặc liên hệ hotline: 0123456789">
                                            Hướng dẫn liên hệ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
            const template = this.dataset.template;
            document.getElementById('tra_loi_admin').value = template;
        });
    });
});
</script>
@endsection
