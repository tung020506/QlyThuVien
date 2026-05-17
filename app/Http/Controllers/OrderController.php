<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Hiển thị danh sách đơn hàng của người dùng hiện tại.
     *
     * @return \Illuminate\Contracts\View\View
     */
    // Hiển thị danh sách (nếu cần cho admin/user)
    public function index()
    {
        $orders = Order::where('user_id', auth()->id() ?? 0)->latest()->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Hiển thị chi tiết một đơn hàng (chỉ chủ sở hữu được xem).
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\View\View
     */
    // Hiển thị chi tiết đơn hàng
    public function show($id)
    {
        $order = Order::findOrFail($id);
        if ($order->user_id !== (auth()->id() ?? null)) {
            abort(403);
        }
        return view('orders.show', compact('order'));
    }

    /**
     * Xóa một đơn hàng (chỉ chủ sở hữu có quyền xóa, và đơn hàng chưa được gửi).
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    // Xóa đơn hàng (chỉ chủ sở hữu được xóa)
    public function destroy($id)
    {
        $order = Order::find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Đơn hàng không tồn tại.');
        }

        if ($order->user_id !== (auth()->id() ?? null)) {
            return redirect()->back()->with('error', 'Bạn không có quyền xóa đơn này.');
        }

        // Kiểm tra xem đơn hàng đã được gửi chưa
        if ($order->is_shipped) {
            return redirect()->back()->with('error', 'Không thể hủy đơn hàng đã được gửi.');
        }

        try {
            $order->delete();
            return redirect()->back()->with('success', 'Đã xóa đơn hàng.');
        } catch (\Exception $e) {
            \Log::error('Order delete failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Xóa đơn thất bại.');
        }
    }

    /**
     * Đánh dấu đơn hàng là đã nhận được (đưa vào lịch sử)
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAsReceived($id)
    {
        $order = Order::find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Đơn hàng không tồn tại.');
        }

        if ($order->user_id !== (auth()->id() ?? null)) {
            return redirect()->back()->with('error', 'Bạn không có quyền thay đổi đơn này.');
        }

        try {
            $order->update([
                'status' => 'completed',
                'confirmation_status' => 'completed',
                'completed_at' => now(),
            ]);
            return redirect()->back()->with('success', 'Đã đánh dấu Đơn hàng đã nhận được.');
        } catch (\Exception $e) {
            \Log::error('Mark as received failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi khi cập nhật.');
        }
    }

    /**
     * Xóa đơn hàng đã hoàn thành
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroyCompleted($id)
    {
        $order = Order::find($id);
        if (!$order) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Đơn hàng không tồn tại.'], 404);
            }
            return redirect()->back()->with('error', 'Đơn hàng không tồn tại.');
        }

        if ($order->user_id !== (auth()->id() ?? null)) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Bạn không có quyền xóa đơn này.'], 403);
            }
            return redirect()->back()->with('error', 'Bạn không có quyền xóa đơn này.');
        }

        // Chỉ có thể xóa đơn đã hoàn thành
        if ($order->confirmation_status !== 'completed') {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Chỉ có thể xóa đơn hàng đã hoàn thành.'], 400);
            }
            return redirect()->back()->with('error', 'Chỉ có thể xóa đơn hàng đã hoàn thành.');
        }

        try {
            $order->delete();
            if (request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Đã xóa đơn hàng.']);
            }
            return redirect()->back()->with('success', 'Đã xóa đơn hàng.');
        } catch (\Exception $e) {
            \Log::error('Delete completed order failed: ' . $e->getMessage());
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Xóa đơn thất bại.'], 500);
            }
            return redirect()->back()->with('error', 'Xóa đơn thất bại.');
        }
    }
}
