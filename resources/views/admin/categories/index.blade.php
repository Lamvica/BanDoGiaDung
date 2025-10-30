@extends('admin.layouts.app')

@section('title', 'Quản lý danh mục')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header với gradient -->
            <div class="card mb-3" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px 8px 0 0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-star me-2"></i>
                            <h4 class="mb-0">Quản lý danh mục</h4>
                        </div>
                        <a href="{{ route('admin.categories.create') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fas fa-plus me-2"></i>
                            Thêm danh mục mới
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bộ lọc -->
            <div class="card" style="border: 1px solid #dee2e6;">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-filter me-2"></i>
                        <h6 class="mb-0">Bộ lọc</h6>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.categories.index') }}" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label for="date_from" class="form-label fw-bold">Từ ngày</label>
                            <input type="date" class="form-control form-control-sm" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label fw-bold">Đến ngày</label>
                            <input type="date" class="form-control form-control-sm" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}" max="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <button type="submit" class="btn btn-sm me-2" style="background: #667eea; color: white; border: none;">
                                <i class="fas fa-search me-1"></i>
                                Lọc
                            </button>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm" style="background: white; color: #6c757d; border: 1px solid #dee2e6;">
                                <i class="fas fa-times me-1"></i>
                                Xóa lọc
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nội dung chính -->
            <div class="card mt-3" style="border: 1px solid #dee2e6;">
                <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-12 text-end">
                <span class="text-muted">Tổng: {{ $categories->count() }} danh mục</span>
            </div>
        </div>

        @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th>Số sản phẩm</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $category->products()->count() }}</span>
                                </td>
                                <td>{{ $category->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.categories.show', $category->id) }}" 
                                           class="btn btn-sm btn-outline-info" title="Xem">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    title="Xóa" 
                                                    onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Không có danh mục nào</h5>
                <p class="text-muted">Hãy bắt đầu bằng cách tạo danh mục đầu tiên.</p>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Tạo danh mục đầu tiên
                </a>
            </div>
        @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateFromInput = document.getElementById('date_from');
    const dateToInput = document.getElementById('date_to');
    
    // Validate date range
    function validateDateRange() {
        const dateFrom = dateFromInput.value;
        const dateTo = dateToInput.value;
        
        if (dateFrom && dateTo && dateFrom > dateTo) {
            alert('Từ ngày không được lớn hơn đến ngày!');
            dateToInput.value = '';
            return false;
        }
        return true;
    }
    
    // Add event listeners
    dateFromInput.addEventListener('change', function() {
        if (this.value) {
            dateToInput.min = this.value;
        }
        validateDateRange();
    });
    
    dateToInput.addEventListener('change', function() {
        if (dateFromInput.value) {
            this.min = dateFromInput.value;
        }
        validateDateRange();
    });
    
    // Form submission validation
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!validateDateRange()) {
            e.preventDefault();
        }
    });

});
</script>
@endpush

