@extends('layouts.app')

@section('title', 'Đánh giá sản phẩm - ' . $product->name)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.products.index') }}">Sản phẩm</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.products.show', $product->id) }}">{{ $product->name }}</a></li>
            <li class="breadcrumb-item active">Đánh giá</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Thông tin sản phẩm -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($product->image)
                        <img src="{{ asset('images/' . $product->image) }}" class="img-fluid mb-3" style="max-height: 200px;" alt="{{ $product->name }}">
                    @endif
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted">{{ $product->category->name }}</p>
                    <h4 class="text-primary">{{ number_format($product->price) }} VNĐ</h4>
                    
                    <!-- Thống kê đánh giá -->
                    <div class="mt-3">
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <span class="h4 mb-0 me-2">{{ number_format($product->average_rating, 1) }}</span>
                            <div class="text-warning">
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
                        </div>
                        <small class="text-muted">{{ $product->total_reviews }} đánh giá</small>
                    </div>

                    <!-- Nút đánh giá -->
                    @auth
                        @if(!$product->hasUserReviewed(auth()->id()))
                            <a href="{{ route('reviews.create', $product->id) }}" class="btn btn-primary mt-3">
                                <i class="fas fa-star"></i> Đánh giá sản phẩm
                            </a>
                        @else
                            <button class="btn btn-success mt-3" disabled>
                                <i class="fas fa-check"></i> Đã đánh giá
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary mt-3">
                            Đăng nhập để đánh giá
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Danh sách đánh giá -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Đánh giá sản phẩm</h5>
                    <span class="badge bg-primary">{{ $product->total_reviews }} đánh giá</span>
                </div>
                <div class="card-body">
                    @if($reviews->count() > 0)
                        @foreach($reviews as $review)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $review->user->name }}</h6>
                                        <div class="text-warning mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                            <span class="ms-2 text-muted">{{ $review->rating }}/5</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $review->formatted_date }}</small>
                                </div>
                                
                                @if($review->comment)
                                    <p class="mb-2">{{ $review->comment }}</p>
                                @endif
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($review->is_verified)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Đã xác thực
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <button class="btn btn-sm {{ $review->isHelpfulByUser(auth()->id()) ? 'btn-success' : 'btn-outline-primary' }} helpful-btn" 
                                                data-review-id="{{ $review->id }}"
                                                data-helpful="{{ $review->isHelpfulByUser(auth()->id()) ? 'true' : 'false' }}">
                                            <i class="fas fa-thumbs-up"></i> 
                                            <span class="helpful-text">{{ $review->isHelpfulByUser(auth()->id()) ? 'Đã hữu ích' : 'Hữu ích' }}</span> 
                                            ({{ $review->helpful_count }})
                                        </button>
                                        
                                        @if(auth()->id() == $review->user_id)
                                            <a href="{{ route('reviews.edit', $review->id) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-edit"></i> Sửa
                                            </a>
                                            <form method="POST" action="{{ route('reviews.destroy', $review->id) }}" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i> Xóa
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">
                                                <i class="fas fa-info-circle"></i> Chỉ tác giả mới có thể sửa/xóa
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $reviews->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-star fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Chưa có đánh giá nào</h5>
                            <p class="text-muted">Hãy là người đầu tiên đánh giá sản phẩm này!</p>
                            @auth
                                @if(!$product->hasUserReviewed(auth()->id()))
                                    <a href="{{ route('reviews.create', $product->id) }}" class="btn btn-primary">
                                        <i class="fas fa-star"></i> Đánh giá ngay
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý nút "Hữu ích"
    document.querySelectorAll('.helpful-btn').forEach(button => {
        button.addEventListener('click', function() {
            const reviewId = this.getAttribute('data-review-id');
            toggleHelpful(reviewId);
        });
    });
});

function toggleHelpful(reviewId) {
    fetch(`/reviews/${reviewId}/helpful`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Cập nhật số lượt like và trạng thái nút
            const button = document.querySelector(`button[data-review-id="${reviewId}"]`);
            if (button) {
                const helpfulText = button.querySelector('.helpful-text');
                const currentHelpful = button.getAttribute('data-helpful') === 'true';
                
                if (data.action === 'liked') {
                    button.classList.add('btn-success');
                    button.classList.remove('btn-outline-primary');
                    button.setAttribute('data-helpful', 'true');
                    helpfulText.textContent = 'Đã hữu ích';
                } else {
                    button.classList.add('btn-outline-primary');
                    button.classList.remove('btn-success');
                    button.setAttribute('data-helpful', 'false');
                    helpfulText.textContent = 'Hữu ích';
                }
                
                // Cập nhật số lượt like
                button.innerHTML = `<i class="fas fa-thumbs-up"></i> <span class="helpful-text">${helpfulText.textContent}</span> (${data.helpful_count})`;
            }
        } else {
            alert('Có lỗi xảy ra khi cập nhật đánh giá!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi cập nhật đánh giá!');
    });
}
</script>
@endsection
