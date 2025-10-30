@extends('layouts.app')

@section('title', 'Chỉnh sửa đánh giá')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.products.index') }}">Sản phẩm</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.products.show', $review->product_id) }}">{{ $review->product->name }}</a></li>
            <li class="breadcrumb-item active">Chỉnh sửa đánh giá</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit text-primary"></i> 
                        Chỉnh sửa đánh giá: {{ $review->product->name }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Thông tin sản phẩm -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            @if($review->product->image)
                                <img src="{{ asset('images/' . $review->product->image) }}" class="img-fluid rounded" alt="{{ $review->product->name }}">
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h6>{{ $review->product->name }}</h6>
                            <p class="text-muted mb-1">{{ $review->product->category->name }}</p>
                            <h5 class="text-primary">{{ number_format($review->product->price) }} VNĐ</h5>
                        </div>
                    </div>

                    <!-- Form chỉnh sửa đánh giá -->
                    <form method="POST" action="{{ route('reviews.update', $review->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <!-- Rating -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Đánh giá của bạn <span class="text-danger">*</span></label>
                            <div class="rating-input">
                                <div class="stars">
                                    <input type="radio" name="rating" value="1" id="star1" {{ old('rating', $review->rating) == 1 ? 'checked' : '' }}>
                                    <label for="star1" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    <input type="radio" name="rating" value="2" id="star2" {{ old('rating', $review->rating) == 2 ? 'checked' : '' }}>
                                    <label for="star2" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    <input type="radio" name="rating" value="3" id="star3" {{ old('rating', $review->rating) == 3 ? 'checked' : '' }}>
                                    <label for="star3" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    <input type="radio" name="rating" value="4" id="star4" {{ old('rating', $review->rating) == 4 ? 'checked' : '' }}>
                                    <label for="star4" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    <input type="radio" name="rating" value="5" id="star5" {{ old('rating', $review->rating) == 5 ? 'checked' : '' }}>
                                    <label for="star5" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                </div>
                                <div class="rating-text mt-2">
                                    <span id="rating-text">Chọn số sao</span>
                                </div>
                                @error('rating')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Comment -->
                        <div class="mb-4">
                            <label for="comment" class="form-label fw-bold">Nhận xét chi tiết</label>
                            <textarea 
                                name="comment" 
                                id="comment" 
                                class="form-control @error('comment') is-invalid @enderror" 
                                rows="5" 
                                placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."
                                maxlength="1000"
                            >{{ old('comment', $review->comment) }}</textarea>
                            <div class="form-text">Tối đa 1000 ký tự</div>
                            @error('comment')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Thông tin đánh giá -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Thông tin:</strong> Đánh giá này được tạo lúc {{ $review->created_at->format('d/m/Y H:i') }}
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('reviews.index', $review->product_id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-save"></i> Cập nhật đánh giá
                                </button>
                                <a href="{{ route('reviews.index', $review->product_id) }}" class="btn btn-outline-secondary">
                                    Hủy
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating-input .stars {
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
}

.rating-input .stars input[type="radio"] {
    display: none;
}

.rating-input .stars label {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
    margin-right: 5px;
}

.rating-input .stars label:hover {
    color: #ffc107;
}

.rating-input .stars label:hover ~ label {
    color: #ddd;
}

.rating-input .stars input[type="radio"]:checked + label {
    color: #ffc107;
}

.rating-input .stars input[type="radio"]:checked + label ~ label {
    color: #ddd;
}

.rating-input .stars .star.active {
    color: #ffc107 !important;
}

.rating-input .stars .star.inactive {
    color: #ddd !important;
}

.rating-text {
    font-weight: 500;
    color: #666;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-input input[type="radio"]');
    const ratingText = document.getElementById('rating-text');
    
    const ratingTexts = {
        1: 'Rất không hài lòng',
        2: 'Không hài lòng', 
        3: 'Bình thường',
        4: 'Hài lòng',
        5: 'Rất hài lòng'
    };
    
    function updateStars() {
        const checkedStar = document.querySelector('.rating-input input[type="radio"]:checked');
        const allLabels = document.querySelectorAll('.rating-input .stars label');
        
        if (checkedStar) {
            const rating = parseInt(checkedStar.value);
            ratingText.textContent = ratingTexts[rating];
            
            // Cập nhật màu sắc sao
            allLabels.forEach((label, index) => {
                if (index < rating) {
                    label.classList.add('active');
                    label.classList.remove('inactive');
                } else {
                    label.classList.add('inactive');
                    label.classList.remove('active');
                }
            });
        } else {
            ratingText.textContent = 'Chọn số sao';
            allLabels.forEach(label => {
                label.classList.remove('active', 'inactive');
            });
        }
    }
    
    stars.forEach(star => {
        star.addEventListener('change', function() {
            updateStars();
        });
    });
    
    // Xử lý hover effect
    const allLabels = document.querySelectorAll('.rating-input .stars label');
    allLabels.forEach((label, index) => {
        label.addEventListener('mouseenter', function() {
            const rating = index + 1;
            allLabels.forEach((l, i) => {
                if (i < rating) {
                    l.style.color = '#ffc107';
                } else {
                    l.style.color = '#ddd';
                }
            });
        });
        
        label.addEventListener('mouseleave', function() {
            updateStars();
        });
    });
    
    // Hiển thị text cho rating đã chọn trước đó
    updateStars();
});
</script>
@endsection
