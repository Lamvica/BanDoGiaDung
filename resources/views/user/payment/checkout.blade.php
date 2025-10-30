@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="display-6 fw-bold text-primary">Thanh toán</h1>
                <p class="text-muted">Hoàn tất đơn hàng của bạn</p>
                
                <!-- Progress Steps -->
                <div class="progress-steps mt-4">
                    <div class="step completed">
                        <div class="step-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <span>Giỏ hàng</span>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step active">
                        <div class="step-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <span>Thanh toán</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <span>Hoàn thành</span>
                    </div>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('payment.process') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="row g-4">
                    <!-- Thông tin giao hàng -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-shipping-fast me-2"></i>
                                    Thông tin giao hàng
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                            Địa chỉ giao hàng *
                                        </label>
                                        
                                        <!-- Hiển thị địa chỉ đã chọn -->
                                        <div id="selectedAddressDisplay" class="selected-address-display" @if(!$defaultAddress) style="display: none;" @endif>
                                            <div class="d-flex align-items-center justify-content-between p-3 border rounded bg-light">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="fas fa-user text-primary me-2"></i>
                                                        <strong id="selectedAddressName">@if($defaultAddress){{ $defaultAddress->name }}@endif</strong>
                                                        <span class="badge bg-success ms-2" id="selectedAddressDefault" @if(!$defaultAddress) style="display: none;" @endif>Mặc định</span>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-1">
                                                        <i class="fas fa-phone text-primary me-2"></i>
                                                        <span id="selectedAddressPhone">@if($defaultAddress){{ $defaultAddress->phone }}@endif</span>
                                                    </div>
                                                    <div class="d-flex align-items-start">
                                                        <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                                                        <span id="selectedAddressFull">@if($defaultAddress){{ $defaultAddress->full_address }}@endif</span>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-outline-primary btn-sm" id="changeAddressBtn">
                                                    <i class="fas fa-edit me-1"></i>Thay đổi
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Nút chọn địa chỉ khi chưa chọn -->
                                        <div id="selectAddressButton" class="select-address-button" @if($defaultAddress) style="display: none;" @endif>
                                            <button type="button" class="btn btn-outline-primary w-100 p-3" onclick="openAddressModal()">
                                                <i class="fas fa-plus-circle me-2"></i>
                                                Chọn địa chỉ nhận hàng
                                            </button>
                                        </div>
                                        
                                        <!-- Hidden input để lưu ID địa chỉ đã chọn -->
                                        <input type="hidden" id="selected_address_id" name="selected_address_id" value="{{ old('selected_address_id', $defaultAddress ? $defaultAddress->id : '') }}">
                                        
                                        @error('selected_address_id')
                                            <div class="text-danger mt-2">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="notes" class="form-label fw-semibold">
                                            <i class="fas fa-sticky-note text-primary me-1"></i>
                                            Ghi chú
                                        </label>
                                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                            id="notes" name="notes" rows="2" 
                                            placeholder="Ghi chú cho đơn hàng (tùy chọn)">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Phương thức thanh toán -->
                        <div class="card shadow-sm border-0 mt-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Phương thức thanh toán
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="payment-method-card" data-method="cod">
                                            <input type="radio" name="payment_method" value="cod" id="cod" class="d-none" checked>
                                            <label for="cod" class="payment-method-label">
                                                <div class="payment-icon">
                                                    <i class="fas fa-hand-holding-usd"></i>
                                                </div>
                                                <div class="payment-info">
                                                    <h6 class="mb-1">Thanh toán khi nhận hàng</h6>
                                                    <small class="text-muted">COD - Cash on Delivery</small>
                                                    <div class="payment-badges">
                                                        <span class="badge bg-success">Miễn phí</span>
                                                        <span class="badge bg-info">An toàn</span>
                                                    </div>
                                                </div>
                                                <div class="payment-check">
                                                    <i class="fas fa-check-circle"></i>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="payment-method-card" data-method="momo">
                                            <input type="radio" name="payment_method" value="momo" id="momo" class="d-none">
                                            <label for="momo" class="payment-method-label">
                                                <div class="payment-icon momo-icon">
                                                    <i class="fas fa-mobile-alt"></i>
                                                </div>
                                                <div class="payment-info">
                                                    <h6 class="mb-1">Thanh toán qua MoMo</h6>
                                                    <small class="text-muted">Ví điện tử MoMo</small>
                                                    <div class="payment-badges">
                                                        <span class="badge bg-warning">Nhanh chóng</span>
                                                        <span class="badge bg-primary">Tiện lợi</span>
                                                    </div>
                                                </div>
                                                <div class="payment-check">
                                                    <i class="fas fa-check-circle"></i>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('payment_method')
                                    <div class="text-danger mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tóm tắt đơn hàng -->
                    <div class="col-lg-4">
                        <div class="card shadow-sm border-0 sticky-top" style="top: 2rem;">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Tóm tắt đơn hàng
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <!-- Danh sách sản phẩm -->
                                <div class="order-items">
                                    @foreach($cart->items as $item)
                                    <div class="order-item d-flex align-items-center mb-3">
                                        <div class="item-image me-3">
                                            @if($item->product->image)
                                                <img src="{{ asset('images/' . $item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="item-details flex-grow-1">
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                            <small class="text-muted">Số lượng: {{ $item->quantity }}</small>
                                        </div>
                                        <div class="item-price text-end">
                                            <strong>{{ number_format($item->product->price * $item->quantity) }} VNĐ</strong>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <hr>

                                <!-- Tổng tiền + Mã giảm giá -->
                                <div class="order-summary">
                                    @php
                                        $subtotal = $cart->items->sum(function($item) { return $item->quantity * $item->product->price; });
                                        $applied = session('applied_coupon');
                                        $discount = (float)($applied['discount'] ?? 0);
                                        $grand = max(0, $subtotal - $discount);
                                    @endphp

                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Tạm tính:</span>
                                            <span>{{ number_format($subtotal) }} VNĐ</span>
                                        </div>
                                        @if($discount > 0)
                                            <div class="d-flex justify-content-between mb-2 text-success">
                                                <span>Giảm ({{ $applied['code'] ?? '' }}):</span>
                                                <span>-{{ number_format($discount) }} VNĐ</span>
                                            </div>
                                        @endif
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Phí vận chuyển:</span>
                                            <span class="{{ ($applied && ($applied['free_shipping'] ?? false)) ? 'text-success' : '' }}">
                                                @if($applied && ($applied['free_shipping'] ?? false))
                                                    Miễn phí (theo mã)
                                                @else
                                                    {{ isset($estimatedShippingFee) ? number_format($estimatedShippingFee) . ' VNĐ' : 'Sẽ tính ở bước giao hàng' }}
                                                @endif
                                            </span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <h5 class="mb-0">Tổng cộng:</h5>
                                            @php $previewGrand = isset($estimatedShippingFee) ? max(0, $grand + ($applied && ($applied['free_shipping'] ?? false) ? 0 : $estimatedShippingFee)) : $grand; @endphp
                                            <h5 class="mb-0 text-primary">{{ number_format($previewGrand) }} VNĐ</h5>
                                        </div>
                                    </div>

                                    <!-- Mã giảm giá tại Checkout -->
                                    <div class="mt-3">
                                        <h6 class="fw-semibold mb-2"><i class="fas fa-ticket-alt me-2"></i>Mã giảm giá</h6>
                                        @if(session('applied_coupon'))
                                            <div class="alert alert-success d-flex justify-content-between align-items-center">
                                                <div>
                                                    Đã áp dụng: <strong>{{ session('applied_coupon.code') }}</strong>
                                                    @if(session('applied_coupon.discount') > 0)
                                                        - Giảm {{ number_format(session('applied_coupon.discount')) }} VNĐ
                                                    @endif
                                                    @if(session('applied_coupon.free_shipping'))
                                                        - Miễn phí vận chuyển
                                                    @endif
                                                </div>
                                                <button type="button" id="removeCouponBtn" class="btn btn-sm btn-outline-danger ms-3">Gỡ mã</button>
                                            </div>
                                        @else
                                            <div class="mb-2">
                                                <select id="couponSelect" class="form-select">
                                                    <option value="">-- Chọn mã giảm giá --</option>
                                                    @foreach(($coupons ?? []) as $c)
                                                        <option value="{{ $c->code }}">{{ $c->code }} - {{ $c->type === 'percent' ? ($c->value.'%') : ($c->type==='fixed' ? number_format($c->value).' VNĐ' : 'Miễn phí vận chuyển') }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="input-group">
                                                <input type="text" id="couponCodeInput" class="form-control" placeholder="Nhập mã thủ công">
                                                <button type="button" id="applyCouponBtn" class="btn btn-outline-primary">Áp dụng</button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Nút thanh toán -->
                                <button type="submit" class="btn btn-primary btn-lg w-100 mt-4" id="checkoutBtn">
                                    <i class="fas fa-lock me-2"></i>
                                    Hoàn tất thanh toán
                                </button>
                                
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt me-1"></i>
                                        Thanh toán an toàn và bảo mật
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Address Picker Modal (independent) -->
<div class="modal fade" id="vnAddressPickerModal" tabindex="-1" aria-labelledby="vnAddressPickerLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vnAddressPickerLabel"><i class="fas fa-map-marker-alt me-2"></i>Chọn địa chỉ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs" id="vnPickerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="vn-tab-province" data-bs-toggle="tab" data-bs-target="#vn-pane-province" type="button" role="tab">Tỉnh/Thành phố</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="vn-tab-district" data-bs-toggle="tab" data-bs-target="#vn-pane-district" type="button" role="tab" disabled>Quận/Huyện</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="vn-tab-ward" data-bs-toggle="tab" data-bs-target="#vn-pane-ward" type="button" role="tab" disabled>Phường/Xã</button>
                    </li>
                </ul>
                <div class="tab-content mt-3">
                    <div class="tab-pane fade show active" id="vn-pane-province" role="tabpanel">
                        <select id="vn-select-provinces" class="form-select"></select>
                    </div>
                    <div class="tab-pane fade" id="vn-pane-district" role="tabpanel">
                        <div id="vn-list-districts" class="list-group"></div>
                    </div>
                    <div class="tab-pane fade" id="vn-pane-ward" role="tabpanel">
                        <div id="vn-list-wards" class="list-group"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="vnPickerConfirmBtn"><i class="fas fa-check me-1"></i>Xác nhận</button>
            </div>
        </div>
    </div>
    
</div>

<!-- Modal chọn địa chỉ -->
<div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addressModalLabel">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    Chọn địa chỉ nhận hàng
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Địa chỉ mặc định -->
                @if($defaultAddress)
                <div class="mb-4">
                    <h6 class="fw-semibold text-primary mb-3">
                        <i class="fas fa-star me-1"></i>
                        Địa chỉ mặc định
                    </h6>
                    <div class="address-option default-address" data-address-id="{{ $defaultAddress->id }}">
                        <div class="d-flex align-items-start">
                            <div class="form-check me-3 mt-1">
                                <input class="form-check-input" type="radio" name="address_selection" 
                                       id="address_{{ $defaultAddress->id }}" value="{{ $defaultAddress->id }}" checked>
                                <label class="form-check-label" for="address_{{ $defaultAddress->id }}"></label>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-user text-primary me-2"></i>
                                    <strong>{{ $defaultAddress->name }}</strong>
                                    <span class="badge bg-success ms-2">Mặc định</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <span>{{ $defaultAddress->phone }}</span>
                                </div>
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                                    <span>{{ $defaultAddress->full_address }}</span>
                                </div>
                                @if($defaultAddress->notes)
                                <div class="d-flex align-items-start mt-2">
                                    <i class="fas fa-sticky-note text-muted me-2 mt-1"></i>
                                    <small class="text-muted">{{ $defaultAddress->notes }}</small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Các địa chỉ khác -->
                @if($userAddresses->where('is_default', false)->count() > 0)
                <div class="mb-4">
                    <h6 class="fw-semibold text-secondary mb-3">
                        <i class="fas fa-list me-1"></i>
                        Địa chỉ khác
                    </h6>
                    @foreach($userAddresses->where('is_default', false) as $address)
                    <div class="address-option other-address mb-3" data-address-id="{{ $address->id }}">
                        <div class="d-flex align-items-start">
                            <div class="form-check me-3 mt-1">
                                <input class="form-check-input" type="radio" name="address_selection" 
                                       id="address_{{ $address->id }}" value="{{ $address->id }}">
                                <label class="form-check-label" for="address_{{ $address->id }}"></label>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-user text-primary me-2"></i>
                                    <strong>{{ $address->name }}</strong>
                                    <span class="badge bg-secondary ms-2">{{ ucfirst($address->type) }}</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <span>{{ $address->phone }}</span>
                                </div>
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                                    <span>{{ $address->full_address }}</span>
                                </div>
                                @if($address->notes)
                                <div class="d-flex align-items-start mt-2">
                                    <i class="fas fa-sticky-note text-muted me-2 mt-1"></i>
                                    <small class="text-muted">{{ $address->notes }}</small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- Nút thêm địa chỉ mới -->
                <div class="text-center">
                    <button type="button" class="btn btn-outline-primary" onclick="openNewAddressModal()">
                        <i class="fas fa-plus me-2"></i>
                        Thêm địa chỉ mới
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" onclick="confirmAddressSelection()">
                    <i class="fas fa-check me-1"></i>
                    Xác nhận
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal thêm địa chỉ mới -->
<div class="modal fade" id="newAddressModal" tabindex="-1" aria-labelledby="newAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="newAddressModalLabel">
                    <i class="fas fa-plus me-2"></i>
                    Thêm địa chỉ mới
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="newAddressForm" action="{{ route('profile.addresses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="new_name" class="form-label">Họ và tên *</label>
                            <input type="text" class="form-control" id="new_name" name="name" placeholder="Họ và tên" required>
                        </div>
                        <div class="col-md-6">
                            <label for="new_phone" class="form-label">Số điện thoại *</label>
                            <input type="tel" class="form-control" id="new_phone" name="phone" placeholder="Số điện thoại" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                Tỉnh/Thành phố, Quận/Huyện, Phường/Xã *
                            </label>
                            <div class="position-relative" id="modal-vn-address-picker">
                                <input type="text" class="form-control" id="modal_address_picker_input" 
                                       placeholder="Chọn tỉnh/thành phố, quận/huyện, phường/xã" readonly required>
                                <input type="hidden" name="province_code" id="modal_province_code">
                                <input type="hidden" name="district_code" id="modal_district_code">
                                <input type="hidden" name="ward_code" id="modal_ward_code">
                                
                                <!-- Address picker panel (inline dropdown) -->
                                <div class="picker-panel card" id="modal_address_picker_panel" style="display:none;">
                                    <div class="card-header bg-white border-bottom-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0 text-primary">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                Chọn địa chỉ
                                            </h6>
                                            <button type="button" class="btn-close" onclick="closeAddressPicker()"></button>
                                        </div>
                                        <ul class="nav nav-tabs mt-2" id="modalPickerTabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="modal-tab-province" data-bs-toggle="tab" data-bs-target="#modal-pane-province" type="button" role="tab">
                                                    <i class="fas fa-building me-1"></i>Tỉnh/Thành phố
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="modal-tab-district" data-bs-toggle="tab" data-bs-target="#modal-pane-district" type="button" role="tab" disabled>
                                                    <i class="fas fa-map me-1"></i>Quận/Huyện
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="modal-tab-ward" data-bs-toggle="tab" data-bs-target="#modal-pane-ward" type="button" role="tab" disabled>
                                                    <i class="fas fa-home me-1"></i>Phường/Xã
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="modal-pane-province" role="tabpanel">
                                                <div class="mb-2">
                                                    <small class="text-muted">Chọn tỉnh/thành phố để tiếp tục</small>
                                                </div>
                                                <select id="modal-select-provinces" class="form-select"></select>
                                            </div>
                                            <div class="tab-pane fade" id="modal-pane-district" role="tabpanel">
                                                <div class="mb-2">
                                                    <small class="text-muted">Chọn quận/huyện để tiếp tục</small>
                                                </div>
                                                <div id="modal-list-districts" class="list-group"></div>
                                            </div>
                                            <div class="tab-pane fade" id="modal-pane-ward" role="tabpanel">
                                                <div class="mb-2">
                                                    <small class="text-muted">Chọn phường/xã để hoàn thành</small>
                                                </div>
                                                <div id="modal-list-wards" class="list-group"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Validation message -->
                            <div id="address-validation-message" class="text-danger mt-2" style="display: none;">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <span id="address-validation-text"></span>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="new_address" class="form-label">Địa chỉ cụ thể *</label>
                            <textarea class="form-control" id="new_address" name="address" rows="2" placeholder="Địa chỉ cụ thể" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="button" id="toggleMapBtn" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-plus me-1"></i> Thêm vị trí
                            </button>
                        </div>
                        <div class="col-12" id="modalMapContainer" style="display:none;">
                            <div class="d-flex gap-2 mb-2 align-items-center">
                                <input type="text" id="mapSearchInput" class="form-control" placeholder="Tìm địa điểm (VD: 12 Lý Thường Kiệt, Hà Nội)">
                                <button type="button" id="mapSearchBtn" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button type="button" id="mapOkBtn" class="btn btn-primary ms-auto">
                                    <i class="fas fa-check me-1"></i> OK
                                </button>
                            </div>
                            <div id="modalPickMap" style="height: 300px; border-radius:8px;"></div>
                            <small class="text-muted d-block mt-1">Chạm vào bản đồ để chọn vị trí hoặc tìm bằng ô tìm kiếm. Nhấn OK để xác nhận và tự động cập nhật tỉnh/quận/xã.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label d-block mb-2">Loại địa chỉ:</label>
                            <div class="btn-group" role="group" aria-label="Loại địa chỉ">
                                <input type="radio" class="btn-check" name="type" id="modal_type_home" value="home" checked>
                                <label class="btn btn-outline-secondary" for="modal_type_home">Nhà Riêng</label>
                                <input type="radio" class="btn-check" name="type" id="modal_type_office" value="office">
                                <label class="btn btn-outline-secondary" for="modal_type_office">Văn Phòng</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" onclick="submitNewAddress()">
                    <i class="fas fa-check me-1"></i>
                    Xác nhận
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.payment-method-card {
    position: relative;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.3s ease;
    cursor: pointer;
    overflow: hidden;
}

.payment-method-card:hover {
    border-color: #0d6efd;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
}

.payment-method-card.selected {
    border-color: #0d6efd;
    background: linear-gradient(135deg, #f8f9ff 0%, #e3f2fd 100%);
}

.payment-method-label {
    display: flex;
    align-items: center;
    padding: 1.5rem;
    margin: 0;
    cursor: pointer;
    width: 100%;
}

.payment-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-right: 1rem;
    flex-shrink: 0;
}

.payment-icon.momo-icon {
    background: linear-gradient(135deg, #d63384 0%, #e91e63 100%);
}

.payment-info {
    flex-grow: 1;
}

.payment-info h6 {
    color: #212529;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.payment-badges {
    margin-top: 0.5rem;
}

.payment-badges .badge {
    font-size: 0.7rem;
    margin-right: 0.25rem;
    margin-bottom: 0.25rem;
}

.payment-check {
    opacity: 0;
    color: #0d6efd;
    font-size: 1.5rem;
    transition: opacity 0.3s ease;
}

.payment-method-card.selected .payment-check {
    opacity: 1;
}

.order-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.order-item:last-child {
    border-bottom: none;
}

.item-image img {
    border: 1px solid #e9ecef;
}

.order-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    margin-top: 1rem;
}

.btn-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
}

