<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    // The logged-in user's orders.
    public function index(Request $request)
    {
        return $request->user()->orders()->with('menuItem')->get();
    }

    // Place a new order.
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
        ]);

        return $request->user()->orders()->create($data)->load('menuItem');
    }
}
