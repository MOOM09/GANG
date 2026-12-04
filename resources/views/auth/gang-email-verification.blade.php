@extends('layouts.demo')
@section('title', app()->isLocale('ar') ? 'تأكيد الحساب' : 'Verify account')
@section('page', 'verify-email')
@section('content')
@php
    $owner = $owner ?? false;
    $phone = $phone ?? false;
    $ar = app()->isLocale('ar');
    $account = auth($owner ? 'admin' : 'web')->user();
    $confirmRoute = $phone ? 'admin.verification.phone.confirm' : ($owner ? 'admin.verification.verify' : 'verification.verify');
    $sendRoute = $phone ? 'admin.verification.phone.send' : ($owner ? 'admin.verification.send' : 'verification.send');
@endphp
<div class="wrap page login-page">
    <div class="details login-auth-layout">
        <div class="panel stack login-form-card">
            <div class="login-form-heading"><div>
                <strong>{{ $phone ? ($ar ? 'أكّد رقم هاتفك' : 'Verify your phone') : ($ar ? 'أكّد بريدك الإلكتروني' : 'Verify your email') }}</strong>
                <small>{{ $ar ? 'أدخل رمز التحقق المكوّن من 6 أرقام. الرمز صالح لمدة 5 دقائق.' : 'Enter the 6-digit verification code. It expires in 5 minutes.' }}</small>
            </div></div>
            <p dir="ltr" style="overflow-wrap:anywhere">{{ $phone ? $account->phone : $account->email }}</p>
            @if (session('status') === 'verification-code-sent')
                <p role="status">{{ $ar ? 'تم إرسال رمز تحقق جديد.' : 'A new verification code was sent.' }}</p>
            @endif
            @error('email') <p role="alert">{{ $message }}</p> @enderror
            <form method="POST" action="{{ route($confirmRoute) }}" class="stack">
                @csrf
                <label for="gang-email-otp">{{ $ar ? 'رمز التحقق' : 'Verification code' }}</label>
                <input id="gang-email-otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" dir="ltr" placeholder="000000" required autofocus>
                @error('otp') <p role="alert" style="color:#dc2626">{{ $message }}</p> @enderror
                <button type="submit">{{ $ar ? 'تأكيد الرمز' : 'Verify code' }}</button>
            </form>
            <form method="POST" action="{{ route($sendRoute) }}">
                @csrf
                <button class="button outline" type="submit">{{ $ar ? 'إعادة إرسال الرمز' : 'Resend code' }}</button>
            </form>
            <form method="POST" action="{{ route($owner ? 'admin.logout' : 'logout') }}">
                @csrf
                <button class="button outline" type="submit">{{ $ar ? 'تسجيل الخروج' : 'Log out' }}</button>
            </form>
        </div>
        @if ($owner)
            @include('pages.owner-auth-panel')
        @else
            <aside class="login-sport-panel">
                <span class="login-sport-kicker"><i></i> {{ __('Player card · GANG') }}</span>
                <div class="login-sport-orbit" aria-hidden="true"><span>⚽</span><i>🏀</i><b>🎾</b></div>
                <div class="login-sport-copy"><strong>{{ __('We love the game,') }}<br>{{ __('so we built Gang.') }}</strong></div>
            </aside>
        @endif
    </div>
</div>
@endsection
