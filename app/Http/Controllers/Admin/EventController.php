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
            'end_date' => ['nullable', 'date', 'after_or_equal:tanggal'],
            'nama' => [
                'required', 'string', 'max:150',
                Rule::unique('agendas', 'nama')->where(fn ($query) => $query->where('jenis', 'kegiatan'))->ignore($agenda?->id),
            ],
            'kategori' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
            'jam_mulai' => ['nullable', 'string', 'max:20'],
            'jam_selesai' => ['nullable', 'string', 'max:20'],
            'zona_waktu' => ['required', Rule::in(['WITA', 'WIB', 'WIT', 'Auto'])],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'peserta' => ['nullable', 'string', 'max:255'],
            'tautan' => ['nullable', 'url', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'ketentuan_umkm' => ['nullable', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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

        // Gabungkan jam mulai dan selesai
        $tz = $data['zona_waktu'] ?? 'WITA';
        if (!empty($data['jam_mulai'])) {
            $data['jam'] = $data['jam_mulai'] . ' ' . $tz . (!empty($data['jam_selesai']) ? ' - ' . $data['jam_selesai'] . ' ' . $tz : ' - Selesai');
        } else {
            $data['jam'] = null;
        }
        unset($data['jam_mulai'], $data['jam_selesai']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('events', 'public');
        }

        $agenda = Agenda::create($data);

        return redirect()->route('admin.events.index')->with('ok', 'Event berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan', 404);
        $agenda->load(['eventForms' => fn ($query) => $query->withCount('submissions')->orderBy('title')]);

        // Parse jam kembali untuk time picker
        $jamMulai = '';
        $jamSelesai = '';
        if ($agenda->jam && preg_match('/(\d{2}:\d{2})/', $agenda->jam, $m)) {
            $jamMulai = $m[1];
            if (preg_match_all('/(\d{2}:\d{2})/', $agenda->jam, $all) && count($all[1]) > 1) {
                $jamSelesai = $all[1][1];
            }
        }

        return view('admin.events.edit', compact('agenda', 'jamMulai', 'jamSelesai'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan', 404);
        $data = $request->validate($this->rules($agenda));

        $tz = $data['zona_waktu'] ?? 'WITA';
        if (!empty($data['jam_mulai'])) {
            $data['jam'] = $data['jam_mulai'] . ' ' . $tz . (!empty($data['jam_selesai']) ? ' - ' . $data['jam_selesai'] . ' ' . $tz : ' - Selesai');
        } else {
            $data['jam'] = null;
        }
        unset($data['jam_mulai'], $data['jam_selesai']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('events', 'public');
        }

        $agenda->update($data);

        return redirect()->route('admin.events.index')->with('ok', 'Event berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan', 404);
        $agenda->delete();

        return redirect()->route('admin.events.index')->with('ok', 'Event berhasil dihapus. Form dan pendaftaran terkait juga dihapus.');
    }
}
