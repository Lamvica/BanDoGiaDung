@extends('admin.layouts.app')

@section('title', 'Chi tiết người dùng')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-user me-2"></i>
            Chi tiết người dùng: {{ $user->name }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">ID:</th>
                        <td>{{ $user->id }}</td>
                    </tr>
                    <tr>
                        <th>Họ tên:</th>
                        <td><strong>{{ $user->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Vai trò:</th>
                        <td>
                            <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'success' }}">
                                {{ $user->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tham gia:</th>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Cập nhật cuối:</th>
                        <td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @if($user->phone)
                    <tr>
                        <th>Số điện thoại:</th>
                        <td>{{ $user->phone }}</td>
                    </tr>
                    @endif
                    @if($user->address)
                    <tr>
                        <th>Địa chỉ:</th>
                        <td>{{ $user->address }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            
            <div class="col-md-6 text-center">
                <div class="profile-avatar mb-3">
                    <i class="fas fa-user-circle fa-6x text-primary"></i>
                </div>
                <h6>{{ $user->name }}</h6>
                <p class="text-muted">{{ $user->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}</p>
                
                @if($user->id === Auth::id())
                    <div class="mt-3">
                        <span class="badge bg-warning">Đây là bạn</span>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Quay lại danh sách
            </a>
            <div>
                @if($user->id !== Auth::id())
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary me-2">
                        <i class="fas fa-edit me-2"></i>
                        Chỉnh sửa người dùng
                    </a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Bạn có chắc chắn muốn xóa {{ $user->name }}?')">
                            <i class="fas fa-trash me-2"></i>
                            Xóa người dùng
                        </button>
                    </form>
                @else
                    <span class="text-muted">Bạn không thể chỉnh sửa hoặc xóa chính mình</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection









