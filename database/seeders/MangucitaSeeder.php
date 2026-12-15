<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\EventForm;
use App\Models\FormAnswer;
use App\Models\FormSubmission;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

class MangucitaSeeder extends Seeder
{
    public function run(): void
    {
        $agenda = Agenda::firstOrCreate(
            ['nama' => 'Mangucita'],
            [
                'tanggal' => '2026-12-20',
                'jenis' => 'kegiatan',
                'kategori' => 'Festival UMKM',
                'status' => 'published',
                'jam' => '10.00 WITA',
                'lokasi' => 'Kabupaten Badung',
                'peserta' => 'Pelaku UMKM ekonomi kreatif Kabupaten Badung',
                'deskripsi' => 'Kegiatan Mangucita sebagai ruang temu, promosi, dan kolaborasi pelaku UMKM ekonomi kreatif Badung.',
            ],
        );

        if ($agenda->jenis !== 'kegiatan' || ! $agenda->kategori || ! $agenda->status) {
            $agenda->update(['jenis' => 'kegiatan', 'kategori' => $agenda->kategori ?: 'Festival UMKM', 'status' => $agenda->status ?: 'published']);
        }

        $form = EventForm::firstOrCreate(
            ['agenda_id' => $agenda->id, 'title' => 'Pendaftaran UMKM Mangucita'],
            [
                'description' => 'Daftarkan UMKM untuk bergabung dalam kegiatan Mangucita. Pilih UMKM yang akan ditampilkan pada daftar peserta kegiatan.',
                'status' => 'published',
                'published_at' => now(),
                'created_by' => User::where('role', 'admin')->value('id'),
            ],
        );

        $fields = [
            [
                'label' => 'Kategori subsektor ekonomi kreatif',
                'field_key' => 'kategori_subsektor',
                'type' => 'select',
                'options' => ['Kuliner', 'Fashion', 'Kriya', 'Fotografi', 'Pengembang Permainan', 'Lainnya'],
                'help_text' => 'Pilih subsektor utama UMKM yang didaftarkan.',
                'is_required' => true,
                'sort_order' => 0,
            ],
            [
                'label' => 'Produk yang dibawa ke Mangucita',
                'field_key' => 'produk_mangucita',
                'type' => 'textarea',
                'options' => null,
                'help_text' => 'Tuliskan produk atau layanan yang akan ditampilkan.',
                'is_required' => true,
                'sort_order' => 1,
            ],
            [
                'label' => 'Kesiapan mengikuti kegiatan',
                'field_key' => 'kesiapan_kegiatan',
                'type' => 'checkbox',
                'options' => ['Siap membawa produk', 'Siap mengikuti kurasi', 'Siap berkolaborasi'],
                'help_text' => 'Pilih kesiapan yang sesuai.',
                'is_required' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($fields as $field) {
            $form->fields()->firstOrCreate(
                ['field_key' => $field['field_key']],
                $field,
            );
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'mangucita.demo@ekrafbadung.test'],
            [
                'name' => 'Peserta Demo Mangucita',
                'password' => 'password123',
                'role' => 'user',
            ],
        );

        $participants = [
            [
                'nama_brand' => 'Kopi Pelangi Badung',
                'kategori' => 'Kuliner',
                'kecamatan' => 'Mengwi',
                'produk' => "Kopi susu gula aren\nBiji kopi Kintamani\nCold brew botol",
                'cerita_usaha' => 'Kedai kopi lokal dengan produk olahan kopi dan minuman khas Badung.',
                'alamat' => 'Jl. Raya Mengwi No. 12, Mengwi, Badung',
                'no_wa' => '6281234560001',
                'img' => 'kopi',
            ],
            [
                'nama_brand' => 'Tenun Sari Dewi',
                'kategori' => 'Fashion',
                'kecamatan' => 'Abiansemal',
                'produk' => "Kain endek\nSelendang\nOuter dan kemeja endek",
                'cerita_usaha' => 'Produk tenun endek dengan sentuhan motif tradisional dan modern.',
                'alamat' => 'Jl. Mekar Sari No. 7, Abiansemal, Badung',
                'no_wa' => '6281234560002',
                'img' => 'tenun',
            ],
            [
                'nama_brand' => 'Ukir Kayu Wirasana',
                'kategori' => 'Kriya',
                'kecamatan' => 'Petang',
                'produk' => "Panel ukir\nTopeng kayu\nDekorasi dinding",
                'cerita_usaha' => 'Sanggar ukir kayu yang menghadirkan karya kriya khas Bali.',
                'alamat' => 'Banjar Petang Kaja, Petang, Badung',
                'no_wa' => '6281234560003',
                'img' => 'ukir',
            ],
            [
                'nama_brand' => 'Jajan Bali Ayu',
                'kategori' => 'Kuliner',
                'kecamatan' => 'Kuta Utara',
                'produk' => "Laklak\nKlepon dan dadar gulung\nPaket hampers",
                'cerita_usaha' => 'Jajanan pasar Bali segar untuk oleh-oleh dan kebutuhan acara.',
                'alamat' => 'Jl. Gunung Sari No. 21, Kuta Utara, Badung',
                'no_wa' => '6281234560005',
                'img' => 'jajan',
            ],
        ];

        foreach ($participants as $participant) {
            $umkm = Umkm::firstOrCreate(
                ['nama_brand' => $participant['nama_brand']],
                [
                    'nama_pelaku' => $participant['nama_brand'],
                    'kategori' => $participant['kategori'],
                    'kecamatan' => $participant['kecamatan'],
                    'no_wa' => $participant['no_wa'],
                    'alamat' => $participant['alamat'],
                    'media_sosial' => 'Instagram: @'.strtolower(str_replace(' ', '', $participant['nama_brand'])),
                    'cerita_usaha' => $participant['cerita_usaha'],
                    'produk' => $participant['produk'],
                    'kesiapan' => ['Siap membawa produk', 'Siap mengikuti kurasi'],
                    'setuju_data' => true,
                    'tampilkan_kontak' => true,
                    'status' => 'approved',
                    'submitted_at' => now(),
                    'user_id' => $demoUser->id,
                ],
            );

            $submission = FormSubmission::firstOrCreate(
                ['event_form_id' => $form->id, 'umkm_id' => $umkm->id],
                [
                    'agenda_id' => $agenda->id,
                    'user_id' => $demoUser->id,
                    'submitted_at' => now(),
                ],
            );

            $answers = [
                'kategori_subsektor' => [$participant['kategori']],
                'produk_mangucita' => [$participant['produk']],
                'kesiapan_kegiatan' => ['Siap membawa produk', 'Siap mengikuti kurasi'],
            ];

            foreach ($form->fields as $field) {
                FormAnswer::firstOrCreate(
                    ['form_submission_id' => $submission->id, 'form_field_id' => $field->id],
                    ['value' => $answers[$field->field_key] ?? []],
                );
            }
        }
    }
}
