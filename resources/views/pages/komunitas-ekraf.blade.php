@extends('layouts.public')

@section('title', 'Komunitas Ekraf — Ekosistem Ekraf Badung')
@section('meta_description', 'Temukan komunitas kreatif di Kabupaten Badung dan kenali fokus kegiatannya.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/subsektor.css') }}?v=2">
@endpush

@section('content')
  @php
    $komunitasList = \App\Models\Community::query()->where('status', 'published')->orderBy('name')->get();
  @endphp

  <section id="komunitas" class="band-sage sub-page" data-menu="ekosistem">
    <div class="container">
      <div class="section-head reveal d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
          <span class="eyebrow">Ekosistem Ekraf</span>
          <h2>Komunitas Ekonomi Kreatif</h2>
          <p class="lead">Jejaring komunitas kreatif Kabupaten Badung yang tumbuh, berkolaborasi, dan bergerak bersama.</p>
        </div>
      </div>

      <div class="subsektor-card-grid komunitas-card-grid">
        @forelse($komunitasList as $index => $k)
          <a href="{{ route('komunitas.show', $k->slug) }}" class="subsektor-card reveal" style="--i:{{ $index + 1 }}">
            <div class="subsektor-card-top">
              <span class="subsektor-card-ico" aria-hidden="true"><i class="bi bi-people-fill"></i></span>
              <i class="bi bi-arrow-up-right subsektor-card-arrow" aria-hidden="true"></i>
            </div>
            <h3>{{ $k->name }}</h3>
            <p>{{ $k->description ?: 'Komunitas kreatif jejaring Ekraf Badung.' }}</p>
            <span class="subsektor-card-more">Lihat detail &amp; daftar <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
          </a>
        @empty
          <div class="col-12 text-center text-muted py-5">
            <p>Belum ada komunitas yang dipublikasikan.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
