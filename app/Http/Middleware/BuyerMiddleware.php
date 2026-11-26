<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BuyerMiddleware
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
        if ($user->role !== 'buyer') {
            abort(403, 'Access denied. Buyer account required.');
        }

        return $next($request);
    }
}
