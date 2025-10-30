@extends('layouts.app')

@section('title', 'Trang chủ')

<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
        margin-top: -1.5rem;
    }
    
    .hero-section h1 {
        font-size: 3rem;
        font-weight: bold;
        margin-bottom: 20px;
    }
    
    .hero-section p {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 30px;
    }
    
    .product-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .product-card img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        background: white;
        border-radius: 10px;
    }
    
    .product-card .card-img-top {
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 200px;
        overflow: hidden;
        border-radius: 15px 15px 0 0;
        padding: 10px;
    }
    
    .category-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 25px;
        padding: 10px 25px;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .section-title h2 {
        color: #333;
        font-weight: bold;
    }
    
    .section-title p {
        color: #666;
        font-size: 1.1rem;
    }
</style>

@section('content')

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Chào mừng đến với Homio</h1>
            <p>Khám phá những sản phẩm tuyệt vời với giá cả hợp lý</p>
            <a href="{{ route('user.products.index') }}" class="btn btn-light btn-lg">
                <i class="fas fa-shopping-bag me-2"></i>
                Mua sắm ngay
            </a>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Sản phẩm nổi bật</h2>
                <p>Khám phá những sản phẩm phổ biến nhất của chúng tôi</p>
            </div>
            
            <div class="row">
                @foreach($featuredProducts as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card product-card">
                            <div class="card-img-top">
                                @if($product->image)
                                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0">{{ number_format($product->price) }} VNĐ</span>
                                    <a href="{{ route('user.products.show', $product->id) }}" class="btn btn-primary btn-sm">
                                        Xem chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Mua sắm theo danh mục</h2>
                <p>Duyệt sản phẩm theo danh mục</p>
            </div>
            
            <div class="row">
                @foreach($categories as $category)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="category-card">
                            <i class="fas fa-tags fa-3x mb-3"></i>
                            <h4>{{ $category->name }}</h4>
                            <p class="mb-3">{{ $category->products_count }} sản phẩm</p>
                            <a href="{{ route('user.products.index', ['category_id' => $category->id]) }}" class="btn btn-light">
                                Duyệt danh mục
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Homio. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>
@endsection
