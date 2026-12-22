@extends('layouts.app')
@section('title', 'Data UMKM')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Data UMKM</h1>
      <p class="text-muted mb-0">{{ $umkms->total() }} data ditemukan. Cek dalam mode Grid atau List, termasuk UMKM yang sudah dipublikasikan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('admin.umkm-form-fields.index') }}" class="btn btn-outline-success"><i class="bi bi-ui-checks"></i> Kelola Pertanyaan Form</a>
      <a href="{{ route('admin.umkm.export-excel', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Export Excel (.xlsx)</a>
      @if(auth()->user()?->canEdit())
        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-file-earmark-arrow-up"></i> Import Excel</button>
        <a href="{{ route('umkm.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah UMKM</a>
      @endif
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Ringkasan Status Cepat (Publish, Menunggu, Ditolak) --}}
  <div class="status-pills-bar mb-3">
    <a href="{{ route('admin.umkm.index', array_filter(['q' => request('q'), 'kecamatan' => request('kecamatan'), 'event' => request('event')])) }}"
       class="status-pill-link {{ !request('status') ? 'active' : '' }}">
      <span>Semua</span> <b>{{ $statusCounts['all'] }}</b>
    </a>
    <a href="{{ route('admin.umkm.index', array_filter(['q' => request('q'), 'kecamatan' => request('kecamatan'), 'event' => request('event'), 'status' => 'approved'])) }}"
       class="status-pill-link is-approved {{ request('status') === 'approved' ? 'active' : '' }}">
      <i class="bi bi-globe2"></i> <span>Publish (Disetujui)</span> <b>{{ $statusCounts['approved'] }}</b>
    </a>
    <a href="{{ route('admin.umkm.index', array_filter(['q' => request('q'), 'kecamatan' => request('kecamatan'), 'event' => request('event'), 'status' => 'pending'])) }}"
       class="status-pill-link is-pending {{ request('status') === 'pending' ? 'active' : '' }}">
      <i class="bi bi-hourglass-split"></i> <span>Menunggu Kurasi</span> <b>{{ $statusCounts['pending'] }}</b>
    </a>
    <a href="{{ route('admin.umkm.index', array_filter(['q' => request('q'), 'kecamatan' => request('kecamatan'), 'event' => request('event'), 'status' => 'rejected'])) }}"
       class="status-pill-link is-rejected {{ request('status') === 'rejected' ? 'active' : '' }}">
      <i class="bi bi-x-circle"></i> <span>Ditolak</span> <b>{{ $statusCounts['rejected'] }}</b>
    </a>
  </div>

  {{-- Filter Pencarian --}}
  <form method="GET" class="row g-2 mb-3 align-items-center">
    <div class="col-md-3">
      <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari brand, pemilik, subsektor, WA…">
    </div>
    <div class="col-md-3">
      <input name="event" value="{{ request('event') }}" class="form-control" placeholder="Filter event (mis. Mangucita)…">
    </div>
    <div class="col-md-2">
      <select name="kecamatan" class="form-select">
        <option value="">Semua kecamatan</option>
        @foreach(config('ekraf.kecamatan') as $k)<option @selected(request('kecamatan') === $k)>{{ $k }}</option>@endforeach
      </select>
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="">Semua status</option>
        @foreach(\App\Models\Umkm::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
      </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-primary flex-grow-1">Filter</button>
      @if(request('q') || request('event') || request('kecamatan') || request('status'))
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
      @endif
    </div>
  </form>

  {{-- Toolbar Aksi Massal + Toggle Mode Grid / List --}}
  <form method="POST" action="{{ route('admin.umkm.bulk') }}" id="bulk">
    @csrf
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 p-3 bg-white rounded-4 border border-success-subtle">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        @if(auth()->user()?->canEdit())
          <label class="form-check-label d-inline-flex align-items-center gap-2 me-2 small fw-semibold cursor-pointer">
            <input type="checkbox" class="form-check-input m-0" id="all" aria-label="Pilih semua">
            <span>Pilih semua</span>
          </label>
          <select name="aksi" class="form-select form-select-sm w-auto" required>
            <option value="">Aksi terpilih…</option>
            <option value="approved">Setujui &amp; Publish ke Website</option>
            <option value="rejected">Tolak</option>
            <option value="pending">Kembalikan ke Menunggu</option>
            <option value="hapus">Hapus</option>
          </select>
          <button class="btn btn-sm btn-sun" onclick="return this.form.aksi.value !== 'hapus' || confirm('Hapus data terpilih beserta berkasnya?')">Terapkan</button>
        @else
          <span class="small text-muted"><i class="bi bi-shield-lock me-1"></i> Mode Read-Only (Aksi massal dinonaktifkan)</span>
        @endif
      </div>

      <div class="view-mode-switch" role="group" aria-label="Mode tampilan data UMKM">
        <button type="button" class="view-mode-btn active" data-view-mode="grid" aria-pressed="true">
          <i class="bi bi-grid-3x3-gap"></i> <span>Grid</span>
        </button>
        <button type="button" class="view-mode-btn" data-view-mode="list" aria-pressed="false">
          <i class="bi bi-list-ul"></i> <span>List</span>
        </button>
      </div>
    </div>

    {{-- MODE GRID (Tampilan kartu rapi & lega ala landing page) --}}
    <div id="umkmGridView" class="admin-umkm-grid">
      @forelse($umkms as $u)
        @php($foto = $u->filesOf('produk')->map->imageUrl()->filter()->first())
        <article class="admin-u-card">
          <div class="admin-u-media">
            @if($foto)
              <img src="{{ $foto }}" alt="{{ $u->nama_brand }}" loading="lazy" onerror="this.style.display='none'">
            @else
              <div class="admin-u-placeholder"><i class="bi bi-shop"></i></div>
            @endif

            <div class="admin-u-top">
              <span class="st st-{{ $u->status }}">
                @if($u->status === 'approved')
                  <i class="bi bi-globe2 me-1"></i>Publish (Disetujui)
                @else
                  {{ $u->statusLabel() }}
                @endif
              </span>
              @if(auth()->user()?->canEdit())
                <label class="admin-u-cb-pill" title="Pilih {{ $u->nama_brand }}">
                  <input type="checkbox" class="form-check-input row-cb-grid m-0" name="ids[]" value="{{ $u->id }}" data-id="{{ $u->id }}">
                </label>
              @endif
            </div>

            <span class="admin-u-sub">{{ $u->kategori ?: 'Belum ada subsektor' }}</span>
          </div>

          <div class="admin-u-body">
            <h2 class="admin-u-title" title="{{ $u->nama_brand }}">{{ $u->nama_brand }}</h2>
            <div class="admin-u-meta">
              <span><i class="bi bi-person"></i> {{ $u->nama_pelaku }}</span>
              <span><i class="bi bi-geo-alt"></i> {{ $u->kecamatan ?: '—' }}</span>
            </div>
            @if($u->hasParticipatedInEvent())
              <div class="d-flex flex-wrap gap-1 mb-2">
                @foreach($u->eventParticipationHistory()->take(2) as $hist)
                  <span class="badge text-bg-light border border-success-subtle text-success-emphasis" title="Pernah mengikuti event">
                    <i class="bi bi-calendar-check me-1"></i>{{ $hist['event'] }} ({{ $hist['year'] }})
                  </span>
                @endforeach
              </div>
            @endif
            <div class="admin-u-actions">
              <a href="{{ route('umkm.show', $u) }}" class="btn btn-sm btn-outline-secondary flex-grow-1">
                <i class="bi bi-eye"></i> Detail
              </a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('umkm.edit', $u) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <button type="submit" form="del-{{ $u->id }}" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $u->nama_brand }}">
                  <i class="bi bi-trash"></i>
                </button>
              @endif
            </div>
          </div>
        </article>
      @empty
        <div class="col-12 text-center text-muted py-5 bg-white rounded-4 border" style="grid-column: 1 / -1;">
          <i class="bi bi-shop fs-1 d-block mb-2 opacity-50"></i>
          Tidak ada data UMKM pada filter ini.
        </div>
      @endforelse
    </div>

    {{-- MODE LIST (Tabel ringkas dengan tipografi halus) --}}
    <div id="umkmListView" class="table-wrap d-none">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              @if(auth()->user()?->canEdit())
                <th style="width:36px"></th>
              @endif
              <th>Foto</th>
              <th>Brand &amp; Subsektor</th>
              <th>Pemilik</th>
              <th>Kecamatan</th>
              <th>No. WA</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
          @forelse($umkms as $u)
            @php($f = $u->filesOf('produk')->map->imageUrl()->filter()->first())
            <tr>
              @if(auth()->user()?->canEdit())
                <td><input type="checkbox" class="form-check-input row-cb-list" name="ids[]" value="{{ $u->id }}" data-id="{{ $u->id }}" disabled></td>
              @endif
              <td>
                @if($f)
                  <img src="{{ $f }}" class="thumb" style="width:46px;height:46px;border-radius:10px" alt="" loading="lazy" onerror="this.style.visibility='hidden'">
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td>
                <div class="fw-bold text-dark">{{ $u->nama_brand }}</div>
                <div class="text-muted mb-1" style="font-size: .78rem;">{{ $u->kategori ?: 'Subsektor belum diisi' }}</div>
                @if($u->hasParticipatedInEvent())
                  <div class="d-flex flex-wrap gap-1">
                    @foreach($u->eventParticipationHistory()->take(2) as $hist)
                      <span class="badge text-bg-light border border-success-subtle text-success-emphasis" style="font-size: 0.68rem;" title="Pernah mengikuti event">
                        <i class="bi bi-calendar-check me-1"></i>{{ $hist['event'] }} ({{ $hist['year'] }})
                      </span>
                    @endforeach
                  </div>
                @endif
              </td>
              <td>{{ $u->nama_pelaku }}</td>
              <td>{{ $u->kecamatan ?: '—' }}</td>
              <td class="text-nowrap">{{ $u->no_wa ?: '—' }}</td>
              <td>
                <span class="st st-{{ $u->status }}">
                  @if($u->status === 'approved')
                    <i class="bi bi-globe2 me-1"></i>Publish (Disetujui)
                  @else
                    {{ $u->statusLabel() }}
                  @endif
                </span>
              </td>
              <td class="text-end text-nowrap">
                <a href="{{ route('umkm.show', $u) }}" class="btn btn-xs btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a>
                @if(auth()->user()?->canEdit())
                  <a href="{{ route('umkm.edit', $u) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                  <button type="submit" form="del-{{ $u->id }}" class="btn btn-xs btn-outline-danger" aria-label="Hapus {{ $u->nama_brand }}"><i class="bi bi-trash"></i></button>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="{{ auth()->user()?->canEdit() ? 8 : 7 }}" class="text-center text-muted py-5">Tidak ada data.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </form>

  @if(auth()->user()?->canEdit())
    @foreach($umkms as $u)
      <form id="del-{{ $u->id }}" method="POST" action="{{ route('umkm.destroy', $u) }}" onsubmit="return confirm('Hapus {{ addslashes($u->nama_brand) }} beserta semua berkasnya?')">@csrf @method('DELETE')</form>
    @endforeach
  @endif

  <div class="mt-4">{{ $umkms->links('pagination::bootstrap-5') }}</div>
