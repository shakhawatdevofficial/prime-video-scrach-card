<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Order $order) {}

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
        $orderCode = 'ORD-' . str_pad($this->order->id, 4, '0', STR_PAD_LEFT);

        return [
            'order_id' => $this->order->id,
            'order_code' => $orderCode,
            'customer_name' => $this->order->name,
            'coupon_code' => $this->order->coupon_code,
            'message' => "New order {$orderCode} placed by {$this->order->name}.",
        ];
    }
}
