<?php

namespace Database\Seeders;

use App\Models\UmkmFormField;
use Illuminate\Database\Seeder;

class UmkmFormFieldSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            // Langkah 1: Identitas Usaha
            [
                'label' => 'Nama pelaku usaha',
                'name' => 'nama_pelaku',
                'field_type' => 'text',
                'options' => null,
                'is_required' => true,
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'label' => 'Nama brand',
                'name' => 'nama_brand',
                'field_type' => 'text',
                'options' => null,
                'is_required' => true,
                'sort_order' => 20,
                'is_active' => true,
            ],
            [
                'label' => 'Kecamatan',
                'name' => 'kecamatan',
                'field_type' => 'select',
                'options' => ['Kuta', 'Kuta Selatan', 'Kuta Utara', 'Mengwi', 'Abiansemal', 'Petang'],
                'is_required' => true,
                'sort_order' => 30,
                'is_active' => true,
            ],
            [
                'label' => 'Subsektor ekraf',
                'name' => 'kategori',
                'field_type' => 'select',
                'options' => [
                    'Kuliner', 'Kriya', 'Fesyen', 'Aplikasi', 'Pengembangan Permainan', 
                    'Arsitektur', 'Desain Interior', 'Desain Komunikasi Visual', 'Desain Produk', 
                    'Seni Rupa', 'Seni Pertunjukan', 'Musik', 'Fotografi', 'Videografi', 
                    'Televisi dan Radio', 'Penerbitan', 'Periklanan'
                ],
                'is_required' => false,
                'sort_order' => 40,
                'is_active' => true,
            ],
            [
                'label' => 'No. WA aktif',
                'name' => 'no_wa',
                'field_type' => 'text',
                'options' => null,
                'is_required' => true,
                'sort_order' => 50,
                'is_active' => true,
            ],
            [
                'label' => 'Jam operasional usaha',
                'name' => 'jam_buka',
                'field_type' => 'text',
                'options' => null,
                'is_required' => false,
                'sort_order' => 60,
                'is_active' => true,
            ],
            [
                'label' => 'Alamat usaha',
                'name' => 'alamat',
                'field_type' => 'textarea',
                'options' => null,
                'is_required' => true,
                'sort_order' => 70,
                'is_active' => true,
            ],
            [
                'label' => 'Media sosial yang dimiliki',
                'name' => 'media_sosial',
                'field_type' => 'text',
                'options' => null,
                'is_required' => false,
                'sort_order' => 80,
                'is_active' => true,
            ],

            // Langkah 2: Produk & Cerita
            [
                'label' => 'Produk yang diajukan',
                'name' => 'produk',
                'field_type' => 'textarea',
                'options' => null,
                'is_required' => true,
                'sort_order' => 90,
                'is_active' => true,
            ],
            [
                'label' => 'Cerita usaha & keunikan produk',
                'name' => 'cerita_usaha',
                'field_type' => 'textarea',
                'options' => null,
                'is_required' => false,
                'sort_order' => 100,
                'is_active' => true,
            ],

            // Langkah 3: Foto & Dokumen
            [
                'label' => 'Foto KTP pelaku usaha',
                'name' => 'foto_ktp',
                'field_type' => 'file',
                'options' => null,
                'is_required' => true,
                'sort_order' => 110,
                'is_active' => true,
            ],
            [
                'label' => 'Foto NIB (Nomor Induk Berusaha)',
                'name' => 'foto_nib',
                'field_type' => 'file',
                'options' => null,
                'is_required' => false,
                'sort_order' => 120,
                'is_active' => true,
            ],
            [
                'label' => 'Galeri Foto Produk (Maks. 5 foto)',
                'name' => 'foto_produk',
                'field_type' => 'file',
                'options' => null,
                'is_required' => true,
                'sort_order' => 130,
                'is_active' => true,
            ],

            // Langkah 4: Legalitas & Kesiapan
            [
                'label' => 'Legalitas usaha yang dimiliki (HKI, Halal, HACCP, dll)',
                'name' => 'legalitas',
                'field_type' => 'text',
                'options' => ['HKI / Merek', 'Halal', 'NIB', 'P-IRT', 'BPOM', 'HACCP', 'SNI', 'Lainnya'],
                'is_required' => false,
                'sort_order' => 140,
                'is_active' => true,
            ],
            [
                'label' => 'Kesiapan stand & komitmen',
                'name' => 'kesiapan',
                'field_type' => 'textarea',
                'options' => [
                    'Siap menjaga kebersihan area pameran / stand',
                    'Siap hadir tepat waktu sesuai jadwal kurasi / pameran',
                    'Memiliki sarana pembayaran digital (QRIS/Transfer)'
                ],
                'is_required' => false,
                'sort_order' => 150,
                'is_active' => true,
            ],
        ];

        foreach ($fields as $fieldData) {
            UmkmFormField::updateOrCreate(
                [
                    'form_type' => 'umkm',
                    'name' => $fieldData['name'],
                ],
                $fieldData
            );
        }
    }
}
