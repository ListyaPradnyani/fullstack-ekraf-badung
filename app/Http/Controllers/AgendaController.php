<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/** CRUD meeting & agenda kalender internal (khusus sekretaris/ibu, tim, dan admin). */
class AgendaController extends Controller
{
    private function aturan(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::in(array_keys(Agenda::JENIS))],
            'jam' => ['nullable', 'string', 'max:40'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'peserta' => ['nullable', 'string', 'max:255'],
            'tautan' => ['nullable', 'url', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'date' => 'Format tanggal tidak valid.',
            'url' => 'Tautan meeting harus berupa URL yang valid (mis. https://...).',
            'in' => 'Jenis agenda tidak valid.',
            'max' => ':attribute terlalu panjang.',
        ];
    }

    private function atribut(): array
    {
        return [
            'tanggal' => 'Tanggal',
            'nama' => 'Nama meeting / agenda',
            'jenis' => 'Jenis agenda',
            'jam' => 'Jam',
            'lokasi' => 'Lokasi',
            'peserta' => 'Peserta',
            'tautan' => 'Tautan meeting',
            'deskripsi' => 'Catatan / deskripsi',
        ];
    }

    public function index(Request $request)
    {
        $bulan = $request->query('bulan');
        $jenis = $request->query('jenis');

        $agendas = Agenda::query()
            ->with('user')
            ->when($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan), function ($q) use ($bulan) {
                $awal = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfMonth();
                $q->whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()]);
            })
            ->when($jenis && array_key_exists($jenis, Agenda::JENIS), fn ($q) => $q->where('jenis', $jenis))
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->paginate(25)
            ->withQueryString();

        $calendarEvents = Agenda::query()
            ->with('user')
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get()
            ->map(function (Agenda $a) {
                return $a->toLanding() + [
                    'creator' => $a->user?->name ?? 'Sistem',
                    'show_url' => route('agenda.show', $a),
                    'edit_url' => route('agenda.edit', $a),
                    'delete_url' => route('agenda.destroy', $a),
                ];
            })
            ->values();

        return view('admin.agenda.index', [
            'agendas' => $agendas,
            'bulan' => $bulan,
            'jenis' => $jenis,
            'agenda' => new Agenda(['jenis' => 'meeting']),
            'calendarEvents' => $calendarEvents,
        ]);
    }

    public function create()
    {
        return view('admin.agenda.create', ['agenda' => new Agenda(['jenis' => 'meeting'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan(), $this->atribut());
        $data['user_id'] = $request->user()->id;
        Agenda::create($data);

        return redirect()->route('agenda.index')->with('ok', 'Meeting / agenda berhasil ditambahkan ke kalender internal.');
    }

    public function show(Agenda $agenda)
    {
        $agenda->load('user', 'eventForms.submissions.umkm.files');

        // Tarik pengajuan peserta yang disetujui (approved) yang tertaut ke agenda ini
        $approvedSubmissions = \App\Models\FormSubmission::with(['umkm.files', 'form.agenda'])
            ->where('status', 'approved')
            ->where(function ($query) use ($agenda) {
                $query->where('agenda_id', $agenda->id)
                      ->orWhereHas('form.agenda', fn ($q) => $q->where('id', $agenda->id));
            })
            ->latest('reviewed_at')
            ->get();

        return view('admin.agenda.show', compact('agenda', 'approvedSubmissions'));
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $agenda->update($request->validate($this->aturan(), $this->pesan(), $this->atribut()));

        return redirect()->route('agenda.index')->with('ok', 'Meeting / agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return redirect()->route('agenda.index')->with('ok', 'Meeting / agenda berhasil dihapus.');
    }
}
