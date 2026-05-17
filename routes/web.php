
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ChatbotController;
/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ====================== TRANG CHỦ ======================
// Hiển thị danh sách sách
Route::get('/', [BookController::class, 'index'])->name('home');
//chi tiết sách
Route::get('/book/{id}', [BookController::class, 'show'])->name('book.detail');
// API tìm kiếm gợi ý tự động (Autocomplete)
Route::get('/api/search-suggestions', [BookController::class, 'searchSuggestions'])->name('search.suggestions');

// ====================== CHATBOT API (AI GỢI Ý SÁCH) ======================
Route::match(['get', 'post'], '/api/chatbot/message', [ChatbotController::class, 'sendMessage'])->name('chatbot.message');
Route::get('/api/chatbot/recommendations', [ChatbotController::class, 'getRecommendations'])->name('chatbot.recommendations');
Route::get('/api/chatbot/search', [ChatbotController::class, 'searchBooks'])->name('chatbot.search');

// ====================== AUTH (ĐĂNG KÝ / ĐĂNG NHẬP) ======================

// 🔹 Hiển thị form đăng ký
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

// 🔹 Xử lý đăng ký
Route::post('/register', [AuthController::class, 'register'])->name('register.post');


// 🔹 Hiển thị form đăng nhập
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// 🔹 Xử lý đăng nhập
Route::post('/login', [AuthController::class, 'login'])->name('login.post');


// 🔹 Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ====================== QUÊN MẬT KHẨU ======================

// 🔹 Hiển thị form nhập email (QUAN TRỌNG - bạn đang thiếu cái này)
Route::get('/forgot-password', function () {
    return view('forgot-password'); // file: resources/views/forgot-password.blade.php
})->name('password.request');


// 🔹 Gửi OTP về email
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])
    ->name('password.email');


// 🔹 Hiển thị form nhập OTP
Route::get('/verify-otp', function () {
    return view('verify-otp'); // file: resources/views/verify-otp.blade.php
})->name('password.verify');


// 🔹 Xử lý kiểm tra OTP
Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);


// 🔹 Hiển thị form nhập mật khẩu mới
Route::get('/reset-password', function () {
    return view('reset-password'); // file: resources/views/reset-password.blade.php
})->name('reset.form');


// 🔹 Xử lý đổi mật khẩu
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
    ->name('password.update');


// ====================== DASHBOARD ======================

// 🔹 Trang dashboard (chỉ vào khi đã login)
Route::get('/dashboard', function () {
    $orders = \App\Models\Order::where('user_id', auth()->id() ?? 0)
        ->latest()
        ->take(10)
        ->get();

    // Lấy bình luận của người dùng để hiển thị trong dashboard
    $comments = \App\Models\Comment::where('user_id', auth()->id() ?? 0)
        ->latest()
        ->paginate(5);

    return view('dashboard', compact('orders', 'comments'));
})->middleware('auth')->name('dashboard');

// ====================== GIỎ HÀNG & THANH TOÁN ======================
// Cart routes available to guests and authenticated users (add/index/remove/update)
// Checkout and place-order remain protected by auth below.

// ====================== GIỎ HÀNG (Non-admin users only) ======================
// Thêm sản phẩm vào giỏ hàng
Route::get('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add')->middleware(\App\Http\Middleware\PreventAdminShopping::class);

// Hiển thị giỏ hàng
Route::get('/cart', [CartController::class, 'index'])->name('cart.index')->middleware(\App\Http\Middleware\PreventAdminShopping::class);

// Xóa sản phẩm khỏi giỏ hàng
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove')->middleware(\App\Http\Middleware\PreventAdminShopping::class);

// Cập nhật số lượng trong giỏ hàng
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update')->middleware(\App\Http\Middleware\PreventAdminShopping::class);

// (Voucher routes removed) 
Route::get('/gioi-thieu', function () {
    return view('gioi-thieu');
})->name('gioi-thieu');

