<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

final class PlayerEmailVerificationFlow
{
    public static function notice(Request $request, ?string $slug = null): RedirectResponse
    {
        if ($slug === null && $request->routeIs('gang.sites.*')) {
            $slug = $request->route('slug');
        }
        if (is_string($slug) && $slug !== '') {
            $request->session()->put('gang_verify_tenant', $slug);
        }
        return redirect()->route('verification.notice');
    }

    public static function finish(Request $request): RedirectResponse
    {
        $slug = $request->session()->pull('gang_verify_tenant');
        if (is_string($slug) && \Illuminate\Support\Facades\Route::has('gang.sites.login')) {
            return redirect()->route('gang.sites.login', ['slug' => $slug]);
        }
        if (!$request->user('web')->phone_verified_at) {
            return redirect()->route('phone.verify');
        }
        return redirect()->intended(route('courtbook.home', absolute: false).'?verified=1');
    }
}
