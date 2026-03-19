<?php

namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
 
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * This runs before the controller — like a checkpoint.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check 1: Is the user logged in?
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }
 
        // Check 2: Does the user have admin role?
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin access required.');
        }
 
        // All good — allow the request to continue
        return $next($request);
    }
}
