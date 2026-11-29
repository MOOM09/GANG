<?php

namespace App\Services;

use App\Models\Feature;
use App\Models\OwnerWebsite;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/** Tenant-scoped, validated design state. Never runs AI-provided code. */
class WebsiteDesign
{
    public const DEFAULTS = ['booking','gallery','contact','maps'];
    public const KEYS = ['booking','gallery','contact','maps','reviews','group_games','subscriptions','favorites','analytics','offers','tournaments','chatbot','notifications'];
    public const FIELDS = ['name','tagline','intro','theme','maps_url','design_tokens'];

    public function enabled(OwnerWebsite $site, bool $public = false): array
    {
        if ($public && $site->published_design !== null) return $site->published_design['features'];
        $overrides = $site->features()->get()->mapWithKeys(fn ($f) => [$f->key => (bool) $f->pivot->enabled]);
        return array_values(array_filter(self::KEYS, fn ($key) => $overrides->get($key, in_array($key,self::DEFAULTS,true))));
    }

    public function snapshot(OwnerWebsite $site): array
    {
        return [
            'settings'=>array_replace(['design_tokens'=>null],$site->only(self::FIELDS)),
            'sections'=>$site->sections()->orderBy('sport_id')->get(['sport_id','title','description','sort_order'])->toArray(),
            'pages'=>$site->pages()->orderBy('slug')->get(['slug','title','body'])->toArray(),
            'features'=>$this->enabled($site),
        ];
    }

    public function publicSnapshot(OwnerWebsite $site): array
    {
        $snapshot=$site->published_design ?? $this->snapshot($site);
        // Published snapshots created before appearance support must not inherit draft tokens.
        $snapshot['settings']['design_tokens'] ??= null;
        return $snapshot;
    }

    public function preservePublished(OwnerWebsite $site): void
    {
        if ($site->is_published && $site->published_design === null) $site->update(['published_design'=>$this->snapshot($site)]);
    }

    public function remember(OwnerWebsite $site, string $label): void
    {
        $this->preservePublished($site);
        $site->versions()->create(['label'=>$label,'snapshot'=>$this->snapshot($site)]);
    }

    public function mutate(OwnerWebsite $site, string $label, callable $callback): void
    {
        DB::transaction(function () use ($site,$label,$callback) {
            $locked = OwnerWebsite::whereKey($site->id)->lockForUpdate()->firstOrFail();
            $this->remember($locked,$label);
            $callback($locked);
        });
    }

    public function setFeatures(OwnerWebsite $site, array $enabled): void
    {
        Validator::make(['features'=>$enabled], ['features'=>'array','features.*'=>['distinct',Rule::in(self::KEYS)]])->validate();
        $site->features()->sync(Feature::whereIn('key',self::KEYS)->get()->mapWithKeys(fn ($f)=>[$f->id=>['enabled'=>in_array($f->key,$enabled,true)]])->all());
    }

    public function validateChanges(array $changes): array
    {
        return Validator::make($changes, array_merge([
            'settings'=>['sometimes','array:tagline,intro,theme'],
            'settings.tagline'=>['sometimes','string','max:180'],
            'settings.intro'=>['sometimes','string','max:1600'],
            'settings.theme'=>['sometimes',Rule::in(GangSiteBuilder::THEMES)],
            'features'=>['sometimes','array','max:'.count(self::KEYS)], 'features.*'=>['distinct',Rule::in(self::KEYS)],
            'pages'=>['sometimes','array','max:10'], 'pages.*'=>['array:slug,title,body'],
            'pages.*.slug'=>['required','string','max:60','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D','distinct'],
            'pages.*.title'=>['required','string','max:120'], 'pages.*.body'=>['required','string','max:5000'],
            'sections'=>['sometimes','array','max:30'], 'sections.*'=>['array:sport_id,title,description,sort_order'],
            'sections.*.sport_id'=>['required','integer','distinct'], 'sections.*.title'=>['sometimes','string','max:120'],
            'sections.*.description'=>['sometimes','string','max:1600'],
            'sections.*.sort_order'=>['sometimes','integer','min:0','max:10000'],
        ],WebsiteAppearance::rules()))->validate();
    }

    public function apply(OwnerWebsite $site, array $changes): void
    {
        $changes = $this->validateChanges($changes);
        if (isset($changes['settings'])) $site->update($changes['settings']);
        if (array_key_exists('appearance',$changes)) {
            $site->update(['design_tokens'=>WebsiteAppearance::merge($site->design_tokens,$changes['appearance'])]);
        }
        if (array_key_exists('features',$changes)) $this->setFeatures($site,$changes['features']);
        if (array_key_exists('pages',$changes)) {
            $site->pages()->whereNotIn('slug',array_column($changes['pages'],'slug'))->delete();
            foreach ($changes['pages'] as $page) $site->pages()->updateOrCreate(['slug'=>$page['slug']],Arr::only($page,['title','body']));
        }
        $allowed = app(GangSiteBuilder::class)->approvedSports($site->admin_id)->pluck('id')->map(fn ($id)=>(int)$id)->all();
        foreach ($changes['sections'] ?? [] as $section) {
            if (!in_array((int)$section['sport_id'],$allowed,true)) continue;
            $site->sections()->where('sport_id',$section['sport_id'])->update(Arr::only($section,['title','description','sort_order']));
        }
    }

    public function restore(OwnerWebsite $site, int $versionId): void
    {
        $this->mutate($site,'Before restoring version '.$versionId,function ($locked) use ($versionId) {
            $data=$locked->versions()->findOrFail($versionId)->snapshot;
            $locked->update(array_replace(['design_tokens'=>null],Arr::only($data['settings'],self::FIELDS)));
            $this->setFeatures($locked,$data['features']);
            $locked->pages()->delete();
            foreach ($data['pages'] as $page) $locked->pages()->create(Arr::only($page,['slug','title','body']));
            foreach ($data['sections'] as $section) $locked->sections()->where('sport_id',$section['sport_id'])->update(Arr::only($section,['title','description','sort_order']));
        });
    }
}
