<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomFeatureRequest extends Model
{
    protected $fillable = ['description','status','review_notes','reviewed_by','reviewed_at'];
    protected function casts(): array { return ['reviewed_at'=>'datetime']; }
    public function website() { return $this->belongsTo(OwnerWebsite::class, 'owner_website_id'); }
}
