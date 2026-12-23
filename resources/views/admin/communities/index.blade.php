@extends('layouts.app')
@section('title', 'Data Pendaftar Komunitas Ekraf')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Pendaftar Komunitas Ekraf</h1>
      <p class="text-muted mb-0">Daftar pengajuan pendaftaran dan pemetaan jejaring komunitas kreatif Badung.</p>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('ok') }}
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  @endif

  {{-- Status Pills Bar --}}
  <div class="status-pills-bar mb-3">
    <a href="{{ route('admin.communities.index', ['status' => 'approved', 'community_id' => request('community_id'), 'q' => request('q')]) }}"
       class="status-pill-link is-approved {{ request('status', 'approved') === 'approved' ? 'active' : '' }}">
      <span>Disetujui</span> <b>{{ $stats['approved'] }}</b>
    </a>
    <a href="{{ route('admin.communities.index', ['status' => 'pending', 'community_id' => request('community_id'), 'q' => request('q')]) }}"
       class="status-pill-link is-pending {{ request('status') === 'pending' ? 'active' : '' }}">
      <span>Menunggu</span> <b>{{ $stats['pending'] }}</b>
    </a>
    <a href="{{ route('admin.communities.index', ['status' => '', 'community_id' => request('community_id'), 'q' => request('q')]) }}"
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
      <div class="col-md-4">
        <select name="community_id" class="form-select bg-light">
          <option value="">— Semua Komunitas —</option>
          @foreach($masterCommunities as $mc)
            <option value="{{ $mc->id }}" @selected(request('community_id') == $mc->id)>{{ $mc->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-5">
        <div class="input-group">
          <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0 bg-light" placeholder="Cari nama komunitas, pengurus, email...">
        </div>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
        @if(request('q') || request('status') || request('community_id'))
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
              <th class="ps-4">Komunitas Tujuan</th>
              <th>Nama Komunitas Pendaftar</th>
              <th>Pengurus / PIC</th>
              <th>Kontak (WA / Email)</th>
              <th>Status</th>
              <th>Tanggal Daftar</th>
              <th class="text-end pe-4">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($communities as $comm)
              <tr>
                <td class="ps-4">
                  <span class="badge bg-primary-subtle text-primary border">{{ $comm->community?->name ?? 'Komunitas Umum' }}</span>
                </td>
                <td class="fw-bold text-dark">{{ $comm->nama_komunitas }}</td>
                <td>{{ $comm->nama_pengurus ?? '—' }}</td>
                <td>
                  <div>{{ $comm->no_wa ?? '—' }}</div>
                  <div class="small text-muted">{{ $comm->email ?? '—' }}</div>
                </td>
                <td>
                  <span class="badge {{ in_array($comm->status, ['approved', 'disetujui']) ? 'bg-success' : (in_array($comm->status, ['rejected', 'ditolak']) ? 'bg-danger' : 'bg-warning text-dark') }}">
                    {{ $comm->statusLabel() }}
                  </span>
                </td>
                <td class="text-muted small">{{ optional($comm->created_at)->translatedFormat('d M Y, H:i') }}</td>
                <td class="text-end pe-4 text-nowrap">
                  <a href="{{ route('admin.communities.show', $comm) }}" class="btn btn-xs btn-primary"><i class="bi bi-file-text"></i> Tinjau</a>
                  @if(!auth()->user()->isReadOnlyAdmin())
                    <form action="{{ route('admin.communities.destroy', $comm) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-xs btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-5">
                  <i class="bi bi-inboxes fs-1 d-block mb-2 opacity-50"></i>
                  <h5 class="h6 fw-bold mb-1">Belum Ada Pendaftar Komunitas</h5>
                  <p class="small text-muted mb-0">Pengajuan pendaftaran komunitas dari halaman publik akan tampil di sini.</p>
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
