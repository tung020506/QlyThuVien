<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Thanh toán - The Library</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,4…00;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-dark: #0f172a;      
            --primary-light: #1e293b;
            --accent-gold: #f59e0b;       
            --accent-glow: #fbbf24;
            --bg-body: #f1f5f9;           
            --text-main: #334155;         
            --text-muted: #64748b;        
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        .font-serif { font-family: 'Lora', serif; }

        /* ----- MAIN CONTAINER ----- */
        .checkout-wrapper {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }

        /* ----- LEFT PANEL (FORM) ----- */
        .checkout-left {
            flex: 1 1 60%;
            padding: 50px 60px;
            background: #fff;
        }

        .brand-logo {
            font-size: 1.8rem; color: var(--primary-dark); font-weight: 800; 
            letter-spacing: 1px; text-decoration: none; display: inline-block;
            margin-bottom: 40px;
        }
        .brand-logo span { color: var(--accent-gold); }

        .section-title {
            font-size: 1.25rem; font-weight: 700; color: var(--primary-dark);
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }
        .section-title i { color: var(--accent-gold); }

        /* Inputs */
        .form-floating > .form-control {
            border: 2px solid #e2e8f0; border-radius: 14px;
            font-weight: 500; color: var(--primary-dark);
            transition: all 0.3s ease;
        }
        .form-floating > .form-control:focus {
            border-color: var(--accent-gold); box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }
        .form-floating > label { color: var(--text-muted); font-weight: 500; }

        /* Payment Cards */
        .payment-methods { display: grid; gap: 15px; }
        .payment-card {
border: 2px solid #e2e8f0; border-radius: 16px; padding: 20px;
            cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 20px;
        }
        .payment-card:hover { border-color: #cbd5e1; background: #f8fafc; }
        
        .payment-icon {
            width: 50px; height: 50px; border-radius: 12px; background: #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: var(--text-muted); transition: 0.3s;
        }
        
        .form-check-input:checked + .payment-card {
            border-color: var(--accent-gold); background: #fffbeb;
        }
        .form-check-input:checked + .payment-card .payment-icon {
            background: var(--accent-gold); color: #fff;
        }
        
        .payment-info h6 { margin: 0 0 5px 0; font-weight: 700; color: var(--primary-dark); }
        .payment-info p { margin: 0; font-size: 0.85rem; color: var(--text-muted); }

        /* QR Box */
        .qr-box {
            display: none; background: #fff; border: 2px dashed var(--accent-gold);
            border-radius: 16px; padding: 30px; margin-top: 20px; text-align: center;
            animation: slideDown 0.4s ease;
        }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .qr-box img { max-width: 180px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); margin-bottom: 15px; }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, var(--accent-gold), #f5830b);
            color: #fff; border: none; padding: 18px; border-radius: 14px;
            font-size: 1.1rem; font-weight: 700; width: 100%; margin-top: 30px;
            transition: all 0.3s; box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(245, 158, 11, 0.4); color: #fff; }


        /* ----- RIGHT PANEL (SUMMARY) ----- */
        .checkout-right {
            flex: 1 1 40%;
            background: linear-gradient(145deg, var(--primary-dark), var(--primary-light));
            padding: 50px 60px;
            color: #fff;
            position: relative;
        }
        .checkout-right::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.05; pointer-events: none;
        }

        .summary-title { font-family: 'Lora', serif; font-size: 1.8rem; margin-bottom: 30px; font-weight: 600; }

        .cart-items-wrapper {
            max-height: 350px; overflow-y: auto; padding-right: 10px; margin-bottom: 30px;
        }
        /* Tùy chỉnh thanh cuộn */
        .cart-items-wrapper::-webkit-scrollbar { width: 6px; }
