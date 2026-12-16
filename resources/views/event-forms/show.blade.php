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
    <div class="event-form-brandbar"><span class="event-form-mark"><i class="bi bi-stars"></i></span><span>Ekraf Badung</span><span class="event-form-brand-dot"></span><span>Agenda Kegiatan</span></div>
    <div class="event-form-card card">
      <div class="event-form-card-head">
        @if($eventForm->agenda && $eventForm->agenda->imageUrl())
          <div class="mb-3 overflow-hidden rounded-3 border bg-light shadow-sm" style="height: 105px;">
            <img src="{{ $eventForm->agenda->imageUrl() }}" alt="{{ $eventForm->agenda->nama }}" class="w-100 h-100" style="object-fit: cover;">
          </div>
        @endif
        <span class="event-form-event-badge"><i class="bi bi-calendar-event"></i> {{ $eventForm->agenda->nama }}</span>
        <h1>{{ $eventForm->title }}</h1>
        @if($eventForm->description)<p>{{ $eventForm->description }}</p>@endif
        <div class="event-form-progress" aria-label="Alur pendaftaran"><span class="active"><b>1</b> Isi formulir</span><i class="bi bi-arrow-right"></i><span><b>2</b> Terkirim</span></div>
      </div>
      @if($errors->any())<div class="alert alert-danger mx-4 mt-4 mb-0"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      
      @guest
        @if(auth()->user()?->isAdmin())
          {{-- Admin melihat informasi formulir dan tombol aksi admin --}}
          <div class="p-4 bg-light-subtle border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div>
                <span class="badge text-bg-success mb-1">Mode Administrator</span>
                <h3 class="h6 mb-0 text-dark">Anda sedang melihat formulir event ini sebagai Administrator.</h3>
              </div>
              <div class="d-flex gap-2">
                <a href="{{ route('admin.event-forms.edit', $eventForm) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit Formulir</a>
                <a href="{{ route('admin.event-forms.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-list-ul"></i> Daftar Formulir</a>
              </div>
            </div>
          </div>
        @else
          <div class="event-form-login-note"><i class="bi bi-person-lock"></i><div><b>Masuk untuk mendaftar</b><span>Silakan masuk ke akun pelaku usaha terlebih dahulu agar dapat memilih UMKM dan mengirim pendaftaran.</span></div><a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" class="btn btn-sun btn-sm">Masuk</a></div>
        @endif
      @else
        @php
          $user = auth()->user();
          $isAdmin = $user->isAdmin();
          $allUmkms = $user->umkms;
          $approvedUmkms = $umkms; // already filtered in controller
          $pendingUmkms = $allUmkms->where('status', 'pending');
          $rejectedUmkms = $allUmkms->where('status', 'rejected');
        @endphp

        @if($isAdmin)
          {{-- Admin melihat pratinjau interaktif tanpa batasan UMKM --}}
          <div class="p-3 bg-success-subtle text-success-emphasis border-bottom d-flex justify-content-between align-items-center">
            <div class="small fw-semibold"><i class="bi bi-shield-check me-1"></i> Mode Admin: Anda dapat menguji pratinjau form ini. Pengiriman data dinonaktifkan untuk admin.</div>
            <a href="{{ route('admin.event-forms.edit', $eventForm) }}" class="btn btn-xs btn-outline-success bg-white">Edit Form</a>
          </div>
          <form method="POST" action="#" class="event-form-public" onsubmit="event.preventDefault(); alert('Mode admin: Pengiriman formulir simulasi berhasil.');">
            <div class="event-form-section">
              <div class="event-form-section-title"><span>01</span><div><h2>Data UMKM (Simulasi Admin)</h2><p>Pilih UMKM untuk simulasi pengisian.</p></div></div>
              <label class="form-label req" for="event-umkm">Pilih UMKM</label>
              <select id="event-umkm" name="umkm_id" class="form-select form-select-lg" required>
                <option value="">Pilih UMKM (Simulasi)</option>
                @foreach(\App\Models\Umkm::where('status', 'approved')->limit(20)->get() as $u)
                  <option value="{{ $u->id }}">{{ $u->nama_brand }} — {{ $u->nama_pelaku }}</option>
                @endforeach
              </select>
            </div>
            @include('event-forms._fields', ['eventForm' => $eventForm])
            <div class="event-form-submit">
              <p><i class="bi bi-shield-check"></i> Simulasi pengisian formulir admin.</p>
              <button type="button" onclick="alert('Simulasi pengiriman berhasil!')" class="btn btn-success btn-lg"><i class="bi bi-check2-all"></i> Simulasi Kirim</button>
            </div>
          </form>
        @elseif($approvedUmkms->isEmpty())
          {{-- Belum ada UMKM approved --}}
          <div class="event-form-status-block">
            @if($allUmkms->isEmpty())
              {{-- Belum punya UMKM sama sekali --}}
              <div class="alert alert-warning d-flex align-items-start gap-3 mx-4 mt-4 mb-4">
                <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                <div>
                  <h3 class="h5 mb-2">Anda Belum Mendaftarkan UMKM</h3>
                  <p class="mb-3">Untuk dapat mengikuti event <strong>{{ $eventForm->agenda->nama }}</strong>, Anda wajib mendaftarkan profil UMKM terlebih dahulu melalui formulir pendaftaran UMKM.</p>
                  <a href="{{ route('umkm.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Daftarkan UMKM Sekarang</a>
                </div>
              </div>
            @elseif($pendingUmkms->isNotEmpty())
              {{-- Ada UMKM pending --}}
              <div class="alert alert-info d-flex align-items-start gap-3 mx-4 mt-4 mb-4">
                <i class="bi bi-clock-history fs-3"></i>
                <div>
                  <h3 class="h5 mb-2">Data UMKM Sedang Menunggu Validasi Admin</h3>
                  <p class="mb-3">UMKM Anda telah terdaftar dan sedang dalam proses validasi oleh administrator. Anda dapat mengikuti event <strong>{{ $eventForm->agenda->nama }}</strong> setelah UMKM Anda disetujui.</p>
                  <div class="mb-3">
                    <strong>UMKM yang sedang divalidasi:</strong>
                    <ul class="mt-2 mb-0">
                      @foreach($pendingUmkms as $umkm)
                        <li><strong>{{ $umkm->nama_brand }}</strong> ({{ $umkm->nama_pelaku }}) - <span class="badge text-bg-warning">Menunggu Validasi</span></li>
                      @endforeach
                    </ul>
                  </div>
                  <a href="{{ route('umkm.index') }}" class="btn btn-outline-primary"><i class="bi bi-list-ul"></i> Lihat Data UMKM Saya</a>
                </div>
              </div>
            @elseif($rejectedUmkms->isNotEmpty())
              {{-- Ada UMKM rejected --}}
              <div class="alert alert-danger d-flex align-items-start gap-3 mx-4 mt-4 mb-4">
                <i class="bi bi-x-circle-fill fs-3"></i>
                <div>
                  <h3 class="h5 mb-2">Data UMKM Ditolak oleh Admin</h3>
                  <p class="mb-3">UMKM Anda telah ditolak oleh administrator. Silakan perbaiki data UMKM sesuai catatan admin agar dapat mengikuti event <strong>{{ $eventForm->agenda->nama }}</strong>.</p>
                  <div class="mb-3">
                    @foreach($rejectedUmkms as $umkm)
                      <div class="card border-danger mb-2">
                        <div class="card-body p-3">
                          <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong>{{ $umkm->nama_brand }}</strong>
                            <span class="badge text-bg-danger">Ditolak</span>
                          </div>
                          <div class="small text-muted mb-2"><strong>Alasan Penolakan:</strong></div>
                          <div class="p-2 bg-light border rounded">{{ $umkm->catatan_admin ?: 'Tidak ada catatan dari admin.' }}</div>
                          <div class="mt-2">
                            <a href="{{ route('umkm.edit', $umkm) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Perbaiki Data UMKM</a>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            @else
              {{-- Edge case: tidak ada approved, pending, atau rejected (seharusnya tidak terjadi) --}}
              <div class="alert alert-secondary mx-4 mt-4 mb-4">
                <p class="mb-0">Anda belum memiliki UMKM yang dapat digunakan untuk mendaftar event ini. <a href="{{ route('umkm.create') }}">Daftarkan UMKM</a></p>
              </div>
            @endif
          </div>
        @else
          {{-- User punya UMKM approved, tampilkan form --}}
          <form method="POST" action="{{ route('event-forms.store', $eventForm) }}" class="event-form-public" id="publicEventForm" enctype="multipart/form-data">
            @csrf
            <div class="event-form-section">
              <div class="event-form-section-title"><span>01</span><div><h2>Data UMKM</h2><p>Pilih UMKM yang akan mengikuti kegiatan.</p></div></div>
              <label class="form-label req" for="event-umkm">Daftarkan sebagai UMKM</label>
              <select id="event-umkm" name="umkm_id" class="form-select form-select-lg @error('umkm_id') is-invalid @enderror" required>
                <option value="">Pilih UMKM Anda</option>
                @foreach($approvedUmkms as $umkm)
                  <option value="{{ $umkm->id }}" @selected(old('umkm_id') == $umkm->id)>{{ $umkm->nama_brand }} — {{ $umkm->nama_pelaku }}</option>
                @endforeach
              </select>
              @error('umkm_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              <div class="form-text"><i class="bi bi-info-circle"></i> Hanya UMKM milik akun Anda yang sudah disetujui admin yang tampil di sini.</div>
              
              @if($pendingUmkms->isNotEmpty() || $rejectedUmkms->isNotEmpty())
                <div class="alert alert-light border mt-3 small">
                  <strong><i class="bi bi-info-circle"></i> Informasi UMKM Lainnya:</strong>
                  @if($pendingUmkms->isNotEmpty())
                    <div class="mt-2">UMKM sedang menunggu validasi: <strong>{{ $pendingUmkms->pluck('nama_brand')->join(', ') }}</strong></div>
                  @endif
                  @if($rejectedUmkms->isNotEmpty())
                    <div class="mt-2">UMKM yang ditolak: <strong>{{ $rejectedUmkms->pluck('nama_brand')->join(', ') }}</strong> - <a href="{{ route('umkm.index') }}">perbaiki data</a></div>
                  @endif
                </div>
              @endif
            </div>
            @include('event-forms._fields', ['eventForm' => $eventForm])
            <div class="event-form-submit">
              <p><i class="bi bi-shield-check"></i> Data Anda digunakan untuk keperluan pendaftaran kegiatan {{ $eventForm->agenda->nama }}.</p>
              <button class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Kirim Pendaftaran</button>
            </div>
          </form>
        @endif
      @endguest
    </div>
  </div>
</div>
@endsection
