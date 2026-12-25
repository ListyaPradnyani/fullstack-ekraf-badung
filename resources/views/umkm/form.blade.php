@extends('layouts.app')
@php
  $edit = $umkm->exists;
  $admin = auth()->user()->isAdmin();
  $v = fn ($k) => old($k, $umkm->{$k});
  $legalitasDipilih = old('legalitas', $umkm->legalitas ?? []);
  $kesiapanDipilih = old('kesiapan', $umkm->kesiapan ?? []);
  $ktp = $edit ? $umkm->filesOf('ktp') : collect();
  $nib = $edit ? $umkm->filesOf('nib') : collect();
  $produk = $edit ? $umkm->filesOf('produk') : collect();
  $wajib = ! $edit && ! $admin;

  $formFields = \App\Models\UmkmFormField::where('form_type', 'umkm')->get()->keyBy('name');
  $fLabel = fn ($key, $default) => $formFields[$key]->label ?? $default;
  $fReq = fn ($key, $default = false) => isset($formFields[$key]) ? (bool)$formFields[$key]->is_required : $default;
  $fActive = fn ($key, $default = true) => isset($formFields[$key]) ? (bool)$formFields[$key]->is_active : $default;

  $parseOptionsHelper = function($raw, $fallback = []) {
      if (is_array($raw)) return array_values(array_filter(array_map('trim', $raw)));
      if (is_string($raw) && !empty(trim($raw))) {
          try {
              $decoded = json_decode($raw, true);
              if (is_array($decoded)) return array_values(array_filter(array_map('trim', $decoded)));
          } catch (\Exception $e) {}
          return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $raw))));
      }
      return $fallback;
  };

  $kecamatanOpts = isset($formFields['kecamatan']) ? $parseOptionsHelper($formFields['kecamatan']->options, config('ekraf.kecamatan')) : config('ekraf.kecamatan');
  
  $subsektorConfig = array_column(config('ekraf.subsektor'), 'name');
  $kategoriRawOpts = isset($formFields['kategori']) ? $parseOptionsHelper($formFields['kategori']->options, $subsektorConfig) : $subsektorConfig;
@endphp
@section('title', $edit ? 'Edit UMKM' : 'Daftarkan UMKM')
@section('head')
<div class="page-head"><div class="container">
  <h1>{{ $edit ? 'Edit data UMKM' : 'Daftarkan UMKM' }}</h1>
  <p class="text-muted mb-0">Struktur UMKM Directory Ekraf Badung. Isian bertanda <span class="text-danger">*</span> wajib diisi.</p>
</div></div>
@endsection