// Temporary test route to trigger sending the latest order invoice (for debugging mail)
Route::get('/_test-mail', function () {
    $order = \App\Models\Order::latest()->first();
    if (!$order) return response('No orders found', 404);

    try {
        $email = auth()->check() ? auth()->user()->email : ($order->customer_email ?? null);
        if (!$email) return response('No email available to send to', 400);
        \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\InvoiceMail($order));
        // Set a session flash so the front-end toast can display and redirect back to home
        session()->flash('info', 'Mail queued to: ' . $email);
        return redirect('/');
    } catch (\Exception $e) {
        \Log::error('Test mail failed: ' . $e->getMessage());
        session()->flash('error', 'Mail queue failed: ' . $e->getMessage());
        return redirect('/');
    }
});

// Trang liên hệ
Route::get('/lien-he', function () {
    return view('lien-he');
})->name('lien-he');

// Xử lý form liên hệ
Route::post('/contact/send', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string|max:2000',
    ]);

    try {
        $recipient = config('mail.from.address', 'thanhtung020506@gmail.com');
        Mail::to($recipient)->send(new ContactMessage([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
        ]));

        return redirect()->route('lien-he')->with('success', 'Cảm ơn bạn! Tin nhắn đã được gửi.');
    } catch (\Exception $e) {
        \Log::error('Contact mail failed: ' . $e->getMessage());
        return redirect()->route('lien-he')->with('error', 'Có lỗi khi gửi mail. Vui lòng thử lại sau.');
    }
})->name('contact.send');

// ====================== PROFILE ======================
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [\App\Http\Controllers\ProfileController::class, 'changePassword'])->name('profile.changePassword');
    Route::post('/profile/upload-avatar', [\App\Http\Controllers\ProfileController::class, 'uploadAvatar'])->name('profile.uploadAvatar');
    Route::delete('/profile/delete-avatar', [\App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.deleteAvatar');
});

// Avatar serve
Route::get('/avatar/{filename}', function ($filename) {
    $path = storage_path('app/public/avatars/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->name('avatar.serve');

// ====================== CHECKOUT & ORDERS (Non-admin users only) ======================
Route::middleware(['auth', \App\Http\Middleware\PreventAdminShopping::class])->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [CartController::class, 'placeOrder'])->name('place.order');

    // Orders management (requires auth)
    Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/status', [App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/{id}/mark-received', [App\Http\Controllers\OrderController::class, 'markAsReceived'])->name('orders.markReceived');
    Route::delete('/orders/{id}', [App\Http\Controllers\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::delete('/orders/{id}/completed', [App\Http\Controllers\OrderController::class, 'destroyCompleted'])->name('orders.destroyCompleted');
});

// ====================== COMMENTS (Bình luận - accessible to all authenticated users) ======================
Route::middleware('auth')->group(function () {
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{id}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/my-comments', [CommentController::class, 'myComments'])->name('comments.myComments');
});

// ====================== ADMIN (Quản lý sách) ======================
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/orders/{id}/cancel', [AdminDashboardController::class, 'cancelOrder'])->name('orders.cancel');

        Route::get('/books', [AdminBookController::class, 'index'])->name('books.index');
        Route::get('/books/create', [AdminBookController::class, 'create'])->name('books.create');
        Route::post('/books', [AdminBookController::class, 'store'])->name('books.store');
        Route::get('/books/{id}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{id}', [AdminBookController::class, 'update'])->name('books.update');
        Route::delete('/books/{id}', [AdminBookController::class, 'destroy'])->name('books.destroy');

        // Categories management
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        // Users management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{id}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggleAdmin');
    });

// ====================== EMPLOYEE (Nhân viên) ======================
Route::middleware(['auth', \App\Http\Middleware\EmployeeMiddleware::class])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\EmployeeController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders/{id}', [\App\Http\Controllers\EmployeeController::class, 'showOrder'])->name('order.show');
        Route::post('/orders/{id}/confirm', [\App\Http\Controllers\EmployeeController::class, 'confirmOrder'])->name('confirm-order');
        Route::post('/orders/{id}/ship', [\App\Http\Controllers\EmployeeController::class, 'shipOrder'])->name('ship-order');
        Route::post('/orders/{id}/cancel', [\App\Http\Controllers\EmployeeController::class, 'cancelOrder'])->name('cancel-order');
    });

