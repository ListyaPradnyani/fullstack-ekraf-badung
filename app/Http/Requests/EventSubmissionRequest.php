<?php

namespace App\Http\Requests;

use App\Models\EventForm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'user';
    }

    public function rules(): array
    {
        $form = $this->route('eventForm');
        if (! $form instanceof EventForm) {
            return [];
        }

        $rules = [
            'umkm_id' => ['required', 'integer', Rule::exists('umkms', 'id')->where(fn ($query) => $query->where('user_id', $this->user()->id)->where('status', 'approved'))],
        ];

        foreach ($form->fields as $field) {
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
                $rule[] = Rule::forEach(fn ($value) => Rule::in($field->optionList()));
            }
            $rules['answers.'.$field->field_key] = $rule;
        }

        return $rules;
    }
}
