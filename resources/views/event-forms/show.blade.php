@extends('layouts.app')
@section('title', $eventForm->title)
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/event-form.css') }}">
@endpush
@section('body-class', 'event-form-body')
@section('main-class', 'event-form-main pb-5')
@section('content')
<div class="event-form-page container py-4 py-lg-5">
  <div class="event-form-shell mx-auto">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home') }}#event" class="text-decoration-none text-muted">Agenda Kegiatan</a></li>
        <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">{{ $eventForm->title }}</li>
      </ol>
    </nav>

    <div class="event-form-brandbar">
      <span class="event-form-mark"><i class="bi bi-stars"></i></span>
      <span>Ekraf Badung</span>
      <span class="event-form-brand-dot"></span>
      <span>Agenda Kegiatan</span>
    </div>

    <div class="event-form-card card shadow-sm border-0 rounded-4">
      <div class="event-form-card-head p-4 pb-3 border-bottom">
        @if($eventForm->agenda && $eventForm->agenda->imageUrl())
          <div class="mb-3 overflow-hidden rounded-3 border bg-light shadow-sm" style="height: 120px;">
            <img src="{{ $eventForm->agenda->imageUrl() }}" alt="{{ $eventForm->agenda->nama }}" class="w-100 h-100 object-fit-cover">
          </div>
        @endif
        <span class="badge rounded-pill text-bg-success mb-2 px-3 py-2"><i class="bi bi-calendar-event me-1"></i> {{ $eventForm->agenda->nama }}</span>
        <h1 class="h3 fw-bold text-dark mt-1">{{ $eventForm->title }}</h1>
        @if($eventForm->description)<p class="text-muted mt-2 mb-0">{{ $eventForm->description }}</p>@endif
        <div class="event-form-progress mt-3 pt-2" aria-label="Alur pendaftaran">
          <span class="active"><b>1</b> Isi Formulir</span>
          <i class="bi bi-arrow-right"></i>
          <span><b>2</b> Bukti Terkirim</span>
        </div>
      </div>

      @if($errors->any())
        <div class="alert alert-danger mx-4 mt-4 mb-0 rounded-3">
          <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Perhatian:</div>
          <ul class="mb-0 small ps-3">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @auth
        @php
          $user = auth()->user();
          $isAdmin = $user->isAdmin();
          $approvedUmkms = $umkms;
          $allUmkms = $user->umkms;
          $pendingUmkms = $allUmkms->where('status', 'pending');
          $rejectedUmkms = $allUmkms->where('status', 'rejected');
        @endphp

        @if($isAdmin)
          <div class="p-3 bg-success-subtle text-success-emphasis border-bottom d-flex justify-content-between align-items-center">
            <div class="small fw-semibold"><i class="bi bi-shield-check me-1"></i> Mode Admin: Anda dapat menguji pratinjau form ini.</div>
            <a href="{{ route('admin.event-forms.edit', $eventForm) }}" class="btn btn-xs btn-outline-success bg-white">Edit Form</a>
          </div>
          <form method="POST" action="#" class="event-form-public p-4" onsubmit="event.preventDefault(); alert('Mode admin: Pengiriman formulir simulasi berhasil.');">
            <div class="event-form-section mb-4">
              <div class="event-form-section-title d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-success rounded-circle p-2">01</span>
                <div>
                  <h2 class="h5 mb-0 fw-bold">Data Pendaftar (Simulasi Admin)</h2>
                  <p class="small text-muted mb-0">Pilih UMKM untuk simulasi pengisian.</p>
                </div>
              </div>
              <label class="form-label req" for="event-umkm">Pilih UMKM</label>
              <select id="event-umkm" name="umkm_id" class="form-select form-select-lg" required>
                <option value="">Pilih UMKM (Simulasi)</option>
                @foreach(\App\Models\Umkm::where('status', 'approved')->limit(20)->get() as $u)
                  <option value="{{ $u->id }}">{{ $u->nama_brand }} — {{ $u->nama_pelaku }}</option>
                @endforeach
              </select>
            </div>
            @include('event-forms._fields', ['eventForm' => $eventForm])
            <div class="event-form-submit text-end mt-4 pt-3 border-top">
              <button type="button" onclick="alert('Simulasi pengiriman berhasil!')" class="btn btn-success btn-lg px-5"><i class="bi bi-check2-all me-1"></i> Simulasi Kirim</button>
            </div>
          </form>
        @else
          {{-- User terautentikasi (Pelaku Usaha / Tim / Sekretaris) --}}
          <form method="POST" action="{{ route('event-forms.store', $eventForm) }}" class="event-form-public p-4" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="event-form-section mb-4">
              <div class="event-form-section-title d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-success rounded-circle p-2">01</span>
                <div>
                  <h2 class="h5 mb-0 fw-bold">Pilih UMKM Terdaftar</h2>
                  <p class="small text-muted mb-0">Pilih UMKM milik akun Anda yang sudah disetujui untuk mengikuti event.</p>
                </div>
              </div>

              @if($approvedUmkms->isNotEmpty())
                <label class="form-label req" for="event-umkm">UMKM Anda yang Disetujui</label>
                <select id="event-umkm" name="umkm_id" class="form-select form-select-lg @error('umkm_id') is-invalid @enderror" required>
                  <option value="">— Pilih UMKM —</option>
                  @foreach($approvedUmkms as $umkm)
                    <option value="{{ $umkm->id }}" @selected(old('umkm_id') == $umkm->id)>{{ $umkm->nama_brand }} ({{ $umkm->nama_pelaku }} - Kec. {{ $umkm->kecamatan }})</option>
                  @endforeach
                </select>
                @error('umkm_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text mt-1"><i class="bi bi-info-circle text-success me-1"></i> Hanya UMKM berstatus <b>Disetujui</b> yang dapat dipilih.</div>
              @else
                <div class="alert alert-warning mb-0">
                  <h4 class="h6 fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Belum ada UMKM yang disetujui</h4>
                  <p class="small mb-2">Anda memerlukan profil UMKM yang telah disetujui admin untuk mendaftar event ini.</p>
                  <a href="{{ route('umkm.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i> Daftarkan UMKM Baru</a>
                </div>
                <input type="hidden" name="umkm_id" value="">
              @endif
            </div>

            @include('event-forms._fields', ['eventForm' => $eventForm])

            <div class="event-form-submit text-end mt-4 pt-3 border-top">
              <button type="submit" class="btn btn-primary btn-lg px-5"><i class="bi bi-send me-1"></i> Kirim Pendaftaran</button>
            </div>
          </form>
        @endif
      @else
        {{-- Guest (Publik tanpa login): Alur Satu Halaman Ramah Usia 30+ --}}
        <form method="POST" action="{{ route('event-forms.store', $eventForm) }}" class="event-form-public p-4" enctype="multipart/form-data" novalidate>
          @csrf
          
          <div class="event-form-section mb-4">
            <div class="event-form-section-title d-flex align-items-center gap-2 mb-3">
              <span class="badge bg-success rounded-circle p-2">01</span>
              <div>
                <h2 class="h5 mb-0 fw-bold">Informasi Pendaftar</h2>
                <p class="small text-muted mb-0">Silakan lengkapi data diri atau usaha Anda di bawah ini.</p>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label req fw-semibold">Tipe Pendaftar</label>
                <div class="d-flex gap-4">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="applicant_type" id="type_pelaku" value="pelaku_usaha" @checked(old('applicant_type', 'pelaku_usaha') === 'pelaku_usaha')>
                    <label class="form-check-label fw-medium" for="type_pelaku">Pelaku Usaha / UMKM</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="applicant_type" id="type_komunitas" value="komunitas" @checked(old('applicant_type') === 'komunitas')>
                    <label class="form-check-label fw-medium" for="type_komunitas">Komunitas / Perorangan</label>
                  </div>
                </div>
                @error('applicant_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
              </div>

              <div class="col-md-6">
                <label for="applicant_name" class="form-label req fw-semibold">Nama Lengkap</label>
                <input id="applicant_name" type="text" name="applicant_name" value="{{ old('applicant_name') }}" class="form-control @error('applicant_name') is-invalid @enderror" placeholder="Contoh: I Wayan Sudiana" required>
                @error('applicant_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="col-md-6">
                <label for="applicant_email" class="form-label req fw-semibold">Email Aktif</label>
                <input id="applicant_email" type="email" name="applicant_email" value="{{ old('applicant_email') }}" class="form-control @error('applicant_email') is-invalid @enderror" placeholder="nama@email.com" required>
                <div class="form-text small">Email ini akan digunakan untuk pengaktifan akun otomatis jika lolos kurasi.</div>
                @error('applicant_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>

              <div class="col-md-6">
                <label for="applicant_phone" class="form-label req fw-semibold">Nomor WhatsApp Aktif</label>
                <input id="applicant_phone" type="tel" inputmode="tel" name="applicant_phone" value="{{ old('applicant_phone') }}" class="form-control @error('applicant_phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
                @error('applicant_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
          </div>

          @include('event-forms._fields', ['eventForm' => $eventForm])

          <div class="event-form-submit text-end mt-4 pt-3 border-top">
            <p class="text-muted small text-start float-md-start mb-2 mb-md-0"><i class="bi bi-shield-check text-success"></i> Data Anda aman dan terverifikasi untuk kurasi event Ekraf Badung.</p>
            <button type="submit" class="btn btn-primary btn-lg px-5"><i class="bi bi-send me-1"></i> Kirim Pendaftaran</button>
          </div>
        </form>
      @endauth
    </div>
  </div>
</div>
@endsection
