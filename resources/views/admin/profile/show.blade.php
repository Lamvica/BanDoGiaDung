@extends('admin.layouts.app')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle me-2"></i>
                    Thông tin hồ sơ
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">Họ tên:</th>
                                <td><strong>{{ $admin->name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $admin->email }}</td>
                            </tr>
                            <tr>
                                <th>Vai trò:</th>
                                <td>
                                    <span class="badge bg-primary">{{ $admin->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Thành viên từ:</th>
                                <td>{{ $admin->created_at->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Cập nhật lần cuối:</th>
                                <td>{{ $admin->updated_at->format('d/m/Y \l\ú\c H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6 text-center">
                        <div class="profile-avatar mb-3">
                            <i class="fas fa-user-circle fa-6x text-primary"></i>
                        </div>
                        <h6>{{ $admin->name }}</h6>
                        <p class="text-muted">{{ $admin->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}</p>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>
                        Chỉnh sửa hồ sơ
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i>
                    Bảo mật tài khoản
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-key me-2"></i>
                        Đổi mật khẩu
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Thông tin nhanh
                </h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <i class="fas fa-clock me-1"></i>
                    Đăng nhập gần nhất: {{ $admin->updated_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection









