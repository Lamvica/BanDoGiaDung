# Cấu hình Session để ngăn tự động đăng nhập

## Vấn đề
Khi restart server, ứng dụng vẫn tự động đăng nhập vào tài khoản trước đó do session được lưu trữ persistent.

## Giải pháp đã áp dụng

### 1. Thay đổi Session Driver
- Đã thay đổi từ `file` sang `cookie` driver
- Session sẽ được lưu trữ trong cookie thay vì file
- Cookie sẽ hết hạn khi đóng browser

### 2. Cấu hình Session
```php
// config/session.php
'driver' => env('SESSION_DRIVER', 'cookie'),
'lifetime' => env('SESSION_LIFETIME', 120),
'expire_on_close' => true,
```

### 3. Middleware ClearInvalidSession
- Tạo middleware để clear session không hợp lệ
- Kiểm tra user có tồn tại trong database không
- Nếu không tồn tại, sẽ logout và clear session

### 4. Command Clear Sessions
- Tạo command `php artisan session:clear` để xóa tất cả session files
- Có thể chạy khi cần clear session

## Cách sử dụng

### Để clear tất cả session:
```bash
php artisan session:clear
```

### Để đảm bảo session không persistent:
1. Đảm bảo `SESSION_DRIVER=cookie` trong file .env
2. Đảm bảo `expire_on_close=true` trong config/session.php
3. Restart server và test

## Kết quả
- Session sẽ hết hạn khi đóng browser
- Không còn tự động đăng nhập khi restart server
- Trang chủ sẽ hiển thị trang index bán hàng cho user chưa đăng nhập
