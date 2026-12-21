@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Kelola Pengguna</h1>
      <p class="text-muted mb-0">{{ $users->total() }} pengguna terdaftar. Tambah, lihat detail, ubah data/role, atau hapus akun.</p>
    </div>
    @if(auth()->user()?->canEdit())
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Tambah Pengguna
      </a>
    @endif
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Pencarian & Filter Role --}}
  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
      <input name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama atau email pengguna…">
    </div>
    <div class="col-md-4">
      <select name="role" class="form-select">
        <option value="">Semua role</option>
        @foreach(\App\Models\User::ROLES as $k => $label)
          <option value="{{ $k }}" @selected($role === $k)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button class="btn btn-primary flex-grow-1">Filter</button>
      @if($q !== '' || $role !== '')
        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-wrap">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>UMKM</th>
            <th>Bergabung</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($users as $u)
          <tr>
            <td>
              <a href="{{ route('admin.users.show', $u) }}" class="fw-bold text-decoration-none">{{ $u->name }}</a>
              @if($u->id === auth()->id())
                <span class="badge text-bg-secondary ms-1">kamu</span>
              @endif
            </td>
            <td>{{ $u->email }}</td>
            <td>
              @if(auth()->user()?->canEdit())
                <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-flex gap-2 align-items-center">
                  @csrf @method('PATCH')
                  <select name="role" class="form-select form-select-sm w-auto" @disabled($u->id === auth()->id()) aria-label="Role {{ $u->name }}">
                    @foreach(\App\Models\User::ROLES as $rk => $rlabel)
                      <option value="{{ $rk }}" @selected($u->role === $rk)>{{ $rlabel }}</option>
                    @endforeach
                  </select>
                  @if($u->id !== auth()->id())
                    <button class="btn btn-sm btn-outline-primary" title="Simpan perubahan role">Simpan</button>
                  @endif
                </form>
              @else
                <span class="badge bg-light text-dark border">{{ $u->roleLabel() }}</span>
              @endif
            </td>
            <td>{{ $u->umkms_count }}</td>
            <td class="text-nowrap text-muted">{{ $u->created_at?->translatedFormat('d M Y') ?: '—' }}</td>
            <td class="text-end text-nowrap">
              <a href="{{ route('admin.users.show', $u) }}" class="btn btn-xs btn-outline-secondary" title="Lihat detail">
                <i class="bi bi-eye"></i> Detail
              </a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-xs btn-outline-primary" title="Edit data pengguna">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                @if($u->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus akun {{ addslashes($u->name) }}? Data UMKM terkait akan dilepas dari akun ini.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-outline-danger" title="Hapus pengguna"><i class="bi bi-trash"></i></button>
                  </form>
                @endif
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-5">Tidak ada pengguna ditemukan.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
