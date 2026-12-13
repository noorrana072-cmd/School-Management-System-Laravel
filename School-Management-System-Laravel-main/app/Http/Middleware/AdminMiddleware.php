<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Sirf admin role wale users ko allow karo
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check karo ke user logged in hai aur admin role hai
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            // Agar admin nahi to login page par redirect karo
            return redirect()->route('login')->with('error', 'You do not have admin access.');
        }

        return $next($request);
    }
}
