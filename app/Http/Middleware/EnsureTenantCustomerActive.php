<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantCustomerActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web');
        abort_unless($user && \App\Models\User::whereKey($user->getAuthIdentifier())->where('status', 'active')->exists(), 403);
        return $next($request);
    }
}
