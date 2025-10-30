@extends('admin.layouts.app')

@section('title', 'Xem danh mục')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-eye me-2"></i>
            Chi tiết danh mục   : {{ $category->name }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">ID:</th>
                        <td>{{ $category->id }}</td>
                    </tr>
                    <tr>
                        <th>Họ tên:</th>
                        <td><strong>{{ $category->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Ngày tạo:</th>
                        <td>{{ $category->created_at->format('F d, Y \a\t g:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Ngày sửa:</th>
                        <td>{{ $category->updated_at->format('F d, Y \a\t g:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Sản phẩm:</th>
                        <td>
                            <span class="badge bg-info">{{ $category->products()->count() }}</span>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h6>Sản phẩm trong danh mục:</h6>
                @if($category->products()->count() > 0)
                    <div class="list-group">
                        @foreach($category->products()->take(5)->get() as $product)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    <br>
                                    <small class="text-muted">${{ number_format($product->price, 2) }}</small>
                                </div>
                                <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-sm btn-outline-primary">
                                    Xem
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($category->products()->count() > 5)
                        <div class="text-center mt-2">
                            <small class="text-muted">And {{ $category->products()->count() - 5 }} more products...</small>
                        </div>
                    @endif
                @else
                    <p class="text-muted">No products in this category yet.</p>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Quay lại danh mục
            </a>
            <div>
                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-2"></i>
                    Sửa danh mục
                </a>
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this category?')">
                        <i class="fas fa-trash me-2"></i>
                        Xoá danh mục
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

