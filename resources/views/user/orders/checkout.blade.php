@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin đặt hàng</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.orders.store') }}" method="POST">
                        @csrf
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <!-- Chọn địa chỉ giao hàng -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Địa chỉ giao hàng *</label>
                            
                            @if($userAddresses->count() > 0)
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="address_option" id="use_default" value="default" 
                                            {{ old('address_option', $defaultAddress ? 'default' : '') === 'default' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="use_default">
                                            <strong>Sử dụng địa chỉ đã lưu</strong>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="address_option" id="use_custom" value="custom"
                                            {{ old('address_option') === 'custom' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="use_custom">
                                            <strong>Nhập địa chỉ mới</strong>
                                        </label>
                                    </div>
                                </div>

                                <!-- Danh sách địa chỉ đã lưu -->
                                <div id="saved_addresses" class="mb-3" style="display: {{ old('address_option', $defaultAddress ? 'default' : '') === 'default' ? 'block' : 'none' }};">
                                    @foreach($userAddresses as $address)
                                        <div class="card mb-2 {{ $address->is_default ? 'border-primary' : '' }}">
                                            <div class="card-body p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="selected_address" id="address_{{ $address->id }}" 
                                                        value="{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }}>
                                                    <label class="form-check-label w-100" for="address_{{ $address->id }}">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h6 class="mb-1">{{ $address->name }}</h6>
                                                                <p class="text-muted mb-1">{{ $address->phone }}</p>
                                                                <p class="mb-0">{{ $address->full_address }}</p>
                                                                @if($address->notes)
                                                                    <small class="text-muted">Ghi chú: {{ $address->notes }}</small>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-{{ $address->type === 'home' ? 'primary' : ($address->type === 'office' ? 'success' : 'secondary') }}">
                                                                    {{ ucfirst($address->type) }}
                                                                </span>
                                                                @if($address->is_default)
                                                                    <span class="badge bg-warning">Mặc định</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="text-end">
                                        <a href="{{ route('profile.addresses') }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit me-1"></i>Quản lý địa chỉ
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Form nhập địa chỉ mới -->
                            <div id="custom_address" style="display: {{ old('address_option') === 'custom' || $userAddresses->count() === 0 ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label for="shipping_address" class="form-label">Địa chỉ giao hàng *</label>
                                    <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                        id="shipping_address" name="shipping_address" rows="3" required>{{ old('shipping_address') }}</textarea>
                                    @error('shipping_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Số điện thoại *</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                        id="phone" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Ghi chú</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phương thức thanh toán *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                <label class="form-check-label" for="cod">
                                    Thanh toán khi nhận hàng (COD)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="momo" value="momo">
                                <label class="form-check-label" for="momo">
                                    Thanh toán qua MoMo
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Đặt hàng</button>
                        <a href="{{ route('cart.index') }}" class="btn btn-secondary">Quay lại giỏ hàng</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Tóm tắt đơn hàng</h5>
                </div>
                <div class="card-body">
                                         @foreach($cart->items as $item)
                     <div class="d-flex justify-content-between mb-2">
                         <div>
                             <h6 class="mb-0">{{ $item->product->name }}</h6>
                             <small class="text-muted">Số lượng: {{ $item->quantity }}</small>
                         </div>
                         <div class="text-end">
                             <strong>{{ number_format($item->product->price * $item->quantity) }} VNĐ</strong>
                         </div>
                     </div>
                     @endforeach
                     <hr>
                     @php
                        $subtotal = $cart->items->sum(function($item) { return $item->quantity * $item->product->price; });
                        $applied = session('applied_coupon');
                        $discount = $applied['discount'] ?? 0;
                        $grand = max(0, $subtotal - $discount);
                     @endphp
                     <div class="d-flex justify-content-between"><span>Tạm tính:</span><span>{{ number_format($subtotal) }} VNĐ</span></div>
                     @if($discount > 0)
                        <div class="d-flex justify-content-between text-success"><span>Giảm ({{ $applied['code'] ?? '' }}):</span><span>-{{ number_format($discount) }} VNĐ</span></div>
                     @endif
                     <div class="d-flex justify-content-between mt-2">
                         <h5>Tổng cộng:</h5>
                         <h5 class="text-primary">{{ number_format($grand) }} VNĐ</h5>
                     </div>
                     <div class="mt-3">
                        <h6>Mã giảm giá</h6>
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
                                <form action="{{ route('coupon.remove') }}" method="POST" class="ms-3">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Gỡ mã</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('coupon.apply') }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="code" class="form-control" placeholder="Nhập mã giảm giá">
                                <button class="btn btn-outline-primary">Áp dụng</button>
                            </form>
                        @endif
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const useDefaultRadio = document.getElementById('use_default');
    const useCustomRadio = document.getElementById('use_custom');
    const savedAddressesDiv = document.getElementById('saved_addresses');
    const customAddressDiv = document.getElementById('custom_address');
    const shippingAddressTextarea = document.getElementById('shipping_address');
    const phoneInput = document.getElementById('phone');

    // Xử lý chuyển đổi giữa địa chỉ đã lưu và địa chỉ mới
    function toggleAddressOptions() {
        if (useDefaultRadio.checked) {
            savedAddressesDiv.style.display = 'block';
            customAddressDiv.style.display = 'none';
            // Bỏ required cho các field nhập tay
            if (shippingAddressTextarea) shippingAddressTextarea.removeAttribute('required');
            if (phoneInput) phoneInput.removeAttribute('required');
        } else if (useCustomRadio.checked) {
            savedAddressesDiv.style.display = 'none';
            customAddressDiv.style.display = 'block';
            // Thêm required cho các field nhập tay
            if (shippingAddressTextarea) shippingAddressTextarea.setAttribute('required', 'required');
            if (phoneInput) phoneInput.setAttribute('required', 'required');
        }
    }

    if (useDefaultRadio) {
        useDefaultRadio.addEventListener('change', toggleAddressOptions);
    }
    if (useCustomRadio) {
        useCustomRadio.addEventListener('change', toggleAddressOptions);
    }

    // Xử lý khi chọn địa chỉ đã lưu
    const addressRadios = document.querySelectorAll('input[name="selected_address"]');
    addressRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                // Lấy thông tin địa chỉ từ data attributes hoặc từ DOM
                const addressCard = this.closest('.card-body');
                const name = addressCard.querySelector('h6').textContent;
                const phone = addressCard.querySelector('p.text-muted').textContent;
                const address = addressCard.querySelector('p:not(.text-muted)').textContent;
                
                // Cập nhật form ẩn để submit
                updateHiddenFields(name, phone, address);
            }
        });
    });

    // Khởi tạo với địa chỉ mặc định nếu có
    const defaultAddressRadio = document.querySelector('input[name="selected_address"]:checked');
    if (defaultAddressRadio) {
        defaultAddressRadio.dispatchEvent(new Event('change'));
    }

    function updateHiddenFields(name, phone, address) {
        // Tạo hoặc cập nhật các hidden fields
        let nameField = document.getElementById('selected_name');
        let phoneField = document.getElementById('selected_phone');
        let addressField = document.getElementById('selected_address_text');

        if (!nameField) {
            nameField = document.createElement('input');
            nameField.type = 'hidden';
            nameField.name = 'selected_name';
            nameField.id = 'selected_name';
            document.querySelector('form').appendChild(nameField);
        }

        if (!phoneField) {
            phoneField = document.createElement('input');
            phoneField.type = 'hidden';
            phoneField.name = 'selected_phone';
            phoneField.id = 'selected_phone';
            document.querySelector('form').appendChild(phoneField);
        }

        if (!addressField) {
            addressField = document.createElement('input');
            addressField.type = 'hidden';
            addressField.name = 'selected_address_text';
            addressField.id = 'selected_address_text';
            document.querySelector('form').appendChild(addressField);
        }

        nameField.value = name;
        phoneField.value = phone;
        addressField.value = address;
    }
});
</script>
@endsection
