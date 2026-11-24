<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Private channel: only the customer who owns the order can listen.
Broadcast::channel('orders.{order}', function (User $user, Order $order) {
    return $user->id === $order->user_id;
});

// Presence channel: drivers and the restaurant can join.
// The returned array is what everyone sees in the "who is online" list.
Broadcast::channel('drivers', function (User $user) {
    if (in_array($user->role, ['driver', 'restaurant'])) {
        return ['id' => $user->id, 'name' => $user->name, 'role' => $user->role];
    }

    return false;
});

// The public channel "menu" needs no rule: everyone can listen.
