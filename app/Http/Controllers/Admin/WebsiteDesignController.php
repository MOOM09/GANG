<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OwnerWebsite;
use App\Services\WebsiteDesign;
use App\Services\WebsitePromptEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class WebsiteDesignController extends Controller
{
    private function mine(): OwnerWebsite
    {
        return OwnerWebsite::where('admin_id',auth('admin')->id())->firstOrFail();
    }

    public function index(WebsiteDesign $design)
    {
        $site=$this->mine();
        $enabled = $design->enabled($site);
        return view('admins.site-studio.designer',[
            'analytics'=>in_array('analytics',$enabled,true) ? app(\App\Services\WebsiteAnalytics::class)->summary($site) : null,
            'site'=>$site,'enabled'=>$enabled, 'catalog'=>\App\Models\Feature::orderBy('name')->get(),
            'messages'=>$site->messages()->latest('id')->limit(30)->get()->reverse(),
            'versions'=>$site->versions()->latest('id')->limit(30)->get(['id','label','created_at']),
            'pages'=>$site->pages()->orderBy('slug')->get(), 'requests'=>$site->customRequests()->latest('id')->limit(30)->get(),
        ]);
    }

    public function prompt(Request $request, WebsiteDesign $design, WebsitePromptEngine $engine)
    {
        $prompt=$request->validate(['prompt'=>'required|string|max:2000'])['prompt'];
        $site=$this->mine();
        $before=$design->snapshot($site);
        try {
            $result=$engine->propose($site,$prompt,$before);
            $design->mutate($site,'Before AI edit',function ($locked) use ($before,$result,$prompt,$design) {
                if ($design->snapshot($locked)!==$before) throw ValidationException::withMessages(['prompt'=>'The draft changed. Please try again.']);
                $design->apply($locked,$result['changes']);
                $locked->messages()->create(['role'=>'user','content'=>$prompt]);
                $locked->messages()->create(['role'=>'assistant','content'=>$result['reply']]);
                if (!empty($result['custom_request'])) $locked->customRequests()->firstOrCreate(['description'=>$result['custom_request'],'status'=>'pending']);
                $locked->update(['ai_generated_at'=>now()]);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Illuminate\Http\Client\RequestException $e) {
            $status=$e->response->status();
            Log::warning('Website design Gemini HTTP failure',['site_id'=>$site->id,'status'=>$status]);
            $message=match ($status) {
                400=>__('Gemini rejected the request. Check the configured model and API settings.'),
                401,403=>__('Gemini authentication failed. Check the API key and project permissions.'),
                404=>__('Gemini model not found. Check SITE_STUDIO_GEMINI_MODEL.'),
                429=>__('Gemini quota or rate limit reached. Check the project quota and billing.'),
                500,502,503,504=>__('Gemini is temporarily unavailable. Try again later.'),
                default=>__('Gemini request failed. Check the application log for the HTTP status.'),
            };
            return back()->with('error',$message.' (HTTP '.$status.')')->withInput();
        } catch (Throwable $e) {
            // Do not log credentials, model output, or customer prompts.
            Log::warning('Website design request failed',['site_id'=>$site->id,'exception'=>get_class($e)]);
            return back()->with('error',__('AI generation failed: check Gemini configuration or quota, and retry.'))->withInput();
        }
        return back()->with('success',__('Draft updated. Preview and publish when ready.'));
    }

    public function features(Request $request, WebsiteDesign $design)
    {
        $data=$request->validate(['features'=>'nullable|array','features.*'=>['distinct',\Illuminate\Validation\Rule::in(WebsiteDesign::KEYS)]]);
        $design->mutate($this->mine(),'Before feature changes',fn ($site)=>$design->setFeatures($site,$data['features']??[]));
        return back()->with('success',__('Draft updated. Preview and publish when ready.'));
    }

    public function savePage(Request $request, WebsiteDesign $design)
    {
        $page=$request->validate(['slug'=>['required','string','max:60','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D'],'title'=>'required|string|max:120','body'=>'required|string|max:5000']);
        $design->mutate($this->mine(),'Before page change',function ($site) use ($page) {
            if (!$site->pages()->where('slug',$page['slug'])->exists() && $site->pages()->count()>=10) throw ValidationException::withMessages(['slug'=>'Maximum 10 pages.']);
            $site->pages()->updateOrCreate(['slug'=>$page['slug']],['title'=>$page['title'],'body'=>$page['body']]);
        });
        return back()->with('success',__('Draft updated. Preview and publish when ready.'));
    }

    public function deletePage(int $page, WebsiteDesign $design)
    {
        $design->mutate($this->mine(),'Before deleting page',fn ($site)=>$site->pages()->findOrFail($page)->delete());
        return back()->with('success',__('Draft updated. Preview and publish when ready.'));
    }

    public function restore(int $version, WebsiteDesign $design)
    {
        $design->restore($this->mine(),$version);
        return back()->with('success',__('Draft restored. Publish when ready.'));
    }

    public function requestFeature(Request $request)
    {
        $data=$request->validate(['description'=>'required|string|min:5|max:2000']);
        $this->mine()->customRequests()->firstOrCreate(['description'=>$data['description'],'status'=>'pending']);
        return back()->with('success',__('Feature request submitted for review.'));
    }
}
