<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access this section.');
        }

        $user = auth()->user();

        // Admin can access everything
        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!in_array($user->role, $roles)) {
            // Redirect to their appropriate dashboard
            $redirectRoute = match ($user->role) {
                'farmer' => 'farmer.dashboard',
                'buyer' => 'buyer.dashboard',
                'expert' => 'expert.dashboard',
                default => 'home',
            };

            return redirect()->route($redirectRoute)->with('error', 'You do not have permission to access that section.');
        }

        return $next($request);
    }
}