@section('content')
<div class="container" style="max-width: 920px">
  @if($edit && ! $admin)
    <div class="alert alert-info"><span class="st st-{{ $umkm->status }}">{{ $umkm->statusLabel() }}</span>
      @if($umkm->catatan_admin) &nbsp;<b>Catatan admin:</b> {{ $umkm->catatan_admin }} @endif
      <div class="small mt-1">Setelah kamu menyimpan perubahan, data ditinjau ulang oleh admin sebelum tampil di website.</div>
    </div>
  @endif

  <form method="POST" enctype="multipart/form-data" novalidate id="umkmWizardForm"
        action="{{ $edit ? route('umkm.update', $umkm) : route('umkm.store') }}">
    @csrf
    @if($edit) @method('PUT') @endif

    {{-- Stepper Indikator Wizard --}}
    <div class="app-wiz-stepper mb-4" id="appWizStepper" role="tablist" aria-label="Tahapan pengisian data UMKM">
      @foreach([
        [1, 'Identitas Usaha'],
        [2, 'Produk & Cerita'],
        [3, 'Foto & Dokumen'],
        [4, 'Legalitas & Kesiapan'],
        [5, $admin ? 'Persetujuan & Kurasi' : 'Persetujuan & Kirim'],
      ] as [$sn, $st])
        <button type="button" class="app-wiz-step {{ $sn === 1 ? 'active' : '' }}" data-step-btn="{{ $sn }}" role="tab" aria-selected="{{ $sn === 1 ? 'true' : 'false' }}">
          <span class="app-wiz-num">{{ $sn }}</span>
          <span class="app-wiz-title">{{ $st }}</span>
        </button>
      @endforeach
    </div>

    {{-- STEP 1: Identitas usaha --}}
    <div class="card mb-4 app-wiz-panel" data-step="1">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="card-title-sec mb-0"><span class="num">1</span> Identitas usaha</h2>
          <span class="badge text-bg-light border">Langkah 1 dari 5</span>
        </div>
        <div class="row g-3">
          @if($fActive('nama_pelaku'))
            <div class="col-md-6">
              <label for="nama_pelaku" class="form-label {{ $fReq('nama_pelaku', true) ? 'req' : '' }}">{{ $fLabel('nama_pelaku', 'Nama pelaku usaha') }}</label>
              <input id="nama_pelaku" name="nama_pelaku" value="{{ $v('nama_pelaku') }}" class="form-control @error('nama_pelaku') is-invalid @enderror" {{ $fReq('nama_pelaku', true) ? 'required' : '' }}>
              @error('nama_pelaku')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
          @if($fActive('nama_brand'))
            <div class="col-md-6">
              <label for="nama_brand" class="form-label {{ $fReq('nama_brand', true) ? 'req' : '' }}">{{ $fLabel('nama_brand', 'Nama brand') }}</label>
              <input id="nama_brand" name="nama_brand" value="{{ $v('nama_brand') }}" class="form-control @error('nama_brand') is-invalid @enderror" {{ $fReq('nama_brand', true) ? 'required' : '' }}>
              @error('nama_brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
          @if($fActive('kecamatan'))
            <div class="col-md-6">
              <label for="kecamatan" class="form-label {{ $fReq('kecamatan', true) ? 'req' : '' }}">{{ $fLabel('kecamatan', 'Kecamatan') }}</label>
              <select id="kecamatan" name="kecamatan" class="form-select @error('kecamatan') is-invalid @enderror" {{ $fReq('kecamatan', true) ? 'required' : '' }}>
                <option value="">— Pilih kecamatan di Badung —</option>
                @foreach($kecamatanOpts as $k)
                  <option value="{{ $k }}" @selected($v('kecamatan') === $k)>{{ $k }}</option>
                @endforeach
              </select>
              @error('kecamatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
          @if($fActive('kategori'))
            <div class="col-md-6">
              <label for="kategori" class="form-label {{ $fReq('kategori', false) ? 'req' : '' }}">{{ $fLabel('kategori', 'Subsektor ekraf') }}</label>
              <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" {{ $fReq('kategori', false) ? 'required' : '' }}>
                <option value="">— Pilih subsektor —</option>
                @foreach($kategoriRawOpts as $kat)
                  <option value="{{ $kat }}" @selected($v('kategori') === $kat)>{{ $kat }}</option>
                @endforeach
              </select>
              @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
          @if($fActive('no_wa'))
            <div class="col-md-6">
              <label for="no_wa" class="form-label {{ $fReq('no_wa', true) ? 'req' : '' }}">{{ $fLabel('no_wa', 'No. WA aktif') }}</label>
              <input id="no_wa" name="no_wa" inputmode="tel" placeholder="08xxxxxxxxxx" value="{{ $v('no_wa') }}" class="form-control @error('no_wa') is-invalid @enderror" {{ $fReq('no_wa', true) ? 'required' : '' }}>
              @error('no_wa')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
          @if($fActive('jam_buka'))
            <div class="row g-2">
              <div class="col-6 col-sm-3">
                <label for="u_jam_buka_hari_1" class="form-label">Hari Mulai</label>
                <select id="u_jam_buka_hari_1" class="form-select">
                  <option value="Senin">Senin</option>
                  <option value="Selasa">Selasa</option>
                  <option value="Rabu">Rabu</option>
                  <option value="Kamis">Kamis</option>
                  <option value="Jumat">Jumat</option>
                  <option value="Sabtu">Sabtu</option>
                  <option value="Minggu">Minggu</option>
                  <option value="Setiap Hari">Setiap Hari</option>
                </select>
              </div>
              <div class="col-6 col-sm-3">
                <label for="u_jam_buka_hari_2" class="form-label">Hari Selesai</label>
                <select id="u_jam_buka_hari_2" class="form-select">
                  <option value="Sabtu">Sabtu</option>
                  <option value="Minggu">Minggu</option>
                  <option value="Jumat">Jumat</option>
                  <option value="Senin">Senin</option>
                </select>
              </div>
              <div class="col-6 col-sm-3">
                <label for="u_jam_buka_waktu_1" class="form-label">Jam Buka</label>
                <input type="time" id="u_jam_buka_waktu_1" value="09:00" class="form-control">
              </div>
              <div class="col-6 col-sm-3">
                <label for="u_jam_buka_waktu_2" class="form-label">Jam Tutup</label>
                <input type="time" id="u_jam_buka_waktu_2" value="17:00" class="form-control">
              </div>
            </div>
            <input type="hidden" id="jam_buka" name="jam_buka" value="{{ $v('jam_buka') }}">
            <div class="form-text mt-1">Format jam operasional akan terisi otomatis berdasarkan pilihan di atas.</div>
          @endif
          @if($fActive('alamat'))
            <div class="col-12">
              <label for="alamat" class="form-label {{ $fReq('alamat', true) ? 'req' : '' }}">{{ $fLabel('alamat', 'Alamat usaha') }}</label>
              <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" {{ $fReq('alamat', true) ? 'required' : '' }}>{{ $v('alamat') }}</textarea>
              @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
          @if($fActive('media_sosial'))
            <div class="col-12">
              <label for="media_sosial" class="form-label {{ $fReq('media_sosial', false) ? 'req' : '' }}">{{ $fLabel('media_sosial', 'Media sosial yang dimiliki') }}</label>
              <textarea id="media_sosial" name="media_sosial" rows="2" placeholder="Contoh: Instagram: @namabrand, TikTok: namabrand, Shopee: namatoko" class="form-control @error('media_sosial') is-invalid @enderror" {{ $fReq('media_sosial', false) ? 'required' : '' }}>{{ $v('media_sosial') }}</textarea>
              @error('media_sosial')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- STEP 2: Tentang usaha --}}
    <div class="card mb-4 app-wiz-panel d-none" data-step="2">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="card-title-sec mb-0"><span class="num">2</span> Produk &amp; cerita usaha</h2>
          <span class="badge text-bg-light border">Langkah 2 dari 5</span>
        </div>
        <div class="mb-3">
          @if($fActive('produk'))
            <label for="produk" class="form-label {{ $fReq('produk', true) ? 'req' : '' }}">{{ $fLabel('produk', 'Produk yang diajukan') }}</label>
            <textarea id="produk" name="produk" rows="3" placeholder="Satu produk per baris, mis. Kain endek" class="form-control @error('produk') is-invalid @enderror" {{ $fReq('produk', true) ? 'required' : '' }}>{{ $v('produk') }}</textarea>
            <div class="form-text">Tiap baris tampil sebagai label produk di halaman website.</div>
            @error('produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
          @endif
        </div>
        <div>
          @if($fActive('cerita_usaha'))
            <label for="cerita_usaha" class="form-label {{ $fReq('cerita_usaha', false) ? 'req' : '' }}">{{ $fLabel('cerita_usaha', 'Ceritakan tentang usaha') }}</label>
            <textarea id="cerita_usaha" name="cerita_usaha" rows="5" class="form-control @error('cerita_usaha') is-invalid @enderror" {{ $fReq('cerita_usaha', false) ? 'required' : '' }}>{{ $v('cerita_usaha') }}</textarea>
            @error('cerita_usaha')<div class="invalid-feedback">{{ $message }}</div>@enderror
          @endif
        </div>
      </div>
    </div>

    {{-- STEP 3: Dokumen & foto --}}
    <div class="card mb-4 app-wiz-panel d-none" data-step="3">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="card-title-sec mb-0"><span class="num">3</span> Foto &amp; dokumen</h2>
          <span class="badge text-bg-light border">Langkah 3 dari 5</span>
        </div>
        <p class="text-muted small">Format JPG/PNG (KTP &amp; NIB boleh PDF). KTP, NIB, dan legalitas hanya bisa dilihat kamu dan admin, tidak ditampilkan di website.</p>
        <div class="row g-4">
          @if($fActive('foto_ktp'))
            <div class="col-md-6">
              <label for="foto_ktp" class="form-label {{ ($wajib || $fReq('foto_ktp', false)) ? 'req' : '' }}">{{ $fLabel('foto_ktp', 'Foto KTP') }}</label>
              @foreach($ktp as $f)
                <div class="mb-2 d-flex flex-wrap gap-2 align-items-center">
                  @if($f->path && $f->isImage())<img src="{{ $f->imageUrl() }}" class="thumb" alt="">@endif
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="file-pill"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'Berkas tersimpan' }}{{ $f->path ? '' : ' (tautan Drive)' }}</a>
                  <label class="small text-danger"><input type="checkbox" name="hapus_file[]" value="{{ $f->id }}" class="form-check-input"> hapus</label>
                </div>
              @endforeach
              <input id="foto_ktp" type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('foto_ktp') is-invalid @enderror" {{ ($wajib || $fReq('foto_ktp', false)) && $ktp->isEmpty() ? 'required' : '' }}>
              @if($ktp->isNotEmpty())<div class="form-text">Unggah berkas baru untuk menggantikan yang lama.</div>@endif
              @error('foto_ktp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif

          @if($fActive('foto_nib'))
            <div class="col-md-6">
              <label for="foto_nib" class="form-label {{ $fReq('foto_nib', false) ? 'req' : '' }}">{{ $fLabel('foto_nib', 'Foto NIB') }}</label>
              @foreach($nib as $f)
                <div class="mb-2 d-flex flex-wrap gap-2 align-items-center">
                  @if($f->path && $f->isImage())<img src="{{ $f->imageUrl() }}" class="thumb" alt="">@endif
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="file-pill"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'Berkas tersimpan' }}{{ $f->path ? '' : ' (tautan Drive)' }}</a>
                  <label class="small text-danger"><input type="checkbox" name="hapus_file[]" value="{{ $f->id }}" class="form-check-input"> hapus</label>
                </div>
              @endforeach
              <input id="foto_nib" type="file" name="foto_nib" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('foto_nib') is-invalid @enderror" {{ $fReq('foto_nib', false) && $nib->isEmpty() ? 'required' : '' }}>
              @if($nib->isNotEmpty())<div class="form-text">Unggah berkas baru untuk menggantikan yang lama.</div>@endif
              @error('foto_nib')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endif

          @if($fActive('foto_produk'))
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <label for="foto_produk" class="form-label mb-0 {{ ($wajib || $fReq('foto_produk', false)) ? 'req' : '' }}">
                  {{ $fLabel('foto_produk', 'Foto produk') }} <small class="text-muted fw-normal">(1–5 foto, produk &amp; kemasan)</small>
                </label>
                <div id="foto_overview_badge" class="badge text-bg-light border px-3 py-2 fs-6">
                  <i class="bi bi-images text-primary me-1"></i>
                  <span id="foto_overview_text">0 / 5 foto</span>
                </div>
              </div>

            {{-- Foto lama yang tersimpan di sistem --}}
            @if($produk->isNotEmpty())
              <div class="mb-3 p-3 bg-light rounded border" id="existing_photos_wrap">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
                  <span class="small fw-bold text-secondary">
                    <i class="bi bi-check-circle-fill text-success"></i> Foto tersimpan saat ini ({{ $produk->count() }} foto):
                  </span>
                  <span class="small text-muted">Centang <b>hapus</b> jika ingin menghapus foto lama</span>
                </div>
                <div class="d-flex flex-wrap gap-3">
                  @foreach($produk as $f)
                    <div class="thumb-box p-2 bg-white rounded border existing-photo-card" id="existing-file-{{ $f->id }}" style="transition: all .2s;">
                      @if($f->imageUrl())
                        <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" title="Klik untuk melihat foto ukuran penuh">
                          <img src="{{ $f->imageUrl() }}" class="thumb rounded" alt="Foto produk" loading="lazy" onerror="this.style.visibility='hidden'">
                        </a>
                      @else
                        <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="thumb rounded d-flex align-items-center justify-content-center text-decoration-none" title="Buka berkas">
                          <i class="bi bi-box-arrow-up-right fs-4"></i>
                        </a>
                      @endif
                      <label class="text-danger small mt-1 mb-0 cursor-pointer d-flex align-items-center gap-1">
                        <input type="checkbox" name="hapus_file[]" value="{{ $f->id }}" class="form-check-input hapus-file-cb" id="cb-hapus-{{ $f->id }}">
                        <span>hapus</span>
                      </label>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif

            {{-- Pratinjau foto baru yang dipilih --}}
            <div id="new_photos_wrap" class="mb-3 p-3 bg-light rounded border d-none">
              <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
                <span class="small fw-bold text-primary">
                  <i class="bi bi-plus-circle-fill"></i> Foto baru yang ditambahkan (<span id="new_photos_count">0</span> foto):
                </span>
                <span class="small text-muted">Klik tombol <b>Hapus</b> pada kartu foto untuk membatalkan</span>
              </div>
              <div id="new_photos_list" class="d-flex flex-wrap gap-3"></div>
            </div>

            <div class="input-group">
              <input id="foto_produk" type="file" name="foto_produk[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control @error('foto_produk') is-invalid @enderror @error('foto_produk.*') is-invalid @enderror" {{ $wajib ? 'required' : '' }}>
              <button class="btn btn-outline-secondary d-none" type="button" id="btn_clear_new_photos" title="Bersihkan semua foto baru yang dipilih"><i class="bi bi-x-circle"></i> Reset Pilihan</button>
            </div>
            <div class="form-text mt-1 text-muted">
              <i class="bi bi-info-circle"></i> Format JPG, PNG, WEBP (maks. 3MB per foto). Kamu bisa memilih foto berkali-kali untuk menambahkannya ke daftar hingga total maksimal 5 foto.
            </div>
            <div id="foto_produk_js_error" class="text-danger small fw-semibold mt-1 d-none"></div>
            @error('foto_produk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @foreach($errors->get('foto_produk.*') as $msgs)@foreach($msgs as $m)<div class="invalid-feedback d-block">{{ $m }}</div>@endforeach @endforeach
          </div>
          @endif
        </div>
      </div>
    </div>

    {{-- STEP 4: Legalitas & Kesiapan stand --}}
    <div class="app-wiz-panel d-none" data-step="4">
      <div class="card mb-4"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="card-title-sec mb-0"><span class="num">4</span> Legalitas usaha &amp; kesiapan stand</h2>
          <span class="badge text-bg-light border">Langkah 4 dari 5</span>
        </div>
        <p class="text-muted small">Centang legalitas yang dimiliki dan unggah fotonya (HKI, HACCP, Halal, dll).</p>
        <div class="row g-3 mb-4">
          @foreach(config('ekraf.legalitas') as $lg)
            @php
              $ada = $edit ? $umkm->filesOf('legalitas', $lg) : collect();
            @endphp
            <div class="col-md-6">
              <div class="legal-box">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="legalitas[]" value="{{ $lg }}" id="lg-{{ $lg }}" @checked(in_array($lg, $legalitasDipilih))>
                <label class="form-check-label fw-bold" for="lg-{{ $lg }}">{{ $lg === 'Lainnya' ? 'Legalitas lainnya' : $lg }}</label>
              </div>
              @foreach($ada as $f)
                <div class="mb-2 d-flex flex-wrap gap-2 align-items-center">
                  @if($f->path && $f->isImage())<img src="{{ $f->imageUrl() }}" class="thumb" style="width:56px;height:56px" alt="">@endif
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="file-pill"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'Berkas' }}</a>
                  <label class="small text-danger"><input type="checkbox" name="hapus_file[]" value="{{ $f->id }}" class="form-check-input"> hapus</label>
                </div>
              @endforeach
              <input type="file" name="foto_legalitas[{{ $lg }}]" accept=".jpg,.jpeg,.png,.pdf" class="form-control form-control-sm @error('foto_legalitas.'.$lg) is-invalid @enderror" aria-label="Foto {{ $lg }}">
              @error('foto_legalitas.'.$lg)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            </div>
          @endforeach
        </div>

        <hr class="my-4">
        <h3 class="h5 mb-3">Kesiapan stand &amp; komitmen</h3>
        @foreach(config('ekraf.kesiapan') as $i => $k)
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="kesiapan[]" value="{{ $k }}" id="ks-{{ $i }}" @checked(in_array($k, $kesiapanDipilih))>
            <label class="form-check-label" for="ks-{{ $i }}">{{ $k }}</label>
          </div>
        @endforeach

        {{-- PERTANYAAN TAMBAHAN DINAMIS --}}
        @php
          $extraFields = \App\Models\UmkmFormField::where('form_type', 'umkm')->active()->ordered()->get();
          $extraAnswers = old('extra', $umkm->extra_answers ?? []);
        @endphp

        @if($extraFields->isNotEmpty())
          <hr class="my-4">
          <h3 class="h5 mb-3 text-success fw-bold"><i class="bi bi-question-circle me-1"></i> Pertanyaan Tambahan</h3>
          <p class="text-muted small">Silakan lengkapi informasi tambahan berikut.</p>
          
          <div class="row g-3">
            @foreach($extraFields as $field)
              @php
                $val = $extraAnswers[$field->name] ?? '';
              @endphp
              <div class="col-12">
                <label for="extra_{{ $field->name }}" class="form-label {{ $field->is_required ? 'req' : '' }}">{{ $field->label }}</label>
                
                @if($field->field_type === 'textarea')
                  <textarea id="extra_{{ $field->name }}" name="extra[{{ $field->name }}]" rows="3" class="form-control" {{ $field->is_required && !$edit ? 'required' : '' }}>{{ $val }}</textarea>
                
                @elseif($field->field_type === 'select')
                  <select id="extra_{{ $field->name }}" name="extra[{{ $field->name }}]" class="form-select" {{ $field->is_required && !$edit ? 'required' : '' }}>
                    <option value="">— Pilih —</option>
                    @foreach($field->options ?? [] as $opt)
                      <option value="{{ $opt }}" @selected($val === $opt)>{{ $opt }}</option>
                    @endforeach
                  </select>
                
                @elseif($field->field_type === 'radio')
                  <div class="mt-1">
                    @foreach($field->options ?? [] as $opt)
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="extra[{{ $field->name }}]" id="extra_{{ $field->name }}_{{ $loop->index }}" value="{{ $opt }}" @checked($val === $opt)>
                        <label class="form-check-label" for="extra_{{ $field->name }}_{{ $loop->index }}">{{ $opt }}</label>
                      </div>
                    @endforeach
                  </div>
                
                @elseif($field->field_type === 'file')
                  @if($edit && is_string($val) && $val !== '' && \Illuminate\Support\Facades\Storage::disk('public')->exists($val))
                    <div class="mb-2">
                      <a href="{{ asset('storage/' . $val) }}" target="_blank" rel="noopener" class="file-pill"><i class="bi bi-paperclip"></i> Lihat Berkas Terunggah</a>
                    </div>
                  @endif
                  <input type="file" id="extra_{{ $field->name }}" name="extra[{{ $field->name }}]" class="form-control" {{ $field->is_required && !$edit && empty($val) ? 'required' : '' }}>
                
                @else
                  <input type="{{ $field->field_type }}" id="extra_{{ $field->name }}" name="extra[{{ $field->name }}]" value="{{ $val }}" class="form-control" {{ $field->is_required && !$edit ? 'required' : '' }}>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div></div>
    </div>

    {{-- STEP 5: Persetujuan & Kurasi Admin --}}
    <div class="app-wiz-panel d-none" data-step="5">
      <div class="card mb-4"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="card-title-sec mb-0"><span class="num">5</span> Persetujuan &amp; konfirmasi</h2>
          <span class="badge text-bg-light border">Langkah 5 dari 5</span>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input @error('setuju_data') is-invalid @enderror" type="checkbox" name="setuju_data" id="setuju_data" value="1" required @checked(old('setuju_data', $umkm->setuju_data))>
          <label class="form-check-label" for="setuju_data">Saya menyetujui data yang saya isi dikumpulkan, disimpan, dan diolah oleh Komite Ekonomi Kreatif Kabupaten Badung dan Dekranasda untuk keperluan kurasi peserta, koordinasi dengan perangkat daerah terkait, dan kajian ekonomi kreatif, sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi. <span class="text-danger">*</span></label>
          @error('setuju_data')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="tampilkan_kontak" id="tampilkan_kontak" value="1" @checked(old('tampilkan_kontak', $umkm->tampilkan_kontak))>
          <label class="form-check-label" for="tampilkan_kontak">Izinkan nomor WhatsApp saya tampil di halaman website (tombol WhatsApp). Jika tidak dicentang, nomor tidak dipublikasikan.</label>
        </div>
      </div></div>

      @if($admin)
        <div class="card mb-4 border border-warning"><div class="card-body p-4">
          <h2 class="card-title-sec"><span class="num"><i class="bi bi-shield-check"></i></span> Kurasi admin</h2>
          <div class="row g-3">
            <div class="col-md-4">
              <label for="status" class="form-label">Status</label>
              <select id="status" name="status" class="form-select">
                @foreach(\App\Models\Umkm::STATUSES as $k => $label)
                  <option value="{{ $k }}" @selected(old('status', $umkm->status ?: 'pending') === $k)>{{ $label }}</option>
                @endforeach
              </select>
              <div class="form-text">Hanya “Disetujui” yang tampil di website.</div>
            </div>
            <div class="col-md-8">
              <label for="catatan_admin" class="form-label">Catatan untuk pelaku usaha</label>
              <textarea id="catatan_admin" name="catatan_admin" rows="2" class="form-control">{{ old('catatan_admin', $umkm->catatan_admin) }}</textarea>
            </div>
          </div>
        </div></div>
      @endif
    </div>

    {{-- Navigasi Wizard (Previous / Next / Submit) --}}
    <div class="card"><div class="card-body p-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
      <div class="d-flex gap-2">
        <a href="{{ $admin ? route('admin.umkm.index') : route('umkm.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="button" class="btn btn-outline-primary d-none" id="wizPrevBtn">
          <i class="bi bi-arrow-left"></i> Previous
        </button>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary" id="wizNextBtn">
          Next <i class="bi bi-arrow-right"></i>
        </button>
        <button type="submit" class="btn btn-sun d-none" id="wizSubmitBtn">
          <i class="bi bi-check2-circle"></i> {{ $edit ? 'Simpan perubahan' : 'Kirim pendaftaran' }}
        </button>
      </div>
    </div></div>
  </form>
