<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    // ==================== ĐĂNG KÝ ====================
    /**
     * Hiển thị form đăng ký tài khoản.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showRegisterForm()
    {
        return view('register');
    }

    /**
     * Xử lý đăng ký tài khoản mới, xác thực dữ liệu và đăng nhập tự động.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->mergeSessionCartToDB();

        // Send welcome email synchronously to the newly registered user
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
        } catch (\Exception $e) {
            \Log::warning('Failed to send WelcomeMail on registration: ' . $e->getMessage(), ['email' => $user->email]);
        }

        return redirect('/')
            ->with('success', 'Đăng ký tài khoản thành công! Chào mừng bạn đến với Nhà Sách Online của chúng tôi.');
    }

    // ==================== ĐĂNG NHẬP ====================
    /**
     * Hiển thị form đăng nhập.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Xử lý đăng nhập người dùng và gộp giỏ hàng từ session vào DB nếu cần.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $this->mergeSessionCartToDB();

            return redirect('/')
                ->with('success', 'Đăng nhập thành công! Chào mừng bạn quay trở lại, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng.',
        ])->onlyInput('email');
    }

    /**
     * Gộp các mục giỏ hàng lưu trong session vào giỏ hàng trên DB của người dùng đã đăng nhập.
     * Sau khi gộp xong sẽ xóa giỏ hàng trong session để tránh trùng lặp.
     *
     * @return void
     */
    private function mergeSessionCartToDB()
    {
        $userId = auth()->id();
        if (!$userId) {
            return;
        }

        $sessionCart = session()->get('cart', []);
        if (empty($sessionCart)) {
            return;
        }

        foreach ($sessionCart as $bookId => $item) {
            $quantity = isset($item['quantity']) ? (int) $item['quantity'] : 1;

            $cart = \App\Models\Cart::where('user_id', $userId)
                ->where('book_id', $bookId)
                ->first();

            if ($cart) {
                $cart->quantity += $quantity;
                $cart->save();
            } else {
                \App\Models\Cart::create([
                    'user_id' => $userId,
                    'book_id' => $bookId,
                    'quantity' => $quantity,
                ]);
            }
        }

        session()->forget('cart');
    }

    // ==================== ĐĂNG XUẤT ====================
    /**
     * Đăng xuất người dùng và huỷ session hiện tại.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }


}
