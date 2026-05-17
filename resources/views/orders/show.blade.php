{{--
    View: Chi tiết đơn hàng
    Mô tả: Hiển thị thông tin hoá đơn sau khi khách hoàn tất đặt hàng.
    - File này được redirect tới sau khi `CartController::placeOrder` trả về thành công
    - Nội dung bao gồm: mã đơn, trạng thái, thông tin nhận hàng, danh sách sản phẩm và tổng tiền
--}}
@extends('layout')

@section('content')
<div class="container" style="max-width:960px;margin:40px auto;">
    <div class="box-card">
        <h2>Chi tiết đơn hàng</h2>
        <p>Mã đơn hàng: <strong>#{{ $order->order_number ?? $order->id }}</strong></p>
        <p>Trạng thái: <strong>{{ $order->status }}</strong></p>
        <p>Ngày: <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong></p>

        <h4>Thông tin nhận hàng</h4>
        <p><strong>{{ $order->customer_name }}</strong></p>
        <p>{{ $order->phone }} • {{ $order->customer_email }}</p>
        <p>{{ $order->address }}</p>

        <h4>Chi tiết sản phẩm</h4>
        <table style="width:100%;border-collapse:collapse;margin-top:12px;">
            <thead>
                <tr style="background:#f5f5f5;padding:8px;">
                    <th style="text-align:left;padding:8px;">Sản phẩm</th>
                    <th style="text-align:center;padding:8px;">Số lượng</th>
                    <th style="text-align:right;padding:8px;">Giá</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items ?? [] as $it)
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:8px;">{{ $it['title'] ?? $it['name'] ?? 'Sản phẩm' }}</td>
                        <td style="padding:8px;text-align:center;">{{ $it['quantity'] ?? 1 }}</td>
                        <td style="padding:8px;text-align:right;">{{ number_format($it['price'] ?? 0,0,',','.') }}đ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:16px;text-align:right;">
            <p>Tổng cộng: <strong style="font-size:18px;color:#f59e0b;">{{ number_format($order->total,0,',','.') }}đ</strong></p>
        </div>

        <div style="margin-top:20px;display:flex;gap:8px;justify-content:flex-end;">
            <a href="/" class="btn-outline-primary">Tiếp tục mua sắm</a>
            <a href="{{ route('orders.index') }}" class="btn-outline-primary">Xem đơn của tôi</a>
        </div>
    </div>
</div>
@endsection
