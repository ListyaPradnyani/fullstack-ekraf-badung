<?php

namespace Database\Seeders;

use App\Models\UmkmFormField;
use Illuminate\Database\Seeder;

class CommunityFormFieldSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'nama_komunitas', 'label' => 'Nama Komunitas', 'field_type' => 'text', 'sort_order' => 1, 'is_required' => true],
            ['name' => 'nama_pengurus', 'label' => 'Nama Pengurus / PIC', 'field_type' => 'text', 'sort_order' => 2, 'is_required' => true],
            ['name' => 'no_wa_komunitas', 'label' => 'Nomor WhatsApp', 'field_type' => 'text', 'sort_order' => 3, 'is_required' => true],
            ['name' => 'email_komunitas', 'label' => 'Email', 'field_type' => 'text', 'sort_order' => 4, 'is_required' => false],
            ['name' => 'instagram_komunitas', 'label' => 'Akun Instagram', 'field_type' => 'text', 'sort_order' => 5, 'is_required' => false],
            ['name' => 'deskripsi_komunitas', 'label' => 'Deskripsi / Kegiatan Komunitas', 'field_type' => 'textarea', 'sort_order' => 6, 'is_required' => false],
        ];

        foreach ($defaults as $d) {
            $existing = UmkmFormField::where('form_type', 'komunitas')->where('name', $d['name'])->first();
            if ($existing) {
                $existing->update(array_merge($d, ['is_active' => true]));
            } else {
                UmkmFormField::create(array_merge($d, ['form_type' => 'komunitas', 'is_active' => true]));
            }
        }
    }
}
