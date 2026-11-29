<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
@php($tenantAppearance = \App\Services\WebsiteAppearance::resolve($website->design_tokens, 'transaction'))
<head>
    <x-theme-head />
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · {{ $website->name }}</title>
    <link rel="stylesheet" href="{{ asset('courtbook-assets/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/language.css') }}">
    <link rel="stylesheet" href="{{ asset('courtbook-assets/player-buttons.css') }}">
    @stack('styles')
    <style>
        .tenant-top{background:light-dark(#fff,var(--night-panel));border-bottom:1px solid light-dark(#e0e7e3,var(--night-line));padding:16px 0}
        .tenant-top .wrap{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
        .tenant-brand{display:flex;align-items:center;gap:12px;font-size:20px;font-weight:800;text-decoration:none;color:inherit}
        .tenant-brand img{width:44px;height:44px;border-radius:12px;object-fit:cover}
        .tenant-nav{display:flex;gap:16px;align-items:center;flex-wrap:wrap;font-size:14px}
        .tenant-nav a{color:inherit;text-decoration:none;font-weight:600}.tenant-footer{padding:24px;text-align:center;font-size:13px;opacity:.8}
        @media(max-width:600px){.tenant-top .wrap{align-items:flex-start}.tenant-nav{width:100%;gap:12px}}
        body.tenant-custom{font-family:var(--site-font,inherit)}
        body.tenant-custom.site-custom-palette{background:var(--bg);color:var(--ink);color-scheme:normal}
        .tenant-custom.site-custom-palette .tenant-top{background:var(--layer);color:var(--ink);border-color:var(--line)}
        .tenant-custom.site-custom-palette .tenant-footer{background:var(--layer);color:var(--ink)}
        .tenant-custom.site-custom-palette .booking-create-heading,.tenant-custom.site-custom-palette .visa-checkout-heading{color:var(--ink)}
        .tenant-custom.site-custom-palette .booking-create-heading p,.tenant-custom.site-custom-palette .visa-checkout-heading p,.tenant-custom.site-custom-palette .booking-back-link,.tenant-custom.site-custom-palette .visa-back-link{color:var(--ink)}
        .tenant-custom .tenant-brand img{border-radius:var(--site-radius,12px)}
        .tenant-custom .tenant-top{padding-block:clamp(12px,calc(var(--site-space,70px) / 4),26px)}
        .tenant-custom.site-navigation-stacked .tenant-top .wrap{flex-direction:column;align-items:center}
        .tenant-custom.site-navigation-centered .tenant-top .wrap{justify-content:center}
    </style>
</head>
<body class="gang-player {{ $tenantAppearance ? 'tenant-custom '.\App\Services\WebsiteAppearance::classes($tenantAppearance) : '' }}" style="{{ \App\Services\WebsiteAppearance::variables($tenantAppearance,$website->theme) }}">
    <header class="tenant-top"><div class="wrap">
        <a class="tenant-brand" href="{{ route('gang.sites.show',$website->slug) }}">@if($website->logo_path)<img src="{{ asset('storage/'.$website->logo_path) }}" alt="">@endif{{ $website->name }}</a>
        <nav class="tenant-nav"><a href="{{ route('gang.sites.show',$website->slug) }}">{{ __('Home') }}</a><a href="{{ route('gang.sites.courts',$website->slug) }}">{{ app()->isLocale('ar') ? 'الملاعب' : 'Courts' }}</a><a href="{{ route('gang.sites.bookings',$website->slug) }}">{{ __('My bookings') }}</a>@if(in_array('group_games',app(\App\Services\WebsiteDesign::class)->enabled($website,true),true))<a href="{{ route('gang.sites.games',$website->slug) }}">{{ app()->isLocale('ar') ? 'المباريات الجماعية' : 'Games' }}</a>@endif
            @if(in_array('subscriptions',app(\App\Services\WebsiteDesign::class)->enabled($website,true),true))<a href="{{ route('gang.sites.subscriptions',$website->slug) }}">{{ app()->isLocale('ar') ? 'الاشتراكات' : 'Subscriptions' }}</a><a href="{{ route('gang.sites.my-subscriptions',$website->slug) }}">{{ app()->isLocale('ar') ? 'اشتراكاتي' : 'My subscriptions' }}</a>@endif
            @auth('web')
                <form method="POST" action="{{ route('gang.sites.logout',$website->slug) }}">@csrf<button class="button outline" type="submit">{{ __('Log out') }}</button></form>
            @else
                <a href="{{ route('gang.sites.login',['slug'=>$website->slug,'next'=>request()->getRequestUri()]) }}">{{ __('Log in') }}</a>
                <a href="{{ route('gang.sites.register',$website->slug) }}">{{ __('Register') }}</a>
            @endauth
            @include('site-studio.business-nav',['siteFeatures'=>app(\App\Services\WebsiteDesign::class)->enabled($website,true)])
            <x-language-toggle /></nav>
    </div></header>
    <main id="main">@yield('content')</main>
    <footer class="tenant-footer">{{ app()->isLocale('ar') ? 'الحجز والدفع عبر منصة GANG' : 'Booking and payments powered by GANG' }}</footer>
    @stack('scripts')
</body>
</html>
