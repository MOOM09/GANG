<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AccountVerificationCodeService;
use App\Services\PlayerEmailVerificationFlow;
use App\Services\PhoneOtpService;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request, AccountVerificationCodeService $codes)
    {
        $user = $request->user('web');
        if ($user->hasVerifiedEmail()) return PlayerEmailVerificationFlow::finish($request);
        $data = $request->validate(['otp'=>['required','digits:6']]);
        if (!$codes->verify($user, (string)$data['otp'])) {
            return back()->withErrors(['otp'=>app()->isLocale('ar') ? 'رمز غير صحيح أو منتهي الصلاحية.' : 'Invalid or expired verification code.']);
        }
        // Send the existing TextBee OTP only after email verification so its 5-minute expiry starts now.
        if (!$user->phone_verified_at && $user->phone) {
            try { app(PhoneOtpService::class)->send($user); }
            catch (\Throwable $e) { report($e); }
        }
        return PlayerEmailVerificationFlow::finish($request);
    }
}
