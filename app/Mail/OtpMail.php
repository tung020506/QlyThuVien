<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

/**
 * OtpMail
 *
 * Mailable dùng để gửi mã OTP (One-Time Password).
 * - `purpose` chỉ rõ mục đích OTP (ví dụ: 'reset' cho reset mật khẩu, 'register' nếu cần)
 * - Hiện hệ thống dùng OTP cho chức năng đặt lại mật khẩu; đăng ký dùng `WelcomeMail`.
 */
class OtpMail extends Mailable
{

    public $otp;
    public $minutes;
    public $purpose;

    /**
     * Khởi tạo Mailable OTP.
     *
     * @param string $otp  Mã OTP
     * @param int $minutes  Thời hạn hiệu lực (phút)
     * @param string $purpose  Mục đích sử dụng OTP (ví dụ: 'reset')
     */
    public function __construct(string $otp, int $minutes = 5, string $purpose = 'reset')
    {
        $this->otp = $otp;
        $this->minutes = $minutes;
        $this->purpose = $purpose; // 'reset' or 'register' (or other)
    }

    /**
     * Xây dựng nội dung email OTP (subject + view `emails.otp`).
     * View sẽ nhận `otp`, `minutes`, `purpose` để hiển thị nội dung phù hợp.
     */
    public function build()
    {
        return $this->subject('Mã OTP xác thực - The Library')
                    ->view('emails.otp')
                    ->with([
                        'otp' => $this->otp,
                        'minutes' => $this->minutes,
                        'purpose' => $this->purpose,
                    ]);
    }
}
