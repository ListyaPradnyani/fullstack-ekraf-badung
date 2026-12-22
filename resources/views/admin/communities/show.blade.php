@extends('layouts.app')
@section('title', 'Detail Komunitas Ekraf')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="{{ route('admin.communities.index') }}">Data Komunitas</a></li>
          <li class="breadcrumb-item active" aria-current="page">Detail Komunitas</li>
        </ol>
      </nav>
      <h1 class="h3 mb-0">Tinjau Data Komunitas / Perorangan</h1>
    </div>
    <div>
      <a href="{{ route('admin.communities.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
      </a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">
          <i class="bi bi-shield-check text-primary me-2"></i> Status Pengajuan
        </div>
        <div class="card-body">
          <div class="mb-3">
            <span class="text-muted d-block small mb-1">Status Validasi:</span>
            <span class="st st-{{ $submission->status }} fs-6 px-3 py-2 d-inline-block">
              @if($submission->status === 'approved') Disetujui
              @elseif($submission->status === 'pending') Menunggu Review
              @else Ditolak
              @endif
            </span>
          </div>

          @if($submission->registration_code)
            <div class="mb-3 p-3 rounded-3 bg-light border">
              <span class="text-muted small d-block mb-1">Kode Registrasi:</span>
              <span class="font-monospace fw-bold fs-5 text-success">{{ $submission->registration_code }}</span>
            </div>
          @endif

          <div class="small text-muted mb-3">
            <div><strong>Waktu Kirim:</strong> {{ optional($submission->submitted_at)->translatedFormat('d M Y H:i') }}</div>
          </div>

          <div class="d-grid gap-2">
            <a href="{{ route('admin.event-submissions.show', $submission) }}" class="btn btn-outline-primary">
              <i class="bi bi-ui-checks"></i> Lihat di Pengajuan Event
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <span class="fw-bold"><i class="bi bi-people text-primary me-2"></i> Profil Komunitas / Perorangan</span>
          <span class="badge bg-info text-dark">Komunitas Ekraf</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <span class="text-muted d-block small">Nama Ketua / Pendaftar</span>
              <strong class="fs-5 text-dark">{{ $submission->applicant_name ?? '—' }}</strong>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Nomor WhatsApp</span>
              <span>{{ $submission->applicant_phone ?? '—' }}</span>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Email Aktif</span>
              <span>{{ $submission->applicant_email ?? '—' }}</span>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Event yang Dituju</span>
              <span class="fw-semibold text-dark">{{ $submission->form?->agenda?->nama ?? $submission->form?->title ?? '—' }}</span>
            </div>
          </div>
        </div>
      </div>

      {{-- Jawaban Formulir Dinamis --}}
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 fw-bold">
          <i class="bi bi-ui-checks text-primary me-2"></i> Rincian Jawaban Formulir
        </div>
        <div class="card-body">
          @if($submission->answers->isEmpty())
            <p class="text-muted small mb-0 fst-italic">Tidak ada jawaban formulir tambahan.</p>
          @else
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 35%;">Pertanyaan / Field</th>
                    <th>Jawaban</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($submission->answers as $ans)
                    <tr>
                      <td class="fw-medium text-dark">{{ $ans->field?->label ?? 'Pertanyaan' }}</td>
                      <td>{{ is_array($ans->value) ? implode(', ', $ans->value) : ($ans->value ?? '—') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
