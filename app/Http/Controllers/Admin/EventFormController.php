<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventFormRequest;
use App\Models\Agenda;
use App\Models\EventForm;
use App\Models\FormField;
use App\Models\FormAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventFormController extends Controller
{
    public function index(Request $request)
    {
        $forms = EventForm::with('agenda')->withCount('submissions')->latest()->paginate(20);

        return view('admin.event-forms.index', compact('forms'));
    }

    public function create(Request $request)
    {
        $agendas = Agenda::where('jenis', 'kegiatan')->orderBy('tanggal')->orderBy('nama')->get();
        $agenda = $request->integer('agenda_id') ? Agenda::where('jenis', 'kegiatan')->find($request->integer('agenda_id')) : null;

        return view('admin.event-forms.create', [
            'form' => new EventForm(['status' => 'draft']),
            'agendas' => $agendas,
            'agenda' => $agenda,
            'fields' => [['label' => '', 'field_key' => '', 'type' => 'text', 'options' => '', 'help_text' => '', 'is_required' => true]],
        ]);
    }

    public function store(EventFormRequest $request)
    {
        $request->merge([
            'fields' => collect($request->input('fields', []))->map(function ($field, $index) {
                if (empty($field['field_key'])) {
                    $baseKey = Str::slug($field['label'] ?? 'field_' . $index);
                    $field['field_key'] = $baseKey !== '' ? $baseKey : 'field_' . ($index + 1);
                }
                return $field;
            })->all(),
        ]);

        $form = DB::transaction(fn () => $this->saveForm(new EventForm(), $request));

        return redirect()->route('admin.event-forms.index')->with('ok', 'Formulir event berhasil dibuat.');
    }

    public function update(EventFormRequest $request, EventForm $eventForm)
    {
        $request->merge([
            'fields' => collect($request->input('fields', []))->map(function ($field, $index) {
                if (empty($field['field_key'])) {
                    $baseKey = Str::slug($field['label'] ?? 'field_' . $index);
                    $field['field_key'] = $baseKey !== '' ? $baseKey : 'field_' . ($index + 1);
                }
                return $field;
            })->all(),
        ]);

        DB::transaction(fn () => $this->saveForm($eventForm, $request));

        return redirect()->route('admin.event-forms.index')->with('ok', 'Formulir event berhasil diperbarui.');
    }

    public function show(Request $request, EventForm $eventForm)
    {
        $eventForm->load(['agenda', 'fields', 'submissions.umkm', 'submissions.answers.field']);

        $submissions = $eventForm->submissions;
        $search = trim($request->string('q')->toString());
        $subsektor = trim($request->string('subsektor')->toString());

        if ($search !== '') {
            $submissions = $submissions->filter(function ($sub) use ($search) {
                $q = strtolower($search);
                $brand = strtolower($sub->umkm?->nama_brand ?? '');
                $pelaku = strtolower($sub->umkm?->nama_pelaku ?? '');
                $cat = strtolower($sub->umkm?->kategori ?? '');
                return str_contains($brand, $q) || str_contains($pelaku, $q) || str_contains($cat, $q);
            });
        }

        if ($subsektor !== '') {
            $submissions = $submissions->filter(function ($sub) use ($subsektor) {
                return strcasecmp(trim($sub->umkm?->kategori ?? ''), $subsektor) === 0;
            });
        }

        $subsektorList = $eventForm->submissions->map(fn ($s) => $s->umkm?->kategori)->filter()->unique()->sort()->values();

        return view('admin.event-forms.show', compact('eventForm', 'submissions', 'search', 'subsektor', 'subsektorList'));
    }

    public function edit(EventForm $eventForm)
    {
        $eventForm->load('fields', 'agenda');
        $agendas = Agenda::where('jenis', 'kegiatan')->orderBy('tanggal')->orderBy('nama')->get();

        return view('admin.event-forms.edit', [
            'form' => $eventForm,
            'agendas' => $agendas,
            'agenda' => $eventForm->agenda,
            'fields' => $eventForm->fields->map(fn (FormField $field) => [
                'id' => $field->id,
                'label' => $field->label,
                'field_key' => $field->field_key,
                'type' => $field->type,
                'options' => implode("\n", $field->optionList()),
                'help_text' => $field->help_text,
                'is_required' => $field->is_required,
            ])->all(),
        ]);
    }

    public function destroy(EventForm $eventForm)
    {
        DB::transaction(function () use ($eventForm) {
            foreach ($eventForm->submissions as $sub) {
                $sub->answers()->delete();
                $sub->delete();
            }
            $eventForm->fields()->delete();
            $eventForm->delete();
        });

        return redirect()->route('admin.event-forms.index')->with('ok', 'Formulir event berhasil dihapus.');
    }

    private function saveForm(EventForm $form, EventFormRequest $request): EventForm
    {
        $status = $request->string('status')->toString();
        $form->fill([
            'agenda_id' => $request->integer('agenda_id'),
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'status' => $status,
            'published_at' => $status === 'published' ? ($form->published_at ?? now()) : null,
            'created_by' => $form->created_by ?? $request->user()->id,
        ])->save();

        $kept = [];
        $existingKeys = [];

        foreach ($request->input('fields', []) as $sort => $input) {
            $baseKey = Str::slug($input['field_key'] ?? ($input['label'] ?? 'field_' . $sort));
            if ($baseKey === '') {
                $baseKey = 'field_' . ($sort + 1);
            }

            // Pastikan field_key unik di form ini
            $fieldKey = $baseKey;
            $counter = 1;
            while (isset($existingKeys[$fieldKey])) {
                $counter++;
                $fieldKey = $baseKey . '_' . $counter;
            }
            $existingKeys[$fieldKey] = true;

            // Cari berdasarkan id jika ada, atau kombinasi event_form_id dan field_key
            $field = null;
            if (!empty($input['id'])) {
                $field = $form->fields()->find($input['id']);
            }

            if (!$field) {
                $field = $form->fields()->where('field_key', $fieldKey)->first();
            }

            $optionsArr = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $input['options'] ?? '') ?: [])));
            $attributes = [
                'label' => $input['label'],
                'field_key' => $fieldKey,
                'type' => $input['type'],
                'options' => $optionsArr,
                'help_text' => $input['help_text'] ?? ``,
                'is_required' => !empty($input['is_required']),
                'sort_order' => $sort,
            ];

            if ($field) {
                $field->update($attributes);
            } else {
                $field = $form->fields()->create($attributes);
            }

            $kept[] = $field->id;
        }

        // Hapus field lama yang tidak lagi ada di input, menggunakan model FormAnswer yang benar (`form_answers`)
        $oldFields = $form->fields()->whereNotIn('id', $kept)->get();
        foreach ($oldFields as $oldField) {
            FormAnswer::where('form_field_id', $oldField->id)->delete();
            $oldField->delete();
        }

        return $form;
    }
}
