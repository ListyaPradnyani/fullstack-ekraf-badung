@extends('layouts.app')
@section('title', 'Detail Agenda: ' . $agenda->nama)

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <span class="badge text-bg-warning mb-2">{{ $agenda->jenisLabel() }}</span>
      <h1>{{ $agenda->nama }}</h1>
      <p class="text-muted mb-0">{{ $agenda->tanggal->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Kalender</a>
      <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="max-width: 860px">
  <div class="card mb-4">
    <div class="card-body p-4">
      <h2 class="h4 mb-4">Informasi Lengkap Meeting / Agenda</h2>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted">Tanggal</div>
            <div class="fw-bold"><i class="bi bi-calendar-event text-success me-1"></i> {{ $agenda->tanggal->translatedFormat('d F Y') }}</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted">Waktu / Jam</div>
            <div class="fw-bold"><i class="bi bi-clock text-success me-1"></i> {{ $agenda->jam ?: 'Belum ditentukan' }}</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted">Lokasi / Ruang</div>
            <div class="fw-bold"><i class="bi bi-geo-alt text-success me-1"></i> {{ $agenda->lokasi ?: 'Belum ditentukan' }}</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted">Jenis Agenda</div>
            <div class="fw-bold"><i class="bi bi-tag text-success me-1"></i> {{ $agenda->jenisLabel() }}</div>
          </div>
        </div>
        <div class="col-12">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted">Peserta / Pihak Terkait</div>
            <div class="fw-semibold"><i class="bi bi-people text-success me-1"></i> {{ $agenda->peserta ?: 'Tidak dicantumkan' }}</div>
          </div>
        </div>
        @if($agenda->tautan)
          <div class="col-12">
            <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle">
              <div class="small text-muted">Tautan Meeting Online</div>
              <a href="{{ $agenda->tautan }}" target="_blank" rel="noopener" class="fw-bold text-success text-break">
                <i class="bi bi-camera-video me-1"></i> {{ $agenda->tautan }}
              </a>
            </div>
          </div>
        @endif
        <div class="col-12">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted mb-1">Deskripsi / Catatan Pembahasan</div>
            <div style="white-space: pre-line;">{{ $agenda->deskripsi ?: 'Belum ada deskripsi atau catatan tambahan.' }}</div>
          </div>
        </div>
      </div>

      <hr class="my-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="small text-muted">
          Dicatat oleh: <b>{{ $agenda->user?->name ?? 'Administrator' }}</b>
          @if($agenda->user) ({{ $agenda->user->roleLabel() }}) @endif
          · Diperbarui {{ $agenda->updated_at->translatedFormat('d M Y, H:i') }}
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit Agenda</a>
          <form method="POST" action="{{ route('agenda.destroy', $agenda) }}" onsubmit="return confirm('Hapus meeting / agenda ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
