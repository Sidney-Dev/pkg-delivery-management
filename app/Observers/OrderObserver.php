<?php

namespace App\Observers;

use App\Models\Order;
use App\Notifications\OrderStatusNotification;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        // Notify customer after order creation
        $order->customer->notify(new OrderStatusNotification(
            $order,
            'Your order has been successfully created!'
        ));
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Only notify if the status field changed
        if ($order->isDirty('status')) {
            $order->customer->notify(new OrderStatusNotification(
                $order,
                'The status of your order has changed to: ' . $order->status
            ));
        }
    }
}
