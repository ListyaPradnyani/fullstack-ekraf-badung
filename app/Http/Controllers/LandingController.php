<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        $c = config('ekraf');
        $withImg = fn (array $rows) => array_map(fn ($r) => [...$r, 'img' => asset($r['img'])], $rows);

        $umkmQuery = Umkm::with('files')->approved();
        if (! $umkmQuery->exists()) {
            $umkmQuery = Umkm::with('files');
        }

        $canSeeCalendar = Auth::check() && Auth::user()->canManageAgenda();
        $allAgendas = Agenda::with(['eventForms' => fn ($q) => $q->where('status', 'published')->orderBy('title')])
            ->orderBy('tanggal')->orderBy('jam')->get();

        // Pilihan gambar representatif untuk kartu kegiatan publik di landing page
        $eventImages = [
            'assets/images/event/event-1.jpg',
            'assets/images/event/event-2.jpg',
            'assets/images/event/event-3.jpg',
        ];

        $publicEvents = $allAgendas->where('jenis', 'kegiatan')->values();
        if ($publicEvents->isNotEmpty()) {
            $today = now()->toDateString();
            $upcoming = $publicEvents->filter(fn ($a) => $a->tanggal->format('Y-m-d') >= $today)->values();

            $featuredAgendas = $upcoming->count() >= 3
                ? $upcoming->take(6)
                : ($publicEvents->count() <= 6
                    ? $publicEvents
                    : $publicEvents->sortByDesc('tanggal')->take(6)->sortBy('tanggal')->values());

            $landingEvents = $featuredAgendas->values()->map(function ($agenda, $index) use ($eventImages) {
                $img = $eventImages[$index % count($eventImages)];

                return [
                    'id' => $agenda->id,
                    'date' => $agenda->tanggal->format('Y-m-d'),
                    'name' => $agenda->nama,
                    'loc' => $agenda->lokasi ?: 'Kabupaten Badung',
                    'time' => $agenda->jam ?: '',
                    'img' => asset($img),
                    'forms' => $agenda->eventForms->map(fn ($form) => [
                        'id' => $form->id,
                        'title' => $form->title,
                        'url' => route('event-forms.show', $form),
                    ])->values()->all(),
                ];
            })->all();
        } else {
            $landingEvents = $withImg($c['event'] ?? []);
        }

        $data = [
            'subsektor' => $c['subsektor'],
            'umkm' => $umkmQuery->orderBy('nama_brand')->get()
                ->map->toLanding()->values()->all(),
            'komunitas' => $withImg($c['komunitas']),
            'program' => $withImg($c['program']),
            'event' => $landingEvents,
            // Kalender agenda internal hanya dikirim jika user sudah login sebagai sekretaris/tim/admin
            'kalender' => $canSeeCalendar ? $allAgendas->map(fn ($agenda) => $agenda->toLanding() + [
                'forms' => $agenda->eventForms->map(fn ($form) => [
                    'id' => $form->id,
                    'title' => $form->title,
                    'url' => route('event-forms.show', $form),
                ])->values()->all(),
            ])->values()->all() : [],
            'canSeeCalendar' => $canSeeCalendar,
            'struktur' => $withImg($c['struktur']),
        ];

        return view('landing', compact('data'));
    }
}
