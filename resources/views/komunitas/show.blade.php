@extends('layouts.public')

@php
  $name = $komunitas['name'] ?? ($komunitas['title'] ?? 'Komunitas');
  $slug = $komunitas['slug'] ?? \Illuminate\Support\Str::slug($name);
  $ringkasan = $komunitas['ringkasan'] ?? ($komunitas['desc'] ?? ($komunitas['description'] ?? ''));
  $ico = $komunitas['ico'] ?? '<i class="bi bi-people-fill"></i>';
  $fokus = $komunitas['fokus'] ?? [];
@endphp

@section('title', $name . ' — Komunitas Ekraf Badung')
@section('meta_description', $ringkasan)

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/subsektor.css') }}?v=3">
@endpush

@section('content')
  <section class="sub-detail-hero">
    <div class="sub-detail-hero-bg" aria-hidden="true">
      <span class="sub-detail-orb sub-detail-orb-a"></span>
      <span class="sub-detail-orb sub-detail-orb-b"></span>
    </div>
    <div class="container position-relative">
      <a href="{{ route('ekosistem.komunitas') }}" class="sub-back-link">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke komunitas
      </a>

      <nav aria-label="Breadcrumb" class="sub-breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('ekosistem.komunitas') }}">Komunitas Ekraf</a>
        <span aria-hidden="true">/</span>
        <span class="current">{{ $name }}</span>
      </nav>

      <div class="row g-4 align-items-end">
        <div class="col-lg-8">
          <div class="sub-hero-kicker">
            <span class="sub-hero-icon" aria-hidden="true">{!! $ico !!}</span>
            <span class="sub-hero-label">Komunitas Ekonomi Kreatif</span>
          </div>
          <h1 class="sub-hero-title">{{ $name }}</h1>
          <p class="sub-ringkasan">{{ $ringkasan }}</p>
          <a href="#daftar-komunitas" class="btn btn-sun sub-hero-cta">
            <i class="bi bi-people-fill me-1" aria-hidden="true"></i> Daftar Komunitas
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="sub-detail-body">
    <div class="container">
      <div class="row g-4 g-xl-5">
        <div class="col-lg-8">
          <article class="sub-article reveal">
            <p class="sub-article-lead">{{ $ringkasan }}</p>

            <div class="sub-block">
              <h2><span class="sub-block-no">01</span> Tentang Komunitas</h2>
              <p>{{ $komunitas['desc'] ?? $ringkasan }}</p>
            </div>

            @if(!empty($fokus))
              <div class="sub-block">
                <h2><span class="sub-block-no">02</span> Fokus Kegiatan</h2>
                <ul class="sub-scope-list">
                  @foreach($fokus as $item)
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $item }}</span></li>
                  @endforeach
                </ul>
              </div>
            @endif

            <div class="sub-block sub-block-role">
              <h2><span class="sub-block-no">03</span> Bergabung dengan Ekraf Badung</h2>
              <p>Komunitas menjadi ruang kolaborasi yang memperkuat jejaring pelaku ekonomi kreatif di Kabupaten Badung. Daftarkan komunitasmu agar terhubung dengan program, informasi kegiatan, dan peluang kolaborasi ekosistem Ekraf Badung.</p>
            </div>
          </article>

          <nav class="sub-nav" aria-label="Navigasi komunitas">
            @if($prev)
              @php
                $prevSlug = $prev['slug'] ?? \Illuminate\Support\Str::slug($prev['name'] ?? $prev['title'] ?? '');
              @endphp
              <a class="sub-nav-link prev" href="{{ route('komunitas.show', $prevSlug) }}">
                <span class="sub-nav-dir"><i class="bi bi-arrow-left" aria-hidden="true"></i> Sebelumnya</span>
                <span class="sub-nav-name">{{ $prev['name'] ?? $prev['title'] ?? '' }}</span>
              </a>
            @else
              <span class="sub-nav-link prev disabled" aria-hidden="true"></span>
            @endif
            @if($next)
              @php
                $nextSlug = $next['slug'] ?? \Illuminate\Support\Str::slug($next['name'] ?? $next['title'] ?? '');
              @endphp
              <a class="sub-nav-link next" href="{{ route('komunitas.show', $nextSlug) }}">
                <span class="sub-nav-dir">Berikutnya <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                <span class="sub-nav-name">{{ $next['name'] ?? $next['title'] ?? '' }}</span>
              </a>
            @endif
          </nav>
        </div>

        <div class="col-lg-4">
          <aside class="sub-aside reveal" aria-label="Info komunitas">
            <div class="sub-aside-icon" aria-hidden="true">{!! $ico !!}</div>
            <p class="sub-aside-label">Komunitas</p>
            <h3 class="sub-aside-name">{{ $name }}</h3>
            <nav class="sub-aside-nav" aria-label="Daftar isi">
              <a href="#daftar-komunitas"><span class="n">01</span> Form pendaftaran</a>
            </nav>
            <a href="#daftar-komunitas" class="btn btn-sun w-100 sub-aside-cta">
              <i class="bi bi-people-fill me-1" aria-hidden="true"></i> Daftar Sekarang
            </a>
          </aside>
        </div>
      </div>
    </div>
  </section>

  <section id="daftar-komunitas" class="sub-cta-section band-cream">
    <div class="container">
      <div class="row g-4 g-xl-5 align-items-start">
        <div class="col-lg-5">
          <div class="sub-cta-copy reveal">
            <span class="eyebrow">Gabung Komunitas</span>
            <h2>Daftarkan Komunitasmu<br><span class="hl-sun">{{ $name }}</span></h2>
            <p>Isi formulir berikut untuk mendaftarkan komunitas. Data yang masuk akan membantu pemetaan dan kolaborasi jejaring ekonomi kreatif Kabupaten Badung.</p>
            <ul class="sub-cta-points">
              <li><i class="bi bi-people" aria-hidden="true"></i><span>Terhubung dengan jejaring komunitas Ekraf Badung.</span></li>
              <li><i class="bi bi-megaphone" aria-hidden="true"></i><span>Mendapat informasi program dan kolaborasi.</span></li>
              <li><i class="bi bi-patch-check" aria-hidden="true"></i><span>Data dipakai untuk pemetaan ekosistem kreatif daerah.</span></li>
            </ul>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="form-card kom-form-card reveal delay-1">
            <div class="form-card-head kom-form-head">
              <div class="form-card-icon kom-form-icon" aria-hidden="true">{!! $ico !!}</div>
              <div>
                <p class="kom-form-eyebrow">Formulir Pendaftaran</p>
                <h3>Daftar Komunitas</h3>
                <p>Lengkapi data komunitas agar terhubung dengan ekosistem Ekraf Badung.</p>
              </div>
            </div>

            @if(session('ok'))
              <div class="alert alert-success py-2 px-3 mb-3" role="status">
                <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>{{ session('ok') }}
              </div>
            @endif
            @if($errors->any())
              <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1" aria-hidden="true"></i>Periksa kembali isian berikut:</div>
                <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
              </div>
            @endif

            <div class="kom-selected">
              <span class="kom-selected-ico" aria-hidden="true">{!! $ico !!}</span>
              <div>
                <span class="kom-selected-label">Komunitas dipilih</span>
                <strong class="kom-selected-name">{{ $name }}</strong>
              </div>
            </div>

            <form method="post" action="{{ route('komunitas.daftar') }}" class="form-daftar kom-form" id="form-daftar-komunitas" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="from_komunitas" value="1">
              <input type="hidden" name="community_id" value="{{ $community->id }}">

              @if(isset($formFields) && $formFields->count() > 0)
                @foreach($formFields as $field)
                  @php
                    $fieldName = $field->name;
                    $fieldLabel = $field->label;
                    $isRequired = $field->is_required;
                    $fieldType = $field->field_type;
                    $opts = is_array($field->options) ? $field->options : [];
                    if (is_string($field->options)) {
                        $decoded = json_decode($field->options, true);
                        if (is_array($decoded)) $opts = $decoded;
                        else $opts = preg_split('/[\r\n,]+/', $field->options);
                    }
                  @endphp

                  @if(in_array($fieldName, ['nama_komunitas', 'nama_pengurus', 'no_wa', 'email', 'instagram', 'deskripsi']))
                    <div class="mb-3 field">
                      <label class="form-label" for="{{ $fieldName }}">{{ $fieldLabel }} @if($isRequired)<span class="req">*</span>@endif</label>
                      <div class="kom-input {{ $fieldType === 'textarea' ? 'kom-input-textarea' : '' }}">
                        <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-dot"></i></span>
                        @if($fieldType === 'textarea')
                          <textarea id="{{ $fieldName }}" name="{{ $fieldName }}" class="form-control kom-control @error($fieldName) is-invalid @enderror" rows="4" {{ $isRequired ? 'required' : '' }} placeholder="Masukkan {{ strtolower($fieldLabel) }}">{{ old($fieldName, $fieldName === 'nama_komunitas' ? $name : '') }}</textarea>
                        @else
                          <input type="{{ $fieldType === 'number' ? 'number' : ($fieldType === 'date' ? 'date' : 'text') }}" id="{{ $fieldName }}" name="{{ $fieldName }}" class="form-control kom-control @error($fieldName) is-invalid @enderror" {{ $isRequired ? 'required' : '' }} value="{{ old($fieldName, $fieldName === 'nama_komunitas' ? $name : '') }}" placeholder="Masukkan {{ strtolower($fieldLabel) }}">
                        @endif
                      </div>
                      @error($fieldName)<div class="kom-field-error">{{ $message }}</div>@enderror
                    </div>
                  @else
                    <div class="mb-3 field">
                      <label class="form-label">{{ $fieldLabel }} @if($isRequired)<span class="req">*</span>@endif</label>
                      @if($fieldType === 'textarea')
                        <textarea name="extra[{{ $fieldName }}]" class="form-control kom-control" rows="3" {{ $isRequired ? 'required' : '' }}>{{ old("extra.{$fieldName}") }}</textarea>
                      @elseif($fieldType === 'select')
                        <select name="extra[{{ $fieldName }}]" class="form-select kom-control" {{ $isRequired ? 'required' : '' }}>
                          <option value="">— Pilih —</option>
                          @foreach($opts as $opt)
                            <option value="{{ $opt }}" @selected(old("extra.{$fieldName}") === $opt)>{{ $opt }}</option>
                          @endforeach
                        </select>
                      @elseif($fieldType === 'radio')
                        <div class="mt-2">
                          @foreach($opts as $opt)
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="extra[{{ $fieldName }}]" value="{{ $opt }}" @checked(old("extra.{$fieldName}") === $opt)>
                              <label class="form-check-label">{{ $opt }}</label>
                            </div>
                          @endforeach
                        </div>
                      @elseif($fieldType === 'file')
                        <input type="file" name="extra[{{ $fieldName }}]" class="form-control kom-control" {{ $isRequired ? 'required' : '' }}>
                      @else
                        <input type="{{ $fieldType === 'number' ? 'number' : ($fieldType === 'date' ? 'date' : 'text') }}" name="extra[{{ $fieldName }}]" class="form-control kom-control" {{ $isRequired ? 'required' : '' }} value="{{ old("extra.{$fieldName}") }}">
                      @endif
                    </div>
                  @endif
                @endforeach
              @else
                {{-- Fallback ke form statis lama jika formFields kosong --}}
                <div class="mb-3 field">
                  <label class="form-label" for="nama_komunitas">Nama Komunitas <span class="req">*</span></label>
                  <div class="kom-input">
                    <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-people-fill"></i></span>
                    <input type="text" id="nama_komunitas" name="nama_komunitas" class="form-control kom-control @error('nama_komunitas') is-invalid @enderror" required value="{{ old('nama_komunitas', $name) }}" placeholder="Nama komunitas">
                  </div>
                  @error('nama_komunitas')<div class="kom-field-error">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                  <div class="col-md-6 field">
                    <label class="form-label" for="nama_pengurus">Nama Pengurus / PIC <span class="req">*</span></label>
                    <div class="kom-input">
                      <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-person-badge-fill"></i></span>
                      <input type="text" id="nama_pengurus" name="nama_pengurus" class="form-control kom-control @error('nama_pengurus') is-invalid @enderror" required value="{{ old('nama_pengurus') }}" placeholder="Nama penanggung jawab">
                    </div>
                    @error('nama_pengurus')<div class="kom-field-error">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 field">
                    <label class="form-label" for="no_wa">No. WhatsApp <span class="req">*</span></label>
                    <div class="kom-input">
                      <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
                      <input type="text" id="no_wa" name="no_wa" class="form-control kom-control @error('no_wa') is-invalid @enderror" required value="{{ old('no_wa') }}" placeholder="08xxxxxxxxxx" inputmode="tel">
                    </div>
                    @error('no_wa')<div class="kom-field-error">{{ $message }}</div>@enderror
                  </div>
                </div>

                <div class="row g-3 mt-0">
                  <div class="col-md-6 field">
                    <label class="form-label" for="email">Email</label>
                    <div class="kom-input">
                      <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-envelope-fill"></i></span>
                      <input type="email" id="email" name="email" class="form-control kom-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@email.com">
                    </div>
                    @error('email')<div class="kom-field-error">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 field">
                    <label class="form-label" for="instagram">Instagram / Media Sosial</label>
                    <div class="kom-input">
                      <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-instagram"></i></span>
                      <input type="text" id="instagram" name="instagram" class="form-control kom-control @error('instagram') is-invalid @enderror" value="{{ old('instagram') }}" placeholder="@namakomunitas">
                    </div>
                    @error('instagram')<div class="kom-field-error">{{ $message }}</div>@enderror
                  </div>
                </div>

                <div class="mb-4 mt-3 field">
                  <label class="form-label" for="deskripsi">Deskripsi Singkat Komunitas</label>
                  <div class="kom-input kom-input-textarea">
                    <span class="kom-input-ico" aria-hidden="true"><i class="bi bi-chat-left-text-fill"></i></span>
                    <textarea id="deskripsi" name="deskripsi" class="form-control kom-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Ceritakan fokus kegiatan, anggota, atau aktivitas komunitas">{{ old('deskripsi') }}</textarea>
                  </div>
                  @error('deskripsi')<div class="kom-field-error">{{ $message }}</div>@enderror
                </div>
              @endif

              <button type="submit" class="btn btn-sun w-100 kom-submit">
                <i class="bi bi-send-fill" aria-hidden="true"></i>
                <span>Kirim Pendaftaran Komunitas</span>
              </button>
              <p class="form-note kom-form-note"><i class="bi bi-shield-lock-fill me-1" aria-hidden="true"></i>Data Anda aman dan hanya digunakan untuk keperluan pendataan komunitas.</p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