</div>
@endsection

@push('scripts')
<script>
(function() {
  const input = document.getElementById('foto_produk');
  if (!input) return;

  const overviewBadge = document.getElementById('foto_overview_badge');
  const overviewText = document.getElementById('foto_overview_text');
  const newWrap = document.getElementById('new_photos_wrap');
  const newList = document.getElementById('new_photos_list');
  const newCountEl = document.getElementById('new_photos_count');
  const clearBtn = document.getElementById('btn_clear_new_photos');
  const errEl = document.getElementById('foto_produk_js_error');

  let selectedFiles = new DataTransfer();

  function renderPhotos() {
    newList.innerHTML = '';
    const files = selectedFiles.files;
    const count = files.length;
    
    // hitung foto lama yang tidak dicentang hapus
    const existingCards = document.querySelectorAll('.existing-photo-card');
    let existingCount = 0;
    existingCards.forEach(card => {
      const cb = card.querySelector('.hapus-file-cb');
      if (!cb || !cb.checked) existingCount++;
    });

    const total = existingCount + count;
    overviewText.textContent = `${total} / 5 foto`;

    if (total > 0) {
      overviewBadge.classList.remove('text-bg-light');
      overviewBadge.classList.add('text-bg-success-subtle', 'border-success');
    } else {
      overviewBadge.classList.add('text-bg-light');
      overviewBadge.classList.remove('text-bg-success-subtle', 'border-success');
    }

    if (count > 0) {
      newWrap.classList.remove('d-none');
      clearBtn.classList.remove('d-none');
      newCountEl.textContent = count;
    } else {
      newWrap.classList.add('d-none');
      clearBtn.classList.add('d-none');
    }

    if (total > 5) {
      errEl.textContent = `Total foto (${total}) melebihi batas maksimal 5 foto. Hapus beberapa foto.`;
      errEl.classList.remove('d-none');
    } else {
      errEl.classList.add('d-none');
    }

    for (let i = 0; i < count; i++) {
      const file = files[i];
      const reader = new FileReader();

      const box = document.createElement('div');
      box.className = 'thumb-box p-2 bg-white rounded border position-relative';
      box.style.width = '110px';

      reader.onload = function(e) {
        box.innerHTML = `
          <img src="${e.target.result}" class="thumb rounded mb-1" style="width:94px;height:94px;object-fit:cover;" alt="Preview">
          <div class="small text-truncate text-muted" style="font-size:0.7rem;" title="${file.name}">${file.name}</div>
          <button type="button" class="btn btn-sm btn-danger py-0 px-1 position-absolute top-0 end-0 m-1 remove-new-file" data-index="${i}" title="Hapus foto ini">&times;</button>
        `;
        box.querySelector('.remove-new-file').addEventListener('click', function() {
          const idx = parseInt(this.getAttribute('data-index'));
          removeFileAtIndex(idx);
        });
      };
      reader.readAsDataURL(file);
      newList.appendChild(box);
    }

    input.files = selectedFiles.files;
  }

  function removeFileAtIndex(index) {
    const dt = new DataTransfer();
    const files = selectedFiles.files;
    for (let i = 0; i < files.length; i++) {
      if (i !== index) dt.items.add(files[i]);
    }
    selectedFiles = dt;
    renderPhotos();
  }

  input.addEventListener('change', function(e) {
    const files = e.target.files;
    for (let i = 0; i < files.length; i++) {
      selectedFiles.items.add(files[i]);
    }
    renderPhotos();
  });

  clearBtn.addEventListener('click', function() {
    selectedFiles = new DataTransfer();
    renderPhotos();
  });

  document.querySelectorAll('.hapus-file-cb').forEach(cb => {
    cb.addEventListener('change', renderPhotos);
  });

  renderPhotos();
})();

