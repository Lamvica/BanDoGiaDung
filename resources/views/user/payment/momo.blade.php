<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán MoMo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .payment-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: flex;
            min-height: 600px;
        }

        .order-info {
            flex: 1;
            padding: 40px;
            background: #f8f9fa;
            border-right: 1px solid #e9ecef;
        }

        .card-info {
            flex: 1;
            padding: 40px;
            background: white;
            position: relative;
        }

        .card-info::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 100%);
            border-radius: 0 0 0 100%;
            opacity: 0.1;
        }

        .order-header {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
        }

        .info-item {
            margin-bottom: 20px;
        }

        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }

        .provider-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .momo-logo {
            width: 40px;
            height: 40px;
            background:rgb(219, 54, 181);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 7px;
            font-family: 'Arial', sans-serif;
            line-height: 0.8;
            text-align: center;
            padding: 3px;
            letter-spacing: 0.5px;
        }

        .expiry-timer {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 20px 0;
        }

        .timer-text {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .timer-display {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .timer-box {
            background: rgba(255,255,255,0.2);
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
        }

        .links {
            margin-top: 20px;
        }

        .link {
            display: block;
            margin-bottom: 10px;
            text-decoration: none;
            font-size: 14px;
        }

        .link.blue {
            color: #1976d2;
        }

        .link.red {
            color: #d32f2f;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .atm-icon {
            width: 30px;
            height: 30px;
            background: #4caf50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .card-header h2 {
            font-size: 18px;
            color: #333;
        }

        .card-visual {
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .card-visual::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .card-visual::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .card-number {
            font-size: 20px;
            letter-spacing: 2px;
            margin-bottom: 20px;
            font-family: 'Courier New', monospace;
        }

        .card-details {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .valid-thru {
            font-size: 12px;
            opacity: 0.8;
        }

        .cardholder-name {
            font-size: 16px;
            font-weight: bold;
        }

        .napas-logo {
            position: absolute;
            bottom: 15px;
            right: 20px;
            color: #4caf50;
            font-weight: bold;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .form-input[readonly] {
            background-color: #f5f5f5;
            color: #666;
        }

        .help-icon {
            display: inline-block;
            width: 16px;
            height: 16px;
            background: #666;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 16px;
            font-size: 12px;
            margin-left: 5px;
            cursor: help;
        }

        .payment-button {
            width: 100%;
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s;
        }

        .payment-button:hover {
            transform: translateY(-2px);
        }

        .lock-icon {
            font-size: 18px;
        }
        .test-info p {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .test-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 8px 12px;
            margin: 5px 0;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }

        .test-card.success {
            border-left: 4px solid #28a745;
        }

        .test-card.error {
            border-left: 4px solid #dc3545;
        }

        .test-card.warning {
            border-left: 4px solid #ffc107;
        }

        @media (max-width: 768px) {
            .payment-container {
                flex-direction: column;
            }
            
            .order-info, .card-info {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <!-- Thông tin đơn hàng -->
        <div class="order-info">
            <h1 class="order-header">Thông tin đơn hàng</h1>
            
            <div class="info-item">
                <div class="info-label">Nhà cung cấp</div>
                <div class="provider-info">
                    <div class="momo-logo">momo<br>momo</div>
                    <div class="info-value">MoMo</div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">Mã đơn hàng</div>
                <div class="info-value">{{ $orderId ?? '4924' }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Mô tả</div>
                <div class="info-value">Thanh toán qua MoMo</div>
            </div>

            <div class="info-item">
                <div class="info-label">Số tiền</div>
                <div class="info-value">{{ number_format($amount ?? 10000, 0, ',', '.') }}₫</div>
            </div>

            <div class="expiry-timer">
                <div class="timer-text">Đơn hàng sẽ hết hạn sau:</div>
                <div class="timer-display">
                    <div class="timer-box">
                        <span id="minutes">09</span> Phút
                    </div>
                    <div class="timer-box">
                        <span id="seconds">56</span> Giây
                    </div>
                </div>
            </div>

            <div class="links">
                <a href="#" class="link blue">Hướng dẫn thanh toán an toàn</a>
                <a href="{{ route('cart.index') }}" class="link red">Quay về</a>
            </div>
        </div>

        <!-- Thông tin thẻ -->
        <div class="card-info">
            <div class="card-header">
                <div class="atm-icon">💳</div>
                <h2>Nhập thông tin thẻ để thanh toán</h2>
            </div>
            <!-- Thẻ trực quan -->
            <div class="card-visual">
                <div class="card-number">•••• •••• •••• ••••</div>
                <div class="card-details">
                    <div>
                        <div class="valid-thru">VALID THRU</div>
                        <div>../..</div>
                    </div>
                    <div class="cardholder-name">TÊN CHỦ THẺ</div>
                </div>
                <div class="napas-logo">napas</div>
            </div>

            <!-- Hiển thị thông báo lỗi -->
            @if(session('error'))
                <div class="alert alert-danger">
                    <strong>❌ Lỗi thanh toán:</strong> {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <strong>✅ Thành công:</strong> {{ session('success') }}
                </div>
            @endif

            <!-- Form nhập thông tin -->
            <form action="{{ route('payment.momo.process') }}" method="POST">
                @csrf
                <input type="hidden" name="order_id" value="{{ $orderId ?? '4924' }}">
                <input type="hidden" name="amount" value="{{ $amount ?? 10000 }}">

                <!-- Không cần nhập thông tin thẻ. Nhấn Thanh Toán để chuyển sang MoMo -->

                <button type="submit" class="payment-button">
                    Thanh Toán
                </button>
            </form>
        </div>
    </div>

    <script>
        // Đếm ngược thời gian
        let minutes = 9;
        let seconds = 56;

        function updateTimer() {
            const minutesElement = document.getElementById('minutes');
            const secondsElement = document.getElementById('seconds');
            
            if (seconds > 0) {
                seconds--;
            } else if (minutes > 0) {
                minutes--;
                seconds = 59;
            } else {
                // Hết thời gian
                alert('Đơn hàng đã hết hạn!');
                window.location.href = '{{ route("cart.index") }}';
                return;
            }
            
            minutesElement.textContent = minutes.toString().padStart(2, '0');
            secondsElement.textContent = seconds.toString().padStart(2, '0');
        }

        // Cập nhật timer mỗi giây
        setInterval(updateTimer, 1000);

        // Cập nhật thẻ trực quan khi nhập
        document.querySelectorAll('input[name="card_number"], input[name="issue_date"], input[name="cardholder_name"]').forEach(input => {
            input.addEventListener('input', function() {
                if (this.name === 'card_number') {
                    let value = this.value.replace(/\s/g, '').replace(/(.{4})/g, '$1 ').trim();
                    if (value.length > 19) value = value.substring(0, 19);
                    document.querySelector('.card-number').textContent = value || '•••• •••• •••• ••••';
                } else if (this.name === 'issue_date') {
                    let value = this.value.replace(/\D/g, '');
                    if (value.length >= 2) {
                        value = value.substring(0, 2) + '/' + value.substring(2, 4);
                    }
                    document.querySelector('.card-details div:first-child div:last-child').textContent = value || '../..';
                } else if (this.name === 'cardholder_name') {
                    document.querySelector('.cardholder-name').textContent = this.value.toUpperCase() || 'TÊN CHỦ THẺ';
                }
            });
        });
    </script>
</body>
</html>
