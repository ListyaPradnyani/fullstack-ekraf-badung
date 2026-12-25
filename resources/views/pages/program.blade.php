@extends('layouts.public')

@section('title', 'Program Kerja & Agenda — Ekraf Badung')
@section('meta_description', 'Temukan program kerja dan agenda kegiatan Komite Ekonomi Kreatif Kabupaten Badung.')

@section('content')
  @if($data['cmsVisibility']['program'])
  <section id="program" class="band-sage" data-menu="program">
    <div class="container">
      <div class="section-head reveal">
        <div>
          <span class="eyebrow">Program Kerja</span>
          <h2>{{ $data['cms']['program']['title'] }}</h2>
          <p class="lead">{{ $data['cms']['program']['subtitle'] }}</p>
        </div>
      </div>

      <!-- Program Kerja -->
      <div class="program-story-card reveal">
        <div class="program-story-copy">
          <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(11,74,56,0.12); color: #0b4a38; font-weight: 600;">Program Kerja</span>
          <h3>1. Program Goe Ekraf</h3>
          <p>
            Program Goe Ekraf menjadi pilar utama pendampingan pelaku ekonomi kreatif Kabupaten Badung untuk naik kelas secara berkelanjutan.
          </p>
          <a href="{{ route('program.go-ekraf') }}" class="btn btn-forest mt-2">
            Lihat Detail Program Goe Ekraf <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
          </a>
        </div>
        <div class="program-story-branches">
          <a href="{{ route('program.go-ekraf') }}#go-bisnis" class="branch-pill">
            <span class="branch-num">01</span>
            <div><strong>Go Bisnis</strong></div>
          </a>
          <a href="{{ route('program.go-ekraf') }}#go-digital" class="branch-pill">
            <span class="branch-num">02</span>
            <div><strong>Go Digital</strong></div>
          </a>
          <a href="{{ route('program.go-ekraf') }}#go-online" class="branch-pill">
            <span class="branch-num">03</span>
            <div><strong>Go Online</strong></div>
          </a>
          <a href="{{ route('program.go-ekraf') }}#go-global" class="branch-pill">
            <span class="branch-num">04</span>
            <div><strong>Go Global</strong></div>
          </a>
        </div>
      </div>

      <div id="nak-badung-creative-talks" class="program-story-card reveal" style="margin-top: 20px;">
        <div class="program-story-copy">
          <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(11,74,56,0.12); color: #0b4a38; font-weight: 600;">Program Kerja</span>
          <h3>2. Nak Badung Creative Talks</h3>
          <p>
            Ruang bincang kreatif untuk mempertemukan pelaku, komunitas, dan pemangku kepentingan Ekraf Badung dalam berbagi wawasan, inspirasi, dan kolaborasi.
          </p>
        </div>
      </div>

      <div id="program-grid" class="program-list"></div>
    </div>
  </section>
  @endif

  <section id="event" data-menu="program">
    <div class="container">
      <div class="section-head reveal">
        <div><h2>Agenda &amp; Kegiatan Ekraf Badung</h2><p class="lead">Jadwal pameran, festival, pelatihan, dan forum kolaborasi resmi yang diselenggarakan di Kabupaten Badung.</p></div>
      </div>
      <div id="event-grid" class="cards"></div>
    </div>
  </section>
@endsection

@push('modals')
  <div class="event-participants-modal" id="event-participants-modal" hidden aria-hidden="true">
    <div class="event-participants-backdrop" data-event-participants-close aria-hidden="true"></div>
    <div class="event-participants-box" role="dialog" aria-modal="true" aria-labelledby="event-participants-title" tabindex="-1">
      <button type="button" class="modal-close event-participants-close" data-event-participants-close aria-label="Tutup daftar UMKM"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
      <div class="event-participants-heading"><span class="tag">Mangucita</span><h2 id="event-participants-title">UMKM Peserta</h2><p>Daftar UMKM yang sudah bergabung dalam kegiatan ini.</p></div>
      <div class="event-participants-list" id="event-participants-list"></div>
    </div>
  </div>
@endpush
