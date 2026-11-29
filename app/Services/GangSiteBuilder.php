<?php

namespace App\Services;

use App\Models\Court;
use App\Models\OwnerWebsite;
use App\Models\OwnerWebsiteSection;
use App\Models\Sports;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Safe, data-backed HTML+CSS only. Gemini controls validated appearance tokens and copy. */
class GangSiteBuilder
{
    public const THEMES = ['forest', 'sand', 'ocean', 'orange', 'midnight'];

    public function approvedSports(int $adminId)
    {
        return Sports::query()->whereHas('courts', function ($query) use ($adminId) {
            $query->where('admin_id', $adminId)->where('status', 'approved');
        })->orderBy('name')->get();
    }

    public function syncSections(OwnerWebsite $website): void
    {
        // Leave archived sections/images untouched. Only approved sports are shown publicly.
        foreach ($this->approvedSports($website->admin_id) as $sport) {
            OwnerWebsiteSection::firstOrCreate(
                ['owner_website_id' => $website->id, 'sport_id' => $sport->id],
                ['title' => $sport->name, 'sort_order' => $sport->id, 'images' => []]
            );
        }
    }

    public function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $base = $base === '' ? 'site' : Str::limit($base, 60, '');
        do {
            $slug = $base . '-' . strtolower(Str::random(7));
        } while (OwnerWebsite::where('slug', $slug)->exists());
        return $slug;
    }

    public function html(OwnerWebsite $website, bool $public = false, ?string $pageSlug = null, string $screen = 'home', ?int $courtId = null, ?int $userId = null): string
    {
        $allowed = $this->approvedSports($website->admin_id)->pluck('id');
        $website->loadMissing('admin');
        $design = app(WebsiteDesign::class);
        $snapshot = $public ? $design->publicSnapshot($website) : $design->snapshot($website);
        $features = $snapshot['features'];
        $pages = collect($snapshot['pages']);
        $page = $pageSlug === null ? null : $pages->firstWhere('slug', $pageSlug);
        if ($pageSlug !== null && $page === null) abort(404);
        $website = clone $website;
        $website->fill($snapshot['settings']);
        $sectionDesign = collect($snapshot['sections'])->keyBy('sport_id');
        $sections = $website->sections()->with('sport')->orderBy('sort_order')->orderBy('id')
            ->get()->filter(fn ($s) => $allowed->contains($s->sport_id))->values();
        foreach ($this->approvedSports($website->admin_id) as $sport) {
            if ($sections->contains('sport_id',$sport->id)) continue;
            $section = new OwnerWebsiteSection(['sport_id'=>$sport->id,'title'=>$sport->name,'description'=>'','images'=>[],'sort_order'=>$sport->id]);
            $section->setRelation('sport',$sport);
            $sections->push($section);
        }
        foreach ($sections as $section) {
            if ($public && !$sectionDesign->has($section->sport_id)) {
                $section->fill(['title'=>$section->sport->name,'description'=>'','images'=>[],'sort_order'=>$section->sport_id]);
            }
            if ($sectionDesign->has($section->sport_id)) $section->fill(\Illuminate\Support\Arr::only($sectionDesign[$section->sport_id], ['title','description','sort_order']));
            $courts = Court::query()->where('admin_id', $website->admin_id)
                ->where('sport_id', $section->sport_id)->where('status', 'approved')
                ->when(in_array('reviews',$features,true), fn ($q) => $q->withAvg('reviews','rating')->withCount('reviews'))
                ->orderBy('name')->get();
            $section->setRelation('courts', $courts);
        }
        $sections = $sections->sortBy('sort_order')->values();
        $court = null;
        if ($courtId !== null) {
            $court = $sections->flatMap(fn ($section) => $section->courts)->firstWhere('id', $courtId);
            abort_unless($court, 404);
            $screen = 'court';
        }
        $favoriteIds = [];
        if ($public && $userId && in_array('favorites',$features,true)) {
            $favoriteIds = \Illuminate\Support\Facades\DB::table('owner_website_favorites')
                ->where('owner_website_id',$website->id)->where('user_id',$userId)->pluck('court_id')->map(fn ($id)=>(int)$id)->all();
        }
        if ($screen === 'favorites') {
            abort_unless($public && $userId && in_array('favorites',$features,true),404);
        }
        $favoriteCourts = $screen === 'favorites'
            ? $sections->flatMap(fn ($section) => $section->courts)->filter(fn ($c) => in_array((int)$c->id,$favoriteIds,true))->values()
            : collect();
        $games = collect();
        if ($screen === 'games') {
            abort_unless(in_array('group_games',$features,true),404);
            $games = \App\Models\GroupGame::query()->where('admin_id',$website->admin_id)
                ->where('status','open')->whereDate('game_date','>=',today())
                ->whereHas('court', fn ($q) => $q->where('admin_id',$website->admin_id)->where('status','approved'))
                ->with('court')->orderBy('game_date')->orderBy('start_time')->paginate(12)->withQueryString();
        }
        if ($screen === 'subscriptions') abort_unless(in_array('subscriptions',$features,true),404);
        $bookings = null;
        if ($screen === 'bookings') {
            abort_unless($public && $userId, 403);
            $bookings = $website->bookings()->where('user_id', $userId)
                ->whereHas('court', fn ($q) => $q->where('admin_id', $website->admin_id))
                ->with(['court','payments'])->latest('id')->paginate(12);
        }
        $phone = preg_replace('/[^0-9]/', '', (string) ($website->admin?->phone ?? ''));
        if (str_starts_with($phone, '00962')) $phone = substr($phone, 2);
        elseif (preg_match('/^07[0-9]{8}$/', $phone)) $phone = '962' . substr($phone, 1);
        $whatsappUrl = strlen($phone) >= 9 && strlen($phone) <= 15 ? 'https://wa.me/' . $phone : null;
        $appearance = WebsiteAppearance::resolve($website->design_tokens, $page ? 'custom' : $screen);
        return view('site-studio.public', compact('website', 'sections', 'whatsappUrl', 'features', 'pages', 'page', 'public', 'screen', 'court', 'bookings', 'games', 'userId', 'favoriteIds', 'favoriteCourts', 'appearance'))->render();
    }

    public function saveHtml(OwnerWebsite $website): void
    {
        $path = 'site-studio/' . $website->id . '/index.html';
        if (!Storage::disk('local')->put($path, $this->html($website, true))) {
            throw new \RuntimeException('Could not save website HTML.');
        }
        if ($website->html_path !== $path) $website->update(['html_path' => $path]);
    }
}
