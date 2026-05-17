<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ContactMessage extends Mailable
{

    public $name;
    public $email;
    public $messageText;

    /**
        * Khởi tạo Mailable liên hệ.
        *
        * Nhận mảng dữ liệu từ form liên hệ và gán vào thuộc tính để view có thể sử dụng.
        */
    public function __construct(array $data)
    {
        $this->name = $data['name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->messageText = $data['message'] ?? '';
    }

    /**
     * Xây dựng nội dung email:
     * - Thiết lập `subject`
     * - Thiết lập `replyTo` để trả lời trực tiếp tới email người gửi
     * - Trả về view `emails.contact` để render nội dung
     */
    public function build()
    {
        return $this->subject('Liên hệ từ ' . $this->name)
                    ->replyTo($this->email)
                    ->view('emails.contact');
    }
}
