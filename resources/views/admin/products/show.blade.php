@extends('admin.layouts.app')

@section('title', 'Xem sản phẩm')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-eye me-2"></i>
            Chi tiết sản phẩm: {{ $product->name }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">ID:</th>
                        <td>{{ $product->id }}</td>
                    </tr>
                    <tr>
                        <th>Họ tên:</th>
                        <td><strong>{{ $product->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Danh mục:</th>
                        <td>
                            <span class="badge bg-info">{{ $product->category->name ?? 'No Category' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Giá:</th>
                        <td><strong class="text-success">${{ number_format($product->price, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Số lượng:</th>
                        <td>
                            <span class="badge bg-{{ $product->quantity > 0 ? 'success' : 'danger' }}">
                                {{ $product->quantity }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Ngày tạo:</th>
                        <td>{{ $product->created_at->format('F d, Y \a\t g:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Ngày sửa:</th>
                        <td>{{ $product->updated_at->format('F d, Y \a\t g:i A') }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h6>Ảnh sản phẩm:</h6>
                @if($product->image)
                    <img src="{{ asset('images/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="img-fluid rounded" 
                         style="max-width: 100%; height: auto;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                         style="height: 200px;">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif
                
                @if($product->description)
                    <div class="mt-3">
                        <h6>Mô tả:</h6>
                        <p class="text-muted">{{ $product->description }}</p>
                    </div>
                @endif
                
                @if($product->features)
                    <div class="mt-3">
                        <h6>Tính năng:</h6>
                        <p class="text-muted">{{ $product->features }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Quay lại danh sách
            </a>
            <div>
                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-2"></i>
                    Sửa sản phẩm
                </a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this product?')">
                        <i class="fas fa-trash me-2"></i>
                        Xoá sẩn phẩm
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection









