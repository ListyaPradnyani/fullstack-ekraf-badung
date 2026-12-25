<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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
        'ketentuan_umkm',
        'gambar',
        'user_id',
    ];

    public function imageUrl(): ?string
    {
        if (! $this->gambar) return null;
        if (str_starts_with($this->gambar, 'http')) return preg_replace('~^http://~i', 'https://', $this->gambar);
        if (! str_starts_with($this->gambar, 'assets/') && ! is_file(storage_path('app/public/'.$this->gambar))) return null;
        return str_starts_with($this->gambar, 'assets/') ? asset($this->gambar) : asset('storage/'.$this->gambar);
    }

    public function formPhoto(): ?string
    {
        $path = FormAnswer::query()
            ->whereHas('field', fn ($query) => $query->where('type', 'image'))
            ->whereHas('submission', fn ($query) => $query->approved()->where('agenda_id', $this->id))
            ->orderByDesc('id')
            ->get()
            ->map(fn (FormAnswer $answer) => is_array($answer->value) ? ($answer->value[0] ?? null) : $answer->value)
            ->first(fn ($value) => is_string($value) && $value !== '');

        if (! $path) return null;
        if (str_starts_with($path, 'http')) return preg_replace('~^http://~i', 'https://', $path);
        return Storage::disk('public')->exists($path) ? asset('storage/'.$path) : null;
    }

    public function coverImageUrl(): ?string
    {
        return $this->imageUrl() ?: $this->formPhoto();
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

    public function publishedForms(): HasMany
    {
        return $this->hasMany(EventForm::class)->where('status', 'published')->orderBy('id');
    }

    public function primaryForm(): ?EventForm
    {
        return $this->publishedForms()
            ->withCount('fields')
            ->orderByDesc('fields_count')
            ->orderByDesc('id')
            ->first();
    }

    public function ketentuanUmkmList(): array
    {
        $raw = trim((string) ($this->ketentuan_umkm ?? ''));
        if ($raw !== '') {
            return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw)), fn ($line) => $line !== ''));
        }

        return [
            'Pendaftar adalah pelaku UMKM atau komunitas ekonomi kreatif yang beraktivitas di Kabupaten Badung.',
            'Setiap UMKM hanya dapat mengikuti satu event kurasi dalam kurun waktu satu tahun.',
            'Data pendaftaran akan diverifikasi oleh tim Ekraf Badung sebelum peserta dinyatakan lolos kurasi.',
            'Pendaftaran dapat diisi tanpa login; akun otomatis dibuat apabila pengajuan disetujui.',
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status ?: 'published') {
            'draft' => 'Draft',
            'closed' => 'Ditutup',
            default => 'Dipublikasikan',
        };
    }

    public function scheduleLabel(): string
    {
        if ($this->end_date && $this->end_date->greaterThan($this->tanggal)) {
            return $this->dateRangeLabel();
        }

        return $this->tanggal->translatedFormat('d F Y');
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
