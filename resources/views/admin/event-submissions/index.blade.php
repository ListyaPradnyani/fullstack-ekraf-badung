@extends('layouts.app')
@section('title', 'Pengajuan Peserta Event')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Pengajuan Peserta Event</h1>
      <p class="text-muted mb-0">Kelola dan tinjau pendaftaran Pelaku Usaha (UMKM) maupun Komunitas untuk seluruh event/formulir aktif.</p>
    </div>
    <div>
      <a href="{{ route('admin.event-submissions.export-excel', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel (.xlsx)</a>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Ringkasan Status Cepat / Segmented Filter --}}
  <div class="status-pills-bar mb-3">
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => null, 'applicant_type' => request('applicant_type'), 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link {{ !request('status') ? 'active' : '' }}">
      <span>Semua</span> <b>{{ $stats['all'] }}</b>
    </a>
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => 'pending', 'applicant_type' => request('applicant_type'), 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link is-pending {{ request('status') === 'pending' ? 'active' : '' }}">
      <span>Menunggu</span> <b>{{ $stats['pending'] }}</b>
    </a>
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => 'approved', 'applicant_type' => request('applicant_type'), 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link is-approved {{ request('status') === 'approved' ? 'active' : '' }}">
      <span>Disetujui</span> <b>{{ $stats['approved'] }}</b>
    </a>
    <a href="{{ route('admin.event-submissions.index', array_filter(['status' => 'rejected', 'applicant_type' => request('applicant_type'), 'event_form_id' => request('event_form_id'), 'agenda_id' => request('agenda_id')])) }}"
       class="status-pill-link is-rejected {{ request('status') === 'rejected' ? 'active' : '' }}">
      <span>Ditolak</span> <b>{{ $stats['rejected'] }}</b>
    </a>
  </div>

  {{-- Filter Bar & View Toggle --}}
  <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 d-flex flex-wrap flex-row align-items-center gap-3">
    <form method="GET" action="{{ route('admin.event-submissions.index') }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif

      <div style="min-width: 190px;">
        <select name="applicant_type" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Tipe Pendaftar</option>
          <option value="pelaku_usaha" @selected(request('applicant_type') === 'pelaku_usaha')>Pelaku Usaha (UMKM)</option>
          <option value="komunitas" @selected(request('applicant_type') === 'komunitas')>Komunitas Ekraf</option>
        </select>
      </div>

      <div class="flex-grow-1" style="min-width: 220px;">
        <select name="event_form_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Formulir Event</option>
          @foreach($forms as $form)
            <option value="{{ $form->id }}" @selected(request('event_form_id') == $form->id)>
              {{ $form->agenda?->nama ? '[' . $form->agenda->nama . '] ' : '' }}{{ $form->title }}
            </option>
          @endforeach
        </select>
      </div>

      <div style="min-width: 180px;">
        <select name="agenda_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Agenda Kegiatan</option>
          @foreach($agendas as $agenda)
            <option value="{{ $agenda->id }}" @selected(request('agenda_id') == $agenda->id)>{{ $agenda->nama }}</option>
          @endforeach
        </select>
      </div>

      @if(request('event_form_id') || request('agenda_id') || request('status') || request('applicant_type'))
        <a href="{{ route('admin.event-submissions.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg me-1"></i> Reset</a>
      @endif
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
      @php
        $foto = $submission->umkm?->filesOf('produk')->map->imageUrl()->filter()->first();
        $brandOrName = $submission->umkm?->nama_brand ?? $submission->applicant_name ?? '—';
        $personOrType = $submission->umkm?->nama_pelaku ?? ($submission->applicant_type === 'komunitas' ? 'Komunitas / Perorangan' : 'Pelaku Usaha');
        $isKomunitas = $submission->applicant_type === 'komunitas';
      @endphp
      <article class="admin-u-card">
        <div class="admin-u-media">
          @if($foto)
            <img src="{{ $foto }}" alt="{{ $brandOrName }}" loading="lazy" onerror="this.style.display='none'">
          @else
            <div class="admin-u-placeholder"><i class="bi bi-{{ $isKomunitas ? 'people' : 'shop' }}"></i></div>
          @endif

          <div class="admin-u-top d-flex gap-1">
            <span class="badge bg-{{ $isKomunitas ? 'info text-dark' : 'success text-white' }}" style="font-size: 0.7rem;">
              {{ $isKomunitas ? 'Komunitas' : 'UMKM' }}
            </span>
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
          <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
            <h2 class="admin-u-title mb-0" title="{{ $brandOrName }}">{{ $brandOrName }}</h2>
            @if($submission->registration_code)
              <span class="badge bg-light text-secondary font-monospace" style="font-size: 0.7rem;">{{ $submission->registration_code }}</span>
            @endif
          </div>
          <div class="admin-u-meta mb-2">
            <span><i class="bi bi-person"></i> {{ $personOrType }}</span>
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
              <th>Pendaftar / UMKM</th>
              <th>Tipe</th>
              <th>Kode Registrasi</th>
              <th>Waktu Kirim</th>
              <th>Status Review</th>
              <th>Reviewer</th>
              <th class="text-end pe-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($submissions as $submission)
              @php
                $brandOrName = $submission->umkm?->nama_brand ?? $submission->applicant_name ?? '—';
                $personOrType = $submission->umkm?->nama_pelaku ?? ($submission->applicant_type === 'komunitas' ? 'Komunitas / Perorangan' : 'Pelaku Usaha');
                $isKomunitas = $submission->applicant_type === 'komunitas';
              @endphp
              <tr>
                <td class="ps-3">
                  <div class="fw-bold text-dark">{{ $submission->form?->title ?? '—' }}</div>
                  <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i> {{ $submission->form?->agenda?->nama ?? '—' }}</div>
                </td>
                <td>
                  <div class="fw-semibold text-dark">{{ $brandOrName }}</div>
                  <div class="small text-muted">{{ $personOrType }}</div>
                </td>
                <td>
                  <span class="badge bg-{{ $isKomunitas ? 'info text-dark' : 'success' }}">
                    {{ $isKomunitas ? 'Komunitas' : 'UMKM' }}
                  </span>
                </td>
                <td>
                  @if($submission->registration_code)
                    <span class="font-monospace small badge bg-light text-dark border">{{ $submission->registration_code }}</span>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td class="small text-muted text-nowrap">{{ optional($submission->submitted_at)->translatedFormat('d M Y, H:i') }}</td>
                <td>
                  <span class="st st-{{ $submission->status === 'approved' ? 'approved' : ($submission->status === 'rejected' ? 'rejected' : 'pending') }}">
                    @if($submission->status === 'pending') Menunggu
                    @elseif($submission->status === 'approved') Disetujui
                    @elseif($submission->status === 'rejected') Ditolak
                    @endif
                  </span>
                </td>
                <td class="small text-muted">{{ $submission->reviewer?->name ?? '—' }}</td>
                <td class="text-end pe-3 text-nowrap">
                  <a href="{{ route('admin.event-submissions.show', $submission) }}" class="btn btn-xs btn-primary"><i class="bi bi-eye"></i> Detail</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-5">Belum ada pengajuan peserta event.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="mt-4">{{ $submissions->links('pagination::bootstrap-5') }}</div>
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
    modeBtns.forEach(btn => {
      const isActive = btn.getAttribute('data-view-mode') === mode;
      btn.classList.toggle('active', isActive);
      btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
    if (mode === 'grid') {
      gridView.classList.remove('d-none');
      listView.classList.add('d-none');
    } else {
      gridView.classList.add('d-none');
      listView.classList.remove('d-none');
    }
  }

  modeBtns.forEach(btn => {
    btn.addEventListener('click', () => applyMode(btn.getAttribute('data-view-mode')));
  });

  applyMode(currentMode);
})();
</script>
@endpush