.card {
    border-radius: 12px;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
    border: none;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Progress Steps */
.progress-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 2rem 0;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.step-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.step.completed .step-icon {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

.step.active .step-icon {
    background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
    color: white;
    animation: pulse 2s infinite;
}

.step span {
    font-size: 0.9rem;
    font-weight: 500;
    color: #6c757d;
}

.step.completed span,
.step.active span {
    color: #0d6efd;
    font-weight: 600;
}

.step-line {
    width: 80px;
    height: 2px;
    background: #e9ecef;
    margin: 0 1rem;
    margin-top: -25px;
    transition: all 0.3s ease;
}

.step-line.completed {
    background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(13, 110, 253, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0);
    }
}

/* Address Selection Styles */
.selected-address-display {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.selected-address-display:hover {
    border-color: #0d6efd;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
}

.select-address-button .btn {
    border: 2px dashed #dee2e6;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.select-address-button .btn:hover {
    border-color: #0d6efd;
    background-color: #f8f9ff;
    color: #0d6efd;
}

/* Address Modal Styles */
.address-option {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.address-option:hover {
    border-color: #0d6efd;
    background-color: #f8f9ff;
}

.address-option.selected {
    border-color: #0d6efd;
    background-color: #e3f2fd;
}

.default-address {
    border-color: #28a745;
    background-color: #f8fff9;
}

.default-address:hover {
    border-color: #28a745;
    background-color: #e8f5e8;
}

.other-address {
    border-color: #6c757d;
}

.other-address:hover {
    border-color: #0d6efd;
    background-color: #f8f9ff;
}

/* Modal customizations */
.modal-content {
    border-radius: 16px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-radius: 16px 16px 0 0;
    border-bottom: none;
}

.modal-footer {
    border-top: 1px solid #e9ecef;
    border-radius: 0 0 16px 16px;
}

/* New Address Form Styles */
.new-address-form {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.new-address-form .form-control,
.new-address-form .form-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.new-address-form .form-control:focus,
.new-address-form .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.new-address-form .btn {
    border-radius: 8px;
    font-weight: 500;
}

@media (max-width: 768px) {
    .payment-method-label {
        padding: 1rem;
    }
    
    .payment-icon {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
    
    .progress-steps {
        flex-direction: column;
        gap: 1rem;
    }
    
    .step-line {
        width: 2px;
        height: 40px;
        margin: 0;
        margin-top: 0.5rem;
    }
    
    .step-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .modal-dialog {
        margin: 1rem;
    }
    
    .address-option {
        padding: 0.75rem;
    }
}

/* Enhanced Modal address picker styles */
#modal-vn-address-picker {
    position: relative;
}

#modal-vn-address-picker .picker-panel {
    position: absolute !important;
    top: 100% !important;
    left: 0 !important;
    right: 0 !important;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    z-index: 2147483647 !important;
    margin-top: .25rem;
    max-height: 320px;
    overflow-y: auto;
    display: none;
}

#modal-vn-address-picker .picker-panel .list-group-item {
    cursor: pointer;
    border: none;
    border-bottom: 1px solid #f8f9fa;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    position: relative;
}

#modal-vn-address-picker .picker-panel .list-group-item:hover {
    background-color: #f8f9ff;
    color: #0d6efd;
    transform: translateX(4px);
}

#modal-vn-address-picker .picker-panel .list-group-item.active {
    background: linear-gradient(135deg, #e3f2fd 0%, #f8f9ff 100%);
    color: #0d6efd;
    font-weight: 600;
    border-left: 4px solid #0d6efd;
}

#modal-vn-address-picker .picker-panel .list-group-item.active .fa-check {
    display: block !important;
    animation: checkBounce 0.5s ease;
}

