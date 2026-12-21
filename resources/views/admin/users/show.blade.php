@extends('layouts.app')
@section('title', 'Detail Pengguna: ' . $user->name)

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <span class="badge text-bg-warning mb-2">{{ $user->roleLabel() }}</span>
      <h1>{{ $user->name }}</h1>
      <p class="text-muted mb-0">{{ $user->email }} · Terdaftar {{ $user->created_at?->translatedFormat('d F Y') ?: '—' }}</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
      @if(auth()->user()?->canEdit())
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit Data / Role</a>
        @if($user->id !== auth()->id())
          <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
          </form>
        @endif
      @endif
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card h-100"><div class="card-body p-4">
        <h2 class="h4 mb-3">Profil Akun</h2>
        <dl class="row mb-0 g-2">
          <dt class="col-4 text-muted">Nama</dt><dd class="col-8 fw-semibold">{{ $user->name }}</dd>
          <dt class="col-4 text-muted">Email</dt><dd class="col-8">{{ $user->email }}</dd>
          <dt class="col-4 text-muted">Role</dt><dd class="col-8"><span class="badge text-bg-success">{{ $user->roleLabel() }}</span></dd>
          <dt class="col-4 text-muted">Akses Kalender</dt><dd class="col-8">{{ $user->canManageAgenda() ? 'Ya (Internal)' : 'Tidak' }}</dd>
          <dt class="col-4 text-muted">Total UMKM</dt><dd class="col-8">{{ $user->umkms->count() }}</dd>
          <dt class="col-4 text-muted">Agenda Dibuat</dt><dd class="col-8">{{ $user->agendas->count() }}</dd>
        </dl>
      </div></div>
    </div>

    <div class="col-lg-7">
      <div class="card h-100"><div class="card-body p-4">
        <h2 class="h4 mb-3">UMKM Terdaftar ({{ $user->umkms->count() }})</h2>
        @forelse($user->umkms as $u)
          <div class="d-flex justify-content-between align-items-center py-2 border-top gap-2">
            <div>
              <b>{{ $u->nama_brand }}</b>
              <div class="small text-muted">{{ $u->kategori ?: 'Subsektor belum diisi' }} · {{ $u->kecamatan ?: '—' }}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="st st-{{ $u->status }}">{{ $u->statusLabel() }}</span>
              <a href="{{ route('umkm.show', $u) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
            </div>
          </div>
        @empty
          <p class="text-muted mb-0">Pengguna ini belum mendaftarkan UMKM.</p>
        @endforelse
      </div></div>
    </div>
  </div>
</div>
@endsection
