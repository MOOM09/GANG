<?php

namespace App\Http\Controllers;

use App\Models\OwnerWebsite;
use App\Services\TenantAuthFlow;
use App\Services\WebsiteBusinessFeatures;
use App\Services\WebsiteCustomerAssistant;
use App\Services\WebsiteDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WebsiteBusinessController extends Controller
{
    private function site(Request $request,string $slug,string $feature): OwnerWebsite
    {
        $website=TenantAuthFlow::enter($request,$slug);
        abort_unless(in_array($feature,app(WebsiteDesign::class)->enabled($website,true),true),404);
        return $website;
    }
    public function offers(Request $request,string $slug,WebsiteBusinessFeatures $business)
    {
        $website=$this->site($request,$slug,'offers');
        $items=$business->offers($website)->where('ends_on','>=',today()->toDateString())->orderBy('starts_on')->paginate(15);
        return view('site-studio.business',['website'=>$website,'screen'=>'offers','items'=>$items]);
    }
    public function tournaments(Request $request,string $slug,WebsiteBusinessFeatures $business)
    {
        $website=$this->site($request,$slug,'tournaments');
        $items=$business->tournaments($website)->where('t.starts_at','>',now())->orderBy('t.starts_at')->paginate(15);
        $joined=$request->user('web') ? DB::table('owner_website_tournament_entries')->where('user_id',$request->user('web')->id)->whereIn('tournament_id',$items->pluck('id'))->pluck('tournament_id')->map(fn ($id)=>(int)$id)->all() : [];
        return view('site-studio.business',['website'=>$website,'screen'=>'tournaments','items'=>$items,'joined'=>$joined]);
    }
    public function join(Request $request,string $slug,int $tournament,WebsiteBusinessFeatures $business)
    {
        $website=$this->site($request,$slug,'tournaments');
        DB::transaction(function () use ($website,$request,$tournament,$business) {
            $event=DB::table('owner_website_tournaments')->where('owner_website_id',$website->id)->where('id',$tournament)->lockForUpdate()->first();
            abort_unless($event && $business->courts($website)->whereKey($event->court_id)->exists(),404);
            $entries=DB::table('owner_website_tournament_entries')->where('tournament_id',$event->id);
            if ((clone $entries)->where('user_id',$request->user('web')->id)->exists()) return;
            if ($event->cancelled || now()->gte($event->starts_at) || $entries->count()>=$event->capacity) throw ValidationException::withMessages(['tournament'=>__('Registration is closed.')]);
            DB::table('owner_website_tournament_entries')->insert(['tournament_id'=>$event->id,'user_id'=>$request->user('web')->id,'created_at'=>now(),'updated_at'=>now()]);
        });
        return redirect()->route('gang.sites.tournaments',$slug)->with('success',__('Tournament registration confirmed.'));
    }
    public function leave(Request $request,string $slug,int $tournament)
    {
        $website=$this->site($request,$slug,'tournaments');
        DB::transaction(function () use ($website,$request,$tournament) {
            $event=DB::table('owner_website_tournaments')->where('owner_website_id',$website->id)->where('id',$tournament)->lockForUpdate()->first();
            abort_unless($event && now()->lt($event->starts_at),404);
            DB::table('owner_website_tournament_entries')->where('tournament_id',$event->id)->where('user_id',$request->user('web')->id)->delete();
        });
        return redirect()->route('gang.sites.tournaments',$slug)->with('success',__('Registration cancelled.'));
    }
    public function chatbot(Request $request,string $slug)
    {
        $website=$this->site($request,$slug,'chatbot');
        return view('site-studio.business',['website'=>$website,'screen'=>'chatbot']);
    }
    public function ask(Request $request,string $slug,WebsiteCustomerAssistant $assistant)
    {
        $website=$this->site($request,$slug,'chatbot');
        $question=$request->validate(['question'=>'required|string|max:1000'])['question'];
        try {
            $answer=$assistant->answer($website,$question);
        } catch (\Throwable $e) {
            // Do not expose provider response, prompts, or credentials.
            \Illuminate\Support\Facades\Log::warning('Tenant customer AI failed',['website_id'=>$website->id,'exception'=>get_class($e)]);
            return redirect()->route('gang.sites.chatbot',$slug)->withErrors(['question'=>__('AI assistant is temporarily unavailable.')])->withInput();
        }
        return view('site-studio.business',compact('website','question','answer')+['screen'=>'chatbot']);
    }
    public function notifications(Request $request,string $slug,WebsiteBusinessFeatures $business)
    {
        $website=$this->site($request,$slug,'notifications');
        $items=$business->notices($website,$request->user('web'))->paginate(20);
        return view('site-studio.business',['website'=>$website,'screen'=>'notifications','items'=>$items]);
    }
    public function markRead(Request $request,string $slug,string $notice,WebsiteBusinessFeatures $business)
    {
        $website=$this->site($request,$slug,'notifications');
        $business->notices($website,$request->user('web'))->findOrFail($notice)->markAsRead();
        return redirect()->route('gang.sites.notifications',$slug);
    }
}
