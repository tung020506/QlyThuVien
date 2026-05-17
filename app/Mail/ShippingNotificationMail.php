<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ShippingNotificationMail extends Mailable
{

    public $order;
    public $customerName;
    public $customerEmail;
    public $customerPhone;
    public $customerAddress;

    /**
     * Khởi tạo Mailable thông báo vận chuyển.
     *
     * Nhận model `$order` và đặt các thuộc tính thông tin nhận hàng để view dùng.
     */
    public function __construct($order)
    {
        $this->order = $order;
        $this->customerName = $order->customer_name;
        $this->customerEmail = $order->customer_email;
        $this->customerPhone = $order->phone;
        $this->customerAddress = $order->address;
    }

    // Mailable này được dùng để thông báo với khách hàng rằng đơn hàng đã được gửi đi.
    // Sử dụng view `emails.shipping-notification` để hiển thị nội dung thân email.

    /**
     * Lấy envelope của email (tiêu đề subject...)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Đơn hàng #' . ($this->order->order_number ?? $this->order->id) . ' đã được gửi đi',
        );
    }

    /**
     * Định nghĩa nội dung email (view và dữ liệu truyền vào view).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.shipping-notification',
            with: [
                'order' => $this->order,
                'customerName' => $this->customerName,
                'customerEmail' => $this->customerEmail,
                'customerPhone' => $this->customerPhone,
                'customerAddress' => $this->customerAddress,
            ],
        );
    }

    /**
     * Các tệp đính kèm (nếu có). Hiện tại không có attachments.
     */
    public function attachments(): array
    {
        return [];
    }
}
