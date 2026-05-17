@extends('demo-books')

@section('title', 'Liên hệ - The Library')

@section('content')
    <style>
        /* CSS dành riêng cho trang Liên hệ bổ trợ cho bộ core UI */
        .contact-hero {
            background: #000;
            color: #fff;
            padding: 160px 0 100px;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            position: relative;
            overflow: hidden;
        }
        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=2000') center/cover;
            opacity: 0.3;
            filter: grayscale(100%) contrast(1.2);
        }
        .contact-hero-content {
            position: relative;
            z-index: 2;
        }
        .contact-hero-title {
            font-size: clamp(3rem, 5vw, 4.5rem);
            font-weight: 400;
            letter-spacing: -1px;
            margin-bottom: 1rem;
        }
        .contact-hero-title span {
            font-style: italic;
            color: var(--accent-gold);
        }
        
        .contact-box {
            background: #fff;
            border-radius: 24px;
            box-shadow: var(--shadow-card-hover);
            overflow: hidden;
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }
        
        .contact-info-panel {
            background: var(--primary-dark);
            color: #fff;
            padding: 50px 40px;
            height: 100%;
        }
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
        }
        .info-icon {
            width: 44px; height: 44px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--accent-gold);
            font-size: 1.2rem;
            margin-right: 20px;
            flex-shrink: 0;
        }
        .info-text h5 {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        .info-text p {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 300;
            margin-bottom: 0;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .contact-form-panel {
            padding: 50px;
        }
        .premium-input {
            border: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 0;
            padding: 12px 0;
            background: transparent;
            font-weight: 500;
            color: var(--primary-dark);
            transition: all 0.4s var(--easing-premium);
        }
.premium-input:focus {
            outline: none;
            box-shadow: none;
            border-bottom-color: var(--primary-dark);
        }
        .premium-input::placeholder {
            color: var(--text-muted);
            font-weight: 300;
        }
        .premium-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        
        .btn-submit-premium {
            background: var(--primary-dark);
            color: #fff;
            border: none;
            padding: 16px 40px;
            border-radius: 100px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.4s var(--easing-premium);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-submit-premium:hover {
            background: var(--accent-gold);
            transform: translateY(-3px);
            color: #fff;
        }

        .alert-premium {
            border: none;
            border-radius: 12px;
            padding: 16px 20px;
            font-weight: 500;
        }
        .alert-premium.alert-success { background: #ecfdf5; color: #065f46; }
        .alert-premium.alert-danger { background: #fef2f2; color: #991b1b; }
    </style>

    <div class="contact-hero text-center">
        <div class="container contact-hero-content reveal-element">
            <h1 class="contact-hero-title font-serif">Kết nối với <span>chúng tôi</span>.</h1>
            <p class="lead opacity-75 fw-light mx-auto" style="max-width: 600px;">Mọi câu hỏi, góp ý hay yêu cầu hỗ trợ của bạn đều là tài sản quý giá giúp The Library hoàn thiện hơn mỗi ngày.</p>
        </div>
    </div>

    <div class="container pb-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-box reveal-element" style="animation-delay: 0.2s;">
                    <div class="row g-0">
                        
                        <div class="col-md-5">
                            <div class="contact-info-panel">
                                <h3 class="font-serif mb-4 pb-2" style="font-size: 2rem;">Thông tin<br>liên lạc</h3>
                                
                                <div class="info-item">
                                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div class="info-text">
                                        <h5>Địa chỉ trực tiếp</h5>
                                        <p>5 Lê Thị Nho, Phường Trung Mỹ Tây,<br>Quận 12, TP. Hồ Chí Minh</p>
                                    </div>
                                </div>
<div class="info-item">
                                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                                    <div class="info-text">
                                        <h5>Đường dây nóng</h5>
                                        <p>0902 489 261</p>
                                    </div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                                    <div class="info-text">
                                        <h5>Hộp thư điện tử</h5>
                                        <p>nhasachtb102@gmail.com</p>
                                    </div>
                                </div>
                                
                                <div class="info-item mb-0">
                                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                                    <div class="info-text">
                                        <h5>Giờ mở cửa</h5>
                                        <p>Thứ 2 - Thứ 7<br>08:00 Sáng - 18:00 Chiều</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="contact-form-panel">
                                <h3 class="font-serif mb-2" style="font-size: 2rem; color: var(--primary-dark);">Gửi lời nhắn</h3>
                                <p class="text-muted mb-4 pb-2 fw-light">Chúng tôi sẽ phản hồi bạn trong thời gian sớm nhất qua email đã cung cấp.</p>

                                @if(session('success'))
                                    <div class="alert alert-premium alert-success mb-4 d-flex align-items-center">
                                        <i class="fas fa-check-circle me-2 fs-5"></i> {{ session('success') }}
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-premium alert-danger mb-4 d-flex align-items-center">
                                        <i class="fas fa-exclamation-circle me-2 fs-5"></i> {{ session('error') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('contact.send') }}">
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-md-12">
                                            <label class="premium-label">Họ và tên</label>
<input type="text" name="name" class="form-control premium-input" placeholder="Nhập tên của bạn" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="premium-label">Địa chỉ Email</label>
                                            <input type="email" name="email" class="form-control premium-input" placeholder="Ví dụ: hello@thelibrary.com" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="premium-label">Nội dung thông điệp</label>
                                            <textarea name="message" rows="4" class="form-control premium-input" placeholder="Bạn muốn chia sẻ điều gì với chúng tôi?" required style="resize: none;"></textarea>
                                        </div>
                                        <div class="col-12 mt-5 text-end">
                                            <button type="submit" class="btn-submit-premium">
                                                Gửi thông điệp <i class="fas fa-paper-plane ms-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
