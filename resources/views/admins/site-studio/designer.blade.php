@extends('admins.layout.app')
@section('title', app()->isLocale('ar') ? 'مصمم المواقع بالذكاء الاصطناعي' : 'AI Website Designer')
@section('page-title', app()->isLocale('ar') ? 'مصمم المواقع' : 'AI Website Designer')
@section('page-class', 'studio-workspace-page')
@push('styles')
<style>
    /* Focus mode: scoped to this view, not the rest of the owner dashboard. */
    .owner-layout:has(.studio-workspace-page) .owner-sidebar,
    .owner-layout:has(.studio-workspace-page) .owner-mobile-menu,
    .owner-layout:has(.studio-workspace-page) .sidebar-overlay { display:none !important; }
    .owner-layout:has(.studio-workspace-page) .owner-main { margin:0 !important; padding:0 !important; width:100% !important; max-width:none !important; flex:1; min-width:0; }
    .dashboard-layout .studio-workspace-page { max-width:none; padding:0; margin:0; min-width:0; }
    .studio-workspace { padding:16px; display:grid; gap:14px; min-width:0; }
    .studio-workspace h1,.studio-workspace h2,.studio-workspace h3,.studio-workspace p { margin:0; }
    .studio-workspace h1 { font-size:20px; line-height:1.4; overflow-wrap:anywhere; }
    .studio-workspace h2 { font-size:16px; }
    .studio-workspace h3 { font-size:14px; }
    .studio-muted { color:var(--admin-muted); font-size:12px; line-height:1.65; }
    .studio-top,.studio-tools,.studio-preview-bar,.studio-panel { background:var(--admin-surface); border:1px solid var(--admin-border); }
    .studio-top { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; border-radius:14px; padding:12px 16px; }
    .studio-identity,.studio-actions,.studio-preview-actions { display:flex; flex-wrap:wrap; align-items:center; gap:8px; }
    .studio-identity { min-width:0; }
    .studio-brand { display:grid; place-items:center; border-radius:11px; width:42px; height:42px; flex:none; background:var(--admin-primary-light); color:var(--admin-primary-dark); font-weight:900; }
    .studio-workspace .admin-button { min-height:36px; padding:7px 12px; font-size:12px; white-space:normal; }
    .studio-workspace .admin-button-outline { color:var(--admin-text); }
    .studio-workspace form { margin:0; }
    .studio-body { display:grid; grid-template-columns:minmax(290px,350px) minmax(0,1fr); gap:14px; align-items:stretch; min-width:0; min-height:600px; height:calc(100dvh - 114px); }
    .studio-tools { border-radius:14px; min-width:0; min-height:0; display:flex; flex-direction:column; overflow:hidden; }
    .studio-tools-heading { padding:14px 16px 10px; display:grid; gap:4px; }
    .studio-tabs { display:flex; gap:4px; padding:0 10px 10px; overflow-x:auto; border-bottom:1px solid var(--admin-border); flex:none; }
    .studio-tab,.studio-device { font:inherit; font-size:12px; font-weight:700; color:var(--admin-muted); border:1px solid transparent; background:transparent; padding:8px 10px; border-radius:8px; cursor:pointer; white-space:nowrap; }
    .studio-tab[aria-selected=true],.studio-device[aria-pressed=true] { background:var(--admin-primary-light); border-color:var(--admin-border); color:var(--admin-primary-dark); }
    .studio-pane { min-height:0; padding:14px; overflow:auto; }
    .studio-pane[hidden] { display:none !important; }
    .studio-pane.studio-chat-pane { flex:1; display:flex; flex-direction:column; padding:0; }
    .studio-conversation { flex:1; min-height:120px; overflow:auto; padding:14px; display:flex; flex-direction:column; gap:12px; }
    .studio-intro { padding:12px; border:1px solid var(--admin-border); background:var(--admin-background); border-radius:12px; display:grid; gap:8px; }
    .studio-example { font:inherit; font-size:12px; color:var(--admin-text); text-align:start; padding:9px 10px; background:var(--admin-surface); border:1px solid var(--admin-border); border-radius:8px; cursor:pointer; }
    .studio-message { max-width:92%; display:grid; gap:5px; align-self:flex-start; }
    .studio-message.user { align-self:flex-end; }
    .studio-message strong { font-size:11px; color:var(--admin-muted); }
    .studio-bubble { padding:10px 12px; background:var(--admin-background); border:1px solid var(--admin-border); border-radius:12px; white-space:pre-wrap; overflow-wrap:anywhere; }
    .studio-message.user .studio-bubble { background:var(--admin-primary-light); }
    .studio-composer { flex:none; padding:12px; border-top:1px solid var(--admin-border); display:grid; gap:8px; }
    .studio-workspace textarea,.studio-workspace input[type=text] { width:100%; min-width:0; border-radius:9px; font:inherit; }
    .studio-workspace textarea { resize:vertical; min-height:70px; padding:10px; }
    .studio-composer textarea { max-height:150px; }
    .studio-compose-foot { display:flex; align-items:center; justify-content:space-between; gap:8px; }
    .studio-stage { min-width:0; min-height:0; display:flex; flex-direction:column; border:1px solid var(--admin-border); border-radius:14px; background:var(--admin-background); overflow:hidden; }
    .studio-preview-bar { border:0; border-bottom:1px solid var(--admin-border); padding:10px 14px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; }
    .studio-preview-title { display:flex; align-items:center; gap:7px; font-size:13px; font-weight:800; }
    .studio-dot { display:inline-block; width:8px; height:8px; background:var(--admin-primary); border-radius:50%; }
    .studio-canvas { flex:1; min-height:0; padding:10px; display:flex; justify-content:center; overflow:hidden; }
    .studio-preview { width:100%; height:100%; border:1px solid var(--admin-border); border-radius:10px; background:white; color-scheme:light; }
    .studio-preview.is-mobile { width:min(390px,100%); }
    .studio-form,.studio-stack { display:grid; gap:10px; }
    .studio-form label { display:grid; gap:5px; font-size:12px; font-weight:700; }
    .studio-entry { border:1px solid var(--admin-border); border-radius:10px; padding:12px; display:grid; gap:9px; overflow-wrap:anywhere; }
    .studio-entry + .studio-entry { margin-top:8px; }
    .studio-entry summary { cursor:pointer; font-weight:700; }
    .studio-entry[open] summary { margin-bottom:10px; }
    .studio-check { display:flex !important; gap:9px !important; align-items:center; border:1px solid var(--admin-border); padding:12px; border-radius:10px; }
    .studio-check input { accent-color:var(--admin-primary); width:17px; height:17px; flex:none; }
    .studio-workspace .studio-danger { color:var(--admin-danger); }
    .studio-error { border:1px solid var(--admin-danger); color:var(--admin-danger); padding:10px; border-radius:10px; font-size:12px; overflow-wrap:anywhere; }
    @media(max-width:950px) { .studio-body { grid-template-columns:minmax(250px,300px) minmax(0,1fr); } }
    @media(max-width:740px) { .studio-workspace { padding:10px; gap:10px; } .studio-body { grid-template-columns:1fr; height:auto; min-height:0; } .studio-tools { min-height:480px; max-height:640px; } .studio-stage { height:650px; } .studio-top { padding:10px; } .studio-actions { width:100%; } .studio-canvas { padding:6px; } }
