<?php

namespace App\Http\Controllers;

use App\Services\GreetingService;
use Illuminate\Http\Request;

class GreetingController extends Controller
{
    // ❌ Uses the request saved inside the singleton.
    public function broken(GreetingService $greeting)
    {
        return ['message' => $greeting->greet()];
    }

    // ✅ Uses the current request.
    public function fixed(Request $request, GreetingService $greeting)
    {
        return ['message' => $greeting->greetName($request->input('name'))];
    }
}
