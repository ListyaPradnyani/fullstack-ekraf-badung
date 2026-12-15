@extends('layouts.app')
@section('title', 'Daftar Event')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h1>Daftar Event</h1><p class="text-muted mb-0">Tambah, ubah, dan kelola event yang tampil di Agenda Kegiatan landing page.</p></div>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus"></i> Tambah Event</a>
  </div>
</div>
@endsection
@section('content')
<div class="container">
  <div class="alert alert-success-subtle border-0 d-flex gap-2 align-items-start mb-4"><i class="bi bi-lightbulb-fill mt-1"></i><div><b>Alur pengelolaan event</b><br><span class="small">Buat event di sini, lalu tambahkan formulir pendaftaran dari tombol <b>Formulir</b>. Event akan otomatis muncul di landing page jika berjenis kegiatan.</span></div></div>
  <div class="row g-3">
    @forelse($events as $event)
      <div class="col-lg-6">
        <article class="card h-100 event-admin-card"><div class="card-body p-4 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start gap-3"><div><span class="badge rounded-pill text-bg-light border mb-2">{{ $event->tanggal->translatedFormat('d M Y') }}</span>@if($event->kategori)<span class="badge rounded-pill text-bg-light border mb-2 ms-1">{{ $event->kategori }}</span>@endif <span class="badge rounded-pill {{ $event->status === 'published' ? 'text-bg-success' : ($event->status === 'draft' ? 'text-bg-warning' : 'text-bg-secondary') }} mb-2 ms-1">{{ ucfirst($event->status ?: 'published') }}</span><h2 class="h4 mb-1">{{ $event->nama }}</h2></div><i class="bi bi-calendar-event event-admin-icon"></i></div>
          <div class="small text-muted d-flex flex-wrap gap-3 mb-3"><span><i class="bi bi-clock"></i> {{ $event->jam ?: 'Jam belum diatur' }}</span><span><i class="bi bi-geo-alt"></i> {{ $event->lokasi ?: 'Lokasi belum diatur' }}</span></div>
          @if($event->deskripsi)<p class="text-muted small">{{ \Illuminate\Support\Str::limit($event->deskripsi, 150) }}</p>@endif
          <div class="event-admin-forms mt-auto mb-3"><b class="small">Formulir terkait</b>@forelse($event->eventForms as $eventForm)<div class="d-flex justify-content-between align-items-center gap-2 mt-2 p-2 rounded-3 bg-light-subtle"><span class="small text-truncate"><i class="bi bi-ui-checks-grid text-success"></i> {{ $eventForm->title }}</span><span class="badge rounded-pill text-bg-light border">{{ $eventForm->submissions_count }} pendaftar</span></div>@empty<div class="small text-muted mt-2">Belum ada formulir. Tambahkan dari tombol di bawah.</div>@endforelse</div>
          <div class="d-flex flex-wrap gap-2"><a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit Event</a><a href="{{ route('admin.event-forms.create', ['agenda_id' => $event->id]) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-plus-lg"></i> Formulir</a><a href="{{ route('agenda.show', $event) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a><form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline" onsubmit="return confirm('Hapus event {{ addslashes($event->nama) }} beserta formulirnya?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div>
        </div></article>
      </div>
    @empty
      <div class="col-12"><div class="card"><div class="card-body text-center py-5 text-muted"><i class="bi bi-calendar-x fs-1 d-block mb-2"></i>Belum ada event kegiatan. <a href="{{ route('admin.events.create') }}">Tambah event pertama</a>.</div></div></div>
    @endforelse
  </div>
  <div class="mt-4">{{ $events->links('pagination::bootstrap-5') }}</div>
</div>
@endsection