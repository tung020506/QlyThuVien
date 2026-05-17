<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập - Hệ thống Nhà sách</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html {
            scroll-behavior: auto;
            scrollbar-gutter: stable;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #111827;
            /* Đã bỏ flex và height ở body để tránh lỗi layout khi chuyển trang */
            overflow-x: hidden;
        }

        /* ===== ĐƯA TÍNH NĂNG CĂN GIỮA VÀO WRAPPER ===== */
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh; /* Luôn chiếm tối thiểu 100% chiều cao màn hình */
            width: 100%;
            padding: 20px;
        }

        /* Thẻ Card chứa 2 cột */
        .login-card {
            width: 100%;
            max-width: 1000px; /* Đưa max-width từ wrapper xuống đây */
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
            background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=1000&auto=format&fit=crop');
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

        /* ===== CỘT PHẢI: FORM ĐĂNG NHẬP ===== */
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
        }

        /* Khối hiển thị lỗi */
        .error-container {
            background: #fef2f2;
            color: #dc2626;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            border: 1px solid #f87171;
        }
        .error-container p { margin-bottom: 4px; }
        .error-container p:last-child { margin-bottom: 0; }

        /* Input */
        .input-group {
            margin-bottom: 20px;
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

        /* Cụm Quên mật khẩu */
        .password-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }

        .forgot-link {
            font-size: 0.85rem;
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .forgot-link:hover { color: #111827; text-decoration: underline; }

        /* Nút đăng nhập */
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
            margin-top: 10px;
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

        .form-footer a.register-link {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }
        .form-footer a.register-link:hover { text-decoration: underline; }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-home:hover { color: #111827; }

        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper { padding: 15px; }
            .login-card { 
                flex-direction: column; 
                min-height: auto;
                border-radius: 16px;
            }
            .login-image { display: none; }
            .login-form-side { 
                padding: 35px 25px;
                flex: 1;
            }
            .header-form h2 { font-size: 1.5rem; margin-bottom: 6px; }
            .header-form p { font-size: 0.9rem; }
            .input-group input { padding: 12px 14px; font-size: 16px; }
            .btn-login { padding: 14px; font-size: 0.95rem; }
            .form-footer { margin-top: 20px; font-size: 0.9rem; }
        }
        
        @media (max-width: 480px) {
            .login-wrapper { padding: 12px; }
            .login-form-side { padding: 25px 18px; }
            .header-form h2 { font-size: 1.3rem; }
            .header-form p { font-size: 0.85rem; }
            .error-container { padding: 12px; font-size: 0.85rem; margin-bottom: 15px; }
            .input-group { margin-bottom: 15px; }
            .input-group label { font-size: 0.8rem; margin-bottom: 6px; }
            .input-group input { padding: 11px 12px; }
            .password-header { flex-direction: column; align-items: flex-start; }
            .forgot-link { margin-top: 4px; font-size: 0.8rem; }
            .btn-login { padding: 12px; font-size: 0.9rem; margin-top: 8px; }
            .form-footer { margin-top: 15px; font-size: 0.85rem; }
            .back-home { font-size: 0.8rem; margin-top: 12px; }
        }
    </style>
</head>

<body>

@include('partials.toast')

<div class="login-wrapper">
    <div class="login-card">
        
        <div class="login-image">
            <div class="image-overlay"></div>
            <div class="image-text">
                <h3>Thế giới tri thức.</h3>
                <p>Khám phá hàng ngàn tựa sách hấp dẫn và bắt đầu hành trình của bạn ngay hôm nay.</p>
            </div>
        </div>

        <div class="login-form-side">
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                
                <div class="header-form">
                    <h2>Chào mừng trở lại</h2>
                    <p>Vui lòng đăng nhập để tiếp tục</p>
                </div>

                @if ($errors->any())
                    <div class="error-container">
                        @foreach ($errors->all() as $error)
                            <p><i class="fas fa-exclamation-circle mr-1"></i> {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="input-group">
                    <label>Email của bạn</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Ví dụ: hello@bookstore.com" required autofocus>
                </div>

                <div class="input-group">
                    <div class="password-header">
                        <label>Mật khẩu</label>
                        <a href="{{ route('password.request') }}" class="forgot-link">Quên mật khẩu?</a>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Đăng nhập</button>
                
                <div class="form-footer">
                    Chưa có tài khoản? <a href="{{ route('register') }}" class="register-link">Đăng ký ngay</a>
                    <br>
                    <a href="{{ route('home') }}" class="back-home"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>