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
    .studio-brand { display:grid; place-items:center; border-radius:11px; width:54px; height:54px; flex:none; padding:5px; box-sizing:border-box; background:#fff; border:1px solid var(--admin-border); }
    .studio-brand img { display:block; width:100%; height:100%; min-width:0; object-fit:contain; }
    .studio-brand:focus-visible { outline:2px solid var(--admin-primary); outline-offset:3px; }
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
    .studio-versions-pane { flex:1; min-height:0; overflow:auto; overscroll-behavior:contain; }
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
    .studio-mobile-switch{display:none}
    .owner-layout:has(.studio-workspace-page) .owner-content.studio-workspace-page{padding:0!important;width:100%;max-width:100%;min-width:0}
    @media(max-width:740px) { .studio-workspace { padding:10px; gap:10px; } .studio-body { grid-template-columns:1fr; height:auto; min-height:0; } .studio-tools { min-height:480px; max-height:640px; } .studio-stage { height:650px; } .studio-top { padding:10px; } .studio-actions { width:100%; } .studio-canvas { padding:6px; } }
    @media(max-width:740px){
        .studio-workspace{padding:8px;width:100%;box-sizing:border-box;gap:8px}
        .studio-top{gap:10px;padding:10px;min-width:0}
        .studio-identity{width:100%;gap:8px;flex-wrap:wrap}
        .studio-identity>div{min-width:0;flex:1}
        .studio-workspace h1{font-size:17px}
        .studio-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px;align-items:stretch}
        .studio-actions>.admin-button,.studio-actions>form,.studio-actions>form>button{width:100%;min-width:0}
        .studio-actions>.gang-language-toggle,.studio-actions>.gang-theme-toggle{justify-self:center}
        .studio-workspace .admin-button{min-height:42px;line-height:1.4;padding:7px 9px}
        .studio-mobile-switch{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px;padding:5px;border:1px solid var(--admin-border);border-radius:12px;background:var(--admin-surface)}
        .studio-mobile-switch button{font:inherit;font-size:13px;font-weight:700;min-height:44px;border:1px solid transparent;border-radius:8px;background:transparent;color:var(--admin-text);cursor:pointer}
        .studio-mobile-switch button[aria-pressed=true]{background:var(--admin-primary-light);border-color:var(--admin-border);color:var(--admin-primary-dark)}
        .studio-body{display:grid;grid-template-columns:minmax(0,1fr);height:auto;min-height:0;gap:8px}
        .studio-tools{height:clamp(400px,68dvh,650px);min-height:0;max-height:none}
        .studio-workspace.mobile-preview .studio-tools{display:none}
        .studio-workspace:not(.mobile-preview) .studio-stage{display:none}
        .studio-stage{height:clamp(420px,78dvh,850px)}
        .studio-tabs{min-width:0;overflow-x:auto;flex-wrap:nowrap;padding-inline:6px;gap:3px}
        .studio-tab{flex:none;padding:9px 8px;min-height:40px}
        .studio-preview-bar{padding:8px;gap:6px}
        .studio-preview-actions{min-width:0;gap:5px}
        .studio-preview-actions [data-device=desktop]{display:none}
        .studio-preview-actions [data-device=mobile]{display:none}
        .studio-canvas{padding:4px;min-width:0}
        .studio-preview{display:block;min-width:0;max-width:100%;width:100%}
        .studio-conversation{min-height:0;padding:10px}
        .studio-composer{padding:9px}
        .studio-composer textarea{font-size:16px;max-height:95px}
        .studio-compose-foot{flex-wrap:wrap}
        .studio-compose-foot .admin-button{flex:1}
    }
    @media(min-width:741px){.studio-preview.is-mobile{flex:0 1 390px;max-width:100%;min-width:0}}
    .studio-secondary-actions{display:contents}
    .studio-menu-toggle{display:none}
    .studio-menu-toggle svg{width:22px;height:22px;flex:none}
    .studio-menu-toggle .studio-close-icon{display:none}
    .studio-menu-toggle[aria-expanded=true] .studio-burger-icon{display:none}
    .studio-menu-toggle[aria-expanded=true] .studio-close-icon{display:block}
    @media(max-width:740px){
        .studio-workspace{height:100vh;height:100dvh;min-height:420px;display:flex;flex-direction:column;gap:6px;padding:6px}
        .studio-top{position:relative;flex:none;display:flex;flex-wrap:nowrap;justify-content:space-between;gap:8px;padding:8px 10px;border-radius:12px;z-index:5}
        .studio-identity{flex:1;min-width:0;width:auto;flex-wrap:nowrap;gap:6px;min-height:40px}
        .studio-identity>.admin-button{display:none}
        .studio-identity .studio-brand{display:grid;width:44px;height:44px;padding:4px}
        .studio-identity h1{font-size:16px;line-height:1.3}
        .studio-identity .studio-muted{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:11px;line-height:1.4}
        .studio-actions{display:flex;flex:0 0 auto;width:auto;flex-wrap:nowrap;gap:5px;align-items:center}
        .studio-actions>.admin-button,.studio-actions>form{flex:1;min-width:0;width:auto}
        .studio-actions>form>button{width:100%}
        .studio-actions .admin-button{min-height:40px;font-size:12px;padding:5px 7px;line-height:1.35}
        .studio-actions>.studio-menu-toggle{display:inline-flex;flex:0 0 44px;width:44px;height:44px;min-height:44px;padding:0;align-items:center;justify-content:center}
        .studio-secondary-actions{display:none;position:absolute;inset-inline:7px;top:calc(100% + 4px);background:var(--admin-surface);border:1px solid var(--admin-border);border-radius:10px;padding:8px;box-shadow:0 8px 24px #0002;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:7px;align-items:center;z-index:10}
        .studio-secondary-actions.is-open{display:grid}
        .studio-secondary-actions{max-height:calc(100dvh - 80px);overflow:auto;overscroll-behavior:contain;box-shadow:0 12px 36px #0003}
        .studio-secondary-actions>.admin-button,.studio-secondary-actions>form,.studio-secondary-actions>form>button{width:100%;min-width:0}
        .studio-secondary-actions>form{grid-column:1/-1}
        .studio-secondary-actions>:is(.gang-language-toggle,.gang-theme-toggle){justify-self:center}
        .studio-mobile-switch{flex:none;gap:4px;padding:3px;border-radius:10px}
        .studio-mobile-switch button{min-height:38px;font-size:12px}
        .studio-body{flex:1;min-height:0;height:auto;grid-template-rows:minmax(0,1fr);gap:0}
        .studio-tools,.studio-stage{height:100%;min-height:0;max-height:none}
        .studio-tools-heading{display:none}
        .studio-tabs{padding:5px 5px 4px;gap:2px;flex:none}
        .studio-tab{font-size:12px;padding:5px 7px;min-height:36px}
        .studio-pane:not(.studio-chat-pane){flex:1;min-height:0;overflow:auto;padding:9px}
        .studio-conversation{min-height:0;flex:1;gap:8px;padding:8px;overscroll-behavior:contain}
        .studio-message{flex:none;max-width:95%}
        .studio-bubble{padding:7px 10px;font-size:13px;line-height:1.5}
        .studio-composer{padding:6px;gap:4px}
        .studio-composer>label{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
        .studio-compose-foot>.studio-muted{display:none}
        .studio-composer textarea{min-height:54px;height:54px;max-height:90px;resize:none;font-size:16px;padding:7px}
        .studio-compose-foot .admin-button{min-height:40px;width:100%}
        .studio-canvas{padding:3px;min-height:0}
        .studio-preview-bar{padding:5px 7px}
        .studio-preview-actions .admin-button,.studio-device{min-height:34px;padding:5px 7px;font-size:11px}
        .studio-error{max-height:72px;overflow:auto;flex:none}
    }
</style>
@endpush
@section('content')
@php
    $ar = app()->isLocale('ar');
    $tr = fn ($en, $arabic) => $ar ? $arabic : $en;
    $examples = [$tr('Black background, neon green buttons, centered hero and compact cards.','خلفية سوداء وأزرار أخضر نيون وعنوان بالمنتصف وبطاقات ملاعب مدمجة.'), $tr('Make the courts page a list, and use rounded cards on the home page.','خلي الملاعب بقائمة عمودية وبطاقات الصفحة الرئيسية بحواف دائرية.'), $tr('Make the navbar transparent and sticky.','خلي شريط التنقل شفاف وثابت أثناء التمرير.'), $tr('Add an About us page.','ضيف صفحة من نحن.')];
@endphp
<div class="studio-workspace" id="studio-workspace">
    <header class="studio-top">
        <div class="studio-identity">
            <a class="studio-brand" href="{{ route('admin.dashboard') }}" aria-label="{{ $tr('Back to dashboard','العودة إلى لوحة الإدارة') }}" title="{{ $tr('Back to dashboard','العودة إلى لوحة الإدارة') }}">
                <img src="{{ asset('courtbook-assets/images/gang-logo.png') }}" alt="GANG" width="44" height="44">
            </a>
            <div><h1>{{ $tr('Website Designer','مصمم المواقع') }}</h1><p class="studio-muted" dir="auto">{{ $site->name }}</p></div>
        </div>
        <div class="studio-actions">
            <button type="button" class="admin-button admin-button-outline studio-menu-toggle" aria-expanded="false" aria-controls="studio-secondary-actions" aria-label="{{ $tr('Workspace menu','قائمة المحرر') }}">
                <svg class="studio-burger-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg class="studio-close-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <div class="studio-secondary-actions" id="studio-secondary-actions">
            <a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.settings') }}">{{ $tr('Settings & images','الإعدادات والصور') }}</a>
            <x-language-toggle :icon="true" />
            <x-theme-toggle />
            @if($site->is_published)<a class="admin-button admin-button-outline" href="{{ route('gang.sites.show',$site->slug) }}" target="_blank" rel="noopener">{{ $tr('Live website','الموقع المنشور') }}</a>@endif
            <form action="{{ route('admin.site-studio.publish') }}" method="POST">@csrf<button class="admin-button" type="submit">{{ $tr('Publish draft','نشر المسودة') }}</button></form>
            </div>
        </div>
    </header>
    @if($errors->any())<div class="studio-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="studio-mobile-switch" aria-label="{{ $tr('Workspace view','عرض المحرر') }}">
        <button type="button" data-mobile-view="tools" aria-pressed="true">{{ $tr('Chat','المحادثة') }}</button>
        <button type="button" data-mobile-view="preview" aria-pressed="false">{{ $tr('Preview','المعاينة') }}</button>
    </div>
    <div class="studio-body">
        <aside class="studio-tools" aria-label="{{ $tr('Website editing tools','أدوات تعديل الموقع') }}">
            <div class="studio-tools-heading"><h2>{{ $tr('Chat','المحادثة') }}</h2><p class="studio-muted">{{ $tr('Changes stay in the draft until published.','التعديلات تبقى في المسودة حتى تنشرها.') }}</p></div>
            <div class="studio-tabs" role="tablist" aria-label="{{ $tr('Editing tools','أدوات التعديل') }}">
                <button type="button" class="studio-tab" id="studio-tab-chat" role="tab" data-studio-tab="chat" aria-selected="true" aria-controls="studio-pane-chat">{{ $tr('Chat','المحادثة') }}</button>
                <button type="button" class="studio-tab" id="studio-tab-versions" role="tab" data-studio-tab="versions" aria-selected="false" aria-controls="studio-pane-versions" tabindex="-1">{{ $tr('Version history','النسخ السابقة') }}</button>
            </div>
            <section class="studio-pane studio-chat-pane" id="studio-pane-chat" role="tabpanel" aria-labelledby="studio-tab-chat">
                <div class="studio-conversation" id="studio-conversation" aria-label="{{ $tr('Conversation','المحادثة') }}">
                    @forelse($messages as $message)
                        <div class="studio-message {{ $message->role === 'user' ? 'user' : 'assistant' }}"><strong>{{ $message->role === 'user' ? $tr('You','أنت') : 'Gemini' }}</strong><div class="studio-bubble" dir="auto">{{ $message->content }}</div></div>
                    @empty
                        <div class="studio-intro"><h3>{{ $tr('What shall we build?','شو بدك تعدّل بموقعك؟') }}</h3><p class="studio-muted">{{ $tr('Customize colors, typography, layouts and pages. Booking, payments, games, subscriptions, gallery, contact and the assistant are included automatically.','خصص الألوان والخطوط وتوزيع الأقسام والصفحات. الحجز والدفع والمباريات والاشتراكات والصور والتواصل والمساعد الذكي موجودة تلقائياً.') }}</p>@foreach($examples as $example)<button type="button" class="studio-example" data-example="{{ $example }}">{{ $example }}</button>@endforeach</div>
                    @endforelse
                </div>
                <form class="studio-composer" id="studio-prompt-form" method="POST" action="{{ route('admin.site-studio.designer.prompt') }}">@csrf
                    <label for="studio-prompt" class="studio-muted">{{ $tr('Your prompt','اكتب طلبك') }}</label>
                    <textarea class="form-control" id="studio-prompt" name="prompt" rows="3" maxlength="2000" required dir="auto" placeholder="{{ $tr('Describe the change you want…','مثلاً: ضيف صفحة من نحن…') }}">{{ old('prompt') }}</textarea>
                    <div class="studio-compose-foot"><span class="studio-muted">{{ $tr('Draft only','تعديل المسودة فقط') }}</span><button class="admin-button" type="submit" id="studio-send" data-wait="{{ $tr('Generating…','جارٍ التوليد…') }}">{{ $tr('Send to AI','إرسال للذكاء الاصطناعي') }}</button></div>
                </form>
            </section>
            <section class="studio-pane studio-versions-pane" id="studio-pane-versions" role="tabpanel" aria-labelledby="studio-tab-versions" hidden>
                <div class="studio-stack">
                    <h2>{{ $tr('Version history','النسخ السابقة') }}</h2>
                    <p class="studio-muted">{{ $tr('Restore a previous design to the draft. Publish when ready. Bookings, payments and uploaded images are not changed.','استعد تصميماً سابقاً إلى المسودة ثم انشره عند التأكد. الحجوزات والمدفوعات والصور المرفوعة لا تتغير.') }}</p>
                    @forelse($versions as $version)
                        <div class="studio-entry">
                            <strong>#{{ $version->id }} — {{ __($version->label) }}</strong>
                            <time class="studio-muted" datetime="{{ $version->created_at->toIso8601String() }}">{{ $version->created_at->format('Y-m-d H:i') }}</time>
                            <form method="POST" action="{{ route('admin.site-studio.designer.restore',$version->id) }}">
                                @csrf
                                <button class="admin-button admin-button-outline" type="submit">{{ $tr('Restore to draft','استعادة النسخة') }}</button>
                            </form>
                        </div>
                    @empty
                        <p class="studio-muted">{{ $tr('No saved versions yet.','لا توجد نسخ محفوظة بعد.') }}</p>
                    @endforelse
                </div>
            </section>
        </aside>
        <section class="studio-stage" aria-label="{{ $tr('Draft preview','معاينة المسودة') }}">
            <header class="studio-preview-bar"><div class="studio-preview-title"><span class="studio-dot"></span>{{ $tr('Draft preview','معاينة المسودة') }}</div><div class="studio-preview-actions"><button type="button" class="studio-device" data-device="desktop" aria-pressed="true">{{ $tr('Desktop','كمبيوتر') }}</button><button type="button" class="studio-device" data-device="mobile" aria-pressed="false">{{ $tr('Mobile','هاتف') }}</button><a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.preview') }}" target="_blank" rel="noopener">{{ $tr('Open preview','فتح المعاينة') }} ↗</a></div></header>
            <div class="studio-canvas"><iframe name="studio-preview-frame" id="studio-preview" class="studio-preview" title="{{ $tr('Draft preview','معاينة المسودة') }}" src="{{ route('admin.site-studio.preview') }}" loading="eager"></iframe></div>
        </section>
    </div>
    <noscript><p class="studio-muted">{{ $tr('Enable JavaScript to switch between chat and preview sizes.','فعّل JavaScript للتنقل بين المحادثة والمعاينة.') }}</p></noscript>
</div>
@endsection
@push('scripts')
<script>
(() => {
    const root = document.getElementById('studio-workspace');
    if (!root) return;
    const menuButton = root.querySelector('.studio-menu-toggle');
    const secondaryActions = document.getElementById('studio-secondary-actions');
    const setMenu = open => {
        secondaryActions.classList.toggle('is-open', open);
        menuButton.setAttribute('aria-expanded', String(open));
    };
    menuButton.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('click', event => {
        if (!menuButton.contains(event.target) && !secondaryActions.contains(event.target)) setMenu(false);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') { setMenu(false); menuButton.focus(); }
    });
    secondaryActions.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenu(false)));
    window.matchMedia('(max-width: 740px)').addEventListener('change', () => setMenu(false));
    const prompt = document.getElementById('studio-prompt');
    root.querySelectorAll('[data-example]').forEach(button => button.addEventListener('click', () => { prompt.value = button.dataset.example; prompt.focus(); }));
    const conversation = document.getElementById('studio-conversation');
    conversation.scrollTop = conversation.scrollHeight;
    const tabs = Array.from(root.querySelectorAll('[data-studio-tab]'));
    const selectTab = tab => {
        tabs.forEach(item => {
            const active = item === tab;
            item.setAttribute('aria-selected', String(active));
            item.tabIndex = active ? 0 : -1;
            document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
        });
        if (tab.dataset.studioTab === 'chat') conversation.scrollTop = conversation.scrollHeight;
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTab(tab));
        tab.addEventListener('keydown', event => {
            const rtl = getComputedStyle(tab).direction === 'rtl';
            let next;
            if (event.key === 'Home') next = 0;
            else if (event.key === 'End') next = tabs.length - 1;
            else if (event.key === 'ArrowRight') next = (index + (rtl ? -1 : 1) + tabs.length) % tabs.length;
            else if (event.key === 'ArrowLeft') next = (index + (rtl ? 1 : -1) + tabs.length) % tabs.length;
            else return;
            event.preventDefault();
            selectTab(tabs[next]);
            tabs[next].focus();
        });
    });
    document.getElementById('studio-prompt-form').addEventListener('submit', () => {
        const send = document.getElementById('studio-send'); send.disabled = true; send.textContent = send.dataset.wait;
    });
    root.querySelectorAll('[data-mobile-view]').forEach(button => button.addEventListener('click', () => {
        root.classList.toggle('mobile-preview', button.dataset.mobileView === 'preview');
        root.querySelectorAll('[data-mobile-view]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    }));
    root.querySelectorAll('[data-device]').forEach(button => button.addEventListener('click', () => {
        root.querySelectorAll('[data-device]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        document.getElementById('studio-preview').classList.toggle('is-mobile', button.dataset.device === 'mobile');
    }));
})();
</script>
@endpush
