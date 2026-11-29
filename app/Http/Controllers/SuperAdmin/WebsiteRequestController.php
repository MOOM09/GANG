<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CustomFeatureRequest;
use App\Models\Payment;
use Illuminate\Http\Request;

class WebsiteRequestController extends Controller
{
    public function index()
    {
        $requests=CustomFeatureRequest::with('website.admin')->latest('id')->paginate(15,['*'],'requests_page');
        $payments=Payment::with(['booking.court','subscription.court'])->where(fn ($query) => $query->whereHas('booking',fn ($q)=>$q->whereNotNull('owner_website_id'))->orWhereHas('subscription',fn ($q)=>$q->whereNotNull('owner_website_id')))->latest('id')->paginate(15,['*'],'payments_page');
        return view('super-admins.site-studio-requests',compact('requests','payments'));
    }

    public function update(Request $request, CustomFeatureRequest $featureRequest)
    {
        $data=$request->validate(['status'=>'required|in:under_review,rejected,planned','review_notes'=>'required|string|max:2000']);
        $featureRequest->update($data+['reviewed_by'=>auth('super_admin')->id(),'reviewed_at'=>now()]);
        return back()->with('success',__('Feature request reviewed.'));
    }
}
