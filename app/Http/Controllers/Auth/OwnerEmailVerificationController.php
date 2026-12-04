<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AccountVerificationCodeService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OwnerEmailVerificationController extends Controller
{
    private function next(Request $request)
    {
        $owner = $request->user('admin');
        if (!$owner->hasVerifiedEmail()) return redirect()->route('admin.verification.notice');
        if (!$owner->phone_verified_at) return redirect()->route('admin.verification.phone');
        return redirect()->route($owner->status === 'active' ? 'admin.dashboard' : 'admin.pending');
    }

    public function notice(Request $request)
    {
        if ($request->user('admin')->hasVerifiedEmail()) return $this->next($request);
        return view('auth.gang-email-verification', ['owner'=>true, 'phone'=>false]);
    }

    public function verify(Request $request, AccountVerificationCodeService $codes)
    {
        $owner = $request->user('admin');
        if ($owner->hasVerifiedEmail()) return $this->next($request);
        $data = $request->validate(['otp'=>['required','digits:6']]);
        if (!$codes->verify($owner, (string)$data['otp'])) return $this->invalid();
        if (!$owner->phone_verified_at) {
            try { $codes->send($owner, 'phone'); }
            catch (\Throwable $e) { report($e); }
        }
        return $this->next($request);
    }

    public function send(Request $request, AccountVerificationCodeService $codes)
    {
        if ($request->user('admin')->hasVerifiedEmail()) return $this->next($request);
        return $this->deliver($request, $codes, 'email');
    }

    public function phone(Request $request)
    {
        $owner = $request->user('admin');
        if (!$owner->hasVerifiedEmail() || $owner->phone_verified_at) return $this->next($request);
        return view('auth.gang-email-verification', ['owner'=>true,'phone'=>true]);
    }

    public function sendPhone(Request $request, AccountVerificationCodeService $codes)
    {
        $owner = $request->user('admin');
        if (!$owner->hasVerifiedEmail() || $owner->phone_verified_at) return $this->next($request);
        return $this->deliver($request, $codes, 'phone');
    }

    public function verifyPhone(Request $request, AccountVerificationCodeService $codes)
    {
        $owner = $request->user('admin');
        if (!$owner->hasVerifiedEmail() || $owner->phone_verified_at) return $this->next($request);
        $data = $request->validate(['otp'=>['required','digits:6']]);
        if (!$codes->verify($owner, (string)$data['otp'], 'phone')) return $this->invalid();
        return $this->next($request);
    }

    private function invalid()
    {
        return back()->withErrors(['otp'=>app()->isLocale('ar') ? 'رمز غير صحيح أو منتهي الصلاحية.' : 'Invalid or expired verification code.']);
    }

    private function deliver(Request $request, AccountVerificationCodeService $codes, string $channel)
    {
        try { $codes->send($request->user('admin'), $channel); }
        catch (ValidationException $e) { throw $e; }
        catch (\Throwable $e) { report($e); return back()->withErrors(['otp'=>app()->isLocale('ar') ? 'تعذر إرسال الرمز. حاول مجدداً.' : 'Could not send the code. Please try again.']); }
        return back()->with('status', 'verification-code-sent');
    }
}
