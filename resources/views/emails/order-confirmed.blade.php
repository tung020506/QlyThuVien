<div style="font-family: Arial, sans-serif; max-width: 700px; margin: 0 auto; background-color: #f9f9f9; padding: 20px; border-radius: 8px;">
    <!-- Header (giống emails.invoice / emails.shipping-notification) -->
    <div style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="margin: 0; font-size: 28px; letter-spacing: 1px;">THE<span style="color: #f59e0b;">LIBRARY</span>.</h1>
        <p style="margin: 10px 0 0 0; font-size: 14px;">Nhà Sách Trực Tuyến</p>
    </div>

    <!-- Content -->
    <div style="background: #fff; padding: 30px; border-radius: 0 0 8px 8px;">
        <!-- Greeting -->
        <h2 style="color: #0f172a; margin-top: 0;">Đơn hàng của bạn đã được xác nhận ✅</h2>
        <p style="color: #555; line-height: 1.6;">
            Xin chào <strong>{{ $customerName }}</strong>,<br>
            Đơn hàng của bạn đã được nhân viên xác nhận thành công. Chúng tôi sẽ tiến hành xử lý và chuyển sang bước giao hàng sớm nhất.
        </p>

        <!-- Order Info (same style as invoice) -->
        <div style="background: #f5f5f5; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px; color: #666; font-weight: bold;">Mã đơn hàng:</td>
                    <td style="padding: 8px; color: #333;">#{{ $order->order_number ?? $order->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; color: #666; font-weight: bold;">Ngày đặt hàng:</td>
                    <td style="padding: 8px; color: #333;">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; color: #666; font-weight: bold;">Trạng thái:</td>
                    <td style="padding: 8px; color: #f59e0b; font-weight: bold;">Đã xác nhận</td>
                </tr>
            </table>
        </div>

        <!-- Shipping Info -->
        <div style="margin: 20px 0;">
            <h3 style="color: #0f172a; font-size: 16px; border-bottom: 2px solid #f59e0b; padding-bottom: 10px;">Thông tin giao hàng</h3>
            <p style="margin: 10px 0; color: #555;">
                <strong>Tên người nhận:</strong> {{ $customerName }}<br>
                <strong>Số điện thoại:</strong> {{ $customerPhone }}<br>
                <strong>Email liên hệ:</strong> {{ $customerEmail }}<br>
                <strong>Địa chỉ:</strong> {{ $customerAddress }}
            </p>
        </div>

        <!-- Summary note (match invoice) -->
        <div style="background: #e8f5e9; padding: 15px; border-radius: 8px; border-left: 4px solid #4caf50; margin: 20px 0;">
            <p style="margin: 0; color: #2e7d32; font-size: 14px;">
                ✓ Đơn hàng của bạn đã được xác nhận. Chúng tôi sẽ thông báo khi đơn hàng được chuyển sang trạng thái giao hàng.
            </p>
        </div>

        <!-- Contact Info -->
        <div style="text-align: center; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;">
            <p style="margin: 5px 0;">
                Nếu bạn có câu hỏi, vui lòng liên hệ với chúng tôi<br>
                📧 thanhtung020506@gmail.com | 📱 0123456789
            </p>
        </div>
    </div>

    <!-- Footer -->
    <div style="text-align: center; padding: 15px; color: #999; font-size: 12px;">
        <p style="margin: 5px 0;">© 2026 The Library. Bảo lưu mọi quyền.</p>
    </div>
</div>
