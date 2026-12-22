@extends('layouts.app')
@section('title', 'Data Komunitas Ekraf')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Data Komunitas Ekraf</h1>
      <p class="text-muted mb-0">Daftar komunitas dan perorangan kreatif yang mengajukan pendaftaran kegiatan Ekraf Badung.</p>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Status Pills Bar --}}
  <div class="status-pills-bar mb-3">
    <a href="{{ route('admin.communities.index', ['status' => 'approved', 'q' => request('q')]) }}"
       class="status-pill-link is-approved {{ request('status', 'approved') === 'approved' ? 'active' : '' }}">
      <span>Disetujui</span> <b>{{ $stats['approved'] }}</b>
    </a>
    <a href="{{ route('admin.communities.index', ['status' => 'pending', 'q' => request('q')]) }}"
       class="status-pill-link is-pending {{ request('status') === 'pending' ? 'active' : '' }}">
      <span>Menunggu</span> <b>{{ $stats['pending'] }}</b>
    </a>
    <a href="{{ route('admin.communities.index', ['status' => '', 'q' => request('q')]) }}"
       class="status-pill-link {{ request('status') === '' ? 'active' : '' }}">
      <span>Semua</span> <b>{{ $stats['all'] }}</b>
    </a>
  </div>

  {{-- Filter & Pencarian --}}
  <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
    <form method="GET" action="{{ route('admin.communities.index') }}" class="row g-3 align-items-center">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="col-12 col-md-8">
        <div class="input-group">
          <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0 bg-light" placeholder="Cari nama ketua, komunitas, email, atau no. WhatsApp...">
        </div>
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-filter"></i> Cari</button>
        @if(request('q') || request('status'))
          <a href="{{ route('admin.communities.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
        @endif
      </div>
    </form>
  </div>

  {{-- Tabel Komunitas --}}
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Nama Komunitas / Pendaftar</th>
              <th>Kontak (WA / Email)</th>
              <th>Event Dituju</th>
              <th>Status</th>
              <th>Tanggal Daftar</th>
              <th class="text-end pe-4">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($communities as $comm)
              <tr>
                <td class="ps-4">
                  <div class="fw-bold text-dark">{{ $comm->applicant_name ?? '—' }}</div>
                  <div class="small text-muted"><span class="badge bg-info-subtle text-dark border me-1">Komunitas</span> Kode: {{ $comm->registration_code ?: '—' }}</div>
                </td>
                <td>
                  <div>{{ $comm->applicant_phone ?? '—' }}</div>
                  <div class="small text-muted">{{ $comm->applicant_email ?? '—' }}</div>
                </td>
                <td>
                  <div class="text-dark fw-semibold">{{ $comm->form?->agenda?->nama ?? $comm->form?->title ?? '—' }}</div>
                </td>
                <td>
                  <span class="st st-{{ $comm->status }}">
                    @if($comm->status === 'approved') Disetujui
                    @elseif($comm->status === 'pending') Menunggu
                    @else Ditolak
                    @endif
                  </span>
                </td>
                <td class="text-muted small">{{ optional($comm->submitted_at)->translatedFormat('d M Y, H:i') }}</td>
                <td class="text-end pe-4 text-nowrap">
                  <a href="{{ route('admin.communities.show', $comm) }}" class="btn btn-xs btn-primary"><i class="bi bi-file-text"></i> Tinjau</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-5">
                  <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                  <h5 class="h6 fw-bold mb-1">Belum Ada Data Komunitas</h5>
                  <p class="small text-muted mb-0">Komunitas yang mendaftar event melalui formulir publik akan tampil di sini.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="mt-4">{{ $communities->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
