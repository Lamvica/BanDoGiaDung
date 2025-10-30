@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-heart text-danger me-2"></i>
                    Sản phẩm yêu thích
                </h2>
                <span class="badge bg-primary fs-6">{{ $wishlists->total() }} sản phẩm</span>
            </div>

            @if($wishlists->count() > 0)
                <div class="row g-4">
                    @foreach($wishlists as $wishlist)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="card h-100 shadow-sm product-card">
                                <div class="position-relative">
                                    <div class="card-img-top">
                                        @if($wishlist->product->image)
                                            <img src="{{ asset('images/' . $wishlist->product->image) }}" 
                                                 alt="{{ $wishlist->product->name }}">
                                        @else
                                            <i class="fas fa-image text-muted fa-3x"></i>
                                        @endif
                                    </div>
                                    
                                    <!-- Nút yêu thích -->
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <button class="btn btn-sm btn-danger wishlist-btn" 
                                                data-product-id="{{ $wishlist->product->id }}"
                                                title="Bỏ yêu thích">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ $wishlist->product->name }}</h6>
                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ Str::limit($wishlist->product->description, 80) }}
                                    </p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="h5 text-primary mb-0">
                                                {{ number_format($wishlist->product->price) }} VNĐ
                                            </span>
                                            <small class="text-muted">
                                                <i class="fas fa-star text-warning"></i>
                                                {{ number_format($wishlist->product->average_rating, 1) }}
                                            </small>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('user.products.show', $wishlist->product->id) }}" 
                                               class="btn btn-outline-primary btn-sm flex-grow-1">
                                                <i class="fas fa-eye me-1"></i>Xem chi tiết
                                            </a>
                                            <form action="{{ route('cart.add', $wishlist->product->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Phân trang -->
                <div class="mt-4">
                    {{ $wishlists->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-heart-broken fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Chưa có sản phẩm yêu thích</h4>
                    <p class="text-muted">Hãy khám phá và thêm sản phẩm vào danh sách yêu thích của bạn!</p>
                    <a href="{{ route('user.products.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>Mua sắm ngay
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.wishlist-btn {
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.wishlist-btn:hover {
    transform: scale(1.1);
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
</style>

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
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (!data.is_wishlisted) {
                        // Đã xóa khỏi wishlist, reload trang
                        location.reload();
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
