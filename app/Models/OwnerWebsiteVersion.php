<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerWebsiteVersion extends Model
{
    protected $fillable = ['label','snapshot'];
    protected function casts(): array { return ['snapshot'=>'array']; }
}
