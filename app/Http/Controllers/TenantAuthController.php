<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PhoneVerificationController;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\PhoneOtpService;
use App\Services\TenantAuthFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TenantAuthController extends Controller
{
    public function login(Request $request, string $slug)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        TenantAuthFlow::remember($request, $website);
        if (Auth::guard('web')->check()) {
            if (!Auth::guard('web')->user()->phone_verified_at) return redirect()->route('gang.sites.phone.verify', $slug);
            return TenantAuthFlow::finish($request, $website);
        }
        return view('site-studio.auth', ['website' => $website, 'mode' => 'login']);
    }

    public function authenticate(LoginRequest $request, string $slug)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        if (Auth::guard('web')->check()) {
            if (!Auth::guard('web')->user()->phone_verified_at) return redirect()->route('gang.sites.phone.verify', $slug);
            return TenantAuthFlow::finish($request, $website);
        }
        $request->authenticate();
        if (Auth::guard('web')->user()->status !== 'active') {
            Auth::guard('web')->logout();
            throw ValidationException::withMessages(['email' => __('Your account is suspended.')]);
        }
        $request->session()->regenerate();
        if (!Auth::guard('web')->user()->phone_verified_at) return redirect()->route('gang.sites.phone.verify', $slug);
        return TenantAuthFlow::finish($request, $website);
    }

    public function register(Request $request, string $slug)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        TenantAuthFlow::remember($request, $website);
        if (Auth::guard('web')->check()) {
            if (!Auth::guard('web')->user()->phone_verified_at) return redirect()->route('gang.sites.phone.verify', $slug);
            return TenantAuthFlow::finish($request, $website);
        }
        return view('site-studio.auth', ['website' => $website, 'mode' => 'register']);
    }

    public function store(Request $request, string $slug, PhoneOtpService $otp)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        if (Auth::guard('web')->check()) {
            if (!Auth::guard('web')->user()->phone_verified_at) return redirect()->route('gang.sites.phone.verify', $slug);
            return TenantAuthFlow::finish($request, $website);
        }
        return app(RegisteredUserController::class)->store($request, $otp);
    }

    public function google(Request $request, string $slug)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        TenantAuthFlow::remember($request, $website);
        if (Auth::guard('web')->check()) return redirect()->route('gang.sites.login', $slug);
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('gang.sites.login', $slug)->withErrors(['google'=>__('Google sign-in is not configured.')]);
        }
        // Keep the registered central OAuth callback and Socialite's session state check.
        $request->session()->put('tenant_google_slug', $website->slug);
        return \Laravel\Socialite\Facades\Socialite::driver('google')->redirect();
    }

    public function forgot(Request $request, string $slug)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        return view('site-studio.password', ['website'=>$website,'token'=>null]);
    }

    public function emailReset(Request $request, string $slug)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        $credentials = $request->validate(['email'=>'required|email|max:255']);
        \Illuminate\Support\Facades\Password::broker()->sendResetLink($credentials, function ($user, $token) use ($website) {
            $user->notify(new \App\Notifications\TenantPasswordReset($token, $website->slug));
        });
        // Same response for unknown, throttled and existing accounts.
        return back()->with('status', __('If an account exists, a password reset link has been sent.'));
    }

    public function resetForm(Request $request, string $slug, string $token)
    {
        $website = TenantAuthFlow::enter($request, $slug);
        return view('site-studio.password', compact('website','token'));
    }

    public function reset(Request $request, string $slug)
    {
        TenantAuthFlow::enter($request, $slug);
        $credentials = $request->validate(['token'=>'required|string','email'=>'required|email|max:255',
            'password'=>['required','confirmed',\Illuminate\Validation\Rules\Password::defaults()]]);
        $status = \Illuminate\Support\Facades\Password::broker()->reset($credentials, function ($user, $password) {
            $user->forceFill(['password'=>\Illuminate\Support\Facades\Hash::make($password),
                'remember_token'=>\Illuminate\Support\Str::random(60)])->save();
            event(new \Illuminate\Auth\Events\PasswordReset($user));
        });
        return $status === \Illuminate\Support\Facades\Password::PASSWORD_RESET
            ? redirect()->route('gang.sites.login', $slug)->with('status', __($status))
            : back()->withErrors(['email'=>__($status)])->withInput($request->only('email'));
    }

    public function phone(Request $request, string $slug)
    {
        TenantAuthFlow::enter($request, $slug);
        return app(PhoneVerificationController::class)->show();
    }

    public function send(Request $request, string $slug, PhoneOtpService $otp)
    {
        TenantAuthFlow::enter($request, $slug);
        return app(PhoneVerificationController::class)->send($request, $otp);
    }

    public function verify(Request $request, string $slug, PhoneOtpService $otp)
    {
        TenantAuthFlow::enter($request, $slug);
        return app(PhoneVerificationController::class)->verify($request, $otp);
    }

    public function logout(Request $request, string $slug)
    {
        // Logout only the shared player guard, even if the site was paused.
        $site = \App\Models\OwnerWebsite::where('slug', $slug)->firstOrFail();
        Auth::guard('web')->logout();
        $request->session()->forget('url.intended');
        $request->session()->regenerate(true);
        return redirect()->route('gang.sites.show', $site->slug);
    }
}
