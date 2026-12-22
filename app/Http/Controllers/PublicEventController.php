<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\FormSubmission;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    public function show(Request $request, Agenda $agenda)
    {
        abort_unless($agenda->jenis === 'kegiatan' && $agenda->isPublished(), 404);

        $agenda->load(['publishedForms.fields']);
        $publishedForms = $agenda->publishedForms->values();
        $selectedId = $request->integer('form');
        $form = $selectedId
            ? $publishedForms->firstWhere('id', $selectedId)
            : $agenda->primaryForm();
        $formIds = $publishedForms->pluck('id');

        $participants = $formIds->isEmpty()
            ? collect()
            : FormSubmission::where('agenda_id', $agenda->id)
                ->whereIn('event_form_id', $formIds)
                ->approved()
                ->with(['umkm.files'])
                ->orderBy('id')
                ->get()
                ->map(fn (FormSubmission $submission) => [
                    'name' => $submission->umkm?->nama_brand ?: ($submission->applicant_name ?: 'Peserta'),
                    'owner' => $submission->umkm?->nama_pelaku,
                    'type' => $submission->umkm ? 'UMKM' : ($submission->applicant_type === 'komunitas' ? 'Komunitas / Perorangan' : 'Pelaku Usaha'),
                    'category' => $submission->umkm?->kategori,
                    'location' => $submission->umkm?->kecamatan,
                    'image' => $submission->umkm?->filesOf('produk')->map->imageUrl()->filter()->first(),
                ])->values();

        $pendingCount = $formIds->isEmpty()
            ? 0
            : FormSubmission::where('agenda_id', $agenda->id)
                ->whereIn('event_form_id', $formIds)
                ->pending()
                ->count();

        $scheduleStatus = $this->scheduleStatus($agenda);

        return view('events.show', compact('agenda', 'publishedForms', 'form', 'participants', 'pendingCount', 'scheduleStatus'));
    }

    private function scheduleStatus(Agenda $agenda): array
    {
        $today = now()->toDateString();
        $start = $agenda->tanggal->toDateString();
        $end = ($agenda->end_date ?? $agenda->tanggal)->toDateString();

        if ($today < $start) {
            return ['label' => 'Akan Datang', 'class' => 'text-bg-primary'];
        }

        if ($today <= $end) {
            return ['label' => 'Sedang Berlangsung', 'class' => 'text-bg-success'];
        }

        return ['label' => 'Selesai', 'class' => 'text-bg-secondary'];
    }
}
