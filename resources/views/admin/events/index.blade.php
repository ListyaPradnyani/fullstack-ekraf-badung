@extends('layouts.app')
@section('title', 'Daftar Event')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h1>Daftar Event</h1><p class="text-muted mb-0">Tambah, ubah, dan kelola event yang tampil di Agenda Kegiatan landing page.</p></div>
    @if(auth()->user()?->canEdit())
      <a href="{{ route('admin.events.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus"></i> Tambah Event</a>
    @endif
  </div>
</div>
@endsection
@section('content')
<div class="container">
  <div class="alert alert-success-subtle border-0 d-flex gap-2 align-items-start mb-4"><i class="bi bi-lightbulb-fill mt-1"></i><div><b>Alur pengelolaan event</b><br><span class="small">Buat event di sini, lalu tambahkan formulir pendaftaran dari tombol <b>Formulir</b>. Event akan otomatis muncul di landing page jika berjenis kegiatan.</span></div></div>
  
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    @forelse($events as $event)
      <div class="col">
        <article class="card h-100 event-admin-card shadow-sm border-0 rounded-4 overflow-hidden">
          {{-- Gambar Banner Event --}}
          <div class="bg-light position-relative" style="height: 110px; overflow: hidden;">
            @if($event->imageUrl())
              <img src="{{ $event->imageUrl() }}" alt="{{ $event->nama }}" class="w-100 h-100" style="object-fit: cover;">
            @else
              <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient text-muted">
                <i class="bi bi-calendar-event fs-3 opacity-50"></i>
              </div>
            @endif
            <div class="position-absolute top-0 end-0 m-2">
              <span class="badge rounded-pill {{ $event->status === 'published' ? 'text-bg-success' : ($event->status === 'draft' ? 'text-bg-warning text-dark' : 'text-bg-secondary') }} shadow-sm px-2 py-1" style="font-size: 0.7rem;">
                {{ ucfirst($event->status ?: 'published') }}
              </span>
            </div>
          </div>

          <div class="card-body p-3 d-flex flex-column">
            <div class="d-flex flex-wrap gap-1 align-items-center mb-1">
              <span class="badge rounded-pill text-bg-light border" style="font-size: 0.7rem;"><i class="bi bi-calendar3 me-1"></i> {{ $event->dateRangeLabel() }}</span>
              @if($event->kategori)<span class="badge rounded-pill text-bg-light border" style="font-size: 0.7rem;">{{ $event->kategori }}</span>@endif
            </div>

            <h2 class="fs-5 mb-1 fw-bold text-dark text-truncate" title="{{ $event->nama }}">{{ $event->nama }}</h2>
            <div class="small text-muted d-flex flex-column gap-1 mb-2" style="font-size: 0.78rem;">
              <span><i class="bi bi-clock text-primary"></i> {{ $event->jam ?: 'Jam belum diatur' }}</span>
              <span class="text-truncate"><i class="bi bi-geo-alt text-danger"></i> {{ $event->lokasi ?: 'Lokasi belum diatur' }}</span>
            </div>

            @if($event->deskripsi)
              <p class="text-muted small mb-2" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $event->deskripsi }}</p>
            @endif

            <div class="event-admin-forms mt-auto mb-2 pt-2 border-top">
              <b class="d-block mb-1 text-dark" style="font-size: 0.75rem;"><i class="bi bi-ui-checks-grid me-1 text-success"></i> Formulir terkait</b>
              @forelse($event->eventForms as $eventForm)
                <div class="d-flex justify-content-between align-items-center gap-2 px-2 py-1 rounded bg-light border mb-1" style="font-size: 0.75rem;">
                  <span class="text-truncate fw-semibold">{{ $eventForm->title }}</span>
                  <span class="badge rounded-pill text-bg-light border flex-shrink-0" style="font-size: 0.65rem;">{{ $eventForm->submissions_count }} pendaftar</span>
                </div>
              @empty
                <div class="text-muted italic" style="font-size: 0.75rem;">Belum ada formulir tertaut.</div>
              @endforelse
            </div>

            <div class="d-flex flex-wrap gap-1 pt-1">
              <a href="{{ route('agenda.show', $event) }}" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;"><i class="bi bi-eye"></i> Detail</a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-xs btn-outline-primary py-1 px-2" style="font-size: 0.75rem;"><i class="bi bi-pencil"></i> Edit</a>
                <a href="{{ route('admin.event-forms.create', ['agenda_id' => $event->id]) }}" class="btn btn-xs btn-outline-success py-1 px-2" style="font-size: 0.75rem;"><i class="bi bi-plus-lg"></i> Form</a>
                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline ms-auto" onsubmit="return confirm('Hapus event {{ addslashes($event->nama) }} beserta formulirnya?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-xs btn-outline-danger py-1 px-2" style="font-size: 0.75rem;" title="Hapus event"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </div>
          </div>
        </article>
      </div>
    @empty
      <div class="col-12"><div class="card"><div class="card-body text-center py-5 text-muted"><i class="bi bi-calendar-x fs-1 d-block mb-2"></i>Belum ada event kegiatan. @if(auth()->user()?->canEdit())<a href="{{ route('admin.events.create') }}">Tambah event pertama</a>@endif.</div></div></div>
    @endforelse
  </div>
  <div class="mt-4">{{ $events->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
