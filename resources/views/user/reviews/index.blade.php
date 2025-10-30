@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-star text-warning"></i> Quản lý đánh giá</h4>
                        <a href="{{ route('user.orders.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Quay lại đơn hàng
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($reviewableProducts->count() > 0 || $reviewedProducts->count() > 0)
                        <!-- Sản phẩm chưa đánh giá -->
                        @if($reviewableProducts->count() > 0)
                            <div class="mb-4">
                                <h5 class="text-warning">
                                    <i class="fas fa-star-half-alt"></i> Sản phẩm chưa đánh giá ({{ $reviewableProducts->count() }})
                                </h5>
                                <div class="row">
                                    @foreach($reviewableProducts as $item)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start">
                                                        @if($item['product']->image)
                                                            <img src="{{ asset('images/' . $item['product']->image) }}" 
                                                                 alt="{{ $item['product']->name }}" 
                                                                 class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                        @endif
                                                        <div class="flex-grow-1">
                                                            <h6 class="card-title mb-1">{{ $item['product']->name }}</h6>
                                                            <p class="card-text text-muted small mb-2">
                                                                Đơn hàng: #{{ $item['order']->order_number }}
                                                            </p>
                                                            <p class="card-text text-muted small mb-3">
                                                                Nhận hàng: {{ $item['order']->updated_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}
                                                            </p>
                                                            <a href="{{ route('reviews.create', $item['product']->id) }}" 
                                                               class="btn btn-warning btn-sm">
                                                                <i class="fas fa-star"></i> Đánh giá ngay
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <hr>
                        @endif

                        <!-- Sản phẩm đã đánh giá -->
                        @if($reviewedProducts->count() > 0)
                            <div>
                                <h5 class="text-success">
                                    <i class="fas fa-star"></i> Sản phẩm đã đánh giá ({{ $reviewedProducts->count() }})
                                </h5>
                                <div class="row">
                                    @foreach($reviewedProducts as $item)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start">
                                                        @if($item['product']->image)
                                                            <img src="{{ asset('images/' . $item['product']->image) }}" 
                                                                 alt="{{ $item['product']->name }}" 
                                                                 class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                        @endif
                                                        <div class="flex-grow-1">
                                                            <h6 class="card-title mb-1">{{ $item['product']->name }}</h6>
                                                            <p class="card-text text-muted small mb-2">
                                                                Đơn hàng: #{{ $item['order']->order_number }}
                                                            </p>
                                                            <div class="mb-2">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= $item['review']->rating)
                                                                        <i class="fas fa-star text-warning"></i>
                                                                    @else
                                                                        <i class="far fa-star text-muted"></i>
                                                                    @endif
                                                                @endfor
                                                                <span class="ms-1 small text-muted">({{ $item['review']->rating }}/5)</span>
                                                            </div>
                                                            <p class="card-text small mb-3">
                                                                "{{ Str::limit($item['review']->comment, 50) }}"
                                                            </p>
                                                            <div class="d-flex gap-2">
                                                                <a href="{{ route('reviews.edit', $item['review']->id) }}" 
                                                                   class="btn btn-outline-primary btn-sm">
                                                                    <i class="fas fa-edit"></i> Sửa
                                                                </a>
                                                                <form action="{{ route('reviews.destroy', $item['review']->id) }}" 
                                                                      method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                                                            onclick="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
                                                                        <i class="fas fa-trash"></i> Xóa
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-star text-muted" style="font-size: 4rem;"></i>
                            <h5 class="mt-3">Chưa có sản phẩm nào để đánh giá</h5>
                            <p class="text-muted">Bạn cần mua và nhận hàng để có thể đánh giá sản phẩm.</p>
                            <a href="{{ route('user.products.index') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-cart"></i> Mua sắm ngay
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
