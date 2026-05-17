@extends('demo-books')

@section('title', 'Giới thiệu - The Library')

@section('content')
<style>
    /* Bảng màu và Định dạng chung */
    :root {
        --primary-dark: #0f172a; /* Xanh Navy đậm */
        --accent-yellow: #eab308; /* Vàng Mustard */
        --bg-light: #f8fafc; /* Nền xám nhạt */
    }

    /* 1. Hero Section */
    .hero-section-modern {
        background: linear-gradient(to bottom, rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.95)), 
                    url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        color: white;
        padding: 180px 0 120px;
        border-bottom: 5px solid var(--accent-yellow);
        margin-top: -80px; /* Bù trừ nếu navbar của bạn cao 80px để ảnh tràn lên trên */
    }

    /* 2. Thẻ Sứ mệnh & Tầm nhìn */
    .mission-card {
        background: white;
        border-radius: 12px;
        padding: 2.5rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
    }
    .mission-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    /* Icon Vòng tròn điểm nhấn */
    .icon-circle {
        width: 64px;
        height: 64px;
        background-color: rgba(234, 179, 8, 0.1);
        color: var(--accent-yellow);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }

    /* 3. CSS cho Stats & Vouchers (Mới) */
    .transition-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    }
    .letter-spacing-1 {
        letter-spacing: 1px;
    }

    /* 4. Card Liên hệ (Dark Mode) */
    .contact-card-modern {
        background-color: var(--primary-dark);
        color: white;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }
    .contact-card-modern::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: var(--accent-yellow);
        border-radius: 50%;
        opacity: 0.15;
    }
    .contact-list-modern li {
        display: flex;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .contact-list-modern li:last-child {
        border-bottom: none;
    }
    .contact-icon-box {
        width: 45px;
        height: 45px;
        background: rgba(234, 179, 8, 0.15);
        color: var(--accent-yellow);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 18px;
        font-size: 1.2rem;
    }
    .btn-warning-custom {
        background-color: var(--accent-yellow);
        color: var(--primary-dark);
        border: none;
        transition: all 0.3s ease;
    }
    .btn-warning-custom:hover {
        background-color: #facc15;
        transform: translateY(-2px);
    }
</style>

<div class="hero-section-modern text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3" style="letter-spacing: 2px;">VỀ CHÚNG TÔI</h1>
        <p class="lead opacity-75 mb-5">Hành trình tri thức bắt đầu tại The Library</p>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-semibold">
                Khám phá sách ngay
            </a>
        </div>
    </div>
</div>

<div class="container py-5" style="margin-top: -50px; position: relative; z-index: 10;">
    <div class="row g-4 justify-content-center">
        <div class="col-12 text-center mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h2 class="fw-bold mb-4" style="color: var(--primary-dark);">The Library — Nhà sách của mọi hành trình tri thức</h2>
                    <p class="text-muted fs-5 mx-auto" style="max-width: 800px;">
                        The Library ra đời với sứ mệnh kết nối độc giả với những tác phẩm giá trị — từ kinh điển văn học, sách chuyên môn sâu tới những đầu sách ứng dụng đời sống. Chúng tôi tin rằng kiến thức mở ra cơ hội, và một cuốn sách đúng thời điểm có thể thay đổi cả hành trình của một đời người.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mission-card shadow-sm">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle mb-0 me-3" style="width: 48px; height: 48px; font-size: 1.2rem;">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4 class="fw-bold mb-0">Sứ mệnh</h4>
                </div>
                <p class="text-muted">Lan tỏa văn hóa đọc, cung cấp nền tảng tìm kiếm và tiếp cận sách chất lượng cho mọi lứa tuổi trên toàn quốc một cách dễ dàng và tiện lợi nhất.</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mission-card shadow-sm">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle mb-0 me-3" style="width: 48px; height: 48px; font-size: 1.2rem;">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h4 class="fw-bold mb-0">Tầm nhìn</h4>
                </div>
                <p class="text-muted">Trở thành hệ sinh thái tri thức và điểm đến hàng đầu cho độc giả Việt Nam khi tìm kiếm cảm hứng, tài liệu học tập và sự phát triển bản thân.</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-5" style="background-color: var(--bg-light);">
    <div class="container">
        <h3 class="fw-bold text-center mb-5" style="color: var(--primary-dark);">Giá Trị Cốt Lõi</h3>
        <div class="row g-4 mt-2">
            <div class="col-md-4 text-center px-4">
                <div class="icon-circle">
                    <i class="fas fa-book-open"></i>
                </div>
                <h5 class="fw-bold">Kho sách phong phú</h5>
                <p class="text-muted small">Hàng ngàn tựa sách được tuyển chọn kỹ lưỡng, cập nhật liên tục đa thể loại và nhiều ngôn ngữ.</p>
            </div>
            <div class="col-md-4 text-center px-4">
                <div class="icon-circle">
                    <i class="fas fa-search"></i>
                </div>
                <h5 class="fw-bold">Tìm kiếm thông minh</h5>
                <p class="text-muted small">Giao diện thân thiện, bộ lọc chuẩn xác giúp bạn nhanh chóng tìm được cuốn sách "chân ái".</p>
            </div>
            <div class="col-md-4 text-center px-4">
                <div class="icon-circle">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h5 class="fw-bold">Dịch vụ tận tâm</h5>
                <p class="text-muted small">Giao hàng siêu tốc, đóng gói cẩn thận và hỗ trợ đổi trả linh hoạt vì trải nghiệm của bạn.</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5 mt-4 mb-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-7">
            <div class="pe-lg-4">
                <h3 class="fw-bold mb-3" style="color: var(--primary-dark);">Đồng hành cùng hàng ngàn độc giả</h3>
                <p class="text-muted mb-4">Hơn cả một nhà sách, The Library là một hệ sinh thái tri thức. Chúng tôi không ngừng mở rộng kho sách và mang đến những đặc quyền tốt nhất để hành trình đọc của bạn luôn trọn vẹn.</p>
                
                <div class="row g-3 mb-4 text-center text-md-start">
                    <div class="col-sm-6">
                        <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 transition-hover" style="border-bottom: 4px solid var(--accent-yellow) !important;">
                            <h2 class="display-6 fw-bold mb-1" style="color: var(--primary-dark);">15K+</h2>
                            <span class="text-muted small fw-semibold text-uppercase letter-spacing-1">Tựa sách đa dạng</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100 transition-hover" style="border-bottom: 4px solid var(--accent-yellow) !important;">
                            <h2 class="display-6 fw-bold mb-1" style="color: var(--primary-dark);">50K+</h2>
                            <span class="text-muted small fw-semibold text-uppercase letter-spacing-1">Độc giả thân thiết</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center p-3 rounded-4 shadow-sm" style="background-color: #fffaf0; border: 1px dashed var(--accent-yellow);">
                    <div class="fs-1 me-3 p-2" style="color: var(--accent-yellow);">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Đặc quyền dành riêng cho bạn</h6>
                        <p class="mb-0 small text-muted">Đăng ký thành viên ngay hôm nay để mở khóa kho <span class="fw-bold text-danger">Voucher ưu đãi</span> và nhận thông báo sách mới sớm nhất!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="contact-card-modern p-4 p-md-5 shadow-lg h-100 d-flex flex-column justify-content-center">
                <h3 class="fw-bold mb-4 text-white">Sẵn sàng hỗ trợ bạn</h3>
                <ul class="list-unstyled contact-list-modern mb-5">
                    <li>
                        <div class="contact-icon-box">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Email hỗ trợ</small>
                            <a href="mailto:nhasachtb102@gmail.com" class="text-decoration-none text-white fw-semibold fs-6">nhasachtb102@gmail.com</a>
                        </div>
                    </li>
                    <li>
                        <div class="contact-icon-box">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Hotline (Miễn phí)</small>
                            <a href="tel:0902489261" class="text-decoration-none text-warning fw-bold fs-5">0902 489 261</a>
                        </div>
                    </li>
                    <li>
                        <div class="contact-icon-box">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Khu vực giao hàng</small>
                            <span class="text-white fw-semibold">Trực tuyến toàn quốc</span>
                        </div>
                    </li>
                </ul>
                <div class="mt-auto pt-2 border-top border-secondary">
                    <a href="{{ route('home') }}" class="btn btn-warning-custom w-100 py-3 mt-3 rounded-pill fw-bold fs-5 shadow-sm">
                        Quay lại mua sắm <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection