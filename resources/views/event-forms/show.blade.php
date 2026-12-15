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
        <span class="event-form-event-badge"><i class="bi bi-calendar-event"></i> {{ $eventForm->agenda->nama }}</span>
        <h1>{{ $eventForm->title }}</h1>
        @if($eventForm->description)<p>{{ $eventForm->description }}</p>@endif
        <div class="event-form-progress" aria-label="Alur pendaftaran"><span class="active"><b>1</b> Isi formulir</span><i class="bi bi-arrow-right"></i><span><b>2</b> Terkirim</span></div>
      </div>
      @if($errors->any())<div class="alert alert-danger mx-4 mt-4 mb-0"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      @guest
        <div class="event-form-login-note"><i class="bi bi-person-lock"></i><div><b>Masuk untuk mendaftar</b><span>Silakan masuk ke akun pelaku usaha terlebih dahulu agar dapat memilih UMKM dan mengirim pendaftaran.</span></div><a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" class="btn btn-sun btn-sm">Masuk</a></div>
      @else
      <form method="POST" action="{{ route('event-forms.store', $eventForm) }}" class="event-form-public" id="publicEventForm" enctype="multipart/form-data">@csrf
        <div class="event-form-section"><div class="event-form-section-title"><span>01</span><div><h2>Data UMKM</h2><p>Pilih UMKM yang akan mengikuti kegiatan.</p></div></div>
          <label class="form-label req" for="event-umkm">Daftarkan sebagai UMKM</label>
          <select id="event-umkm" name="umkm_id" class="form-select form-select-lg" required><option value="">Pilih UMKM Anda</option>@foreach($umkms as $umkm)<option value="{{ $umkm->id }}" @selected(old('umkm_id') == $umkm->id)>{{ $umkm->nama_brand }} — {{ $umkm->nama_pelaku }}</option>@endforeach</select>
          <div class="form-text"><i class="bi bi-info-circle"></i> Hanya UMKM milik akun Anda yang tampil di sini.</div>
        </div>
        @include('event-forms._fields', ['eventForm' => $eventForm])
        <div class="event-form-submit"><p><i class="bi bi-shield-check"></i> Data Anda digunakan untuk keperluan pendaftaran kegiatan {{ $eventForm->agenda->nama }}.</p><button class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Kirim Pendaftaran</button></div>
      </form>
      @endguest
    </div>
  </div>
</div>
@endsection