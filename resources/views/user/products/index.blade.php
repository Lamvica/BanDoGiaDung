@extends('layouts.app')

@section('title', 'Sản phẩm')

<style>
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
    
    .filter-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
    }
    
    .pagination .page-link {
        border-radius: 10px;
        margin: 0 2px;
    }
    
    .wishlist-btn {
        border: none;
        background: none;
        padding: 8px;
        transition: all 0.3s ease;
    }
    
    .wishlist-btn:hover {
        transform: scale(1.2);
    }
    
    .wishlist-btn i {
        font-size: 18px;
    }
</style>

@section('content')
<div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">Sản phẩm của chúng tôi</h2>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="{{ route('user.products.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="category_id" class="form-label">Danh mục</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="search" class="form-label">Tìm kiếm sản phẩm</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Tìm kiếm theo tên sản phẩm...">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>
                        Lọc
                    </button>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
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
                                
                                <div class="mb-2">
                                    <span class="badge bg-info">{{ $product->category->name ?? 'Không có danh mục' }}</span>
                                    @if($product->quantity > 0)
                                        <span class="badge bg-success">Còn hàng</span>
                                    @else
                                        <span class="badge bg-danger">Hết hàng</span>
                                    @endif
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0">{{ number_format($product->price) }} VNĐ</span>
                                    <div class="d-flex gap-2">
                                        @auth
                                        <button class="btn btn-sm wishlist-btn {{ $product->isWishlistedBy(auth()->id()) ? 'text-danger' : 'text-muted' }}" 
                                                data-product-id="{{ $product->id }}"
                                                title="{{ $product->isWishlistedBy(auth()->id()) ? 'Bỏ yêu thích' : 'Thêm yêu thích' }}">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        @endauth
                                        <a href="{{ route('user.products.show', $product->id) }}" class="btn btn-primary btn-sm">
                                            Xem chi tiết
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $products->appends(request()->query())->links('pagination::simple-bootstrap-4') }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Không tìm thấy sản phẩm</h5>
                <p class="text-muted">Hãy thử điều chỉnh tiêu chí tìm kiếm hoặc duyệt tất cả sản phẩm.</p>
                <a href="{{ route('user.products.index') }}" class="btn btn-primary">
                    <i class="fas fa-list me-2"></i>
                    Xem tất cả sản phẩm
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Homio. Tất cả quyền được bảo lưu.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Xử lý nút yêu thích
        document.querySelectorAll('.wishlist-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const btn = this;
                
                fetch('{{ route("wishlist.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        product_id: productId
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        if (data.is_wishlisted) {
                            btn.classList.remove('text-muted');
                            btn.classList.add('text-danger');
                            btn.title = 'Bỏ yêu thích';
                        } else {
                            btn.classList.remove('text-danger');
                            btn.classList.add('text-muted');
                            btn.title = 'Thêm yêu thích';
                        }
                    } else {
                        alert(data.message || 'Có lỗi xảy ra');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra');
                });
            });
        });
    });
    </script>
@endsection

