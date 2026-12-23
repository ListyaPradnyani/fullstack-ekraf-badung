<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\UmkmFormField;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $komunitasList = config('ekraf.komunitas', []);

        foreach ($komunitasList as $k) {
            $name = $k['name'] ?? ($k['title'] ?? 'Komunitas Ekraf');
            $slug = $k['slug'] ?? Str::slug($name);
            $desc = $k['ringkasan'] ?? ($k['desc'] ?? ($k['description'] ?? ''));
            $about = $k['about'] ?? ($k['long_desc'] ?? $desc);
            $focus = $k['fokus'] ?? ($k['focus'] ?? ($k['points'] ?? []));

            $community = Community::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $desc,
                    'about' => $about,
                    'focus_points' => is_array($focus) ? $focus : [],
                    'status' => 'published',
                ]
            );

            $defaults = [
                ['name' => 'nama_komunitas', 'label' => 'Nama Komunitas', 'field_type' => 'text', 'sort_order' => 1, 'is_required' => true],
                ['name' => 'nama_pengurus', 'label' => 'Nama Pengurus / PIC', 'field_type' => 'text', 'sort_order' => 2, 'is_required' => true],
                ['name' => 'no_wa', 'label' => 'Nomor WhatsApp', 'field_type' => 'text', 'sort_order' => 3, 'is_required' => true],
                ['name' => 'email', 'label' => 'Email', 'field_type' => 'text', 'sort_order' => 4, 'is_required' => false],
                ['name' => 'instagram', 'label' => 'Akun Instagram', 'field_type' => 'text', 'sort_order' => 5, 'is_required' => false],
                ['name' => 'deskripsi', 'label' => 'Deskripsi / Kegiatan Komunitas', 'field_type' => 'textarea', 'sort_order' => 6, 'is_required' => false],
            ];

            foreach ($defaults as $index => $d) {
                $uniqueName = $d['name'] . '_' . $community->id;
                $existing = UmkmFormField::where('form_type', 'komunitas')
                    ->where('community_id', $community->id)
                    ->where('sort_order', $index + 1)
                    ->first();

                if ($existing) {
                    $existing->update(array_merge($d, ['name' => $uniqueName, 'is_active' => true]));
                } else {
                    UmkmFormField::create(array_merge($d, [
                        'form_type' => 'komunitas',
                        'community_id' => $community->id,
                        'name' => $uniqueName,
                        'is_active' => true,
                    ]));
                }
            }
        }
    }
}