</div>

@if(auth()->user()?->canEdit())
  {{-- Modal Import Excel --}}
  <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content rounded-4 border-0 shadow">
        <form action="{{ route('admin.umkm.import-excel') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header border-bottom">
            <h5 class="modal-title fw-bold text-success" id="importModalLabel"><i class="bi bi-file-earmark-arrow-up me-1"></i> Import Data UMKM (.xlsx / .csv)</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <p class="small text-muted mb-3">Unggah berkas Excel atau CSV untuk mengimpor data UMKM secara massal ke dalam sistem. Data dengan nama brand yang sama akan dilewati secara otomatis untuk mencegah duplikasi.</p>
            
            <div class="mb-3 p-3 bg-light rounded-3 border text-center">
              <span class="d-block small fw-semibold text-dark mb-2">Belum memiliki format template?</span>
              <a href="{{ route('admin.umkm.import-template') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i> Unduh Template Excel</a>
            </div>

            <div class="mb-3">
              <label for="file" class="form-label fw-semibold">Pilih Berkas (.xlsx / .csv) <span class="text-danger">*</span></label>
              <input type="file" id="file" name="file" class="form-control" accept=".xlsx, .csv, text/csv" required>
              <div class="form-text">Maksimal ukuran berkas 5MB.</div>
            </div>
          </div>
          <div class="modal-footer bg-light border-top rounded-bottom-4">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success"><i class="bi bi-upload me-1"></i> Mulai Import</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endif
