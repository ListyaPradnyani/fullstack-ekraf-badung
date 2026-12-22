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
        @if($eventForm->agenda && $eventForm->agenda->coverImageUrl())
          <div class="mb-3 overflow-hidden rounded-3 border bg-light shadow-sm" style="height: 120px;">
            <img src="{{ $eventForm->agenda->coverImageUrl() }}" alt="{{ $eventForm->agenda->nama }}" class="w-100 h-100 object-fit-cover">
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

    @include('event-forms._public-form')
    </div>
  </div>
</div>
@endsection
