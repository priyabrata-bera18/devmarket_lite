<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DeveloperMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('test')->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first');
        }
        if ($user->role !== 'developer') {
            abort('403', 'Access denied. Developer account required. You are not a developer');
        }
        return $next($request);
    }
}
