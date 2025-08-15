<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OrderStatusNotification extends Notification
{
    use Queueable;

    protected $order;
    protected $message;

    public function __construct(Order $order, string $message)
    {
        $this->order = $order;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Order Notification')
            ->line($this->message)
            ->line('Order No: ' . $this->order->order_no)
            ->line('Pickup Address: ' . $this->order->pickup_address)
            ->line('Dropoff Address: ' . $this->order->dropoff_address)
            ->action('View Order', url('/orders/' . $this->order->id))
            ->line('Thank you for using our platform!');
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'order_no' => $this->order->order_no,
            'message' => $this->message
        ];
    }
}
