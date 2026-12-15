<?php

namespace Database\Seeders;

use App\Models\LandingItem;
use App\Models\LandingSection;
use App\Support\LandingContentDefaults;
use Illuminate\Database\Seeder;

class LandingContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LandingContentDefaults::all() as $key => $default) {
            $section = LandingSection::where('key', $key)->first();

            // Seeder aman dijalankan ulang: jangan menimpa konten atau item yang sudah diedit admin.
            if ($section) {
                continue;
            }

            $section = LandingSection::create([
                'key' => $key,
                'title' => $default['title'],
                'accent_title' => $default['accent_title'] ?? null,
                'subtitle' => $default['subtitle'] ?? null,
                'content' => $default['content'] ?? null,
                'sort_order' => array_search($key, array_keys(LandingContentDefaults::all()), true),
                'is_visible' => true,
            ]);

            foreach ($default['items'] ?? [] as $order => $item) {
                LandingItem::create([
                    'landing_section_id' => $section->id,
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'] ?? null,
                    'description' => $item['description'] ?? null,
                    'image' => $item['image'] ?? null,
                    'link_url' => $item['link_url'] ?? null,
                    'metadata' => $item['metadata'] ?? null,
                    'sort_order' => $order,
                ]);
            }
        }
    }
}