#modal-vn-address-picker .picker-panel .list-group-item.active .fa-chevron-right {
    color: #0d6efd !important;
}

/* Tab styles */
#modal-vn-address-picker .nav-tabs {
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 0;
}

#modal-vn-address-picker .nav-tabs .nav-link {
    border: none;
    border-radius: 0;
    padding: 0.75rem 1rem;
    font-weight: 500;
    color: #6c757d;
    transition: all 0.3s ease;
}

#modal-vn-address-picker .nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #0d6efd;
    background-color: #f8f9ff;
}

#modal-vn-address-picker .nav-tabs .nav-link.active {
    color: #0d6efd;
    background-color: #e3f2fd;
    border-bottom: 2px solid #0d6efd;
    font-weight: 600;
}

#modal-vn-address-picker .nav-tabs .nav-link:disabled {
    color: #adb5bd;
    cursor: not-allowed;
}

/* Loading states */
#modal-vn-address-picker .fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes checkBounce {
    0% { transform: scale(0); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

/* Empty state styles */
#modal-vn-address-picker .text-center.p-3 {
    color: #6c757d;
    font-style: italic;
}

#modal-vn-address-picker .text-danger {
    color: #dc3545 !important;
}

/* Select dropdown styles */
#modal-vn-address-picker select.form-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

