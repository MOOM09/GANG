@extends('layouts.demo')

@php($isPlatformAdminLogin = $isPlatformAdminLogin ?? false)
@section('title', __('Sign in'))
@section('page', 'owner-login')

@section('content')
    <div class="wrap page login-page owner-login-page">
        <div class="details login-auth-layout">
            <form class="panel stack login-form-card" method="POST" action="{{ $isPlatformAdminLogin ? route('super_admin.login.submit') : route('admin.login.submit') }}">
                @csrf

                <div class="login-form-heading">
                    <div><strong>{{ __('Sign in to your Gang account') }}</strong><small>{{ __('Manage your courts and bookings.') }}</small></div>
                </div>

                @if (session('success'))
                    <div class="owner-login-status" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="owner-login-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <label>
                    {{ __('Email') }}
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </label>

                <label>
                    {{ __('Password') }}
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>

                <button type="submit">{{ __('Sign in') }}</button>
            </form>

            @include('pages.owner-auth-panel')
        </div>

        <div class="row section login-form-links">
            <a class="button outline" href="{{ route('admin.register') }}">{{ __('Own a court? Register your facility') }}</a>
            <a class="button outline" href="{{ route('login') }}">{{ __('Playing instead? Log in') }}</a>
        </div>
    </div>
@endsection
