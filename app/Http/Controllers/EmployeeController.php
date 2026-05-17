<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Book;

class EmployeeController extends Controller
{
    // Controller dành cho trang dashboard của nhân viên (quản lý đơn hàng)
    // Bao gồm các hành động: xem dashboard, xem chi tiết đơn, xác nhận, gửi hàng, hủy đơn
    // Các trường trạng thái liên quan trên model Order:
    // - confirmation_status: 'pending' | 'confirmed' | 'shipped' | 'cancelled'
    // - status: trạng thái mô tả tiến trình ('shipping' dùng để hiện "Đang Gửi")
    // - is_shipped: boolean (đánh dấu đã bắt đầu gửi)
    
    /**
     * Hiển thị dashboard nhân viên với danh sách đơn hàng chờ xác nhận
     */
    public function dashboard()
    {
        $pendingOrders = Order::where('confirmation_status', 'pending')
            ->latest()
            ->paginate(10);

        $confirmedOrders = Order::where('confirmation_status', 'confirmed')
            ->where('is_shipped', false)
            ->latest()
            ->paginate(10);

        $shippedOrders = Order::where('confirmation_status', 'shipped')
            ->where('is_shipped', true)
            ->latest()
            ->take(10)
            ->get();

        return view('employee.dashboard', compact('pendingOrders', 'confirmedOrders', 'shippedOrders'));
    }

    /**
     * Hiển thị chi tiết đơn hàng để xác nhận
     */
    public function showOrder($id)
    {
        $order = Order::findOrFail($id);

        return view('employee.order-detail', compact('order'));
    }

    /**
     * Xác nhận đơn hàng (nhân viên)
     * Gửi email thông báo cho khách hàng
     */
    public function confirmOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->confirmation_status !== 'pending') {
            return redirect()->back()->with('error', 'Đơn hàng này đã được xác nhận.');
        }

        try {
            $order->update([
                'confirmation_status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            // Gửi email thông báo cho khách hàng rằng đơn đã được xác nhận
            try {
                if (!empty($order->customer_email)) {
                    \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderConfirmedMail($order));
                }
            } catch (\Exception $mailEx) {
                \Log::warning('Failed to send order confirmation email: ' . $mailEx->getMessage(), ['order_id' => $order->id]);
            }

            return redirect()->route('employee.dashboard')->with('success', 'Xác nhận đơn hàng thành công! Thông báo đã được gửi đến khách hàng.');
        } catch (\Exception $e) {
            \Log::error('Order confirmation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi xác nhận đơn hàng.');
        }
    }

    /**
     * Gửi hàng (nhân viên)
     */
    public function shipOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->confirmation_status !== 'confirmed') {
            return redirect()->back()->with('error', 'Đơn hàng phải được xác nhận trước.');
        }

        if ($order->is_shipped) {
            return redirect()->back()->with('error', 'Đơn hàng này đã được gửi.');
        }

        try {
            // Khi nhân viên bấm gửi hàng: đánh dấu đã bắt đầu gửi (is_shipped=true),
            // đặt shipped_at để lưu thời điểm bắt đầu gửi và set 'status' = 'shipping'
            // (dùng để hiển thị "Đang Gửi" trên UI). confirmation_status đổi thành 'shipped'.
            $order->update([
                'is_shipped' => true,
                'shipped_at' => now(),
                'status' => 'shipping',
                'confirmation_status' => 'shipped',
            ]);

            // Send shipping notification email
            try {
                if ($order->customer_email) {
                    \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\ShippingNotificationMail($order));
                }
            } catch (\Exception $mailError) {
                \Log::warning('Failed to send shipping notification email: ' . $mailError->getMessage());
            }

            return redirect()->route('employee.dashboard')->with('success', 'Gửi hàng thành công! Email thông báo vận chuyển đã được gửi đến khách hàng.');
        } catch (\Exception $e) {
            \Log::error('Order shipment failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi gửi hàng.');
        }
    }

    /**
     * Hủy đơn hàng (chỉ khi chưa gửi) - Cần thông báo cho khách
     */
    public function cancelOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->is_shipped) {
            return redirect()->back()->with('error', 'Không thể hủy đơn hàng đã gửi.');
        }

        try {
            $order->update([
                'confirmation_status' => 'cancelled',
                'status' => 'cancelled',
            ]);

            // Hoàn lại số lượng sách
            if ($order->items) {
                foreach ($order->items as $item) {
                    $book = Book::find($item['book_id']);
                    if ($book) {
                        $book->increment('quantity', $item['quantity']);
                        $book->increment('available', $item['quantity']);
                    }
                }
            }

            // Gửi email thông báo hủy đơn cho khách hàng
            try {
                if ($order->customer_email) {
                    \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderCancellationMail($order));
                }
            } catch (\Exception $mailError) {
                \Log::warning('Failed to send order cancellation email: ' . $mailError->getMessage());
            }

            return redirect()->route('employee.dashboard')->with('success', 'Hủy đơn hàng thành công! Thông báo đã được gửi đến khách hàng.');
        } catch (\Exception $e) {
            \Log::error('Order cancellation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi hủy đơn hàng.');
        }
    }
}
