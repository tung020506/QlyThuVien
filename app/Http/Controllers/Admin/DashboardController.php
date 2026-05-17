<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * Hiển thị admin dashboard
     */
    public function index()
    {
        // Lấy dữ liệu từ đầu ngày
        $today = Carbon::today();
        
        // Doanh thu trong ngày
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('confirmation_status', '!=', 'pending')
            ->sum('total');

        // Số lượng đơn hàng trong ngày
        $todayOrderCount = Order::whereDate('created_at', $today)->count();

        // Trạng thái đơn hàng
        $pendingCount = Order::where('confirmation_status', 'pending')->count();
        $confirmedCount = Order::where('confirmation_status', 'confirmed')->count();
        $shippedCount = Order::where('confirmation_status', 'shipped')->count();
        $completedCount = Order::where('confirmation_status', 'completed')->count();

        // Tổng doanh thu toàn bộ
        $totalRevenue = Order::where('confirmation_status', '!=', 'pending')->sum('total');
        
        // Tổng đơn hàng toàn bộ
        $totalOrders = Order::count();

        // Lấy danh sách đơn hàng chưa hoàn thành (không include completed và cancelled)
        $recentOrders = Order::where('confirmation_status', '!=', 'completed')
            ->where('confirmation_status', '!=', 'cancelled')
            ->latest('created_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', [
            'todayRevenue' => $todayRevenue,
            'todayOrderCount' => $todayOrderCount,
            'pendingCount' => $pendingCount,
            'confirmedCount' => $confirmedCount,
            'shippedCount' => $shippedCount,
            'completedCount' => $completedCount,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Hủy đơn hàng
     */
    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);

        // Chỉ có thể hủy đơn hàng chưa hoàn thành
        if ($order->confirmation_status === 'completed') {
            return redirect()->back()->with('error', 'Không thể hủy đơn hàng đã hoàn thành!');
        }

        // Nếu đã hủy rồi, không gửi email lần nữa
        if ($order->confirmation_status === 'cancelled') {
            return redirect()->back()->with('error', 'Đơn hàng này đã bị hủy rồi!');
        }

        // Cập nhật lại số lượng sản phẩm
        if ($order->items && is_array($order->items)) {
            foreach ($order->items as $item) {
                $book = \App\Models\Book::find($item['book_id'] ?? null);
                if ($book) {
                    $quantity = $item['quantity'] ?? 1;
                    $book->update([
                        'quantity' => $book->quantity + $quantity,
                        'available' => $book->available + $quantity,
                    ]);
                }
            }
        }

        // Cập nhật trạng thái đơn hàng thành 'cancelled'
        $order->update([
            'confirmation_status' => 'cancelled',
        ]);

        // Gửi email thông báo hủy đơn cho khách hàng
        try {
            if (!empty($order->customer_email)) {
                \Illuminate\Support\Facades\Mail::to($order->customer_email)->send(new \App\Mail\OrderCancellationMail($order));
            }
        } catch (\Exception $mailError) {
            \Log::warning('Failed to send order cancellation email: ' . $mailError->getMessage());
        }

        return redirect()->back()->with('success', 'Đã hủy đơn hàng thành công! Thông báo đã được gửi đến khách hàng.');
    }
}
