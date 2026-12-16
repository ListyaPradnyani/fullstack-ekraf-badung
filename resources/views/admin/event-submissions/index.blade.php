@extends('layouts.app')
@section('title', 'Pengajuan Peserta Event')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Pengajuan Peserta Event</h1>
      <p class="text-muted mb-0">Kelola dan tinjau pendaftaran UMKM untuk seluruh event/formulir aktif.</p>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Ringkasan Status Cepat / Segmented Filter --}}
  <div class="status-pills-bar mb-3">
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => null, 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link {{ !request('status') ? 'active' : '' }}">
      <span>Semua</span> <b>{{ $stats['all'] }}</b>
    </a>
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => 'pending', 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link is-pending {{ request('status') === 'pending' ? 'active' : '' }}">
      <i class="bi bi-clock-history"></i> <span>Menunggu Review</span> <b>{{ $stats['pending'] }}</b>
    </a>
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => 'approved', 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link is-approved {{ request('status') === 'approved' ? 'active' : '' }}">
      <i class="bi bi-check-circle"></i> <span>Disetujui</span> <b>{{ $stats['approved'] }}</b>
    </a>
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => 'rejected', 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link is-rejected {{ request('status') === 'rejected' ? 'active' : '' }}">
      <i class="bi bi-x-circle"></i> <span>Ditolak</span> <b>{{ $stats['rejected'] }}</b>
    </a>
  </div>

  {{-- Filter Pencarian & Event + Toggle Mode Grid / List --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 bg-white p-3 rounded-4 border shadow-sm">
    <form method="GET" class="row g-2 align-items-center flex-grow-1">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="col-md-5">
        <select name="agenda_id" id="agenda_id" class="form-select">
          <option value="">Semua Event (Kegiatan)</option>
          @foreach($agendas ?? [] as $agenda)
            <option value="{{ $agenda->id }}" {{ request('agenda_id') == $agenda->id ? 'selected' : '' }}>
              {{ $agenda->nama }} ({{ optional($agenda->tanggal)->format('d/m/Y') }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <select name="event_form_id" id="event_form_id" class="form-select">
          <option value="">Semua Formulir Event</option>
          @foreach($forms as $form)
            <option value="{{ $form->id }}" {{ request('event_form_id') == $form->id ? 'selected' : '' }}>
              {{ $form->agenda?->nama ?? 'Event' }} — {{ $form->title }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
        @if(request('event_form_id') || request('agenda_id') || request('status'))
          <a href="{{ route('admin.event-submissions.index') }}" class="btn btn-outline-secondary" title="Reset Filter"><i class="bi bi-x-lg"></i></a>
        @endif
      </div>
    </form>

    <div class="view-mode-switch ms-auto" role="group" aria-label="Mode tampilan pengajuan">
      <button type="button" class="view-mode-btn active" data-view-mode="grid" aria-pressed="true">
        <i class="bi bi-grid-3x3-gap"></i> <span>Grid</span>
      </button>
      <button type="button" class="view-mode-btn" data-view-mode="list" aria-pressed="false">
        <i class="bi bi-list-ul"></i> <span>List</span>
      </button>
    </div>
  </div>

  {{-- MODE GRID --}}
  <div id="submissionGridView" class="admin-umkm-grid mb-4">
    @forelse($submissions as $submission)
      @php($foto = $submission->umkm?->filesOf('produk')->map->imageUrl()->filter()->first())
      <article class="admin-u-card">
        <div class="admin-u-media">
          @if($foto)
            <img src="{{ $foto }}" alt="{{ $submission->umkm?->nama_brand }}" loading="lazy" onerror="this.style.display='none'">
          @else
            <div class="admin-u-placeholder"><i class="bi bi-shop"></i></div>
          @endif

          <div class="admin-u-top">
            <span class="st st-{{ $submission->status === 'approved' ? 'approved' : ($submission->status === 'rejected' ? 'rejected' : 'pending') }}">
              @if($submission->status === 'pending') Menunggu
              @elseif($submission->status === 'approved') Disetujui
              @elseif($submission->status === 'rejected') Ditolak
              @endif
            </span>
          </div>

          <span class="admin-u-sub text-truncate" style="max-width: 90%;">{{ $submission->form?->agenda?->nama ?? 'Event' }}</span>
        </div>

        <div class="admin-u-body">
          <h2 class="admin-u-title" title="{{ $submission->umkm?->nama_brand }}">{{ $submission->umkm?->nama_brand ?? '—' }}</h2>
          <div class="admin-u-meta mb-2">
            <span><i class="bi bi-person"></i> {{ $submission->umkm?->nama_pelaku ?? $submission->user?->name }}</span>
            <span><i class="bi bi-calendar3"></i> {{ optional($submission->submitted_at)->translatedFormat('d M Y') }}</span>
          </div>
          <div class="small text-muted mb-3 text-truncate">
            <i class="bi bi-ui-checks"></i> {{ $submission->form?->title }}
          </div>
          <div class="admin-u-actions">
            <a href="{{ route('admin.event-submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary w-100">
              <i class="bi bi-eye"></i> Detail &amp; Review
            </a>
          </div>
        </div>
      </article>
    @empty
      <div class="col-12 text-center text-muted py-5 bg-white rounded-4 border" style="grid-column: 1 / -1;">
        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
        Belum ada pengajuan peserta event yang ditemukan.
      </div>
    @endforelse
  </div>

  {{-- MODE LIST (Tabel) --}}
  <div id="submissionListView" class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 d-none">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">Event / Formulir</th>
              <th>UMKM &amp; Pemilik</th>
              <th>Waktu Kirim</th>
              <th>Status Review</th>
              <th>Reviewer</th>
              <th class="text-end pe-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($submissions as $submission)
              <tr>
                <td class="ps-3">
                  <div class="fw-bold text-dark">{{ $submission->form?->agenda?->nama ?? 'Event' }}</div>
                  <div class="text-muted small">{{ $submission->form?->title }}</div>
                </td>
                <td>
                  <div class="fw-semibold text-primary">{{ $submission->umkm?->nama_brand ?? '—' }}</div>
                  <div class="text-muted small">{{ $submission->umkm?->nama_pelaku ?? $submission->user?->name }}</div>
                </td>
                <td class="text-nowrap small text-muted">
                  {{ optional($submission->submitted_at)->translatedFormat('d M Y H:i') }}
                </td>
                <td>
                  @if($submission->status === 'pending')
                    <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-clock me-1"></i> Menunggu Review</span>
                  @elseif($submission->status === 'approved')
                    <span class="badge bg-success px-2 py-1"><i class="bi bi-check-circle me-1"></i> Disetujui</span>
                  @elseif($submission->status === 'rejected')
                    <span class="badge bg-danger px-2 py-1"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                  @endif
                </td>
                <td class="small text-muted">
                  {{ $submission->reviewer?->name ?? '—' }}
                </td>
                <td class="text-end pe-3 text-nowrap">
                  <a href="{{ route('admin.event-submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye"></i> Detail &amp; Review
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-5">
                  <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                  Belum ada pengajuan peserta event yang ditemukan.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  @if($submissions->hasPages())
    <div class="mt-4">
      {{ $submissions->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
  const STORE_KEY = 'ekraf_admin_submissions_view';
  const gridView = document.getElementById('submissionGridView');
  const listView = document.getElementById('submissionListView');
  const modeBtns = document.querySelectorAll('[data-view-mode]');

  let currentMode = localStorage.getItem(STORE_KEY) || 'grid';
  if (currentMode !== 'grid' && currentMode !== 'list') currentMode = 'grid';

  function applyMode(mode) {
    currentMode = mode;
    localStorage.setItem(STORE_KEY, mode);

    const isGrid = mode === 'grid';
    gridView?.classList.toggle('d-none', !isGrid);
    listView?.classList.toggle('d-none', isGrid);

    modeBtns.forEach(b => {
      const on = b.dataset.viewMode === mode;
      b.classList.toggle('active', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  }

  modeBtns.forEach(b => {
    b.addEventListener('click', () => applyMode(b.dataset.viewMode));
  });

  applyMode(currentMode);
})();
</script>
@endpush
