@extends('layouts.app')
@section('title', 'Formulir Event')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h1>Formulir Event</h1><p class="text-muted mb-0">Buat formulir pendaftaran dinamis untuk setiap event.</p></div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <div class="btn-group btn-group-sm bg-white border rounded-3 p-1 shadow-sm" role="group" aria-label="Switch View">
        <button type="button" class="btn btn-light px-3 py-1 active" data-view-mode="grid" id="btnGrid"><i class="bi bi-grid-3x3-gap"></i> Grid</button>
        <button type="button" class="btn btn-light px-3 py-1" data-view-mode="list" id="btnList"><i class="bi bi-list-ul"></i> List</button>
      </div>
      @if(auth()->user()?->canEdit())
        <a href="{{ route('admin.event-forms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Formulir</a>
      @endif
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Grid View --}}
  <div id="formsGridView" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    @forelse($forms as $form)
      <div class="col">
        <article class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
          <div class="bg-light position-relative" style="height: 110px; overflow: hidden;">
            @if($form->agenda && $form->agenda->imageUrl())
              <img src="{{ $form->agenda->imageUrl() }}" alt="{{ $form->agenda->nama }}" class="w-100 h-100" style="object-fit: cover;">
            @else
              <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-gradient text-muted">
                <i class="bi bi-ui-checks-grid fs-3 opacity-50"></i>
              </div>
            @endif
            <div class="position-absolute top-0 end-0 m-2">
              <span class="badge rounded-pill {{ $form->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }} shadow-sm px-2 py-1" style="font-size: 0.7rem;">
                {{ $form->statusLabel() }}
              </span>
            </div>
          </div>

          <div class="card-body p-3 d-flex flex-column">
            <div class="small text-muted mb-1 d-flex align-items-center gap-1">
              <i class="bi bi-calendar-event text-primary"></i> 
              <span class="fw-semibold text-dark">{{ $form->agenda->nama ?? 'Event Tidak Tertaut' }}</span>
              @if($form->agenda)<span class="text-muted">({{ $form->agenda->tanggal->translatedFormat('d M Y') }})</span>@endif
            </div>

            <h2 class="fs-5 mb-2 fw-bold text-dark text-truncate" title="{{ $form->title }}">{{ $form->title }}</h2>
            
            <div class="small text-muted mb-3 d-flex gap-3">
              <span><i class="bi bi-input-cursor-text"></i> {{ $form->fields()->count() }} field pertanyaan</span>
              <span><i class="bi bi-people"></i> {{ $form->submissions_count }} pendaftar</span>
            </div>

            <div class="d-flex flex-wrap gap-1 mt-auto pt-2 border-top">
              <a href="{{ route('admin.event-forms.show', $form) }}" class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;"><i class="bi bi-eye"></i> Detail</a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('admin.event-forms.edit', $form) }}" class="btn btn-xs btn-outline-primary py-1 px-2" style="font-size: 0.75rem;"><i class="bi bi-pencil"></i> Edit</a>
                <form method="POST" action="{{ route('admin.event-forms.destroy', $form) }}" class="d-inline ms-auto" onsubmit="return confirm('Hapus formulir ini beserta jawabannya?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-xs btn-outline-danger py-1 px-2" style="font-size: 0.75rem;" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </div>
          </div>
        </article>
      </div>
    @empty
      <div class="col-12"><div class="card"><div class="card-body text-center py-5 text-muted"><i class="bi bi-ui-checks-grid fs-1 d-block mb-2"></i>Belum ada formulir event. @if(auth()->user()?->canEdit())<a href="{{ route('admin.event-forms.create') }}">Buat formulir pertama</a>@endif.</div></div></div>
    @endforelse
  </div>

  {{-- List View --}}
  <div id="formsListView" class="card border-0 shadow-sm rounded-4 d-none">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width: 50px;">Banner</th>
            <th>Formulir &amp; Event</th>
            <th>Status</th>
            <th>Pendaftar</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($forms as $form)
          <tr>
            <td>
              @if($form->agenda && $form->agenda->imageUrl())
                <img src="{{ $form->agenda->imageUrl() }}" class="rounded" style="width: 44px; height: 44px; object-fit: cover;" alt="">
              @else
                <div class="rounded bg-light text-muted d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;"><i class="bi bi-ui-checks-grid"></i></div>
              @endif
            </td>
            <td>
              <div class="fw-bold text-dark"><a href="{{ route('admin.event-forms.show', $form) }}" class="text-decoration-none text-dark">{{ $form->title }}</a></div>
              <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i> {{ $form->agenda->nama ?? '—' }} &bull; {{ $form->fields()->count() }} field</div>
            </td>
            <td><span class="st st-{{ $form->status }}">{{ $form->statusLabel() }}</span></td>
            <td><span class="badge text-bg-light border">{{ $form->submissions_count }} pendaftar</span></td>
            <td class="text-end text-nowrap">
              <a href="{{ route('admin.event-forms.show', $form) }}" class="btn btn-xs btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('admin.event-forms.edit', $form) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                <form method="POST" action="{{ route('admin.event-forms.destroy', $form) }}" class="d-inline" onsubmit="return confirm('Hapus formulir ini beserta jawabannya?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted py-5">Belum ada formulir event.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4">{{ $forms->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const STORE_KEY = 'ekraf_admin_forms_view';
  const gridView = document.getElementById('formsGridView');
  const listView = document.getElementById('formsListView');
  const btnGrid = document.getElementById('btnGrid');
  const btnList = document.getElementById('btnList');

  function setMode(mode) {
    if (mode === 'list') {
      gridView.classList.add('d-none');
      listView.classList.remove('d-none');
      btnList.classList.add('active', 'btn-white', 'shadow-sm');
      btnGrid.classList.remove('active', 'btn-white', 'shadow-sm');
    } else {
      listView.classList.add('d-none');
      gridView.classList.remove('d-none');
      btnGrid.classList.add('active', 'btn-white', 'shadow-sm');
      btnList.classList.remove('active', 'btn-white', 'shadow-sm');
    }
    localStorage.setItem(STORE_KEY, mode);
  }

  btnGrid.addEventListener('click', () => setMode('grid'));
  btnList.addEventListener('click', () => setMode('list'));

  const saved = localStorage.getItem(STORE_KEY) || 'grid';
  setMode(saved);
})();
</script>
@endpush
