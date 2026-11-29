<?php

namespace App\Notifications;

use App\Models\ResellerInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ResellerInvoiceNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public ResellerInvoice $invoice) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'invoice_id' => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
            'coupon_quantity' => $this->invoice->coupon_quantity,
            'total_amount' => $this->invoice->total_amount,
            'message' => "New invoice {$this->invoice->invoice_number} for {$this->invoice->coupon_quantity} coupons.",
        ];
    }
}
