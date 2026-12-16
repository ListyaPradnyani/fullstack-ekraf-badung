<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventFormRequest;
use App\Models\Agenda;
use App\Models\EventForm;
use App\Models\FormField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'fields' => [['label' => '', 'field_key' => '', 'type' => 'text', 'options' => '', 'help_text' => '', 'is_required' => false]],
        ]);
    }

    public function store(EventFormRequest $request)
    {
        $form = DB::transaction(fn () => $this->saveForm(new EventForm, $request));

        return redirect()->route('admin.event-forms.index')->with('ok', 'Formulir event berhasil dibuat.');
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

    public function update(EventFormRequest $request, EventForm $eventForm)
    {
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

    public function destroy(EventForm $eventForm)
    {
        $eventForm->delete();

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
        foreach ($request->input('fields', []) as $sort => $input) {
            $field = $form->fields()->updateOrCreate(
                ['id' => $input['id'] ?? null],
                [
                    'label' => $input['label'],
                    'field_key' => $input['field_key'],
                    'type' => $input['type'],
                    'options' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $input['options'] ?? '') ?: []))),
                    'help_text' => $input['help_text'] ?? null,
                    'is_required' => ! empty($input['is_required']),
                    'sort_order' => $sort,
                ]
            );
            $kept[] = $field->id;
        }
        $form->fields()->when($kept, fn ($query) => $query->whereNotIn('id', $kept), fn ($query) => $query)->delete();

        return $form;
    }
}
