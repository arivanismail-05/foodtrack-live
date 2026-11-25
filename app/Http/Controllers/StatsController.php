<?php

namespace App\Http\Controllers;

class StatsController extends Controller
{
    private static int $requestsHandled = 0;

    // Shows which worker answered and how much it remembers.
    // Normal Laravel: requests_handled is always 1 (a fresh start every time).
    // Octane: it keeps growing, because the same worker stays alive in memory.
    public function __invoke()
    {
        self::$requestsHandled++;

        return [
            'server' => isset($_SERVER['LARAVEL_OCTANE']) ? 'octane' : 'normal',
            'worker_id' => getmypid(),
            'requests_handled' => self::$requestsHandled,
            'memory_mb' => round(memory_get_usage() / 1024 / 1024, 1),
        ];
    }
}
