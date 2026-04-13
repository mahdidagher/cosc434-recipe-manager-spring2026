<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsLoggedIn
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('logged_in', false)) {
            return redirect()->route('recipes.index')
                ->with('error', 'Please use Demo Login first to manage recipes.');
        }

        return $next($request);
    }
}
