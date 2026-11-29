<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class WebsiteCustomerNotice extends Notification
{
    public function __construct(public int $websiteId, public string $message) {}
    public function via(object $notifiable): array { return ['database']; }
    public function toDatabase(object $notifiable): array
    {
        return ['type'=>'website_customer_notice','owner_website_id'=>$this->websiteId,'message'=>$this->message];
    }
}
