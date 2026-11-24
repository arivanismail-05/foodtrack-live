<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Events\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // The logged-in customer's own orders.
    public function index(Request $request)
    {
        return $request->user()->orders()->with('menuItem')->get();
    }

    // The restaurant changes the status, and the customer sees it live.
    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($request->user()->role === 'restaurant', 403, 'Only the restaurant can change the status');

        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $order->update(['status' => $data['status']]);

        OrderStatusUpdated::dispatch($order);

        return $order;
    }
}
