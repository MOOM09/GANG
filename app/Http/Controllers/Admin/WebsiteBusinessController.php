<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OwnerWebsite;
use App\Services\WebsiteBusinessFeatures;
use App\Services\WebsiteDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebsiteBusinessController extends Controller
{
    private function mine(?string $feature=null): OwnerWebsite
    {
        $site=OwnerWebsite::where('admin_id',auth('admin')->id())->firstOrFail();
        if ($feature) abort_unless(in_array($feature,app(WebsiteDesign::class)->enabled($site),true),404);
        return $site;
    }
    public function index(WebsiteBusinessFeatures $features)
    {
        $site=$this->mine();
        $enabled=app(WebsiteDesign::class)->enabled($site);
        return view('admins.site-studio.business',['site'=>$site,'enabled'=>$enabled,'courts'=>$features->courts($site)->orderBy('name')->get(),
            'offers'=>$features->offers($site)->latest('o.id')->paginate(15,['*'],'offers_page'),
            'tournaments'=>$features->tournaments($site)->latest('t.id')->paginate(15,['*'],'tournaments_page'),
            'customers'=>$features->customers($site)->orderBy('name')->limit(250)->get(['id','name','email'])]);
    }
    public function offer(Request $request, WebsiteBusinessFeatures $features)
    {
        $site=$this->mine('offers');
        $data=$request->validate(['court_id'=>'required|integer','title'=>'required|string|max:120','percent'=>'required|integer|min:1|max:50',
            'starts_on'=>'required|date_format:Y-m-d|after_or_equal:today','ends_on'=>'required|date_format:Y-m-d|after_or_equal:starts_on']);
        $features->courts($site)->findOrFail($data['court_id']);
        DB::table('owner_website_offers')->insert($data+['owner_website_id'=>$site->id,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success',__('Offer saved. Published offers apply to new individual bookings.'));
    }
    public function removeOffer(int $offer)
    {
        $site=$this->mine();
        abort_unless(DB::table('owner_website_offers')->where('owner_website_id',$site->id)->where('id',$offer)->delete(),404);
        return back()->with('success',__('Offer removed. Existing bookings are unchanged.'));
    }
    public function tournament(Request $request, WebsiteBusinessFeatures $features)
    {
        $site=$this->mine('tournaments');
        $data=$request->validate(['court_id'=>'required|integer','title'=>'required|string|max:120','description'=>'nullable|string|max:2000',
            'starts_at'=>'required|date|after:now','capacity'=>'required|integer|min:2|max:256']);
        $features->courts($site)->findOrFail($data['court_id']);
        $data['starts_at']=\Illuminate\Support\Carbon::parse($data['starts_at'])->toDateTimeString();
        DB::table('owner_website_tournaments')->insert($data+['owner_website_id'=>$site->id,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success',__('Tournament registration opened. Reserve the court separately.'));
    }
    public function cancelTournament(int $tournament)
    {
        $site=$this->mine();
        $row=DB::table('owner_website_tournaments')->where('owner_website_id',$site->id)->where('id',$tournament);
        abort_unless($row->exists(),404);
        $row->update(['cancelled'=>true,'updated_at'=>now()]);
        return back()->with('success',__('Tournament cancelled.'));
    }
    public function entrants(int $tournament)
    {
        $site=$this->mine();
        $event=DB::table('owner_website_tournaments')->where('owner_website_id',$site->id)->where('id',$tournament)->first();
        abort_unless($event,404);
        $players=DB::table('owner_website_tournament_entries as e')->join('users as u','u.id','=','e.user_id')->where('e.tournament_id',$event->id)->select('u.name','e.created_at')->paginate(30);
        return view('admins.site-studio.entrants',compact('event','players'));
    }
    public function notifyCustomer(Request $request, WebsiteBusinessFeatures $features)
    {
        $site=$this->mine('notifications');
        abort_unless($site->hasAccess() && in_array('notifications',app(WebsiteDesign::class)->enabled($site,true),true),404);
        $data=$request->validate(['user_id'=>'required|integer','message'=>'required|string|max:500']);
        $user=$features->customers($site)->findOrFail($data['user_id']);
        $user->notify(new \App\Notifications\WebsiteCustomerNotice($site->id,$data['message']));
        return back()->with('success',__('In-app notice sent.'));
    }
}
