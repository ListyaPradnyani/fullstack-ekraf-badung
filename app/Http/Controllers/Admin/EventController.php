<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    private function rules(?Agenda $agenda = null): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'nama' => [
                'required', 'string', 'max:150',
                Rule::unique('agendas', 'nama')->where(fn ($query) => $query->where('jenis', 'kegiatan'))->ignore($agenda?->id),
            ],
            'kategori' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
            'jam' => ['nullable', 'string', 'max:40'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'peserta' => ['nullable', 'string', 'max:255'],
            'tautan' => ['nullable', 'url', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function index()
    {
        $events = Agenda::where('jenis', 'kegiatan')
            ->withCount('eventForms')
            ->with(['eventForms' => fn ($query) => $query->withCount('submissions')->orderBy('title')])
            ->orderBy('tanggal')
            ->orderBy('nama')
            ->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create', ['agenda' => new Agenda(['jenis' => 'kegiatan'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['jenis'] = 'kegiatan';
        $data['user_id'] = $request->user()->id;
        $agenda = Agenda::create($data);

        return redirect()->route('admin.events.edit', $agenda)->with('ok', 'Event berhasil ditambahkan. Sekarang Anda dapat membuat formulir event.');
    }

    public function edit(Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan', 404);
        $agenda->load(['eventForms' => fn ($query) => $query->withCount('submissions')->orderBy('title')]);

        return view('admin.events.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan', 404);
        $agenda->update($request->validate($this->rules($agenda)));

        return redirect()->route('admin.events.edit', $agenda)->with('ok', 'Event berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan', 404);
        $agenda->delete();

        return redirect()->route('admin.events.index')->with('ok', 'Event berhasil dihapus. Form dan pendaftaran terkait juga dihapus.');
    }
}
