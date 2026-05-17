<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} | The Library Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --library-dark: #0f172a;      /* Xanh đen sâu hơn */
            --library-gold: #d4af37;      /* Vàng gold hoàng gia */
            --gold-light: #fdfaf2;
            --bg-soft: #f8fafc;
            --text-main: #334155;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-main);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* --- STICKY NAVBAR KÍNH MỜ --- */
        .glass-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand-custom {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--library-dark);
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        .navbar-brand-custom span { color: var(--library-gold); }

        .detail-container {
            margin-top: 40px;
            margin-bottom: 100px;
            animation: fadeIn 0.8s ease-out;
        }

        /* Nút quay lại */
        .btn-back {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            padding: 8px 16px;
            background: white;
            border-radius: 50px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .btn-back:hover {
            color: var(--library-dark);
            transform: translateX(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        /* Card chi tiết chính */
        .card-detail {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.04);
            background: #fff;
            padding: 45px;
            position: relative;
        }

        /* Cột ảnh sách - Hiệu ứng 3D */
        .book-gallery {
            text-align: center;
            padding: 30px;
            background: linear-gradient(145deg, #ffffff, #f0f4f8);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .book-img {
            max-width: 90%;
            height: auto;
            border-radius: 4px 15px 15px 4px; /* Giả lập gáy sách */
            box-shadow: -15px 15px 30px rgba(0,0,0,0.15),
                        inset 4px 0 10px rgba(255,255,255,0.5); /* Highlight gáy */
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }
        .book-img:hover {
            transform: scale(1.05) rotateY(-5deg) translateY(-5px);
            box-shadow: -20px 25px 40px rgba(0,0,0,0.2);
        }

        /* Nội dung văn bản */
        .book-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--library-dark);
            line-height: 1.2;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .author-text {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 30px;
        }
        .author-name {
            color: var(--library-gold);
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .price-wrapper {
            background: var(--gold-light);
            padding: 15px 25px;
            border-radius: 16px;
            display: inline-block;
            margin-bottom: 35px;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        .price-box {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: var(--library-dark);
            line-height: 1;
        }
        .price-box small { font-size: 60%; color: var(--library-gold); }

        /* Bảng thông số dạng Tags */
        .meta-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
        }
        .meta-tag {
            background: var(--bg-soft);
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #e2e8f0;
        }
        .meta-tag i { color: var(--library-gold); }
        .meta-tag strong { color: var(--library-dark); }

        /* Khối mô tả */
        .description-section {
            position: relative;
        }
        .description-title {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--library-dark);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .description-content {
            color: var(--text-main);
            text-align: justify;
            font-size: 1.05rem;
            position: relative;
        }
        .description-content::before {
            content: "“";
            position: absolute;
            top: -20px;
            left: -15px;
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            color: rgba(212, 175, 55, 0.15);
            z-index: 0;
        }

        /* Nhóm nút hành động */
        .action-group {
            background: white;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px dashed #e2e8f0;
        }
        .btn-custom {
            padding: 16px 30px;
            border-radius: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            font-size: 1.05rem;
        }
        .btn-add-cart {
            background: linear-gradient(135deg, var(--library-dark), #1e293b);
            color: var(--library-gold);
            flex-grow: 2;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.15);
        }
        .btn-add-cart:hover {
            background: var(--library-gold);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(212, 175, 55, 0.3);
        }
        .btn-icon-only {
            background: var(--bg-soft);
            border: 1px solid #e2e8f0;
            color: var(--library-dark);
            width: 60px;
        }
        .btn-icon-only:hover {
            border-color: var(--library-dark);
            background: var(--library-dark);
            color: var(--library-gold);
        }
        .quantity-control {
            background: var(--bg-soft);
            border-radius: 14px;
            padding: 5px;
            border: 1px solid #e2e8f0;
        }
        .quantity-control input {
            background: transparent;
            border: none;
            font-weight: 600;
            color: var(--library-dark);
        }

        .badge-stock {
            font-size: 0.85rem;
            padding: 10px 20px;
            border-radius: 50px;
            letter-spacing: 0.5px;
        }

        /* --- KHU VỰC BÌNH LUẬN --- */
        .comments-wrapper {
            margin-top: 60px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--library-dark);
            font-size: 2rem;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 40%;
            height: 3px;
            background: var(--library-gold);
            bottom: -5px;
            left: 0;
            border-radius: 2px;
        }

        .comment-form-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
        }
        
        .comment-item {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .comment-item:hover {
            transform: translateY(-2px);
            border-color: #e2e8f0;
        }

        /* --- MODAL THÀNH CÔNG --- */
        .success-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.6);
            display: flex; justify-content: center; align-items: center;
            z-index: 9999;
            backdrop-filter: blur(8px);
        }
        .success-box {
            background: white;
            width: 320px;
            padding: 40px 30px;
            border-radius: 24px;
            text-align: center;
            animation: zoomIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        }
        .success-icon {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes zoomIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .book-title { font-size: 2.2rem; }
            .card-detail { padding: 25px; }
            .action-group form > div { flex-direction: column; }
            .detail-container { margin-top: 20px; margin-bottom: 60px; }
            .btn-back { 
                margin-bottom: 20px; 
                padding: 10px 18px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 768px) {
            .book-title { font-size: 1.8rem; }
            .card-detail { 
                padding: 15px; 
                border-radius: 16px;
            }
            .detail-container { 
                margin-top: 15px; 
                margin-bottom: 40px; 
            }
            .btn-back { 
                margin-bottom: 15px; 
                padding: 8px 14px;
                font-size: 0.85rem;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }
            .book-gallery { padding: 15px; }
            .book-img { max-width: 95%; }
            .price-wrapper { padding: 12px 18px; }
            .price-box { font-size: 28px; }
            .meta-tags { gap: 10px; }
            .meta-tag { 
                padding: 8px 14px; 
                font-size: 0.8rem; 
            }
            .description-title { font-size: 1rem; }
            .description-content { font-size: 0.95rem; }
            .btn-custom { 
                padding: 12px 20px; 
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>

<nav class="glass-navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="/" class="navbar-brand-custom">
            The<span>Library</span>
        </a>
        <div>
            <a href="{{ route('cart.index') }}" class="btn btn-light rounded-pill position-relative" style="border: 1px solid #e2e8f0;">
                <i class="fas fa-shopping-basket text-dark"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle">
                    <span class="visually-hidden">New alerts</span>
                </span>
            </a>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="success-overlay" id="successOverlay">
        <div class="success-box">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="width: 35px; height: 35px;">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h3 class="mb-2" style="font-family: 'Playfair Display', serif; font-weight: 700;">Thành công!</h3>
            <p class="text-muted mb-4">{{ session('success') }}</p>
            <button onclick="document.getElementById('successOverlay').style.display='none'" class="btn w-100" style="background: var(--library-dark); color: white; border-radius: 12px; padding: 12px; font-weight: 600;">Tiếp tục</button>
        </div>
    </div>
@endif

<div class="container detail-container">
    
    <a href="/" class="btn-back">
        <i class="fas fa-arrow-left me-2"></i> Danh mục sách
    </a>

    <div class="card-detail mb-5">
        <div class="row g-5 align-items-center">

            <div class="col-lg-5">
                <div class="book-gallery">
                    @if($book->cover_image)
                        <img src="{{ asset('images/' . $book->cover_image) }}" class="book-img" alt="{{ $book->title }}">
                    @else
                        <div class="text-center opacity-25 py-5">
                            <i class="fas fa-book-open fa-6x mb-3"></i>
                            <p class="fw-semibold">Chưa có ảnh bìa</p>
                        </div>
                    @endif
                </div>
                
                <div class="text-center mt-4">
                    @if($book->available > 0)
                        <span class="badge bg-success badge-stock">
                            <i class="fas fa-check-circle me-1"></i> Sẵn sàng: {{ $book->available }} cuốn
                        </span>
                    @else
                        @if(strtolower($book->status) === 'updating' || strtolower($book->status) === 'cập nhật')
                            <span class="badge bg-warning text-dark badge-stock">
                                <i class="fas fa-sync-alt me-1"></i> Đang cập nhật bản mới
                            </span>
                        @else
                            <span class="badge bg-danger badge-stock">
                                <i class="fas fa-box-open me-1"></i> Tạm hết hàng
                            </span>
                        @endif
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ps-lg-2">
                    <h1 class="book-title">{{ $book->title }}</h1>
                    <p class="author-text">Chấp bút bởi: <span class="author-name">{{ $book->author }}</span></p>

                    <div class="price-wrapper">
                        <div class="price-box">
                            {{ number_format($book->price, 0, ',', '.') }}<small>đ</small>
                        </div>
                    </div>

                    <div class="meta-tags">
                        <div class="meta-tag">
                            <i class="fas fa-barcode"></i>
                            <span>Mã: <strong class="text-uppercase">{{ $book->code }}</strong></span>
                        </div>
                        <div class="meta-tag">
                            <i class="fas fa-tag"></i>
                            <span>
                                        Danh mục: 
                                        @php
                                            $catId = null;
                                            $catName = null;
                                            // If relation loaded or model instance
                                            if ($book->relationLoaded('category') && $book->getRelation('category') instanceof \App\Models\Category) {
                                                $catId = $book->getRelation('category')->id;
                                                $catName = $book->getRelation('category')->name;
                                            } elseif ($book->category instanceof \App\Models\Category) {
                                                $catId = $book->category->id;
                                                $catName = $book->category->name;
                                            } else {
                                                // category might be a raw string (legacy data) or array
                                                if (is_array($book->category)) {
                                                    $catId = $book->category['id'] ?? null;
                                                    $catName = $book->category['name'] ?? ($book->category['title'] ?? null);
                                                } elseif (is_string($book->category) && trim($book->category) !== '') {
                                                    $catName = $book->category;
                                                    // try to resolve to existing category by slug or name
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
                                                        // ignore resolution errors
                                                    }
                                                }
                                            }
                                        @endphp

                                        @if($catName)
                                            @if($catId)
                                                <a href="{{ route('home', ['category' => $catId]) }}" class="text-decoration-none text-primary fw-semibold">{{ $catName }}</a>
                                            @else
                                                <span class="text-primary fw-semibold">{{ $catName }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Chưa phân loại</span>
                                        @endif
                            </span>
                        </div>
                        <div class="meta-tag">
                            <i class="fas fa-book"></i>
                            <span>Định dạng: <strong>Bản in gốc</strong></span>
                        </div>
                        <div class="meta-tag">
                            <i class="fas fa-star text-warning"></i>
                            <span>
                                @php
                                    $avgRating = $book->getAverageRating();
                                @endphp
                                <strong>{{ $avgRating }}/5</strong> 
                                <span class="text-muted ms-1">({{ $book->comments->count() }} đánh giá)</span>
                            </span>
                        </div>
                    </div>

                    <div class="description-section">
                        <h5 class="description-title">
                            Nội dung tóm tắt
                        </h5>
                        <div class="description-content">
                            @if($book->description)
                                <p class="mb-0">{{ $book->description }}</p>
                            @else
                                <p class="mb-0 fst-italic text-muted">Mô tả chi tiết đang được đội ngũ quản lý thư viện biên soạn thêm...</p>
                            @endif
                        </div>
                    </div>

                    <div class="action-group">
                        @if (!auth()->check() || !auth()->user()->is_admin)
                            @if($book->available > 0)
                                <form action="{{ route('cart.add', $book->id) }}" method="GET" id="addToCartForm" class="d-flex gap-3 w-100 flex-wrap">
                                    <div class="d-flex align-items-center quantity-control px-3">
                                        <span class="text-muted me-2 font-sm">SL:</span>
                                        <input type="number" id="quantityInput" name="quantity" min="1" max="30" value="1" 
                                            class="text-center form-control-plaintext" style="width: 45px; font-size: 1.1rem;"
                                            onchange="validateQuantity(this)">
                                    </div>
                                    
                                    <button type="submit" class="btn btn-custom btn-add-cart">
                                        Thêm vào giỏ hàng <i class="fas fa-arrow-right ms-2"></i>
                                    </button>

                                    <a href="{{ route('cart.index') }}" class="btn btn-custom btn-icon-only" title="Đến túi sách">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                </form>
                            @else
                                <div class="alert alert-secondary d-flex align-items-center w-100 mb-0 border-0 bg-light" style="border-radius: 14px;">
                                    <i class="fas fa-clock fa-2x text-muted me-3"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark">Chưa thể đặt lúc này</h6>
                                        <p class="mb-0 text-muted small">Tác phẩm đang trong quá trình luân chuyển hoặc cập nhật.</p>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info border-0 d-flex align-items-center" style="border-radius: 14px;">
                                <i class="fas fa-user-shield fa-2x me-3 opacity-50"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Chế độ Quản trị viên</h6>
                                    <small>Chức năng mua sách bị vô hiệu hóa cho tài khoản Admin.</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div> 
        </div>
    </div>

    <div class="comments-wrapper">
        <h3 class="section-title mb-5">Đánh Giá Từ Độc Giả</h3>

        @auth
            @if (!auth()->user()->is_admin)
                <div class="comment-form-card mb-5">
                    <h5 class="mb-4 d-flex align-items-center gap-2">
                        <i class="fas fa-pen-nib text-warning"></i> Cảm nhận của bạn
                    </h5>
                    <form action="{{ route('comments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold mb-2">Chấm điểm tác phẩm</label>
                            <div class="rating-input d-flex gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" class="d-none" required>
                                    <label for="star-{{ $i }}" class="star-label" style="cursor: pointer; font-size: 32px; color: #e2e8f0; transition: 0.2s;">
                                        <i class="fas fa-star"></i>
                                    </label>
                                @endfor
                            </div>
                            @error('rating') <small class="text-danger mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-4">
                            <textarea name="content" id="content" class="form-control bg-light border-0 p-3 @error('content') is-invalid @enderror" 
                                rows="3" placeholder="Cuốn sách này mang lại cho bạn suy nghĩ gì?..." required style="border-radius: 12px; resize: none;"></textarea>
                            @error('content') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-dark px-4 py-2" style="border-radius: 10px; font-weight: 500;">
                            Gửi đánh giá
                        </button>
                    </form>
                </div>
            @endif
        @else
            <div class="alert alert-light border d-flex justify-content-between align-items-center p-4 mb-5" style="border-radius: 16px;">
                <div>
                    <h6 class="mb-1 fw-bold text-dark">Bạn đã đọc cuốn sách này?</h6>
                    <p class="mb-0 text-muted small">Đăng nhập để chia sẻ góc nhìn của bạn với cộng đồng.</p>
                </div>
                <a href="{{ route('login') }}" class="btn btn-outline-dark px-4" style="border-radius: 10px;">Đăng nhập ngay</a>
            </div>
        @endauth

        <div class="comments-list">
            @forelse($comments as $comment)
                <div class="comment-item">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-weight: bold; font-size: 1.2rem;">
                                {{ substr($comment->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">{{ $comment->user->name }}</h6>
                                <small class="text-muted">{{ $comment->created_at->format('d/m/Y - H:i') }}</small>
                            </div>
                        </div>
                        <div class="bg-light px-3 py-1 rounded-pill">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star" style="color: {{ $i <= $comment->rating ? 'var(--library-gold)' : '#e2e8f0' }}; font-size: 14px;"></i>
                            @endfor
                        </div>
                    </div>

                    <p class="mb-3 ps-5" style="color: #475569;">
                        {{ $comment->content }}
                    </p>

                    @auth
                        @if (auth()->id() === $comment->user_id)
                            <div class="ps-5 d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-light text-primary border" onclick="editCommentForm({{ $comment->id }})">
                                    Sửa
                                </button>
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger border" onclick="return confirm('Xóa bình luận này?')">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            @empty
                <div class="text-center py-5 bg-white border" style="border-radius: 20px;">
                    <i class="fas fa-feather-alt fa-3x mb-3 text-muted opacity-25"></i>
                    <h6 class="text-muted fw-normal">Trang giấy còn trống. Hãy là người đầu tiên để lại bút tích!</h6>
                </div>
            @endforelse

            @if($comments->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $comments->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="mt-5 text-center text-muted">
        <p class="small">&copy; 2026 The Library Online. Kiến thức là di sản.</p>
    </div>

</div>

<script>
    // Xử lý ẩn thông báo thành công sau vài giây
    setTimeout(function() {
        var overlay = document.getElementById('successOverlay');
        if (overlay) {
            overlay.style.transition = 'opacity 0.5s';
            overlay.style.opacity = '0';
            setTimeout(() => overlay.remove(), 500);
        }
    }, 500); // Kéo dài thời gian xem modal lên 2 giây cho đỡ gấp

    // Logic Đánh giá Sao mượt mà hơn
    const stars = document.querySelectorAll('.star-label');
    const starColorActive = '#d4af37'; // Màu gold
    const starColorInactive = '#e2e8f0';

    stars.forEach((star, index) => {
        star.addEventListener('mouseover', () => {
            for (let i = 0; i <= index; i++) stars[i].style.color = starColorActive;
            for (let i = index + 1; i < stars.length; i++) stars[i].style.color = starColorInactive;
        });
        
        star.addEventListener('click', () => {
            document.getElementById(`star-${index + 1}`).checked = true;
            for (let i = 0; i <= index; i++) stars[i].style.color = starColorActive;
        });
    });

    document.addEventListener('mouseleave', () => {
        const checked = document.querySelector('input[name="rating"]:checked');
        if (!checked) {
            stars.forEach(s => s.style.color = starColorInactive);
        } else {
            const checkedIndex = parseInt(checked.value) - 1;
            for (let i = 0; i <= checkedIndex; i++) stars[i].style.color = starColorActive;
            for (let i = checkedIndex + 1; i < stars.length; i++) stars[i].style.color = starColorInactive;
        }
    });

    function editCommentForm(id) {
        alert('Tính năng sửa bình luận sẽ được cập nhật sớm!');
    }

    // Logic Limit Số lượng
    function validateQuantity(input) {
        let value = parseInt(input.value);
        if (isNaN(value) || value < 1) {
            input.value = 1;
        } else if (value > 30) {
            showLimitMessage();
            input.value = 30;
        }
    }

    function showLimitMessage() {
        const overlay = document.createElement('div');
        overlay.id = 'darkOverlay';
        overlay.style.cssText = `position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.6); z-index: 9999; backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center;`;
        
        const alertBox = document.createElement('div');
        alertBox.style.cssText = `background: white; padding: 40px; border-radius: 24px; text-align: center; max-width: 380px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); animation: zoomIn 0.3s;`;
        
        alertBox.innerHTML = `
            <div style="width: 60px; height: 60px; background: #fff1f2; color: #e11d48; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h4 style="color: #0f172a; margin-bottom: 10px; font-family: 'Playfair Display', serif; font-weight: 700;">Giới hạn đặt</h4>
            <p style="color: #64748b; margin-bottom: 25px;">Nếu bạn muốn mua số lượng lớn hãy liên hệ trực tiếp với chúng tôi để được giá tốt nhất.</p>
            <button onclick="document.getElementById('darkOverlay').remove();" class="btn w-100" style="background: #0f172a; color: white; border-radius: 12px; padding: 12px; font-weight: 500;">Đã hiểu</button>
        `;

        overlay.appendChild(alertBox);
        document.body.appendChild(overlay);
    }

    document.getElementById('addToCartForm')?.addEventListener('submit', function(e) {
        const quantity = parseInt(document.getElementById('quantityInput').value);
        if (quantity > 30) {
            e.preventDefault();
            showLimitMessage();
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>