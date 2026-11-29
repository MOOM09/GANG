<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OwnerWebsite extends Model
{
    protected $fillable = [
        'admin_id', 'name', 'slug', 'tagline', 'intro', 'theme', 'logo_path',
        'hero_image_path', 'maps_url', 'html_path', 'is_published', 'is_active', 'trial_started_at',
        'trial_ends_at', 'paid_until', 'ai_generated_at', 'published_design', 'design_tokens',
    ];

    protected function casts(): array
    {
        return [
            'published_design' => 'array',
            'design_tokens' => 'array',
            'is_published' => 'boolean', 'is_active' => 'boolean',
            'trial_started_at' => 'datetime', 'trial_ends_at' => 'datetime',
            'paid_until' => 'datetime', 'ai_generated_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo { return $this->belongsTo(Admin::class); }
    public function sections(): HasMany { return $this->hasMany(OwnerWebsiteSection::class); }

    public function features() { return $this->belongsToMany(Feature::class, 'owner_website_features')->withPivot('enabled'); }
    public function pages() { return $this->hasMany(OwnerWebsitePage::class); }
    public function messages() { return $this->hasMany(OwnerWebsiteMessage::class); }
    public function versions() { return $this->hasMany(OwnerWebsiteVersion::class); }
    public function customRequests() { return $this->hasMany(CustomFeatureRequest::class); }
    public function bookings() { return $this->hasMany(Booking::class); }

    public function hasAccess(): bool
    {
        return (bool) ($this->is_active && $this->is_published
            && $this->admin?->status === 'active'
            && (($this->trial_ends_at && $this->trial_ends_at->isFuture())
                || ($this->paid_until && $this->paid_until->isFuture())));
    }
}
