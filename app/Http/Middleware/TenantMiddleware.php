<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Super admin can access all schools
        if (auth()->check() && auth()->user()->isSuperAdmin()) {
            return $next($request);
        }

        // Ensure user has a school assigned
        if (auth()->check() && !auth()->user()->school_id) {
            return response()->json([
                'message' => 'No school assigned to your account. Please contact administrator.'
            ], 403);
        }

        // Verify school is active
        if (auth()->check()) {
            $school = auth()->user()->school;
            
            if (!$school || !$school->is_active) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Your school account is inactive. Please contact support.'
                    ], 403);
                }
                
                auth()->logout();
                return redirect()->route('login')->withErrors(['email' => 'Your school account is currently disabled. Please contact support.']);
            }

            // Check subscription status
            if ($school->subscription_status === 'expired' || 
                ($school->subscription_end && $school->subscription_end < now())) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Your school subscription has expired. Please renew to continue.'
                    ], 403);
                }

                auth()->logout();
                return redirect()->route('login')->withErrors(['email' => 'Your school subscription has expired. Please renew to continue.']);
            }
        }

        return $next($request);
    }
}
