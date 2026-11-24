<?php

namespace App\Http\Controllers;

class StateController extends Controller
{
    private static int $count = 0;

    // Normal Laravel: the app starts fresh on every request, so this is always 1.
    // Octane: the app stays in memory, so it keeps growing: 1, 2, 3 ...
    public function counter()
    {
        self::$count++;

        return [
            'count' => self::$count,
            'server' => isset($_SERVER['LARAVEL_OCTANE']) ? 'octane' : 'normal',
        ];
    }
}
