<?php

namespace App\Http\Requests;

use App\Models\Agenda;
use App\Models\FormField;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventFormRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $fields = $this->input('fields', []);
        if (is_array($fields)) {
            // Hapus elemen kosong / template jika terkirim
            $fields = array_filter($fields, function ($field) {
                return !empty(trim($field['label'] ?? '')) || !empty(trim($field['field_key'] ?? ''));
            });
            $fields = array_values($fields);

            foreach ($fields as $index => $field) {
                if (empty($field['label']) && !empty($field['field_key'])) {
                    $fields[$index]['label'] = ucfirst(str_replace(['-', '_'], ' ', $field['field_key']));
                }
            }
            $this->merge(['fields' => $fields]);
        }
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
            'fields.*.field_key' => ['nullable', 'alpha_dash', 'max:80'],
            'fields.*.type' => ['required', Rule::in(array_keys(FormField::TYPES))],
            'fields.*.options' => ['nullable', 'string', 'max:3000'],
            'fields.*.help_text' => ['nullable', 'string', 'max:500'],
            'fields.*.is_required' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $fields = $this->input('fields', []);
            $keys = [];
            foreach ($fields as $index => $field) {
                $label = trim($field['label'] ?? '');
                $key = trim($field['field_key'] ?? '');
                if ($key === '' && $label !== '') {
                    $slug = \Illuminate\Support\Str::slug($label);
                    $key = $slug !== '' ? $slug : 'field_' . ($index + 1);
                    // Pastikan unik
                    $candidate = $key;
                    $counter = 1;
                    while (in_array($candidate, $keys, true)) {
                        $candidate = $key . '_' . $counter++;
                    }
                    $key = $candidate;
                    $fields[$index]['field_key'] = $key;
                }

                if ($key !== '' && in_array($key, $keys, true)) {
                    $validator->errors()->add("fields.{$index}.field_key", 'Key field tidak boleh duplikat.');
                }
                $keys[] = $key;

                if (in_array($field['type'] ?? '', ['select', 'radio', 'checkbox'], true)
                    && count(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $field['options'] ?? '') ?: []))) === 0) {
                    $validator->errors()->add("fields.{$index}.options", 'Pilihan wajib diisi untuk tipe field ini.');
                }
            }
            $this->merge(['fields' => $fields]);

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
