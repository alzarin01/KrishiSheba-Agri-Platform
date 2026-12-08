<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureConsultationActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admins and Experts always have access
        if ($user->isAdmin() || $user->isExpert()) {
            return $next($request);
        }

        // Farmers must have an active 7-day consultation pass
        if ($user->isFarmer()) {
            if (!$user->hasActiveConsultation()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => app()->getLocale() === 'bn'
                            ? 'বিশেষজ্ঞ পরামর্শ এবং সরাসরি চ্যাট করতে আপনার একটি সক্রিয় ৭ দিনের পাস প্রয়োজন।'
                            : 'An active 7-day consultation pass is required to access expert advice and live chat.',
                    ], 403);
                }

                return redirect()->route('farmer.consultation.pass')
                    ->with('warning', app()->getLocale() === 'bn' 
                        ? 'বিশেষজ্ঞ পরামর্শ এবং সরাসরি চ্যাট করতে আপনার একটি সক্রিয় ৭ দিনের পাস প্রয়োজন।' 
                        : 'An active 7-day consultation pass is required to access expert advice and live chat.');
            }
        }

        return $next($request);
    }
}
