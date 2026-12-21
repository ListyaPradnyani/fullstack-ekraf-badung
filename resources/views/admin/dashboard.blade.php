@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Dashboard Admin</h1>
      <p class="text-muted mb-0">Ringkasan kurasi UMKM Directory, kalender internal, dan manajemen pengguna.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      @if(auth()->user()?->canEdit())
        <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-primary"><i class="bi bi-newspaper"></i> Tambah Artikel</a>
      @endif
      <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-journal-text"></i> Kelola Artikel</a>
      @if(auth()->user()?->canEdit())
        <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
      @endif
      <a href="{{ route('agenda.index') }}" class="btn btn-primary"><i class="bi bi-calendar3"></i> Kalender Agenda</a>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  <div class="row g-3 mb-4">
    @foreach([
      ['Total UMKM', $stat['total'], 'var(--ink)'],
      ['Menunggu kurasi', $stat['pending'], '#8a5a00'],
      ['Disetujui', $stat['approved'], '#14673d'],
      ['Ditolak', $stat['rejected'], '#a1281c'],
      ['Total Pengguna', $stat['total_users'], 'var(--leaf)'],
    ] as [$l, $n, $c])
      <div class="col-6 col-lg"><div class="stat"><b style="color:{{ $c }}">{{ $n }}</b><span>{{ $l }}</span></div></div>
    @endforeach
  </div>

  <div class="row g-4 mb-4">
    <div class="col-lg-7">
      <div class="card h-100"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h4 mb-0">Menunggu kurasi</h2>
          <a href="{{ route('admin.umkm.index', ['status' => 'pending']) }}" class="small fw-bold">Lihat semua</a>
        </div>
        @forelse($terbaru as $u)
          <div class="d-flex justify-content-between align-items-center py-2 border-top gap-2">
            <div><b>{{ $u->nama_brand }}</b><div class="small text-muted">{{ $u->nama_pelaku }} · {{ $u->kecamatan ?: '—' }}</div></div>
            <div class="d-flex gap-2">
              <a href="{{ route('umkm.show', $u) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('umkm.edit', $u) }}" class="btn btn-sm btn-outline-primary">Tinjau</a>
              @endif
            </div>
          </div>
        @empty
          <p class="text-muted mb-0">Tidak ada data yang menunggu.</p>
        @endforelse
      </div></div>
    </div>

    <div class="col-lg-5">
      <div class="card h-100"><div class="card-body p-4">
        <h2 class="h4 mb-3">UMKM per kecamatan</h2>
        @php($maks = max(1, $perKecamatan->max() ?? 1))
        @foreach(config('ekraf.kecamatan') as $k)
          @php($n = $perKecamatan[$k] ?? 0)
          <div class="mb-2">
            <div class="d-flex justify-content-between small"><span>{{ $k }}</span><b>{{ $n }}</b></div>
            <div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ $n / $maks * 100 }}%;background:var(--leaf)"></div></div>
          </div>
        @endforeach
      </div></div>
    </div>
  </div>

  {{-- Ringkasan & CRUD Cepat Pengguna di Dashboard Admin Utama --}}
  <div class="card">
    <div class="card-body p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h2 class="h4 mb-0">Manajemen Pengguna</h2>
          <div class="small text-muted">{{ $stat['internal_users'] }} akun internal (Support Admin/Admin) · {{ $stat['users'] }} akun pelaku usaha</div>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Pengguna</a>
          @if(auth()->user()?->canEdit())
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
          @endif
        </div>
      </div>

      <div class="table-wrap shadow-none border">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>UMKM</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
            @foreach($penggunaTerbaru as $pu)
              <tr>
                <td class="fw-semibold">{{ $pu->name }}</td>
                <td>{{ $pu->email }}</td>
                <td><span class="badge text-bg-light border">{{ $pu->roleLabel() }}</span></td>
                <td>{{ $pu->umkms_count }}</td>
                <td class="text-end text-nowrap">
                  <a href="{{ route('admin.users.show', $pu) }}" class="btn btn-xs btn-outline-secondary">Lihat</a>
                  @if(auth()->user()?->canEdit())
                    <a href="{{ route('admin.users.edit', $pu) }}" class="btn btn-xs btn-outline-primary">Edit</a>
                    @if($pu->id !== auth()->id())
                      <form method="POST" action="{{ route('admin.users.destroy', $pu) }}" class="d-inline" onsubmit="return confirm('Hapus akun {{ addslashes($pu->name) }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button>
                      </form>
                    @endif
                  @endif
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
