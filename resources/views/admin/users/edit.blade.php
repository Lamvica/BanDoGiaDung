@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa người dùng')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-edit me-2"></i>
            Chỉnh sửa người dùng: {{ $user->name }}
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $user->name) }}" 
                               placeholder="Nhập họ và tên..." required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Địa chỉ email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user->email) }}" 
                               placeholder="Nhập địa chỉ email..." required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Vai trò</label>
                        <input type="text" class="form-control" 
                               value="{{ $user->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}" 
                               readonly>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Vai trò không thể thay đổi từ đây. Liên hệ quản trị viên cấp cao để thay đổi vai trò.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title">
                                <i class="fas fa-info-circle me-2"></i>
                                Thông tin người dùng
                            </h6>
                            <ul class="list-unstyled mb-0">
                                <li><strong>ID:</strong> {{ $user->id }}</li>
                                <li><strong>Tham gia:</strong> {{ $user->created_at->format('d/m/Y') }}</li>
                                <li><strong>Cập nhật cuối:</strong> {{ $user->updated_at->format('d/m/Y') }}</li>
                                <li><strong>Vai trò hiện tại:</strong> 
                                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'success' }}">
                                        {{ $user->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    @if($user->id === Auth::id())
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Lưu ý:</strong> Bạn đang chỉnh sửa hồ sơ của chính mình. Hãy cẩn thận với việc thay đổi vai trò.
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Quay lại danh sách
                </a>
                <div>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info me-2">
                        <i class="fas fa-eye me-2"></i>
                        Xem người dùng
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Cập nhật người dùng
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection









