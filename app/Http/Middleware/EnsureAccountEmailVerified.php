<?php

namespace App\Http\Middleware;

use App\Services\PlayerEmailVerificationFlow;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountEmailVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        // The owner and player have independent authentication guards.
        if ($request->routeIs('super_admin.*')) return $next($request);
        if ($request->routeIs('admin.*')) {
            $owner = $request->user('admin');
            if (!$owner || $request->routeIs('admin.verification.*', 'admin.logout', 'admin.login', 'admin.login.submit', 'admin.register', 'admin.register.store')) return $next($request);
            if (!$owner->hasVerifiedEmail()) return $request->expectsJson()
                ? response()->json(['message' => 'Email verification required.'], 403)
                : redirect()->route('admin.verification.notice');
            if (!$owner->phone_verified_at) return $request->expectsJson()
                ? response()->json(['message' => 'Phone verification required.'], 403)
                : redirect()->route('admin.verification.phone');
            return $next($request);
        }

        $user = $request->user('web');
        if (!$user || $request->routeIs('verification.*', 'logout', 'gang.sites.logout')) return $next($request);

        $middleware = $request->route()?->gatherMiddleware() ?? [];
        $protected = in_array('auth', $middleware, true)
            || in_array('auth:web', $middleware, true)
            || in_array('phone.verified', $middleware, true)
            || $request->routeIs('courtbook.bookings', 'courtbook.profile', 'courtbook.my-games',
                'courtbook.notifications', 'gang.sites.login', 'gang.sites.login.store',
                'gang.sites.register', 'gang.sites.register.store');
        if (!$protected) return $next($request);
        if (!$user->hasVerifiedEmail()) return $request->expectsJson()
            ? response()->json(['message' => 'Email verification required.'], 403)
            : PlayerEmailVerificationFlow::notice($request);
        if (!$user->phone_verified_at && !$request->routeIs('phone.*', 'gang.sites.phone.*')) {
            if ($request->expectsJson()) return response()->json(['message' => 'Phone verification required.'], 403);
            return $request->routeIs('gang.sites.*') && $request->route('slug')
                ? redirect()->route('gang.sites.phone.verify', $request->route('slug'))
                : redirect()->route('phone.verify');
        }
        return $next($request);
    }
}
