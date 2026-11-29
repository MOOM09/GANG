@extends('admins.layout.app')
@section('title', app()->isLocale('ar') ? 'إدارة ميزات الموقع' : 'Manage website features')
@section('page-title', app()->isLocale('ar') ? 'إدارة ميزات الموقع' : 'Manage website features')
@push('styles')
<style>
    .business-manage{display:grid;gap:18px;max-width:1100px;margin:0 auto}.business-panel{border:1px solid var(--admin-border,#ddd);border-radius:14px;padding:22px;background:var(--admin-surface,#fff)}
    .business-panel h2{font-size:20px;margin:0 0 12px}.business-panel form.fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;margin:20px 0}.business-panel label{display:grid;gap:6px;font-size:13px}
    .business-panel input,.business-panel select,.business-panel textarea{width:100%;border:1px solid var(--admin-border,#ccc);padding:10px;background:var(--admin-surface,#fff);color:var(--admin-text,inherit);border-radius:8px;box-sizing:border-box}.business-item{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;border-top:1px solid var(--admin-border,#ddd);padding:14px 0}.business-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.business-actions form{margin:0}
    .business-intro{display:flex;gap:14px;flex-wrap:wrap;align-items:center;justify-content:space-between}.business-panel p{margin:8px 0}
</style>
@endpush
@section('content')
@php($tr=fn($en,$ar)=>app()->isLocale('ar')?$ar:$en)
<div class="business-manage">
    <header class="business-intro"><div><h1>{{ $tr('Business features','إدارة ميزات الموقع') }}</h1><p>{{ $site->name }}</p></div><a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.designer.index') }}">{{ $tr('Back to designer','العودة للمصمم') }}</a></header>
    <p>{{ $tr('Enable features in the designer and publish them. The business records below are live data, not design versions.','فعّل الميزات من المصمم وانشر الموقع. البيانات أدناه تشغيلية ومباشرة وليست نسخ تصميم.') }}</p>
    @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
    @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    @if(in_array('offers',$enabled,true))
        <section class="business-panel">
            <h2>{{ $tr('Discounts & offers','الخصومات والعروض') }}</h2>
            <p>{{ $tr('One best discount applies to new individual bookings on both GANG and this site, for the selected court and booking dates. Existing bookings are not retroactively discounted.','يُطبّق أعلى خصم على الحجوزات الفردية الجديدة في GANG وموقعك، للملعب والتواريخ المحددة. الحجوزات السابقة لا تتغير بأثر رجعي.') }}</p>
            <form class="fields" method="POST" action="{{ route('admin.site-studio.business.offers.store') }}">@csrf
                <label>{{ $tr('Title','اسم العرض') }}<input name="title" required maxlength="120"></label>
                <label>{{ $tr('Court','الملعب') }}<select name="court_id" required>@foreach($courts as $court)<option value="{{ $court->id }}">{{ $court->name }}</option>@endforeach</select></label>
                <label>{{ $tr('Discount %','نسبة الخصم %') }}<input type="number" min="1" max="50" name="percent" required></label>
                <label>{{ $tr('Starts','من تاريخ') }}<input type="date" name="starts_on" min="{{ today()->toDateString() }}" required></label>
                <label>{{ $tr('Ends','إلى تاريخ') }}<input type="date" name="ends_on" min="{{ today()->toDateString() }}" required></label>
                <button class="admin-button" type="submit">{{ $tr('Create offer','إنشاء عرض') }}</button>
            </form>
            @forelse($offers as $offer)
                <div class="business-item"><div><strong>{{ $offer->title }} · {{ $offer->percent }}%</strong><p>{{ $offer->court_name }} · {{ $offer->starts_on }} — {{ $offer->ends_on }}</p></div><form action="{{ route('admin.site-studio.business.offers.destroy',$offer->id) }}" method="POST">@csrf @method('DELETE')<button class="admin-button admin-button-outline" type="submit">{{ $tr('Remove','حذف') }}</button></form></div>
            @empty
                <p>{{ $tr('No offers yet.','لا توجد عروض.') }}</p>
            @endforelse
            {{ $offers->links() }}
        </section>
    @endif
    @if(in_array('tournaments',$enabled,true))
        <section class="business-panel">
            <h2>{{ $tr('Tournament registration','تسجيل البطولات') }}</h2>
            <p>{{ $tr('Free registration only. Reserve the court separately; fixtures and scoring are managed outside this module.','التسجيل مجاني. احجز الملعب بشكل منفصل؛ جدول المواجهات والنتائج غير آليين في هذه النسخة.') }}</p>
            <form class="fields" method="POST" action="{{ route('admin.site-studio.business.tournaments.store') }}">@csrf
                <label>{{ $tr('Title','اسم البطولة') }}<input name="title" maxlength="120" required></label>
                <label>{{ $tr('Court','الملعب') }}<select name="court_id" required>@foreach($courts as $court)<option value="{{ $court->id }}">{{ $court->name }}</option>@endforeach</select></label>
                <label>{{ $tr('Starts at','الموعد') }}<input type="datetime-local" name="starts_at" required></label>
                <label>{{ $tr('Capacity','عدد اللاعبين') }}<input type="number" name="capacity" min="2" max="256" required></label>
                <label>{{ $tr('Description','الوصف') }}<textarea name="description" maxlength="2000" rows="2"></textarea></label>
                <button class="admin-button" type="submit">{{ $tr('Create tournament','إنشاء بطولة') }}</button>
            </form>
            @forelse($tournaments as $event)
                <div class="business-item"><div><strong>{{ $event->title }} · {{ $event->entries_count }}/{{ $event->capacity }}</strong><p>{{ $event->court_name }} · {{ $event->starts_at }} @if($event->cancelled) — {{ $tr('Cancelled','ملغاة') }} @endif</p></div><div class="business-actions"><a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.business.tournaments.players',$event->id) }}">{{ $tr('Players','اللاعبون') }}</a>
                    @if(!$event->cancelled)<form action="{{ route('admin.site-studio.business.tournaments.cancel',$event->id) }}" method="POST">@csrf @method('PATCH')<button class="admin-button admin-button-outline" type="submit">{{ $tr('Cancel','إلغاء') }}</button></form>@endif
                </div></div>
            @empty
                <p>{{ $tr('No tournaments yet.','لا توجد بطولات.') }}</p>
            @endforelse
            {{ $tournaments->links() }}
        </section>
    @endif
    @if(in_array('notifications',$enabled,true))
        <section class="business-panel"><h2>{{ $tr('Customer notices','إشعارات الزبائن') }}</h2>
            <p>{{ $tr('Send a private in-app notice to a customer who booked, subscribed or registered via this site. No SMS or email is sent. Publish the feature first.','أرسل إشعارًا داخليًا خاصًا لزبون حجز أو اشترك أو سجّل ببطولة من موقعك. لا يتم إرسال SMS أو بريد. انشر الميزة أولًا.') }}</p>
            <form class="fields" method="POST" action="{{ route('admin.site-studio.business.notifications.store') }}">@csrf
                <label>{{ $tr('Customer','الزبون') }}<select name="user_id" required><option value="">{{ $tr('Choose customer','اختر زبونًا') }}</option>@foreach($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->name }} · {{ $customer->email }}</option>@endforeach</select></label>
                <label>{{ $tr('Message','الرسالة') }}<textarea name="message" required maxlength="500" rows="3"></textarea></label>
                <button class="admin-button" type="submit">{{ $tr('Send notice','إرسال إشعار') }}</button>
            </form>
        </section>
    @endif
    @if(in_array('chatbot',$enabled,true))<section class="business-panel"><h2>{{ $tr('Customer AI assistant','مساعد الزبائن الذكي') }}</h2><p>{{ $tr('Answers public questions about your approved courts. It cannot create bookings or make payments.','يجيب عن الأسئلة العامة حول ملاعبك المعتمدة. لا ينشئ حجوزات أو مدفوعات.') }}</p>@if($site->is_published && in_array('chatbot',app(\App\Services\WebsiteDesign::class)->enabled($site,true),true))<a class="admin-button" href="{{ route('gang.sites.chatbot',$site->slug) }}">{{ $tr('Open assistant','فتح المساعد') }}</a>@endif</section>@endif
    @if(!array_intersect($enabled,['offers','tournaments','notifications','chatbot']))<section class="business-panel"><p>{{ $tr('Activate a business feature in the designer first.','فعّل ميزة من المصمم أولًا.') }}</p></section>@endif
</div>
@endsection
