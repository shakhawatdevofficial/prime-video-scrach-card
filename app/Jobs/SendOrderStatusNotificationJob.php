<?php

namespace App\Jobs;

use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendOrderStatusNotificationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Order $order,
        public bool $notifyEmail = true,
        public bool $notifySms = true,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(SmsService $smsService): void
    {
        if ($this->notifyEmail && $this->order->email) {
            Mail::to($this->order->email)->send(new OrderStatusUpdatedMail($this->order));
        }

        if ($this->notifySms && $this->order->phone) {
            $orderCode = 'ORD-' . str_pad($this->order->id, 4, '0', STR_PAD_LEFT);
            $body = match ($this->order->status) {
                'delivered' => "Hello {$this->order->name}, your service has been activated ({$orderCode}). Please check your email.",
                'cancelled' => "Hello {$this->order->name}, your order {$orderCode} has been cancelled. Please contact support for details.",
                default => "Hello {$this->order->name}, your order {$orderCode} is currently being processed.",
            };

            $smsService->send($this->order->phone, $body);
        }
    }
}
