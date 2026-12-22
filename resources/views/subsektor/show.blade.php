@extends('layouts.public')

@section('title', $subsektor['name'].' — Subsektor Ekonomi Kreatif | Ekraf Badung')
@section('meta_description', $subsektor['ringkasan'].' Pelajari ruang lingkup, contoh usaha, dan peran subsektor '.$subsektor['name'].' dalam ekonomi kreatif Kabupaten Badung serta daftarkan UMKM-mu.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/subsektor.css') }}?v=2">
@endpush

@section('content')
  <div class="sub-page" data-menu="ekosistem">
    <div class="sub-back-bar">
      <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <a href="{{ route('ekosistem.pelaku') }}" class="sub-back-btn">
          <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Semua Subsektor
        </a>
        <nav class="sub-breadcrumb" aria-label="Breadcrumb">
          <a href="{{ route('home') }}">Beranda</a>
          <i class="bi bi-chevron-right" aria-hidden="true"></i>
          <a href="{{ route('ekosistem.pelaku') }}">Ekosistem Ekraf</a>
          <i class="bi bi-chevron-right" aria-hidden="true"></i>
          <span aria-current="page">{{ $subsektor['name'] }}</span>
        </nav>
      </div>
    </div>

    <header class="sub-hero">
      <div class="container">
        <div class="sub-hero-inner">
          <div class="sub-hero-icon" aria-hidden="true">{!! $subsektor['ico'] !!}</div>
          <div class="sub-hero-copy">
            <span class="sub-badge"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Subsektor Ekonomi Kreatif</span>
            <h1>{{ $subsektor['name'] }}</h1>
            <p class="sub-ringkasan">{{ $subsektor['ringkasan'] }}</p>
            <a href="#daftar-umkm" class="btn btn-sun sub-hero-cta">
              <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i> Daftarkan UMKM {{ $subsektor['name'] }}
            </a>
          </div>
        </div>
      </div>
    </header>

    <div class="container sub-editorial">
      <div class="sub-article">
        <section id="pengertian" class="sub-block">
          <span class="sub-block-kicker">01 / Pengertian</span>
          <h2>Apa itu {{ $subsektor['name'] }}?</h2>
          <p>{{ $subsektor['pengertian'] }}</p>
        </section>

        <section id="ruang-lingkup" class="sub-block">
          <span class="sub-block-kicker">02 / Ruang Lingkup</span>
          <h2>Ruang Lingkup &amp; Contoh Usaha</h2>
          <p class="sub-block-intro">Berikut bidang usaha dan karya yang termasuk dalam subsektor {{ $subsektor['name'] }}:</p>
          <ul class="sub-scope-list">
            @foreach($subsektor['ruang_lingkup'] as $item)
              <li><span class="sub-check" aria-hidden="true"><i class="bi bi-check-lg"></i></span><span>{{ $item }}</span></li>
            @endforeach
          </ul>
        </section>

        <section id="peran" class="sub-block">
          <span class="sub-block-kicker">03 / Kontribusi Daerah</span>
          <h2>Peran &amp; Potensi di Ekraf Badung</h2>
          <p>{{ $subsektor['peran'] }}</p>
          <div class="sub-callout">
            <i class="bi bi-lightbulb-fill" aria-hidden="true"></i>
            <span>Setiap usaha yang terdaftar akan masuk dalam direktori resmi dan dapat diikutsertakan dalam kurasi program serta kegiatan Ekraf Badung.</span>
          </div>
        </section>
      </div>

      <aside class="sub-aside" aria-label="Ringkasan subsektor">
        <div class="sub-aside-card">
          <div class="sub-aside-head">
            <span class="sub-aside-ico" aria-hidden="true">{!! $subsektor['ico'] !!}</span>
            <div>
              <small>Ringkasan Subsektor</small>
              <strong>{{ $subsektor['name'] }}</strong>
            </div>
          </div>
          <nav class="sub-aside-nav" aria-label="Daftar isi">
            <a href="#pengertian"><i class="bi bi-book" aria-hidden="true"></i> Apa itu {{ $subsektor['name'] }}</a>
            <a href="#ruang-lingkup"><i class="bi bi-list-check" aria-hidden="true"></i> Ruang Lingkup &amp; Contoh Usaha</a>
            <a href="#peran"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i> Peran &amp; Potensi di Badung</a>
            <a href="#daftar-umkm"><i class="bi bi-person-plus" aria-hidden="true"></i> Daftarkan UMKM</a>
          </nav>
          <a href="#daftar-umkm" class="btn btn-forest w-100 sub-aside-cta">Daftarkan Sekarang <i class="bi bi-arrow-down-right ms-1" aria-hidden="true"></i></a>
        </div>

        <div class="sub-aside-links">
          <span class="sub-aside-links-title">Jelajahi subsektor lain</span>
          @if($prev)
            <a href="{{ route('subsektor.show', $prev['slug'] ?? \Illuminate\Support\Str::slug($prev['name'])) }}" class="sub-adj-link"><i class="bi bi-arrow-left" aria-hidden="true"></i><span><small>Sebelumnya</small><b>{{ $prev['name'] }}</b></span></a>
          @endif
          @if($next)
            <a href="{{ route('subsektor.show', $next['slug'] ?? \Illuminate\Support\Str::slug($next['name'])) }}" class="sub-adj-link sub-adj-next"><span><small>Berikutnya</small><b>{{ $next['name'] }}</b></span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          @endif
        </div>
      </aside>
    </div>

    <section id="daftar-umkm" class="sub-cta">
      <div class="container">
        <div class="sub-cta-head">
          <span class="eyebrow">Langkah Berikutnya</span>
          <h2>Apakah usahamu bergerak di bidang {{ $subsektor['name'] }}? Daftarkan sekarang!</h2>
          <p>Isi formulir di bawah ini untuk bergabung dengan direktori pelaku usaha Ekraf Badung. Subsektor <b>{{ $subsektor['name'] }}</b> sudah terpilih otomatis dan tetap dapat diubah sesuai bidang usahamu.</p>
        </div>
        <div class="row justify-content-center">
          <div class="col-12 col-lg-9 col-xl-8">
            @include('partials.daftar-umkm-form', [
              'prefillKategori' => $subsektor['name'],
              'isGuestPublic' => true,
              'adalahAdmin' => auth()->check() && auth()->user()->isAdmin(),
            ])
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/register.js') }}?v=5"></script>
@endpush
