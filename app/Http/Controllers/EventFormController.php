<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventSubmissionRequest;
use App\Models\EventForm;
use App\Models\FormSubmission;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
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

        $umkmId = $request->integer('umkm_id') ?: null;
        $applicantEmail = $user ? $user->email : trim((string) $request->input('applicant_email'));

        // Cek duplikasi pendaftaran
        if ($user && $umkmId) {
            if (FormSubmission::where('event_form_id', $eventForm->id)->where('umkm_id', $umkmId)->exists()) {
                throw ValidationException::withMessages(['umkm_id' => 'UMKM ini sudah mengirim jawaban untuk formulir tersebut.']);
            }
            $umkm = Umkm::find($umkmId);
            if ($umkm && $umkm->hasParticipatedWithinOneYear()) {
                throw ValidationException::withMessages([
                    'umkm_id' => 'Brand UMKM ini sudah mengikuti event dalam kurun waktu 1 tahun terakhir dan belum dapat mendaftar kembali.',
                ]);
            }
        } else {
            if (FormSubmission::where('event_form_id', $eventForm->id)->where('applicant_email', $applicantEmail)->exists()) {
                throw ValidationException::withMessages(['applicant_email' => 'Email ini sudah terdaftar untuk pendaftaran event tersebut.']);
            }
        }

        $registrationCode = 'EKR-' . date('Y') . '-' . strtoupper(Str::random(6));
        while (FormSubmission::where('registration_code', $registrationCode)->exists()) {
            $registrationCode = 'EKR-' . date('Y') . '-' . strtoupper(Str::random(6));
        }

        $submission = DB::transaction(function () use ($request, $eventForm, $user, $umkmId, $applicantEmail, $registrationCode) {
            $submission = FormSubmission::create([
                'event_form_id' => $eventForm->id,
                'agenda_id' => $eventForm->agenda_id,
                'umkm_id' => $umkmId,
                'user_id' => $user?->id,
                'registration_code' => $registrationCode,
                'applicant_type' => $user ? 'pelaku_usaha' : $request->input('applicant_type', 'pelaku_usaha'),
                'applicant_name' => $user ? $user->name : $request->input('applicant_name'),
                'applicant_email' => $applicantEmail,
                'applicant_phone' => $user ? ($user->umkms()->first()?->no_wa) : $request->input('applicant_phone'),
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            foreach ($eventForm->fields as $field) {
                if ($field->type === 'image') {
                    $file = $request->file('answers.'.$field->field_key);
                    $value = $file ? [$file->store('event-photos', 'public')] : null;
                } else {
                    $value = $request->input('answers.'.$field->field_key);
                    $value = is_array($value) ? array_values($value) : ($value === null ? null : [$value]);
                }
                $submission->answers()->create([
                    'form_field_id' => $field->id,
                    'value' => $value,
                ]);
            }

            return $submission;
        });

        $successUrl = URL::signedRoute('event-forms.success', ['submission' => $submission->id, 'code' => $submission->registration_code]);

        return redirect()->to($successUrl)->with('ok', 'Jawaban formulir berhasil dikirim.');
    }

    public function success(Request $request, FormSubmission $submission)
    {
        $code = $request->query('code');
        $isAuthorized = ($request->user() && $request->user()->id === $submission->user_id) || 
                        ($code && $code === $submission->registration_code) ||
                        ($request->hasValidSignature());

        abort_unless($isAuthorized, 403, 'Akses halaman bukti pendaftaran tidak sah.');

        $submission->load('form.agenda', 'umkm');

        return view('event-forms.success', compact('submission'));
    }

    private function eligibleUmkms(Request $request)
    {
        return $request->user()->umkms()->approved()->orderBy('nama_brand')->get();
    }
}
