<?php

namespace App\Http\Requests;

use App\Models\Agenda;
use App\Models\FormField;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'agenda_id' => ['required', 'integer', Rule::exists('agendas', 'id')->where(fn ($query) => $query->where('jenis', 'kegiatan'))],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(array_keys(\App\Models\EventForm::STATUSES))],
            'fields' => ['required', 'array', 'min:1', 'max:50'],
            'fields.*.id' => ['nullable', 'integer'],
            'fields.*.label' => ['required', 'string', 'max:180'],
            'fields.*.field_key' => ['required', 'alpha_dash', 'max:80'],
            'fields.*.type' => ['required', Rule::in(array_keys(FormField::TYPES))],
            'fields.*.options' => ['nullable', 'string', 'max:3000'],
            'fields.*.help_text' => ['nullable', 'string', 'max:500'],
            'fields.*.is_required' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $keys = [];
            foreach ($this->input('fields', []) as $index => $field) {
                $key = $field['field_key'] ?? '';
                if ($key !== '' && in_array($key, $keys, true)) {
                    $validator->errors()->add("fields.{$index}.field_key", 'Key field tidak boleh duplikat.');
                }
                $keys[] = $key;

                if (in_array($field['type'] ?? '', ['select', 'radio', 'checkbox'], true)
                    && count(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $field['options'] ?? '') ?: []))) === 0) {
                    $validator->errors()->add("fields.{$index}.options", 'Pilihan wajib diisi untuk tipe field ini.');
                }
            }

            $agenda = Agenda::find($this->input('agenda_id'));
            if ($agenda && $agenda->jenis !== 'kegiatan') {
                $validator->errors()->add('agenda_id', 'Form event hanya dapat dibuat untuk agenda berjenis kegiatan.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'agenda_id' => 'event',
            'title' => 'judul formulir',
            'fields.*.label' => 'label field',
            'fields.*.field_key' => 'key field',
            'fields.*.type' => 'tipe field',
        ];
    }
}
