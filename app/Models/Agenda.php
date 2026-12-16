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
        'end_date',
        'nama',
        'jenis',
        'kategori',
        'status',
        'jam',
        'zona_waktu',
        'lokasi',
        'peserta',
        'tautan',
        'deskripsi',
        'gambar',
        'user_id',
    ];

    public function imageUrl(): ?string
    {
        if (! $this->gambar) return null;
        return str_starts_with($this->gambar, 'assets/') ? asset($this->gambar) : asset('storage/'.$this->gambar);
    }

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'end_date' => 'date',
        ];
    }

    public function dateRangeLabel(): string
    {
        if (!$this->end_date || $this->tanggal->equalTo($this->end_date)) {
            return $this->tanggal->translatedFormat('d M Y');
        }

        // Jika bulan dan tahun sama, hanya tampilkan tanggal awal dan akhir
        if ($this->tanggal->format('Y-m') === $this->end_date->format('Y-m')) {
            return $this->tanggal->translatedFormat('d') . ' - ' . $this->end_date->translatedFormat('d M Y');
        }

        // Jika tahun sama tapi bulan berbeda
        if ($this->tanggal->year === $this->end_date->year) {
            return $this->tanggal->translatedFormat('d M') . ' - ' . $this->end_date->translatedFormat('d M Y');
        }

        // Jika tahun berbeda
        return $this->tanggal->translatedFormat('d M Y') . ' - ' . $this->end_date->translatedFormat('d M Y');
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
            'zona_waktu' => $this->zona_waktu ?: 'WITA',
            'loc' => $this->lokasi ?: '',
            'peserta' => $this->peserta ?: '',
            'tautan' => $this->tautan ?: '',
            'deskripsi' => $this->deskripsi ?: '',
        ];
    }
}
