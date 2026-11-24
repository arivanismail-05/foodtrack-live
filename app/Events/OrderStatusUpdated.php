<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class OrderStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(public Order $order)
    {
    }

    // Send it only to the private channel of this order.
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('orders.'.$this->order->id);
    }

    // The data the customer receives.
    public function broadcastWith(): array
    {
        return [
            'order_id' => $this->order->id,
            'item' => $this->order->menuItem->name,
            'status' => $this->order->status,
        ];
    }
}
