<div style="font-family: Arial, sans-serif; max-width: 700px; margin: 0 auto; background-color: #f9f9f9; padding: 20px; border-radius: 8px;">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="margin: 0; font-size: 28px; letter-spacing: 1px;">THE<span style="color: #f59e0b;">LIBRARY</span>.</h1>
        <p style="margin: 10px 0 0 0; font-size: 14px;">Nhà Sách Trực Tuyến</p>
    </div>

    <!-- Content -->
    <div style="background: #fff; padding: 30px; border-radius: 0 0 8px 8px;">
        <!-- Greeting -->
        <h2 style="color: #0f172a; margin-top: 0;">Cảm ơn bạn đã đặt hàng!</h2>
        <p style="color: #555; line-height: 1.6;">
            Xin chào <strong>{{ $customerName }}</strong>,<br>
            Cảm ơn bạn đã mua hàng từ THE LIBRARY. Đây là hóa đơn chi tiết cho đơn hàng của bạn.
        </p>

        <!-- Order Info -->
        <div style="background: #f5f5f5; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px; color: #666; font-weight: bold;">Mã đơn hàng:</td>
                    <td style="padding: 8px; color: #333;">#{{ $order->order_number ?? $order->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; color: #666; font-weight: bold;">Ngày đặt hàng:</td>
                    <td style="padding: 8px; color: #333;">{{ $orderDate }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; color: #666; font-weight: bold;">Trạng thái:</td>
                    <td style="padding: 8px; color: #f59e0b; font-weight: bold;">
                        @php
                            $statusMap = [
                                'pending' => 'Chờ xác nhận',
                                'confirmed' => 'Đã xác nhận',
                                'shipped' => 'Đã gửi đi',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy',
                            ];
                            $displayStatus = $statusMap[$order->confirmation_status ?? $order->status] ?? 'Chờ xử lý';
                        @endphp
                        {{ $displayStatus }}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Shipping Info -->
        <div style="margin: 20px 0;">
            <h3 style="color: #0f172a; font-size: 16px; border-bottom: 2px solid #f59e0b; padding-bottom: 10px;">Thông tin giao hàng</h3>
            <p style="margin: 10px 0; color: #555;">
                <strong>Tên người nhận:</strong> {{ $customerName }}<br>
                <strong>Số điện thoại:</strong> {{ $customerPhone }}<br>
                <strong>Email:</strong> {{ $customerEmail }}<br>
                <strong>Địa chỉ:</strong> {{ $customerAddress }}
            </p>
        </div>

        <!-- Items -->
        <div style="margin: 20px 0;">
            <h3 style="color: #0f172a; font-size: 16px; border-bottom: 2px solid #f59e0b; padding-bottom: 10px;">Chi tiết sản phẩm</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f5f5f5;">
                        <th style="padding: 10px; text-align: left; color: #333; font-weight: bold;">Tên sách</th>
                        <th style="padding: 10px; text-align: center; color: #333; font-weight: bold;">Số lượng</th>
                        <th style="padding: 10px; text-align: right; color: #333; font-weight: bold;">Giá</th>
                        <th style="padding: 10px; text-align: right; color: #333; font-weight: bold;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px; color: #555;">{{ $item['title'] ?? $item['name'] ?? 'Sản phẩm' }}</td>
                            <td style="padding: 10px; text-align: center; color: #555;">{{ $item['quantity'] ?? 1 }}</td>
                            <td style="padding: 10px; text-align: right; color: #555;">{{ number_format($item['price'], 0, ',', '.') }}đ</td>
                            <td style="padding: 10px; text-align: right; color: #f59e0b; font-weight: bold;">{{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}đ</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 10px; text-align: center; color: #999;">Không có sản phẩm</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Total -->
        <div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: right;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px; text-align: right; color: #666;">Tạm tính:</td>
                    <td style="padding: 8px; text-align: right; color: #333; font-weight: bold;">{{ number_format($total, 0, ',', '.') }}đ</td>
                </tr>
                <tr>
                    <td style="padding: 8px; text-align: right; color: #666;">Phí vận chuyển:</td>
                    <td style="padding: 8px; text-align: right; color: #333;">Miễn phí</td>
                </tr>
                <tr style="border-top: 2px solid #ddd;">
                    <td style="padding: 12px; text-align: right; color: #0f172a; font-size: 18px; font-weight: bold;">Tổng cộng:</td>
                    <td style="padding: 12px; text-align: right; color: #f59e0b; font-size: 20px; font-weight: bold;">{{ number_format($total, 0, ',', '.') }}đ</td>
                </tr>
            </table>
        </div>

        <!-- Footer Note -->
        <div style="background: #e8f5e9; padding: 15px; border-radius: 8px; border-left: 4px solid #4caf50; margin: 20px 0;">
            <p style="margin: 0; color: #2e7d32; font-size: 14px;">
                ✓ Đơn hàng của bạn đang được xử lý. Bạn sẽ nhận được thông báo cập nhật về trạng thái giao hàng sớm nhất.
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
        <p style="margin: 5px 0;">Cảm ơn bạn đã tin tưởng và mua hàng từ chúng tôi!</p>
    </div>
</div>
