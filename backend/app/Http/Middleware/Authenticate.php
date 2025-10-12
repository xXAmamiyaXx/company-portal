<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
    {
        // ✅ For API-only apps, just return JSON 401 instead of redirecting
        if (! $request->expectsJson()) {
            return null;
        }
    }
}
