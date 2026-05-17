<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * InvoiceMail
 *
 * Mailable dùng để gửi hoá đơn/chi tiết đơn hàng cho khách hàng sau khi đặt hàng.
 * Các biến chính:
 * - $order: model Order vừa tạo
 * - $items: danh sách sản phẩm trong đơn
 * - $total: tổng tiền cuối cùng
 * - $customerName / $customerEmail / $customerPhone / $customerAddress: thông tin nhận hàng
 *
 * Ghi chú:
 * - View `emails.invoice` nhận các biến phía trên để render nội dung email
 */
class InvoiceMail extends Mailable
{

    public $order;
    public $customerName;
    public $customerEmail;
    public $customerPhone;
    public $customerAddress;
    public $items;
    public $total;
    public $orderDate;

    /**
     * Khởi tạo Mailable hoá đơn (Invoice).
     *
     * Nhận model `$order` và chuẩn bị các thuộc tính để view `emails.invoice` sử dụng.
     */
    public function __construct($order)
    {
        $this->order = $order;
        $this->customerName = $order->customer_name;
        $this->customerEmail = $order->customer_email ?? auth()->user()->email ?? '';
        $this->customerPhone = $order->phone;
        $this->customerAddress = $order->address;
        $this->items = $order->items ?? [];
        $this->total = $order->total;
        $this->orderDate = $order->created_at->format('d/m/Y H:i');
    }

    // Mailable hoá đơn: dùng để gửi hóa đơn/chi tiết đơn hàng cho khách hàng
    // View: `emails.invoice` sẽ nhận các biến: items, total, orderDate, ...

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Hóa đơn đơn hàng #' . ($this->order->order_number ?? $this->order->id),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
            with: [
                'order' => $this->order,
                'customerName' => $this->customerName,
                'customerEmail' => $this->customerEmail,
                'customerPhone' => $this->customerPhone,
                'customerAddress' => $this->customerAddress,
                'items' => $this->items,
                'total' => $this->total,
                'orderDate' => $this->orderDate,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
