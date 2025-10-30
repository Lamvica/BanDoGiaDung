@extends('layouts.app')

@section('title', $product->name)

<style>
    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 15px;
        display: block;
    }
    
    .product-image-container {
        height: 400px;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        background: white;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .product-image-container img {
        transition: transform 0.3s ease;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
        background: white;
    }
    
    .product-image-container:hover img {
        transform: scale(1.02);
    }
    
    .product-details {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
    }
    
    .related-product {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .related-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .related-product img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        background: white;
        border-radius: 10px;
    }
    
    .related-product .card-img-top {
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 150px;
        overflow: hidden;
        border-radius: 15px 15px 0 0;
        padding: 10px;
    }
</style>

@section('content')
<div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('user.products.index') }}">Sản phẩm</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 mb-4">
                <div class="product-image-container">
                    @if($product->image)
                        <img src="{{ asset('images/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="product-image">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center h-100">
                            <i class="fas fa-image fa-5x text-muted"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="product-details">
                    <h1 class="mb-3">{{ $product->name }}</h1>
                    
                    <div class="mb-3">
                        <span class="badge bg-info fs-6">{{ $product->category->name ?? 'Không có danh mục' }}</span>
                        @if($product->quantity > 0)
                            <span class="badge bg-success fs-6 ms-2">Còn hàng</span>
                        @else
                            <span class="badge bg-danger fs-6 ms-2">Hết hàng</span>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <h2 class="text-primary mb-0">{{ number_format($product->price) }} VNĐ</h2>
                        <small class="text-muted">Số lượng: {{ $product->quantity }}</small>
                    </div>
                    
                    <!-- Đánh giá sản phẩm -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <div class="text-warning me-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $product->average_rating)
                                        ★
                                    @elseif($i - 0.5 <= $product->average_rating)
                                        ☆
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                            <span class="fw-bold me-2">{{ number_format($product->average_rating, 1) }}/5</span>
                            <span class="text-muted">({{ $product->total_reviews }} đánh giá)</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('reviews.index', $product->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-star"></i> Xem đánh giá
                            </a>
                            @auth
                                @if(Auth::user()->canReviewProduct($product->id))
                                    <a href="{{ route('reviews.create', $product->id) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-edit"></i> Đánh giá
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled title="Bạn cần mua và nhận hàng để đánh giá">
                                        <i class="fas fa-lock"></i> Đánh giá
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-sign-in-alt"></i> Đăng nhập để đánh giá
                                </a>
                            @endauth
                        </div>
                    </div>
                    
                    @if($product->description)
                        <div class="mb-4">
                            <h5>Mô tả</h5>
                            <p class="text-muted">{{ $product->description }}</p>
                        </div>
                    @endif
                    
                    @if($product->features)
                        <div class="mb-4">
                            <h5>Tính năng</h5>
                            <p class="text-muted">{{ $product->features }}</p>
                        </div>
                    @endif
                    
                    <div class="d-grid gap-3">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-grid gap-3">
                            @csrf
                            <div class="input-group">
                                <span class="input-group-text">Số lượng</span>
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity ?? 9999 }}">
                            </div>
                            <button class="btn btn-primary btn-lg" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                                <i class="fas fa-shopping-cart me-2"></i>
                                Thêm vào giỏ hàng
                            </button>
                        </form>
                        <a href="{{ route('user.products.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Quay lại sản phẩm
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div class="mt-5">
                <h3 class="mb-4">Sản phẩm liên quan</h3>
                <div class="row">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card related-product">
                                <div class="card-img-top">
                                    @if($relatedProduct->image)
                                        <img src="{{ asset('images/' . $relatedProduct->image) }}" 
                                             alt="{{ $relatedProduct->name }}">
                                    @else
                                        <i class="fas fa-image fa-2x text-muted"></i>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                                    <p class="card-text text-muted">{{ Str::limit($relatedProduct->description, 60) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-primary fw-bold">{{ number_format($relatedProduct->price) }} VNĐ</span>
                                        <a href="{{ route('user.products.show', $relatedProduct->id) }}" 
                                           class="btn btn-primary btn-sm">
                                            Xem
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Homio. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>
@endsection

