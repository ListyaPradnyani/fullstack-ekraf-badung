<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityRegistration;
use App\Models\UmkmFormField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicKomunitasController extends Controller
{
    public function index(Request $request)
    {
        $communities = Community::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('pages.komunitas-ekraf', compact('communities'));
    }

    public function show(string $slug)
    {
        $community = Community::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        $formFields = UmkmFormField::query()
            ->where('form_type', 'komunitas')
            ->where('community_id', $community->id)
            ->active()
            ->ordered()
            ->get();

        return view('komunitas.show', compact('community', 'formFields'));
    }

    public function store(Request $request)
    {
        $community = Community::query()
            ->where('status', 'published')
            ->findOrFail($request->input('community_id'));

        $fixed = ['nama_komunitas', 'nama_pengurus', 'no_wa', 'email', 'instagram', 'deskripsi'];
        $extraFields = UmkmFormField::where('form_type', 'komunitas')
            ->where('community_id', $community->id)
            ->active()
            ->get();

        $rules = [
            'nama_komunitas' => ['required', 'string', 'max:150'],
            'nama_pengurus' => ['required', 'string', 'max:150'],
            'no_wa' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'extra' => ['nullable', 'array'],
        ];

        foreach ($extraFields as $field) {
            if (in_array($field->name, $fixed, true)) {
                continue;
            }
            $key = 'extra.'.$field->name;
            $wajib = $field->is_required ? 'required' : 'nullable';

            if ($field->field_type === 'file') {
                $rules[$key] = [$wajib, 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'];
                continue;
            }

            $rule = match ($field->field_type) {
                'number' => [$wajib, 'numeric'],
                'date' => [$wajib, 'date'],
                default => [$wajib, 'string', 'max:2000'],
            };

            if (in_array($field->field_type, ['select', 'radio'], true) && is_array($field->options) && filled($field->options)) {
                $rule[] = Rule::in($field->options);
            }

            $rules[$key] = $rule;
        }

        $validated = $request->validate($rules, [], [
            'nama_komunitas' => 'nama komunitas',
            'nama_pengurus' => 'nama pengurus / PIC',
            'no_wa' => 'nomor WhatsApp',
        ]);

        $extraInput = is_array($validated['extra'] ?? null) ? $validated['extra'] : [];
        $extraAnswers = [];

        foreach ($extraFields as $field) {
            if (in_array($field->name, $fixed, true)) {
                continue;
            }
            if ($field->field_type === 'file') {
                if ($request->hasFile("extra.{$field->name}")) {
                    $extraAnswers[$field->name] = $request->file("extra.{$field->name}")->store('komunitas/extra', 'public');
                }
            } else {
                $nilai = $extraInput[$field->name] ?? null;
                $extraAnswers[$field->name] = is_scalar($nilai) ? (string) $nilai : null;
            }
        }

        $slug = Str::slug($validated['nama_komunitas']);

        CommunityRegistration::create([
            'community_id' => $community->id,
            'nama_komunitas' => $validated['nama_komunitas'],
            'slug' => $slug ?: null,
            'nama_pengurus' => $validated['nama_pengurus'],
            'no_wa' => $validated['no_wa'],
            'email' => $validated['email'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'extra_answers' => $extraAnswers,
            'status' => 'pending',
        ]);

        return redirect()->route('komunitas.show', $community->slug)
            ->with('ok', 'Pendaftaran komunitas berhasil dikirim dan masuk daftar tunggu verifikasi admin.');
    }
}
