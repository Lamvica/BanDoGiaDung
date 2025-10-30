@extends('admin.layouts.app')

@section('title', 'Quản lý Chat')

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
                            <h4 class="mb-0">Quản lý Tin nhắn</h4>
                        </div>
                        <button class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3);" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-2"></i> Làm mới
                        </button>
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
                    <form method="GET" action="{{ route('admin.chat.index') }}" id="filterForm">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Từ ngày</label>
                                <input type="date" name="date_from" id="date_from" value="{{ $dateFrom ?? '' }}" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Đến ngày</label>
                                <input type="date" name="date_to" id="date_to" value="{{ $dateTo ?? '' }}" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Trạng thái</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="unread" {{ ($status ?? '') === 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                                    <option value="read" {{ ($status ?? '') === 'read' ? 'selected' : '' }}>Đã đọc</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button class="btn btn-sm" type="submit" style="background: #667eea; color: white; border: none;">
                                    <i class="fas fa-search me-1"></i> Lọc
                                </button>
                                <a href="{{ route('admin.chat.index') }}" class="btn btn-sm" style="background: white; color: #6c757d; border: 1px solid #dee2e6;">
                                    <i class="fas fa-times me-1"></i> Xóa lọc
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nội dung chính -->
            <div class="card mt-3" style="border: 1px solid #dee2e6;">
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

                    <div class="row mb-3">
                        <div class="col-md-12 text-end">
                            <span class="text-muted">Tổng: {{ $chats->count() }} tin nhắn</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Khách hàng</th>
                                    <th>Nội dung</th>
                                    <th>Trạng thái</th>
                                    <th>Thời gian</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($chats as $chat)
                                    <tr class="{{ !$chat->is_read ? 'table-warning' : '' }}">
                                        <td>{{ $chat->chat_id }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $chat->user_name ?: 'Khách' }}</strong>
                                                @if($chat->user_email)
                                                    <br><small class="text-muted">{{ $chat->user_email }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 300px;" title="{{ $chat->noi_dung }}">
                                                {{ $chat->noi_dung }}
                                            </div>
                                            @if($chat->tra_loi_admin)
                                                <br><small class="text-success">
                                                    <i class="fas fa-reply"></i> Đã trả lời
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$chat->is_read)
                                                <span class="badge bg-warning">Chưa đọc</span>
                                            @else
                                                <span class="badge bg-success">Đã đọc</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $chat->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.chat.show', $chat->chat_id) }}" 
                                                   class="btn btn-outline-primary" title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                {{-- Bỏ nút đánh dấu đã đọc theo yêu cầu --}}
                                                <form action="{{ route('admin.chat.destroy', $chat->chat_id) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Bạn có chắc muốn xóa tin nhắn này?')">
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
                                            <i class="fas fa-comments fa-3x mb-3"></i>
                                            <br>Chưa có tin nhắn nào
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($chats->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $chats->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mark as read buttons
    document.querySelectorAll('.mark-read-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const chatId = this.dataset.id;
            markAsRead(chatId);
        });
    });

    // Date validation
    const dateFromInput = document.getElementById('date_from');
    const dateToInput = document.getElementById('date_to');
    const filterForm = document.getElementById('filterForm');

    function updateDateConstraints() {
        const dateFrom = dateFromInput.value;
        const dateTo = dateToInput.value;
        
        if (dateFrom) {
            // Set minimum date for "to" field to be the "from" date
            dateToInput.min = dateFrom;
            
            // If current "to" date is before "from" date, clear it
            if (dateTo && new Date(dateTo) < new Date(dateFrom)) {
                dateToInput.value = '';
            }
        } else {
            // Remove min constraint if no "from" date
            dateToInput.min = '';
        }
        
        if (dateTo) {
            // Set maximum date for "from" field to be the "to" date
            dateFromInput.max = dateTo;
            
            // If current "from" date is after "to" date, clear it
            if (dateFrom && new Date(dateFrom) > new Date(dateTo)) {
                dateFromInput.value = '';
            }
        } else {
            // Remove max constraint if no "to" date
            dateFromInput.max = '';
        }
    }

    // Update constraints when dates change
    dateFromInput.addEventListener('change', updateDateConstraints);
    dateToInput.addEventListener('change', updateDateConstraints);

    // Initial constraint update
    updateDateConstraints();

});

function markAsRead(chatId) {
    fetch(`/admin/chat/${chatId}/mark-read`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error marking as read:', error));
}
</script>
@endsection
