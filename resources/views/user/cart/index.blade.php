@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Giỏ hàng</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(count($items) === 0)
        <div class="text-center py-5">
            <p class="text-muted mb-3">Giỏ hàng của bạn đang trống</p>
            <a href="{{ route('user.products.index') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th class="text-end" style="width: 120px;">Giá</th>
                        <th class="text-center" style="width: 160px;">Số lượng</th>
                        <th class="text-end" style="width: 140px;">Thành tiền</th>
                        <th style="width: 80px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item['product']->image)
                                        <img src="{{ asset('images/'.$item['product']->image) }}" class="rounded me-3" style="width:64px;height:64px;object-fit:cover;" alt="{{ $item['product']->name }}">
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $item['product']->name }}</div>
                                        <small class="text-muted">Kho: {{ $item['product']->quantity }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end">{{ number_format($item['product']->price) }} VNĐ</td>
                            <td class="text-center">
                                <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="d-inline-flex justify-content-center align-items-center">
                                    @csrf
                                    <div class="input-group" style="max-width: 160px;">
                                        <button class="btn btn-outline-secondary" type="submit" onclick="this.closest('form').querySelector('input[name=quantity]').stepDown();">-</button>
                                        <input type="number" class="form-control text-center" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ $item['product']->quantity ?? 9999 }}" step="1">
                                        <button class="btn btn-outline-secondary" type="submit" onclick="this.closest('form').querySelector('input[name=quantity]').stepUp();">+</button>
                                    </div>
                                </form>
                            </td>
                            <td class="text-end">{{ number_format($item['subtotal']) }} VNĐ</td>
                            <td class="text-end">
                                <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm khỏi giỏ?');">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Tổng cộng:</th>
                        <th class="text-end">{{ number_format($total) }} VNĐ</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Làm trống giỏ hàng?');">
                @csrf
                <button class="btn btn-outline-secondary">Làm trống giỏ</button>
            </form>
            <a href="{{ route('payment.checkout') }}" class="btn btn-success">
                <i class="fas fa-credit-card me-2"></i>Thanh toán
            </a>
        </div>
    @endif
</div>
@endsection




