@extends('admin.layouts.app')

@section('title', 'Quản lý người dùng')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-users me-2"></i>
            Quản lý người dùng
        </h5>
        <div class="d-flex align-items-center">
            <div class="me-3">
                <span class="badge bg-info me-2">Tổng: {{ $users->total() }}</span>
                <span class="badge bg-success me-2">Quản trị viên: {{ $users->where('role', 'admin')->count() }}</span>
                <span class="badge bg-primary">Người dùng: {{ $users->where('role', 'user')->count() }}</span>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tạo người dùng mới
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Search and Filter Form -->
        
        <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="search" class="form-label small">Tìm kiếm</label>
                    <input type="text" class="form-control form-control-sm" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Tên hoặc email...">
                </div>
                <div class="col-md-2">
                    <label for="role" class="form-label small">Vai trò</label>
                    <select class="form-select form-select-sm" id="role" name="role">
                        <option value="">Tất cả</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_from" class="form-label small">Từ ngày</label>
                    <input type="date" class="form-control form-control-sm" id="date_from" name="date_from" 
                           value="{{ request('date_from') }}" 
                           title="Chọn ngày bắt đầu tìm kiếm">
                </div>
                <div class="col-md-2">
                    <label for="date_to" class="form-label small">Đến ngày</label>
                    <input type="date" class="form-control form-control-sm" id="date_to" name="date_to" 
                           value="{{ request('date_to') }}" 
                           title="Chọn ngày kết thúc tìm kiếm (không được nhỏ hơn từ ngày)">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-search me-1"></i>Tìm kiếm
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-times me-1"></i>Xóa lọc
                    </a>
                </div>
            </div>
        </form>

        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Ảnh đại diện</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Ngày tham gia</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle fa-2x text-primary me-2"></i>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->id === Auth::id())
                                        <span class="badge bg-warning ms-2">Bạn</span>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'success' }}">
                                        {{ $user->role === 'admin' ? 'Quản trị viên' : 'Người dùng' }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.users.show', $user->id) }}" 
                                           class="btn btn-sm btn-outline-info" title="Xem">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($user->id === Auth::id() && Auth::user()->role === 'admin')
                                            <a href="{{ route('admin.users.edit', $user->id) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Sửa thông tin của tôi">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        
                                        @if($user->id !== Auth::id())
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        title="Xóa"
                                                        onclick="return confirm('Bạn có chắc chắn muốn xóa {{ $user->name }}?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links('pagination::simple-bootstrap-4') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Không có người dùng nào</h5>
                <p class="text-muted">Chưa có người dùng nào đăng ký.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateFromInput = document.getElementById('date_from');
    const dateToInput = document.getElementById('date_to');
    const form = document.querySelector('form');

    // Validation phía client
    function validateDates() {
        const dateFrom = dateFromInput.value;
        const dateTo = dateToInput.value;
        
        if (dateFrom && dateTo && dateTo < dateFrom) {
            dateToInput.setCustomValidity('Đến ngày không được nhỏ hơn từ ngày');
            return false;
        } else {
            dateToInput.setCustomValidity('');
            return true;
        }
    }

    // Kiểm tra khi thay đổi ngày
    dateFromInput.addEventListener('change', validateDates);
    dateToInput.addEventListener('change', validateDates);

    // Kiểm tra khi submit form
    form.addEventListener('submit', function(e) {
        if (!validateDates()) {
            e.preventDefault();
            alert('Đến ngày không được nhỏ hơn từ ngày');
        }
    });

    // Tự động set max date cho date_to khi chọn date_from
    dateFromInput.addEventListener('change', function() {
        if (this.value) {
            dateToInput.min = this.value;
        } else {
            dateToInput.removeAttribute('min');
        }
    });

    // Tự động set min date cho date_from khi chọn date_to
    dateToInput.addEventListener('change', function() {
        if (this.value) {
            dateFromInput.max = this.value;
        } else {
            dateFromInput.removeAttribute('max');
        }
    });
});
</script>
@endpush
@endsection
