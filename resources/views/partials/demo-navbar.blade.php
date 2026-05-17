{{-- Partial navbar taken from demo-books --}}
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand text-dark" href="#"><i class="fas fa-feather-alt me-2 text-primary"></i>THE LIBRARY</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link text-dark" href="/">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="{{ route('gioi-thieu') }}">Giới Thiệu</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="{{ route('lien-he') }}">Liên Hệ</a></li>
                @guest
                    <li class="nav-item ms-lg-3"><a class="btn btn-outline-primary btn-sm px-3" href="{{ route('login') }}">Đăng nhập</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-outline-primary btn-sm px-3" href="{{ route('register') }}">Đăng ký</a></li>
                @else
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('dashboard') }}">
                            <i class="fas fa-user-circle me-1 text-secondary"></i> {{ auth()->user()->name }}
                        </a>
                    </li>
                    @if(auth()->user()->is_admin ?? false)
                        <li class="nav-item ms-2"><a class="nav-link text-dark" href="{{ route('admin.books.index') }}">Quản lý sách</a></li>
                    @endif
                @endguest

                @php
                    $cartCount = 0;
                    if (auth()->check()) {
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                    } else {
                        $cartCount = collect(session('cart', []))->sum('quantity');
                    }
                @endphp

                {{-- Icon Quản lý Users cho admin --}}
                @if (auth()->id() === 6)
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link position-relative" href="{{ route('admin.users.index') }}" title="Quản lý tài khoản">
                            <i class="fas fa-users fs-5 text-primary"></i>
                        </a>
                    </li>
                @else
                    {{-- Icon giỏ hàng cho khách hàng --}}
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-basket fs-5 text-primary"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                {{ $cartCount ?? 0 }}
                            </span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
