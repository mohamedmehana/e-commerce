<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RestrictOrderCreation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated and is an admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Block all order creation and modification routes for admins
            $blockedRoutes = [
                'place-order',
                'order.store',
                'checkout',
                // Add any other order-related routes here
            ];
            
            // Check if current route name is in blocked list
            if (in_array($request->route()->getName(), $blockedRoutes)) {
                abort(403, 'Admin users are not allowed to create or manage orders.');
            }
            
            // Block POST requests to order-related endpoints
            if ($request->isMethod('POST') && 
                (str_contains($request->path(), 'order') || str_contains($request->path(), 'checkout'))) {
                abort(403, 'Admin users are not allowed to create or manage orders.');
            }
        }
        
        return $next($request);
    }
}
