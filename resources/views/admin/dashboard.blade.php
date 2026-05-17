@extends('layouts.admin')

@section('content')
<div class="admin-wrapper">
    <div class="container-fluid py-4">
        
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold text-dark mb-1">Bảng Điều Khiển</h2>
                <p class="text-secondary"><i class="far fa-clock me-1"></i> Cập nhật mới nhất: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
            <button class="btn btn-white shadow-sm border-0 px-4 py-2" style="border-radius: 10px;">
                <i class="fas fa-download me-2 text-primary"></i> Xuất báo cáo
            </button>
        </div>

        <!-- Dashboard Stats -->
        <div class="row g-4">
            <!-- Today Revenue -->
            <div class="col-xl-3 col-md-6">
                <div class="glass-card card-purple">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div class="icon-shape bg-white text-purple shadow-sm">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <span class="badge badge-soft-light">+12%</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-white-50 small mb-1 fw-medium text-uppercase">Doanh thu hôm nay</p>
                            <h3 class="text-white fw-bold mb-0">{{ number_format($todayRevenue ?? 0, 0, ',', '.') }}đ</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today Orders -->
            <div class="col-xl-3 col-md-6">
                <div class="glass-card card-blue">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div class="icon-shape bg-white text-blue shadow-sm">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <span class="badge badge-soft-light">+5 đơn</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-white-50 small mb-1 fw-medium text-uppercase">Đơn hàng mới</p>
                            <h3 class="text-white fw-bold mb-0">{{ $todayOrderCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="col-xl-3 col-md-6">
                <div class="glass-card card-green">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div class="icon-shape bg-white text-green shadow-sm">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <span class="badge badge-soft-light">Tất cả</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-white-50 small mb-1 fw-medium text-uppercase">Tổng doanh thu</p>
                            <h3 class="text-white fw-bold mb-0">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}đ</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="col-xl-3 col-md-6">
                <div class="glass-card card-orange">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between">
                            <div class="icon-shape bg-white text-orange shadow-sm">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <span class="badge badge-soft-light">Hệ thống</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-white-50 small mb-1 fw-medium text-uppercase">Tổng số đơn</p>
                            <h3 class="text-white fw-bold mb-0">{{ $totalOrders ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="mt-5">
            <div class="card" style="border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 20px; border-radius: 20px 20px 0 0;">
                    <h5 style="margin: 0; font-weight: 700;">
                        <i class="fas fa-list me-2"></i> Đơn Hàng Gần Đây
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size: 14px;">
                            <thead style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                                <tr>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Mã Đơn</th>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Tên Khách Hàng</th>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Sản Phẩm</th>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Thời Gian Đặt</th>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Số Tiền</th>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Trạng Thái</th>
                                    <th style="padding: 15px; font-weight: 600; color: #2c3e50;">Hành Động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr style="border-bottom: 1px solid #dee2e6; transition: background-color 0.3s;">
                                    <td style="padding: 15px;">
                                        <span style="background: #e7f3ff; color: #0066cc; padding: 6px 12px; border-radius: 6px; font-weight: 600;">{{ $order->order_number }}</span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <strong>{{ $order->customer_name ?? 'N/A' }}</strong>
                                    </td>
                                    <td style="padding: 15px;">
                                        @if($order->items && is_array($order->items))
                                            <div style="max-width: 250px;">
                                                @foreach($order->items as $item)
                                                    <div style="margin-bottom: 5px;">{{ $item['title'] ?? 'Sản phẩm' }} <strong>x{{ $item['quantity'] ?? 1 }}</strong></div>
                                                @endforeach
                                            </div>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td style="padding: 15px;">
                                        <small style="color: #666;">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td style="padding: 15px;">
                                        <strong style="color: #27ae60;">{{ number_format($order->total ?? 0, 0, ',', '.') }}đ</strong>
                                    </td>
                                    <td style="padding: 15px;">
                                        @php
                                            $statusMap = [
                                                'pending' => ['label' => 'Chờ xác nhận', 'color' => '#ffc107', 'bg' => '#fff3cd'],
                                                'confirmed' => ['label' => 'Đã xác nhận', 'color' => '#0d6efd', 'bg' => '#cfe2ff'],
                                                'completed' => ['label' => 'Hoàn thành', 'color' => '#198754', 'bg' => '#d1e7dd'],
                                            ];
                                            $status = $statusMap[$order->confirmation_status] ?? ['label' => $order->confirmation_status, 'color' => '#6c757d', 'bg' => '#e2e3e5'];
                                        @endphp
                                        <span style="background: {{ $status['bg'] }}; color: {{ $status['color'] }}; padding: 6px 12px; border-radius: 6px; font-weight: 600;">
                                            {{ $status['label'] }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px;">
                                        @if($order->confirmation_status !== 'completed')
                                            <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?');">
                                                @csrf
                                                <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px;" title="Hủy đơn hàng">
                                                    <i class="fas fa-times me-1"></i> Hủy
                                                </button>
                                            </form>
                                        @else
                                            <span style="color: #999; font-size: 12px;">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" style="padding: 20px; text-align: center; color: #999;">
                                        <i class="fas fa-inbox" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                                        Không có đơn hàng nào
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tổng thể */
    .admin-wrapper {
        background-color: #f8f9fe;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }

    /* Card Glassmorphism Style */
    .glass-card {
        border: none;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .glass-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    /* Colors */
    .card-purple { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
    .card-blue { background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%); }
    .card-green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .card-orange { background: linear-gradient(135deg, #ff9966 0%, #ff5e62 100%); }

    /* Icon shape */
    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 20px;
    }

    .text-purple { color: #6a11cb; }
    .text-blue { color: #2193b0; }
    .text-green { color: #11998e; }
    .text-orange { color: #ff9966; }

    /* Badge */
    .badge-soft-light {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        align-self: flex-start;
        font-weight: 500;
    }

    /* Animation cho mượt */
    .row > div {
        animation: fadeInUp 0.6s ease backwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Table Styling */
    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover td {
        color: #2c3e50;
    }
</style>
@endsection
