@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header với gradient -->
            <div class="card mb-3" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px 8px 0 0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-star me-2"></i>
                            <h4 class="mb-0">Mã giảm giá</h4>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.coupons.create') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3);">Tạo mã</a>
                            <a href="{{ route('admin.coupons.quick.free_shipping') }}" class="btn" style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3);">Tạo mã Free Ship nhanh</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bộ lọc -->
            <div class="card" style="border: 1px solid #dee2e6;">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-filter me-2"></i>
                        <h6 class="mb-0">Bộ lọc</h6>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Lọc theo loại</label>
                            <select name="type" class="form-select form-select-sm">
                                <option value="">Tất cả</option>
                                <option value="percent" {{ request('type')==='percent'?'selected':'' }}>Theo %</option>
                                <option value="fixed" {{ request('type')==='fixed'?'selected':'' }}>Số tiền cố định</option>
                                <option value="free_shipping" {{ request('type')==='free_shipping'?'selected':'' }}>Miễn phí vận chuyển</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Lọc theo trạng thái</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Tất cả</option>
                                <option value="active" {{ request('status')==='active'?'selected':'' }}>Đang hoạt động</option>
                                <option value="expired" {{ request('status')==='expired'?'selected':'' }}>Hết hạn</option>
                                <option value="out_of_uses" {{ request('status')==='out_of_uses'?'selected':'' }}>Hết lượt</option>
                                <option value="not_started" {{ request('status')==='not_started'?'selected':'' }}>Chưa bắt đầu</option>
                                <option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Tắt</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-sm me-2" style="background: #667eea; color: white; border: none;">
                                <i class="fas fa-search me-1"></i>Lọc
                            </button>
                            <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm" style="background: white; color: #6c757d; border: 1px solid #dee2e6;">
                                <i class="fas fa-times me-1"></i>Xóa lọc
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nội dung chính -->
            <div class="card mt-3" style="border: 1px solid #dee2e6;">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12 text-end">
                            <span class="text-muted">Tổng: {{ $coupons->count() }} mã giảm giá</span>
                        </div>
                    </div>
            <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Loại</th>
                        <th>Mô tả</th>
                        <th>Giá trị</th>
                        <th>Hiệu lực</th>
                        <th style="width: 10%; white-space: nowrap;">Lượt dùng</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $c)
                    <tr>
                        <td>{{ $c->code }}</td>
                        <td>{{ $c->type }}</td>
                        <td>{{ $c->description }}</td>
                        <td>{{ $c->type === 'percent' ? ($c->value.'%') : ($c->type==='fixed' ? number_format($c->value).' VNĐ' : 'Miễn phí vận chuyển') }}</td>
                        <td>{{ optional($c->starts_at)->format('d/m/Y') }} - {{ optional($c->ends_at)->format('d/m/Y') }}</td>
                        <td>{{ $c->times_used }}{{ $c->max_uses ? ' / '.$c->max_uses : '' }}</td>
                        <td>
                            @if($c->auto_status === 'active')
                                <span class="badge bg-success">Đang hoạt động</span>
                            @elseif($c->auto_status === 'expired')
                                <span class="badge bg-danger">Hết hạn</span>
                            @elseif($c->auto_status === 'out_of_uses')
                                <span class="badge bg-warning">Hết lượt</span>
                            @elseif($c->auto_status === 'not_started')
                                <span class="badge bg-info">Chưa bắt đầu</span>
                            @else
                                <span class="badge bg-secondary">Tắt</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.coupons.show', $c) }}" class="btn btn-sm btn-outline-info" title="Xem">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.coupons.edit', $c) }}" class="btn btn-sm btn-outline-primary" title="Sửa">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.coupons.toggle', $c) }}" method="POST" class="d-inline" title="Bật/Tắt">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" class="d-inline" title="Xóa">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa mã này?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            <div class="mt-3">{{ $coupons->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


