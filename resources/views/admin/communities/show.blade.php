@extends('layouts.app')
@section('title', 'Detail Pendaftar Komunitas')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="{{ route('admin.communities.index') }}">Pendaftar Komunitas</a></li>
          <li class="breadcrumb-item active" aria-current="page">Detail Pengajuan</li>
        </ol>
      </nav>
      <h1 class="h3 mb-0">Tinjau Pengajuan Komunitas</h1>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.communities.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
      </a>
      @if(!auth()->user()->isReadOnlyAdmin())
        @if(!in_array($community->status, ['approved', 'disetujui']))
          <form action="{{ route('admin.communities.approve', $community) }}" method="POST">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Setujui</button>
          </form>
        @else
          <form action="{{ route('admin.communities.reject', $community) }}" method="POST">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-x-lg me-1"></i> Tolak</button>
          </form>
        @endif
      @endif
    </div>
  </div>

  @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('ok') }}
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">
          <i class="bi bi-shield-check text-primary me-2"></i> Status Verifikasi
        </div>
        <div class="card-body">
          <div class="mb-3">
            <span class="text-muted d-block small mb-1">Status Pengajuan:</span>
            <span class="badge {{ in_array($community->status, ['approved', 'disetujui']) ? 'bg-success' : (in_array($community->status, ['rejected', 'ditolak']) ? 'bg-danger' : 'bg-warning text-dark') }} fs-6 px-3 py-2 d-inline-block">
              {{ $community->statusLabel() }}
            </span>
          </div>

          <div class="mb-3">
            <span class="text-muted d-block small mb-1">Komunitas Tujuan:</span>
            <span class="fw-bold text-primary">{{ $community->community?->name ?? '—' }}</span>
          </div>

          <div class="small text-muted mb-3">
            <div><strong>Waktu Pendaftaran:</strong> {{ optional($community->created_at)->translatedFormat('d M Y H:i') }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <span class="fw-bold"><i class="bi bi-people text-primary me-2"></i> Profil Pendaftar</span>
          <span class="badge bg-success-subtle text-success">Komunitas Ekraf</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-12">
              <span class="text-muted d-block small">Nama Komunitas</span>
              <strong class="fs-4 text-dark">{{ $community->nama_komunitas }}</strong>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Nama Pengurus / PIC</span>
              <span class="fw-semibold text-dark">{{ $community->nama_pengurus ?? '—' }}</span>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Nomor WhatsApp</span>
              <span>{{ $community->no_wa ?? '—' }}</span>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Email Aktif</span>
              <span>{{ $community->email ?? '—' }}</span>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Akun Instagram</span>
              <span>{{ $community->instagram ?? '—' }}</span>
            </div>
            <div class="col-12">
              <span class="text-muted d-block small">Deskripsi / Kegiatan</span>
              <p class="mb-0 text-dark bg-light p-3 rounded-3">{{ $community->deskripsi ?? '—' }}</p>
            </div>
          </div>
        </div>
      </div>

      {{-- Jawaban Formulir Dinamis / Extra Answers --}}
      @if(!empty($community->extra_answers))
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-header bg-white py-3 fw-bold">
            <i class="bi bi-ui-checks text-primary me-2"></i> Jawaban Pertanyaan Tambahan
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 35%;">Pertanyaan</th>
                    <th>Jawaban</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($community->extra_answers as $key => $val)
                    @php
                      $fieldMeta = $extraFields->firstWhere('name', $key);
                      $label = $fieldMeta->label ?? ucwords(str_replace('_', ' ', $key));
                    @endphp
                    <tr>
                      <td class="fw-medium text-dark">{{ $label }}</td>
                      <td>
                        @if(is_array($val))
                          {{ implode(', ', $val) }}
                        @elseif(str_starts_with($val, 'komunitas/extra/'))
                          <a href="{{ asset('storage/' . $val) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh Berkas</a>
                        @else
                          {{ $val ?: '—' }}
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
