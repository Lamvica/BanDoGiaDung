@extends('layouts.app')

@section('title', 'Địa chỉ giao hàng')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-2"></i>Thông tin cá nhân
                    </a>
                    <a href="{{ route('profile.addresses') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                    </a>
                    <a href="{{ route('profile.change-password') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-key me-2"></i>Đổi mật khẩu
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Địa chỉ giao hàng</h4>
                <a href="{{ route('profile.addresses.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Thêm địa chỉ mới
                </a>
            </div>
            
            @if($addresses->count() > 0)
                <div class="row">
                    @foreach($addresses as $address)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 {{ $address->is_default ? 'border-primary' : '' }}">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <i class="fas fa-{{ $address->type === 'home' ? 'home' : ($address->type === 'office' ? 'building' : 'map-marker-alt') }} me-2"></i>
                                        {{ ucfirst($address->type) }}
                                    </h6>
                                    @if($address->is_default)
                                        <span class="badge bg-primary">Mặc định</span>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">{{ $address->name }}</h6>
                                    <p class="text-muted mb-2">{{ $address->phone }}</p>
                                    <p class="card-text">{{ $address->full_address }}</p>
                                    @if($address->notes)
                                        <small class="text-muted">Ghi chú: {{ $address->notes }}</small>
                                    @endif
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100" role="group">
                                        <a href="{{ route('profile.addresses.edit', $address) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i>Sửa
                                        </a>
                                        @if(!$address->is_default)
                                            <form action="{{ route('profile.addresses.set-default', $address) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-star me-1"></i>Mặc định
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('profile.addresses.destroy', $address) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa địa chỉ này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash me-1"></i>Xóa
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Chưa có địa chỉ giao hàng</h5>
                    <p class="text-muted">Thêm địa chỉ giao hàng để thuận tiện hơn khi mua sắm</p>
                    <a href="{{ route('profile.addresses.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Thêm địa chỉ đầu tiên
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