</style>
@endpush
@section('content')
@php
    $ar = app()->isLocale('ar');
    $tr = fn ($en, $arabic) => $ar ? $arabic : $en;
    $tabs = ['chat'=>$tr('Chat','المحادثة'), 'features'=>$tr('Features','الميزات'), 'pages'=>$tr('Pages','الصفحات'), 'versions'=>$tr('History','النسخ'), 'requests'=>$tr('Requests','الطلبات')];
    $featureNames = ['offers'=>'العروض والخصومات','tournaments'=>'البطولات','chatbot'=>'مساعد الزبائن الذكي','notifications'=>'إشعارات الزبائن','favorites'=>'المفضلة','analytics'=>'تحليلات المالك','group_games'=>'المباريات الجماعية','subscriptions'=>'الاشتراكات الرياضية','booking'=>'الحجز والدفع الإلكتروني (Stripe)','gallery'=>'معرض الصور','contact'=>'التواصل','maps'=>'الموقع الجغرافي','reviews'=>'التقييمات'];
    $examples = [$tr('Black background, neon green buttons, centered hero and compact cards.','خلفية سوداء وأزرار أخضر نيون وعنوان بالمنتصف وبطاقات ملاعب مدمجة.'), $tr('Make the courts page a list, and use rounded cards on the home page.','خلي الملاعب بقائمة عمودية وبطاقات الصفحة الرئيسية بحواف دائرية.'), $tr('Enable booking and reviews.','فعّل الحجز والتقييمات.')];
