@extends('layouts.public')

@section('title', 'Profil Komite — Ekraf Badung')
@section('meta_description', 'Kenali Komite Ekonomi Kreatif Kabupaten Badung, visi, misi, dan struktur kepengurusannya.')

@section('content')
  @if($data['cmsVisibility']['about'])
  <section id="about" data-menu="about">
    <div class="container">
      <div class="split flip">
        <div class="reveal reveal-left">
          <h2>{{ $data['cms']['about']['title'] }}</h2>
          <p class="lead">{{ $data['cms']['about']['subtitle'] }}</p>
          <p>{{ $data['cms']['about']['content'] }}</p>
        </div>
        <div class="duo reveal reveal-right">
          @foreach($data['cms']['about']['items'] as $i => $image)
            <figure class="ph {{ $i % 2 ? 'blob' : 'arch' }}"><img src="{{ $image['img'] }}" alt="{{ $image['alt'] ?? $image['name'] }}" loading="lazy" onerror="this.remove()"></figure>
          @endforeach
        </div>
      </div>
    </div>
  </section>
  @endif

  @if($data['cmsVisibility']['visiMisi'])
  <section id="visi-misi" class="band-forest" data-menu="about">
    <div class="container">
      <div class="section-head reveal">
        <h2>{{ $data['cms']['visiMisi']['title'] }}</h2>
        <p class="text-white-50">{{ $data['cms']['visiMisi']['subtitle'] }}</p>
      </div>
      <div class="vm-grid">
        <article class="vm-visi reveal reveal-left">
          <h3>{{ $data['cms']['visiMisi']['items'][0]['name'] ?? 'Visi' }}</h3>
          <p>{{ $data['cms']['visiMisi']['items'][0]['desc'] ?? '' }}</p>
        </article>
        <article class="vm-misi reveal reveal-right">
          <h3>{{ $data['cms']['visiMisi']['items'][1]['name'] ?? 'Misi' }}</h3>
          <ol>
            @foreach(preg_split('/\r\n|\r|\n/', $data['cms']['visiMisi']['items'][1]['desc'] ?? '') as $mission)
              @if(trim($mission))<li>{{ $mission }}</li>@endif
            @endforeach
          </ol>
        </article>
      </div>
    </div>
  </section>
  @endif

  @if($data['cmsVisibility']['struktur'])
  <section id="struktur" data-menu="about">
    <div class="container">
      <div class="section-head reveal">
        <h2>{{ $data['cms']['struktur']['title'] }}</h2>
        <p>{{ $data['cms']['struktur']['subtitle'] }}</p>
      </div>
      <div id="org-grid" class="org-grid"></div>
    </div>
  </section>
  @endif
@endsection
