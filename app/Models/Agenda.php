<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agenda extends Model
{
    public const JENIS = [
        'meeting' => 'Meeting / Rapat',
        'kurasi' => 'Kurasi UMKM',
        'kegiatan' => 'Kegiatan / Event',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'tanggal',
        'nama',
        'jenis',
        'kategori',
        'status',
        'jam',
        'lokasi',
        'peserta',
        'tautan',
        'deskripsi',
        'user_id',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function isPublished(): bool
    {
        return ($this->status ?: 'published') === 'published';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eventForms(): HasMany
    {
        return $this->hasMany(EventForm::class);
    }

    public function jenisLabel(): string
    {
        return self::JENIS[$this->jenis] ?? ucfirst((string) ($this->jenis ?: 'meeting'));
    }

    /** Bentuk data yang dibaca kalender di js/main.js dan kalender internal. */
    public function toLanding(): array
    {
        return [
            'id' => $this->id,
            'date' => $this->tanggal->format('Y-m-d'),
            'name' => $this->nama,
            'jenis' => $this->jenis ?: 'meeting',
            'jenis_label' => $this->jenisLabel(),
            'kategori' => $this->kategori ?: '',
            'status' => $this->status ?: 'published',
            'time' => $this->jam ?: '',
            'loc' => $this->lokasi ?: '',
            'peserta' => $this->peserta ?: '',
            'tautan' => $this->tautan ?: '',
            'deskripsi' => $this->deskripsi ?: '',
        ];
    }
}
