@extends('layouts.public')

@section('title', 'Komunitas Ekraf — Ekosistem Ekraf Badung')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/subsektor.css') }}?v=2">
@endpush

@section('content')
  @php
    $komunitasList = collect(config('ekraf.komunitas', []));
  @endphp

  <section id="komunitas" class="band-sage sub-page" data-menu="ekosistem">
    <div class="container">
      <div class="section-head reveal d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
          <span class="eyebrow">Ekosistem Ekraf</span>
          <h2>Komunitas Ekonomi Kreatif</h2>
          <p class="lead">{{ $data['cms']['komunitas']['subtitle'] ?? 'Jejaring komunitas kreatif Kabupaten Badung yang tumbuh, berkolaborasi, dan bergerak bersama.' }}</p>
        </div>
      </div>

      <div class="subsektor-card-grid komunitas-card-grid">
        @foreach($komunitasList as $index => $k)
          @php
            $name = $k['name'] ?? ($k['title'] ?? 'Komunitas');
            $slug = $k['slug'] ?? \Illuminate\Support\Str::slug($name);
            $ringkasan = $k['ringkasan'] ?? ($k['desc'] ?? ($k['description'] ?? ''));
            $ico = $k['ico'] ?? '<i class="bi bi-people-fill"></i>';
          @endphp
          <a href="{{ route('komunitas.show', $slug) }}" class="subsektor-card reveal" style="--i:{{ $index + 1 }}">
            <div class="subsektor-card-top">
              <span class="subsektor-card-ico" aria-hidden="true">{!! $ico !!}</span>
              <i class="bi bi-arrow-up-right subsektor-card-arrow" aria-hidden="true"></i>
            </div>
            <h3>{{ $name }}</h3>
            <p>{{ $ringkasan }}</p>
            <span class="subsektor-card-more">Lihat detail <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endsection
