<?php

namespace App\Services;

use App\Models\Court;
use App\Models\OwnerWebsite;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class WebsiteBusinessFeatures
{
    public function courts(OwnerWebsite $site)
    {
        return Court::query()->where('admin_id',$site->admin_id)->where('status','approved');
    }

    public function offers(OwnerWebsite $site)
    {
        return DB::table('owner_website_offers as o')->join('courts as c','c.id','=','o.court_id')
            ->where('o.owner_website_id',$site->id)->where('c.admin_id',$site->admin_id)->where('c.status','approved')
            ->select('o.*','c.name as court_name');
    }

    public function tournaments(OwnerWebsite $site)
    {
        return DB::table('owner_website_tournaments as t')->join('courts as c','c.id','=','t.court_id')
            ->where('t.owner_website_id',$site->id)->where('c.admin_id',$site->admin_id)->where('c.status','approved')
            ->select('t.*','c.name as court_name')->selectSub(DB::table('owner_website_tournament_entries as e')->selectRaw('count(*)')->whereColumn('e.tournament_id','t.id'),'entries_count');
    }

    public function customers(OwnerWebsite $site)
    {
        return User::query()->where('status','active')->where(function ($q) use ($site) {
            $q->whereIn('id',DB::table('bookings')->where('owner_website_id',$site->id)
                ->whereIn('court_id',$this->courts($site)->select('id'))->select('user_id'))
              ->orWhereIn('id',DB::table('subscriptions')->where('owner_website_id',$site->id)->where('admin_id',$site->admin_id)
                ->whereIn('court_id',$this->courts($site)->select('id'))->select('user_id'))
              ->orWhereIn('id',DB::table('owner_website_tournament_entries')->whereIn('tournament_id',DB::table('owner_website_tournaments')->where('owner_website_id',$site->id)->whereIn('court_id',$this->courts($site)->select('id'))->select('id'))->select('user_id'));
        });
    }

    public function notices(OwnerWebsite $site, User $user)
    {
        // A shared account may have records in several facilities. Never expose another owner's notices.
        return $user->notifications()->where(function ($q) use ($site) {
            $q->where('data->owner_website_id',$site->id)->orWhere(function ($q) use ($site) {
                $q->whereIn('data->type',['subscription_low_balance','waiting_list_offer'])
                    ->whereIn('data->court_id',$this->courts($site)->pluck('id')->map(fn ($id)=>(int)$id)->all());
            });
        });
    }
}
