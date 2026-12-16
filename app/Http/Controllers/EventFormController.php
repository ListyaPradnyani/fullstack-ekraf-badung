<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventSubmissionRequest;
use App\Models\EventForm;
use App\Models\FormSubmission;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventFormController extends Controller
{
    public function show(EventForm $eventForm)
    {
        $eventForm->load('agenda', 'fields');
        abort_unless($eventForm->isPublished() && ($eventForm->agenda?->status ?: 'published') === 'published', 404);
        $umkms = request()->user() ? $this->eligibleUmkms(request()) : collect();

        return view('event-forms.show', compact('eventForm', 'umkms'));
    }

    public function store(EventSubmissionRequest $request, EventForm $eventForm)
    {
        $user = $request->user();
        if ($user && $user->isAdmin()) {
            abort(403, 'Administrator hanya dapat melihat preview formulir dan tidak dapat mengirim pendaftaran event atas nama pribadi.');
        }

        $eventForm->load('agenda', 'fields');
        abort_unless($eventForm->isPublished() && ($eventForm->agenda?->status ?: 'published') === 'published', 404);

        $umkmId = $request->integer('umkm_id');
        if (FormSubmission::where('event_form_id', $eventForm->id)->where('umkm_id', $umkmId)->exists()) {
            throw ValidationException::withMessages(['umkm_id' => 'UMKM ini sudah mengirim jawaban untuk formulir tersebut.']);
        }

        $umkm = Umkm::find($umkmId);
        if ($umkm && $umkm->hasParticipatedWithinOneYear()) {
            throw ValidationException::withMessages([
                'umkm_id' => 'Brand UMKM ini sudah mengikuti event dalam kurun waktu 1 tahun terakhir dan belum dapat mendaftar kembali.',
            ]);
        }

        $submission = DB::transaction(function () use ($request, $eventForm, $umkmId) {
            $submission = FormSubmission::create([
                'event_form_id' => $eventForm->id,
                'agenda_id' => $eventForm->agenda_id,
                'umkm_id' => $umkmId,
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            foreach ($eventForm->fields as $field) {
                $value = $request->input('answers.'.$field->field_key);
                $submission->answers()->create([
                    'form_field_id' => $field->id,
                    'value' => is_array($value) ? array_values($value) : ($value === null ? null : [$value]),
                ]);
            }

            return $submission;
        });

        return redirect()->route('event-forms.success', $submission)->with('ok', 'Jawaban formulir berhasil dikirim.');
    }

    public function success(FormSubmission $submission)
    {
        abort_unless($submission->user_id === request()->user()->id, 403);
        $submission->load('form.agenda', 'umkm');

        return view('event-forms.success', compact('submission'));
    }

    private function eligibleUmkms(Request $request)
    {
        return $request->user()->umkms()->approved()->orderBy('nama_brand')->get();
    }
}
