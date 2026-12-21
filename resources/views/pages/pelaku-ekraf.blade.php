@extends('layouts.public')

@section('title', 'Pelaku Ekraf — Ekosistem Ekraf Badung')

@section('content')
  <section id="subsektor" class="band-sage" data-menu="ekosistem">
    <div class="container">
      <div class="section-head reveal d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
          <span class="eyebrow">Ekosistem Ekraf</span>
          <h2>Subsektor &amp; Direktori Pelaku Ekraf</h2>
          <p class="lead">Eksplorasi subsektor ekonomi kreatif dan direktori pelaku usaha UMKM Kabupaten Badung yang telah terkurasi.</p>
        </div>
        <a href="{{ auth()->check() ? route('umkm.create') : route('register') }}" class="btn btn-forest">
          <i class="bi bi-shop me-1" aria-hidden="true"></i> Daftarkan UMKM
        </a>
      </div>

      <div id="subsektor-grid" class="sticker-cloud" role="group" aria-label="Filter Subsektor Ekonomi Kreatif"></div>

      <div id="umkm" class="umkm-dir-wrap">
        <div class="umkm-filter">
          <input id="umkm-search" type="search" placeholder="Cari nama pelaku usaha, brand, atau kecamatan…" aria-label="Cari UMKM">
          <div id="umkm-active-bar" class="subsektor-active-bar">
            <span id="umkm-active-label">Menampilkan semua subsektor</span>
            <button type="button" id="umkm-reset-filter" class="btn-reset-sub" hidden><i class="bi bi-x-circle"></i> Tampilkan Semua</button>
          </div>
        </div>
        <div id="umkm-grid" class="cards">
          @if(empty($data['umkm']))
            <article class="card">
              <div class="card-body">
                <span class="badge bg-success-subtle text-success rounded-pill mb-2">Kriya &amp; Kerajinan</span>
                <h3>Studio Anyam Mengwi</h3>
                <p>Kerajinan anyaman bambu dan rotan modern khas Mengwi dengan sentuhan desain kontemporer.</p>
                <small class="text-muted"><i class="bi bi-geo-alt"></i> Mengwi, Badung</small>
              </div>
            </article>
            <article class="card">
              <div class="card-body">
                <span class="badge bg-success-subtle text-success rounded-pill mb-2">Kuliner</span>
                <h3>Dapur Kopi Petang</h3>
                <p>Pengolahan kopi arabika Petang dengan kemasan ramah lingkungan dan cita rasa autentik.</p>
                <small class="text-muted"><i class="bi bi-geo-alt"></i> Petang, Badung</small>
              </div>
            </article>
            <article class="card">
              <div class="card-body">
                <span class="badge bg-success-subtle text-success rounded-pill mb-2">Fesyen</span>
                <h3>Tenun Canggu Studio</h3>
                <p>Busana kasual berbahan tenun tradisional Bali yang dipadukan dengan potongan modern.</p>
                <small class="text-muted"><i class="bi bi-geo-alt"></i> Kuta Utara, Badung</small>
              </div>
            </article>
          @endif
        </div>
        <div id="umkm-pagination" class="umkm-pagination"></div>
      </div>
    </div>
  </section>
@endsection

@push('modals')
  <div class="modal" id="umkm-modal" hidden>
    <div class="m-backdrop" data-close></div>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="m-title">
      <button class="modal-close" data-close aria-label="Tutup detail"><i class="bi bi-x-lg"></i></button>
      <div class="m-media" id="m-media"></div>
      <div class="m-body" id="m-body"></div>
    </div>
  </div>
@endpush
