@extends('site-studio.transaction-layout')
@section('title', $mode === 'register' ? __('Register') : __('Log in'))
@push('styles')
<style>
    .tenant-auth{max-width:480px;margin:52px auto;padding:0 18px}.tenant-auth-card{background:var(--layer,#fff);color:var(--ink,#173326);border:1px solid var(--line,#dce5df);border-radius:var(--site-radius,20px);padding:clamp(22px,5vw,36px)}
    .tenant-auth-card h1{font-size:28px;margin:0 0 10px}.tenant-auth-card p{margin:0 0 20px}.tenant-auth-form{display:grid;gap:15px}.tenant-auth-form label{display:grid;gap:6px;font-weight:600}.tenant-auth-form input:not([type=checkbox]){width:100%;box-sizing:border-box;background:var(--bg,#fff);color:var(--ink,#173326);padding:12px 14px;border:1px solid var(--line,#bdcec3);border-radius:var(--site-radius,10px)}
    .tenant-auth-form .remember{display:flex;align-items:center;gap:8px}.tenant-auth-submit{background:var(--accent,#176b43);color:var(--accent-ink,#fff);padding:12px;border:0;border-radius:var(--site-radius,12px);cursor:pointer;font-weight:700}.tenant-auth-error{color:#b91c1c;background:#fff1f2;border-radius:8px;padding:12px}.tenant-auth-switch{display:block;margin-top:20px;color:inherit;text-decoration:underline}
</style>
@endpush
@section('content')
<div class="tenant-auth"><section class="tenant-auth-card">
    @php($register = $mode === 'register')
    <h1>{{ $register ? __('Register') : __('Log in') }}</h1>
    <p>{{ $register ? (app()->isLocale('ar') ? 'أنشئ حسابك وابدأ حجز ملاعبك المفضلة.' : 'Create an account and start booking your favorite courts.') : (app()->isLocale('ar') ? 'أهلًا بعودتك إلى ' : 'Welcome back to ').$website->name }}</p>
    @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
    @if($errors->any())
        <div class="tenant-auth-error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif
    <form class="tenant-auth-form" method="POST" action="{{ route($register ? 'gang.sites.register.store' : 'gang.sites.login.store', $website->slug) }}">
        @csrf
        @if($register)
            <label>{{ __('Name') }}<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="255"></label>
        @endif
        <label>{{ __('Email') }}<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255" dir="ltr"></label>
        @if($register)
            <label>{{ __('Phone') }}<input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required pattern="07[0-9]{8}" maxlength="10" placeholder="07XXXXXXXX" dir="ltr"></label>
        @endif
        <label>{{ __('Password') }}<input type="password" name="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" required></label>
        @if($register)
            <label>{{ __('Confirm Password') }}<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
        @else
            <label class="remember"><input type="checkbox" name="remember" value="1">{{ __('Remember me') }}</label>
        @endif
        <button class="tenant-auth-submit" type="submit">{{ $register ? __('Register') : __('Log in') }}</button>
    </form>
    <p style="margin:14px 0 0;font-size:12px;opacity:.8">{{ app()->isLocale('ar') ? 'الحسابات تُدار بواسطة مزوّد هوية مشترك. إذا كان لديك حساب سابق لدى المزوّد، يمكنك استخدام بيانات الدخول الحالية أو استعادة كلمة المرور.' : 'Accounts use a shared identity provider. If you already have an account with the provider, use your existing credentials or reset your password.' }}</p>
    @if(!$register)
        <a class="tenant-auth-switch" href="{{ route('gang.sites.password.request',$website->slug) }}">{{ __('Forgot your password?') }}</a>
    @endif
    @if(config('services.google.client_id') && config('services.google.client_secret'))
        <a class="tenant-auth-switch" href="{{ route('gang.sites.google',$website->slug) }}">{{ app()->isLocale('ar') ? 'متابعة باستخدام Google' : 'Continue with Google' }}</a>
    @endif
    <a class="tenant-auth-switch" href="{{ route($register ? 'gang.sites.login' : 'gang.sites.register',$website->slug) }}">{{ $register ? __('Already have an account? Log in') : __('Create an account') }}</a>
</section></div>
@endsection
