<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;
use App\Services\TenantAuthFlow;

class GoogleAuthController extends Controller
{
    // Redirect player to Google
    public function redirect(): RedirectResponse
    {
        request()->session()->forget('tenant_google_slug');

        if (! config('services.google.client_id') || ! config('services.google.client_secret') || ! config('services.google.redirect')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google sign-in is not configured. Add GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, and GOOGLE_REDIRECT_URI to the application environment.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    // Handle Google callback
    public function callback(Request $request): RedirectResponse
    {
        $slug = $request->session()->pull('tenant_google_slug');
        $website = is_string($slug) ? TenantAuthFlow::enter($request, $slug) : null;
        $failure = fn () => $website ? redirect()->route('gang.sites.login', $website->slug) : redirect()->route('login');
        if ($request->has('error')) {
            return $failure()
                ->withErrors([
                    'google' => 'Google sign-in was cancelled or denied.',
                ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Google OAuth failed',['exception'=>get_class($e)]);

            return $failure()
                ->withErrors([
                    'google' => 'Google sign-in failed. Please try again.',
                ]);
        }

        $googleId = (string) $googleUser->getId();
        $email = $googleUser->getEmail();

        if (!$googleId || !$email) {
            return $failure()
                ->withErrors([
                    'google' => 'Google did not provide the required account information.',
                ]);
        }

        // Find user already linked to this Google account
        $user = User::where('google_id', $googleId)->first();
        $newGoogleAccount = !$user;

        if (!$user) {
            // Do not automatically link an existing password account
            if (User::where('email', $email)->exists()) {
                return $failure()
                    ->withErrors([
                        'google' => $website
                            ? (app()->isLocale('ar') ? 'يرجى تسجيل الدخول بكلمة المرور أو استعادتها للمتابعة.' : 'Please sign in with your password or reset it to continue.')
                            : 'This email already has a CourtBook account. Please log in with your password.',
                    ]);
            }

            // Create a new Player account
            $user = User::create([
                'name' => $googleUser->getName() ?: ($website ? 'Player' : 'CourtBook Player'),
                'email' => $email,
                'google_id' => $googleId,
                'password' => null,
                'status' => 'active',
            ]);
        }

        // Never let suspended users bypass the restriction
        if ($user->status !== 'active') {
            return $failure()
                ->withErrors([
                    'google' => 'Your account is suspended.',
                ]);
        }

        // Log in using the Player guard only
        Auth::guard('web')->login($user);

        $request->session()->regenerate();
        if (!$user->hasVerifiedEmail()) {
            if ($newGoogleAccount) {
                try { $user->sendEmailVerificationNotification(); }
                catch (\Throwable $e) { report($e); }
            }
            return \App\Services\PlayerEmailVerificationFlow::notice($request, $website->slug ?? null);
        }

        if ($website) {
            if (!$user->phone_verified_at) return redirect()->route('gang.sites.phone.verify', $website->slug);
            return TenantAuthFlow::finish($request, $website);
        }
        return redirect()->intended(route('courtbook.bookings'));
    }
}
