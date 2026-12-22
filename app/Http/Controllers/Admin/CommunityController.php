<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $query = FormSubmission::with(['form.agenda', 'user'])
            ->where('applicant_type', 'komunitas')
            ->latest('submitted_at');

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        } else {
            // Default tampilkan yang disetujui atau semua komunitas yang masuk
            $query->whereIn('status', ['approved', 'pending']);
        }

        if ($q = trim($request->string('q')->toString())) {
            $query->where(fn($w) => $w->where('applicant_name', 'like', "%{$q}%")
                ->orWhere('applicant_email', 'like', "%{$q}%")
                ->orWhere('applicant_phone', 'like', "%{$q}%")
                ->orWhere('registration_code', 'like', "%{$q}%"));
        }

        $communities = $query->paginate(20)->withQueryString();

        $stats = [
            'all' => FormSubmission::where('applicant_type', 'komunitas')->count(),
            'approved' => FormSubmission::where('applicant_type', 'komunitas')->approved()->count(),
            'pending' => FormSubmission::where('applicant_type', 'komunitas')->pending()->count(),
        ];

        return view('admin.communities.index', compact('communities', 'stats'));
    }

    public function show(FormSubmission $submission)
    {
        abort_unless($submission->applicant_type === 'komunitas', 404);
        $submission->load(['form.agenda', 'user', 'reviewer', 'answers.field']);

        return view('admin.communities.show', compact('submission'));
    }
}
