<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    public const TYPES = [
        'text' => 'Teks singkat',
        'textarea' => 'Teks panjang',
        'number' => 'Angka',
        'date' => 'Tanggal',
        'select' => 'Pilihan dropdown',
        'radio' => 'Pilihan tunggal',
        'checkbox' => 'Pilihan ganda',
        'image' => 'Foto / Gambar',
    ];

    protected $fillable = [
        'event_form_id', 'label', 'field_key', 'type', 'options', 'help_text', 'is_required', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['options' => 'array', 'is_required' => 'boolean', 'sort_order' => 'integer'];
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(EventForm::class, 'event_form_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(FormAnswer::class);
    }

    public function optionList(): array
    {
        return array_values(array_filter(array_map('trim', $this->options ?? []), fn ($value) => $value !== ''));
    }
}
