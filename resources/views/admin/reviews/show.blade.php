@extends('admin.layouts.app')

@section('title', 'Chi tiết đánh giá')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-star me-2"></i>
            Chi tiết đánh giá #{{ $review->id }}
        </h5>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Quay lại danh sách
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Thông tin đánh giá -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Thông tin đánh giá</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>ID đánh giá:</strong> {{ $review->id }}
                            </div>
                            <div class="col-md-6">
                                <strong>Ngày tạo:</strong> {{ $review->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Đánh giá:</strong>
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                    <span class="ms-2">{{ $review->rating }}/5</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <strong>Lượt hữu ích:</strong>
                                <span class="badge bg-info">{{ $review->helpful_count }} lượt</span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Nội dung đánh giá:</strong>
                            @if($review->comment)
                                <div class="mt-2 p-3 bg-light rounded">
                                    {{ $review->comment }}
                                </div>
                            @else
                                <div class="mt-2 text-muted">Không có bình luận</div>
                            @endif
                        </div>
                        
                    </div>
                </div>
            </div>
            
            <!-- Thông tin khách hàng -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Khách hàng</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="bg-primary d-flex align-items-center justify-content-center rounded-circle mx-auto" 
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-user fa-2x text-white"></i>
                            </div>
                        </div>
                        <h6 class="text-center">{{ $review->user->name }}</h6>
                        <p class="text-muted text-center mb-2">{{ $review->user->email }}</p>
                        <div class="text-center">
                            <span class="badge bg-success">Khách hàng</span>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Ngày tham gia:</strong><br>
                                {{ $review->user->created_at->format('d/m/Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Thông tin đơn hàng -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Đơn hàng</h6>
                    </div>
                    <div class="card-body">
                        @if($review->order)
                            <div class="text-center mb-3">
                                <div class="bg-info d-flex align-items-center justify-content-center rounded-circle mx-auto" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-shopping-cart fa-2x text-white"></i>
                                </div>
                            </div>
                            <h6 class="text-center">#{{ $review->order->order_number }}</h6>
                            <p class="text-muted text-center mb-2">{{ $review->order->status_text }}</p>
                            <div class="text-center">
                                <span class="badge bg-info">{{ $review->order->payment_status_text }}</span>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted">
                                    <strong>Tổng tiền:</strong><br>
                                    {{ number_format($review->order->grand_total) }} VNĐ
                                </small>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <strong>Ngày đặt:</strong><br>
                                    {{ $review->order->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <a href="{{ route('admin.orders.show', $review->order->id) }}" 
                               class="btn btn-sm btn-outline-info w-100 mt-2">
                                <i class="fas fa-eye me-2"></i>
                                Xem đơn hàng
                            </a>
                        @else
                            <div class="text-center">
                                <div class="bg-light d-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-question fa-2x text-muted"></i>
                                </div>
                                <p class="text-muted">Không có thông tin đơn hàng</p>
                                <small class="text-muted">Đánh giá này có thể được tạo từ hệ thống cũ</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Thông tin sản phẩm -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Thông tin sản phẩm</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    @if($review->product->image)
                                        <img src="{{ asset('images/' . $review->product->image) }}" 
                                             alt="{{ $review->product->name }}" 
                                             class="img-fluid rounded" 
                                             style="max-height: 150px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                             style="height: 150px;">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-9">
                                <h5>{{ $review->product->name }}</h5>
                                <p class="text-muted mb-2">
                                    <strong>Danh mục:</strong> {{ $review->product->category->name }}
                                </p>
                                <p class="text-primary fw-bold mb-2">
                                    <strong>Giá:</strong> {{ number_format($review->product->price) }} VNĐ
                                </p>
                                <p class="mb-2">
                                    <strong>Mô tả:</strong><br>
                                    {{ Str::limit($review->product->description, 200) }}
                                </p>
                                <a href="{{ route('admin.products.show', $review->product->id) }}" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i>
                                    Xem chi tiết sản phẩm
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
