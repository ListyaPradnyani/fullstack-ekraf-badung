<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommunityMasterController extends Controller
{
    public function index(Request $request)
    {
        $communities = Community::query()
            ->withCount('registrations')
            ->with('formFields')
            ->latest()
            ->paginate(15);

        return view('admin.communities.master-index', compact('communities'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'about' => ['nullable', 'string'],
            'focus_points_text' => ['nullable', 'string'],
            'status' => ['required', 'in:published,draft'],
        ]);

        $focusPoints = [];
        if (!empty($validated['focus_points_text'])) {
            $focusPoints = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['focus_points_text']))));
        }

        $slug = Str::slug($validated['name']);
        $counter = 1;
        $orig = $slug;
        while (Community::where('slug', $slug)->exists()) {
            $slug = $orig . '-' . $counter++;
        }

        $community = Community::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'about' => $validated['about'] ?? null,
            'focus_points' => $focusPoints,
            'status' => $validated['status'],
        ]);

        // Buat default form fields
        $defaults = [
            ['name' => 'nama_komunitas', 'label' => 'Nama Komunitas', 'field_type' => 'text', 'sort_order' => 1, 'is_required' => true],
            ['name' => 'nama_pengurus', 'label' => 'Nama Pengurus / PIC', 'field_type' => 'text', 'sort_order' => 2, 'is_required' => true],
            ['name' => 'no_wa', 'label' => 'Nomor WhatsApp', 'field_type' => 'text', 'sort_order' => 3, 'is_required' => true],
            ['name' => 'email', 'label' => 'Email', 'field_type' => 'text', 'sort_order' => 4, 'is_required' => false],
            ['name' => 'instagram', 'label' => 'Akun Instagram', 'field_type' => 'text', 'sort_order' => 5, 'is_required' => false],
            ['name' => 'deskripsi', 'label' => 'Deskripsi / Kegiatan Komunitas', 'field_type' => 'textarea', 'sort_order' => 6, 'is_required' => false],
        ];

        foreach ($defaults as $index => $d) {
            \App\Models\UmkmFormField::create(array_merge($d, [
                'form_type' => 'komunitas',
                'community_id' => $community->id,
                'name' => $d['name'] . '_' . $community->id,
                'is_active' => true,
            ]));
        }

        return redirect()->route('admin.communities.master.index')
            ->with('ok', 'Komunitas baru berhasil ditambahkan.');
    }

    public function update(Request $request, Community $community)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'about' => ['nullable', 'string'],
            'focus_points_text' => ['nullable', 'string'],
            'status' => ['required', 'in:published,draft'],
        ]);

        $focusPoints = [];
        if (!empty($validated['focus_points_text'])) {
            $focusPoints = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['focus_points_text']))));
        }

        $community->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'about' => $validated['about'] ?? null,
            'focus_points' => $focusPoints,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.communities.master.index')
            ->with('ok', 'Komunitas berhasil diperbarui.');
    }

    public function destroy(Request $request, Community $community)
    {
        abort_unless($request->user()->support_admin || $request->user()->isAdmin(), 403);

        $name = $community->name;
        $community->delete();

        return redirect()->route('admin.communities.master.index')
            ->with('ok', "Komunitas \"{$name}\" berhasil dihapus.");
    }
}
