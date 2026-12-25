<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Order {$this->order->order_number} — {$this->order->statusLabel()}")
            ->greeting("Hi {$notifiable->name},")
            ->line("Your X-Laundry order **{$this->order->order_number}** is now: **{$this->order->statusLabel()}**.")
            ->action('Track Your Order', route('order.track', $this->order->order_number))
            ->line('Thank you for choosing X-Laundry!');
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'order_number' => $this->order->order_number,
            'status' => $this->order->status,
            'label' => $this->order->statusLabel(),
            'message' => "Order {$this->order->order_number} is now {$this->order->statusLabel()}.",
            'url' => route('order.track', $this->order->order_number),
        ];
    }
}
