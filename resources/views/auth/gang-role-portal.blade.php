@php
    $ar = app()->isLocale('ar');
    $tr = fn ($en, $arabic) => $ar ? $arabic : $en;
    $owner = $portalRole === 'owner';
    $register = $owner && $portalMode === 'register';
    $roleName = $owner ? $tr('OWNER PORTAL', 'بوابة مالكي الملاعب') : $tr('SUPER ADMIN', 'الإدارة العليا');
    $title = $owner ? ($register ? $tr('Register your facility', 'سجّل منشأتك') : $tr('Welcome back, owner', 'أهلًا بمالك الملعب')) : $tr('Control center sign in', 'دخول مركز التحكم');
    $action = $register ? route('admin.register.store') : ($owner ? route('admin.login.submit') : route('super_admin.login.submit'));
    $fields = $register ? [
        ['name', $tr('Full name','الاسم الكامل'), 'text', 'name', $tr('Your full name','اسمك الكامل')],
        ['business_name', $tr('Facility name','اسم المنشأة'), 'text', 'organization', $tr('Your facility name','اسم ملعبك أو منشأتك')],
        ['email', $tr('Email address','البريد الإلكتروني'), 'email', 'email', 'name@example.com'],
        ['phone', $tr('Mobile number','رقم الهاتف'), 'tel', 'tel', '07XXXXXXXX'],
        ['password', $tr('Password','كلمة المرور'), 'password', 'new-password', $tr('At least 8 characters','٨ أحرف على الأقل')],
        ['password_confirmation', $tr('Confirm password','تأكيد كلمة المرور'), 'password', 'new-password', $tr('Repeat password','أعد كتابة كلمة المرور')],
    ] : [
        ['email', $tr('Email address','البريد الإلكتروني'), 'email', 'username', 'name@example.com'],
        ['password', $tr('Password','كلمة المرور'), 'password', 'current-password', $tr('Enter your password','أدخل كلمة المرور')],
    ];
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $ar ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | GANG</title>
    <x-theme-head />
    <link rel="icon" type="image/svg+xml" href="{{ asset('courtbook-assets/icon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/language.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/gang-role-portal.css') }}?v=1">