#modal-vn-address-picker select.form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Input field styles */
#modal-vn-address-picker input.form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

#modal-vn-address-picker input.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

#modal-vn-address-picker input.form-control:hover {
    border-color: #0d6efd;
    background-color: #f8f9ff;
}

/* Panel container styles */
#modal-vn-address-picker .card-body {
    max-height: 320px;
    overflow-y: auto;
    padding: 0;
    position: relative;
    z-index: 10;
}

#modal-vn-address-picker .tab-content {
    padding: 1rem;
    position: relative;
    z-index: 10;
    background: white;
}

/* Ensure tab content is above other elements */
#modal-vn-address-picker .tab-pane {
    position: relative;
    z-index: 10;
    background: white;
    min-height: 250px;
    padding: 1rem;
    border-radius: 8px;
}

/* Make sure select and list groups are visible */
#modal-vn-address-picker .form-select {
    position: relative;
    z-index: 10;
    background: white;
}

#modal-vn-address-picker .list-group {
    position: relative;
    z-index: 10;
    background: white;
    max-height: 200px;
    overflow-y: auto;
}

/* Fix z-index for form elements below */
#modal-vn-address-picker .btn-group {
    position: relative;
    z-index: 1;
}

#modal-vn-address-picker .form-control,
#modal-vn-address-picker .form-select {
    position: relative;
    z-index: 1;
}

/* Scrollbar customization */
#modal-vn-address-picker .card-body::-webkit-scrollbar {
    width: 6px;
}

#modal-vn-address-picker .card-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

#modal-vn-address-picker .card-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

#modal-vn-address-picker .card-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Ensure address picker panel is above all elements in modal */
#modal-vn-address-picker{ 
    position: relative; 
    z-index: 1000;
}

#modal-vn-address-picker .picker-panel{ 
    z-index: 2147483647 !important; 
    box-shadow: 0 8px 20px rgba(0,0,0,0.15); 
}

/* Prevent clipping of the picker panel inside modal containers */
#newAddressModal .modal-body { 
    overflow: visible !important; 
    position: relative;
    z-index: 1;
}

#newAddressModal .card-body { 
    overflow: visible !important; 
    position: relative;
    z-index: 1;
}

#newAddressModal .modal-content {
    overflow: visible !important;
}

/* Ensure form elements below don't interfere */
#newAddressModal .row .col-12:not(:first-child) {
    position: relative;
    /* z-index: 1; */
}

/* Mobile responsive */
@media (max-width: 768px) {
    #modal-vn-address-picker .picker-panel {
        max-height: 70vh;
        overflow-y: auto;
    }
    
    #modal-vn-address-picker .nav-tabs .nav-link {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }
    
    #modal-vn-address-picker .list-group-item {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }
}
</style>

<script>
// @ts-nocheck
/* eslint-disable */
// Dữ liệu địa chỉ từ server
const addressData = {!! json_encode([
    'default' => $defaultAddress ? [
        'id' => $defaultAddress->id,
        'name' => $defaultAddress->name,
        'phone' => $defaultAddress->phone,
        'full_address' => $defaultAddress->full_address,
        'is_default' => $defaultAddress->is_default
    ] : null,
    'addresses' => $userAddresses->where('is_default', false)->map(function($address) {
        return [
            'id' => $address->id,
            'name' => $address->name,
            'phone' => $address->phone,
            'full_address' => $address->full_address,
            'is_default' => $address->is_default
        ];
    })->values()->toArray()
]) !!};

// Khởi tạo địa chỉ mặc định nếu có
@if($defaultAddress)
document.addEventListener('DOMContentLoaded', function() {
    // Địa chỉ mặc định đã được hiển thị sẵn trong HTML
    // Chỉ cần đảm bảo hidden input có giá trị đúng
    // eslint-disable-next-line
    document.getElementById('selected_address_id').value = {{ $defaultAddress->id }};
});
@endif

// Mở modal chọn địa chỉ
function openAddressModal() {
    const modal = new bootstrap.Modal(document.getElementById('addressModal'));
    modal.show();
}

// Chọn địa chỉ
function selectAddress(addressId) {
    let address = null;
    
    // Check default address first
    if (addressData.default && addressData.default.id == addressId) {
        address = addressData.default;
    } else {
        // Check other addresses
        address = addressData.addresses.find(addr => addr.id == addressId);
    }
    
    if (!address) return;
    
    // Cập nhật hidden input
    document.getElementById('selected_address_id').value = addressId;
    
    // Hiển thị thông tin địa chỉ đã chọn
    document.getElementById('selectedAddressName').textContent = address.name;
    document.getElementById('selectedAddressPhone').textContent = address.phone;
    document.getElementById('selectedAddressFull').textContent = address.full_address;
    
    // Hiển thị badge mặc định nếu cần
    const defaultBadge = document.getElementById('selectedAddressDefault');
    if (address.is_default) {
        defaultBadge.style.display = 'inline-block';
    } else {
        defaultBadge.style.display = 'none';
    }
    
    // Hiển thị phần địa chỉ đã chọn và ẩn nút chọn
    document.getElementById('selectedAddressDisplay').style.display = 'block';
    document.getElementById('selectAddressButton').style.display = 'none';
}

