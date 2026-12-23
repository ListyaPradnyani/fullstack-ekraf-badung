<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityRegistration extends Model
{
    protected $fillable = [
        'community_id',
        'nama_komunitas',
        'slug',
        'nama_pengurus',
        'no_wa',
        'email',
        'instagram',
        'deskripsi',
        'status',
        'extra_answers',
    ];

    protected $casts = [
        'extra_answers' => 'array',
    ];

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class, 'community_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'approved', 'disetujui' => 'Disetujui',
            'rejected', 'ditolak' => 'Ditolak',
            default => 'Menunggu',
        };
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->whereIn('status', ['approved', 'disetujui']);
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->whereIn('status', ['pending', 'menunggu']);
    }
}
