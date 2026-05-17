<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderCancellationMail extends Mailable
{

    public $order;
    public $customerName;
    public $customerEmail;
    public $customerPhone;
    public $customerAddress;

    /**
     * Khởi tạo Mailable thông báo hủy đơn hàng.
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

    // Mailable này được dùng để thông báo với khách hàng rằng đơn hàng đã bị hủy.

    /**
     * Lấy envelope của email (tiêu đề subject...)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Đơn hàng #' . ($this->order->order_number ?? $this->order->id) . ' đã bị hủy',
        );
    }

    /**
     * Định nghĩa nội dung email (view và dữ liệu truyền vào view).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-cancellation',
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
     * Lấy attachments của email.
     *
     * @return array
     */
    public function attachments(): array
    {
        return [];
    }
}