// Xác nhận lựa chọn địa chỉ
function confirmAddressSelection() {
    const selectedRadio = document.querySelector('input[name="address_selection"]:checked');
    console.log('Selected radio:', selectedRadio); // Debug log
    
    if (selectedRadio) {
        console.log('Selected address ID:', selectedRadio.value); // Debug log
        selectAddress(selectedRadio.value);
        const modal = bootstrap.Modal.getInstance(document.getElementById('addressModal'));
        if (modal) {
            modal.hide();
        }
    } else {
        alert('Vui lòng chọn một địa chỉ hoặc thêm địa chỉ mới');
    }
}


// Enhanced Address Picker với đầy đủ tỉnh/quận/xã
const modalPicker = (() => {
    const input = () => document.getElementById('modal_address_picker_input');
    const panel = () => document.getElementById('modal_address_picker_panel');
    const tabProvince = () => document.getElementById('modal-tab-province');
    const tabDistrict = () => document.getElementById('modal-tab-district');
    const tabWard = () => document.getElementById('modal-tab-ward');
    const listProvinces = () => document.getElementById('modal-select-provinces');
    const listDistricts = () => document.getElementById('modal-list-districts');
    const listWards = () => document.getElementById('modal-list-wards');
    const provinceCodeInput = () => document.getElementById('modal_province_code');
    const districtCodeInput = () => document.getElementById('modal_district_code');
    const wardCodeInput = () => document.getElementById('modal_ward_code');

    // Cache để tăng hiệu suất
    const cache = {
        provinces: null,
        districts: {},
        wards: {}
    };

    // Trạng thái hiện tại
    let currentState = {
        province: null,
        district: null,
        ward: null
    };

    async function loadProvinces(){
        try {
            const sel = listProvinces();
            sel.innerHTML = '<option value="">-- Đang tải tỉnh/thành phố --</option>';
            
            // Kiểm tra cache trước
            if (cache.provinces) {
                populateProvinces(cache.provinces);
                return;
            }

            const res = await fetch('/api/address/provinces');
            const json = await res.json();
            
            if (json.success && json.data){
                cache.provinces = json.data;
                populateProvinces(json.data);
            } else {
                sel.innerHTML = '<option value="">-- Lỗi tải dữ liệu --</option>';
                console.error('Failed to load provinces:', json.message);
            }
        } catch (error) {
            console.error('Error loading provinces:', error);
            listProvinces().innerHTML = '<option value="">-- Lỗi kết nối --</option>';
        }
    }

    function populateProvinces(provinces) {
        const sel = listProvinces();
        sel.innerHTML = '<option value="">-- Chọn tỉnh/thành phố --</option>';
        
        provinces.forEach(p => {
            const opt = document.createElement('option');
            opt.value = p.code;
            opt.textContent = p.name;
            sel.appendChild(opt);
        });

        if (!sel.dataset.bound) {
            sel.addEventListener('change', function(){
                const code = this.value;
                const name = this.options[this.selectedIndex]?.textContent || '';
                if (code) {
                    selectProvince({ code, name });
                } else {
                    resetToProvince();
                }
            });
            sel.dataset.bound = '1';
        }
        sel.dataset.loaded = '1';
    }

    function resetToProvince() {
        currentState.district = null;
        currentState.ward = null;
        districtCodeInput().value = '';
        wardCodeInput().value = '';
        listDistricts().innerHTML = '';
        listWards().innerHTML = '';
        input().value = currentState.province?.name || '';
        tabDistrict().disabled = true;
        tabWard().disabled = true;
        new bootstrap.Tab(tabProvince()).show();
    }

    async function selectProvince(p){
        try {
            currentState.province = p;
            provinceCodeInput().value = p.code;
            districtCodeInput().value = '';
            wardCodeInput().value = '';
            input().value = p.name;
            
            // Reset district và ward
            currentState.district = null;
            currentState.ward = null;
            listWards().innerHTML = '';
            
            await loadDistricts(p.code);
            new bootstrap.Tab(tabDistrict()).show();
            tabDistrict().disabled = false;
            tabWard().disabled = true;
        } catch (error) {
            console.error('Error selecting province:', error);
        }
    }

    async function loadDistricts(provinceCode){
        try {
            const listDistrictsEl = listDistricts();
            listDistrictsEl.innerHTML = '<div class="text-center p-3"><i class="fas fa-spinner fa-spin"></i> Đang tải...</div>';
            listWards().innerHTML = '';

            // Kiểm tra cache
            if (cache.districts[provinceCode]) {
                populateDistricts(cache.districts[provinceCode]);
                return;
            }

            const res = await fetch(`/api/address/districts?province_code=${provinceCode}`);
            const json = await res.json();
            
            if (json.success && json.data){
                cache.districts[provinceCode] = json.data;
                populateDistricts(json.data);
            } else {
                listDistrictsEl.innerHTML = '<div class="text-center p-3 text-danger">Không tải được danh sách quận/huyện</div>';
                console.error('Failed to load districts:', json.message);
            }
        } catch (error) {
            console.error('Error loading districts:', error);
            listDistricts().innerHTML = '<div class="text-center p-3 text-danger">Lỗi kết nối</div>';
        }
    }

    function populateDistricts(districts) {
        const listDistrictsEl = listDistricts();
        listDistrictsEl.innerHTML = '';
        
        if (districts.length === 0) {
            listDistrictsEl.innerHTML = '<div class="text-center p-3 text-muted">Không có quận/huyện</div>';
            return;
        }

        districts.forEach(d => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
            btn.innerHTML = `
                <span>${d.name}</span>
                <i class="fas fa-chevron-right text-muted"></i>
            `;
            btn.dataset.code = d.code;
            btn.dataset.name = d.name;
            btn.onclick = () => selectDistrict(d, btn);
            listDistrictsEl.appendChild(btn);
        });
    }

    async function selectDistrict(d, el){
        try {
            // Xóa active từ tất cả districts
            listDistricts().querySelectorAll('.active').forEach(n => n.classList.remove('active'));
            el.classList.add('active');
            
            currentState.district = d;
            districtCodeInput().value = d.code;
            wardCodeInput().value = '';
            
            // Cập nhật input value
            const provinceName = currentState.province?.name || '';
            input().value = [provinceName, d.name].filter(Boolean).join(', ');
            
            // Reset ward
            currentState.ward = null;
            
            await loadWards(d.code);
            new bootstrap.Tab(tabWard()).show();
            tabWard().disabled = false;
        } catch (error) {
            console.error('Error selecting district:', error);
        }
    }

    async function loadWards(districtCode){
        try {
            const listWardsEl = listWards();
            listWardsEl.innerHTML = '<div class="text-center p-3"><i class="fas fa-spinner fa-spin"></i> Đang tải...</div>';

            // Kiểm tra cache
            if (cache.wards[districtCode]) {
                populateWards(cache.wards[districtCode]);
                return;
            }

            const res = await fetch(`/api/address/wards?district_code=${districtCode}`);
            const json = await res.json();
            
            if (json.success && json.data){
                cache.wards[districtCode] = json.data;
                populateWards(json.data);
            } else {
                listWardsEl.innerHTML = '<div class="text-center p-3 text-danger">Không tải được danh sách phường/xã</div>';
                console.error('Failed to load wards:', json.message);
            }
        } catch (error) {
            console.error('Error loading wards:', error);
            listWards().innerHTML = '<div class="text-center p-3 text-danger">Lỗi kết nối</div>';
        }
    }

    function populateWards(wards) {
        const listWardsEl = listWards();
        listWardsEl.innerHTML = '';
        
        if (wards.length === 0) {
            listWardsEl.innerHTML = '<div class="text-center p-3 text-muted">Không có phường/xã</div>';
            return;
        }

        wards.forEach(w => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
            btn.innerHTML = `
                <span>${w.name}</span>
                <i class="fas fa-check text-success" style="display: none;"></i>
            `;
            btn.dataset.code = w.code;
            btn.dataset.name = w.name;
            btn.onclick = () => selectWard(w, btn);
            listWardsEl.appendChild(btn);
        });
    }

    function selectWard(w, el){
        try {
            // Xóa active từ tất cả wards
            listWards().querySelectorAll('.active').forEach(n => n.classList.remove('active'));
            el.classList.add('active');
            
            currentState.ward = w;
            wardCodeInput().value = w.code;
            
            // Cập nhật input value với đầy đủ thông tin
            const provinceName = currentState.province?.name || '';
            const districtName = currentState.district?.name || '';
            input().value = [provinceName, districtName, w.name].filter(Boolean).join(', ');
            
            // Ẩn panel và validation message
            const pnl = panel();
            if (pnl) pnl.style.display = 'none';
            hideValidationMessage();
            
            // Hiển thị icon check
            el.querySelector('.fa-check').style.display = 'block';
            
            console.log('Selected address:', {
                province: currentState.province,
                district: currentState.district,
                ward: currentState.ward,
                fullAddress: input().value
            });
        } catch (error) {
            console.error('Error selecting ward:', error);
        }
    }

    function bind(){
        const inputEl = input();
        const panelEl = panel();
        if (!inputEl || !panelEl) return;
        
        inputEl.addEventListener('click', () => {
            if (!listProvinces().dataset.loaded) {
                loadProvinces();
            }
            panelEl.style.display = 'block';
            
            // Reset về tab đầu tiên nếu chưa chọn gì
            if (!currentState.province) {
                new bootstrap.Tab(tabProvince()).show();
            }
        });
        
        function closePanel() {
            panelEl.style.display = 'none';
        }
        // Outside click & ESC
        document.addEventListener('click', (e) => {
            if (panelEl.style.display === 'block' && !panelEl.contains(e.target) && !inputEl.contains(e.target)) {
                closePanel();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && panelEl.style.display === 'block') closePanel();
        });
    }

    async function preload(){
        if (!listProvinces().dataset.loaded) {
            await loadProvinces();
        }
    }

    // Reset function để clear tất cả
    function reset() {
        currentState = { province: null, district: null, ward: null };
        provinceCodeInput().value = '';
        districtCodeInput().value = '';
        wardCodeInput().value = '';
        input().value = '';
        listProvinces().value = '';
        listDistricts().innerHTML = '';
        listWards().innerHTML = '';
        tabDistrict().disabled = true;
        tabWard().disabled = true;
        new bootstrap.Tab(tabProvince()).show();
    }

    // Function để đóng address picker
    function close() {
        const panelEl = panel();
        if (panelEl) panelEl.style.display = 'none';
    }

    // Function để hiển thị validation message
    function showValidationMessage(message) {
        const messageEl = document.getElementById('address-validation-message');
        const textEl = document.getElementById('address-validation-text');
        if (messageEl && textEl) {
            textEl.textContent = message;
            messageEl.style.display = 'block';
        }
    }

    // Function để ẩn validation message
    function hideValidationMessage() {
        const messageEl = document.getElementById('address-validation-message');
        if (messageEl) {
            messageEl.style.display = 'none';
        }
    }

    return { 
        bind, 
        preload, 
        reset, 
        close,
        showValidationMessage,
        hideValidationMessage,
        getCurrentState: () => currentState 
    };
})();

