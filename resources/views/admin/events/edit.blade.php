@extends('layouts.app')
@section('title', 'Edit Event')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div><h1>Edit Event</h1><p class="text-muted mb-0">{{ $agenda->nama }}</p></div>
    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i> Daftar Event</a>
  </div>
</div>
@endsection
@section('content')
<div class="container">
  <div class="card mb-4 border-0 shadow-sm rounded-4"><div class="card-body p-4">@include('admin.events._form', ['action' => route('admin.events.update', $agenda), 'method' => 'PUT'])</div></div>
  
  <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h2 class="h4 mb-1"><i class="bi bi-ui-checks-grid text-success me-1"></i> Formulir pendaftaran event</h2>
        <p class="small text-muted mb-0">Formulir pendaftaran aktif yang tertaut dan dapat diisi oleh UMKM untuk event ini.</p>
      </div>
      <a href="{{ route('admin.event-forms.create', ['agenda_id' => $agenda->id]) }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah formulir baru
      </a>
    </div>

    @forelse($agenda->eventForms as $eventForm)
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border rounded-3 p-3 mb-3 bg-light-subtle">
        <div class="min-w-0">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <b class="text-dark">{{ $eventForm->title }}</b>
            <span class="badge rounded-pill {{ $eventForm->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
              {{ $eventForm->status === 'published' ? 'Dipublikasikan & Tertaut' : $eventForm->statusLabel() }}
            </span>
          </div>
          <span class="small text-muted"><i class="bi bi-people me-1"></i> {{ $eventForm->submissions_count }} pendaftar</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('admin.event-forms.edit', $eventForm) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit Formulir
          </a>
          <a href="{{ route('event-forms.show', $eventForm) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat Form Publik">
            <i class="bi bi-eye"></i> Lihat Form Publik
          </a>
        </div>
      </div>
    @empty
      <div class="alert alert-warning small mb-0">
        <i class="bi bi-exclamation-triangle me-1"></i> Belum ada formulir pendaftaran yang tertaut dengan event ini. Silakan buat formulir baru agar UMKM dapat mendaftar.
      </div>
    @endforelse
  </div></div>
</div>
@endsection