@endphp
<div class="studio-workspace" id="studio-workspace">
    <header class="studio-top">
        <div class="studio-identity">
            <a class="admin-button admin-button-outline" href="{{ route('admin.dashboard') }}">{{ $tr('Dashboard','لوحة الإدارة') }}</a>
            <span class="studio-brand" aria-hidden="true">AI</span>
            <div><h1>{{ $tr('Website Designer','مصمم المواقع') }}</h1><p class="studio-muted" dir="auto">{{ $site->name }}</p></div>
        </div>
        <div class="studio-actions">
            <a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.business.index') }}">{{ $tr('Manage features','إدارة الميزات') }}</a>
            <a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.settings') }}">{{ $tr('Settings & images','الإعدادات والصور') }}</a>
            <x-language-toggle :icon="true" />
            <x-theme-toggle />
            @if($site->is_published)<a class="admin-button admin-button-outline" href="{{ route('gang.sites.show',$site->slug) }}" target="_blank" rel="noopener">{{ $tr('Live website','الموقع المنشور') }}</a>@endif
            <form action="{{ route('admin.site-studio.publish') }}" method="POST">@csrf<button class="admin-button" type="submit">{{ $tr('Publish draft','نشر المسودة') }}</button></form>
        </div>
    </header>
    @if($errors->any())<div class="studio-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="studio-body">
        <aside class="studio-tools" aria-label="{{ $tr('Website editing tools','أدوات تعديل الموقع') }}">
            <div class="studio-tools-heading"><h2>{{ $tr('Design tools','أدوات التصميم') }}</h2><p class="studio-muted">{{ $tr('Changes stay in the draft until published.','التعديلات تبقى في المسودة حتى تنشرها.') }}</p></div>
            <nav class="studio-tabs" role="tablist" aria-label="{{ $tr('Editing sections','أقسام التعديل') }}">
                @foreach($tabs as $id=>$label)<button type="button" class="studio-tab" role="tab" id="studio-tab-{{ $id }}" aria-controls="studio-pane-{{ $id }}" aria-selected="{{ $id==='chat'?'true':'false' }}" tabindex="{{ $id==='chat'?'0':'-1' }}" data-studio-tab="{{ $id }}">{{ $label }}</button>@endforeach
            </nav>
            <section class="studio-pane studio-chat-pane" role="tabpanel" id="studio-pane-chat" aria-labelledby="studio-tab-chat">
                <div class="studio-conversation" id="studio-conversation" aria-label="{{ $tr('Conversation','المحادثة') }}">
                    @forelse($messages as $message)
                        <div class="studio-message {{ $message->role === 'user' ? 'user' : 'assistant' }}"><strong>{{ $message->role === 'user' ? $tr('You','أنت') : 'Gemini' }}</strong><div class="studio-bubble" dir="auto">{{ $message->content }}</div></div>
                    @empty
                        <div class="studio-intro"><h3>{{ $tr('What shall we build?','شو بدك تعدّل بموقعك؟') }}</h3><p class="studio-muted">{{ $tr('Customize colors, typography, layouts and pages, or activate ready-made features.','خصص الألوان والخطوط وتوزيع الأقسام، أضف صفحات أو فعّل الميزات الجاهزة.') }}</p>@foreach($examples as $example)<button type="button" class="studio-example" data-example="{{ $example }}">{{ $example }}</button>@endforeach</div>
                    @endforelse
                </div>
                <form class="studio-composer" id="studio-prompt-form" method="POST" action="{{ route('admin.site-studio.designer.prompt') }}">@csrf
                    <label for="studio-prompt" class="studio-muted">{{ $tr('Your prompt','اكتب طلبك') }}</label>
                    <textarea class="form-control" id="studio-prompt" name="prompt" rows="3" maxlength="2000" required dir="auto" placeholder="{{ $tr('Describe the change you want…','مثلاً: ضيف صفحة من نحن…') }}">{{ old('prompt') }}</textarea>
                    <div class="studio-compose-foot"><span class="studio-muted">{{ $tr('Draft only','تعديل المسودة فقط') }}</span><button class="admin-button" type="submit" id="studio-send" data-wait="{{ $tr('Generating…','جارٍ التوليد…') }}">{{ $tr('Send to AI','إرسال للذكاء الاصطناعي') }}</button></div>
                </form>
            </section>
            <section class="studio-pane" role="tabpanel" id="studio-pane-features" aria-labelledby="studio-tab-features" hidden>
                <form class="studio-form" action="{{ route('admin.site-studio.designer.features') }}" method="POST">@csrf
                    <h2>{{ $tr('Feature library','مكتبة الميزات') }}</h2><p class="studio-muted">{{ $tr('Booking includes GANG checkout. Disabling it does not cancel existing bookings.','الحجز يشمل الدفع عبر GANG. إيقافه لا يلغي الحجوزات الحالية.') }}</p>
                    @foreach($catalog as $feature)<label class="studio-check"><input type="checkbox" name="features[]" value="{{ $feature->key }}" @checked(in_array($feature->key,$enabled,true))>{{ $ar ? ($featureNames[$feature->key] ?? __($feature->name)) : __($feature->name) }}</label>@endforeach
                    <p class="studio-muted">{{ $tr('Booking payment gateway:','بوابة دفع الحجوزات:') }} {{ config('payments.gateway') === 'stripe' ? 'Stripe' : $tr('Demo / non-Stripe','تجريبي / غير Stripe') }}. {{ $tr('The central GANG account handles payments; no owner API key is needed.','الدفع بحساب GANG المركزي، ولا يحتاج المالك مفتاح API خاصاً.') }}</p>
                    <button class="admin-button" type="submit">{{ $tr('Save features','حفظ الميزات') }}</button>
                    <p class="studio-muted">{{ $tr('Group games open the existing GANG match and payment flow. Subscriptions use the facility-scoped form and central invoice.','المباريات الجماعية تفتح نظام المباريات والدفع الحالي في GANG. الاشتراكات تستخدم نموذجاً خاصاً بالمنشأة والفاتورة المركزية.') }}</p>
                    <h3>{{ $tr('Not yet available','ميزات تحتاج تطوير') }}</h3><p class="studio-muted">{{ $tr('Customer AI assistant, custom discounts, tournaments and custom notifications. Request these from the Requests tab.','مساعد AI للزبائن، الخصومات المخصصة، البطولات والإشعارات المخصصة. اطلبها من تبويب الطلبات.') }}</p>
                </form>
                @if($analytics !== null)
                    <div class="studio-stack" style="padding:16px">
                        <h2>{{ $tr('Owner analytics','تحليلات الموقع') }}</h2>
                        <p class="studio-muted">{{ $tr('All-time counts for this website only. Payments count successful records, not net revenue.','إحصاءات الموقع فقط منذ إنشائه. المدفوعات عدد العمليات الناجحة وليست صافي الإيرادات.') }}</p>
                        @foreach(['bookings'=>$tr('Bookings','الحجوزات'),'confirmed'=>$tr('Confirmed / completed','مؤكدة أو مكتملة'),'subscriptions'=>$tr('Subscriptions','الاشتراكات'),'payments'=>$tr('Successful payment records','سجلات الدفع الناجحة'),'favorites'=>$tr('Saved courts','مرات حفظ الملاعب')] as $key=>$label)
                            <div class="studio-entry"><span>{{ $label }}</span> <strong data-analytics-key="{{ $key }}">{{ $analytics[$key] }}</strong></div>
                        @endforeach
                    </div>
                @endif
            </section>
            <section class="studio-pane" role="tabpanel" id="studio-pane-pages" aria-labelledby="studio-tab-pages" hidden>
                <div class="studio-stack"><h2>{{ $tr('Website pages','صفحات الموقع') }}</h2>
                    @foreach($pages as $page)
                        <details class="studio-entry"><summary>{{ $page->title }}</summary><p class="studio-muted" dir="ltr">/{{ $page->slug }}</p><a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.preview',$page->slug) }}" target="_blank" rel="noopener">{{ $tr('Preview page','معاينة الصفحة') }}</a>
                            <form class="studio-form" method="POST" action="{{ route('admin.site-studio.designer.pages.save') }}">@csrf<input type="hidden" name="slug" value="{{ $page->slug }}"><label>{{ $tr('Title','العنوان') }}<input type="text" class="form-control" name="title" maxlength="120" value="{{ $page->title }}" required></label><label>{{ $tr('Content','المحتوى') }}<textarea name="body" class="form-control" rows="4" maxlength="5000" required>{{ $page->body }}</textarea></label><button class="admin-button" type="submit">{{ $tr('Save page','حفظ الصفحة') }}</button></form>
                            <form method="POST" action="{{ route('admin.site-studio.designer.pages.delete',$page->id) }}">@csrf @method('DELETE')<button class="admin-button admin-button-outline studio-danger" type="submit">{{ $tr('Delete from draft','حذف من المسودة') }}</button></form>
                        </details>
                    @endforeach
                    <details class="studio-entry" @if($pages->isEmpty()) open @endif><summary>{{ $tr('Add page','إضافة صفحة') }}</summary><form class="studio-form" method="POST" action="{{ route('admin.site-studio.designer.pages.save') }}">@csrf<label>{{ $tr('Slug','رابط الصفحة') }}<input class="form-control" type="text" name="slug" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="60" placeholder="about-us" dir="ltr" required></label><label>{{ $tr('Title','العنوان') }}<input class="form-control" type="text" name="title" maxlength="120" required></label><label>{{ $tr('Content','المحتوى') }}<textarea class="form-control" name="body" rows="4" maxlength="5000" required></textarea></label><button class="admin-button" type="submit">{{ $tr('Add page','إضافة صفحة') }}</button></form></details>
                </div>
            </section>
            <section class="studio-pane" role="tabpanel" id="studio-pane-versions" aria-labelledby="studio-tab-versions" hidden>
                <div class="studio-stack"><h2>{{ $tr('Version history','النسخ السابقة') }}</h2><p class="studio-muted">{{ $tr('Restore text, theme, pages and modules only, not media or bookings.','استعادة التصميم والنصوص والصفحات والميزات فقط، دون الصور والحجوزات.') }}</p>
                    @forelse($versions as $version)<div class="studio-entry"><strong>#{{ $version->id }} — {{ __($version->label) }}</strong><time class="studio-muted" datetime="{{ $version->created_at->toIso8601String() }}">{{ $version->created_at }}</time><form method="POST" action="{{ route('admin.site-studio.designer.restore',$version->id) }}">@csrf<button class="admin-button admin-button-outline" type="submit">{{ $tr('Restore to draft','استعادة إلى المسودة') }}</button></form></div>@empty<p class="studio-muted">{{ $tr('No saved versions yet.','لا توجد نسخ محفوظة بعد.') }}</p>@endforelse
                </div>
            </section>
            <section class="studio-pane" role="tabpanel" id="studio-pane-requests" aria-labelledby="studio-tab-requests" hidden>
                <div class="studio-stack"><h2>{{ $tr('Custom feature requests','طلبات الميزات') }}</h2><p class="studio-muted">{{ $tr('New features must be developed and tested by GANG before activation.','الميزات الجديدة تحتاج تطوير واختبار من فريق GANG قبل التفعيل.') }}</p><form class="studio-form" method="POST" action="{{ route('admin.site-studio.designer.request') }}">@csrf<label>{{ $tr('Describe the feature','وصف الميزة') }}<textarea name="description" class="form-control" rows="4" minlength="5" maxlength="2000" required></textarea></label><button class="admin-button" type="submit">{{ $tr('Submit request','إرسال الطلب') }}</button></form>
                    @foreach($requests as $item)<div class="studio-entry"><strong>{{ __($item->status) }}</strong><p dir="auto">{{ $item->description }}</p>@if($item->review_notes)<p class="studio-muted">{{ $item->review_notes }}</p>@endif</div>@endforeach
                </div>
            </section>
        </aside>
        <section class="studio-stage" aria-label="{{ $tr('Draft preview','معاينة المسودة') }}">
            <header class="studio-preview-bar"><div class="studio-preview-title"><span class="studio-dot"></span>{{ $tr('Draft preview','معاينة المسودة') }}</div><div class="studio-preview-actions"><button type="button" class="studio-device" data-device="desktop" aria-pressed="true">{{ $tr('Desktop','كمبيوتر') }}</button><button type="button" class="studio-device" data-device="mobile" aria-pressed="false">{{ $tr('Mobile','هاتف') }}</button><a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.preview') }}" target="_blank" rel="noopener">{{ $tr('Open preview','فتح المعاينة') }} ↗</a></div></header>
            <div class="studio-canvas"><iframe name="studio-preview-frame" id="studio-preview" class="studio-preview" title="{{ $tr('Draft preview','معاينة المسودة') }}" src="{{ route('admin.site-studio.preview') }}" loading="eager"></iframe></div>
        </section>
    </div>
    <noscript><p class="studio-muted">{{ $tr('Enable JavaScript to switch editing tabs and preview sizes.','فعّل JavaScript للتنقل بين أدوات التصميم وأحجام المعاينة.') }}</p></noscript>
