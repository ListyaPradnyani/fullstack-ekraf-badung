@extends('layouts.app')
@section('title', 'UMKM Saya')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div><h1>UMKM saya</h1>
  <p class="text-muted mb-0">Data usaha yang kamu daftarkan. Klik “Edit” kapan saja untuk memperbarui.</p></div>
  <a href="{{ route('umkm.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Daftarkan UMKM</a>
</div></div>
@endsection
@section('content')
<div class="container">
  <div class="user-dashboard-intro card mb-4">
    <div class="card-body p-4 p-lg-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="dashboard-eyebrow"><i class="bi bi-stars"></i> Ruang kerja pelaku usaha</span>
          <h2 class="user-welcome-title mt-2 mb-2">Halo, {{ auth()->user()->name }} </h2>
          <p class="text-muted mb-0">Kelola profil usaha, pantau proses kurasi, dan pastikan data UMKM-mu selalu siap tampil di Ekraf Badung.</p>
        </div>
        <div class="col-lg-5">
          <div class="user-mini-stats">
            <div><b>{{ $umkms->count() }}</b><span>Total UMKM</span></div>
            <div><b>{{ $umkms->where('status', 'approved')->count() }}</b><span>Disetujui</span></div>
            <div><b>{{ $umkms->where('status', 'pending')->count() }}</b><span>Menunggu</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if($eventSubmissions->isNotEmpty())
    <div class="card mb-4 user-event-participation-card"><div class="card-body p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <span class="dashboard-eyebrow"><i class="bi bi-calendar-check"></i> Riwayat & Partisipasi Event</span>
          <h2 class="h4 mb-1 mt-1">Pendaftaran event saya</h2>
          <p class="small text-muted mb-0">Pantau status peninjauan pendaftaran event dari UMKM milik akun Anda.</p>
        </div>
        <a href="{{ route('home') }}#event" class="btn btn-sm btn-sun"><i class="bi bi-calendar-event"></i> Lihat agenda</a>
      </div>
      <div class="user-event-list">
        @foreach($eventSubmissions as $submission)
          <div class="user-event-item d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <div class="user-event-item-icon">
                @if($submission->status === 'approved')
                  <i class="bi bi-check2-circle text-success"></i>
                @elseif($submission->status === 'rejected')
                  <i class="bi bi-x-circle text-danger"></i>
                @else
                  <i class="bi bi-clock text-warning"></i>
                @endif
              </div>
              <div class="flex-grow-1 min-w-0">
                <b class="d-block text-truncate">{{ $submission->form?->agenda?->nama ?? 'Event' }}</b>
                <span class="small text-muted">{{ $submission->umkm?->nama_brand }} · {{ $submission->form?->title }}</span>
                @if($submission->status === 'rejected' && $submission->rejection_reason)
                  <div class="small text-danger mt-1"><strong>Alasan Penolakan:</strong> {{ $submission->rejection_reason }}</div>
                @endif
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              @if($submission->status === 'pending')
                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Menunggu Review</span>
              @elseif($submission->status === 'approved')
                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Disetujui</span>
              @elseif($submission->status === 'rejected')
                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
              @endif
              <span class="text-muted small ms-1">{{ optional($submission->submitted_at)->translatedFormat('d M Y') }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div></div>
  @endif

  @forelse($umkms as $u)
    @php($foto = $u->filesOf('produk')->map->imageUrl()->filter()->first())
    <div class="user-umkm-card card mb-3"><div class="card-body d-flex flex-wrap gap-3 align-items-center">
      @if($foto)<img src="{{ $foto }}" class="thumb" alt="">@else<div class="thumb d-flex align-items-center justify-content-center"><i class="bi bi-image fs-3 text-muted"></i></div>@endif
      <div class="flex-grow-1">
        <h2 class="h5 mb-1">{{ $u->nama_brand }} <span class="st st-{{ $u->status }} ms-1">{{ $u->statusLabel() }}</span></h2>
        <div class="text-muted small">{{ $u->nama_pelaku }} · {{ $u->kecamatan ?: '—' }} · diajukan {{ optional($u->submitted_at)->translatedFormat('d M Y') ?: '—' }}</div>
        @if($u->catatan_admin)<div class="mt-2 small"><i class="bi bi-chat-left-text"></i> <b>Catatan admin:</b> {{ $u->catatan_admin }}</div>@endif
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('umkm.show', $u) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a>
        <a href="{{ route('umkm.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
        <form method="POST" action="{{ route('umkm.destroy', $u) }}" onsubmit="return confirm('Hapus data {{ addslashes($u->nama_brand) }}? Tindakan ini tidak bisa dibatalkan.')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </div>
    </div></div>
  @empty
    <div class="card"><div class="card-body text-center py-5">
      <i class="bi bi-shop fs-1 text-muted"></i>
      <h2 class="h4 mt-2">Belum ada UMKM</h2>
      <p class="text-muted">Daftarkan usahamu agar bisa tampil di UMKM Directory Ekraf Badung.</p>
      <a href="{{ route('umkm.create') }}" class="btn btn-primary">Daftarkan UMKM</a>
    </div></div>
  @endforelse
</div>
@endsection
