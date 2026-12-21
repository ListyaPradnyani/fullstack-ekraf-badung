@extends('layouts.app')
@section('title', 'Pendaftaran Berhasil')
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/event-form.css') }}">
@endpush
@section('body-class', 'event-form-body')
@section('main-class', 'event-form-main pb-5')
@section('content')
<div class="event-form-page container py-4 py-lg-5">
  <div class="event-form-shell mx-auto" style="max-width: 680px;">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home') }}#event" class="text-decoration-none text-muted">Agenda Kegiatan</a></li>
        <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Pendaftaran Berhasil</li>
      </ol>
    </nav>

    <div class="event-form-brandbar">
      <span class="event-form-mark"><i class="bi bi-stars"></i></span>
      <span>Ekraf Badung</span>
      <span class="event-form-brand-dot"></span>
      <span>Agenda Kegiatan</span>
    </div>

    <div class="card shadow-sm border-0 rounded-4 text-center p-4 p-md-5">
      <div class="mb-3">
        <div class="d-inline-flex align-items-center justify-content-center bg-success-subtle text-success rounded-circle" style="width: 80px; height: 80px;">
          <i class="bi bi-check2-circle fs-1"></i>
        </div>
      </div>

      <h1 class="h3 fw-bold text-dark mb-2">Pendaftaran Event Berhasil Dikirim!</h1>
      <p class="text-muted mb-4">Terima kasih telah mendaftar pada agenda <b class="text-dark">{{ $submission->form?->agenda?->nama ?? 'Event' }}</b>.</p>

      <div class="bg-light border rounded-4 p-4 text-start mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
          <div>
            <span class="small text-muted d-block">Kode Registrasi / Bukti Daftar</span>
            <strong class="fs-4 font-monospace text-success">{{ $submission->registration_code ?: 'EKR-2026-XXXX' }}</strong>
          </div>
          <div>
            <span class="badge text-bg-warning px-3 py-2"><i class="bi bi-clock me-1"></i> Menunggu Kurasi Admin</span>
          </div>
        </div>

        <div class="row g-3 small">
          <div class="col-sm-6">
            <span class="text-muted d-block">Nama Pendaftar / Usaha</span>
            <strong class="text-dark">{{ $submission->umkm?->nama_brand ?? $submission->applicant_name }}</strong>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $submission->applicant_type === 'komunitas' ? 'Komunitas / Perorangan' : 'Pelaku Usaha / UMKM' }}</div>
          </div>
          <div class="col-sm-6">
            <span class="text-muted d-block">Kontak (Email / WhatsApp)</span>
            <strong class="text-dark">{{ $submission->applicant_email }}</strong>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $submission->applicant_phone ?: '-' }}</div>
          </div>
          <div class="col-sm-6">
            <span class="text-muted d-block">Formulir Event</span>
            <strong class="text-dark">{{ $submission->form?->title }}</strong>
          </div>
          <div class="col-sm-6">
            <span class="text-muted d-block">Waktu Submit (WITA)</span>
            <strong class="text-dark">{{ optional($submission->submitted_at)->translatedFormat('d M Y, H:i') ?? 'Baru saja' }}</strong>
          </div>
        </div>
      </div>

      <div class="alert alert-success border-0 small text-start p-3 mb-4 rounded-3 d-flex align-items-start gap-3">
        <i class="bi bi-info-circle-fill fs-5 text-success mt-1"></i>
        <div>
          <b>Informasi Kurasi & Akun Otomatis:</b><br>
          Jika pengajuan pendaftaran Anda disetujui (lolos kurasi) oleh tim admin Ekraf Badung, sistem akan **secara otomatis membuatkan akun** untuk email <b>{{ $submission->applicant_email }}</b>. Anda dapat langsung masuk ke website lalu klik <b>Lupa Password</b> di halaman login untuk membuat password dan mengakses dashboard pelaku usaha.
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="{{ route('home') }}" class="btn btn-primary px-4"><i class="bi bi-house me-1"></i> Beranda Utama</a>
        <a href="{{ route('home') }}#event" class="btn btn-outline-secondary px-4"><i class="bi bi-calendar-event me-1"></i> Lihat Agenda Lainnya</a>
      </div>
    </div>
  </div>
</div>
@endsection