@endsection

@push('scripts')
<script>
(function () {
  const STORE_KEY = 'ekraf_admin_umkm_view';
  const gridView = document.getElementById('umkmGridView');
  const listView = document.getElementById('umkmListView');
  const modeBtns = document.querySelectorAll('[data-view-mode]');
  const allCb = document.getElementById('all');
  const gridCbs = () => Array.from(document.querySelectorAll('.row-cb-grid'));
  const listCbs = () => Array.from(document.querySelectorAll('.row-cb-list'));

  let currentMode = localStorage.getItem(STORE_KEY) || 'grid';
  if (currentMode !== 'grid' && currentMode !== 'list') currentMode = 'grid';

  function syncSelection(fromCbs, toCbs) {
    const selected = new Set(fromCbs.filter(c => c.checked).map(c => c.dataset.id));
    toCbs.forEach(c => { c.checked = selected.has(c.dataset.id); });
  }

  function applyMode(mode) {
    const prevMode = currentMode;
    currentMode = mode;
    localStorage.setItem(STORE_KEY, mode);

    if (prevMode !== mode) {
      if (mode === 'list') syncSelection(gridCbs(), listCbs());
      else syncSelection(listCbs(), gridCbs());
    }

    const isGrid = mode === 'grid';
    gridView?.classList.toggle('d-none', !isGrid);
    listView?.classList.toggle('d-none', isGrid);

    // Hanya aktifkan checkbox pada tampilan yang aktif agar tidak duplikat saat submit
    gridCbs().forEach(c => { c.disabled = !isGrid; });
    listCbs().forEach(c => { c.disabled = isGrid; });

    modeBtns.forEach(b => {
      const on = b.dataset.viewMode === mode;
      b.classList.toggle('active', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });

    if (allCb) {
      const activeCbs = isGrid ? gridCbs() : listCbs();
      allCb.checked = activeCbs.length > 0 && activeCbs.every(c => c.checked);
    }
  }

  modeBtns.forEach(b => {
    b.addEventListener('click', () => applyMode(b.dataset.viewMode));
  });

  allCb?.addEventListener('change', e => {
    const activeCbs = currentMode === 'grid' ? gridCbs() : listCbs();
    activeCbs.forEach(c => { c.checked = e.target.checked; });
  });

  applyMode(currentMode);
})();
</script>
@endpush
