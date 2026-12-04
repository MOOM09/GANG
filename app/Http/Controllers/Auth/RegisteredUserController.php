<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\PhoneOtpService;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('pages.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request, PhoneOtpService $otp): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => [
    'required',
    'regex:/^07[0-9]{8}$/',
    'unique:users,phone',
],
            'gender' => ['nullable', 'in:female,male,prefer_not_to_say'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], \App\Services\TenantFlow::website() ? [
            'email.unique' => app()->isLocale('ar') ? 'يرجى تسجيل الدخول بهذا البريد أو استعادة كلمة المرور.' : 'Please sign in with this email or reset your password.',
            'phone.unique' => app()->isLocale('ar') ? 'يرجى استخدام حسابك الحالي أو رقم هاتف آخر.' : 'Please use your existing account or another phone number.',
        ] : []);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->input('gender'),
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            report($e);
            $request->session()->flash('errors', new \Illuminate\Support\ViewErrorBag());
            $request->session()->get('errors')->put('default', new \Illuminate\Support\MessageBag(['email' => __('Could not send the verification email. Please try again.')]));
        }

        // Phone OTP is sent after email verification.

if ($site = \App\Services\TenantFlow::website()) {
    $request->session()->regenerate();
    return \App\Services\PlayerEmailVerificationFlow::notice($request, $site->slug);
}
return \App\Services\PlayerEmailVerificationFlow::notice($request);
    }
}
