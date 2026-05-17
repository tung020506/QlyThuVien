<div style="font-family: Arial, sans-serif; max-width: 700px; margin: 0 auto; background-color: #f9f9f9; padding: 20px; border-radius: 8px;">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="margin: 0; font-size: 28px; letter-spacing: 1px;">THE<span style="color: #f59e0b;">LIBRARY</span>.</h1>
        <p style="margin: 10px 0 0 0; font-size: 14px;">Nhà Sách Trực Tuyến</p>
    </div>

    <!-- Content -->
    <div style="background: #fff; padding: 30px; border-radius: 0 0 8px 8px;">
        <!-- Greeting -->
        <h2 style="color: #0f172a; margin-top: 0;">Đơn hàng của bạn đã được gửi đi! 🚚</h2>
        <p style="color: #555; line-height: 1.6;">
            Xin chào <strong>{{ $customerName }}</strong>,<br>
            Chúng tôi vui mừng thông báo rằng đơn hàng của bạn đã được đóng gói và sẽ sớm được giao đến tay bạn!
        </p>

        <!-- Order Info -->
        <div style="background: #d1e7dd; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #0f5132;">
            <h3 style="color: #0f5132; margin-top: 0;">Thông tin đơn hàng</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px; color: #0f5132; font-weight: bold;">Mã đơn hàng:</td>
                    <td style="padding: 8px; color: #0f5132;">#{{ $order->order_number ?? $order->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; color: #0f5132; font-weight: bold;">Ngày gửi:</td>
                    <td style="padding: 8px; color: #0f5132;">{{ $order->shipped_at?->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; color: #0f5132; font-weight: bold;">Trạng thái:</td>
                    <td style="padding: 8px; color: #0f5132; font-weight: bold;">✓ Đã gửi đi</td>
                </tr>
            </table>
        </div>

        <!-- Delivery Info -->
        <div style="margin: 20px 0;">
            <h3 style="color: #0f172a; font-size: 16px; border-bottom: 2px solid #f59e0b; padding-bottom: 10px;">Thông tin giao hàng</h3>
            <p style="margin: 10px 0; color: #555;">
                <strong>Người nhận:</strong> {{ $customerName }}<br>
                <strong>Số điện thoại:</strong> {{ $customerPhone }}<br>
                <strong>Địa chỉ giao hàng:</strong> {{ $customerAddress }}<br>
                <strong>Email liên hệ:</strong> {{ $customerEmail }}
            </p>
        </div>

        <!-- What's Next -->
        <div style="background: #e8f5e9; padding: 20px; border-radius: 8px; border-left: 4px solid #4caf50; margin: 20px 0;">
            <h3 style="color: #2e7d32; margin-top: 0;">Tiếp theo là gì?</h3>
            <ul style="color: #2e7d32; margin: 10px 0; padding-left: 20px;">
                <li>Vui lòng chuẩn bị để nhận hàng trong những ngày tới</li>
                <li>Kiểm tra số điện thoại của bạn để tìm hiểu thêm thông tin giao hàng</li>
                <li>Nếu có bất kỳ vấn đề nào, hãy liên hệ với chúng tôi ngay lập tức</li>
            </ul>
        </div>

        <!-- Order Summary -->
        <div style="margin: 20px 0;">
            <h3 style="color: #0f172a; font-size: 16px; border-bottom: 2px solid #f59e0b; padding-bottom: 10px;">Tóm tắt đơn hàng</h3>
            <div style="background: #f5f5f5; padding: 15px; border-radius: 8px; margin-top: 15px;">
                <p style="margin: 5px 0; color: #555;">
                    <strong>Số lượng sản phẩm:</strong> 
                    @php 
                        $totalQty = 0;
                        if(is_array($order->items)){
                            foreach($order->items as $it){
                                $totalQty += $it['quantity'] ?? 1;
                            }
                        }
                    @endphp
                    {{ $totalQty }}
                </p>
                <p style="margin: 5px 0; color: #555;">
                    <strong>Tổng cộng:</strong> {{ number_format($order->total, 0, ',', '.') }}đ
                </p>
            </div>
        </div>

        <!-- Contact Info -->
        <div style="text-align: center; padding: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;">
            <p style="margin: 5px 0;">
                Nếu bạn có câu hỏi hoặc cần hỗ trợ, vui lòng liên hệ với chúng tôi<br>
                📧 thanhtung020506@gmail.com | 📱 0123456789
            </p>
        </div>
    </div>

    <!-- Footer -->
    <div style="text-align: center; padding: 15px; color: #999; font-size: 12px;">
        <p style="margin: 5px 0;">© 2026 The Library. Bảo lưu mọi quyền.</p>
        <p style="margin: 5px 0;">Cảm ơn bạn đã là khách hàng tin tưởng của chúng tôi!</p>
    </div>
</div>
