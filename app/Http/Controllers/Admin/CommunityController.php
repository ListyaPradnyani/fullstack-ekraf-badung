<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\CommunityRegistration;
use App\Models\UmkmFormField;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $query = CommunityRegistration::query()->with(['community', 'creator'])->latest();

        $status = $request->string('status')->toString();
        if ($status !== '') {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['pending', 'menunggu', 'approved', 'disetujui']);
        }

        if ($commId = $request->query('community_id')) {
            $query->where('community_id', $commId);
        }

        if ($q = trim($request->string('q')->toString())) {
            $query->where(fn($w) => $w->where('nama_komunitas', 'like', "%{$q}%")
                ->orWhere('nama_pengurus', 'like', "%{$q}%")
                ->orWhere('no_wa', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%"));
        }

        $communities = $query->paginate(20)->withQueryString();
        $masterCommunities = Community::orderBy('name')->get();

        $stats = [
            'all' => CommunityRegistration::count(),
            'approved' => CommunityRegistration::approved()->count(),
            'pending' => CommunityRegistration::pending()->count(),
        ];

        return view('admin.communities.index', compact('communities', 'masterCommunities', 'stats'));
    }

    public function show(CommunityRegistration $communityRegistration)
    {
        $community = $communityRegistration;
        $extraFields = UmkmFormField::where('form_type', 'komunitas')
            ->when($community->community_id, fn($q) => $q->where('community_id', $community->community_id))
            ->active()
            ->ordered()
            ->get();

        return view('admin.communities.show', compact('community', 'extraFields'));
    }

    public function approve(Request $request, CommunityRegistration $communityRegistration)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);
        $communityRegistration->update(['status' => 'disetujui']);

        return back()->with('ok', "Pendaftaran komunitas \"{$communityRegistration->nama_komunitas}\" berhasil disetujui.");
    }

    public function reject(Request $request, CommunityRegistration $communityRegistration)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);
        $communityRegistration->update(['status' => 'ditolak']);

        return back()->with('ok', "Pendaftaran komunitas \"{$communityRegistration->nama_komunitas}\" ditolak.");
    }

    public function destroy(Request $request, CommunityRegistration $communityRegistration)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);
        $name = $communityRegistration->nama_komunitas;
        $communityRegistration->delete();

        return redirect()->route('admin.communities.index')->with('ok', "Data pendaftaran \"{$name}\" berhasil dihapus.");
    }
}
