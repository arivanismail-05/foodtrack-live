<?php

namespace App\Http\Controllers;

use App\Events\MenuItemSoldOut;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return MenuItem::all();
    }

    // The restaurant marks a dish as sold out, and everyone is told live.
    public function soldOut(Request $request, MenuItem $menuItem)
    {
        abort_unless($request->user()->role === 'restaurant', 403, 'Only the restaurant can do this');

        $menuItem->update(['is_available' => false]);

        MenuItemSoldOut::dispatch($menuItem);

        return $menuItem;
    }
}
