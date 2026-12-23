@extends('layouts.public')

@section('title', 'Subsektor Ekraf — Ekosistem Ekraf Badung')
@section('meta_description', 'Jelajahi subsektor ekonomi kreatif dan daftar sebagai pelaku usaha di Kabupaten Badung.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/subsektor.css') }}?v=2">
@endpush

@section('content')
  <section id="subsektor" class="band-sage sub-page" data-menu="ekosistem">
    <div class="container">
      <div class="section-head reveal d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
          <span class="eyebrow">Ekosistem Ekraf</span>
          <h2>Subsektor &amp; Direktori Pelaku Ekraf</h2>
          <p class="lead">Kenali 21 subsektor ekonomi kreatif Kabupaten Badung, ruang lingkup usahanya, lalu daftarkan UMKM-mu.</p>
        </div>
        <a href="{{ auth()->check() ? route('umkm.create') : route('register') }}" class="btn btn-forest">
          <i class="bi bi-shop me-1" aria-hidden="true"></i> Daftarkan UMKM
        </a>
      </div>

      <div class="subsektor-card-grid">
        @foreach($data['subsektor'] as $index => $s)
          @php($slug = $s['slug'] ?? \Illuminate\Support\Str::slug($s['name']))
          <a href="{{ route('subsektor.show', $slug) }}" class="subsektor-card reveal" style="--i:{{ $index + 1 }}">
            <div class="subsektor-card-top">
              <span class="subsektor-card-ico" aria-hidden="true">{!! $s['ico'] !!}</span>
              <i class="bi bi-arrow-up-right subsektor-card-arrow" aria-hidden="true"></i>
            </div>
            <h3>{{ $s['name'] }}</h3>
            <p>{{ $s['ringkasan'] }}</p>
            <span class="subsektor-card-more">Lihat detail <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endsection
