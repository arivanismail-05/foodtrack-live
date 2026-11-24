<?php

namespace App\Events;

use App\Models\MenuItem;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class MenuItemSoldOut implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(public MenuItem $menuItem)
    {
    }

    // Public channel: everyone who listens gets it.
    public function broadcastOn(): Channel
    {
        return new Channel('menu');
    }

    public function broadcastWith(): array
    {
        return [
            'item' => $this->menuItem->name,
        ];
    }
}
