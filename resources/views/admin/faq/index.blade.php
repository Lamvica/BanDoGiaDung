@extends('admin.layouts.app')

@section('title', 'Quản lý FAQ')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Quản lý Câu hỏi thường gặp (FAQ)</h3>
                    <a href="{{ route('admin.faq.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm FAQ mới
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Câu hỏi</th>
                                    <th>Câu trả lời</th>
                                    <th>Trạng thái</th>
                                    <th>Thứ tự</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($faqs as $faq)
                                    <tr>
                                        <td>{{ $faq->faq_id }}</td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $faq->cau_hoi }}">
                                                {{ $faq->cau_hoi }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 300px;" title="{{ $faq->cau_tra_loi }}">
                                                {{ $faq->cau_tra_loi }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($faq->is_active)
                                                <span class="badge bg-success">Hoạt động</span>
                                            @else
                                                <span class="badge bg-secondary">Tắt</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $faq->sort_order }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.faq.edit', $faq->faq_id) }}" 
                                                   class="btn btn-outline-primary" title="Chỉnh sửa">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.faq.toggle', $faq->faq_id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-{{ $faq->is_active ? 'warning' : 'success' }}" 
                                                            title="{{ $faq->is_active ? 'Tắt' : 'Bật' }}">
                                                        <i class="fas fa-{{ $faq->is_active ? 'eye-slash' : 'eye' }}"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.faq.destroy', $faq->faq_id) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Bạn có chắc muốn xóa FAQ này?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-question-circle fa-3x mb-3"></i>
                                            <br>Chưa có FAQ nào
                                            <br><a href="{{ route('admin.faq.create') }}" class="btn btn-primary mt-2">
                                                <i class="fas fa-plus"></i> Thêm FAQ đầu tiên
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($faqs->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $faqs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
