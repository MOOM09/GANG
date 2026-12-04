<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable implements \Illuminate\Contracts\Auth\MustVerifyEmail
{
    use \Illuminate\Notifications\Notifiable;

    protected $casts = ['email_verified_at' => 'datetime', 'phone_verified_at' => 'datetime'];

    public function sendEmailVerificationNotification(): void
    {
        app(\App\Services\AccountVerificationCodeService::class)->send($this);
    }

    protected $fillable = [
        'super_admin_id',
        'name',
        'email',
        'phone',
        'business_name',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function applications()
    {
        return $this->hasMany(OwnerApplication::class);
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }

    public function groupGames()
    {
        return $this->hasMany(GroupGame::class);
    }

    public function smsLogs()
    {
        return $this->hasMany(SmsLog::class);
    }
}
