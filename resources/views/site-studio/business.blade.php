@extends('site-studio.transaction-layout')
@php
    $tr=fn($en,$ar)=>app()->isLocale('ar')?$ar:$en;
    $heading=match($screen){'offers'=>$tr('Offers','العروض'),'tournaments'=>$tr('Tournaments','البطولات'),'notifications'=>$tr('Notifications','الإشعارات'),default=>$tr('AI assistant','المساعد الذكي')};
@endphp
@section('title', $heading)
@push('styles')
<style>
.tenant-business{max-width:1050px;margin:40px auto;padding:0 20px}.tenant-business h1{font-size:clamp(28px,5vw,44px);margin-bottom:14px}.tenant-business-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px}.tenant-business-card{border:1px solid var(--line,#dce4de);background:var(--layer,#fff);color:var(--ink,#173326);border-radius:var(--site-radius,16px);padding:24px;min-width:0}.tenant-business-card h2{font-size:21px;margin:0 0 12px;overflow-wrap:anywhere}.tenant-business-card p{overflow-wrap:anywhere;white-space:pre-line}.tenant-business-card .button{display:inline-flex;margin-top:12px;background:var(--accent,#176b43);color:var(--accent-ink,#fff);border-radius:var(--site-radius,10px)}.tenant-business-form{display:grid;gap:12px}.tenant-business-form textarea{width:100%;box-sizing:border-box;padding:14px;border:1px solid var(--line,#bdcec3);background:var(--bg,#fff);color:var(--ink,#173326);border-radius:10px}.tenant-business-alert{padding:12px;margin:12px 0;border:1px solid var(--line,#bdcec3);border-radius:10px}.tenant-business-meta{opacity:.8;font-size:13px}
</style>
@endpush
@section('content')
<div class="tenant-business">
    <h1>{{ $heading }}</h1>
    @if(session('success'))<p class="tenant-business-alert" role="status">{{ session('success') }}</p>@endif
    @foreach($errors->all() as $error)<p class="tenant-business-alert" role="alert">{{ $error }}</p>@endforeach
    @if($screen==='offers')
        <p>{{ $tr('Discounts are applied automatically to eligible new individual bookings. The checkout displays the final price.','تُطبّق الخصومات تلقائيًا على الحجوزات الفردية الجديدة المؤهلة. السعر النهائي يظهر قبل الدفع.') }}</p>
        <div class="tenant-business-grid">
            @forelse($items as $item)
                <article class="tenant-business-card"><h2>{{ $item->title }}</h2><strong style="font-size:32px">{{ $item->percent }}%</strong><p>{{ $item->court_name }}</p><p class="tenant-business-meta">{{ $item->starts_on }} — {{ $item->ends_on }}</p>
                    @if(in_array('booking',app(\App\Services\WebsiteDesign::class)->enabled($website,true),true))<a class="button" href="{{ route('gang.sites.book',['slug'=>$website->slug,'court_id'=>$item->court_id]) }}">{{ __('Book now') }}</a>@endif
                </article>
            @empty
                <p>{{ $tr('No current offers.','لا توجد عروض حالية.') }}</p>
            @endforelse
        </div>
    @elseif($screen==='tournaments')
        <div class="tenant-business-grid">
            @forelse($items as $item)
                <article class="tenant-business-card"><h2>{{ $item->title }}</h2><p>{{ $item->description }}</p><p>{{ $item->court_name }} · {{ $item->starts_at }}</p><p>{{ $item->entries_count }}/{{ $item->capacity }} · {{ $tr('Free registration','تسجيل مجاني') }}</p>
                    @if($item->cancelled)<p>{{ $tr('Cancelled','ملغاة') }}</p>
                    @elseif(in_array((int)$item->id,$joined,true))<p>{{ $tr('You are registered','أنت مسجّل') }}</p><form action="{{ route('gang.sites.tournaments.leave',[$website->slug,$item->id]) }}" method="POST">@csrf @method('DELETE')<button class="button" type="submit">{{ $tr('Cancel registration','إلغاء التسجيل') }}</button></form>
                    @elseif($item->entries_count<$item->capacity)
                        @auth('web')
                            <form action="{{ route('gang.sites.tournaments.join',[$website->slug,$item->id]) }}" method="POST">@csrf<button class="button" type="submit">{{ $tr('Register','سجّل الآن') }}</button></form>
                        @else
                            <a class="button" href="{{ route('gang.sites.login',['slug'=>$website->slug,'next'=>request()->getRequestUri()]) }}">{{ __('Log in') }}</a>
                        @endauth
                    @else<p>{{ $tr('Full','مكتملة العدد') }}</p>@endif
                </article>
            @empty
                <p>{{ $tr('No upcoming tournaments.','لا توجد بطولات قادمة.') }}</p>
            @endforelse
        </div>
    @elseif($screen==='notifications')
        <div class="tenant-business-grid">
            @forelse($items as $item)
                <article class="tenant-business-card"><p>{{ $item->data['message']??'' }}</p><p class="tenant-business-meta">{{ $item->created_at }}</p>
                    @if(!$item->read_at)<form method="POST" action="{{ route('gang.sites.notifications.read',[$website->slug,$item->id]) }}">@csrf<button class="button" type="submit">{{ $tr('Mark as read','تحديد كمقروء') }}</button></form>@endif
                </article>
            @empty
                <p>{{ $tr('No notifications.','لا توجد إشعارات.') }}</p>
            @endforelse
        </div>
    @else
        <section class="tenant-business-card" style="max-width:720px">
            <h2>{{ $tr('Ask about this facility','اسأل عن الملاعب والخدمات') }}</h2>
            <p>{{ $tr('The assistant provides public information. Do not enter passwords or payment details. AI answers may be inaccurate; verify the final price and availability in the booking form.','المساعد يقدم معلومات عامة. لا تدخل كلمات المرور أو بيانات الدفع. تحقق من السعر والتوفر من نموذج الحجز.') }}</p>
            @isset($answer)<div class="tenant-business-alert"><strong>{{ $question }}</strong><p>{{ $answer }}</p></div>@endisset
            <form class="tenant-business-form" method="POST" action="{{ route('gang.sites.chatbot.ask',$website->slug) }}">@csrf<label for="site-question">{{ $tr('Your question','سؤالك') }}</label><textarea id="site-question" name="question" required maxlength="1000" rows="4">{{ old('question') }}</textarea><button class="button" type="submit">{{ $tr('Ask AI','اسأل الذكاء الاصطناعي') }}</button></form>
        </section>
    @endif
    @isset($items){{ $items->links() }}@endisset
</div>
@endsection
