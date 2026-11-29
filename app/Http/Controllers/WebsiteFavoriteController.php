<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\OwnerWebsite;
use App\Services\WebsiteDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WebsiteFavoriteController extends Controller
{
    public function update(Request $request, string $slug, int $court, WebsiteDesign $design)
    {
        $site = OwnerWebsite::with('admin')->where('slug',$slug)->firstOrFail();
        abort_unless($site->hasAccess() && $site->html_path && Storage::disk('local')->exists($site->html_path),404);
        abort_unless(in_array('favorites',$design->enabled($site,true),true),404);
        $court = Court::where('admin_id',$site->admin_id)->where('status','approved')->findOrFail($court);
        $data = $request->validate(['saved'=>'required|boolean']);
        $key = ['owner_website_id'=>$site->id,'user_id'=>$request->user('web')->id,'court_id'=>$court->id];
        if ($data['saved']) {
            DB::table('owner_website_favorites')->insertOrIgnore($key + ['created_at'=>now(),'updated_at'=>now()]);
        } else {
            DB::table('owner_website_favorites')->where($key)->delete();
        }
        return redirect()->route('gang.sites.court',[$site->slug,$court->id]);
    }
}
