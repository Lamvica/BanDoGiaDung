@extends('admin.layouts.app')

@section('title', 'Thống kê đánh giá')

@section('content')
<div class="row">
    <!-- Thống kê tổng quan -->
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-star fa-3x text-warning mb-3"></i>
                <h3 class="text-primary">{{ $stats['total_reviews'] }}</h3>
                <p class="text-muted">Tổng đánh giá</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <h3 class="text-success">{{ $stats['verified_reviews'] }}</h3>
                <p class="text-muted">Đã xác thực</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                <h3 class="text-warning">{{ $stats['pending_reviews'] }}</h3>
                <p class="text-muted">Chờ xác thực</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                <h3 class="text-info">{{ $stats['average_rating'] }}/5</h3>
                <p class="text-muted">Điểm trung bình</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Phân bố rating -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Phân bố đánh giá theo sao
                </h5>
            </div>
            <div class="card-body">
                @foreach($stats['rating_distribution'] as $rating)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center">
                            <span class="me-2">{{ $rating->rating }} sao:</span>
                            <div class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rating->rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="progress me-2" style="width: 100px; height: 20px;">
                                <div class="progress-bar bg-warning" 
                                     style="width: {{ ($rating->count / $stats['total_reviews']) * 100 }}%"></div>
                            </div>
                            <span class="fw-bold">{{ $rating->count }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Đánh giá hữu ích nhất -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-thumbs-up me-2"></i>
                    Đánh giá hữu ích nhất
                </h5>
            </div>
            <div class="card-body">
                @if($stats['most_helpful_reviews']->count() > 0)
                    @foreach($stats['most_helpful_reviews'] as $review)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($review->product->name, 30) }}</h6>
                                    <p class="text-muted mb-1">{{ Str::limit($review->comment, 50) }}</p>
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
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-info">{{ $review->helpful_count }} lượt</span>
                                    <br>
                                    <small class="text-muted">{{ $review->user->name }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Chưa có đánh giá nào</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Đánh giá mới nhất -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Đánh giá mới nhất
                </h5>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-list me-2"></i>
                    Xem tất cả
                </a>
            </div>
            <div class="card-body">
                @if($stats['recent_reviews']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sản phẩm</th>
                                    <th>Người đánh giá</th>
                                    <th>Rating</th>
                                    <th>Nội dung</th>
                                    <th>Hữu ích</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày tạo</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['recent_reviews'] as $review)
                                    <tr>
                                        <td>{{ $review->id }}</td>
                                        <td>{{ Str::limit($review->product->name, 20) }}</td>
                                        <td>{{ $review->user->name }}</td>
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
                                        <td>{{ Str::limit($review->comment, 30) }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $review->helpful_count }}</span>
                                        </td>
                                        <td>
                                            @if($review->is_verified)
                                                <span class="badge bg-success">Đã xác thực</span>
                                            @else
                                                <span class="badge bg-warning">Chờ xác thực</span>
                                            @endif
                                        </td>
                                        <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.reviews.show', $review->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Chưa có đánh giá nào</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
