<?php

namespace App\Services;

use App\Models\Court;
use App\Models\OwnerWebsite;
use Illuminate\Support\Facades\DB;

/** Published offers affect new individual bookings on either front end. No stacking. */
final class WebsiteOffers
{
    public function percent(Court $court, string $date): int
    {
        $site = OwnerWebsite::with('admin')->where('admin_id',$court->admin_id)->first();
        if (!$site || !$site->hasAccess() || !in_array('offers',app(WebsiteDesign::class)->enabled($site,true),true)) return 0;
        return max(0,min(50,(int) DB::table('owner_website_offers')->where('owner_website_id',$site->id)
            ->where('court_id',$court->id)->where('starts_on','<=',$date)->where('ends_on','>=',$date)->max('percent')));
    }

    public static function discounted(array $price, int $percent): array
    {
        if ($percent <= 0) return $price;
        $original = (int) round((float) $price['total_price']*100);
        $total = (int) round($original*(100-$percent)/100);
        // Do not create an unpayable zero or sub-minimum USD charge by discounting.
        if ($total < 50) return $price;
        $deposit = min($total,(int) round((float) $price['deposit_amount']*100));
        if ($deposit > 0 && $total-$deposit < 50) $deposit=$total;
        return ['total_price'=>number_format($total/100,2,'.',''),'deposit_amount'=>number_format($deposit/100,2,'.','')];
    }
}
