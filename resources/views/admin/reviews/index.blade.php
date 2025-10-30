@extends('admin.layouts.app')

@section('title', 'Quản lý đánh giá')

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
                            <h4 class="mb-0">Quản lý đánh giá</h4>
                        </div>
                        <a href="{{ route('admin.reviews.stats') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3);">
                            <i class="fas fa-chart-bar me-2"></i>
                            Thống kê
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
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Sản phẩm</label>
                            <select name="product_id" class="form-select form-select-sm">
                                <option value="">Tất cả sản phẩm</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Đánh giá</label>
                            <select name="rating" class="form-select form-select-sm">
                                <option value="">Tất cả đánh giá</option>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                        {{ $i }} sao
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-5 d-flex gap-2">
                            <button type="submit" class="btn btn-sm" style="background: #667eea; color: white; border: none;">
                                <i class="fas fa-search me-1"></i> Lọc
                            </button>
                            <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm" style="background: white; color: #6c757d; border: 1px solid #dee2e6;">
                                <i class="fas fa-times me-1"></i> Xóa lọc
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
                            <span class="text-muted">Tổng: {{ $reviews->count() }} đánh giá</span>
                        </div>
                    </div>

        @if($reviews->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Sản phẩm</th>
                            <th>Đánh giá</th>
                            <th>Nội dung</th>
                            <th>Hữu ích</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $review)
                            <tr>
                                <td>{{ $review->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 32px; height: 32px;">
                                            <i class="fas fa-user text-white" style="font-size: 12px;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $review->user->name }}</div>
                                            <small class="text-muted">{{ $review->user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.show', $review->product->id) }}" class="text-decoration-none">
                                        {{ Str::limit($review->product->name, 30) }}
                                    </a>
                                </td>
                                <td>
                                    <div class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                        <span class="ms-1">{{ $review->rating }}/5</span>
                                    </div>
                                </td>
                                <td>
                                    @if($review->comment)
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $review->comment }}">
                                            {{ Str::limit($review->comment, 50) }}
                                        </span>
                                    @else
                                        <span class="text-muted">Không có bình luận</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $review->helpful_count }} lượt</span>
                                </td>
                                <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.reviews.show', $review->id) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Xem chi tiết" style="border-color: #0dcaf0;">
                                        <i class="fas fa-eye" style="color: #0dcaf0;"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $reviews->appends(request()->query())->links() }}
                </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Không có đánh giá nào</h5>
                <p class="text-muted">Chưa có đánh giá nào được tạo.</p>
            </div>
        @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
