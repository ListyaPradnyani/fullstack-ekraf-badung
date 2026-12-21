@extends('layouts.app')
@section('title', 'Detail Agenda: ' . $agenda->nama)

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <span class="badge text-bg-warning mb-2">{{ $agenda->jenisLabel() }}</span>
      <h1>{{ $agenda->nama }}</h1>
      <p class="text-muted mb-0">{{ method_exists($agenda, 'dateRangeLabel') ? $agenda->dateRangeLabel() : $agenda->tanggal->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Kalender</a>
      @if(auth()->user()?->canEdit())
        <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
      @endif
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="max-width: 920px">
  <div class="card mb-4 border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
      <h2 class="h4 mb-4">Informasi Lengkap Meeting / Agenda</h2>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light">
            <div class="small text-muted">Tanggal</div>
            <div class="fw-bold"><i class="bi bi-calendar-event text-success me-1"></i> {{ method_exists($agenda, 'dateRangeLabel') ? $agenda->dateRangeLabel() : $agenda->tanggal->translatedFormat('d F Y') }}</div>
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
        @if(auth()->user()?->canEdit())
          <div class="d-flex gap-2">
            <a href="{{ route('agenda.edit', $agenda) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit Agenda</a>
            <form method="POST" action="{{ route('agenda.destroy', $agenda) }}" onsubmit="return confirm('Hapus meeting / agenda ini?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
            </form>
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Section: Daftar UMKM Peserta Terverifikasi (Disetujui) --}}
  <div class="card border-0 shadow-sm rounded-4 mb-5">
    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
      <div>
        <h2 class="h5 mb-1 fw-bold text-dark"><i class="bi bi-shop text-success me-2"></i> UMKM Peserta yang Disetujui</h2>
        <p class="small text-muted mb-0">Daftar pelaku usaha yang pengajuan peserta event-nya telah disetujui oleh admin.</p>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="badge text-bg-success px-3 py-2 fs-6"><i class="bi bi-check2-all me-1"></i> {{ $approvedSubmissions->count() }} UMKM</span>
        <div class="view-mode-switch" role="group" aria-label="Mode tampilan peserta">
          <button type="button" class="view-mode-btn active" data-view-mode="grid" aria-pressed="true">
            <i class="bi bi-grid-3x3-gap"></i> <span>Grid</span>
          </button>
          <button type="button" class="view-mode-btn" data-view-mode="list" aria-pressed="false">
            <i class="bi bi-list-ul"></i> <span>List</span>
          </button>
        </div>
      </div>
    </div>

    <div class="card-body p-4">
      @if($approvedSubmissions->isNotEmpty())
        {{-- MODE GRID --}}
        <div id="pesertaGridView" class="row row-cols-1 row-cols-md-2 g-3">
          @foreach($approvedSubmissions as $sub)
            @php
              $u = $sub->umkm;
              $foto = $u ? $u->filesOf('produk')->map->imageUrl()->filter()->first() : null;
            @endphp
            <div class="col">
              <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-light">
                <div class="position-relative bg-white" style="height: 110px;">
                  @if($foto)
                    <img src="{{ $foto }}" alt="{{ $u->nama_brand }}" class="w-100 h-100" style="object-fit: cover;">
                  @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-light"><i class="bi bi-shop fs-2"></i></div>
                  @endif
                  <div class="position-absolute top-0 end-0 m-2">
                    <span class="badge text-bg-success shadow-sm"><i class="bi bi-check-circle me-1"></i> Disetujui</span>
                  </div>
                  <div class="position-absolute bottom-0 start-0 m-2">
                    <span class="badge text-bg-light border shadow-sm">{{ $u?->kategori ?: 'Subsektor' }}</span>
                  </div>
                </div>
                <div class="card-body p-3">
                  <h3 class="h6 fw-bold text-dark mb-1 text-truncate">{{ $u?->nama_brand ?? 'Brand UMKM' }}</h3>
                  <div class="small text-muted mb-3 d-flex flex-column gap-1">
                    <div><i class="bi bi-person me-1"></i> <b>{{ $u?->nama_pelaku ?? '—' }}</b></div>
                    <div><i class="bi bi-geo-alt me-1"></i> {{ $u?->kecamatan ?? '—' }}</div>
                  </div>
                  <div class="d-flex gap-2">
                    @if($u)
                      <a href="{{ route('umkm.show', $u) }}" class="btn btn-xs btn-outline-secondary flex-grow-1"><i class="bi bi-eye"></i> Detail UMKM</a>
                    @endif
                    <a href="{{ route('admin.event-submissions.show', $sub) }}" class="btn btn-xs btn-primary flex-grow-1"><i class="bi bi-file-text"></i> Tinjau Form</a>
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>

        {{-- MODE LIST --}}
        <div id="pesertaListView" class="table-responsive d-none">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 50px;">Foto</th>
                <th>Brand &amp; Subsektor</th>
                <th>Pemilik</th>
                <th>Kecamatan</th>
                <th>No. WhatsApp</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($approvedSubmissions as $sub)
                @php
                  $u = $sub->umkm;
                  $foto = $u ? $u->filesOf('produk')->map->imageUrl()->filter()->first() : null;
                @endphp
                <tr>
                  <td>
                    @if($foto)
                      <img src="{{ $foto }}" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                    @else
                      <span class="badge bg-light text-muted border p-2"><i class="bi bi-shop"></i></span>
                    @endif
                  </td>
                  <td>
                    <div class="fw-bold text-dark">{{ $u?->nama_brand ?? '—' }}</div>
                    <div class="small text-muted" style="font-size: 0.75rem;">{{ $u?->kategori ?: 'Subsektor belum diisi' }}</div>
                  </td>
                  <td>{{ $u?->nama_pelaku ?? '—' }}</td>
                  <td>{{ $u?->kecamatan ?? '—' }}</td>
                  <td class="text-nowrap">{{ $u?->no_wa ?? '—' }}</td>
                  <td class="text-end text-nowrap">
                    @if($u)
                      <a href="{{ route('umkm.show', $u) }}" class="btn btn-xs btn-outline-secondary"><i class="bi bi-eye"></i> UMKM</a>
                    @endif
                    <a href="{{ route('admin.event-submissions.show', $sub) }}" class="btn btn-xs btn-primary"><i class="bi bi-file-text"></i> Pengajuan</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-center text-muted py-5">
          <i class="bi bi-shop fs-1 d-block mb-2 opacity-50"></i>
          <h5 class="h6 fw-bold mb-1">Belum Ada UMKM Peserta yang Disetujui</h5>
          <p class="small text-muted mb-0">Belum ada pengajuan peserta event dengan status disetujui untuk agenda atau event ini.</p>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const STORE_KEY = 'ekraf_agenda_peserta_view';
  const gridView = document.getElementById('pesertaGridView');
  const listView = document.getElementById('pesertaListView');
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
