<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hồ sơ của tôi - Hệ thống Nhà sách</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-page: #f3f4f6;
            --bg-card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --primary: #111827; /* Đen tuyền chuẩn Apple Style */
            --primary-hover: #374151;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --danger-bg: #fef2f2;
            --success: #10b981;
            --success-hover: #059669;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            padding: 40px 20px;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ----- Tùy chỉnh thanh cuộn ----- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

        /* Khung chứa các thẻ (Card) */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            padding: 30px;
        }

        /* Header Lời chào */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h1 {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 5px;
        }

        .header-section p {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* Bố cục Grid chính */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 25px;
            align-items: start;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ----- CỘT TRÁI (SIDEBAR) ----- */
        .sidebar-group {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* Lịch sử mua hàng */
        .history-scroll-area {
            max-height: 280px;
            overflow-y: auto;
            padding-right: 10px;
            margin-right: -10px;
        }

        .history-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            transition: background 0.2s;
        }
        .history-item:last-child { border-bottom: none; padding-bottom: 0; }

        .history-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .history-id {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .badge-completed {
            font-size: 0.75rem;
            background: #d1fae5;
            color: #065f46;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .history-books {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .history-footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .history-price {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .history-date {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .delete-order-btn {
            background: none; border: none; color: var(--text-muted);
            cursor: pointer; font-size: 0.9rem; transition: color 0.2s;
            margin-left: 10px;
        }
        .delete-order-btn:hover { color: var(--danger); }

        /* Thông tin tài khoản */
        .user-info-list {
            list-style: none;
        }
        .user-info-list li {
            display: flex;
            align-items: flex-start; /* Sửa lại để icon và text căn chỉnh tốt hơn khi địa chỉ dài */
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
            color: var(--text-main);
            line-height: 1.4;
        }
        .user-info-list li:last-child { border-bottom: none; }
        .user-info-list i { color: var(--text-muted); width: 20px; text-align: center; margin-top: 3px; }

        .btn-outline-dark {
            display: block;
            width: 100%;
            text-align: center;
            padding: 12px;
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            margin-top: 15px;
            transition: all 0.2s;
        }
        .btn-outline-dark:hover { border-color: var(--primary); background: #f9fafb; }

        /* ----- CỘT PHẢI (MAIN) ----- */
        .order-item {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 24px;
            margin-bottom: 20px;
            background: #ffffff;
            transition: box-shadow 0.2s;
        }
        .order-item:hover { box-shadow: var(--shadow-md); }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .order-id-main {
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Badges Trạng thái */
        .order-status {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-pending { background: #fef3c7; color: #b45309; }
        .status-completed { background: #d1fae5; color: #047857; }
        .status-confirmed { background: #dbeafe; color: #1d4ed8; }
        .status-shipped { background: #dcfce7; color: #15803d; }
        .status-cancelled { background: var(--danger-bg); color: var(--danger); }

        .book-list-main {
            font-size: 0.95rem;
            color: var(--text-main);
            margin: 15px 0;
            line-height: 1.6;
            background: #f9fafb;
            padding: 15px 20px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        .book-list-main strong { color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 4px; text-transform: uppercase; }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 20px;
        }

        .price-total {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .order-meta-info {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .status-detail-text {
            font-size: 0.85rem;
            margin-top: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            min-width: 150px;
        }

        /* Nút thao tác */
        .btn {
            padding: 12px 20px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            width: 100%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .btn-success-solid { background: var(--success); color: white; }
        .btn-success-solid:hover { background: var(--success-hover); }

        .btn-danger-outline { background: var(--danger-bg); color: var(--danger); }
        .btn-danger-outline:hover { background: var(--danger); color: white; }

        /* Trạng thái trống */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i { font-size: 40px; color: #d1d5db; margin-bottom: 15px; }
        .empty-state p { color: var(--text-muted); font-size: 1rem; margin-bottom: 20px; }
        .empty-state a { color: var(--primary); font-weight: 600; text-decoration: underline; }

        /* Đăng xuất */
        .logout-area {
            text-align: right;
            margin-top: 30px;
        }
        .btn-logout {
            color: var(--text-muted);
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s;
        }
        .btn-logout:hover { color: var(--danger); }

        /* Responsive */
        @media (max-width: 992px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .header-section { flex-direction: column; align-items: flex-start; gap: 10px; }
            .order-footer { flex-direction: column; align-items: flex-start; gap: 20px; }
            .action-buttons { width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    {{-- Toast Container --}}
    @include('partials.toast')

    {{-- Header --}}
    <div class="card header-section">
        <div>
            <h1>Xin chào, {{ auth()->user()->name ?? 'Khách hàng' }}</h1>
            <p>Quản lý thông tin và theo dõi đơn hàng của bạn.</p>
        </div>
        <div style="width: 50px; height: 50px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #9ca3af; overflow: hidden;">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <i class="fa-solid fa-user"></i>
            @endif
        </div>
    </div>

    <div class="dashboard-grid">
        
        {{-- CỘT TRÁI: SIDEBAR --}}
        <aside class="sidebar-group">
            
            @php
                // Tách orders thành active và completed
                $activeOrders = $orders->reject(fn($o) => $o->confirmation_status === 'completed');
                $completedOrders = $orders->filter(fn($o) => $o->confirmation_status === 'completed');
            @endphp

            {{-- Thông tin tài khoản --}}
            <div class="card">
                <h3 class="section-title">Hồ sơ cá nhân</h3>
                <ul class="user-info-list">
                    <li><i class="fa-regular fa-envelope"></i> <span>{{ auth()->user()->email }}</span></li>
                    <li><i class="fa-solid fa-phone"></i> <span>{{ auth()->user()->phone ?? 'Chưa cập nhật' }}</span></li>
                    <li><i class="fa-solid fa-location-dot"></i> <span>{{ auth()->user()->address ?? 'Chưa cập nhật địa chỉ' }}</span></li>
                    <li><i class="fa-regular fa-calendar"></i> <span>Tham gia: {{ auth()->user()->created_at?->format('d/m/Y') ?? 'N/A' }}</span></li>
                </ul>
                
                <a href="{{ route('profile.edit') }}" class="btn-outline-dark">
                    Cập nhật hồ sơ
                </a>
                
                {{-- Ẩn nút Mua thêm sách nếu user là admin --}}
                @if (!auth()->user()->is_admin ?? false)
                    <a href="/" class="btn-outline-dark" style="margin-top: 10px; background: var(--primary); color: white; border-color: var(--primary);">
                        Mua sắm tiếp
                    </a>
                @endif
            </div>

            {{-- Lịch sử mua sắm --}}
            @if($completedOrders->count() > 0)
            <div class="card">
                <h3 class="section-title">Lịch sử mua hàng</h3>
                <div class="history-scroll-area">
                    @foreach($completedOrders as $historyOrder)
                    <div class="history-item">
                        <div class="history-header-row">
                            <span class="history-id">#{{ $historyOrder->order_number ?? $historyOrder->id }}</span>
                            <span class="badge-completed">Đã giao</span>
                        </div>
                        <div class="history-books">
                            @php
                                $historyItems = [];
                                if(is_array($historyOrder->items)){
                                    foreach($historyOrder->items as $it){
                                        $title = $it['title'] ?? $it['name'] ?? 'Sách';
                                        $qty = isset($it['quantity']) ? (int)$it['quantity'] : (isset($it['qty']) ? (int)$it['qty'] : 1);
                                        $historyItems[] = $title . ($qty > 1 ? ' (x' . $qty .')' : '');
                                    }
                                }
                            @endphp
                            {{ implode(', ', array_slice($historyItems, 0, 2)) }}{{ count($historyItems) > 2 ? ', ...' : '' }}
                        </div>
                        <div class="history-footer-row">
                            <span class="history-price">{{ number_format($historyOrder->total, 0, ',', '.') }} đ</span>
                            <div style="display: flex; align-items: center;">
                                <span class="history-date">{{ $historyOrder->completed_at?->format('d/m/Y') }}</span>
                                <button type="button" class="delete-order-btn" data-order-id="{{ $historyOrder->id }}" title="Xóa lịch sử">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </aside>

        {{-- CỘT PHẢI: DANH SÁCH ĐƠN HÀNG HIỆN TẠI --}}
        <main class="card">
            <h2 class="section-title" style="font-size: 1.25rem; margin-bottom: 25px;">Đơn hàng đang xử lý</h2>

            <div class="order-list">
                @forelse($activeOrders ?? [] as $order)
                    <div class="order-item">
                        <div class="order-header">
                            <span class="order-id-main">Đơn #{{ $order->order_number ?? $order->id }}</span>
                            <span class="order-status status-{{ $order->confirmation_status ?? $order->status }}">
                                @php
                                    $statusMap = [
                                        'pending' => 'Chờ xác nhận',
                                        'confirmed' => 'Đã xác nhận',
                                        'shipped' => 'Đang giao hàng',
                                        'completed' => 'Hoàn thành',
                                        'cancelled' => 'Đã hủy',
                                    ];
                                    $displayStatus = $statusMap[$order->confirmation_status ?? $order->status] ?? 'Chờ xử lý';
                                @endphp
                                {{ $displayStatus }}
                            </span>
                        </div>

                        <div class="book-list-main">
                            <strong>Chi tiết sản phẩm</strong>
                            @php
                                $itemsList = [];
                                $totalQty = 0;
                                if(is_array($order->items)){
                                    foreach($order->items as $it){
                                        $title = $it['title'] ?? $it['name'] ?? 'Sách';
                                        $qty = isset($it['quantity']) ? (int)$it['quantity'] : (isset($it['qty']) ? (int)$it['qty'] : 1);
                                        $totalQty += $qty;
                                        $itemsList[] = $title . ($qty > 1 ? ' x'.$qty : '');
                                    }
                                }
                            @endphp
                            {{ count($itemsList) > 0 ? implode(', ', $itemsList) : 'Đang tải thông tin sản phẩm...' }}
                        </div>

                        <div class="order-footer">
                            <div>
                                <div class="price-total">{{ number_format($order->total, 0, ',', '.') }} đ</div>
                                <div class="order-meta-info">Số lượng: {{ $totalQty ?? 0 }} sản phẩm</div>
                                
                                @if($order->is_shipped && $order->confirmation_status !== 'completed')
                                    <div class="status-detail-text" style="color:#15803d;">
                                        <i class="fas fa-truck"></i> Dự kiến giao: {{ $order->shipped_at?->format('d/m/Y H:i') }}
                                    </div>
                                @elseif($order->confirmation_status === 'confirmed')
                                    <div class="status-detail-text" style="color:#1d4ed8;">
                                        <i class="fas fa-check-circle"></i> Đã duyệt: {{ $order->confirmed_at?->format('d/m/Y H:i') }}
                                    </div>
                                @elseif($order->confirmation_status === 'pending')
                                    <div class="status-detail-text" style="color:#b45309;">
                                        <i class="fas fa-clock"></i> Đang chờ cửa hàng xử lý
                                    </div>
                                @endif
                            </div>
                            
                            <div class="action-buttons">
                                @if($order->is_shipped && $order->confirmation_status !== 'completed')
                                    <form action="{{ route('orders.markReceived', $order->id) }}" method="POST" style="width: 100%;">
                                        @csrf
                                        <button type="submit" class="btn btn-success-solid">
                                            Đã nhận hàng
                                        </button>
                                    </form>
                                @elseif(!$order->is_shipped)
                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="width: 100%;" onsubmit="return confirm('Xác nhận hủy đơn hàng này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-outline">
                                            Hủy đơn
                                        </button>
                                    </form>
                                @else
                                    <div style="font-size:0.85rem; color:#9ca3af; font-style: italic; padding: 10px 0;">
                                        Vui lòng chờ nhận hàng
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa-solid fa-box-open"></i>
                        <p>Bạn chưa có đơn hàng nào đang xử lý.</p>
                        <a href="/">Bắt đầu mua sắm</a>
                    </div>
                @endforelse
            </div>
        </main>
    </div>

    <div class="logout-area">
        <a href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="btn-logout">
            Đăng xuất tài khoản <i class="fa-solid fa-arrow-right-from-bracket"></i>
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</div>

<script>
    // Handle order deletion with AJAX (Giữ nguyên logic cũ của bạn)
    document.querySelectorAll('.delete-order-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const orderId = this.dataset.orderId;
            
            if (!confirm('Bạn có chắc chắn muốn xóa đơn hàng này khỏi lịch sử?')) {
                return;
            }
            
            // Show loading state
            const icon = this.querySelector('i');
            icon.classList.remove('fa-trash-alt');
            icon.classList.add('fa-spinner', 'fa-spin');
            this.disabled = true;
            
            fetch(`/orders/${orderId}/completed`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if(typeof Toast !== 'undefined') Toast.show(data.message || 'Đã xóa đơn hàng', 'success', 1000);
                    // Remove the history item with animation
                    const historyItem = this.closest('.history-item');
                    historyItem.style.opacity = '0';
                    historyItem.style.transform = 'scale(0.95)';
                    setTimeout(() => historyItem.remove(), 300);
                } else {
                    if(typeof Toast !== 'undefined') Toast.show(data.message || 'Xóa đơn thất bại', 'error', 2000);
                    icon.classList.remove('fa-spinner', 'fa-spin');
                    icon.classList.add('fa-trash-alt');
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if(typeof Toast !== 'undefined') Toast.show('Có lỗi xảy ra, vui lòng thử lại', 'error', 2000);
                icon.classList.remove('fa-spinner', 'fa-spin');
                icon.classList.add('fa-trash-alt');
                this.disabled = false;
            });
        });
    });
</script>

</body>
</html>