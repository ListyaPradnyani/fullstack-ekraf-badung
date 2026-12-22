<?php

namespace App\Http\Requests;

use App\Models\EventForm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Bisa diakses publik (guest maupun user login)
    }

    public function rules(): array
    {
        $form = $this->route('eventForm');
        if (! $form instanceof EventForm) {
            return [];
        }

        $user = $this->user();

        $rules = [];

        if ($user) {
            $rules['umkm_id'] = ['required', 'integer', Rule::exists('umkms', 'id')->where(fn ($query) => $query->where('user_id', $user->id)->where('status', 'approved'))];
        } else {
            $rules['applicant_type'] = ['required', Rule::in(['pelaku_usaha', 'komunitas'])];
            $rules['applicant_name'] = ['required', 'string', 'max:150'];
            $rules['applicant_email'] = ['required', 'email', 'max:150'];
            $rules['applicant_phone'] = ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{9,20}$/'];
            $rules['umkm_id'] = ['nullable', 'integer'];
        }

        foreach ($form->fields as $field) {
            if ($field->type === 'image') {
                $rules['answers.'.$field->field_key] = array_merge(
                    [$field->is_required ? 'required' : 'nullable'],
                    ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
                );
                continue;
            }

            $rule = $field->is_required ? ['required'] : ['nullable'];
            $rule[] = match ($field->type) {
                'number' => 'numeric',
                'date' => 'date',
                'checkbox' => 'array',
                default => 'string',
            };
            if ($field->type === 'checkbox' && ! $field->is_required) {
                $rule[] = 'sometimes';
            }
            if (in_array($field->type, ['select', 'radio'], true)) {
                $rule[] = Rule::in($field->optionList());
            }
            if ($field->type === 'checkbox') {
                $rule[] = 'max:50';
                $rule[] = function ($attribute, $value, $fail) use ($field) {
                    if (is_array($value)) {
                        $allowed = $field->optionList();
                        foreach ($value as $item) {
                            if (!empty($allowed) && ! in_array($item, $allowed, true)) {
                                $fail("Pilihan pada {$field->label} tidak valid.");
                            }
                        }
                    }
                };
            }
            $rules['answers.'.$field->field_key] = $rule;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'applicant_name.required' => 'Nama lengkap wajib diisi.',
            'applicant_email.required' => 'Email aktif wajib diisi.',
            'applicant_email.email' => 'Format email tidak valid.',
            'applicant_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'applicant_phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'applicant_type.required' => 'Tipe pendaftar wajib dipilih.',
            'umkm_id.required' => 'Silakan pilih UMKM yang terdaftar dan disetujui.',
        ];
    }
}
