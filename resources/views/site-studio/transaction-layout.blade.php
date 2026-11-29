<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
@php
    $snapshot = app(\App\Services\WebsiteDesign::class)->publicSnapshot($website);
    $website = clone $website;
    $website->fill($snapshot['settings']);
    $tenantAppearance = \App\Services\WebsiteAppearance::resolve($website->design_tokens, 'transaction');
    $features = $snapshot['features'];
    $pages = collect($snapshot['pages']);
    $public = true;
    $userId = auth('web')->id();
    $homeUrl = route('gang.sites.show', $website->slug, false);
    $courtsUrl = route('gang.sites.courts', $website->slug, false);
    $tr = fn ($en, $ar) => app()->isLocale('ar') ? $ar : $en;
@endphp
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
        @include('site-studio.site-palette')
        @include('site-studio.appearance-css')
        @include('site-studio.transaction-css')
        @include('site-studio.responsive-css')
    </style>
</head>
<body class="gang-player tenant-transaction theme-{{ in_array($website->theme, ['forest','sand','ocean','orange','midnight'], true) ? $website->theme : 'forest' }} {{ \App\Services\WebsiteAppearance::classes($tenantAppearance) }}" style="{{ \App\Services\WebsiteAppearance::variables($tenantAppearance,$website->theme) }}">
    @include('site-studio.site-header')
    <main id="main">@yield('content')</main>
    <footer class="tenant-footer">© {{ date('Y') }} {{ $website->name }}</footer>
    @stack('scripts')
</body>
</html>
