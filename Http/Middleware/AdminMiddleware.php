<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Assuming you have an 'is_admin' column in your users table
        if (auth()->check() && auth()->user()->is_admin) {
            return $next($request);
        }
        return redirect('/');
    }
}

