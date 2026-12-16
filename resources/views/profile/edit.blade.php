@extends('layouts.app')
@section('title', 'Edit Profil & Password')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Pengaturan Profil Akun</h1>
      <p class="text-muted mb-0">Kelola informasi nama, foto profil, dan keamanan password Anda.</p>
    </div>
    <a href="{{ route(auth()->user()->homeRouteName()) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="max-width: 820px;">
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    @method('PUT')

    {{-- Card 1: Informasi Profil (Nama, Avatar, Email, Role) --}}
    <div class="card mb-4 shadow-sm border-0">
      <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0 fw-bold text-success"><i class="bi bi-person-circle me-2"></i> Informasi Profil</h2>
      </div>
      <div class="card-body p-4">
        <div class="row g-4 align-items-center mb-4">
          <div class="col-md-3 text-center">
            <div class="position-relative d-inline-block">
              @if($user->avatarUrl())
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover shadow-sm border" width="100" height="100" id="avatarPreview">
              @else
                <div class="rounded-circle bg-light text-success fw-bold d-flex align-items-center justify-content-center shadow-sm border mx-auto fs-2" style="width: 100px; height: 100px;" id="avatarPlaceholder">
                  {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
              @endif
            </div>
          </div>
          <div class="col-md-9">
            <label for="avatar" class="form-label fw-semibold">Foto Profil</label>
            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control @error('avatar') is-invalid @enderror">
            <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2 MB.</div>
            @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror

            @if($user->avatar)
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="remove_avatar" name="remove_avatar" value="1">
                <label class="form-check-label text-danger small fw-semibold" for="remove_avatar">
                  Hapus foto profil saat ini (gunakan avatar inisial)
                </label>
              </div>
            @endif
          </div>
        </div>

        <div class="row g-3">
          <div class="col-12">
            <label for="name" class="form-label fw-semibold req">Nama Lengkap</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-muted">Email Akun <small>(Read-only)</small></label>
            <input type="email" value="{{ $user->email }}" class="form-control bg-light text-muted" disabled readonly>
            <div class="form-text">Email akun tidak dapat diubah secara mandiri.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold text-muted">Role / Hak Akses <small>(Read-only)</small></label>
            <input type="text" value="{{ $user->roleLabel() }}" class="form-control bg-light text-muted" disabled readonly>
            <div class="form-text">Hak akses ditetapkan oleh sistem/admin.</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Card 2: Ubah Password --}}
    <div class="card mb-4 shadow-sm border-0">
      <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0 fw-bold text-success"><i class="bi bi-shield-lock me-2"></i> Keamanan & Ubah Password</h2>
      </div>
      <div class="card-body p-4">
        <p class="text-muted small mb-4">Kosongkan bagian password di bawah ini jika Anda tidak ingin mengubah password akun Anda.</p>

        <div class="mb-3">
          <label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
          <div class="pwd-input-wrap">
            <input id="current_password" type="password" name="current_password" class="form-control has-pwd-toggle @error('current_password') is-invalid @enderror" placeholder="Masukkan password saat ini jika ingin ganti password" autocomplete="current-password">
            <button type="button" class="pwd-toggle-btn" data-pwd-toggle="current_password" aria-label="Lihat password" tabindex="-1">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label for="password" class="form-label fw-semibold">Password Baru <small class="text-muted fw-normal">(min. 8 karakter)</small></label>
            <div class="pwd-input-wrap">
              <input id="password" type="password" name="password" class="form-control has-pwd-toggle @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" autocomplete="new-password">
              <button type="button" class="pwd-toggle-btn" data-pwd-toggle="password" aria-label="Lihat password baru" tabindex="-1">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>

          <div class="col-md-6">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
            <div class="pwd-input-wrap">
              <input id="password_confirmation" type="password" name="password_confirmation" class="form-control has-pwd-toggle" placeholder="Ulangi password baru" autocomplete="new-password">
              <button type="button" class="pwd-toggle-btn" data-pwd-toggle="password_confirmation" aria-label="Lihat konfirmasi password" tabindex="-1">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-end gap-2 mb-5">
      <a href="{{ route(auth()->user()->homeRouteName()) }}" class="btn btn-outline-secondary px-4">Batal</a>
      <button type="submit" class="btn btn-primary px-5">
        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
      </button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const avatarInput = document.getElementById('avatar');
    if (avatarInput) {
      avatarInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function (e) {
            let preview = document.getElementById('avatarPreview');
            const placeholder = document.getElementById('avatarPlaceholder');
            if (!preview) {
              preview = document.createElement('img');
              preview.className = 'rounded-circle object-fit-cover shadow-sm border';
              preview.width = 100;
              preview.height = 100;
              preview.id = 'avatarPreview';
              if (placeholder) {
                placeholder.replaceWith(preview);
              }
            }
            preview.src = e.target.result;
          };
          reader.readAsDataURL(file);
        }
      });
    }
  });
</script>
@endpush
