@extends('site-studio.transaction-layout')
@section('title', $token ? __('Reset Password') : __('Forgot your password?'))
@section('content')
<div class="wrap page" style="max-width:540px;margin:40px auto">
    <section class="panel" style="padding:24px">
        <h1>{{ $token ? __('Reset Password') : __('Forgot your password?') }}</h1>
        @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
        @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
        <form method="POST" action="{{ route($token ? 'gang.sites.password.store' : 'gang.sites.password.email',$website->slug) }}" style="display:grid;gap:16px;margin:24px 0">
            @csrf
            @if($token)<input type="hidden" name="token" value="{{ $token }}">@endif
            <label>{{ __('Email') }}<input type="email" name="email" value="{{ old('email',request('email')) }}" required autocomplete="email" style="width:100%"></label>
            @if($token)
                <label>{{ __('Password') }}<input type="password" name="password" required autocomplete="new-password" style="width:100%"></label>
                <label>{{ __('Confirm Password') }}<input type="password" name="password_confirmation" required autocomplete="new-password" style="width:100%"></label>
            @endif
            <button class="button" type="submit">{{ $token ? __('Reset Password') : __('Email Password Reset Link') }}</button>
        </form>
        <a href="{{ route('gang.sites.login',$website->slug) }}">{{ __('Log in') }}</a>
    </section>
</div>
@endsection
