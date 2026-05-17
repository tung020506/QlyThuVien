<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Mailable gửi thông báo cho khách hàng khi nhân viên xác nhận đơn hàng
 * - Hiển thị thông tin đơn và thông báo rằng đơn đã được xác nhận
 */
class OrderConfirmedMail extends Mailable
{

    public $order;
    public $customerName;
    public $customerEmail;
    public $customerPhone;
    public $customerAddress;

    public function __construct($order)
    {
        $this->order = $order;
        $this->customerName = $order->customer_name;
        $this->customerEmail = $order->customer_email;
        $this->customerPhone = $order->phone;
        $this->customerAddress = $order->address;
    }

    public function envelope(): Envelope
    {
        // Tiêu đề email (subject) — kèm mã đơn nếu có
        return new Envelope(
            subject: 'Đơn hàng #' . ($this->order->order_number ?? $this->order->id) . ' đã được xác nhận',
        );
    }

    public function content(): Content
    {
        // Nội dung email sử dụng view 'emails.order-confirmed'
        return new Content(
            view: 'emails.order-confirmed',
            with: [
                'order' => $this->order,
                'customerName' => $this->customerName,
                'customerEmail' => $this->customerEmail,
                'customerPhone' => $this->customerPhone,
                'customerAddress' => $this->customerAddress,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
