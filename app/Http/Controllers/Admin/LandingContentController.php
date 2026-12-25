<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LandingItemRequest;
use App\Http\Requests\LandingSectionRequest;
use App\Models\LandingItem;
use App\Models\LandingSection;
use App\Support\LandingContentDefaults;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LandingContentController extends Controller
{
    public function index()
    {
        $sections = LandingSection::withCount('items')->orderBy('sort_order')->get();

        return view('admin.landing.index', compact('sections'));
    }

    public function editVisiMisi(Request $request)
    {
        abort_unless($request->user()->canEdit(), 403);

        $section = LandingSection::where('key', 'visi-misi')->first();
        $defaults = LandingContentDefaults::all()['visi-misi'];
        $items = $section?->items()->where('is_visible', true)->get();

        return view('admin.landing.visi-misi', [
            'visi' => $items[0]->description ?? $defaults['items'][0]['description'],
            'misi' => $items[1]->description ?? $defaults['items'][1]['description'],
            'visible' => $section?->is_visible ?? true,
        ]);
    }

    public function updateVisiMisi(Request $request)
    {
        abort_unless($request->user()->canEdit(), 403);
        $data = $request->validate([
            'visi' => ['required', 'string', 'max:10000'],
            'misi' => ['required', 'string', 'max:10000'],
        ]);

        DB::transaction(function () use ($data) {
            $defaults = LandingContentDefaults::all()['visi-misi'];
            $section = LandingSection::firstOrCreate(['key' => 'visi-misi'], [
                'title' => $defaults['title'],
                'subtitle' => $defaults['subtitle'],
                'sort_order' => 2,
            ]);

            // Halaman profil menggunakan dua item pertama yang terlihat, sesuai urutan CMS.
            $items = $section->items()->where('is_visible', true)->lockForUpdate()->get();
            foreach (['visi', 'misi'] as $index => $field) {
                $item = $items[$index] ?? $section->items()->make([
                    'title' => $defaults['items'][$index]['title'],
                    'sort_order' => $index === 0 ? 0 : ($items[0]->sort_order ?? 0) + 1,
                ]);
                $item->description = $data[$field];
                $item->save();
            }
        });

        return redirect()->route('admin.visi-misi.edit')->with('ok', 'Visi dan misi berhasil disimpan.');
    }

    public function editSection(LandingSection $landingSection)
    {
        return view('admin.landing.edit-section', compact('landingSection'));
    }

    public function updateSection(LandingSectionRequest $request, LandingSection $landingSection)
    {
        $landingSection->update($request->validated() + ['is_visible' => $request->boolean('is_visible')]);

        return redirect()->route('admin.landing.index')->with('ok', 'Section landing berhasil diperbarui.');
    }

    public function items(LandingSection $landingSection)
    {
        $items = $landingSection->items()->get();

        return view('admin.landing.items', compact('landingSection', 'items'));
    }

    public function createItem(LandingSection $landingSection)
    {
        return view('admin.landing.edit-item', ['landingSection' => $landingSection, 'item' => new LandingItem(['is_visible' => true])]);
    }

    public function storeItem(LandingItemRequest $request, LandingSection $landingSection)
    {
        $item = $landingSection->items()->create($this->itemData($request));
        $this->storeImage($request, $item);

        return redirect()->route('admin.landing.items', $landingSection)->with('ok', 'Konten berhasil ditambahkan.');
    }

    public function editItem(LandingSection $landingSection, LandingItem $landingItem)
    {
        abort_unless($landingItem->landing_section_id === $landingSection->id, 404);

        return view('admin.landing.edit-item', ['landingSection' => $landingSection, 'item' => $landingItem]);
    }

    public function updateItem(LandingItemRequest $request, LandingSection $landingSection, LandingItem $landingItem)
    {
        abort_unless($landingItem->landing_section_id === $landingSection->id, 404);
        $landingItem->update($this->itemData($request));
        $this->storeImage($request, $landingItem);

        return redirect()->route('admin.landing.items', $landingSection)->with('ok', 'Konten berhasil diperbarui.');
    }

    public function destroyItem(LandingSection $landingSection, LandingItem $landingItem)
    {
        abort_unless($landingItem->landing_section_id === $landingSection->id, 404);
        $this->deleteImage($landingItem);
        $landingItem->delete();

        return back()->with('ok', 'Konten berhasil dihapus.');
    }

    private function itemData(LandingItemRequest $request): array
    {
        $data = $request->safe()->only(['title', 'subtitle', 'description', 'link_url', 'sort_order']);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['metadata'] = array_filter(['tone' => $request->input('tone'), 'alt' => $request->input('alt')]);

        return $data;
    }

    private function storeImage(LandingItemRequest $request, LandingItem $item): void
    {
        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            $this->deleteImage($item);
            $item->update(['image' => null]);
        }

        if (! $request->hasFile('image')) {
            return;
        }

        $this->deleteImage($item);
        $item->update(['image' => $request->file('image')->store('landing', 'public')]);
    }

    private function deleteImage(LandingItem $item): void
    {
        if ($item->image && ! str_starts_with($item->image, 'assets/')) {
            Storage::disk('public')->delete($item->image);
        }
    }
}
