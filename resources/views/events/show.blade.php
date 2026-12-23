@extends('layouts.public')

@section('title', $agenda->nama . ' — Agenda Kegiatan Ekraf Badung')
@section('meta_description', $agenda->deskripsi ?: 'Detail kegiatan ' . $agenda->nama . ', ketentuan UMKM, daftar peserta, dan pendaftaran tanpa login di Ekraf Badung.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/event-form.css') }}">
@endpush

@php
  $banner = $agenda->coverImageUrl() ?: asset('assets/images/event/event-1.jpg');
@endphp
@section('og_image', $banner)

@section('content')
  @php
    $formStatus = $form?->isPublished() ? 'Pendaftaran Dibuka' : 'Pendaftaran Belum Dibuka';
  @endphp

  <section class="event-detail-hero">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
          <li class="breadcrumb-item"><a href="{{ route('home') }}#event" class="text-decoration-none">Agenda Kegiatan</a></li>
          <li class="breadcrumb-item active fw-semibold" aria-current="page">{{ $agenda->nama }}</li>
        </ol>
      </nav>

      <div class="event-detail-banner overflow-hidden rounded-4 shadow-sm">
        <img src="{{ $banner }}" alt="{{ $agenda->nama }}" class="w-100 h-100 object-fit-cover" onerror="this.style.visibility='hidden'">
        <div class="event-detail-banner-shade"></div>
        <div class="event-detail-banner-copy">
          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge rounded-pill {{ $scheduleStatus['class'] }} px-3 py-2"><i class="bi bi-broadcast me-1"></i> {{ $scheduleStatus['label'] }}</span>
            @if($agenda->kategori)<span class="badge rounded-pill bg-light text-dark px-3 py-2"><i class="bi bi-tag me-1"></i> {{ $agenda->kategori }}</span>@endif
            <span class="badge rounded-pill bg-warning text-dark px-3 py-2"><i class="bi bi-ui-checks-grid me-1"></i> {{ $formStatus }}</span>
          </div>
          <h1 class="event-detail-title">{{ $agenda->nama }}</h1>
          <div class="event-detail-quick d-flex flex-wrap gap-3 mt-3">
            <span><i class="bi bi-calendar-event me-2"></i> {{ $agenda->scheduleLabel() }}</span>
            @if($agenda->jam)<span><i class="bi bi-clock me-2"></i> {{ $agenda->jam }}</span>@endif
            @if($agenda->lokasi)<span><i class="bi bi-geo-alt me-2"></i> {{ $agenda->lokasi }}</span>@endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="event-detail-body">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <article class="event-detail-panel reveal">
            <span class="event-detail-eyebrow">Detail Kegiatan</span>
            <h2>{{ $agenda->nama }}</h2>
            @if($agenda->deskripsi)
              <div class="event-detail-description">{!! nl2br(e($agenda->deskripsi)) !!}</div>
            @else
              <p class="text-muted mb-0">Informasi lengkap kegiatan ini akan diumumkan lebih lanjut oleh panitia Ekraf Badung.</p>
            @endif

            @if($form?->description)
              <div class="event-detail-note mt-4">
                <i class="bi bi-info-circle-fill me-2"></i>
                <span>{{ $form->description }}</span>
              </div>
            @endif
          </article>

          <article class="event-detail-panel reveal mt-4" id="ketentuan-umkm">
            <span class="event-detail-eyebrow">Syarat &amp; Ketentuan</span>
            <h2>Ketentuan UMKM untuk Event Ini</h2>
            <p class="text-muted small mb-3">Sebelum mengisi formulir pendaftaran, pastikan UMKM Anda memenuhi ketentuan berikut.</p>
            <ol class="event-ketentuan-list">
              @foreach($agenda->ketentuanUmkmList() as $ketentuan)
                <li><span class="event-ketentuan-icon"><i class="bi bi-check-lg"></i></span><span>{{ $ketentuan }}</span></li>
              @endforeach
            </ol>
          </article>
        </div>

        <div class="col-lg-4">
          <aside class="event-detail-panel event-detail-summary reveal">
            <span class="event-detail-eyebrow">Informasi Singkat</span>
            <h2 class="h5 mb-3">Ringkasan Event</h2>
            <ul class="event-summary-list">
              <li><i class="bi bi-calendar3"></i><div><small>Tanggal</small><strong>{{ $agenda->scheduleLabel() }}</strong></div></li>
              <li><i class="bi bi-clock"></i><div><small>Waktu</small><strong>{{ $agenda->jam ?: 'Belum diatur' }}</strong></div></li>
              <li><i class="bi bi-geo-alt"></i><div><small>Lokasi</small><strong>{{ $agenda->lokasi ?: 'Kabupaten Badung' }}</strong></div></li>
              <li><i class="bi bi-people"></i><div><small>Target Peserta</small><strong>{{ $agenda->peserta ?: 'Pelaku UMKM Ekraf Badung' }}</strong></div></li>
              <li><i class="bi bi-person-check"></i><div><small>UMKM Terdaftar</small><strong>{{ $participants->count() }} UMKM</strong></div></li>
            </ul>
            @if($agenda->tautan)
              <a href="{{ $agenda->tautan }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100 mt-3">
                <i class="bi bi-box-arrow-up-right me-1"></i> Tautan Event
              </a>
            @endif
            <a href="#daftar-umkm" class="btn btn-forest w-100 mt-2">
              <i class="bi bi-ui-checks-grid me-1"></i> Daftarkan UMKM
            </a>
          </aside>
        </div>
      </div>

      <article class="event-detail-panel reveal mt-4" id="peserta-terdaftar">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
          <div>
            <span class="event-detail-eyebrow">Daftar Peserta Publik</span>
            <h2>UMKM yang Sudah Terdaftar</h2>
            <p class="text-muted small mb-0">Berikut daftar UMKM / peserta yang telah disetujui mengikuti kegiatan ini.</p>
          </div>
          <div class="event-participant-counter">
            <b>{{ $participants->count() }}</b>
            <span>UMKM Terdaftar</span>
          </div>
        </div>

        @if($participants->isNotEmpty())
          <div class="event-participant-grid">
            @foreach($participants as $index => $participant)
              <div class="event-participant-item">
                <div class="event-participant-avatar">
                  @if($participant['image'])
                    <img src="{{ $participant['image'] }}" alt="{{ $participant['name'] }}" loading="lazy">
                  @else
                    <i class="bi bi-shop"></i>
                  @endif
                </div>
                <div class="min-w-0">
                  <b>{{ $participant['name'] }}</b>
                  <span>{{ $participant['category'] ?: $participant['type'] }}@if($participant['location']) · {{ $participant['location'] }}@endif</span>
                </div>
                <span class="event-participant-no">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
              </div>
            @endforeach
          </div>
        @else
          <div class="event-participant-empty">
            <i class="bi bi-people fs-2 d-block mb-2"></i>
            <p class="mb-0">Belum ada UMKM yang terdaftar pada kegiatan ini. Jadilah yang pertama mendaftar!</p>
          </div>
        @endif

        @if($pendingCount > 0)
          <p class="text-muted small mt-3 mb-0"><i class="bi bi-hourglass-split me-1"></i> {{ $pendingCount }} pengajuan lain sedang menunggu verifikasi kurasi admin.</p>
        @endif
      </article>
    </div>
  </section>

  <section class="event-detail-register band-sage" id="daftar-umkm">
    <div class="container">
      <div class="section-head reveal mx-auto text-center">
        <span class="eyebrow">Pendaftaran Peserta</span>
        <h2>Daftarkan UMKM ke {{ $agenda->nama }}</h2>
        <p class="lead mx-auto">Isi formulir di bawah ini tanpa perlu login. Formulir disesuaikan dengan ketentuan agenda yang sedang berlangsung.</p>
      </div>

      @if($form)
        <div class="event-form-shell mx-auto">
          <div class="event-form-card card shadow-sm border-0 rounded-4">
            <div class="event-form-card-head p-4 pb-3 border-bottom">
              <span class="badge rounded-pill text-bg-success mb-2 px-3 py-2"><i class="bi bi-calendar-event me-1"></i> {{ $agenda->nama }}</span>
              <h3 class="h4 fw-bold text-dark mt-1">{{ $form->title }}</h3>
              @if($form->description)<p class="text-muted mt-2 mb-0">{{ $form->description }}</p>@endif
              @if($publishedForms->count() > 1)
                <div class="mt-3">
                  <label for="event-form-select" class="form-label small fw-semibold mb-1">Pilih formulir pendaftaran</label>
                  <select id="event-form-select" class="form-select form-select-sm" onchange="if(this.value) window.location.href = this.value;">
                    @foreach($publishedForms as $option)
                      <option value="{{ route('events.show', ['agenda' => $agenda, 'form' => $option->id]) }}" @selected($option->id === $form->id)>{{ $option->title }} ({{ $option->fields->count() }} pertanyaan)</option>
                    @endforeach
                  </select>
                </div>
              @endif
              <div class="event-form-progress mt-3 pt-2" aria-label="Alur pendaftaran">
                <span class="active"><b>1</b> Isi Formulir</span>
                <i class="bi bi-arrow-right"></i>
                <span><b>2</b> Bukti Terkirim</span>
              </div>
            </div>

            @include('event-forms._public-form', ['eventForm' => $form, 'agenda' => $agenda])
          </div>
        </div>
      @else
        <div class="event-form-shell mx-auto">
          <div class="alert alert-info rounded-4 p-4 mb-0 text-center">
            <i class="bi bi-info-circle-fill fs-3 d-block mb-2"></i>
            <strong>Formulir pendaftaran belum dibuka.</strong>
            <p class="small text-muted mb-0 mt-1">Panitia belum menambahkan formulir pendaftaran untuk event ini. Silakan pantau kembali halaman ini.</p>
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
