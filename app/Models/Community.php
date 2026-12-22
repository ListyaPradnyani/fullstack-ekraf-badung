<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Community extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'about',
        'focus_points',
        'icon',
        'status',
    ];

    protected $casts = [
        'focus_points' => 'array',
    ];

    public function formFields(): HasMany
    {
        return $this->hasMany(UmkmFormField::class, 'community_id')->orderBy('sort_order')->orderBy('id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(CommunityRegistration::class, 'community_id');
    }
}
