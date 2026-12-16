<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->value('id');

        $articles = [
            [
                'title' => 'Badung Ekraf Festival 2026: Merangkul Inovasi dan Budaya Lokal',
                'slug' => 'badung-ekraf-festival-2026-merangkul-inovasi-dan-budaya-lokal',
                'category' => 'Kegiatan',
                'excerpt' => 'Ratusan pelaku ekonomi kreatif dari berbagai subsektor berkumpul menampilkan karya terbaik di Badung Ekraf Festival 2026.',
                'content' => "Komite Ekonomi Kreatif Kabupaten Badung sukses menggelar Badung Ekraf Festival 2026 yang berlangsung selama tiga hari di kawasan pusat pemerintahan.\n\nAcara ini menghadirkan pameran produk unggulan dari 17 subsektor ekonomi kreatif, mulai dari kriya, kuliner, fesyen, hingga aplikasi dan gim lokal. Selain pameran, festival ini juga diisi dengan sesi gelar wicara bersama praktisi industri kreatif dan klinik konsultasi bisnis bagi pelaku UMKM.\n\nMelalui kegiatan ini, diharapkan kolaborasi antar pelaku ekraf di Badung semakin kuat dan mampu memperluas pasar hingga tingkat nasional maupun internasional.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'views_count' => 42,
            ],
            [
                'title' => 'Pelatihan Digital Marketing untuk Pelaku UMKM Kreatif Badung',
                'slug' => 'pelatihan-digital-marketing-untuk-pelaku-umkm-kreatif-badung',
                'category' => 'Berita',
                'excerpt' => 'Program pendampingan pemasaran digital guna membantu UMKM ekonomi kreatif meningkatkan daya saing di era transformasi digital.',
                'content' => "Sebanyak 80 pelaku UMKM ekonomi kreatif di Kabupaten Badung mengikuti pelatihan intensif Digital Marketing yang diselenggarakan oleh Komite Ekraf Badung.\n\nMateri yang diberikan mencakup strategi konten media sosial, fotografi produk menggunakan ponsel pintar, serta pemanfaatan lokapasar untuk menjangkau pelanggan yang lebih luas.\n\nPeserta juga mendapatkan pendampingan langsung untuk menyusun katalog digital yang menarik dan profesional.",
                'is_published' => true,
                'published_at' => now()->subDay(),
                'views_count' => 28,
            ],
            [
                'title' => 'Pendaftaran Kurasi Produk Unggulan Ekraf Badung Resmi Dibuka',
                'slug' => 'pendaftaran-kurasi-produk-unggulan-ekraf-badung-resmi-dibuka',
                'category' => 'Pengumuman',
                'excerpt' => 'Pelaku usaha kreatif di Kabupaten Badung kini dapat mendaftarkan produknya untuk mengikuti program kurasi dan promosi resmi.',
                'content' => "Komite Ekonomi Kreatif Kabupaten Badung resmi membuka pendaftaran kurasi produk unggulan bagi seluruh pelaku ekraf yang berdomisili atau beroperasi di wilayah Kabupaten Badung.\n\nProduk yang lolos kurasi akan mendapatkan kesempatan promosi melalui kanal resmi Ekraf Badung, fasilitasi pameran, serta akses ke jaringan kemitraan strategis.\n\nPendaftaran dapat dilakukan secara daring melalui portal resmi Ekraf Badung dengan melengkapi profil usaha dan portofolio produk.",
                'is_published' => true,
                'published_at' => now(),
                'views_count' => 15,
            ],
        ];

        foreach ($articles as $data) {
            Article::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['user_id' => $authorId])
            );
        }
    }
}