.cart-items-wrapper::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); border-radius: 10px; }
        .cart-items-wrapper::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }

        .cart-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .item-details h6 { margin: 0 0 5px 0; font-weight: 600; font-size: 1rem; color: #fff; }
        .item-details span { color: var(--accent-gold); font-size: 0.85rem; font-weight: 500; background: rgba(245, 158, 11, 0.1); padding: 3px 8px; border-radius: 6px; }
        .item-price { font-weight: 700; font-size: 1.1rem; }

        .summary-totals {
            background: rgba(255,255,255,0.03); padding: 25px; border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.05); backdrop-filter: blur(10px);
        }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 15px; color: rgba(255,255,255,0.7); font-weight: 500; }
        .total-row.final {
            margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);
            color: #fff; font-size: 1.25rem; font-weight: 700; margin-bottom: 0; align-items: flex-end;
        }
        .final-price {
            font-family: 'Lora', serif; font-size: 2.2rem; color: var(--accent-glow); line-height: 1;
        }

        .secure-info {
            margin-top: 30px; text-align: center; color: rgba(255,255,255,0.5); font-size: 0.85rem;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        .auto-fill-hint {
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 10px 15px;
            border-radius: 4px;
            font-size: 0.9rem;
            color: #2e7d32;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .checkout-wrapper { margin: 20px; border-radius: 20px; }
            .checkout-left, .checkout-right { flex: 1 1 100%; padding: 40px 30px; }
            .checkout-right { order: -1; border-bottom-left-radius: 0; } /* Đẩy Summary lên trên ở mobile */
        }
    </style>
</head>

<body>

@include('partials.toast')

<div class="container">
    <div class="checkout-wrapper">
        
        <div class="checkout-left">
            <a href="/" class="brand-logo">THE<span>LIBRARY</span>.</a>
            
            <form action="{{ route('place.order') }}" method="POST" id="checkoutForm">
                @csrf

                @if(auth()->check() && auth()->user()->phone)
                    <div class="auto-fill-hint">
                        <i class="fas fa-info-circle"></i> Thông tin tài khoản của bạn đã được điền vào tự động
                    </div>
                @endif

                <div class="mb-5">
                    <h4 class="section-title"><i class="fas fa-map-marked-alt"></i> Thông tin giao hàng</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" id="nameInput" placeholder="Họ và tên" value="{{ auth()->check() ? auth()->user()->name : '' }}" required>
                                <label for="nameInput">Họ và tên người nhận</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" name="phone" class="form-control" id="phoneInput" placeholder="Số điện thoại" value="{{ auth()->check() ? auth()->user()->phone : '' }}" required>
                                <label for="phoneInput">Số điện thoại liên hệ</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control" id="emailInput" placeholder="Email" value="{{ auth()->check() ? auth()->user()->email : '' }}" required>
                                <label for="emailInput">Email địa chỉ</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="address" class="form-control" id="addressInput" placeholder="Địa chỉ" style="height: 100px" required>{{ auth()->check() ? auth()->user()->address : '' }}</textarea>
                                <label for="addressInput">Địa chỉ nhận hàng chi tiết</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="section-title"><i class="fas fa-wallet"></i> Thanh toán</h4>
                    <div class="payment-methods">
                        
                        <label class="w-100 mb-0">
                            <input class="form-check-input d-none" type="radio" name="payment_method" value="cod" checked onclick="toggleQR(false)">
                            <div class="payment-card">
                                <div class="payment-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                <div class="payment-info">
                                    <h6>Thanh toán khi nhận hàng</h6>
                                    <p>Thanh toán bằng tiền mặt khi sách được giao đến tận tay bạn.</p>
                                </div>
                            </div>
                        </label>

                        <label class="w-100 mb-0">
                            <input class="form-check-input d-none" type="radio" name="payment_method" value="qr" onclick="toggleQR(true)">
                            <div class="payment-card">
                                <div class="payment-icon"><i class="fas fa-qrcode"></i></div>
                                <div class="payment-info">
                                    <h6>Chuyển khoản Ngân hàng / Ví điện tử</h6>
                                    <p>Quét mã VietQR, Momo, ZaloPay tự động xác nhận.</p>
                                </div>
                            </div>
                        </label>

                    </div>

                    <div id="qrBox" class="qr-box">
                        <h6 class="fw-bold mb-3" style="color: var(--primary-dark);">Quét mã để thanh toán an toàn</h6>
                        <img src="https://img.vietqr.io/image/970407-1111111500-compact.png?amount={{ $total ?? 0 }}&addInfo=THANHTOAN" alt="Mã QR">
<p class="mb-0 text-muted small">Đơn hàng của bạn sẽ tự động chuyển sang trạng thái <strong>Đã thanh toán</strong> ngay khi giao dịch thành công.</p>
                    </div>
                </div>

                <button type="submit" class="btn-submit d-lg-none mt-4">
                    Xác nhận đặt hàng <i class="fas fa-check-circle ms-2"></i>
                </button>

            </form>
        </div>

        <div class="checkout-right">
            <h3 class="summary-title">Tóm tắt đơn hàng</h3>
            
            <div class="cart-items-wrapper">
                @forelse($cart as $item)
                    <div class="cart-item">
                        <div class="item-details">
                            <h6>{{ $item['name'] }}</h6>
                            <span>Số lượng: {{ $item['quantity'] }}</span>
                        </div>
                        <div class="item-price">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</div>
                    </div>
                @empty
                    <p class="text-center opacity-50 py-4">Giỏ hàng của bạn đang trống.</p>
                @endforelse
            </div>

            <div class="summary-totals">
                <div class="total-row">
                    <span>Tạm tính ({{ count($cart) }} sản phẩm)</span>
                    <span>{{ number_format($total ?? 0, 0, ',', '.') }}đ</span>
                </div>
                <div class="total-row">
                    <span>Phí vận chuyển</span>
                    <span style="color: #34d399;">Miễn phí</span>
                </div>
                <div class="total-row final">
                    <span>Tổng cộng</span>
                    <span class="final-price">{{ number_format($total ?? 0, 0, ',', '.') }}<small style="font-size: 1.2rem; margin-left: 2px;">đ</small></span>
                </div>
            </div>

            <button type="submit" form="checkoutForm" class="btn-submit d-none d-lg-block">
                Xác nhận đặt hàng <i class="fas fa-check-circle ms-2"></i>
            </button>

            <div class="secure-info">
                <i class="fas fa-shield-alt"></i> Thông tin thanh toán được mã hóa an toàn
            </div>
        </div>

    </div>
</div>

<script>
    // Logic bật tắt QR Box của bạn
    function toggleQR(show) {
        const qrBox = document.getElementById('qrBox');
        qrBox.style.display = show ? 'block' : 'none';
    }
</script>

</body>
</html>
