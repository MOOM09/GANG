<?php

namespace App\Services;

use App\Models\OwnerWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

final class TenantAuthFlow
{
    public static function enter(Request $request, string $slug): OwnerWebsite
    {
        $site = OwnerWebsite::with('admin')->where('slug', $slug)->firstOrFail();
        abort_unless($site->hasAccess() && $site->html_path && Storage::disk('local')->exists($site->html_path), 404);
        Auth::shouldUse('web');
        $website = TenantFlow::published($site);
        $request->attributes->set('tenant_transaction_website', $website);
        return $website;
    }

    public static function safeTarget(OwnerWebsite $site, mixed $target): ?string
    {
        if (!is_string($target) || strlen($target) > 4096 || preg_match('/[\x00-\x20\x7f\\\\]/', $target)) return null;
        $parts = parse_url($target);
        $base = parse_url(route('gang.sites.show', $site->slug));
        if (!$parts || !$base || isset($parts['user']) || isset($parts['pass']) || isset($parts['fragment'])) return null;
        if (isset($parts['scheme']) || isset($parts['host'])) {
            foreach (['scheme', 'host', 'port'] as $key) {
                if (($parts[$key] ?? null) !== ($base[$key] ?? null)) return null;
            }
        }
        $path = $parts['path'] ?? '';
        $root = $base['path'];
        if ($path !== $root && !str_starts_with($path, $root.'/')) return null;
        if (str_contains($path, '%') || str_contains($path, '//') || preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $path)) return null;
        // Never return to an authentication action, including password-reset tokens.
        if (preg_match('~^'.preg_quote($root, '~').'/(?:login|register|logout|google|verify-phone|forgot-password|reset-password)(?:/|$)~', $path)) return null;
        return $path.(isset($parts['query']) ? '?'.$parts['query'] : '');
    }

    public static function remember(Request $request, OwnerWebsite $site): void
    {
        $target = self::safeTarget($site, $request->query('next'));
        if ($target) $request->session()->put('url.intended', $target);
    }

    public static function finish(Request $request, OwnerWebsite $site)
    {
        if ($request->user('web') && !$request->user('web')->hasVerifiedEmail()) {
            return PlayerEmailVerificationFlow::notice($request, $site->slug);
        }
        $target = self::safeTarget($site, $request->session()->pull('url.intended'));
        return redirect()->to($target ?? route('gang.sites.show', $site->slug));
    }
}
