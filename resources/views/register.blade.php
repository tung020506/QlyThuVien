<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng ký tài khoản - Hệ thống Nhà sách</title>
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
            /* Đã bỏ flex và height ở body */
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
            min-height: 650px; /* Cao hơn trang login một chút vì form đăng ký nhiều ô hơn */
        }

        /* ===== CỘT TRÁI: HÌNH ẢNH ===== */
        .login-image {
            flex: 1;
            /* Đổi sang một bức ảnh không gian thư viện tri thức */
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1000&auto=format&fit=crop');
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

        /* ===== CỘT PHẢI: FORM ĐĂNG KÝ ===== */
        .login-form-side {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto; /* Thêm scroll nếu màn hình quá thấp */
        }

        .header-form {
            margin-bottom: 25px;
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

        /* Khối hiển thị thông báo */
        .alert-container {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #f87171;
        }
        .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }
        .alert-error li {
            margin-bottom: 4px;
        }
        .alert-error li:last-child {
            margin-bottom: 0;
        }

        /* Input */
        .input-row {
            display: flex;
            gap: 15px;
            margin-bottom: 18px;
        }

        .input-group {
            margin-bottom: 18px;
            flex: 1;
        }

        .input-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #d1d5db;
            border-radius: 12px;
            font-size: 0.95rem;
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

        /* Nút đăng ký */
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
            margin-top: 25px;
            text-align: center;
            font-size: 0.95rem;
            color: #6b7280;
        }

        .form-footer a.login-link {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }
        .form-footer a.login-link:hover { text-decoration: underline; }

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

        /* Responsive cho điện thoại */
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
            .alert-container { padding: 12px; margin-bottom: 15px; font-size: 0.9rem; }
            .input-group input { padding: 12px 14px; font-size: 16px; }
            .btn-login { padding: 14px; font-size: 0.95rem; }
            .form-footer { margin-top: 20px; font-size: 0.9rem; }
        }
        
        @media (max-width: 480px) {
            .login-wrapper { padding: 12px; }
            .login-form-side { padding: 25px 18px; }
            .header-form h2 { font-size: 1.3rem; }
            .header-form p { font-size: 0.85rem; }
            .alert-container { padding: 12px; font-size: 0.85rem; margin-bottom: 12px; }
            .alert-error ul { padding-left: 18px; }
            .alert-error li { margin-bottom: 2px; font-size: 0.8rem; }
            .input-group { margin-bottom: 12px; }
            .input-group label { font-size: 0.8rem; margin-bottom: 5px; }
            .input-group input { padding: 11px 12px; }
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
                <h3>Tham gia cùng chúng tôi.</h3>
                <p>Mở ra cánh cửa tri thức vô tận và trở thành một phần của cộng đồng yêu sách lớn nhất.</p>
            </div>
        </div>

        <div class="login-form-side">
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                
                <div class="header-form">
                    <h2>Tạo tài khoản</h2>
                    <p>Điền thông tin để bắt đầu hành trình của bạn</p>
                </div>

                {{-- Thông báo thành công --}}
                @if(session('success'))
                    <div class="alert-container alert-success">
                        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    </div>
                @endif

                {{-- Thông báo lỗi --}}
                @if($errors->any())
                    <div class="alert-container alert-error">
                        <p style="margin-bottom: 8px; font-weight: 600;"><i class="fas fa-exclamation-circle mr-1"></i> Vui lòng kiểm tra lại:</p>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="input-group">
                    <label for="name">Họ và tên</label>
                    <input type="text" id="name" name="name" placeholder="Ví dụ: Nguyễn Văn A" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="input-group">
                    <label for="email">Địa chỉ Email</label>
                    <input type="email" id="email" name="email" placeholder="example@email.com" value="{{ old('email') }}" required>
                </div>

                <div class="input-group">
                    <label for="password">Mật khẩu</label>
                    <input type="password" id="password" name="password" placeholder="Tối thiểu 8 ký tự" required>
                </div>

                <div class="input-group">
                    <label for="password_confirmation">Xác nhận mật khẩu</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
                </div>

                <button type="submit" class="btn-login">Đăng ký thành viên</button>
                
                <div class="form-footer">
                    Đã là thành viên? <a href="{{ route('login') }}" class="login-link">Đăng nhập tại đây</a>
                    <br>
                    <a href="{{ route('home') }}" class="back-home"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>