<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display:flex; align-items:center; justify-content:center; background:#f8f9fa; }
        .card { max-width: 520px; width:100%; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card shadow-sm mx-auto">
        <div class="card-body p-4">
            <h4 class="card-title mb-2">Xác thực email</h4>
            <p class="text-muted mb-4">Vui lòng kiểm tra hộp thư để xác thực tài khoản trước khi tiếp tục.</p>

            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Gửi lại email xác thực</button>
                <a href="{{ route('home') }}" class="btn btn-link">Về trang chủ</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