// Global function để đóng address picker
function closeAddressPicker() {
    modalPicker.close();
}

// Mở modal thêm địa chỉ mới
function openNewAddressModal() {
    // Đóng modal chọn địa chỉ trước
    const addressModal = bootstrap.Modal.getInstance(document.getElementById('addressModal'));
    if (addressModal) {
        addressModal.hide();
    }
    
    // Mở modal thêm địa chỉ mới
    const newAddressModal = new bootstrap.Modal(document.getElementById('newAddressModal'));
    // Đảm bảo dữ liệu tỉnh được nạp trước khi hiển thị
    modalPicker.preload().then(() => newAddressModal.show());
}

// Submit form thêm địa chỉ mới với validation đầy đủ
async function submitNewAddress() {
    const form = document.getElementById('newAddressForm');
    const formData = new FormData(form);
    const submitBtn = document.querySelector('#newAddressModal .btn-primary');
    const originalText = submitBtn.innerHTML;
    
    // Validation trước khi submit
    const validationErrors = validateNewAddressForm();
    if (validationErrors.length > 0) {
        showNotification(validationErrors.join('\n'), 'error');
        return;
    }
    
    // Debug: Log form data
    console.log('Form data being sent:');
    for (let [key, value] of formData.entries()) {
        console.log(key, value);
    }
    
    // Disable button và hiển thị loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Đang lưu...';
    
    try {
        const response = await fetch('{{ route("profile.addresses.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]').value
            }
        });
        
        const result = await response.json();
        
        if (response.ok && result.success) {
            // Thêm địa chỉ mới vào danh sách
            addNewAddressToList(result.address);
            
            // Tự động chọn địa chỉ mới làm địa chỉ giao hàng
            selectAddress(result.address.id);
            
            // Đóng modal thêm địa chỉ
            const newAddressModal = bootstrap.Modal.getInstance(document.getElementById('newAddressModal'));
            if (newAddressModal) {
                newAddressModal.hide();
            }
            
            // Reset form và address picker
            form.reset();
            modalPicker.reset();
            
            // Hiển thị thông báo thành công
            showNotification('Đã thêm và chọn địa chỉ mới!', 'success');
        } else {
            // Xử lý lỗi validation
            if (result.errors) {
                let errorMessage = 'Dữ liệu không hợp lệ:\n';
                for (const field in result.errors) {
                    errorMessage += `- ${result.errors[field][0]}\n`;
                }
                showNotification(errorMessage, 'error');
            } else {
                showNotification(result.message || 'Có lỗi xảy ra khi thêm địa chỉ', 'error');
            }
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Có lỗi xảy ra khi thêm địa chỉ', 'error');
    } finally {
        // Restore button
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

// Validation function cho form địa chỉ mới
function validateNewAddressForm() {
    const errors = [];
    
    // Kiểm tra tên
    const name = document.getElementById('new_name').value.trim();
    if (!name) {
        errors.push('Vui lòng nhập họ và tên');
    } else if (name.length < 2) {
        errors.push('Họ và tên phải có ít nhất 2 ký tự');
    }
    
    // Kiểm tra số điện thoại
    const phone = document.getElementById('new_phone').value.trim();
    if (!phone) {
        errors.push('Vui lòng nhập số điện thoại');
    } else if (!/^[0-9]{10,11}$/.test(phone.replace(/\s/g, ''))) {
        errors.push('Số điện thoại không hợp lệ (10-11 số)');
    }
    
    // Kiểm tra địa chỉ đầy đủ (tỉnh/quận/xã)
    const provinceCode = document.getElementById('modal_province_code').value;
    const districtCode = document.getElementById('modal_district_code').value;
    const wardCode = document.getElementById('modal_ward_code').value;
    
    if (!provinceCode) {
        errors.push('Vui lòng chọn tỉnh/thành phố');
        modalPicker.showValidationMessage('Vui lòng chọn tỉnh/thành phố');
    } else if (!districtCode) {
        errors.push('Vui lòng chọn quận/huyện');
        modalPicker.showValidationMessage('Vui lòng chọn quận/huyện');
    } else if (!wardCode) {
        errors.push('Vui lòng chọn phường/xã');
        modalPicker.showValidationMessage('Vui lòng chọn phường/xã');
    } else {
        modalPicker.hideValidationMessage();
    }
    
    // Kiểm tra địa chỉ cụ thể
    const address = document.getElementById('new_address').value.trim();
    if (!address) {
        errors.push('Vui lòng nhập địa chỉ cụ thể');
    } else if (address.length < 10) {
        errors.push('Địa chỉ cụ thể phải có ít nhất 10 ký tự');
    }
    
    return errors;
}

// Thêm địa chỉ mới vào danh sách
function addNewAddressToList(address) {
    // Thêm vào addressData
    if (address.is_default) {
        addressData.default = {
            id: address.id,
            name: address.name,
            phone: address.phone,
            full_address: address.full_address,
            is_default: address.is_default
        };
    } else {
        addressData.addresses.push({
            id: address.id,
            name: address.name,
            phone: address.phone,
            full_address: address.full_address,
            is_default: address.is_default
        });
    }
    
    // Tạo HTML cho địa chỉ mới
    const addressHtml = `
        <div class="address-option other-address mb-3" data-address-id="${address.id}">
            <div class="d-flex align-items-start">
                <div class="form-check me-3 mt-1">
                    <input class="form-check-input" type="radio" name="address_selection" 
                           id="address_${address.id}" value="${address.id}">
                    <label class="form-check-label" for="address_${address.id}"></label>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-user text-primary me-2"></i>
                        <strong>${address.name}</strong>
                        <span class="badge bg-secondary ms-2">${address.type === 'home' ? 'Nhà riêng' : address.type === 'office' ? 'Văn phòng' : 'Khác'}</span>
                    </div>
                    <div class="d-flex align-items-center mb-1">
                        <i class="fas fa-phone text-primary me-2"></i>
                        <span>${address.phone}</span>
                    </div>
                    <div class="d-flex align-items-start">
                        <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                        <span>${address.full_address}</span>
                    </div>
                    ${address.notes ? `
                    <div class="d-flex align-items-start mt-2">
                        <i class="fas fa-sticky-note text-muted me-2 mt-1"></i>
                        <small class="text-muted">${address.notes}</small>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
    
    // Thêm vào danh sách địa chỉ khác
    const otherAddressesSection = document.querySelector('.mb-4:last-of-type');
    if (otherAddressesSection && otherAddressesSection.querySelector('h6').textContent.includes('Địa chỉ khác')) {
        otherAddressesSection.insertAdjacentHTML('beforeend', addressHtml);
    } else {
        // Tạo section mới nếu chưa có
        const newSection = `
            <div class="mb-4">
                <h6 class="fw-semibold text-secondary mb-3">
                    <i class="fas fa-list me-1"></i>
                    Địa chỉ khác
                </h6>
                ${addressHtml}
            </div>
        `;
        document.getElementById('newAddressForm').insertAdjacentHTML('beforebegin', newSection);
    }
    
    // Thêm event listener cho địa chỉ mới
    const newAddressOption = document.querySelector(`[data-address-id="${address.id}"]`);
    if (newAddressOption) {
        newAddressOption.addEventListener('click', function() {
            document.querySelectorAll('.address-option').forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
        });
    }
    
    // Không tự động chọn địa chỉ mới (chỉ chọn khi user xác nhận)
}

// Hiển thị thông báo
function showNotification(message, type = 'info') {
    // Tạo toast notification
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Tạo container toast nếu chưa có
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    // Thêm toast
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Hiển thị toast
    const toastElement = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();
    
    // Xóa toast sau khi ẩn
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

document.addEventListener('DOMContentLoaded', function() {
    
    // Khởi tạo address picker trong modal
    modalPicker.bind();
    
    // Bỏ các select cũ => không còn cần listeners
    
    // Bản đồ chọn vị trí: lazy-load Leaflet khi cần
    let modalMap, modalMarker, modalPickedLatLng = null;
    const toggleMapBtn = document.getElementById('toggleMapBtn');
    const modalMapWrap = document.getElementById('modalMapContainer');
    if (toggleMapBtn && modalMapWrap) {
        toggleMapBtn.addEventListener('click', function() {
            const willShow = modalMapWrap.style.display === 'none';
            modalMapWrap.style.display = willShow ? 'block' : 'none';
            if (willShow && !modalMap) {
                ensureLeaflet(function() {
                    modalMap = L.map('modalPickMap').setView([10.762622, 106.660172], 12);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(modalMap);
                    modalMap.on('click', onModalMapClick);
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(function(pos) {
                            modalMap.setView([pos.coords.latitude, pos.coords.longitude], 15);
                        });
                    }
                    setTimeout(function(){ modalMap.invalidateSize(); }, 200);
                });
            } else if (modalMap) {
                setTimeout(function(){ modalMap.invalidateSize(); }, 200);
            }
        });
    }

    async function onModalMapClick(e) {
        modalPickedLatLng = e.latlng;
        if (modalMarker) modalMarker.remove();
        modalMarker = L.marker(e.latlng, { draggable: true }).addTo(modalMap);
        modalMarker.on('dragend', function() {
            const pos = modalMarker.getLatLng();
            modalPickedLatLng = pos;
        });
        // Preview địa chỉ vào ô địa chỉ chi tiết nếu có
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${e.latlng.lat}&lon=${e.latlng.lng}`;
            const res = await fetch(url, { headers: { 'Accept-Language': 'vi' } });
            const data = await res.json();
            if (data && data.display_name) {
                const preview = document.getElementById('new_address');
                if (preview) preview.value = data.display_name;
            }
        } catch (err) { console.error(err); }
    }

    // --- Geocoding helpers (Nominatim) ---
    async function geocodeAddress(query) {
        const url = 'https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&q=' + encodeURIComponent(query);
        const res = await fetch(url, { headers: { 'Accept-Language': 'vi' } });
        if (!res.ok) return null;
        const data = await res.json();
        return data && data.length ? data[0] : null;
    }

    async function reverseGeocode(lat, lon) {
        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&addressdetails=1`;
        const res = await fetch(url, { headers: { 'Accept-Language': 'vi' } });
        if (!res.ok) return null;
        return await res.json();
    }

    function normalizeName(s) {
        return (s || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    }

    function mapNominatimToVN(address) {
        const provinceName = address.state || address.region || address.province || address.state_district || '';
        const districtName = address.county || address.district || address.city_district || '';
        const wardName = address.suburb || address.town || address.village || address.hamlet || address.neighbourhood || '';
        return { provinceName, districtName, wardName };
    }

    async function findProvinceByNameLike(name) {
        const res = await fetch('/api/address/provinces');
        const provinces = await res.json();
        const target = normalizeName(name);
        return provinces.find(p => normalizeName(p.name).includes(target) || target.includes(normalizeName(p.name)));
    }

    async function findDistrictByNameLike(provinceCode, name) {
        const res = await fetch('/api/address/districts?province_code=' + encodeURIComponent(provinceCode));
        const districts = await res.json();
        const target = normalizeName(name);
        return districts.find(d => normalizeName(d.name).includes(target) || target.includes(normalizeName(d.name)));
    }

    async function findWardByNameLike(districtCode, name) {
        const res = await fetch('/api/address/wards?district_code=' + encodeURIComponent(districtCode));
        const wards = await res.json();
        const target = normalizeName(name);
        return wards.find(w => normalizeName(w.name).includes(target) || target.includes(normalizeName(w.name)));
    }

    async function applyAdminSelectionFromLatLng(lat, lng) {
        const info = await reverseGeocode(lat, lng);
        if (!info || !info.address) return;
        const { provinceName, districtName, wardName } = mapNominatimToVN(info.address);
        if (!provinceName) return;
        const p = await findProvinceByNameLike(provinceName);
        if (!p) return;
        const d = districtName ? await findDistrictByNameLike(p.code, districtName) : null;
        const w = d && wardName ? await findWardByNameLike(d.code, wardName) : null;

        const provinceCodeInput = document.getElementById('modal_province_code');
        const districtCodeInput = document.getElementById('modal_district_code');
        const wardCodeInput = document.getElementById('modal_ward_code');
        const displayInput = document.getElementById('modal_address_picker_input');

        if (provinceCodeInput) provinceCodeInput.value = p.code;
        if (districtCodeInput) districtCodeInput.value = d ? d.code : '';
        if (wardCodeInput) wardCodeInput.value = w ? w.code : '';
        if (displayInput) displayInput.value = [p.name, d?.name, w?.name].filter(Boolean).join(', ');
    }

    // Map search + OK handlers
    const mapSearchBtn = document.getElementById('mapSearchBtn');
    const mapSearchInput = document.getElementById('mapSearchInput');
    const mapOkBtn = document.getElementById('mapOkBtn');

    if (mapSearchBtn && mapSearchInput) {
        mapSearchBtn.addEventListener('click', async function() {
            const q = mapSearchInput.value.trim();
            if (!q) return;
            const result = await geocodeAddress(q);
            if (result && result.lat && result.lon) {
                const lat = parseFloat(result.lat), lon = parseFloat(result.lon);
                modalPickedLatLng = { lat, lng: lon };
                if (!modalMap) return;
                modalMap.setView([lat, lon], 16);
                if (!modalMarker) {
                    modalMarker = L.marker([lat, lon], { draggable: true }).addTo(modalMap);
                    modalMarker.on('dragend', function() {
                        const pos = modalMarker.getLatLng();
                        modalPickedLatLng = pos;
                    });
                } else {
                    modalMarker.setLatLng([lat, lon]);
                }
            }
        });
        mapSearchInput.addEventListener('keydown', function(e){
            if (e.key === 'Enter') { e.preventDefault(); mapSearchBtn.click(); }
        });
    }

    if (mapOkBtn) {
        mapOkBtn.addEventListener('click', async function(){
            if (!modalPickedLatLng) return;
            await applyAdminSelectionFromLatLng(modalPickedLatLng.lat, modalPickedLatLng.lng);
        });
    }

    function ensureLeaflet(cb) {
        if (window.L) return cb();
        const css = document.createElement('link');
        css.rel = 'stylesheet';
        css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
        document.head.appendChild(css);
        const js = document.createElement('script');
        js.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        js.onload = cb;
        document.body.appendChild(js);
    }
    
    // Xử lý nút thay đổi địa chỉ
    document.getElementById('changeAddressBtn').addEventListener('click', function() {
        openAddressModal();
    });
    
    // Xử lý click vào địa chỉ trong modal
    document.querySelectorAll('.address-option').forEach(option => {
        option.addEventListener('click', function() {
            // Xóa class selected khỏi tất cả options
            document.querySelectorAll('.address-option').forEach(opt => opt.classList.remove('selected'));
            
            // Thêm class selected cho option được click
            this.classList.add('selected');
            
            // Check radio button tương ứng
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
        });
    });
    
    // Xử lý chọn phương thức thanh toán
    const paymentCards = document.querySelectorAll('.payment-method-card');
    const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
    
    paymentCards.forEach(card => {
        card.addEventListener('click', function() {
            // Xóa class selected khỏi tất cả cards
            paymentCards.forEach(c => c.classList.remove('selected'));
            
            // Thêm class selected cho card được chọn
            this.classList.add('selected');
            
            // Check radio button tương ứng
            const method = this.dataset.method;
            const input = document.getElementById(method);
            if (input) {
                input.checked = true;
            }
        });
    });
    
    // Khởi tạo trạng thái ban đầu
    const defaultMethod = document.querySelector('input[name="payment_method"]:checked');
    if (defaultMethod) {
        const defaultCard = document.querySelector(`[data-method="${defaultMethod.value}"]`);
        if (defaultCard) {
            defaultCard.classList.add('selected');
        }
    }
    
    // Xử lý form submission với validation đầy đủ
    const form = document.getElementById('checkoutForm');
    const submitBtn = document.getElementById('checkoutBtn');
    
    form.addEventListener('submit', function(e) {
        // Kiểm tra đã chọn địa chỉ chưa
        const selectedAddressId = document.getElementById('selected_address_id').value;
        if (!selectedAddressId) {
            e.preventDefault();
            showNotification('Vui lòng chọn địa chỉ giao hàng', 'error');
            return false;
        }
        
        // Kiểm tra phương thức thanh toán
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (!paymentMethod) {
            e.preventDefault();
            showNotification('Vui lòng chọn phương thức thanh toán', 'error');
            return false;
        }
        
        // Kiểm tra giỏ hàng
        const cartItems = document.querySelectorAll('.order-item');
        if (cartItems.length === 0) {
            e.preventDefault();
            showNotification('Giỏ hàng trống, vui lòng thêm sản phẩm', 'error');
            return false;
        }
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';
        submitBtn.disabled = true;
    });
    
    // Thêm hiệu ứng khi hover vào payment cards
    paymentCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            if (!this.classList.contains('selected')) {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 6px 20px rgba(13, 110, 253, 0.2)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            if (!this.classList.contains('selected')) {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            }
        });
    });
    
    // Thêm animation cho form inputs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
    
    // AJAX áp dụng/gỡ mã để không submit form thanh toán
    const applyBtn = document.getElementById('applyCouponBtn');
    const removeBtn = document.getElementById('removeCouponBtn');
    const codeInput = document.getElementById('couponCodeInput');
    const couponSelect = document.getElementById('couponSelect');
    
    async function post(url = '', data = {}) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]').value;
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(data)
        });
        return res;
    }
    
    if (applyBtn) {
        applyBtn.addEventListener('click', async function() {
            let code = (codeInput?.value || '').trim();
            if (!code && couponSelect) {
                code = (couponSelect.value || '').trim();
            }
            if (!code) {
                alert('Vui lòng nhập mã giảm giá');
                return;
            }
            const res = await post("{{ route('coupon.apply') }}", { code });
            try {
                const json = await res.json();
                if (json && json.ok) {
                    location.reload();
                } else {
                    alert(json?.message || 'Không áp dụng được mã.');
                }
            } catch (e) {
                alert('Không áp dụng được mã.');
            }
        });
    }
    if (removeBtn) {
        removeBtn.addEventListener('click', async function() {
            const res = await post("{{ route('coupon.remove') }}", {});
            try {
                const json = await res.json();
                if (json && json.ok) {
                    location.reload();
                } else {
                    alert(json?.message || 'Không gỡ được mã.');
                }
            } catch (e) {
                alert('Không gỡ được mã.');
            }
        });
    }
});
/* eslint-enable */
</script>
@endsection
