<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PhoneOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PhoneVerificationController extends Controller
{
    public function show()
    {
        if (auth()->user()->phone_verified_at) {
            return ($site = \App\Services\TenantFlow::website())
                ? \App\Services\TenantAuthFlow::finish(request(), $site)
                : redirect('/');
        }

        return view('pages.verify-phone', ['website' => \App\Services\TenantFlow::website()]);
    }

    public function send(Request $request, PhoneOtpService $otp)
    {
        $user = $request->user();

        if ($user->phone_verified_at) {
            return ($site = \App\Services\TenantFlow::website())
                ? \App\Services\TenantAuthFlow::finish(request(), $site)
                : redirect('/');
        }

        if ($user->phone === null) {
            $data = $request->validate([
                'phone' => ['required', 'regex:/^07[0-9]{8}$/', Rule::unique('users', 'phone')],
            ], [
                'phone.regex' => __('Enter a valid Jordanian mobile number.'),
            ]);

            // Keep the number fixed once it has been set so a code only verifies that number.
            $user->newQuery()->whereKey($user->id)->whereNull('phone')->update(['phone' => $data['phone']]);
            $user->refresh();
        }

        try {
            $otp->send($user);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('SMS OTP sending failed', [
                'user_id' => $user->id,
                'exception' => get_class($e),
            ]);

            return back()->withErrors([
                'otp' => __('Could not send SMS. Please try again.'),
            ]);
        }

        return back()->with('success', __('Verification code sent.'));
    }

    public function verify(Request $request, PhoneOtpService $otp)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => __('Enter the verification code.'),
            'otp.digits' => __('The code must be 6 digits.'),
        ]);

        $key = 'otp-verify:' . $request->user()->id;

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 10)) {
            return back()->withErrors([
                'otp' => __('Too many attempts. Please try later.'),
            ]);
        }

        \Illuminate\Support\Facades\RateLimiter::hit($key, 3600);

        if (!$otp->verify($request->user(), $request->otp)) {
            return back()->withErrors([
                'otp' => __('Invalid or expired verification code.'),
            ]);
        }

        \Illuminate\Support\Facades\RateLimiter::clear($key);

        $site = \App\Services\TenantFlow::website();
        return ($site ? \App\Services\TenantAuthFlow::finish($request, $site) : redirect('/'))
            ->with('success', __('Phone verified successfully.'));
    }
}
