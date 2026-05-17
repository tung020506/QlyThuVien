<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Xác nhận OTP - Hệ thống Nhà sách</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Nền xám nhạt đồng bộ toàn hệ thống */
            color: #111827;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            padding: 20px;
        }

        /* Thẻ Card chứa 2 cột chuẩn Apple Style */
        .login-card {
            display: flex;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            min-height: 600px;
        }

        /* ===== CỘT TRÁI: HÌNH ẢNH ===== */
        .login-image {
            flex: 1;
            /* Ảnh thư viện gỗ cổ điển siêu nghệ thuật */
            background-image: url('https://images.unsplash.com/photo-1524578271613-d550eacf6090?q=80&w=1000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.8));
        }

        .image-text {
            position: relative;
            z-index: 1;
            padding: 40px;
            color: #ffffff;
        }

        .image-text h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .image-text p {
            font-size: 1rem;
            color: #e5e7eb;
            line-height: 1.6;
        }

        /* ===== CỘT PHẢI: FORM OTP ===== */
        .login-form-side {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header-form {
            margin-bottom: 30px;
        }

        .header-form h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .header-form p {
            color: #6b7280;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Khối hiển thị thông báo lỗi */
        .alert-container {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        
        .alert-container i {
            margin-top: 3px;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #f87171;
        }

        /* Input */
        .input-group {
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #d1d5db;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            color: #111827;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .input-group input:focus {
            background: #ffffff;
            border-color: #111827;
            outline: none;
            box-shadow: 0 0 0 4px rgba(17, 24, 39, 0.1);
        }

        /* Tùy chỉnh riêng cho ô nhập OTP */
        .input-otp {
            text-align: center;
            letter-spacing: 0.6em; 
            font-size: 1.3rem !important;
            font-weight: 700;
            color: #111827;
        }

        .input-otp::placeholder {
            letter-spacing: 0.6em;
            color: #d1d5db;
            font-weight: 500;
        }

        /* Nút xác nhận khối đen */
        .btn-login {
            width: 100%;
            padding: 16px;
            background-color: #111827;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
            margin-top: 5px;
        }

        .btn-login:hover {
            background-color: #374151;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        /* Footer form */
        .form-footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.95rem;
            color: #6b7280;
        }

        .resend-link {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.2s;
        }
        .resend-link:hover { text-decoration: underline; }

        .back-login {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-login:hover { color: #111827; }

        /* Responsive cho điện thoại */
        @media (max-width: 768px) {
            .login-card { flex-direction: column; min-height: auto; }
            .login-image { display: none; }
            .login-form-side { padding: 40px 30px; }
            .header-form h2 { font-size: 1.75rem; }
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="login-image">
            <div class="image-overlay"></div>
            <div class="image-text">
                <h3>Xác minh tài khoản.</h3>
                <p>Một bước bảo mật nhỏ để đảm bảo an toàn tuyệt đối cho không gian sách của bạn.</p>
            </div>
        </div>

        <div class="login-form-side">
            <form method="POST" action="/verify-otp">
                @csrf
                
                <div class="header-form">
                    <h2>Nhập mã OTP</h2>
                    <p>Hệ thống đã gửi mã xác nhận 6 số đến email của bạn. Vui lòng kiểm tra hộp thư.</p>
                </div>

                {{-- Hiển thị lỗi từ Laravel (nếu có) --}}
                @if(session('error'))
                    <div class="alert-container alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <div class="input-group">
                    <label>Email xác nhận</label>
                    <input type="email" name="email" placeholder="Ví dụ: hello@bookstore.com" required style="margin-bottom: 20px;" value="{{ old('email', session('email') ?? '') }}">
                    @if(session('purpose'))
                        <input type="hidden" name="purpose" value="{{ session('purpose') }}">
                    @endif
                    
                    <label>Mã xác thực (OTP)</label>
                    <input type="text" name="otp" class="input-otp" placeholder="000000" maxlength="6" required autocomplete="off" autofocus>
                </div>

                <button type="submit" class="btn-login">Xác nhận</button>
                
                <div class="form-footer">
                    Chưa nhận được mã? <a href="#" class="resend-link">Gửi lại mã</a>
                    <br>
                    <a href="/login" class="back-login"><i class="fas fa-arrow-left"></i> Quay lại Đăng nhập</a>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>