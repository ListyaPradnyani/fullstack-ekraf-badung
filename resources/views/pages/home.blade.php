@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi Komite Ekonomi Kreatif Kabupaten Badung')

@section('content')
  <!-- ===== SCROLL 1: KENALAN EKRAF BADUNG ===== -->
  <section id="home" class="hero" data-menu="home">
    <div class="container hero-grid">
      <div class="hero-copy">
        <p class="hello">Kenalan dengan Ekraf Badung</p>
        <h1>Ruang Tumbuh<br><em>Karya Kreatif</em> Badung</h1>
        <p class="lead">
          Dari pesisir Kuta hingga perbukitan Petang, ribuan pelaku ekonomi kreatif di Kabupaten Badung merangkai tradisi, teknologi, dan gagasan segar menjadi karya yang menghidupi masyarakat. Ekraf Badung hadir sebagai rumah bersama untuk mengenal, merawat, dan menggerakkan potensi tersebut.
        </p>
        <ul class="hero-stats">
          <li><b data-count="17">17</b> subsektor</li>
          <li><b data-count="100" data-suffix="+">100+</b> UMKM</li>
          <li><b data-count="20" data-suffix="+">20+</b> komunitas</li>
        </ul>
      </div>

      <div class="hero-slider" id="hero-slider" role="region" aria-roledescription="carousel" aria-label="Galeri Ekraf Badung" tabindex="0">
        <div class="hs-frame">
          <div class="hs-track">
            @foreach($data['cms']['hero']['items'] as $i => $slide)
              <figure class="hs-slide {{ $i === 0 ? 'active' : '' }}" data-tone="{{ $slide['tone'] ?? '' }}" aria-label="{{ $i + 1 }} dari {{ count($data['cms']['hero']['items']) }}" data-caption="{{ $slide['name'] }}"><img src="{{ $slide['img'] }}" alt="{{ $slide['alt'] ?? $slide['name'] }}" @if($i) loading="lazy" @endif onerror="this.remove()"></figure>
            @endforeach
          </div>
          <div class="hs-shade" aria-hidden="true"></div>
          <div class="hs-caption" aria-live="polite">
            <span class="hs-count"><b id="hs-now">01</b> / <span id="hs-total">{{ str_pad(count($data['cms']['hero']['items']), 2, '0', STR_PAD_LEFT) }}</span></span>
            <p id="hs-text">{{ $data['cms']['hero']['items'][0]['name'] ?? '' }}</p>
          </div>
          <div class="hs-controls">
            <button class="hs-btn" id="hs-prev" aria-label="Gambar sebelumnya"><i class="bi bi-arrow-left"></i></button>
            <button class="hs-btn" id="hs-next" aria-label="Gambar berikutnya"><i class="bi bi-arrow-right"></i></button>
          </div>
        </div>
        <div class="hs-dots" id="hs-dots" role="tablist" aria-label="Pilih gambar"></div>
        <span class="sticker" aria-hidden="true">Badung,<br>soul of Bali</span>
      </div>
    </div>
  </section>

  <!-- ===== SCROLL 2: CERITA EKOSISTEM & KEARIFAN LOKAL ===== -->
  <section id="apa-itu-ekraf" data-menu="home">
    <div class="container">
      <div class="split">
        <figure class="ph arch tall reveal"><img src="{{ asset('assets/images/hero/ekraf.jpg') }}" alt="Aktivitas ekonomi kreatif Badung" loading="lazy" onerror="this.remove()"></figure>
        <div class="reveal">
          <h2>Cerita di Balik Gerakan Ekraf Badung</h2>
          <p class="lead">
            Ekonomi kreatif di Kabupaten Badung tumbuh dari kebiasaan masyarakatnya yang akrab dengan seni, kerajinan, kuliner, dan ruang perjumpaan wisata. Setiap karya lahir dari tangan-tangan terampil yang memadukan warisan budaya Bali dengan sentuhan zaman kini.
          </p>
          <ul class="points">
            <li><span class="dot sun"><i class="bi bi-lightbulb"></i></span><div><h3>Berawal dari Gagasan Lokal</h3><p>Pelaku kreatif di desa dan kelurahan mengubah ide sederhana menjadi produk kriya, fesyen, kuliner, hingga konten digital yang berdaya saing.</p></div></li>
            <li><span class="dot leaf"><i class="bi bi-flower1"></i></span><div><h3>Menjaga Akar Budaya</h3><p>Nilai luhur seni tradisi dan kearifan lokal Badung tetap menjadi jiwa utama di setiap proses penciptaan karya.</p></div></li>
            <li><span class="dot sky"><i class="bi bi-graph-up-arrow"></i></span><div><h3>Tumbuh Bersama Komunitas</h3><p>Melalui kolaborasi lintas subsektor, para pelaku usaha saling belajar, berbagi peluang, dan membuka jalan menuju pasar yang lebih luas.</p></div></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SCROLL 3: VIDEO PROFIL EKRAF BADUNG ===== -->
  <section id="video-ekraf" class="band-sage" data-menu="home">
    <div class="container">
      <div class="section-head reveal">
        <div>
          <span class="eyebrow">Video Profil</span>
          <h2>Mengenal Ekraf Badung Lebih Dekat</h2>
          <p class="lead">Saksikan kisah singkat perjalanan, semangat kolaborasi, dan ragam karya pelaku ekonomi kreatif di Kabupaten Badung.</p>
        </div>
      </div>
      <div class="video-showcase reveal">
        <div class="video-frame">
          <iframe
            width="560"
            height="315"
            src="https://www.youtube.com/embed/i5FIB4lJ4Nk?si=e81umNkNPwHytU0V"
            title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin"
            allowfullscreen
            loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </section>
@endsection
