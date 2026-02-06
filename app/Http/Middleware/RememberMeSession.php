<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RememberMeSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and has remember_me flag
        if (Auth::check() && session()->has('remember_me') && session('remember_me')) {
            // Extend session lifetime to 1 hour (3600 seconds)
            config(['session.lifetime' => 60]); // 60 minutes

            // Regenerate session ID to prevent session fixation
            if (!$request->session()->has('_remember_me_extended')) {
                $request->session()->regenerate();
                $request->session()->put('_remember_me_extended', true);
            }
        }

        return $next($request);
    }
}
