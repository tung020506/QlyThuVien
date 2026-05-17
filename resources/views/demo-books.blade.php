<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>The Library | Tinh hoa tri thức nhân loại</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-dark: #020617;      
            --primary-light: #1e293b; 
            --accent-gold: #b48e4b;       
            --bg-body: #fbfbfd;           
            --text-main: #1d1d1f;         
            --text-muted: #64748b; 
            --easing-premium: cubic-bezier(0.16, 1, 0.3, 1); 
            --shadow-glass: 0 8px 32px rgba(0, 0, 0, 0.08);
            --shadow-card: 0 10px 40px -10px rgba(0,0,0,0.06);
            --shadow-card-hover: 0 25px 50px -12px rgba(0,0,0,0.15);
        }
        
        /* ===== RESET BODY ===== */
        html, body {
            display: block !important;
            min-height: auto !important;
            align-items: unset !important;
            justify-content: unset !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        body {
            background-color: var(--bg-body);
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            padding-top: 0;
        }

        h1, h2, h3, .font-serif { font-family: 'Lora', serif; }
        ::selection { background: var(--primary-dark); color: white; }

        .reveal-element {
            opacity: 0; transform: translateY(40px);
            animation: revealUp 1.2s var(--easing-premium) forwards;
        }
        @keyframes revealUp { to { opacity: 1; transform: translateY(0); } }

        /* ---------------- NAVBAR - FLOATING CAPSULE ---------------- */
        .navbar-wrapper {
            position: fixed; top: 0; left: 0; right: 0; z-index: 10300;
            padding: 30px 20px; transition: all 0.6s var(--easing-premium);
            display: flex; justify-content: center;
        }
        .navbar-wrapper.scrolled { padding: 15px 20px; }
        
        .navbar-wrapper .container {
            width: 100%; max-width: 1200px; padding-left: 0; padding-right: 0;
        }
        
        .navbar {
            background: rgba(2, 6, 23, 0.85); 
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            padding: 0.7rem 2rem; transition: all 0.6s var(--easing-premium);
            width: 100%; border-radius: 100px;
            box-shadow: var(--shadow-glass);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .navbar-brand {
            font-family: 'Outfit', sans-serif; font-size: 1.3rem; color: #fff !important; 
            font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
        }
        .navbar-brand span { color: var(--accent-gold); }
        
        .nav-link {
            font-weight: 500; color: rgba(255,255,255,0.8) !important;
            margin: 0 16px; font-size: 0.95rem; transition: color 0.4s ease;
        }
        .nav-link:hover, .nav-link.active { color: #fff !important; }

        .btn-auth {
            border-radius: 100px; font-weight: 500; padding: 10px 24px; transition: all 0.4s;
            font-size: 0.95rem; white-space: nowrap;
        }
        .btn-login { background: transparent; color: white; border: 1px solid rgba(255,255,255,0.3); }
        .btn-login:hover { background: white; color: var(--primary-dark); }
        .btn-register { background: white; color: var(--primary-dark); border: none; }
        .btn-register:hover { background: var(--accent-gold); color: white; transform: scale(1.05); }

        /* ---------------- BỐ CỤC TRANG CHỦ MỚI ---------------- */
        .top-layout-wrapper { margin-top: 110px; }

        .main-carousel {
            border-radius: 28px; overflow: hidden; box-shadow: var(--shadow-card);
            height: 550px; position: relative; z-index: 1;
        }
        .main-carousel::after {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(2, 6, 23, 0.2), rgba(2, 6, 23, 0.6)); pointer-events: none;
            z-index: 2;
        }
        .main-carousel .carousel-inner, .main-carousel .carousel-item { height: 100%; }
        .main-carousel img { object-fit: cover; height: 100%; width: 100%; }
        .carousel-indicators { z-index: 5; margin-bottom: 2.5rem; }
        .carousel-indicators [data-bs-target] { width: 30px; height: 4px; border-radius: 4px; margin: 0 4px; border: none; }

        .hero-slogan-overlay {
            position: absolute; top: 45%; left: 50%; transform: translate(-50%, -50%);
            z-index: 10; text-align: center; width: 90%; color: white; pointer-events: none;
        }
        .hero-title {
            font-size: 3.8rem; font-weight: 700; letter-spacing: 1px;
            text-shadow: 0 10px 30px rgba(0,0,0,0.5); margin-bottom: 1rem; line-height: 1.2;
        }
        .hero-title span { color: var(--accent-gold); }
        .hero-subtitle {
            font-size: 1.25rem; font-weight: 300; opacity: 0.9;
            text-shadow: 0 4px 15px rgba(0,0,0,0.5); font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;
        }

        /* ---------------- SEARCH BAR & AUTOCOMPLETE ---------------- */
        .search-wrapper { position: relative; z-index: 9999; padding: 0; margin-top: -35px; }
        
        .search-container {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            padding: 10px 10px 10px 28px; border-radius: 100px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15), inset 0 0 0 1px rgba(0,0,0,0.05);
            max-width: 900px; margin: 0 auto; display: flex; align-items: center;
            transition: all 0.5s var(--easing-premium); position: relative; z-index: 9999;
        }
        .search-container:focus-within {
            background: #fff; transform: translateY(-4px); box-shadow: 0 30px 60px rgba(0,0,0,0.2);
            border-radius: 30px 30px 8px 8px;
        }
        .search-container input {
            border: none; background: transparent; padding: 18px 20px; font-size: 1.15rem;
            width: 100%; outline: none; color: var(--primary-dark); font-weight: 500;
        }
        .search-container input::placeholder { color: var(--text-muted); font-weight: 400; }
        .btn-search {
            background-color: var(--primary-dark); color: white; border-radius: 100px;
            padding: 18px 50px; border: none; font-weight: 600;
            transition: all 0.4s var(--easing-premium); white-space: nowrap; font-size: 1.05rem;
        }
        .btn-search:hover { background-color: var(--accent-gold); transform: scale(1.02); }

        .search-suggestions {
            position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #e5e5ea; border-top: none;
            border-radius: 0 0 28px 28px; max-height: 500px; overflow-y: auto; display: none; z-index: 99999; box-shadow: 0 30px 50px rgba(0,0,0,0.12);
            pointer-events: none;
        }
        .search-suggestions.show { 
            display: block; animation: slideDown 0.3s var(--easing-premium); pointer-events: auto;
        }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .suggestion-item { padding: 12px 24px; display: flex; align-items: center; gap: 16px; cursor: pointer; transition: all 0.2s; border-bottom: 1px solid #f5f5f7; text-decoration: none; color: inherit; }
        .suggestion-item:last-child { border-bottom: none; }
        .suggestion-item:hover { background: #f9f9fb; padding-left: 28px; }
        .suggestion-book-image { width: 50px; height: 70px; object-fit: cover; border-radius: 4px; background: #f5f5f7; display: flex; align-items: center; justify-content: center; min-width: 50px; }
        .suggestion-book-image.no-image { color: #d1d1d6; font-size: 1.5rem; }
        .suggestion-details { flex: 1; min-width: 0; }
        .suggestion-title { font-weight: 600; color: var(--primary-dark); font-size: 0.95rem; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .suggestion-author { font-size: 0.85rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .suggestion-meta { display: flex; align-items: center; gap: 8px; font-size: 0.8rem; }
        .suggestion-code { color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .suggestion-price { font-weight: 600; color: var(--accent-gold); min-width: 80px; text-align: right; }
        .suggestion-badge { font-size: 0.65rem; padding: 2px 8px; border-radius: 4px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .suggestion-badge.available { background: #dcfce7; color: #16a34a; }
        .suggestion-badge.unavailable { background: #fee2e2; color: #dc2626; }
        .no-suggestions { padding: 24px; text-align: center; color: var(--text-muted); font-size: 0.95rem; }

        /* ===== CATEGORY PILLS ===== */
        .category-pills-wrapper { margin-top: 50px; margin-bottom: 30px; position: relative; z-index: 10; }
        .category-pills {
            display: flex; gap: 16px; overflow-x: auto; padding: 10px 10px 25px 10px;
            scrollbar-width: none; -ms-overflow-style: none; scroll-behavior: smooth; -webkit-overflow-scrolling: touch; scroll-snap-type: x proximity;
        }
        .category-pills::-webkit-scrollbar { display: none; }
        .pill-item {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            white-space: nowrap; padding: 14px 32px; border-radius: 100px;
            background: #ffffff; border: 1px solid #e2e8f0; color: var(--text-muted);
            font-weight: 500; transition: all 0.4s var(--easing-premium); 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); text-decoration: none; font-size: 1rem;
            scroll-snap-align: start; min-width: max-content;
        }
        .pill-item i { color: var(--accent-gold); transition: transform 0.4s var(--easing-premium); font-size: 1.1em;}
        .pill-item:hover { border-color: #cbd5e1; color: var(--primary-dark); transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
        .pill-item:hover i { transform: scale(1.15) rotate(-8deg); }
        .pill-item.active {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-light) 100%); 
            color: white; border-color: transparent; box-shadow: 0 12px 24px rgba(2, 6, 23, 0.25); font-weight: 600;
        }
        .pill-item.active:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(2, 6, 23, 0.3); }

        /* ---------------- BOOK CARDS ---------------- */
        .section-title { font-size: 2.5rem; color: var(--primary-dark); font-weight: 400; letter-spacing: -1px; margin-bottom: 10px; }
        .book-card { border: none; border-radius: 0; background: transparent; display: flex; flex-direction: column; height: 100%; position: relative; cursor: pointer; }
        .book-cover-wrapper {
            position: relative; height: 320px; background: #f5f5f7; border-radius: 20px;
            display: flex; align-items: center; justify-content: center; padding: 40px; overflow: hidden; transition: all 0.6s var(--easing-premium);
        }
        .book-cover { max-height: 100%; max-width: 100%; object-fit: contain; box-shadow: 15px 20px 40px rgba(0,0,0,0.12); transition: all 0.8s var(--easing-premium); z-index: 1; transform-origin: bottom center; }
        .book-card:hover .book-cover-wrapper { background: #ebebeb; }
        .book-card:hover .book-cover { transform: scale(1.06) translateY(-5px); box-shadow: 20px 30px 50px rgba(0,0,0,0.18); }
        .badge-stock { top: 20px; left: 20px; z-index: 5; font-size: 0.65rem; font-weight: 700; padding: 8px 16px; border-radius: 100px; letter-spacing: 1.5px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); color: var(--primary-dark); border: 1px solid rgba(0,0,0,0.05); }
        .badge-stock.out-stock { color: #dc2626; }
        .card-body { padding: 24px 10px 10px; display: flex; flex-direction: column; flex-grow: 1; }
        .book-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .book-code { font-size: 0.75rem; color: var(--text-muted); font-weight: 500; letter-spacing: 1px; }
        .book-rating { color: var(--primary-dark); font-size: 0.75rem; display: flex; gap: 2px; }
        .card-title { font-family: 'Lora', serif; font-size: 1.35rem; color: var(--primary-dark); font-weight: 600; line-height: 1.3; height: 3.5rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; transition: color 0.4s; margin-bottom: 4px; }
        .book-card:hover .card-title { color: var(--accent-gold); }
        .author-name { color: var(--text-muted); font-size: 0.95rem; font-weight: 300; }
        .price-section { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 15px; }
        .price-tag { color: var(--primary-dark); font-size: 1.25rem; font-weight: 600; letter-spacing: -0.5px; }
        
        .success-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(2, 6, 23, 0.6); display: flex; justify-content: center; align-items: center; z-index: 10500; backdrop-filter: blur(8px); opacity: 1; transition: opacity 0.5s ease; }
        .success-box { background: white; width: 320px; padding: 40px 30px; border-radius: 28px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: zoomInBounce 0.5s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .success-icon { width: 70px; height: 70px; background: #dcfce7; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 0 0 10px rgba(220, 252, 231, 0.5); }
        .success-box h3 { color: var(--primary-dark); margin-bottom: 10px; font-weight: 700; font-family: 'Outfit', sans-serif; }
        .success-box p { color: var(--text-muted); font-size: 15px; margin-bottom: 25px; }
        .btn-close-box { background: var(--primary-dark); color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; cursor: pointer; transition: all 0.3s; width: 100%; }
        .btn-close-box:hover { background: var(--accent-gold); transform: translateY(-2px); }
        @keyframes zoomInBounce { 0% { transform: scale(0.8); opacity: 0; } 50% { transform: scale(1.05); opacity: 1; } 100% { transform: scale(1); opacity: 1; } }

        .pagination-custom { display: flex; gap: 8px; justify-content: center; margin-top: 15px; margin-bottom: 15px; }
        .pagination-custom a, .pagination-custom .current-page { width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: 500; font-size: 1rem; transition: all 0.4s var(--easing-premium); text-decoration: none; }
        .pagination-custom a { color: var(--text-muted); background: transparent; }
        .pagination-custom a:hover { background: #f1f5f9; color: var(--primary-dark); }
        .pagination-custom .current-page { background: var(--primary-dark); color: white; }

        .footer { background-color: var(--bg-body); border-top: 1px solid #e5e5ea; padding: 100px 0 50px; margin-top: 30px; }
        .footer-logo { color: var(--primary-dark); font-family: 'Outfit', sans-serif; font-size: 1.5rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 24px; text-transform: uppercase; }
        .footer-logo span { color: var(--accent-gold); }
        .footer-desc { color: var(--text-muted); line-height: 1.8; font-size: 1rem; max-width: 400px; font-weight: 300; }
        .footer-title { color: var(--primary-dark); font-weight: 600; font-size: 1rem; margin-bottom: 24px; letter-spacing: 0.5px; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 16px; }
        .footer-links a { color: var(--text-muted); text-decoration: none; transition: 0.3s; font-size: 0.95rem; font-weight: 300; }
        .footer-links a:hover { color: var(--primary-dark); }
        .social-links { display: flex; gap: 16px; margin-top: 32px; }
        .social-links a { color: var(--primary-dark); font-size: 1.2rem; transition: 0.4s var(--easing-premium); opacity: 0.7; }
        .social-links a:hover { opacity: 1; transform: translateY(-3px); }


        /* =========================================================================
           RESPONSIVE MOBILE / CÂN CHỈNH GIAO DIỆN & MENU HAMBURGER ĐÃ FIX
           ========================================================================= */
        @media (max-width: 991px) {
            .navbar-wrapper {
                padding: 15px 15px;
            }
            .navbar-wrapper.scrolled {
                padding: 10px 15px;
            }
            .navbar-wrapper .container {
                width: 100%; max-width: 100%; padding: 0;
            }
            .navbar {
                border-radius: 20px; 
                padding: 12px 20px;
                width: 100%;
            }
            .navbar-brand {
                font-size: 1.25rem;
                padding-left: 0;
                margin-right: 0;
            }
            .navbar-toggler {
                padding: 4px;
                margin-right: -5px; /* Ép nút sát lề phải để cân bằng với bên trái */
            }
            .navbar-collapse {
                background: rgba(2, 6, 23, 0.98); 
                margin-top: 15px;
                padding: 20px;
                border-radius: 16px;
                box-shadow: var(--shadow-card);
            }
            .nav-link {
                margin: 8px 0;
                text-align: center;
                color: rgba(255, 255, 255, 0.9) !important;
                font-size: 1.1rem;
            }
            .nav-link:hover { color: var(--accent-gold) !important; }
            .navbar-nav.gap-3 {
                flex-direction: row !important;
                justify-content: center;
                gap: 20px !important;
                margin-top: 15px;
            }
            .dropdown-menu-end { text-align: center; }
            .btn-auth {
                display: block; width: auto; text-align: center; margin: 0 auto 10px;
            }
        }

        @media (max-width: 768px) {
            .top-layout-wrapper { margin-top: 100px; }
            
            .main-carousel { height: 350px; border-radius: 16px; }
            .hero-title { font-size: 2.2rem; margin-bottom: 0.5rem; }
            .hero-subtitle { font-size: 1rem; }
            
            /* ĐÃ FIX: Chỉnh search-wrapper hết bị thò ra ngoài */
            .search-wrapper { margin-top: -25px; padding: 0; } 
            .search-container {
                flex-direction: column;
                border-radius: 20px;
                padding: 10px;
            }
            .search-container input { padding: 10px 15px; font-size: 1rem; text-align: center; }
            .search-container i { display: none; }
            .btn-search {
                width: 100%; margin-top: 5px; padding: 14px; border-radius: 16px;
            }
            
            .category-pills-wrapper { margin-top: 20px; margin-bottom: 10px; }
            .pill-item { padding: 10px 24px; font-size: 0.9rem; min-width: auto; gap: 6px; }
            
            .section-title { font-size: 1.8rem; text-align: center; }
            .d-none.d-md-flex { display: none !important; }
            
            .book-cover-wrapper { height: 180px; padding: 10px; border-radius: 12px; }
            .badge-stock { top: 8px; left: 8px; font-size: 0.55rem; padding: 4px 8px; }
            .card-body { padding: 12px 5px 5px; }
            .book-meta { margin-bottom: 4px; }
            .book-code { font-size: 0.65rem; }
            .book-rating i { font-size: 0.6rem; }
            .card-title { font-size: 1rem; height: 2.6rem; margin-bottom: 2px; }
            .author-name { font-size: 0.8rem; }
            .price-section { padding-top: 10px; }
            .price-tag { font-size: 1.05rem; }
            .price-tag small { font-size: 0.75rem !important; }
            
            .footer { margin-top: 60px; padding-top: 60px; }
            .footer-logo { font-size: 1.2rem; }
            .footer-title { margin-top: 20px; margin-bottom: 15px; }
            .footer-links li { margin-bottom: 10px; }
            .social-links { margin-top: 20px; }
        }
    </style>
</head>
<body>

@if(session('success'))
    <div class="success-overlay" id="successOverlay">
        <div class="success-box">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="width: 35px; height: 35px;">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h3>Thành công!</h3>
            <p>{{ session('success') }}</p>
            <button onclick="closeSuccessModal()" class="btn-close-box">Tuyệt vời</button>
        </div>
    </div>
@endif

<div class="navbar-wrapper" id="navbarWrapper">
    <div class="container px-0">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid px-0">
                <a class="navbar-brand" href="/">THE<span>LIBRARY</span>.</a>
                <!-- Nút Hamburger Menu cho Mobile -->
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto align-items-center">
                        <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Khám phá</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('gioi-thieu') }}">Câu chuyện</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('lien-he') }}">Kết nối</a></li>
                    </ul>
                    
                    <ul class="navbar-nav align-items-center gap-3">
                        @guest
                            <li class="nav-item d-none d-lg-block">
                                <a class="btn-auth btn-login text-decoration-none" href="{{ route('login') }}">Đăng nhập</a>
                            </li>
                            <li class="nav-item d-lg-none">
                                <a class="btn-auth btn-login text-decoration-none mt-2" href="{{ route('login') }}">Đăng nhập</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn-auth btn-register text-decoration-none px-4" href="{{ route('register') }}">Đăng ký</a>
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link p-0 d-flex align-items-center justify-content-center" href="#" data-bs-toggle="dropdown">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle" width="38" height="38" alt="Avatar" style="object-fit: cover;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=fbfbfd&color=020617" class="rounded-circle" width="38" alt="Avatar">
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-3" style="border-radius: 16px; min-width: 220px;">
                                    <li class="mb-3 px-2">
                                        <span class="d-block text-muted" style="font-size: 0.8rem;">Đang đăng nhập với</span>
                                        <strong class="text-dark">{{ auth()->user()->name }}</strong>
                                    </li>
                                    <li><a class="dropdown-item py-2 rounded" href="{{ route('dashboard') }}">Hồ sơ</a></li>
                                    @if(auth()->user()->is_admin ?? false)
                                        <li><a class="dropdown-item py-2 rounded" href="{{ route('admin.books.index') }}">Quản lý sách</a></li>
                                    @endif
                                    @if(auth()->user()->is_employee ?? false)
                                        <li><a class="dropdown-item py-2 rounded" href="{{ route('employee.dashboard') }}">Quản lý đơn hàng</a></li>
                                    @endif

                                    <li><hr class="dropdown-divider my-2"></li>
                                    <li>
                                        <a class="dropdown-item py-2 text-danger rounded" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Đăng xuất</a>
                                    </li>
                                </ul>
                            </li>
                        @endguest

                        @php
                            $cartCount = 0;
                            if (auth()->check()) {
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                            } else {
                                $cartCount = collect(session('cart', []))->sum('quantity');
                            }
                        @endphp

                        @if (auth()->id() === 6)
                            <li class="nav-item ms-1">
                                <a class="nav-link position-relative p-0" href="{{ route('admin.users.index') }}" title="Quản lý tài khoản">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.1);">
                                        <i class="fas fa-users text-white"></i>
                                    </div>
                                </a>
                            </li>
                        @else
                            <li class="nav-item ms-1">
                                <a class="nav-link position-relative p-0" href="{{ route('cart.index') }}">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.1);">
                                        <i class="fas fa-shopping-bag text-white"></i>
                                    </div>
                                    @if($cartCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger text-white border border-2 border-dark" style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; padding: 0; font-size: 0.65rem;">
                                        {{ $cartCount }}
                                    </span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>

@if(!in_array(Route::currentRouteName(), ['gioi-thieu', 'lien-he']))
<div class="container px-md-4 top-layout-wrapper">
    <div class="row">
        <div class="col-12 reveal-element">
            <div id="heroCarousel" class="carousel slide main-carousel" data-bs-ride="carousel">
                
                <div class="hero-slogan-overlay">
                    <div class="reveal-element" style="animation-delay: 0.5s;">
                        <h1 class="hero-title font-serif">Tinh Hoa Tri Thức<br><span>Nhân Loại</span></h1>
                        <p class="hero-subtitle">Hành trình vĩ đại bắt đầu từ một trang sách nhỏ tại The Library.</p>
                    </div>
                </div>

                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=2000" alt="Banner 1">
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&q=80&w=2000" alt="Banner 2">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="z-index: 15;">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="z-index: 15;">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>

    <div class="row" style="position: relative; z-index: 9999;">
        <div class="col-12 reveal-element" style="animation-delay: 0.2s; position: relative; z-index: 9999;">
            <div class="search-wrapper">
                <form method="GET" action="{{ route('home') }}" id="searchForm">
                    <div class="search-container">
                        <i class="fas fa-search text-muted fs-5 ps-2"></i>
                        <input 
                            type="text" 
                            name="keyword" 
                            id="searchInput"
                            placeholder="Khám phá tựa sách, tác giả hoặc chủ đề..."
                            value="{{ request('keyword') }}"
                            autocomplete="off">
                        <div class="search-suggestions" id="searchSuggestions"></div>
                        <button class="btn btn-search" type="submit">Tìm kiếm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row category-pills-wrapper" style="position: relative; z-index: 10;">
        <div class="col-12 reveal-element" style="animation-delay: 0.3s; position: relative; z-index: 10;">
            <div class="category-pills">
                <a href="{{ route('home') }}" class="pill-item {{ !request('category') ? 'active' : '' }}">
                    <i class="fas fa-fire"></i> Nổi bật
                </a>
                @php
                    $excludeCategorySlugs = ['tho', 'tam-ly']; 
                @endphp
                @foreach($categories as $cat)
                    @if(in_array(\Illuminate\Support\Str::slug($cat->name), $excludeCategorySlugs))
                        @continue
                    @endif
                    <a href="{{ route('home', ['category' => $cat->id]) }}" class="pill-item {{ request('category') == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<div class="container px-md-4 mt-4">
    @if(request('keyword'))
        <div class="text-center mt-2 mb-4 reveal-element">
            <span class="badge bg-white text-dark py-2 px-4 rounded-pill fw-medium fs-6 shadow-sm border border-light">
                Đang hiển thị kết quả cho: <strong style="color: var(--primary-dark);">"{{ request('keyword') }}"</strong>
            </span>
        </div>
    @endif

@section('content')
    <div id="book-list-container">
        <div class="row g-3 g-md-5 mt-2 mb-5" style="position: relative; z-index: 1;">
            @php
                if(isset($books) && is_object($books) && method_exists($books, 'currentPage')){
                    $prev = $books->previousPageUrl();
                    $next = $books->nextPageUrl();
                    $page = $books->currentPage();
                } else {
                    $prev = null;
                    $page = 1;
                    $next = route('home', array_merge(request()->only('keyword'), ['page' => 2]));
                }
            @endphp

            <div class="col-12 mb-2 d-flex justify-content-between align-items-end reveal-element" style="animation-delay: 0.3s;">
                <h2 class="section-title font-serif mb-0">Tác phẩm chọn lọc</h2>
                <div class="d-none d-md-flex gap-2">
                    @if($prev)
                        <a href="{{ $prev }}" class="btn btn-light rounded-circle d-flex align-items-center justify-content-center border" style="width: 44px; height: 44px; text-decoration: none;"><i class="fas fa-arrow-left"></i></a>
                    @endif
                    @if($next)
                        <a href="{{ $next }}" class="btn btn-light rounded-circle d-flex align-items-center justify-content-center border" style="width: 44px; height: 44px; text-decoration: none;"><i class="fas fa-arrow-right"></i></a>
                    @endif
                </div>
            </div>

            @forelse(($books ?? []) as $index => $book)
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 reveal-element" style="animation-delay: {{ 0.1 * ($index % 4) + 0.1 }}s;">
                <div class="book-card" onclick="window.location='{{ route('book.detail', $book->id) }}'">
                    <div class="book-cover-wrapper">
                        @if($book->available > 0)
                            <span class="badge badge-stock position-absolute">Sẵn sàng</span>
                        @else
                            <span class="badge badge-stock out-stock position-absolute">Đang cập nhật</span>
                        @endif

                        @if($book->cover_image)
                            <img src="{{ asset('images/' . $book->cover_image) }}" class="book-cover" alt="{{ $book->title }}">
                        @else
                            <div class="text-center">
                                <i class="fas fa-book fa-3x text-muted opacity-25"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-body">
                        <div class="book-meta">
                            <span class="book-code">{{ $book->code }}</span>
                            <div class="book-rating" title="Đánh giá">
                                @php
                                    $avgRating = $book->getAverageRating();
                                    $fullStars = floor($avgRating);
                                    $hasHalfStar = ($avgRating - $fullStars) >= 0.5;
                                @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $fullStars)
                                        <i class="fas fa-star"></i>
                                    @elseif ($i == $fullStars + 1 && $hasHalfStar)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <h3 class="card-title" title="{{ $book->title }}">{{ $book->title }}</h3>
                        <p class="author-name mb-0">{{ $book->author }}</p>
                        
                        @php
                            $catId = null;
                            $catName = null;
                            if ($book->relationLoaded('category') && $book->getRelation('category') instanceof \App\Models\Category) {
                                $catId = $book->getRelation('category')->id;
                                $catName = $book->getRelation('category')->name;
                            } elseif ($book->category instanceof \App\Models\Category) {
                                $catId = $book->category->id;
                                $catName = $book->category->name;
                            } else {
                                if (is_array($book->category)) {
                                    $catId = $book->category['id'] ?? null;
                                    $catName = $book->category['name'] ?? ($book->category['title'] ?? null);
                                } elseif (is_string($book->category) && trim($book->category) !== '') {
                                    $catName = $book->category;
                                    try {
                                        $slug = \Illuminate\Support\Str::slug($book->category);
                                        $resolved = \App\Models\Category::where('slug', $slug)
                                            ->orWhereRaw('LOWER(name) = ?', [strtolower(trim($book->category))])
                                            ->first();
                                        if ($resolved) {
                                            $catId = $resolved->id;
                                            $catName = $resolved->name;
                                        }
                                    } catch (\Exception $e) {
                                        // ignore
                                    }
                                }
                            }
                        @endphp

                        @if($catName)
                            <div class="mb-2 d-none d-md-block"> 
                                @if($catId)
                                    <a href="{{ route('home', ['category' => $catId]) }}" class="badge bg-warning text-dark text-decoration-none">{{ $catName }}</a>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $catName }}</span>
                                @endif
                            </div>
                        @endif
                        
                        <div class="price-section">
                            <span class="price-tag">{{ number_format($book->price, 0, ',', '.') }}<small class="ms-1 fw-normal fs-6">VND</small></span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 reveal-element">
                <h3 class="font-serif text-primary-dark mb-3">Chưa tìm thấy tác phẩm</h3>
                <p class="text-muted">Không có cuốn sách nào khớp với tìm kiếm của bạn. Hãy thử một từ khóa khác.</p>
            </div>
            @endforelse

            <div class="col-12 reveal-element">
                <div class="pagination-custom">
                    @if($prev)
                        <a href="{{ $prev }}"><i class="fas fa-chevron-left"></i></a>
                    @endif
                    <span class="current-page">{{ $page }}</span>
                    @if($next)
                        <a href="{{ $next }}"><i class="fas fa-chevron-right"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@show
</div>

<footer class="footer">
    <div class="container px-md-4">
        <div class="row g-5">
            <div class="col-lg-4 col-md-12 pe-lg-5">
                <div class="footer-logo">THE<span>LIBRARY</span>.</div>
                <p class="footer-desc"><strong>Nơi lưu giữ những giấc mơ và đánh thức mọi đam mê.</strong><br> Hơn cả một nhà sách, chúng tôi mang đến hệ sinh thái tri thức để bạn vươn xa.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="col-lg-8 col-md-12">
                <h5 class="footer-title">Liên hệ trực tiếp</h5>
                <ul class="footer-links">
                    <li class="text-muted fw-light mb-3">5 Lê Thị Nho, Trung Mỹ Tây,<br>Quận 12, TP. Hồ Chí Minh</li>
                    <li class="text-dark fw-medium">0902 489 261</li>
                    <li class="text-dark fw-medium">nhasachtb102@gmail.com</li>
                </ul>
            </div>
        </div>
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5 pt-4 border-top">
            <p class="text-muted small mb-0">&copy; 2026 The Library. Bảo lưu mọi quyền.</p>
            <p class="text-muted small mb-0 mt-2 mt-md-0">Thiết kế tinh giản, trải nghiệm tối đa.</p>
        </div>
    </div>
</footer>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@vite(['resources/js/chatbot.js'])

<script>
    function closeSuccessModal() {
        var overlay = document.getElementById('successOverlay');
        if (overlay) {
            overlay.style.opacity = '0';
            setTimeout(() => overlay.remove(), 500);
        }
    }
    setTimeout(function() { closeSuccessModal(); }, 3000); 

    window.addEventListener('scroll', function() {
        var wrapper = document.getElementById('navbarWrapper');
        if (!wrapper) return;
        if (window.scrollY > 50) {
            wrapper.classList.add('scrolled');
        } else {
            wrapper.classList.remove('scrolled');
        }
    });

    const searchInput = document.getElementById('searchInput');
    const suggestionsContainer = document.getElementById('searchSuggestions');
    const searchForm = document.getElementById('searchForm');
    let searchTimeout;

    if (searchInput && searchForm && suggestionsContainer) {
        function displaySuggestions(books) {
            suggestionsContainer.innerHTML = '';
            if (books.length === 0) {
                suggestionsContainer.innerHTML = '<div class="no-suggestions">Không tìm thấy kết quả phù hợp</div>';
                return;
            }
            books.forEach(book => {
                const link = document.createElement('a');
                link.href = book.url;
                link.className = 'suggestion-item';
                
                link.innerHTML = `
                    ${book.image ? `
                        <img src="${book.image}" class="suggestion-book-image" onerror="this.outerHTML='<div class=\\'suggestion-book-image no-image\\'><i class=\\'fas fa-book\\'></i></div>'">
                    ` : `
                        <div class="suggestion-book-image no-image">
                            <i class="fas fa-book"></i>
                        </div>
                    `}
                    <div class="suggestion-details">
                        <div class="suggestion-title">${book.title}</div>
                        <div class="suggestion-author">${book.author}</div>
                        <div class="suggestion-meta">
                            <span class="suggestion-code">${book.code}</span>
                        </div>
                    </div>
                    <div class="suggestion-price">${book.price} VND</div>
                    <span class="suggestion-badge ${book.available ? 'available' : 'unavailable'}">
                        ${book.available ? 'Sẵn sàng' : 'Đang cập nhật'}
                    </span>
                `;
                suggestionsContainer.appendChild(link);
            });
        }

        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            clearTimeout(searchTimeout);
            if (query.length < 1) {
                suggestionsContainer.classList.remove('show');
                return;
            }
            searchTimeout = setTimeout(() => {
                fetch(`{{ route('search.suggestions') }}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        displaySuggestions(data);
                        suggestionsContainer.classList.add('show');
                    })
                    .catch(error => console.error('Search error:', error));
            }, 300);
        });

        searchForm.addEventListener('submit', function() { suggestionsContainer.classList.remove('show'); });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-wrapper')) suggestionsContainer.classList.remove('show');
        });

        searchInput.addEventListener('keydown', function(e) {
            const items = suggestionsContainer.querySelectorAll('.suggestion-item');
            if (items.length === 0) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                const first = suggestionsContainer.querySelector('.suggestion-item');
                if (first) first.focus();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                const last = suggestionsContainer.querySelector('.suggestion-item:last-child');
                if (last) last.focus();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('click', function(e) {
            const paginationLink = e.target.closest('.pagination-custom a, .section-title + div a');
            if (!paginationLink || !paginationLink.href) return;

            if (!document.getElementById('book-list-container')) return;

            e.preventDefault();
            fetchPage(paginationLink.href);
        });

        function fetchPage(url) {
            const container = document.getElementById('book-list-container');
            if (!container) return;

            container.style.opacity = '0.4';
            container.style.pointerEvents = 'none';
            container.style.transition = 'opacity 0.3s ease';

            fetch(url)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('book-list-container');

                    if (newContent) {
                        container.innerHTML = newContent.innerHTML;
                        window.history.pushState({path: url}, '', url);
                        
                        const offsetTop = container.getBoundingClientRect().top + window.scrollY - 100;
                        window.scrollTo({ top: offsetTop, behavior: 'smooth' });
                    }
                })
                .catch(error => console.error('Lỗi phân trang:', error))
                .finally(() => {
                    container.style.opacity = '1';
                    container.style.pointerEvents = 'auto';
                });
        }

        window.addEventListener('popstate', function() {
            fetchPage(window.location.href);
        });
    });
</script>

@include('components.chatbot-widget')

</body>
</html>