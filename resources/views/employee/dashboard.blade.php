<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Nhân Viên | The Library Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-dark: #0f172a;
            --accent-gold: #c5a059;
            --accent-gold-hover: #b08d4b;
            --bg-app: #f8fafc;
            --bg-kanban: #f1f5f9;
            --text-main: #334155;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-app);
            color: var(--text-main);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar Refined */
        .navbar {
            background: white;
            box-shadow: var(--shadow-sm);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--primary-dark) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Layout & Header */
        .container-fluid { max-width: 1600px; padding: 2rem; }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 2rem;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            color: var(--primary-dark);
            margin: 0;
        }

        /* Stats Row */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: transform 0.2s ease;
        }

        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: #fdf8f1;
            color: var(--accent-gold);
        }

        .stat-info h4 { font-size: 0.875rem; color: var(--text-muted); font-weight: 600; margin: 0 0 0.25rem 0; text-transform: uppercase; letter-spacing: 0.5px;}
        .stat-info p { font-size: 1.75rem; font-weight: 700; color: var(--primary-dark); margin: 0; }

        /* Kanban Layout */
        .kanban-board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            align-items: start;
        }

        @media (max-width: 992px) {
            .kanban-board { grid-template-columns: 1fr; }
        }

        .kanban-col {
            background: var(--bg-kanban);
            border-radius: 20px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            min-height: 60vh;
        }

        .col-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 0.5rem;
        }

        .col-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Order Cards */
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .order-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .order-id { font-weight: 700; color: var(--primary-dark); font-size: 1.1rem; }
        .order-time { font-size: 0.8rem; color: var(--text-muted); }

        /* Badges */
        .badge-status {
            padding: 0.35em 0.8em;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #e0f2fe; color: #0369a1; }
        .badge-shipped { background: #dcfce3; color: #166534; }

        /* Order Details */
        .order-details {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .detail-row { display: flex; justify-content: space-between; align-items: center; }
        .detail-label { color: var(--text-muted); font-weight: 500; }
        .detail-value { font-weight: 600; color: var(--primary-dark); text-align: right; }
        .price-highlight { color: var(--accent-gold); font-size: 1.05rem; }

        /* Item List */
        .item-list {
            background: var(--bg-app);
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
            max-height: 150px;
            overflow-y: auto;
            border: 1px solid var(--border-color);
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed var(--border-color);
        }
        .item-row:last-child { border-bottom: none; padding-bottom: 0; }
        .item-name { font-weight: 600; color: var(--text-main); }

        /* Buttons */
        .card-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
        .card-actions.single { grid-template-columns: 1fr; }
        
        .btn-custom {
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-confirm { background: var(--accent-gold); color: white; }
        .btn-confirm:hover { background: var(--accent-gold-hover); }
        .btn-ship { background: #10b981; color: white; }
        .btn-ship:hover { background: #059669; }
        .btn-cancel { background: #f1f5f9; color: #ef4444; }
        .btn-cancel:hover { background: #fee2e2; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
            background: white;
            border-radius: 12px;
            border: 1px dashed var(--border-color);
        }
        .empty-state i { font-size: 2.5rem; color: #cbd5e1; margin-bottom: 1rem; }

        /* Pagination Controls */
        .pagination-wrapper {
            margin-top: auto;
            padding-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 0.75rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--bg-app);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-icon:hover:not(.disabled) { background: var(--border-color); }
        .btn-icon.disabled { opacity: 0.4; cursor: not-allowed; pointer-events: none; }
        .page-info { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); }

        /* Scrollbar styling for item-list */
        .item-list::-webkit-scrollbar { width: 4px; }
        .item-list::-webkit-scrollbar-track { background: transparent; }
        .item-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container-fluid py-0 d-flex flex-row justify-content-between align-items-center">
            <a class="navbar-brand m-0" href="/">
                 The Library Nhân Viên
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="fw-medium text-secondary">
                    <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name }} (Nhân viên)
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        Đăng xuất <i class="fas fa-sign-out-alt ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="page-header mt-3">
            <h1 class="page-title"><i class="fas fa-chart-pie me-2 opacity-75"></i>Bảng Điểu Khiển</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
                <div class="stat-info">
                    <h4>Chờ Xác Nhận</h4>
                    <p>{{ $pendingOrders->total() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;"><i class="fas fa-check-double"></i></div>
                <div class="stat-info">
                    <h4>Đã Xác Nhận</h4>
                    <p>{{ $confirmedOrders->total() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #dcfce3; color: #16a34a;"><i class="fas fa-truck-fast"></i></div>
                <div class="stat-info">
                    <h4>Đang Giao</h4>
                    <p>{{ count($shippedOrders) }}</p>
                </div>
            </div>
        </div>

        <div class="kanban-board">
            
            <div class="kanban-col">
                <div class="col-header">
                    <h3 class="col-title"><i class="fas fa-circle text-warning fs-6"></i> Chờ Xử Lý</h3>
                    <span class="badge bg-secondary rounded-pill">{{ $pendingOrders->count() }}</span>
                </div>

                @forelse($pendingOrders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">#{{ $order->order_number }}</div>
                                <div class="order-time">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <span class="badge-status badge-pending"><i class="fas fa-clock"></i> Chờ duyệt</span>
                        </div>

                        <div class="order-details">
                            <div class="detail-row">
                                <span class="detail-label">Khách hàng</span>
                                <span class="detail-value">{{ $order->customer_name }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Điện thoại</span>
                                <span class="detail-value">{{ $order->phone }}</span>
                            </div>
                            <div class="detail-row mt-1">
                                <span class="detail-label">Tổng thu</span>
                                <span class="detail-value price-highlight">{{ number_format($order->total, 0, ',', '.') }} đ</span>
                            </div>
                        </div>

                        <div class="item-list">
                            @foreach($order->items as $item)
                                <div class="item-row">
                                    <span class="item-name">{{ $item['title'] }} <span class="text-muted fw-normal">x{{ $item['quantity'] }}</span></span>
                                    <span class="text-secondary">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} đ</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="card-actions">
                            <form action="{{ route('employee.confirm-order', $order->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn-custom btn-confirm">
                                    <i class="fas fa-check"></i> Duyệt
                                </button>
                            </form>
                            <form action="{{ route('employee.cancel-order', $order->id) }}" method="POST" class="m-0" id="cancelForm_{{ $order->id }}" style="display: none;">
                                @csrf
                                <button type="submit" class="btn-custom btn-cancel">
                                    <i class="fas fa-times"></i> Từ chối
                                </button>
                            </form>
                            <button type="button" class="btn-custom btn-cancel" onclick="confirmCancelOrder({{ $order->id }})">
                                <i class="fas fa-times"></i> Từ chối
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p class="mb-0">Luồng duyệt trống</p>
                    </div>
                @endforelse

                @if($pendingOrders->hasPages())
                <div class="pagination-wrapper">
                    <a href="{{ $pendingOrders->previousPageUrl() }}" class="btn-icon {{ $pendingOrders->onFirstPage() ? 'disabled' : '' }}"><i class="fas fa-chevron-left"></i></a>
                    <span class="page-info">{{ $pendingOrders->currentPage() }} / {{ $pendingOrders->lastPage() }}</span>
                    <a href="{{ $pendingOrders->nextPageUrl() }}" class="btn-icon {{ $pendingOrders->hasMorePages() ? '' : 'disabled' }}"><i class="fas fa-chevron-right"></i></a>
                </div>
                @endif
            </div>

            <div class="kanban-col">
                <div class="col-header">
                    <h3 class="col-title"><i class="fas fa-circle text-info fs-6"></i> Chờ Vận Chuyển</h3>
                    <span class="badge bg-secondary rounded-pill">{{ $confirmedOrders->count() }}</span>
                </div>

                @forelse($confirmedOrders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">#{{ $order->order_number }}</div>
                                <div class="order-time">{{ $order->confirmed_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <span class="badge-status badge-confirmed"><i class="fas fa-box-open"></i> Đã duyệt</span>
                        </div>

                        <div class="order-details">
                            <div class="detail-row">
                                <span class="detail-label">Khách hàng</span>
                                <span class="detail-value">{{ $order->customer_name }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Điện thoại</span>
                                <span class="detail-value">{{ $order->phone }}</span>
                            </div>
                            <div class="detail-row mt-1">
                                <span class="detail-label">Tổng thu</span>
                                <span class="detail-value price-highlight">{{ number_format($order->total, 0, ',', '.') }} đ</span>
                            </div>
                        </div>

                        <div class="item-list">
                            @foreach($order->items as $item)
                                <div class="item-row">
                                    <span class="item-name">{{ $item['title'] }} <span class="text-muted fw-normal">x{{ $item['quantity'] }}</span></span>
                                </div>
                            @endforeach
                        </div>

                        <div class="card-actions">
                            <form action="{{ route('employee.ship-order', $order->id) }}" method="POST" class="m-0 w-100">
                                @csrf
                                <button type="submit" class="btn-custom btn-ship">
                                    <i class="fas fa-truck-fast"></i> Bắt đầu giao
                                </button>
                            </form>
                            <form action="{{ route('employee.cancel-order', $order->id) }}" method="POST" class="m-0 w-100" id="cancelForm_{{ $order->id }}" style="display: none;">
                                @csrf
                                <button type="submit" class="btn-custom btn-cancel">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            <button type="button" class="btn-custom btn-cancel" onclick="confirmCancelOrder({{ $order->id }})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-box"></i>
                        <p class="mb-0">Không có đơn chờ xuất</p>
                    </div>
                @endforelse

                @if($confirmedOrders->hasPages())
                <div class="pagination-wrapper">
                    <a href="{{ $confirmedOrders->previousPageUrl() }}" class="btn-icon {{ $confirmedOrders->onFirstPage() ? 'disabled' : '' }}"><i class="fas fa-chevron-left"></i></a>
                    <span class="page-info">{{ $confirmedOrders->currentPage() }} / {{ $confirmedOrders->lastPage() }}</span>
                    <a href="{{ $confirmedOrders->nextPageUrl() }}" class="btn-icon {{ $confirmedOrders->hasMorePages() ? '' : 'disabled' }}"><i class="fas fa-chevron-right"></i></a>
                </div>
                @endif
            </div>

            <div class="kanban-col">
                <div class="col-header">
                    <h3 class="col-title"><i class="fas fa-circle text-success fs-6"></i> Đang Vận Chuyển</h3>
                    <span class="badge bg-secondary rounded-pill">{{ count($shippedOrders) }}</span>
                </div>

                @forelse($shippedOrders as $order)
                    <div class="order-card" style="border-left: 4px solid #10b981;">
                        <div class="order-header">
                            <div>
                                <div class="order-id">#{{ $order->order_number }}</div>
                                <div class="order-time">{{ $order->shipped_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <span class="badge-status badge-shipped">
                                <i class="fas fa-paper-plane"></i> 
                                {{ (isset($order->status) && $order->status === 'shipping') ? 'Đang đi' : 'Đã gửi' }}
                            </span>
                        </div>

                        <div class="order-details mb-0">
                            <div class="detail-row">
                                <span class="detail-label">Khách hàng</span>
                                <span class="detail-value">{{ $order->customer_name }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Tổng thu</span>
                                <span class="detail-value fw-bold text-success">{{ number_format($order->total, 0, ',', '.') }} đ</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-route"></i>
                        <p class="mb-0">Đường truyền trống</p>
                    </div>
                @endforelse
            </div>

        </div> 
        
        <div class="text-center mt-5 mb-3 text-muted" style="font-size: 0.85rem;">
            &copy; 2026 The Library Online &bull; Hệ Thống Quản Lý Nội Bộ
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto-reload every 2 minutes (120000 milliseconds) -->
    <script>
        // Reload the page every 2 minutes
        setInterval(function() {
            location.reload();
        }, 120000);

        // Custom confirmation for cancel order
        function confirmCancelOrder(orderNumber) {
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.id = 'confirmModal';
            modal.tabIndex = -1;
            modal.innerHTML = `
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Xác nhận hủy đơn hàng</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Bạn có chắc chắn muốn hủy đơn hàng này?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Không</button>
                            <button type="button" class="btn btn-danger" id="confirmCancelBtn">Có, hủy đơn hàng</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
            
            const confirmBtn = modal.querySelector('#confirmCancelBtn');
            confirmBtn.addEventListener('click', function() {
                document.getElementById('cancelForm_' + orderNumber).submit();
                bootstrapModal.hide();
            });
            
            modal.addEventListener('hidden.bs.modal', function() {
                modal.remove();
            });
        }
    </script>
</body>
</html>