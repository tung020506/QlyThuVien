<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    /**
     * =========================================
     * BƯỚC 1: GỬI OTP QUA EMAIL
     * =========================================
     */
    public function sendOtp(Request $request)
    {
        // 🔹 Validate email nhập vào
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        // 🔹 Tạo OTP ngẫu nhiên 6 số
        $otp = rand(100000, 999999);

        // 🔹 Lưu OTP vào database (bảng password_resets)
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'created_at' => now()
            ]
        );

        // 🔹 Gửi mail chứa OTP (dùng Mailable và template HTML)
        try {
            Mail::to($request->email)->send(new \App\Mail\OtpMail($otp, 5));
        } catch (\Exception $e) {
            \Log::error('OTP mail failed: ' . $e->getMessage());
            return back()->with('error', 'Không thể gửi email OTP. Vui lòng thử lại sau.');
        }

        // 🔹 Chuyển sang trang nhập OTP kèm email
        return redirect()->route('password.verify')->with('email', $request->email)->with('success', 'Mã OTP đã được gửi tới email của bạn.');
    }

    /**
     * =========================================
     * BƯỚC 2: KIỂM TRA OTP
     * =========================================
     */
    public function verifyOtp(Request $request)
    {
        // 🔹 Validate dữ liệu
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        // Determine purpose: 'register' or 'reset'
        $purpose = $request->session()->get('purpose') ?? $request->input('purpose') ?? 'reset';

        if ($purpose === 'register') {
            // verify OTP from cache
            $otpKey = 'otp_register_' . $request->email;
            $cachedOtp = Cache::get($otpKey);

            if (!$cachedOtp || (string)$cachedOtp !== (string)$request->otp) {
                return back()->with('error', 'OTP không đúng!');
            }

            // create user from cached registration data
            $regKey = 'register_' . $request->email;
            $reg = Cache::get($regKey);
            if (!$reg) {
                return back()->with('error', 'Dữ liệu đăng ký không tồn tại hoặc đã hết hạn. Vui lòng đăng ký lại.');
            }

            $user = User::create([
                'name' => $reg['name'],
                'email' => $reg['email'],
                'password' => Hash::make($reg['password']),
            ]);

            // clean up cache
            Cache::forget($otpKey);
            Cache::forget($regKey);

            // login user and merge cart
            Auth::login($user);
            session()->regenerate();
            // merge session cart to DB if method available on AuthController
            try {
                app(\App\Http\Controllers\AuthController::class)->mergeSessionCartToDB();
            } catch (\Throwable $e) {
                // ignore if unable to merge here
            }

            // Queue a welcome email to the newly registered user
            try {
                Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
                \Log::info('Welcome email queued for new user', ['email' => $user->email]);
            } catch (\Exception $mailEx) {
                \Log::warning('Failed to queue WelcomeMail: ' . $mailEx->getMessage(), ['email' => $user->email]);
            }

            return redirect('/')->with('success', 'Đăng ký thành công! Một email chào mừng đã được gửi tới địa chỉ của bạn.');
        }

        // 🔹 Tìm OTP trong DB (password reset flow)
        $data = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        // ❌ Nếu không đúng OTP
        if (!$data) {
            return back()->with('error', 'OTP không đúng!');
        }

        // 🔹 Kiểm tra OTP hết hạn (5 phút)
        if (now()->diffInMinutes($data->created_at) > 5) {
            return back()->with('error', 'OTP đã hết hạn!');
        }

        // ✅ Nếu đúng → chuyển sang form reset mật khẩu
        return redirect()->route('reset.form')->with('email', $request->email);
    }

    /**
     * =========================================
     * BƯỚC 3: ĐỔI MẬT KHẨU MỚI
     * =========================================
     */
    public function resetPassword(Request $request)
    {
        // 🔹 Validate dữ liệu
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        // 🔹 Tìm user theo email
        $user = User::where('email', $request->email)->first();

        // ❌ Nếu không tìm thấy user
        if (!$user) {
return back()->with('error', 'Không tìm thấy user!');
        }

        // 🔹 Mã hóa mật khẩu mới
        $user->password = Hash::make($request->password);

        // 🔹 Lưu vào DB
        $user->save();

        // 🔹 Xóa OTP sau khi dùng xong
        DB::table('password_resets')->where('email', $request->email)->delete();

        // 🔹 Chuyển về login
        return redirect('/login')->with('success', 'Đổi mật khẩu thành công!');
    }
}