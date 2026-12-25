<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    public function imageUrl(): ?string
    {
        $path = $this->image;
        if (! $path || str_contains($path, '..')) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return preg_replace('~^http://~i', 'https://', $path);
        }

        if (str_starts_with($path, 'assets/')) {
            return is_file(public_path($path)) ? asset($path) : null;
        }

        $path = ltrim($path, '/');
        return is_file(storage_path('app/public/'.$path)) ? asset('storage/'.$path) : null;
    }
}
