<?php

/**
 * ====================================================================================
 * KONFIGURASI KONTEN STATIS & DATA MASTER PORTAL EKRAF BADUNG
 * ====================================================================================
 * 
 * File ini mengatur data statis untuk landing page serta opsi pada form UMKM.
 * Seluruh path gambar di bawah bersifat relatif terhadap folder: public/
 * 
 * PANDUAN PENGUBAHAN GAMBAR & DATA:
 * - Subsektor: Menggunakan ikon Bootstrap Icons (https://icons.getbootstrap.com)
 * - Komunitas: Disimpan di public/assets/images/komunitas/ (rasio 4:5 atau tegak)
 * - Program: Disimpan di public/assets/images/program/ (rasio landscape ~16:9 atau 4:3)
 * - Struktur Pengurus: Disimpan di public/assets/images/struktur/ (rasio 1:1 / persegi)
 * ====================================================================================
 */
return [
    'kecamatan' => [
        'Abiansemal',
        'Kuta',
        'Kuta Selatan',
        'Kuta Utara',
        'Mengwi',
        'Petang',
    ],
    'legalitas' => [
        'HKI',
        'HACCP',
        'Halal',
        'Lainnya',
    ],
    'kesiapan' => [
        'Komitmen ketersediaan stok produk memadai selama kegiatan berlangsung',
        'Penerapan kemasan ramah lingkungan (eco-friendly packaging)',
        'Penyediaan sarana pemilahan sampah di area pameran',
        'Kepatuhan pelaporan rekapitulasi penjualan selama kegiatan berlangsung',
        'Persetujuan publikasi profil usaha pada media publikasi resmi pemerintah',
    ],

    /**
     * DAFTAR 21 SUBSEKTOR EKONOMI KREATIF (Standar Terbaru Kemenekraf / Perpres No. 37 Tahun 2026)
     * Ditampilkan di landing page pada section #subsektor & filter direktori UMKM
     */
    'subsektor' => [
        [
            'slug' => 'kuliner',
            'ico' => '<i class="bi bi-egg-fried"></i>',
            'name' => 'Kuliner',
            'ringkasan' => 'Rasa, dagang, dan budaya yang diolah menjadi pengalaman bagi wisatawan maupun warga Badung.',
            'pengertian' => 'Subsektor kuliner mencakup usaha pengolahan, penyajian, dan pemasaran makanan serta minuman yang memiliki nilai kreatif, kekhasan bahan lokal, atau inovasi sajian. Di Badung, kuliner bukan sekadar kebutuhan pokok, melainkan bagian dari daya tarik pariwisata yang mempertemukan resep tradisional Bali dengan tren modern.',
            'ruang_lingkup' => [
                'Restoran, kafe, warung makan, dan kedai kopi dengan konsep khas',
                'Pengolahan camilan, kue, dan produk pangan olahan kemasan',
                'Katering, food truck, dan layanan penyajian acara',
                'Inovasi menu berbasis bahan lokal, organik, atau ramah lingkungan',
                'Pengembangan kemasan, brand, dan pemasaran kuliner digital',
            ],
            'peran' => 'Kuliner menjadi penopang kunjungan wisata sekaligus penyerap tenaga kerja lokal di seluruh kecamatan Badung, dari Kuta hingga Petang.',
        ],
        [
            'slug' => 'fashion',
            'ico' => '<i class="bi bi-person-standing-dress"></i>',
            'name' => 'Fashion',
            'ringkasan' => 'Busana, aksesori, dan karya desain yang memadukan identitas Bali dengan gaya kontemporer.',
            'pengertian' => 'Subsektor fashion meliputi perancangan, produksi, dan pemasaran pakaian, tekstil, serta aksesori yang menonjolkan kreativitas siluet, bahan, dan detail buatan tangan. Pelakunya mengolah warisan tenun dan batik menjadi produk yang relevan dengan gaya hidup masa kini.',
            'ruang_lingkup' => [
                'Busana siap pakai, pakaian resmi, dan fashion kasual berbasis tenun',
                'Aksesori seperti tas, sepatu, ikat kepala, dan perhiasan fashion',
                'Penjahitan khusus (bespoke) dan kolaborasi desainer lokal',
                'Pewarnaan alami, printing tekstil, dan pengolahan kain daur ulang',
                'Brand fashion, butik, dan pemasaran lewat platform digital',
            ],
            'peran' => 'Fashion mengangkat material dan teknik kriya Bali ke panggung yang lebih luas, membuka peluang ekspor serta kolaborasi dengan industri pariwisata.',
        ],
        [
            'slug' => 'kriya',
            'ico' => '<i class="bi bi-gem"></i>',
            'name' => 'Kriya',
            'ringkasan' => 'Keterampilan tangan yang mewujudkan bahan alam menjadi benda bernilai seni dan fungsi.',
            'pengertian' => 'Kriya adalah cabang ekonomi kreatif yang mengandalkan keterampilan perajin dalam mengolah kayu, rotan, bambu, tanah liat, logam, atau serat alam menjadi karya pakai maupun dekoratif. Nilai utamanya terletak pada teknik tradisional yang diwariskan dan sentuhan desain yang terus diperbarui.',
            'ruang_lingkup' => [
                'Anyaman rotan, bambu, dan keranjang fungsional',
                'Ukiran kayu, patung, relief, dan perabot seni',
                'Keramik, gerabah, dan peralatan rumah tangga buatan tangan',
                'Perhiasan, aksesori logam, dan souvenir khas daerah',
                'Peralatan upacara adat dan dekorasi interior berbahan lokal',
            ],
            'peran' => 'Kriya menjaga kesinambungan warisan perajin Badung sekaligus menyuplai produk bernilai tinggi bagi hotel, restoran, dan pasar oleh-oleh wisatawan.',
        ],
        [
            'slug' => 'aplikasi',
            'ico' => '<i class="bi bi-app-indicator"></i>',
            'name' => 'Aplikasi',
            'ringkasan' => 'Perangkat lunak dan layanan digital yang memecahkan masalah nyata bagi usaha dan masyarakat.',
            'pengertian' => 'Subsektor aplikasi mencakup pengembangan perangkat lunak untuk ponsel, web, maupun sistem internal yang dirancang dengan pendekatan kreatif dan berorientasi pada pengguna. Produknya bisa melayani pemesanan, edukasi, manajemen usaha, hingga layanan publik.',
            'ruang_lingkup' => [
                'Aplikasi mobile dan web untuk UMKM, pariwisata, dan kuliner',
                'Sistem kasir, inventaris, dan manajemen operasional usaha',
                'Platform pemesanan, marketplace lokal, dan layanan pengiriman',
                'Aplikasi edukasi, kesehatan, dan layanan komunitas',
                'Desain antarmuka (UI/UX) dan pengalaman pengguna (UX)',
            ],
            'peran' => 'Aplikasi mempercepat digitalisasi pelaku usaha Badung dan membuka jalur pemasaran langsung ke wisatawan tanpa bergantung pada perantara.',
        ],
        [
            'slug' => 'pengembang-permainan',
            'ico' => '<i class="bi bi-controller"></i>',
            'name' => 'Pengembang Permainan',
            'ringkasan' => 'Game, mekanik, dan dunia interaktif yang dibangun dari ide orisinal dan budaya lokal.',
            'pengertian' => 'Pengembang permainan merancang, memprogram, dan memasarkan produk hiburan interaktif baik digital maupun fisik. Kreativitasnya mencakup cerita, aturan main, visual, audio, serta kemampuan mengangkat cerita rakyat atau lingkungan lokal menjadi pengalaman yang menyenangkan.',
            'ruang_lingkup' => [
                'Game mobile, desktop, konsol, dan browser',
                'Permainan edukatif untuk anak dan media pembelajaran',
                'Game berbasis cerita rakyat, mitologi, atau budaya Bali',
                'Mainan edukasi dan board game karya lokal',
                'Desain level, aset 3D, dan monetisasi game independen',
            ],
            'peran' => 'Subsektor ini menumbuhkan generasi kreator teknis muda Badung dan memperkaya tawaran hiburan kreatif yang dapat dipasarkan secara global.',
        ],
        [
            'slug' => 'teknologi-baru',
            'ico' => '<i class="bi bi-cpu"></i>',
            'name' => 'Teknologi Baru',
            'ringkasan' => 'Inovasi perangkat, sensor, dan sistem cerdas yang melahirkan produk serta layanan baru.',
            'pengertian' => 'Subsektor teknologi baru mencakup eksplorasi dan penerapan teknologi emergen seperti internet of things, kecerdasan buatan, robotika, dan perangkat keras eksperimen untuk menghasilkan solusi kreatif. Fokusnya bukan hanya pada rekayasa, tetapi juga pada nilai guna dan pengalaman yang dihadirkan.',
            'ruang_lingkup' => [
                'Perangkat keras prototipe, sensor, dan otomasi usaha kecil',
                'Solusi berbasis kecerdasan buatan untuk konten dan layanan',
                'Instalasi interaktif untuk ruang publik, museum, dan acara',
                'Teknologi ramah lingkungan dan energi alternatif skala kecil',
                'Layanan konsultasi, prototyping, dan fabrikasi digital',
            ],
            'peran' => 'Teknologi baru membantu UMKM Badung meningkatkan efisiensi serta membuka peluang kolaborasi dengan perguruan tinggi dan industri kreatif regional.',
        ],
        [
            'slug' => 'konten-digital',
            'ico' => '<i class="bi bi-phone-vibrate"></i>',
            'name' => 'Konten Digital',
            'ringkasan' => 'Cerita, informasi, dan hiburan yang dikemas untuk layar dan disebar lewat kanal digital.',
            'pengertian' => 'Konten digital adalah produksi materi tekstual, visual, audio, maupun video yang dibuat khusus untuk konsumsi melalui platform digital. Pelakunya mengelola ide, produksi, kurasi, dan distribusi agar pesan sampai tepat sasaran dengan identitas yang konsisten.',
            'ruang_lingkup' => [
                'Artikel, newsletter, dan penulisan editorial digital',
                'Konten media sosial, podcast, dan serial web',
                'Produksi video pendek, reel, dan siaran langsung',
                'Manajemen konten brand, strategi publishing, dan analitik',
                'Kurasi komunitas digital dan kampanye edukasi publik',
            ],
            'peran' => 'Konten digital menjadi suara bagi pelaku usaha dan destinasi Badung, memperluas jangkauan promosi sekaligus membangun reputasi daerah.',
        ],
        [
            'slug' => 'sulih-suara',
            'ico' => '<i class="bi bi-mic"></i>',
            'name' => 'Sulih Suara',
            'ringkasan' => 'Seni suara, dubbing, dan narasi yang memberi karakter pada cerita visual maupun audio.',
            'pengertian' => 'Sulih suara mencakup perekaman, pengolahan, dan penyesuaian suara untuk film, animasi, iklan, permainan, maupun materi edukasi. Profesinya menuntut ketepatan ekspresi, diksi, dan kualitas teknis agar karakter atau pesan terasa hidup.',
            'ruang_lingkup' => [
                'Dubbing film, serial, animasi, dan konten digital',
                'Narasi iklan, video profil, dan materi pembelajaran',
                'Pengisi suara karakter game dan audiodrama',
                'Perekaman, mixing, dan mastering audio suara',
                'Lokalisasi bahasa dan adaptasi naskah sulih suara',
            ],
            'peran' => 'Sulih suara melengkapi ekosistem produksi audiovisual Badung dan membuka lapangan kerja bagi talenta suara serta studio audio lokal.',
        ],
        [
            'slug' => 'fotografi',
            'ico' => '<i class="bi bi-camera"></i>',
            'name' => 'Fotografi',
            'ringkasan' => 'Menangkap momen, produk, dan lanskap Badung menjadi citra yang bercerita.',
            'pengertian' => 'Subsektor fotografi berpusat pada penciptaan gambar melalui penguasaan cahaya, komposisi, dan editing untuk keperluan seni, dokumentasi, maupun komersial. Fotografer lokal memegang peran penting dalam merepresentasikan wajah daerah secara autentik.',
            'ruang_lingkup' => [
                'Fotografi produk, kuliner, dan branding UMKM',
                'Fotografi pernikahan, acara, dan dokumentasi kegiatan',
                'Fotografi wisata, arsitektur, dan lanskap alam Badung',
                'Foto editorial, fashion, dan portofolio kreatif',
                'Pengolahan citra, retouching, dan penjualan lisensi foto',
            ],
            'peran' => 'Fotografi menyediakan aset visual yang menopang pemasaran pariwisata dan direktori UMKM Badung di berbagai kanal publikasi.',
        ],
        [
            'slug' => 'film-animasi-video',
            'ico' => '<i class="bi bi-film"></i>',
            'name' => 'Film, Animasi & Video',
            'ringkasan' => 'Produksi gambar bergerak yang menggabungkan cerita, teknik, dan imajinasi visual.',
            'pengertian' => 'Subsektor ini mencakup perencanaan, syuting, animasi, penyuntingan, dan distribusi karya audiovisual, mulai dari film pendek hingga video brand. Pelakunya mengolah naskah, kamera, gerak, dan efek menjadi pengalaman yang menghibur sekaligus menyampaikan pesan.',
            'ruang_lingkup' => [
                'Film pendek, dokumenter, dan produksi sinema independen',
                'Video profil, iklan, dan konten promosi pariwisata',
                'Animasi 2D/3D, motion graphics, dan ilustrasi bergerak',
                'Penyuntingan, color grading, dan efek visual',
                'Produksi bersama (co-production) dan distribusi festival',
            ],
            'peran' => 'Karya audiovisual lokal memperkenalkan cerita dan lanskap Badung ke penonton nasional maupun internasional, sekaligus menguatkan industri kreatif daerah.',
        ],
        [
            'slug' => 'musik',
            'ico' => '<i class="bi bi-music-note-beamed"></i>',
            'name' => 'Musik',
            'ringkasan' => 'Penciptaan, penampilan, dan produksi suara yang menjadi denyut kehidupan kreatif Badung.',
            'pengertian' => 'Subsektor musik meliputi penciptaan lagu, aransemen, perekaman, pertunjukan, serta pengelolaan hak dan distribusi karya. Di Badung, musik tumbuh dari kolaborasi antara seniman tradisi, musisi independen, komunitas, dan venue pertunjukan.',
            'ruang_lingkup' => [
                'Penciptaan lagu, komposisi, dan aransemen',
                'Perekaman studio, produksi, dan mixing musik',
                'Pertunjukan langsung, konser, dan festival musik',
                'Musik pengiring film, iklan, game, dan acara',
                'Manajemen artis, label independen, dan lisensi karya',
            ],
            'peran' => 'Musik menghidupkan ruang publik dan ekonomi malam Badung serta menjadi jembatan kolaborasi antarkomunitas kreatif lintas subsektor.',
        ],
        [
            'slug' => 'seni-pertunjukan',
            'ico' => '<i class="bi bi-ticket-perforated"></i>',
            'name' => 'Seni Pertunjukan',
            'ringkasan' => 'Tari, teater, dan pertunjukan langsung yang menyajikan cerita secara tatap muka.',
            'pengertian' => 'Seni pertunjukan mencakup karya yang dipresentasikan langsung di hadapan penonton, seperti tari, drama, pantomim, sirkus kontemporer, dan pertunjukan adat. Unsur ruang, tubuh, kostum, dan interaksi dengan publik menjadi bagian tak terpisahkan dari karyanya.',
            'ruang_lingkup' => [
                'Pertunjukan tari tradisional dan koreografi kontemporer',
                'Teater, monolog, dan pementasan komunitas',
                'Pertunjukan musik, parade, dan festival seni',
                'Produksi kostum, tata panggung, dan tata cahaya',
                'Manajemen produksi acara dan kurasi pertunjukan',
            ],
            'peran' => 'Seni pertunjukan mempertahankan tradisi sekaligus menghadirkan tontonan berkualitas bagi warga dan wisatawan, memperkuat identitas budaya Badung.',
        ],
        [
            'slug' => 'seni-rupa',
            'ico' => '<i class="bi bi-palette"></i>',
            'name' => 'Seni Rupa',
            'ringkasan' => 'Lukisan, patung, dan karya visual yang mengekspresikan gagasan serta kepekaan seniman.',
            'pengertian' => 'Seni rupa adalah praktik berkarya visual dua maupun tiga dimensi yang mengutamakan ekspresi, estetika, dan makna. Pelakunya berkarya melalui media cat, kanvas, kayu, logam, tanah liat, hingga instalasi ruang yang dapat dinikmati publik.',
            'ruang_lingkup' => [
                'Lukisan, sketsa, dan karya grafis',
                'Patung, relief, dan instalasi seni',
                'Seni keramik, kolase, dan media campuran',
                'Pameran, galeri, dan residensi seniman',
                'Kurasi pameran, katalog karya, dan edukasi seni',
            ],
            'peran' => 'Seni rupa memberi ruang refleksi dan memperkaya tawaran budaya Badung melalui pameran, ruang seni, serta kolaborasi dengan sektor pariwisata.',
        ],
        [
            'slug' => 'desain-komunikasi-visual',
            'ico' => '<i class="bi bi-vector-pen"></i>',
            'name' => 'Desain Komunikasi Visual',
            'ringkasan' => 'Bahasa visual yang membuat pesan, identitas, dan produk mudah dikenali dan dipahami.',
            'pengertian' => 'Desain komunikasi visual (DKV) merancang elemen tipografi, warna, ilustrasi, dan tata letak untuk menyampaikan pesan secara efektif melalui media cetak maupun digital. Hasil karyanya membentuk cara audience mengenali sebuah brand atau institusi.',
            'ruang_lingkup' => [
                'Identitas visual, logo, dan panduan brand',
                'Desain kemasan produk dan label UMKM',
                'Poster, brosur,ç›¼ publikasi cetak, dan signage',
                'Desain antarmuka digital dan konten media sosial',
                'Ilustrasi, tipografi, dan motion graphic pendukung',
            ],
            'peran' => 'DKV meningkatkan daya saing visual pelaku usaha Badung, membantu produk lokal tampil profesional di etalase fisik maupun pasar digital.',
        ],
        [
            'slug' => 'desain-interior',
            'ico' => '<i class="bi bi-lamp"></i>',
            'name' => 'Desain Interior',
            'ringkasan' => 'Penataan ruang yang nyaman, fungsional, dan mencerminkan karakter penghuninya.',
            'pengertian' => 'Desain interior merencanakan tata ruang, material, pencahayaan, dan furnitur agar sebuah tempat bekerja optimal sekaligus menyampaikan suasana tertentu. Di Badung, desainer interior banyak berkolaborasi dengan perajin kriya dan pemilik hunian atau usaha pariwisata.',
            'ruang_lingkup' => [
                'Perancangan interior rumah, villa, dan apartemen',
                'Desain ruang kafe, restoran, butik, dan kantor',
                'Penataan pencahayaan, material, dan aksesori ruang',
                'Kustomisasi furnitur bersama perajin lokal',
                'Konsultasi tata ruang dan gambar kerja interior',
            ],
            'peran' => 'Desain interior mengangkat kualitas hunian dan ruang usaha Badung seraya membuka pasar bagi kriya, furnitur, dan material lokal.',
        ],
        [
            'slug' => 'desain-produk',
            'ico' => '<i class="bi bi-box-seam"></i>',
            'name' => 'Desain Produk',
            'ringkasan' => 'Merancang benda yang bermanfaat, indah, dan layak diproduksi secara berkelanjutan.',
            'pengertian' => 'Desain produk menggabungkan riset kebutuhan pengguna, estetika, ergonomi, dan pertimbangan proses produksi untuk menghasilkan barang yang siap dipasarkan. Fokusnya adalah menyelaraskan fungsi, tampilan, biaya, dan dampak lingkungan sejak tahap ide.',
            'ruang_lingkup' => [
                'Desain perabot, perlengkapan rumah, dan dekorasi',
                'Perancangan kemasan dan wadah produk inovatif',
                'Desain aksesori, suvenir, dan produk gaya hidup',
                'Prototyping, pemilihan material, dan uji ergonomi',
                'Pengembangan produk berbasis bahan daur ulang atau lokal',
            ],
            'peran' => 'Desain produk membantu UMKM Badung menghasilkan barang dengan nilai tambah dan identitas khas yang mampu bersaing di pasar yang lebih luas.',
        ],
        [
            'slug' => 'arsitektur',
            'ico' => '<i class="bi bi-buildings"></i>',
            'name' => 'Arsitektur',
            'ringkasan' => 'Merancang bangunan dan ruang terbuka yang selaras dengan iklim, budaya, dan lingkungan.',
            'pengertian' => 'Arsitektur adalah seni dan disiplin teknis merancang bangunan serta lanskap yang memadukan fungsi, struktur, estetika, dan konteks situs. Di Badung, perancangan yang baik mempertimbangkan iklim tropis, ventilasi alami, dan arsitektur vernakular Bali.',
            'ruang_lingkup' => [
                'Perancangan hunian, villa, dan bangunan komersial',
                'Desain ruang publik, taman, dan lanskap berkelanjutan',
                'Renovasi dan adaptasi bangunan tradisional',
                'Perancangan hemat energi dan responsif iklim tropis',
                'Penyusunan gambar kerja, vizualisasi, dan konsultasi teknis',
            ],
            'peran' => 'Arsitektur membentuk wajah fisik Badung yang tertata, ramah lingkungan, dan tetap menghargai warisan budaya setempat.',
        ],
        [
            'slug' => 'penerbitan',
            'ico' => '<i class="bi bi-book"></i>',
            'name' => 'Penerbitan',
            'ringkasan' => 'Menghadirkan buku, majalah, dan karya cetak/digital yang memperkaya wawasan publik.',
            'pengertian' => 'Subsektor penerbitan mencakup kurasi naskah, penyuntingan, desain, produksi, dan distribusi karya tulis dalam bentuk cetak maupun digital. Penerbit lokal berperan menjaga cerita, pengetahuan, dan bahasa daerah tetap hidup dan dapat diakses generasi baru.',
            'ruang_lingkup' => [
                'Penerbitan buku, zine, dan katalog seni',
                'Majalah, jurnal komunitas, dan laporan bertema lokal',
                'Buku digital, ebook, dan audiobook',
                'Penyuntingan naskah, proofreading, dan layout',
                'Distribusi, toko buku independen, dan festival literasi',
            ],
            'peran' => 'Penerbitan memperkuat ekosistem literasi dan dokumentasi budaya Badung sekaligus membuka ruang bagi penulis dan ilustrator daerah.',
        ],
        [
            'slug' => 'tv-radio',
            'ico' => '<i class="bi bi-tv"></i>',
            'name' => 'TV & Radio',
            'ringkasan' => 'Siaran dan produksi program yang menghubungkan informasi, hiburan, dan komunitas lokal.',
            'pengertian' => 'Subsektor televisi dan radio mencakup produksi program siaran, penyiaran, serta pengelolaan kanal baik konvensional maupun streaming. Kontennya berperan menyampaikan informasi daerah, mengangkat suara komunitas, dan menemani keseharian warga.',
            'ruang_lingkup' => [
                'Produksi program televisi, talkshow, dan dokumenter',
                'Siaran radio, podcast radio, dan siaran komunitas',
                'Live streaming acara dan program digital on-demand',
                'Penyusunan naskah, wawancara, dan produksi audio visual',
                'Sponsorship, advertising siaran, dan manajemen kanal',
            ],
            'peran' => 'TV dan radio menjadi kanal strategis untuk menyebarkan informasi resmi, promosi UMKM, serta cerita kreatif dari seluruh Badung.',
        ],
        [
            'slug' => 'periklanan',
            'ico' => '<i class="bi bi-megaphone"></i>',
            'name' => 'Periklanan',
            'ringkasan' => 'Strategi dan karya kampanye yang menghubungkan produk dengan audiens yang tepat.',
            'pengertian' => 'Periklanan merancang pesan, media, dan kampanye untuk membangun kesadaran serta mendorong keputusan konsumen. Pelakunya memadukan riset audiens, ide kreatif, produksi materi iklan, dan pengukuran hasil di kanal tradisional maupun digital.',
            'ruang_lingkup' => [
                'Strategi kampanye, perencanaan media, dan branding',
                'Produksi iklan cetak, outdoor, televisi, dan radio',
                'Iklan digital, performance marketing, dan influencer marketing',
                'Copywriting, konsep kreatif, dan produksi materi promosi',
                'Analisis performa kampanye dan konsultasi pemasaran UMKM',
            ],
            'peran' => 'Periklanan membantu UMKM dan destinasi Badung tampil kompetitif, mengoptimalkan promosi agar sampai ke wisatawan maupun pembeli potensial.',
        ],
        [
            'slug' => 'modifikasi-otomotif',
            'ico' => '<i class="bi bi-car-front"></i>',
            'name' => 'Modifikasi Otomotif',
            'ringkasan' => 'Kreativitas rekayasa dan estetika kendaraan yang menjadi bagian dari budaya komunitas.',
            'pengertian' => 'Subsektor modifikasi otomotif mencakup penyesuaian tampilan, performa, dan kenyamanan kendaraan dengan mengutamakan keamanan serta identitas gaya. Karyanya tumbuh kuat di komunitas hobi dan berkontribusi pada industri aksesori, bengkel kreatif, dan event otomotif.',
            'ruang_lingkup' => [
                'Modifikasi eksterior, interior, dan cat kendaraan',
                'Penyesuaian performa, suspensi, dan sistem audio',
                'Fabrikasi komponen, aksesori, dan velg kustom',
                'Restorasi kendaraan klasik dan karya custom berbasis desain',
                'Event, pameran, dan komunitas otomotif kreatif',
            ],
            'peran' => 'Modifikasi otomotif menghidupkan komunitas kreatif Badung dan menopang usaha bengkel spesialis, perajin komponen, serta penyelenggara event.',
        ],
    ],
    /**
     * JEJARING KOMUNITAS MITRA
     * Ditampilkan di landing page pada section #komunitas
     * Lokasi Foto: public/assets/images/komunitas/ (rasio 4:5 / tegak)
     */
    'komunitas' => [
        [
            'name' => 'Badung Music Society',
            'slug' => 'badung-music-society',
            'ringkasan' => 'Wadah musisi dan pegiat musik Badung untuk berjejaring, berlatih, dan tampil.',
            'desc' => 'Wadah pembinaan musisi dan penggiat industri seni musik Kabupaten Badung.',
            'img' => 'assets/images/komunitas/musik.jpg',
            'ico' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="18" r="3"/><path d="M11 18V5l9-2v13"/><circle cx="17" cy="16" r="3"/><path d="M11 9l9-2" stroke="var(--sun)" class="ico-accent" /></svg>',
            'fokus' => ['Pertunjukan & kolaborasi musik', 'Pembinaan musisi lokal', 'Ekosistem pertunjukan Badung'],
        ],
        [
            'name' => 'Komunitas Fotografer Badung',
            'slug' => 'komunitas-fotografer-badung',
            'ringkasan' => 'Ruang kolaborasi fotografer untuk belajar, berbagi karya, dan mendokumentasikan Badung.',
            'desc' => 'Asosiasi praktisi fotografi dalam eksplorasi visual serta dokumentasi potensi daerah.',
            'img' => 'assets/images/komunitas/foto.jpg',
            'ico' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13.997 4a2 2 0 0 1 1.76 1.05l.486.9A2 2 0 0 0 18.003 7H20a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1.997a2 2 0 0 0 1.759-1.048l.489-.904A2 2 0 0 1 10.004 4z"/><circle cx="12" cy="13" r="3"/><circle cx="17.5" cy="9.5" r=".7" fill="var(--sun)" stroke="none"/></svg>',
            'fokus' => ['Hunting & pameran foto', 'Dokumentasi potensi daerah', 'Pengembangan skill fotografi'],
        ],
        [
            'name' => 'Sanggar Seni Mengwi',
            'slug' => 'sanggar-seni-mengwi',
            'ringkasan' => 'Sanggar pelestarian seni tari, rupa, dan kriya tradisional Bali di wilayah Mengwi.',
            'desc' => 'Lembaga pelestarian dan pembinaan seni rupa, kriya, dan seni tari tradisional Bali.',
            'img' => 'assets/images/komunitas/sanggar.jpg',
            'ico' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v2"/><path d="M7 7c1.2-1.8 3-2.8 5-2.8S15.8 5.2 17 7"/><path d="M5.5 10.5 12 6l6.5 4.5"/><path d="M7 10.5V18"/><path d="M17 10.5V18"/><path d="M10 18v-3.5a2 2 0 1 1 4 0V18"/><path d="M4 18h16"/><path d="M9.2 9.2c.8-.8 1.8-1.2 2.8-1.2s2 .4 2.8 1.2" stroke="var(--sun)" class="ico-accent"/></svg>',
            'fokus' => ['Latihan seni tari & rupa', 'Pelestarian budaya lokal', 'Pembinaan generasi muda'],
        ],
        [
            'name' => 'Badung Creative Developer',
            'slug' => 'badung-creative-developer',
            'ringkasan' => 'Komunitas pengembang aplikasi, web, dan produk digital kreatif dari Badung.',
            'desc' => 'Komunitas pengembang teknologi informasi, aplikasi digital, dan pegiat desain grafis.',
            'img' => 'assets/images/komunitas/dev.jpg',
            'ico' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="14" y1="4" x2="10" y2="20" stroke="var(--sun)" class="ico-accent"/></svg>',
            'fokus' => ['Kolaborasi produk digital', 'Belajar teknologi & desain', 'Solusi digital untuk UMKM'],
        ],
        [
            'name' => 'Komunitas Film Badung',
            'slug' => 'komunitas-film-badung',
            'ringkasan' => 'Jejaring sineas muda untuk produksi, diskusi, dan apresiasi film karya lokal.',
            'desc' => 'Komunitas pegiat film, video, dan animasi yang mendorong karya sinema lokal Badung.',
            'img' => 'assets/images/komunitas/dev.jpg',
            'ico' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="14" x="3" y="7" rx="2"/><path d="M7 7 9 3"/><path d="M15 7 17 3"/><path d="M7 7h4l-2-4"/><path d="M13 7h4l-2-4" stroke="var(--sun)" class="ico-accent"/><path d="M7 11h10"/><path d="M8 15h3"/></svg>',
            'fokus' => ['Produksi film & video', 'Screening & diskusi karya', 'Kolaborasi sineas muda'],
        ],
        [
            'name' => 'Forum Kuliner Kreatif Badung',
            'slug' => 'forum-kuliner-kreatif-badung',
            'ringkasan' => 'Forum pelaku kuliner untuk berbagi resep, standar usaha, dan peluang kolaborasi.',
            'desc' => 'Wadah pelaku kuliner kreatif Badung untuk bertukar pengetahuan dan memperkuat jejaring usaha.',
            'img' => 'assets/images/komunitas/musik.jpg',
            'ico' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21a1 1 0 0 0 1-1v-5.35c0-.457.316-.844.727-1.041a4 4 0 0 0-2.134-7.589 5 5 0 0 0-9.186 0 4 4 0 0 0-2.134 7.588c.411.198.727.585.727 1.041V20a1 1 0 0 0 1 1Z"/><path d="M6 17h12"/><path d="M10 13h.01" stroke="var(--sun)" class="ico-accent"/><path d="M14 13h.01" stroke="var(--sun)" class="ico-accent"/></svg>',
            'fokus' => ['Inovasi produk kuliner', 'Standar & kemasan usaha', 'Kolaborasi antar pelaku'],
        ],
    ],

    /**
     * PROGRAM KERJA & PEMBERDAYAAN
     * Ditampilkan di landing page pada section #program
     * Lokasi Foto: public/assets/images/program/ (rasio landscape / 16:9 atau 4:3)
     */
    'program' => [
        [
            'name' => 'Go Ekraf',
            'img' => 'assets/images/program/goekraf.jpg',
            'desc' => 'Program pendampingan dan standardisasi usaha pelaku kreatif: fasilitasi legalitas, penguatan merek, dan pemasaran digital.',
        ],
        [
            'name' => 'Kolaborasi Kreatif Pentahelix',
            'img' => 'assets/images/program/kolaborasi.jpg',
            'desc' => 'Fasilitasi sinergi kemitraan yang menghubungkan pelaku usaha kreatif dengan pasar industri, pemodal, dan jaringan kemitraan strategis.',
        ],
        [
            'name' => 'Pelatihan & Workshop Berkala',
            'img' => 'assets/images/program/pelatihan.jpg',
            'desc' => 'Penyelenggaraan bimbingan teknis terstruktur guna meningkatkan kompetensi dan daya saing sumber daya manusia di berbagai subsektor kreatif.',
        ],
    ],

    /**
     * AGENDA / EVENT STATIS (Cadangan)
     * Catatan: Landing page secara dinamis memprioritaskan agenda dari database (tabel 'agendas')
     * yang diinput oleh Administrator. Array ini menjadi fallback jika database belum terisi.
     * Lokasi Foto: public/assets/images/event/ (event-1.jpg, event-2.jpg, event-3.jpg)
     */
    'event' => [
        [
            'date' => '2026-11-15',
            'name' => 'Badung Creative Fest',
            'loc' => 'Mengwi',
            'time' => '10.00 WITA',
            'img' => 'assets/images/event/event-1.jpg',
        ],
        [
            'date' => '2026-12-02',
            'name' => 'Pameran UMKM Kreatif',
            'loc' => 'Kuta',
            'time' => '10.00 WITA',
            'img' => 'assets/images/event/event-2.jpg',
        ],
        [
            'date' => '2026-12-20',
            'name' => 'Workshop Branding Produk',
            'loc' => 'Abiansemal',
            'time' => '13.00 WITA',
            'img' => 'assets/images/event/event-3.jpg',
        ],
    ],

    /**
     * KALENDER AGENDA STATIS (Cadangan)
     * Catatan: Disinkronkan dengan data database (tabel 'agendas') melalui LandingController.
     */
    'kalender' => [
        [
            'date' => '2026-10-12',
            'name' => 'Rapat Koordinasi Komite',
            'time' => '10.00 WITA',
            'loc' => 'Kantor Komite',
        ],
        [
            'date' => '2026-10-25',
            'name' => 'Sosialisasi Go Ekraf',
            'time' => '09.00 WITA',
            'loc' => 'Mengwi',
        ],
        [
            'date' => '2026-10-25',
            'name' => 'Temu Komunitas',
            'time' => '15.00 WITA',
            'loc' => 'Kuta',
        ],
        [
            'date' => '2026-11-08',
            'name' => 'Kurasi UMKM Kreatif',
            'time' => '13.00 WITA',
            'loc' => 'Abiansemal',
        ],
        [
            'date' => '2026-11-15',
            'name' => 'Badung Creative Fest',
            'time' => '10.00 WITA',
            'loc' => 'Mengwi',
        ],
        [
            'date' => '2026-12-02',
            'name' => 'Pameran UMKM Kreatif',
            'time' => '10.00 WITA',
            'loc' => 'Kuta',
        ],
    ],

    /**
     * STRUKTUR KEPENGURUSAN KOMITE
     * Ditampilkan di landing page pada section #struktur
     * Lokasi Foto Pengurus: public/assets/images/struktur/ (Rasio persegi 1:1, min 400x400px)
     * Untuk mengganti foto: timpa file org-1.jpg s/d org-4.jpg atau ubah path di bawah.
     */
    'struktur' => [
        [
            'name' => 'Nama Ketua',
            'role' => 'Ketua Komite',
            'img' => 'assets/images/struktur/org-1.jpg',
        ],
        [
            'name' => 'Nama Wakil',
            'role' => 'Wakil Ketua Komite',
            'img' => 'assets/images/struktur/org-2.jpg',
        ],
        [
            'name' => 'Nama Sekretaris',
            'role' => 'Sekretaris Komite',
            'img' => 'assets/images/struktur/org-3.jpg',
        ],
        [
            'name' => 'Nama Bendahara',
            'role' => 'Bendahara Komite',
            'img' => 'assets/images/struktur/org-4.jpg',
        ],
    ],
];
