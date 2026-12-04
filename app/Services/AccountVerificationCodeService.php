<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Carbon;

final class AccountVerificationCodeService
{
    private function identity(User|Admin $account, string $channel): array
    {
        abort_unless($channel === 'email' || ($channel === 'phone' && $account instanceof Admin), 400);
        return ['guard' => $account instanceof Admin ? 'admin' : 'web', 'account_id' => $account->getKey(), 'channel' => $channel];
    }

    private function destination(User|Admin $account, string $channel): string
    {
        return $channel === 'email' ? $account->getEmailForVerification() : app(PhoneOtpService::class)->normalizePhone((string)$account->phone);
    }

    public function send(User|Admin $account, string $channel = 'email'): void
    {
        $identity = $this->identity($account, $channel);
        $key = 'gang-code-send:'.implode(':', $identity);
        $field = $channel.'_verified_at';
        $delivery = DB::transaction(function () use ($account, $identity, $key, $field, $channel) {
            $locked = $account->newQuery()->whereKey($account->getKey())->lockForUpdate()->firstOrFail();
            if ($locked->{$field}) return null;
            if (RateLimiter::tooManyAttempts($key, 3) || RateLimiter::tooManyAttempts($key.':cooldown', 1)) {
                throw ValidationException::withMessages(['otp' => app()->isLocale('ar') ? 'انتظر قبل طلب رمز جديد.' : 'Please wait before requesting another code.']);
            }
            $destination = $this->destination($locked, $channel);
            $code = (string)random_int(100000, 999999);
            DB::table('gang_verification_codes')->updateOrInsert($identity, [
                'destination'=>$destination, 'code_hash'=>Hash::make($code), 'expires_at'=>now()->addMinutes(5), 'attempts'=>0,
            ]);
            RateLimiter::hit($key, 3600);
            RateLimiter::hit($key.':cooldown', 60);
            return [$destination, $code];
        });
        if ($delivery === null) return;
        [$destination, $code] = $delivery;
        if ($channel === 'email') {
            $body = app()->isLocale('ar') ? "رمز التحقق الخاص بك في GANG هو: {$code}\nصالح لمدة 5 دقائق. لا تشارك الرمز مع أي شخص." : "Your GANG verification code is: {$code}\nValid for 5 minutes. Do not share this code.";
            Mail::raw($body, function ($message) use ($destination) {
                $message->to($destination)->subject('GANG Email Verification');
            });
        } else {
            app(TextBeeService::class)->send($destination, "GANG verification code: {$code}. Valid for 5 minutes.");
        }
    }

    public function verify(User|Admin $account, string $code, string $channel = 'email'): bool
    {
        $identity = $this->identity($account, $channel);
        $field = $channel.'_verified_at';
        $verified = DB::transaction(function () use ($account, $identity, $field, $code, $channel) {
            $locked = $account->newQuery()->whereKey($account->getKey())->lockForUpdate()->firstOrFail();
            if ($locked->{$field}) return true;
            $query = DB::table('gang_verification_codes')->where($identity);
            $record = (clone $query)->lockForUpdate()->first();
            if (!$record || Carbon::parse($record->expires_at)->isPast() || $record->attempts >= 5 || $record->destination !== $this->destination($locked, $channel)) return false;
            $query->increment('attempts');
            if (!Hash::check($code, $record->code_hash)) return false;
            $locked->forceFill([$field=>now()])->save();
            $query->delete();
            return true;
        });
        if ($verified) {
            $account->refresh();
            if ($channel === 'email') event(new Verified($account));
        }
        return $verified;
    }
}
