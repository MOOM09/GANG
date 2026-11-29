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
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], \App\Services\TenantFlow::website() ? [
            'email.unique' => app()->isLocale('ar') ? 'يرجى تسجيل الدخول بهذا البريد أو استعادة كلمة المرور.' : 'Please sign in with this email or reset your password.',
            'phone.unique' => app()->isLocale('ar') ? 'يرجى استخدام حسابك الحالي أو رقم هاتف آخر.' : 'Please use your existing account or another phone number.',
        ] : []);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        try {
    $otp->send($user);
} catch (\Throwable $e) {
    report($e);
}

if ($site = \App\Services\TenantFlow::website()) {
    $request->session()->regenerate();
    return redirect()->route('gang.sites.phone.verify', $site->slug);
}
return redirect()->route('phone.verify');
    }
}
