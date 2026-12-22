<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\EventForm;
use App\Models\FormSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EventSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = FormSubmission::with(['form.agenda', 'umkm', 'user', 'reviewer'])->latest('submitted_at');

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($type = $request->string('applicant_type')->toString()) {
            $query->where('applicant_type', $type);
        }

        if ($formId = $request->integer('event_form_id')) {
            $query->where('event_form_id', $formId);
        } elseif ($agendaId = $request->integer('agenda_id')) {
            $query->where('agenda_id', $agendaId);
        }

        $submissions = $query->paginate(20)->withQueryString();
        $forms = EventForm::with('agenda')->latest()->get();
        $agendas = Agenda::where('jenis', 'kegiatan')->orderBy('tanggal', 'desc')->orderBy('nama')->get();

        $stats = [
            'all' => FormSubmission::count(),
            'pending' => FormSubmission::pending()->count(),
            'approved' => FormSubmission::approved()->count(),
            'rejected' => FormSubmission::rejected()->count(),
        ];

        return view('admin.event-submissions.index', compact('submissions', 'forms', 'agendas', 'stats'));
    }

    public function show(FormSubmission $submission)
    {
        $submission->load(['form.agenda', 'agenda', 'umkm.files', 'user', 'reviewer', 'answers.field']);

        return view('admin.event-submissions.show', compact('submission'));
    }

    public function approve(Request $request, FormSubmission $submission)
    {
        $userCreated = false;
        $email = $submission->applicant_email;

        if (!$submission->user_id && $email) {
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $submission->user_id = $existingUser->id;
            } else {
                $newUser = User::create([
                    'name' => $submission->applicant_name ?: 'Pelaku Usaha / Pendaftar',
                    'email' => $email,
                    'password' => Hash::make(Str::random(16)),
                    'role' => 'user',
                ]);
                $submission->user_id = $newUser->id;
                $userCreated = true;
            }
        }

        $submission->update([
            'status' => 'approved',
            'user_id' => $submission->user_id,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        $msg = 'Pengajuan peserta event berhasil disetujui.';
        if ($userCreated) {
            $msg .= " Akun sistem otomatis dibuat untuk {$email} (password sementara digenerate, peserta dapat menggunakan Lupa Password untuk akses).";
        }

        return back()->with('ok', $msg);
    }

    public function exportExcel(Request $request)
    {
        $formId = $request->integer('event_form_id');
        $eventForm = null;
        if ($formId) {
            $eventForm = EventForm::with('fields')->find($formId);
        }
        if (!$eventForm) {
            $eventForm = EventForm::with('fields')->latest()->first();
        }
        if (!$eventForm) {
            return back()->withErrors('Belum ada formulir event untuk diexport.');
        }

        $query = FormSubmission::with(['form.fields', 'umkm.files', 'answers.field'])->where('event_form_id', $eventForm->id)->latest('submitted_at');
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($type = $request->string('applicant_type')->toString()) {
            $query->where('applicant_type', $type);
        }

        $submissions = $query->get();

        return new \App\Exports\EventSubmissionsExcelExport($eventForm, $submissions);
    }
}
