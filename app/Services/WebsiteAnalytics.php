<?php

namespace App\Services;

use App\Models\OwnerWebsite;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class WebsiteAnalytics
{
    public function summary(OwnerWebsite $site): array
    {
        $bookings = $site->bookings()->whereHas('court', fn ($q) => $q->where('admin_id', $site->admin_id));
        $subscriptions = Subscription::query()->where('owner_website_id', $site->id)->where('admin_id', $site->admin_id)
            ->whereHas('court', fn ($q) => $q->where('admin_id', $site->admin_id));
        $payments = Payment::query()->where('status','successful')->where(function ($q) use ($site) {
            $q->whereHas('booking', fn ($b) => $b->where('owner_website_id',$site->id)->whereHas('court', fn ($c) => $c->where('admin_id',$site->admin_id)))
              ->orWhereHas('subscription', fn ($s) => $s->where('owner_website_id',$site->id)->where('admin_id',$site->admin_id)->whereHas('court', fn ($c) => $c->where('admin_id',$site->admin_id)));
        });
        return [
            'bookings' => (clone $bookings)->count(),
            'confirmed' => (clone $bookings)->whereIn('booking_status',['confirmed','completed'])->count(),
            'subscriptions' => $subscriptions->count(),
            'payments' => $payments->count(),
            'favorites' => DB::table('owner_website_favorites')->join('courts','courts.id','=','owner_website_favorites.court_id')
                ->where('owner_website_id',$site->id)->where('courts.admin_id',$site->admin_id)->where('courts.status','approved')->count(),
        ];
    }
}
