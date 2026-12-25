<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Article;
use App\Models\LandingSection;
use App\Models\Umkm;
use App\Support\LandingContentDefaults;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LandingController extends Controller
{
    public function index()
    {
        $data = $this->buildLandingData();

        $latestArticles = Schema::hasTable('articles')
            ? Article::published()->lifo()->take(3)->get()
            : collect();

        $featuredEvents = $this->featuredEvents(4);

        return view('pages.home', compact('data', 'latestArticles', 'featuredEvents'));
    }

    public function profil()
    {
        $data = $this->buildLandingData();
        return view('pages.profil', compact('data'));
    }

    public function program()
    {
        $data = $this->buildLandingData();
        return view('pages.program', compact('data'));
    }

    public function goEkraf()
    {
        $data = $this->buildLandingData();
        return view('pages.go-ekraf', compact('data'));
    }

    public function nakBadungCreativeTalks()
    {
        $data = $this->buildLandingData();
        return view('pages.nak-badung-creative-talks', compact('data'));
    }

    public function pelakuEkraf()
    {
        $data = $this->buildLandingData();
        return view('pages.pelaku-ekraf', compact('data'));
    }

    public function komunitasEkraf()
    {
        $data = $this->buildLandingData();
        return view('pages.komunitas-ekraf', compact('data'));
    }

    private function buildLandingData(): array
    {
        $c = config('ekraf');
        $defaults = LandingContentDefaults::all();
        $sections = Schema::hasTable('landing_sections')
            ? LandingSection::with(['items' => fn ($query) => $query->where('is_visible', true)])
                ->orderBy('sort_order')->get()->keyBy('key')
            : collect();
        $content = fn (string $key) => $sections->get($key) ?: $defaults[$key] ?? [];
        $visible = fn (string $key) => $sections->has($key) ? (bool) $sections->get($key)->is_visible : true;
        $items = fn (string $key) => $sections->has($key)
            ? $sections->get($key)->items->map(fn ($item) => [
                'name' => $item->title,
                'role' => $item->subtitle,
                'desc' => $item->description,
                'img' => $this->imageUrl($item->image),
                'tone' => $item->metadata['tone'] ?? '',
                'alt' => $item->metadata['alt'] ?? $item->title,
                'link' => $item->link_url,
            ])->values()->all()
            : array_map(fn ($item) => [
                'name' => $item['title'],
                'role' => $item['subtitle'] ?? null,
                'desc' => $item['description'] ?? null,
                'img' => $this->imageUrl($item['image'] ?? null),
                'tone' => $item['metadata']['tone'] ?? '',
                'alt' => $item['metadata']['alt'] ?? ($item['title'] ?? ''),
                'link' => $item['link_url'] ?? null,
            ], $defaults[$key]['items'] ?? []);
        $withImg = fn (array $rows) => array_map(fn ($r) => [...$r, 'img' => $this->imageUrl($r['img'] ?? null)], $rows);

        $umkmQuery = Umkm::with('files')->approved();

        $canSeeCalendar = Auth::check() && Auth::user()->canManageAgenda();
        $allAgendas = Agenda::with(['eventForms' => fn ($q) => $q->where('status', 'published')->with(['submissions' => fn ($subQuery) => $subQuery->approved()->with(['umkm.files'])])->orderBy('title')])
            ->where(function ($query) {
                $query->where('jenis', '!=', 'kegiatan')->orWhere('status', 'published');
            })
            ->orderBy('tanggal')->orderBy('jam')->get();

        // Pilihan gambar representatif untuk kartu kegiatan publik di landing page
        $eventImages = [
            'assets/images/event/event-1.jpg',
            'assets/images/event/event-2.jpg',
            'assets/images/event/event-3.jpg',
        ];
        $publicEvents = $allAgendas->where('jenis', 'kegiatan')->filter(fn ($agenda) => $agenda->isPublished())->values();
        if ($publicEvents->isNotEmpty()) {
            $today = now()->toDateString();
            $upcoming = $publicEvents->filter(fn ($a) => $a->tanggal->format('Y-m-d') >= $today)->values();
            $featuredAgendas = $upcoming->count() >= 3 ? $upcoming->take(6) : ($publicEvents->count() <= 6 ? $publicEvents : $publicEvents->sortByDesc('tanggal')->take(6)->sortBy('tanggal')->values());
            $landingEvents = $featuredAgendas->values()->map(function ($agenda, $index) use ($eventImages) {
                return [
                    'id' => $agenda->id,
                    'date' => $agenda->tanggal->format('Y-m-d'),
                    'name' => $agenda->nama,
                    'kategori' => $agenda->kategori ?: null,
                    'description' => $agenda->deskripsi ?: null,
                    'loc' => $agenda->lokasi ?: 'Kabupaten Badung',
                    'time' => $agenda->jam ?: '',
                    'img' => $agenda->imageUrl() ?: $this->imageUrl($eventImages[$index % count($eventImages)]),
                    'forms' => $agenda->eventForms->map(fn ($form) => [
                        'id' => $form->id,
                        'title' => $form->title,
                        'url' => route('event-forms.show', $form),
                        'participants' => $form->submissions->map(fn ($submission) => [
                            'name' => $submission->umkm?->nama_brand,
                            'category' => $submission->umkm?->kategori,
                            'location' => $submission->umkm?->kecamatan,
                            'image' => $submission->umkm?->filesOf('produk')->map->imageUrl()->filter()->first(),
                        ])->filter(fn ($participant) => filled($participant['name']))->values()->all(),
                    ])->values()->all(),
                ];
            })->all();
        } else {
            $landingEvents = $withImg($c['event'] ?? []);
        }

        $hero = $content('hero');
        $heroTitle = $sections->has('hero') ? $hero->title : ($hero['title'] ?? '');
        $heroAccent = $sections->has('hero') ? ($hero->accent_title ?: null) : ($hero['accent_title'] ?? null);
        $about = $content('about');
        $vision = $content('visi-misi');
        $community = $content('komunitas');
        $program = $content('program');
        $data = [
            'subsektor' => $c['subsektor'],
            'umkm' => $umkmQuery->orderBy('nama_brand')->get()->map->toLanding()->values()->all(),
            'komunitas' => $visible('komunitas') ? $items('komunitas') : [],
            'program' => $visible('program') ? $items('program') : [],
            'struktur' => $visible('struktur') ? $items('struktur') : [],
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
            'cmsVisibility' => [
                'hero' => $visible('hero'), 'about' => $visible('about'), 'visiMisi' => $visible('visi-misi'),
                'struktur' => $visible('struktur'), 'komunitas' => $visible('komunitas'), 'program' => $visible('program'),
            ],
            'cms' => [
                'hero' => ['title' => $heroTitle, 'accentTitle' => $heroAccent, 'subtitle' => $hero['subtitle'] ?? '', 'content' => $hero['content'] ?? '', 'items' => $items('hero')],
                'about' => ['title' => $about['title'] ?? '', 'subtitle' => $about['subtitle'] ?? '', 'content' => $about['content'] ?? '', 'items' => $items('about')],
                'visiMisi' => ['title' => $vision['title'] ?? '', 'subtitle' => $vision['subtitle'] ?? '', 'items' => $items('visi-misi')],
                'komunitas' => ['title' => $community['title'] ?? '', 'subtitle' => $community['subtitle'] ?? ''],
                'program' => ['title' => $program['title'] ?? '', 'subtitle' => $program['subtitle'] ?? ''],
                'struktur' => ['title' => $content('struktur')['title'] ?? '', 'subtitle' => $content('struktur')['subtitle'] ?? ''],
            ],
        ];

        return $data;
    }

    private function featuredEvents(int $limit = 4)
    {
        $events = Agenda::where('jenis', 'kegiatan')
            ->where('status', 'published')
            ->with(['publishedForms' => fn ($query) => $query->withCount([
                'submissions as approved_count' => fn ($subQuery) => $subQuery->approved(),
            ])])
            ->get();

        $today = now()->toDateString();

        $phase = fn (Agenda $agenda) => $agenda->tanggal->toDateString() <= $today && ($agenda->end_date ?? $agenda->tanggal)->toDateString() >= $today
            ? 0
            : ($agenda->tanggal->toDateString() >= $today ? 1 : 2);

        return $events->sortBy([
            [fn (Agenda $agenda) => $agenda->publishedForms->isNotEmpty() ? 0 : 1, 'asc'],
            [$phase, 'asc'],
            [fn (Agenda $agenda) => $phase($agenda) === 2 ? -$agenda->tanggal->timestamp : $agenda->tanggal->timestamp, 'asc'],
        ])->take($limit)->values();
    }

    private function imageUrl(?string $path): ?string
    {
        if (! $path || str_contains($path, '..')) return null;
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return preg_replace('~^http://~i', 'https://', $path);
        }
        if (str_starts_with($path, 'assets/')) {
            return is_file(public_path($path)) ? asset($path) : null;
        }
        $path = ltrim($path, '/');
        return is_file(storage_path('app/public/'.$path)) ? asset('storage/'.$path) : null;
    }
}
