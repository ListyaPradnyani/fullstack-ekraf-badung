<?php

namespace App\Support;

class LandingContentDefaults
{
    public static function all(): array
    {
        return [
            'hero' => [
                'title' => 'Kreatif dari Badung,',
                'accent_title' => 'buat semua orang.',
                'subtitle' => 'Halo, Badung!',
                'content' => 'Wadah kolaborasi strategis antara pemerintah daerah, pelaku usaha, akademisi, dan komunitas dalam memajukan potensi ekonomi kreatif yang berdaya saing global berbasis kearifan budaya lokal.',
                'items' => [
                    ['title' => 'Kreativitas berakar dari budaya Bali', 'image' => 'assets/images/hero/hero-1.jpg', 'metadata' => ['tone' => '', 'alt' => 'Candi bentar di waktu senja']],
                    ['title' => 'Alam Badung, sumber inspirasi', 'image' => 'assets/images/hero/hero-2.jpg', 'metadata' => ['tone' => 'sun', 'alt' => 'Sawah terasering Badung']],
                    ['title' => 'Tradisi yang terus hidup', 'image' => 'assets/images/hero/hero-3.jpg', 'metadata' => ['tone' => 'sky', 'alt' => 'Penjor Bali menjulang']],
                    ['title' => 'Komunitas yang saling dukung', 'image' => 'assets/images/hero/hero-4.jpg', 'metadata' => ['tone' => 'sun', 'alt' => 'Pelaku kreatif berkumpul bersama']],
                ],
            ],
            'about' => [
                'title' => 'Profil Komite Ekonomi Kreatif Kabupaten Badung',
                'subtitle' => 'Komite Ekonomi Kreatif Kabupaten Badung dibentuk sebagai wadah kemitraan strategis antara Pemerintah Daerah dan unsur pentahelix (akademisi, bisnis, komunitas, pemerintah, dan media) dalam mengakselerasi ekosistem ekonomi kreatif daerah.',
                'content' => 'Melalui koordinasi lintas pemangku kepentingan, Komite berperan aktif dalam merumuskan rekomendasi kebijakan, mendampingi standardisasi usaha, memfasilitasi pelindungan hak kekayaan intelektual (HKI), serta memperluas akses pasar produk kreatif unggulan Badung ke tingkat nasional maupun internasional.',
                'items' => [
                    ['title' => 'Motif kain tradisional Bali', 'image' => 'assets/images/hero/about-1.jpg', 'metadata' => ['alt' => 'Motif kain tradisional Bali']],
                    ['title' => 'Gamelan gong Bali', 'image' => 'assets/images/hero/about-2.jpg', 'metadata' => ['alt' => 'Gamelan gong Bali']],
                ],
            ],
            'visi-misi' => [
                'title' => 'Visi & Misi Strategis',
                'subtitle' => 'Arah haluan pembangunan dan penguatan ekosistem ekonomi kreatif Kabupaten Badung.',
                'content' => '',
                'items' => [
                    ['title' => 'Visi', 'description' => 'Terwujudnya Kabupaten Badung sebagai pusat ekonomi kreatif yang mandiri, berdaya saing global, dan berkelanjutan berbasis keluhuran budaya Bali.'],
                    ['title' => 'Misi', 'description' => "Meningkatkan kapasitas kompetensi dan profesionalisme sumber daya manusia kreatif daerah.\nMendorong inovasi produk lokal berstandar mutu tinggi yang memiliki daya saing pasar global.\nMemperkuat sinergi pentahelix dalam pembiayaan, fasilitasi legalitas, dan pelindungan kekayaan intelektual.\nMemperluas akses promosi dan jaringan rantai pasok pasar domestik serta mancanegara."],
                ],
            ],
            'struktur' => [
                'title' => 'Struktur Kepengurusan Komite', 'subtitle' => 'Susunan pengurus dan penanggung jawab bidang teknis Komite Ekonomi Kreatif Kabupaten Badung.', 'content' => '',
                'items' => array_map(fn ($item) => ['title' => $item['name'], 'subtitle' => $item['role'], 'image' => $item['img']], config('ekraf.struktur', [])),
            ],
            'komunitas' => [
                'title' => 'Jejaring Komunitas Kreatif', 'subtitle' => 'Kolaborasi aktif bersama kelompok penggerak seni, asosiasi profesi, dan komunitas kreatif di Kabupaten Badung.', 'content' => '',
                'items' => array_map(fn ($item) => ['title' => $item['name'], 'description' => $item['desc'], 'image' => $item['img']], config('ekraf.komunitas', [])),
            ],
            'program' => [
                'title' => 'Program Kerja & Pemberdayaan', 'subtitle' => 'Program strategis pendampingan, penguatan kapasitas, dan akselerasi daya saing pelaku usaha ekonomi kreatif daerah.', 'content' => '',
                'items' => array_map(fn ($item) => ['title' => $item['name'], 'description' => $item['desc'], 'image' => $item['img']], config('ekraf.program', [])),
            ],
        ];
    }
}
