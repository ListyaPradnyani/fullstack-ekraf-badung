<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\EventForm;
use App\Models\FormSubmission;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventParticipationDummySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'umkm.dummy@badung.go.id'],
            [
                'name' => 'Pelaku UMKM Dummy',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]
        );

        // 1. Buat Agenda & EventForm
        $agendaMangucita = Agenda::firstOrCreate(
            ['nama' => 'Mangucita 2026'],
            [
                'tanggal' => now()->subMonths(2)->toDateString(),
                'jam' => '09:00',
                'lokasi' => 'Puspem Badung',
                'jenis' => 'kegiatan',
                'deskripsi' => 'Event pameran ekonomi kreatif Mangucita.',
            ]
        );

        $formMangucita = EventForm::firstOrCreate(
            ['agenda_id' => $agendaMangucita->id],
            [
                'title' => 'Pendaftaran Mangucita 2026',
                'description' => 'Formulir pendaftaran tenant UMKM Mangucita 2026.',
                'status' => 'published',
                'published_at' => now()->subMonths(3),
            ]
        );

        $agendaExpo2024 = Agenda::firstOrCreate(
            ['nama' => 'Badung Creative Expo 2024'],
            [
                'tanggal' => now()->subMonths(18)->toDateString(),
                'jam' => '10:00',
                'lokasi' => 'Kuta, Badung',
                'jenis' => 'kegiatan',
                'deskripsi' => 'Pameran kreatif tahunan Kabupaten Badung 2024.',
            ]
        );

        $formExpo2024 = EventForm::firstOrCreate(
            ['agenda_id' => $agendaExpo2024->id],
            [
                'title' => 'Pendaftaran Badung Creative Expo 2024',
                'description' => 'Formulir pendaftaran Badung Creative Expo 2024.',
                'status' => 'published',
                'published_at' => now()->subMonths(19),
            ]
        );

        $agendaBaru = Agenda::firstOrCreate(
            ['nama' => 'Festival Kuliner Badung 2026'],
            [
                'tanggal' => now()->addMonth()->toDateString(),
                'jam' => '08:00',
                'lokasi' => 'Lapangan Mangupraja Mandala',
                'jenis' => 'kegiatan',
                'deskripsi' => 'Festival kuliner dan UMKM Badung.',
            ]
        );

        EventForm::firstOrCreate(
            ['agenda_id' => $agendaBaru->id],
            [
                'title' => 'Pendaftaran Festival Kuliner Badung 2026',
                'description' => 'Formulir pendaftaran Festival Kuliner Badung 2026.',
                'status' => 'published',
                'published_at' => now(),
            ]
        );

        // 2. Buat 3 Brand UMKM Dummy
        $umkmMangucita = Umkm::firstOrCreate(
            ['nama_brand' => 'Kopi Badung Nusantara'],
            [
                'user_id' => $user->id,
                'nama_pelaku' => 'Made Wirawan',
                'kecamatan' => 'Mengwi',
                'no_wa' => '081234567801',
                'kategori' => 'Kuliner',
                'status' => 'approved',
                'submitted_at' => now()->subMonths(4),
            ]
        );

        $umkmExpoLama = Umkm::firstOrCreate(
            ['nama_brand' => 'Tenun Bali Indah'],
            [
                'user_id' => $user->id,
                'nama_pelaku' => 'Ni Luh Sari',
                'kecamatan' => 'Abiansemal',
                'no_wa' => '081234567802',
                'kategori' => 'Kriya',
                'status' => 'approved',
                'submitted_at' => now()->subMonths(20),
            ]
        );

        Umkm::firstOrCreate(
            ['nama_brand' => 'Kerajinan Bambu Mengwi'],
            [
                'user_id' => $user->id,
                'nama_pelaku' => 'Ketut Budi',
                'kecamatan' => 'Mengwi',
                'no_wa' => '081234567803',
                'kategori' => 'Kriya',
                'status' => 'approved',
                'submitted_at' => now()->subDays(10),
            ]
        );

        // 3. Buat Riwayat Keikutsertaan Event
        FormSubmission::firstOrCreate(
            [
                'event_form_id' => $formMangucita->id,
                'umkm_id' => $umkmMangucita->id,
            ],
            [
                'agenda_id' => $agendaMangucita->id,
                'user_id' => $user->id,
                'submitted_at' => now()->subMonths(2), // < 1 tahun (terkena validasi cooldown)
            ]
        );

        FormSubmission::firstOrCreate(
            [
                'event_form_id' => $formExpo2024->id,
                'umkm_id' => $umkmExpoLama->id,
            ],
            [
                'agenda_id' => $agendaExpo2024->id,
                'user_id' => $user->id,
                'submitted_at' => now()->subMonths(18), // > 1 tahun (boleh daftar event baru)
            ]
        );
    }
}