// Wizard Step Navigation
(function() {
  const panels = document.querySelectorAll('.app-wiz-panel');
  const steps = document.querySelectorAll('[data-step-btn]');
  const prevBtn = document.getElementById('wizPrevBtn');
  const nextBtn = document.getElementById('wizNextBtn');
  const submitBtn = document.getElementById('wizSubmitBtn');
  let currentStep = 1;
  const totalSteps = panels.length;

  function showStep(step) {
    currentStep = step;
    panels.forEach(p => {
      if (parseInt(p.getAttribute('data-step')) === step) {
        p.classList.remove('d-none');
      } else {
        p.classList.add('d-none');
      }
    });

    steps.forEach(s => {
      const sNum = parseInt(s.getAttribute('data-step-btn'));
      if (sNum === step) {
        s.classList.add('active');
        s.setAttribute('aria-selected', 'true');
      } else {
        s.classList.remove('active');
        s.setAttribute('aria-selected', 'false');
      }
    });

    if (step === 1) {
      prevBtn.classList.add('d-none');
    } else {
      prevBtn.classList.remove('d-none');
    }

    if (step === totalSteps) {
      nextBtn.classList.add('d-none');
      submitBtn.classList.remove('d-none');
    } else {
      nextBtn.classList.remove('d-none');
      submitBtn.classList.add('d-none');
    }
    window.scrollTo({ top: 180, behavior: 'smooth' });
  }

  steps.forEach(s => {
    s.addEventListener('click', function() {
      const target = parseInt(this.getAttribute('data-step-btn'));
      // validasi sederhana sebelum lompat
      showStep(target);
    });
  });

  prevBtn?.addEventListener('click', function() {
    if (currentStep > 1) showStep(currentStep - 1);
  });

  nextBtn?.addEventListener('click', function() {
    // Validasi field required di step aktif
    const activePanel = document.querySelector(`.app-wiz-panel[data-step="${currentStep}"]`);
    const inputs = activePanel.querySelectorAll('[required]');
    let valid = true;
    inputs.forEach(inp => {
      if (!inp.value.trim() && !inp.files?.length) {
        valid = false;
        inp.classList.add('is-invalid');
      } else {
        inp.classList.remove('is-invalid');
      }
    });

    if (!valid) {
      alert('Mohon lengkapi isian yang wajib diisi pada langkah ini.');
      return;
    }

    if (currentStep < totalSteps) {
      showStep(currentStep + 1);
    }
  });

  showStep(1);
})();
</script>
@endpush
