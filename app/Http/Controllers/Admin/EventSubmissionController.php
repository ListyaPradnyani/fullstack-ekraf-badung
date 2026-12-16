<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\EventForm;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = FormSubmission::with(['form.agenda', 'umkm', 'user', 'reviewer'])->latest('submitted_at');

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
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
        $submission->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('ok', 'Pengajuan peserta event berhasil disetujui.');
    }

    public function reject(Request $request, FormSubmission $submission)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $submission->update([
            'status' => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('ok', 'Pengajuan peserta event ditolak.');
    }
}
