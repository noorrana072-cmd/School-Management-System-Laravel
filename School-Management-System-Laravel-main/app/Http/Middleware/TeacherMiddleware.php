<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    /**
     * Handle an incoming request.
     * Sirf teacher role wale users ko allow karo
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check karo ke user logged in hai aur teacher role hai
        if (!auth()->check() || auth()->user()->role !== 'teacher') {
            return redirect()->route('login')->with('error', 'You do not have teacher access.');
        }

        return $next($request);
    }
}
