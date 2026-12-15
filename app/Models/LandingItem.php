<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class LandingItem extends Model
{
    protected $fillable = ['landing_section_id', 'title', 'subtitle', 'description', 'image', 'link_url', 'metadata', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'is_visible' => 'boolean', 'sort_order' => 'integer'];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(LandingSection::class, 'landing_section_id');
    }
}
