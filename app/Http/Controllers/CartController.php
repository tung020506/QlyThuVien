<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class CartController extends Controller
{
    /**
     * Hiển thị nội dung giỏ hàng cho người dùng.
     * Lấy dữ liệu từ DB nếu user đã đăng nhập, còn không thì lấy từ session.
     *
     * @return \Illuminate\Contracts\View\View
     */
    // Hiển thị giỏ hàng
    public function index()
    {
    // Nếu user đã đăng nhập thì lấy giỏ hàng từ DB (persisted),
    // còn nếu chưa đăng nhập thì dùng session.
        if (auth()->check()) {
            $dbCarts = \App\Models\Cart::where('user_id', auth()->id())->get();
            // mapWithKeys để key collection bằng book_id, dùng để form xóa/update chính xác
            $carts = $dbCarts->mapWithKeys(function ($c) {
                $book = \App\Models\Book::find($c->book_id);
                $price = $book->price ?? 0;
                // nếu dữ liệu chưa chuẩn (lưu dạng nhỏ như 100) thì nhân bổ sung
                if ($price > 0 && $price < 1000) {
                    $price = $price * 1000;
                }

                return [$c->book_id => [
                    'name' => $book->title ?? '',
                    'price' => $price,
                    'image' => $book->cover_image ?? '',
                    'quantity' => $c->quantity ?? 1,
                ]];
            });
        } else {
            $sessionCart = session()->get('cart', []);
            // override session-stored price with current book price (if available)
            $carts = collect($sessionCart)->mapWithKeys(function ($item, $bookId) {
                $book = \App\Models\Book::find($bookId);
                if ($book) {
                    $price = $book->price ?? ($item['price'] ?? 0);
                    if ($price > 0 && $price < 1000) {
                        $price = $price * 1000;
                    }
                    $item['price'] = $price;
                    $item['name'] = $item['name'] ?? ($book->title ?? '');
                    $item['image'] = $item['image'] ?? ($book->cover_image ?? '');
                } else {
                    // ensure session-stored price is normalized too
                    $price = $item['price'] ?? 0;
                    if ($price > 0 && $price < 1000) {
                        $price = $price * 1000;
                    }
                    $item['price'] = $price;
                }

                return [$bookId => $item];
            });
        }

    return view('index', compact('carts'));
    }

    /**
     * Thêm một quyển sách vào giỏ hàng.
     * Nếu user đã đăng nhập thì lưu vào DB, nếu không thì lưu trong session.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    // Thêm sản phẩm vào giỏ
    public function add($id, Request $request)
    {
        $book = Book::findOrFail($id);
        $quantity = $request->input('quantity', 1);
        $quantity = (int) $quantity;
        
        // Validate quantity
        if ($quantity < 1) $quantity = 1;
        if ($quantity > 30) $quantity = 30;

        // Kiểm tra số lượng có sẵn
        if (!$book->available || $book->available <= 0) {
            // Nếu sách đang cập nhật (status là updating hoặc chưa hoàn thành)
            if (strtolower($book->status) === 'updating' || strtolower($book->status) === 'cập nhật') {
                return redirect()->back()->with('error', 'Sách này hiện đang cập nhật. Vui lòng quay lại sau!');
            }
            return redirect()->back()->with('error', 'Sản phẩm này hiện không có sẵn.');
        }

        // Nếu user đã đăng nhập thì lưu vào DB, ngược lại lưu vào session
        if (auth()->check()) {
            $userId = auth()->id();
            
            // Tính tổng số lượng hiện tại trong giỏ
            $totalQty = \App\Models\Cart::where('user_id', $userId)->sum('quantity');
            
            // Kiểm tra limit 30 cuốn
            if ($totalQty + $quantity > 30) {
                return redirect()->back()->with('error', 'Bạn không thể thêm quá 30 cuốn sách. Vui lòng liên hệ chúng tôi để được giá tốt nhất!');
            }
            
            $cart = \App\Models\Cart::where('user_id', $userId)
                ->where('book_id', $id)
                ->first();

            if ($cart) {
                // Kiểm tra nếu tăng sẽ vượt 30
                if ($cart->quantity + $quantity > 30) {
                    return redirect()->back()->with('error', 'Bạn không thể thêm quá 30 cuốn sách. Vui lòng liên hệ chúng tôi để được giá tốt nhất!');
                }
                
                // Kiểm tra không được vượt số lượng có sẵn
                if ($cart->quantity + $quantity > $book->available) {
                    return redirect()->back()->with('error', 'Số lượng sách này chỉ còn ' . ($book->available - $cart->quantity) . ' cuốn.');
                }
                
                $cart->quantity += $quantity;
                $cart->save();
            } else {
                // Kiểm tra không được vượt số lượng có sẵn
                if ($quantity > $book->available) {
                    return redirect()->back()->with('error', 'Số lượng sách này chỉ còn ' . $book->available . ' cuốn.');
                }
                
                \App\Models\Cart::create([
                    'user_id' => $userId,
                    'book_id' => $id,
                    'quantity' => $quantity,
                ]);
            }

            return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng!');
        }

        // guest -> session
        $cart = session()->get('cart', []);
        
        // Tính tổng số lượng hiện tại
        $totalQty = collect($cart)->sum('quantity');
        
        if ($totalQty + $quantity > 30) {
            return redirect()->back()->with('error', 'Bạn không thể thêm quá 30 cuốn sách. Vui lòng liên hệ chúng tôi để được giá tốt nhất!');
        }

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] + $quantity > 30) {
                return redirect()->back()->with('error', 'Bạn không thể thêm quá 30 cuốn sách. Vui lòng liên hệ chúng tôi để được giá tốt nhất!');
            }
            if ($cart[$id]['quantity'] + $quantity > $book->available) {
                return redirect()->back()->with('error', 'Số lượng sách này chỉ còn ' . ($book->available - $cart[$id]['quantity']) . ' cuốn.');
            }
            $cart[$id]['quantity'] += $quantity;
        } else {
            if ($quantity > $book->available) {
                return redirect()->back()->with('error', 'Số lượng sách này chỉ còn ' . $book->available . ' cuốn.');
            }
            
            $cart[$id] = [
                "name" => $book->title,
                "price" => $book->price,
                "image" => $book->cover_image,
                "quantity" => $quantity
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng!');
    }
    /**
     * Xóa một sản phẩm khỏi giỏ hàng (DB hoặc session tuỳ trạng thái đăng nhập).
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    // xóa sản phẩm khỏi giỏ hàng
    public function remove($id)
{
        // Nếu đã đăng nhập thì xóa record trong DB, ngược lại xóa trong session
        if (auth()->check()) {
            $userId = auth()->id();
            \App\Models\Cart::where('user_id', $userId)
                ->where('book_id', $id)
                ->delete();

            return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
}
    /**
     * Hiển thị trang thanh toán và tính tổng đơn hàng từ giỏ.
     * Lấy dữ liệu từ DB nếu user đã đăng nhập, còn không thì lấy từ session.
     *
     * @return \Illuminate\Contracts\View\View
     */
    // Hiển thị trang thanh toán
    public function checkout()
    {
    // Kiểm tra nếu admin có đơn hàng chờ xác nhận thì không cho thanh toán
    if (auth()->check() && auth()->user()->is_admin) {
        $pendingOrder = \App\Models\Order::where('user_id', auth()->id())
            ->where('confirmation_status', 'pending')
            ->exists();
        
        if ($pendingOrder) {
            return redirect()->back()->with('error', 'Admin chỉ có thể có 1 đơn hàng đang chờ xác nhận. Vui lòng chờ nhân viên xác nhận đơn hàng trước.');
        }
    }

    $total = 0;

    if (auth()->check()) {
        $dbCarts = \App\Models\Cart::where('user_id', auth()->id())->get();
        $cart = $dbCarts->map(function ($c) use (&$total) {
            $book = \App\Models\Book::find($c->book_id);
            $price = $book->price ?? 0;
            if ($price > 0 && $price < 1000) {
                $price = $price * 1000;
            }
            $qty = $c->quantity ?? 1;
            $total += $price * $qty;
            return [
                'book_id' => $c->book_id,
                'name' => $book->title ?? '',
                'price' => $price,
                'image' => $book->cover_image ?? '',
                'quantity' => $qty,
            ];
        })->toArray();
    } else {
        $sessionCart = session()->get('cart', []);
        $cart = [];
        foreach ($sessionCart as $bookId => $item) {
            $price = $item['price'] ?? 0;
            if ($price > 0 && $price < 1000) {
                $price = $price * 1000;
            }
            $qty = isset($item['quantity']) ? (int) $item['quantity'] : 1;
            $total += $price * $qty;
            $cart[] = [
                'book_id' => $bookId,
                'name' => $item['name'] ?? '',
                'price' => $price,
                'image' => $item['image'] ?? '',
                'quantity' => $qty,
            ];
        }
    }

    return view('checkout', compact('cart', 'total'));
}
    /**
     * Xử lý tạo đơn hàng từ giỏ, lưu vào DB và xoá giỏ hàng sau khi lưu.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    // Xử lý đặt hàng
    public function placeOrder(Request $request)
    {
    $payment = $request->input('payment_method');
    $name = $request->input('name');
    $phone = $request->input('phone');
    $address = $request->input('address');

    // Prefer authenticated user's account email when available
    if (auth()->check()) {
        $email = auth()->user()->email;
    } else {
        $email = $request->input('email');
    }

    // Build items and total
    $items = [];
    $total = 0;

        if (auth()->check()) {
        $dbCarts = \App\Models\Cart::where('user_id', auth()->id())->get();
        foreach ($dbCarts as $c) {
            $book = \App\Models\Book::find($c->book_id);
            if (!$book) continue;
            $price = $book->price ?? 0;
            if ($price > 0 && $price < 1000) $price = $price * 1000;
            $qty = $c->quantity ?? 1;
            $items[] = [
                'book_id' => $c->book_id,
                'title' => $book->title ?? '',
                'price' => $price,
                'quantity' => $qty,
                'image' => $book->cover_image ?? '',
            ];
            $total += $price * $qty;
        }
        } else {
        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $bookId => $it) {
            $book = \App\Models\Book::find($bookId);
            $price = $it['price'] ?? ($book->price ?? 0);
            if ($price > 0 && $price < 1000) $price = $price * 1000;
            $qty = isset($it['quantity']) ? (int)$it['quantity'] : 1;
            $items[] = [
                'book_id' => $bookId,
                'title' => $it['name'] ?? ($book->title ?? ''),
                'price' => $price,
                'quantity' => $qty,
                'image' => $it['image'] ?? ($book->cover_image ?? ''),
            ];
            $total += $price * $qty;
        }
    }

    // Save order
    try {
        $order = \App\Models\Order::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'items' => $items,
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $payment,
            'customer_name' => $name,
            'customer_email' => $email,
            'phone' => $phone,
            'address' => $address,
        ]);

        // Update user info if authenticated
        if (auth()->check()) {
            auth()->user()->update([
                'phone' => $phone,
                'address' => $address,
            ]);
        }

        // Giảm số lượng sách sau khi đặt hàng thành công (cập nhật cho tất cả items)
        foreach ($items as $it) {
            $b = \App\Models\Book::find($it['book_id']);
            if ($b) {
                $qtyOrdered = isset($it['quantity']) ? (int) $it['quantity'] : 0;
                $newQuantity = max(0, ($b->quantity ?? 0) - $qtyOrdered);
                $newAvailable = max(0, ($b->available ?? 0) - $qtyOrdered);
                $b->update([
                    'quantity' => $newQuantity,
                    'available' => $newAvailable,
                ]);
            }
        }

        // Send invoice email once
        try {
            \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\InvoiceMail($order));
            \Log::info('Invoice email sent', ['order_id' => $order->id, 'email' => $email]);
        } catch (\Exception $mailError) {
            \Log::warning('Failed to send invoice email: ' . $mailError->getMessage(), ['order_id' => $order->id ?? null, 'email' => $email]);
        }
    } catch (\Exception $e) {
        \Log::error('Order save failed: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Có lỗi khi lưu đơn hàng.');
    }

    // Clear cart
    if (auth()->check()) {
        \App\Models\Cart::where('user_id', auth()->id())->delete();
    } else {
        session()->forget('cart');
    }

    return redirect('/')->with('success', 'Đặt hàng thành công! Cảm ơn bạn đã mua hàng.'); 
}

    /**
     * Cập nhật số lượng cho một mục trong giỏ hàng (DB hoặc session).
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $qty = (int) $request->input('quantity', 1);
        if ($qty < 0) {
            $qty = 0;
        }

        // If quantity is zero -> remove the item
        if ($qty === 0) {
            if (auth()->check()) {
                \App\Models\Cart::where('user_id', auth()->id())
                    ->where('book_id', $id)
                    ->delete();
            } else {
                $cart = session()->get('cart', []);
                if (isset($cart[$id])) {
                    unset($cart[$id]);
                    session()->put('cart', $cart);
                }
            }

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['success' => true, 'removed' => true]);
            }

            return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        }

        // Kiểm tra số lượng có sẵn
        if ($qty > $book->available) {
            $msg = 'Số lượng sách này chỉ còn ' . $book->available . ' cuốn.';
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['success' => false, 'error' => $msg], 400);
            }
            return redirect()->back()->with('error', $msg);
        }

        if (auth()->check()) {
            $userId = auth()->id();
            
            // Tính tổng số lượng, trừ mợc hiện tại
            $currentCart = \App\Models\Cart::where('user_id', $userId)
                ->where('book_id', $id)
                ->first();
            
            $totalQty = \App\Models\Cart::where('user_id', $userId)->sum('quantity');
            $totalQty -= ($currentCart->quantity ?? 0); // Trừ số lượng hiện tại
            $totalQty += $qty; // Thêm số lượng mới
            
            // Kiểm tra limit 30
            if ($totalQty > 30) {
                $msg = 'Bạn không thể thêm quá 30 cuốn sách. Vui lòng liên hệ chúng tôi để được giá tốt nhất!';
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'error' => $msg], 400);
                }
                return redirect()->back()->with('error', $msg);
            }
            
            $cart = \App\Models\Cart::where('user_id', $userId)
                ->where('book_id', $id)
                ->first();

            if ($cart) {
                $cart->quantity = $qty;
                $cart->save();
            }
        } else {
            $cart = session()->get('cart', []);
            
            // Tính tổng cho session
            $totalQty = collect($cart)->sum('quantity');
            $totalQty -= ($cart[$id]['quantity'] ?? 0);
            $totalQty += $qty;
            
            if ($totalQty > 30) {
                $msg = 'Bạn không thể thêm quá 30 cuốn sách. Vui lòng liên hệ chúng tôi để được giá tốt nhất!';
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'error' => $msg], 400);
                }
                return redirect()->back()->with('error', $msg);
            }
            
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = $qty;
                session()->put('cart', $cart);
            }
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công');
    }


        /**
         * Thêm sách vào giỏ cho user đã đăng nhập (route hỗ trợ hành vi riêng).
         * Nếu chưa đăng nhập sẽ redirect tới trang login.
         *
         * @param  int  $bookId
         * @return \Illuminate\Http\RedirectResponse
         */
     public function addToCart($bookId)
    {
    $userId = auth()->id();

    if (!$userId) {
        return redirect()->route('login');
    }

    $cart = \App\Models\Cart::where('user_id', $userId)
        ->where('book_id', $bookId)
        ->first();

    if ($cart) {
        $cart->quantity += 1;
        $cart->save();
    } else {
        \App\Models\Cart::create([
            'user_id' => $userId,
            'book_id' => $bookId,
            'quantity' => 1
        ]);
    }

    return back()->with('success', 'Đã thêm vào giỏ hàng');
}
}