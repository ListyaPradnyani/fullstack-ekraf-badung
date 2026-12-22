@extends('layouts.app')
@section('title', 'Detail UMKM: ' . $umkm->nama_brand)

@php
  $admin = auth()->user()->isAdmin();
  $ktp = $umkm->filesOf('ktp');
  $nib = $umkm->filesOf('nib');
  $produkFiles = $umkm->filesOf('produk');
  $legalFiles = $umkm->filesOf('legalitas');
  $legalLabels = $umkm->legalitas ?? [];
  $kesiapanList = $umkm->kesiapan ?? [];
  $produkItems = preg_split('/[\r\n]+/', (string) $umkm->produk, -1, PREG_SPLIT_NO_EMPTY);
@endphp

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="st st-{{ $umkm->status }}">{{ $umkm->statusLabel() }}</span>
        <span class="badge text-bg-light border">{{ $umkm->kategori ?: 'Subsektor belum diisi' }}</span>
        <span class="badge text-bg-light border"><i class="bi bi-geo-alt"></i> {{ $umkm->kecamatan ?: '—' }}</span>
        @if($umkm->hasParticipatedInEvent())
          @foreach($umkm->eventParticipationHistory() as $hist)
            <span class="badge text-bg-success-subtle border border-success-subtle text-success-emphasis">
              <i class="bi bi-calendar-check me-1"></i>{{ $hist['event'] }} ({{ $hist['year'] }})
            </span>
          @endforeach
        @endif
      </div>
      <h1>{{ $umkm->nama_brand }}</h1>
      <p class="text-muted mb-0">
        Pelaku Usaha: <b>{{ $umkm->nama_pelaku }}</b>
        · Diajukan {{ optional($umkm->submitted_at)->translatedFormat('d F Y, H:i') ?: '—' }}
        @if($umkm->user) · Akun: {{ $umkm->user->name }} ({{ $umkm->user->email }}) @endif
      </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      @if($admin)
        @if($umkm->status !== 'approved')
          <form method="POST" action="{{ route('admin.umkm.approve', $umkm) }}" class="d-inline">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-success" onclick="return confirm('Setujui dan publish UMKM ini?')">
              <i class="bi bi-check-lg me-1"></i> Setujui / Publish
            </button>
          </form>
        @endif
        @if($umkm->status !== 'rejected')
          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectDetailModal">
            <i class="bi bi-x-lg me-1"></i> Tolak UMKM...
          </button>
        @endif
      @endif

      <a href="{{ $admin ? route('admin.umkm.index') : route('umkm.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <a href="{{ route('umkm.edit', $umkm) }}" class="btn btn-primary">
        <i class="bi bi-pencil"></i> Edit Data
      </a>
      <form method="POST" action="{{ route('umkm.destroy', $umkm) }}" onsubmit="return confirm('Hapus {{ addslashes($umkm->nama_brand) }} beserta semua berkasnya?')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
      </form>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  @if($umkm->catatan_admin)
    <div class="alert alert-warning d-flex align-items-start gap-2 mb-4">
      <i class="bi bi-chat-left-text-fill fs-5 mt-1"></i>
      <div>
        <b>Catatan Admin / Kurator:</b>
        <div>{{ $umkm->catatan_admin }}</div>
      </div>
    </div>
  @endif

  <div class="row g-4">
    {{-- Kolom Kiri: Identitas, Produk, Cerita, Legalitas, Kesiapan --}}
    <div class="col-lg-7">
      {{-- 1. Identitas & Kontak Usaha --}}
      <div class="card mb-4">
        <div class="card-body p-4">
          <h2 class="card-title-sec"><span class="num">1</span> Identitas &amp; Kontak Usaha</h2>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="detail-field">
                <small>Nama Pelaku Usaha</small>
                <div class="fw-semibold">{{ $umkm->nama_pelaku }}</div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="detail-field">
                <small>Nama Brand</small>
                <div class="fw-semibold">{{ $umkm->nama_brand }}</div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="detail-field">
                <small>Subsektor Ekonomi Kreatif</small>
                <div class="fw-semibold">{{ $umkm->kategori ?: 'Belum dipilih' }}</div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="detail-field">
                <small>Kecamatan</small>
                <div class="fw-semibold">{{ $umkm->kecamatan ?: '—' }}</div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="detail-field">
                <small>No. WhatsApp Aktif</small>
                <div class="fw-semibold">
                  {{ $umkm->no_wa ?: '—' }}
                  @if($umkm->waInternasional())
                    <a href="https://wa.me/{{ $umkm->waInternasional() }}" target="_blank" rel="noopener" class="ms-1 badge text-bg-success text-decoration-none">
                      <i class="bi bi-whatsapp"></i> Chat
                    </a>
                  @endif
                </div>
                <div class="small text-muted mt-1">
                  {{ $umkm->tampilkan_kontak ? 'Ditampilkan di website publik' : 'Disembunyikan dari website publik' }}
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="detail-field">
                <small>Jam Operasional</small>
                <div class="fw-semibold">{{ $umkm->jam_buka ?: 'Belum diisi' }}</div>
              </div>
            </div>
            <div class="col-12">
              <div class="detail-field">
                <small>Alamat Usaha</small>
                <div>{{ $umkm->alamat ?: '—' }}</div>
              </div>
            </div>
            <div class="col-12">
              <div class="detail-field">
                <small>Media Sosial</small>
                <div>{{ $umkm->media_sosial ?: 'Belum diisi' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- 2. Produk & Cerita Usaha --}}
      <div class="card mb-4">
        <div class="card-body p-4">
          <h2 class="card-title-sec"><span class="num">2</span> Produk &amp; Cerita Usaha</h2>
          <div class="mb-3">
            <div class="small text-muted fw-semibold mb-2">Produk yang Diajukan</div>
            @if(!empty($produkItems))
              <div class="d-flex flex-wrap gap-2 mb-2">
                @foreach($produkItems as $item)
                  <span class="badge rounded-pill px-3 py-2 text-bg-light border text-dark">{{ trim($item) }}</span>
                @endforeach
              </div>
            @else
              <p class="text-muted mb-0">—</p>
            @endif
          </div>
          <div>
            <div class="small text-muted fw-semibold mb-1">Cerita / Profil Usaha</div>
            <div class="p-3 rounded-3 bg-light" style="white-space: pre-line;">{{ $umkm->cerita_usaha ?: 'Belum ada cerita usaha yang ditulis.' }}</div>
          </div>
        </div>
      </div>

      {{-- 3. Legalitas & Kesiapan Stand --}}
      <div class="card mb-4">
        <div class="card-body p-4">
          <h2 class="card-title-sec"><span class="num">3</span> Legalitas, Kesiapan &amp; Persetujuan</h2>
          <div class="mb-3">
            <div class="small text-muted fw-semibold mb-2">Legalitas yang Dimiliki</div>
            @if(!empty($legalLabels))
              <div class="d-flex flex-wrap gap-2">
                @foreach($legalLabels as $lg)
                  <span class="badge text-bg-success px-3 py-2"><i class="bi bi-patch-check me-1"></i> {{ $lg }}</span>
                @endforeach
              </div>
            @else
              <div class="text-muted small">Belum ada legalitas tambahan yang dicentang.</div>
            @endif
          </div>

          <div class="mb-3">
            <div class="small text-muted fw-semibold mb-2">Kesiapan Stand &amp; Komitmen</div>
            @if(!empty($kesiapanList))
              <ul class="list-unstyled mb-0 d-grid gap-2">
                @foreach($kesiapanList as $ks)
                  <li class="d-flex align-items-start gap-2 small">
                    <i class="bi bi-check-square-fill text-success mt-1"></i>
                    <span>{{ $ks }}</span>
                  </li>
                @endforeach
              </ul>
            @else
              <div class="text-muted small">Belum ada komitmen kesiapan yang dicentang.</div>
            @endif
          </div>

          <div class="p-3 rounded-3 bg-light small">
            <div><i class="bi {{ $umkm->setuju_data ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} me-1"></i>
              <b>Persetujuan Pengolahan Data (UU PDP):</b> {{ $umkm->setuju_data ? 'Disetujui' : 'Belum disetujui' }}
            </div>
            <div class="mt-1"><i class="bi {{ $umkm->tampilkan_kontak ? 'bi-eye-fill text-success' : 'bi-eye-slash text-muted' }} me-1"></i>
              <b>Publikasi Nomor WhatsApp:</b> {{ $umkm->tampilkan_kontak ? 'Diizinkan tampil di publik' : 'Tidak ditampilkan di publik' }}
            </div>
          </div>

          {{-- JAWABAN PERTANYAAN TAMBAHAN (EXTRA ANSWERS) --}}
          @php
            $extraFields = \App\Models\UmkmFormField::where('form_type', 'umkm')->active()->ordered()->get();
            $extraAnswers = $umkm->extra_answers ?? [];
          @endphp

          @if($extraFields->isNotEmpty() && !empty($extraAnswers))
            <div class="mt-4 pt-3 border-top">
              <h3 class="h6 text-success fw-bold mb-3"><i class="bi bi-question-circle me-1"></i> Jawaban Pertanyaan Tambahan</h3>
              <div class="row g-3">
                @foreach($extraFields as $field)
                  @if(isset($extraAnswers[$field->name]) && $extraAnswers[$field->name] !== '' && $extraAnswers[$field->name] !== null)
                    <div class="col-12">
                      <div class="detail-field">
                        <small>{{ $field->label }}</small>
                        <div class="fw-semibold mt-1">
                          @if($field->field_type === 'file')
                            <a href="{{ asset('storage/' . $extraAnswers[$field->name]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                              <i class="bi bi-paperclip me-1"></i> Lihat Berkas / Foto
                            </a>
                          @else
                            {{ is_array($extraAnswers[$field->name]) ? implode(', ', $extraAnswers[$field->name]) : $extraAnswers[$field->name] }}
                          @endif
                        </div>
                      </div>
                    </div>
                  @endif
                @endforeach
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Kolom Kanan: Galeri Multi-Foto Produk & Dokumen Internal (KTP, NIB, Legalitas) --}}
    <div class="col-lg-5">
      {{-- Galeri Multi-Foto Produk --}}
      <div class="card mb-4">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="card-title-sec mb-0"><span class="num"><i class="bi bi-images"></i></span> Galeri Foto Produk</h2>
            <span class="badge text-bg-light border">{{ $produkFiles->count() }} foto</span>
          </div>

          @if($produkFiles->isNotEmpty())
            <div class="row g-2">
              @foreach($produkFiles as $idx => $f)
                <div class="{{ $idx === 0 ? 'col-12' : 'col-6' }}">
                  <div class="gallery-card border rounded-3 overflow-hidden bg-light position-relative">
                    @if($f->imageUrl())
                      <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" title="Lihat ukuran penuh">
                        <img src="{{ $f->imageUrl() }}" alt="Foto produk {{ $idx + 1 }}" class="w-100" style="height: {{ $idx === 0 ? '240px' : '140px' }}; object-fit: cover;">
                      </a>
                    @else
                      <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="d-flex flex-column align-items-center justify-content-center p-4 text-decoration-none" style="height: 140px;">
                        <i class="bi bi-box-arrow-up-right fs-3"></i>
                        <span class="small mt-1">Buka Foto</span>
                      </a>
                    @endif
                    <div class="px-2 py-1 bg-white border-top d-flex justify-content-between align-items-center small">
                      <span class="text-truncate" style="max-width: 75%;">{{ $f->nama_asli ?: 'Foto #' . ($idx + 1) }}</span>
                      <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="text-primary fw-semibold text-decoration-none">Buka</a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="text-center text-muted py-4 border rounded-3 bg-light">
              <i class="bi bi-image fs-2"></i>
              <div class="small mt-1">Belum ada foto produk yang diunggah.</div>
            </div>
          @endif
        </div>
      </div>

      {{-- Dokumen Verifikasi Internal: KTP & NIB --}}
      <div class="card mb-4">
        <div class="card-body p-4">
          <h2 class="card-title-sec"><span class="num"><i class="bi bi-file-earmark-lock"></i></span> Dokumen Verifikasi Internal</h2>
          <p class="small text-muted">Berkas KTP, NIB, dan dokumen legalitas pendukung hanya ditampilkan di portal internal untuk kurasi dan verifikasi.</p>

          @foreach([['KTP Pelaku Usaha', $ktp], ['NIB (Nomor Induk Berusaha)', $nib]] as [$docTitle, $files])
            <div class="mb-3 p-3 rounded-3 border bg-light">
              <div class="fw-bold small mb-2"><i class="bi bi-shield-check text-success me-1"></i> {{ $docTitle }}</div>
              @forelse($files as $f)
                @if($f->path && $f->isImage())
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="d-block mb-2">
                    <img src="{{ $f->imageUrl() }}" alt="{{ $docTitle }}" class="img-fluid rounded border w-100" style="max-height: 220px; object-fit: contain; background: #fff;">
                  </a>
                @elseif($f->path && str_ends_with(strtolower($f->path), '.pdf'))
                  <div class="p-3 bg-white rounded border mb-2 d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                    <div class="small text-truncate flex-grow-1">{{ $f->nama_asli ?: 'Dokumen PDF' }}</div>
                  </div>
                @endif
                <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary w-100">
                  <i class="bi bi-box-arrow-up-right me-1"></i> Buka / Unduh {{ $f->nama_asli ?: $docTitle }}
                </a>
              @empty
                <div class="small text-muted">Belum ada berkas diunggah.</div>
              @endforelse
            </div>
          @endforeach

          {{-- Dokumen Legalitas Pendukung --}}
          <div class="p-3 rounded-3 border bg-light">
            <div class="fw-bold small mb-2"><i class="bi bi-award text-warning me-1"></i> Dokumen Legalitas Pendukung</div>
            @forelse($legalFiles as $f)
              <div class="p-2 bg-white rounded border mb-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="badge text-bg-success">{{ $f->label ?: 'Legalitas' }}</span>
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="small fw-semibold">Buka berkas <i class="bi bi-box-arrow-up-right"></i></a>
                </div>
                @if($f->path && $f->isImage())
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="d-block mt-1 mb-1">
                    <img src="{{ $f->imageUrl() }}" alt="{{ $f->label }}" class="img-fluid rounded border w-100" style="max-height: 180px; object-fit: contain;">
                  </a>
                @endif
                <div class="small text-muted text-truncate"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'Dokumen legalitas' }}</div>
              </div>
            @empty
              <div class="small text-muted">Belum ada berkas legalitas pendukung yang diunggah.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@if($admin)
  {{-- Modal Tolak UMKM dari Halaman Detail --}}
  <div class="modal fade" id="rejectDetailModal" tabindex="-1" aria-labelledby="rejectDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('admin.umkm.reject', $umkm) }}" method="POST" class="modal-content border-0 shadow rounded-4">
        @csrf
        @method('PATCH')
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-danger" id="rejectDetailModalLabel"><i class="bi bi-x-circle me-1"></i> Tolak UMKM "{{ $umkm->nama_brand }}"</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="catatan_admin_detail" class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea name="catatan_admin" id="catatan_admin_detail" rows="4" class="form-control" placeholder="Tuliskan alasan mengapa UMKM ini ditolak..." required></textarea>
            <div class="form-text">Alasan penolakan ini wajib diisi dan akan ditampilkan pada dashboard pelaku usaha.</div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Konfirmasi Tolak</button>
        </div>
      </form>
    </div>
  </div>
@endif
@endsection
