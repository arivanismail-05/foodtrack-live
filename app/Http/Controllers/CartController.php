<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CartController extends Controller
{
    // ❌ BROKEN under Octane: a static property is shared by every request.
    private static array $items = [];

    public function addLeaky(Request $request)
    {
        self::$items[] = $request->input('item');

        return ['cart' => self::$items];
    }

    public function showLeaky()
    {
        return ['cart' => self::$items]; // Sara sees Aram's food!
    }

    // ✅ FIXED: every user has their own cart, saved outside the worker's memory.
    public function add(Request $request)
    {
        $key = 'cart:'.$request->input('user');

        $items = Cache::get($key, []);
        $items[] = $request->input('item');
        Cache::put($key, $items);

        return ['cart' => $items];
    }

    public function show(Request $request)
    {
        return ['cart' => Cache::get('cart:'.$request->input('user'), [])];
    }
}
