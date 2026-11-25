<?php

namespace App\Services;

use Illuminate\Http\Request;

// Registered as a singleton in AppServiceProvider, and "warmed" in config/octane.php,
// so Octane creates it once when the worker boots.
class GreetingService
{
    // ❌ The request is saved when the singleton is created.
    // Under Octane that happens at boot, before any real request,
    // so every user gets the same old (empty) request.
    public function __construct(private Request $request)
    {
    }

    public function greet(): string
    {
        return 'Hello, '.$this->request->input('name');
    }

    // ✅ Fix from the Octane docs: pass the data to the method at runtime.
    public function greetName(string $name): string
    {
        return 'Hello, '.$name;
    }
}
