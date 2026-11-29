<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

class TenantPasswordReset extends ResetPassword
{
    public function __construct(string $token, public string $slug)
    {
        parent::__construct($token);
    }

    protected function resetUrl($notifiable)
    {
        return route('gang.sites.password.reset', ['slug'=>$this->slug,'token'=>$this->token,'email'=>$notifiable->getEmailForPasswordReset()]);
    }
}
