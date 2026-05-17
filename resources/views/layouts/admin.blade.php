<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'QlyThuVien - Admin')</title>
    <!-- Đổi font chữ sang Plus Jakarta Sans cực kỳ hiện đại và sang trọng -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #f97316; /* Cam hiện đại */
            --primary-gradient: linear-gradient(135deg, #f97316 0%, #f59e0b 100%);
            --glass-bg: rgba(255, 255, 255, 0.55);
            --glass-border: rgba(255, 255, 255, 0.8);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        /* Thanh cuộn bo góc tàng hình */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.2); }

        body {
            /* Mesh Gradient - Hiệu ứng nền loang màu cực trend */
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, hsla(28,98%,75%,0.3) 0px, transparent 50%),
                radial-gradient(at 100% 0%, hsla(210,100%,85%,0.4) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(28,98%,75%,0.3) 0px, transparent 50%),
                radial-gradient(at 0% 100%, hsla(330,100%,85%,0.3) 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* ==================== GLASS NAVBAR ==================== */
        .admin-navbar {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }

        /* Logo chữ đổ màu Gradient */
        .admin-navbar .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.5px;
        }
        
        .admin-navbar .navbar-brand i { 
            -webkit-text-fill-color: initial;
            color: var(--primary); 
            filter: drop-shadow(0 2px 4px rgba(249, 115, 22, 0.3));
        }

        .admin-navbar .nav-link {
            color: var(--text-main) !important;
            font-weight: 600;
            padding: 0.6rem 1.2rem !important;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .admin-navbar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .sidebar-toggler {
            background: white;
            border: 1px solid #e2e8f0;
            color: var(--text-main);
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            display: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        /* ==================== FLOATING LAYOUT ==================== */
        .admin-wrapper {
            display: flex;
            padding: 24px;
            gap: 24px;
            flex: 1;
            max-width: 1600px;
            margin: 0 auto;
            width: 100%;
        }

        /* ==================== GLASS SIDEBAR ==================== */
        .admin-sidebar {
            width: 280px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 1.5rem 1rem;
            box-shadow: var(--glass-shadow);
            height: calc(100vh - 120px);
            position: sticky;
            top: 95px;
            overflow-y: auto;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 999;
        }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-item { margin-bottom: 0.5rem; }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
        }

        .sidebar-link i {
            width: 24px;
            font-size: 1.2rem;
            margin-right: 12px;
            text-align: center;
            transition: transform 0.3s;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.8);
            color: var(--primary);
            transform: translateX(5px);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        
        .sidebar-link:hover i {
            transform: scale(1.15) rotate(-5deg);
        }

        /* Nút Active phát sáng */
        .sidebar-link.active {
            background: white;
            color: var(--primary);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.9);
            position: relative;
            overflow: hidden;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--primary-gradient);
            border-radius: 4px;
        }

        /* ==================== GLASS CONTENT ==================== */
        .admin-content {
            flex: 1;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--glass-shadow);
            min-height: calc(100vh - 120px);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-main);
            margin: 0;
            letter-spacing: -1px;
        }

        /* Card trong Content */
        .admin-card {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid white;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.03);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .admin-card:hover { 
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.06); 
        }

        .admin-card .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.5rem;
            font-weight: 800;
            font-size: 1.1rem;
        }

        /* Input & Form */
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 0.7rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.15);
        }

        /* Button nổi bật */
        .btn-admin-primary {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.3);
        }
        .btn-admin-primary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 25px rgba(249, 115, 22, 0.4);
            color: white;
        }

        /* ==================== MOBILE RESPONSIVE ==================== */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .sidebar-overlay.show { opacity: 1; visibility: visible; }

        @media (max-width: 992px) {
            .sidebar-toggler { display: block; }
            .admin-wrapper { padding: 15px; }
            .admin-sidebar {
                position: fixed;
                left: -320px;
                top: 0;
                height: 100vh;
                width: 280px;
                border-radius: 0 24px 24px 0;
                box-shadow: 20px 0 50px rgba(0,0,0,0.1);
            }
            .admin-sidebar.show { left: 0; }
            .admin-content { padding: 1.5rem; border-radius: 20px; }
        }

        @media (max-width: 576px) {
            .admin-navbar { padding: 1rem; }
            .admin-navbar .navbar-brand { font-size: 1.3rem; }
            .admin-wrapper { padding: 10px; gap: 10px; }
            .admin-content { padding: 1.25rem; border-radius: 16px; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .page-header h1 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    @include('partials.toast')
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Admin Navbar (Kính mờ) --}}
    <nav class="admin-navbar navbar navbar-expand-lg">
        <div class="container-fluid px-0 px-md-2">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggler me-3" type="button" id="sidebarToggleBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <a class="navbar-brand m-0" href="{{ route('admin.books.index') }}">
                    <i class="fas fa-book-open"></i> THELIBRARY
                </a>
            </div>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <i class="fas fa-ellipsis-h text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0 gap-2">
                    <li class="nav-item">
                        <span class="nav-link bg-white shadow-sm border border-light">
                            <i class="fas fa-user-circle me-1 text-primary"></i> {{ auth()->user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <!-- ĐÃ XÓA ICON TRANG CHỦ THEO YÊU CẦU -->
                        <a class="nav-link" href="/" title="Về trang chủ">
                            Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent text-danger w-100 text-start text-lg-center" style="cursor: pointer;">
                                <i class="fas fa-sign-out-alt me-1"></i>Thoát
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Main Container Lơ lửng (Floating) --}}
    <div class="admin-wrapper">
        {{-- Sidebar Kính mờ --}}
        <aside class="admin-sidebar" id="adminSidebar">
            <ul class="sidebar-menu">
                <li class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i> <span>Bảng Điều Khiển</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.books.index') }}" class="sidebar-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                        <i class="fas fa-book"></i> <span>Quản Lý Sách</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> <span>Quản Lý Danh Mục</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> <span>Quản Lý Khách Hàng</span>
                    </a>
                </li>
                <li class="sidebar-item mt-4">
                    <a href="{{ route('admin.books.create') }}" class="sidebar-link" style="background: rgba(34, 197, 94, 0.1); color: #16a34a;">
                        <i class="fas fa-plus-circle"></i> <span>Thêm Sách Mới</span>
                    </a>
                </li>
            </ul>
        </aside>

        {{-- Main Content Kính mờ --}}
        <main class="admin-content">
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-4" style="background: rgba(254, 242, 242, 0.9); backdrop-filter: blur(10px);" role="alert">
                    <strong><i class="fas fa-exclamation-triangle me-1"></i> Có lỗi xảy ra:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script xử lý Sidebar cho Mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        });
    </script>

    @yield('scripts')
</body>
</html>