</head>
<body class="gang-role-portal {{ $owner ? 'role-owner' : 'role-super' }} {{ $register ? 'role-register' : 'role-login' }}">
    <header class="role-top">
        <a class="role-brand" href="{{ route('courtbook.home') }}">
            <span class="role-logo" aria-hidden="true">G</span>
            <span><strong>GANG <small>{{ $owner ? 'BUSINESS' : 'CONTROL' }}</small></strong><span>{{ $roleName }}</span></span>
        </a>
        <div class="role-top-actions">
            <a class="role-home" href="{{ route('courtbook.home') }}">{{ $tr('Back to GANG','العودة إلى GANG') }}</a>
            <x-language-toggle :icon="true" />
            <x-theme-toggle />
        </div>
    </header>
    <main class="role-main">
        @if ($owner)
            <section class="role-owner-banner" aria-labelledby="owner-banner-title">
                <div class="role-banner-copy">
                    <span class="role-eyebrow"><span></span>{{ $tr('GANG FOR BUSINESS','GANG للأعمال') }}</span>
                    <h2 id="owner-banner-title">{{ $tr('Your court. Your business.','ملعبك. شغلك.') }}<br><em>{{ $tr('One place to manage it all.','كلّه بمكان واحد.') }}</em></h2>
                    <p>{{ $tr('Manage reservations, subscriptions and your own sports website.','نظّم حجوزاتك واشتراكاتك وموقع منشأتك الخاص بسهولة.') }}</p>
                </div>
                <div class="role-dashboard-art" aria-hidden="true">
                    <div class="role-art-head"><i></i><i></i><i></i><span>GANG BUSINESS</span></div>
                    <div class="role-art-grid">
                        <div class="role-art-court"><div class="role-art-pitch"><span></span></div></div>
                        <div class="role-art-chart"><div><b></b><b></b><b></b><b></b><b></b></div><small>{{ $tr('Bookings','الحجوزات') }}</small></div>
                    </div>
                    <div class="role-art-footer"><span>✓ {{ $tr('Manage courts','إدارة الملاعب') }}</span><span>✓ {{ $tr('AI Studio','استوديو AI') }}</span></div>
                </div>
            </section>
        @endif
        <section class="role-form-card" aria-labelledby="role-title">
            @unless ($owner)
                <div class="role-shield" aria-hidden="true"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><rect x="9" y="10" width="6" height="5" rx="1"/><path d="M10 10V8a2 2 0 0 1 4 0v2"/></svg></div>
            @endunless
            <div class="role-form-header">
                <span class="role-tag"><span></span>{{ $owner ? $tr('FACILITY ACCOUNT','حساب منشأة') : $tr('RESTRICTED ACCESS','دخول مخصص للإدارة العليا') }}</span>
                <h1 id="role-title">{{ $title }}</h1>
                <p>{{ $owner ? ($register ? $tr('Create an owner account to start your facility application.','أنشئ حساب مالك لبدء طلب الانضمام.') : $tr('Sign in to manage your sports facility.','سجّل دخولك لإدارة منشأتك الرياضية.')) : $tr('Authorized super administrators only.','هذه البوابة مخصصة للمسؤولين المخوّلين فقط.') }}</p>
            </div>
            @if (session('success') || session('status'))
                <p class="role-status" role="status">{{ session('success') ?: session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="role-error-summary" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif
            <form class="role-form" method="POST" action="{{ $action }}">
                @csrf
                <div class="role-fields">
                    @foreach ($fields as [$name, $label, $type, $autocomplete, $placeholder])
                        <div class="role-field">
                            <label for="role-{{ $name }}">{{ $label }}</label>
                            @if ($type === 'password')<div class="gang-password-field role-password">@endif
                            <input id="role-{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}"
                                @if ($type !== 'password') value="{{ old($name) }}" @endif
                                @if ($type === 'password' || in_array($type, ['email','tel'])) dir="ltr" @else dir="auto" @endif
                                @if ($register && $type === 'password') minlength="8" @endif
                                @if ($errors->has($name)) aria-invalid="true" aria-describedby="role-{{ $name }}-error" @endif required>
                            @if ($type === 'password')
                                <button type="button" class="gang-password-eye" data-role-password aria-controls="role-{{ $name }}" aria-label="{{ $tr('Show password','إظهار كلمة المرور') }}" aria-pressed="false">
                                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path class="role-eye-slash" d="M3 3l18 18"/></svg>
                                </button>
                            </div>@endif
                            @error($name)<span class="role-field-error" id="role-{{ $name }}-error">{{ $message }}</span>@enderror
                        </div>
                    @endforeach
                </div>
                <button class="role-submit" type="submit"><span>{{ $register ? $tr('Create owner account','إنشاء حساب مالك') : $tr('Sign in','تسجيل الدخول') }}</span><span aria-hidden="true">{{ $ar ? '←' : '→' }}</span></button>
            </form>
            @if ($owner)
                <div class="role-account-links">
                    @if ($register)
                        <span>{{ $tr('Already an owner?','عندك حساب مالك؟') }}</span><a href="{{ route('admin.login') }}">{{ $tr('Sign in','سجّل دخولك') }}</a>
                    @else
                        <span>{{ $tr('New facility?','عندك منشأة جديدة؟') }}</span><a href="{{ route('admin.register') }}">{{ $tr('Register your facility','سجّل منشأتك') }}</a>
                    @endif
                </div>
            @else
                <div class="role-access-note"><span aria-hidden="true">●</span>{{ $tr('Administrative access · Account credentials required','وصول إداري · يتطلب بيانات حساب مخوّل') }}</div>
            @endif
        </section>
        @if ($owner)
            <div class="role-process" aria-label="{{ $tr('Owner onboarding','خطوات انضمام المالك') }}">
                @foreach ([$tr('Create account','إنشاء الحساب'),$tr('Verify email and phone','تأكيد الإيميل والهاتف'),$tr('Submit facility application','تقديم طلب المنشأة'),$tr('Admin approval','موافقة الإدارة')] as $step)
                    <div><b>{{ str_pad((string)$loop->iteration,2,'0',STR_PAD_LEFT) }}</b><span>{{ $step }}</span></div>
                @endforeach
            </div>
        @endif
    </main>
    <footer class="role-footer">GANG · {{ $roleName }}</footer>
    <script src="{{ asset('assets/js/gang-role-portal.js') }}?v=1" defer></script>
</body>
</html>
