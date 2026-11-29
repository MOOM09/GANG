<?php

namespace App\Http\Controllers;

use App\Models\OwnerWebsite;
use Illuminate\Http\Request;
use App\Services\GangSiteBuilder;
use Illuminate\Support\Facades\Storage;

class PublicGangSiteController extends Controller
{
    public function show(string $slug, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder);
    }

    public function page(string $slug, string $page, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder, $page);
    }

    public function courts(string $slug, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder, screen: 'courts');
    }

    public function court(string $slug, int $court, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder, courtId: $court);
    }

    public function games(string $slug, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder, screen: 'games');
    }

    public function bookings(Request $request, string $slug, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder, screen: 'bookings', userId: (int) $request->user('web')->id);
    }

    public function favorites(Request $request, string $slug, GangSiteBuilder $builder)
    {
        return $this->renderSite($slug, $builder, screen: 'favorites', userId: (int) $request->user('web')->id);
    }

    private function renderSite(string $slug, GangSiteBuilder $builder, ?string $page = null, string $screen = 'home', ?int $courtId = null, ?int $userId = null)
    {
        $website = OwnerWebsite::with('admin')->where('slug', $slug)->firstOrFail();
        if (!$website->hasAccess() || !$website->html_path || !Storage::disk('local')->exists($website->html_path)) {
            return response()->view('site-studio.unavailable', [], 404)->header('Cache-Control', 'no-store');
        }
        $userId ??= auth('web')->id();
        return response($builder->html($website, true, $page, $screen, $courtId, $userId))
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Content-Security-Policy', "default-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'self'");
    }
}