</div>
@endsection
@push('scripts')
<script>
(() => {
    const root = document.getElementById('studio-workspace');
    if (!root) return;
    const tabs = Array.from(root.querySelectorAll('[data-studio-tab]'));
    const key = 'gang-studio-tab:{{ (int) $site->id }}';
    function select(tab, focus = false) {
        tabs.forEach(button => {
            const active = button === tab;
            button.setAttribute('aria-selected', String(active));
            button.tabIndex = active ? 0 : -1;
            document.getElementById(button.getAttribute('aria-controls')).hidden = !active;
        });
        if (focus) tab.focus();
        try { sessionStorage.setItem(key, tab.dataset.studioTab); } catch (_) {}
    }
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', event => {
            const rtl = document.documentElement.dir === 'rtl';
            let next = index;
            if (event.key === 'ArrowRight') next += rtl ? -1 : 1;
            else if (event.key === 'ArrowLeft') next += rtl ? 1 : -1;
            else if (event.key === 'Home') next = 0;
            else if (event.key === 'End') next = tabs.length - 1;
            else return;
            event.preventDefault(); select(tabs[(next + tabs.length) % tabs.length], true);
        });
    });
    let saved = 'chat';
    try { saved = sessionStorage.getItem(key) || 'chat'; } catch (_) {}
    select(tabs.find(tab => tab.dataset.studioTab === saved) || tabs[0]);
    const prompt = document.getElementById('studio-prompt');
    root.querySelectorAll('[data-example]').forEach(button => button.addEventListener('click', () => { prompt.value = button.dataset.example; prompt.focus(); }));
    const conversation = document.getElementById('studio-conversation');
    conversation.scrollTop = conversation.scrollHeight;
    document.getElementById('studio-prompt-form').addEventListener('submit', () => {
        const send = document.getElementById('studio-send'); send.disabled = true; send.textContent = send.dataset.wait;
    });
    root.querySelectorAll('[data-device]').forEach(button => button.addEventListener('click', () => {
        root.querySelectorAll('[data-device]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        document.getElementById('studio-preview').classList.toggle('is-mobile', button.dataset.device === 'mobile');
    }));
})();
</script>
@endpush
