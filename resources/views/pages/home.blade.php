
@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi Komite Ekonomi Kreatif Kabupaten Badung')
@section('meta_description', 'Jelajahi program, agenda, komunitas, dan direktori pelaku ekonomi kreatif Kabupaten Badung.')

@section('content')

@php
    $heroItems = data_get($data, 'cms.hero.items', []);
    $heroItems = is_array($heroItems) ? $heroItems : [];
@endphp

<!-- ===== SCROLL 1: KENALAN EKRAF BADUNG ===== -->
<section id="home" class="hero" data-menu="home">
    <div class="container hero-grid">

        <div class="hero-copy">
            <p class="hello">Kenalan dengan Ekraf Badung</p>

            <h1>Ruang Tumbuh<br><em>Karya Kreatif</em> Badung</h1>

            <p class="lead">
                Dari pesisir Kuta hingga perbukitan Petang, ribuan pelaku ekonomi kreatif
                di Kabupaten Badung merangkai tradisi, teknologi, dan gagasan segar
                menjadi karya yang menghidupi masyarakat. Ekraf Badung hadir sebagai
                rumah bersama untuk mengenal, merawat, dan menggerakkan potensi tersebut.
            </p>

            <ul class="hero-stats">
                <li><b data-count="21">21</b> subsektor</li>
                <li><b data-count="100" data-suffix="+">100+</b> UMKM</li>
                <li><b data-count="20" data-suffix="+">20+</b> komunitas</li>
            </ul>
        </div>

        <div
            class="hero-slider"
            id="hero-slider"
            role="region"
            aria-roledescription="carousel"
            aria-label="Galeri Ekraf Badung"
            tabindex="0"
        >
            <div class="hs-frame">

                <div class="hs-track">
                    @forelse($heroItems as $i => $slide)
                        <figure
                            class="hs-slide {{ $i === 0 ? 'active' : '' }}"
                            data-tone="{{ $slide['tone'] ?? '' }}"
                            aria-label="{{ $i + 1 }} dari {{ count($heroItems) }}"
                            data-caption="{{ $slide['name'] ?? '' }}"
                        >
                            @if(!empty($slide['img']))
                                <img
                                    src="{{ $slide['img'] }}"
                                    alt="{{ $slide['alt'] ?? $slide['name'] ?? 'Galeri Ekraf Badung' }}"
                                    @if($i > 0) loading="lazy" @endif
                                    onerror="this.remove()"
                                >
                            @endif
                        </figure>
                    @empty
                        <figure class="hs-slide active">
                            <img
                                src="{{ asset('assets/images/hero/ekraf.jpg') }}"
                                alt="Ekonomi Kreatif Kabupaten Badung"
                            >
                        </figure>
                    @endforelse
                </div>

                <div class="hs-shade" aria-hidden="true"></div>

                <div class="hs-caption" aria-live="polite">
                    <span class="hs-count">
                        <b id="hs-now">01</b> /
                        <span id="hs-total">
                            {{ str_pad(max(count($heroItems), 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </span>

                    <p id="hs-text">
                        {{ $heroItems[0]['name'] ?? 'Ekonomi Kreatif Badung' }}
                    </p>
                </div>

                @if(count($heroItems) > 1)
                    <div class="hs-controls">
                        <button
                            type="button"
                            class="hs-btn"
                            id="hs-prev"
                            aria-label="Gambar sebelumnya"
                        >
                            <i class="bi bi-arrow-left"></i>
                        </button>

                        <button
                            type="button"
                            class="hs-btn"
                            id="hs-next"
                            aria-label="Gambar berikutnya"
                        >
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                @endif

            </div>

            @if(count($heroItems) > 1)
                <div
                    class="hs-dots"
                    id="hs-dots"
                    role="tablist"
                    aria-label="Pilih gambar"
                ></div>
            @endif

            <span class="sticker" aria-hidden="true">
                Badung,<br>soul of Bali
            </span>
        </div>

    </div>
</section>


<!-- ===== SCROLL 2: CERITA EKOSISTEM & KEARIFAN LOKAL ===== -->
<section id="apa-itu-ekraf" data-menu="home">
    <div class="container">

        <div class="split">

            <figure class="ph arch tall reveal">
                <img
                    src="{{ asset('assets/images/hero/ekraf.jpg') }}"
                    alt="Aktivitas ekonomi kreatif Badung"
                    loading="lazy"
                    onerror="this.remove()"
                >
            </figure>

            <div class="reveal">
                <h2>Cerita di Balik Gerakan Ekraf Badung</h2>

                <p class="lead">
                    Ekonomi kreatif di Kabupaten Badung tumbuh dari kebiasaan masyarakatnya
                    yang akrab dengan seni, kerajinan, kuliner, dan ruang perjumpaan wisata.
                    Setiap karya lahir dari tangan-tangan terampil yang memadukan warisan
                    budaya Bali dengan sentuhan zaman kini.
                </p>

                <ul class="points">

                    <li>
                        <span class="dot sun">
                            <i class="bi bi-lightbulb"></i>
                        </span>

                        <div>
                            <h3>Berawal dari Gagasan Lokal</h3>
                            <p>
                                Pelaku kreatif di desa dan kelurahan mengubah ide sederhana
                                menjadi produk kriya, fesyen, kuliner, hingga konten digital
                                yang berdaya saing.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="dot leaf">
                            <i class="bi bi-flower1"></i>
                        </span>

                        <div>
                            <h3>Menjaga Akar Budaya</h3>
                            <p>
                                Nilai luhur seni tradisi dan kearifan lokal Badung tetap
                                menjadi jiwa utama di setiap proses penciptaan karya.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="dot sky">
                            <i class="bi bi-graph-up-arrow"></i>
                        </span>

                        <div>
                            <h3>Tumbuh Bersama Komunitas</h3>
                            <p>
                                Melalui kolaborasi lintas subsektor, para pelaku usaha
                                saling belajar, berbagi peluang, dan membuka jalan
                                menuju pasar yang lebih luas.
                            </p>
                        </div>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</section>


<!-- ===== SCROLL 2B: AGENDA KEGIATAN & EVENT MENDATANG ===== -->
<section id="event" class="band-sage" data-menu="program">
    <div class="container">

        <div class="section-head reveal d-flex flex-wrap justify-content-between align-items-end gap-3">

            <div>
                <span class="eyebrow">Agenda Kegiatan</span>
                <h2>Event &amp; Kegiatan Ekraf Badung</h2>

                <p class="lead">
                    Pilih kegiatan untuk melihat detail, ketentuan UMKM,
                    daftar peserta, dan formulir pendaftaran tanpa login.
                </p>
            </div>

            <span class="home-event-count">
                <i class="bi bi-calendar-event me-1"></i>
                {{ $featuredEvents->count() }} Kegiatan
            </span>

        </div>

        @if($featuredEvents->isNotEmpty())

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">

                @foreach($featuredEvents as $index => $event)

                    @php
                        $eventImage = $event->coverImageUrl()
                            ?: asset('assets/images/event/event-' . (($index % 3) + 1) . '.jpg');
                    @endphp

                    <div class="col">

                        <a
                            href="{{ route('events.show', $event) }}"
                            class="home-event-card d-block h-100 reveal"
                            style="--d: {{ $index * 90 }}ms;"
                        >

                            <div class="home-event-media">

                                <img
                                    src="{{ $eventImage }}"
                                    alt="{{ $event->nama }}"
                                    loading="lazy"
                                    onerror="this.remove()"
                                >

                                <span class="home-event-date">
                                    <b>{{ $event->tanggal->format('d') }}</b>
                                    <small>{{ $event->tanggal->translatedFormat('M') }}</small>
                                </span>

                            </div>

                            <div class="home-event-body">

                                <span class="home-event-tag">
                                    {{ $event->kategori ?: 'Agenda Resmi' }}
                                </span>

                                <h3>{{ $event->nama }}</h3>

                                <ul class="home-event-meta">

                                    <li>
                                        <i class="bi bi-calendar3"></i>
                                        {{ $event->dateRangeLabel() }}
                                    </li>

                                    @if($event->lokasi)
                                        <li>
                                            <i class="bi bi-geo-alt"></i>
                                            {{ $event->lokasi }}
                                        </li>
                                    @endif

                                    @if($event->jam)
                                        <li>
                                            <i class="bi bi-clock"></i>
                                            {{ $event->jam }}
                                        </li>
                                    @endif

                                </ul>

                                <div class="home-event-footer">

                                    <span>
                                        <i class="bi bi-people me-1"></i>
                                        {{ $event->publishedForms->sum('approved_count') }}
                                        UMKM terdaftar
                                    </span>

                                    <span class="home-event-go">
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                </div>

                            </div>

                        </a>
                    </div>

                @endforeach

            </div>

        @else

            <p class="text-muted text-center mb-0">
                Belum ada agenda kegiatan yang dipublikasikan.
            </p>

        @endif

    </div>
</section>


<!-- ===== SCROLL 3: VIDEO PROFIL EKRAF BADUNG ===== -->
<section id="video-ekraf" class="band-sage" data-menu="home">

    <div class="container">

        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Video Profil</span>

                <h2>Mengenal Ekraf Badung Lebih Dekat</h2>

                <p class="lead">
                    Saksikan kisah singkat perjalanan, semangat kolaborasi,
                    dan ragam karya pelaku ekonomi kreatif di Kabupaten Badung.
                </p>
            </div>
        </div>

        <div class="video-showcase reveal">

            <div class="video-frame">

                <iframe
                    src="https://www.youtube.com/embed/i5FIB4lJ4Nk"
                    title="Video Profil Ekonomi Kreatif Kabupaten Badung"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                    loading="lazy"
                ></iframe>

            </div>

        </div>

    </div>

</section>

@endsection

@push('styles')
<style>
    /* RESPONSIVE MOBILE */

    @media (max-width: 768px) {
        .hero-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .hero-copy,
        .hero-slider {
            width: 100%;
            min-width: 0;
        }

        .hero-slider {
            max-width: 100%;
        }

        .split {
            grid-template-columns: minmax(0, 1fr);
        }

        .video-showcase {
            width: 100%;
            margin: 0;
        }
    }

    @media (max-width: 480px) {
        .hero-stats {
            flex-wrap: wrap;
            gap: 12px;
        }
    }
</style>
@endpush
