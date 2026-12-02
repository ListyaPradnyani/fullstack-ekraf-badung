{{-- Form Pengguna (Tambah / Edit). Variabel: $user, $action, $method --}}
<form method="POST" action="{{ $action }}" class="row g-3" novalidate>
  @csrf
  @if(($method ?? 'POST') !== 'POST') @method($method) @endif

  <div class="col-md-6">
    <label for="name" class="form-label req">Nama Lengkap</label>
    <input id="name" name="name" value="{{ old('name', $user->name) }}" required
           class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap pengguna">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label for="email" class="form-label req">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
           class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label for="role" class="form-label req">Role / Hak Akses</label>
    @php($isSelf = $user->exists && $user->id === auth()->id())
    @if($isSelf)
      <input type="hidden" name="role" value="{{ $user->role }}">
    @endif
    <select id="role" name="{{ $isSelf ? '_role_disabled' : 'role' }}" class="form-select @error('role') is-invalid @enderror" @disabled($isSelf)>
      @foreach(\App\Models\User::ROLES as $rk => $rlabel)
        <option value="{{ $rk }}" @selected(old('role', $user->role ?: 'user') === $rk)>{{ $rlabel }}</option>
      @endforeach
    </select>
    @if($isSelf)
      <div class="form-text">Role akunmu sendiri tidak dapat diubah.</div>
    @else
      <div class="form-text">Sekretaris/Ibu, Tim Internal, dan Admin memiliki akses Kalender Agenda Internal.</div>
    @endif
    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12"><hr class="my-1"></div>

  <div class="col-md-6">
    <label for="password" class="form-label {{ $user->exists ? '' : 'req' }}">
      Password @if($user->exists)<small class="text-muted fw-normal">(kosongkan jika tidak diubah)</small>@endif
    </label>
    <div class="pwd-input-wrap">
      <input id="password" type="password" name="password"
             class="form-control has-pwd-toggle @error('password') is-invalid @enderror"
             placeholder="Minimal 8 karakter" {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
      <button type="button" class="pwd-toggle-btn" data-pwd-toggle="password" aria-label="Lihat password" tabindex="-1">
        <i class="bi bi-eye"></i>
      </button>
    </div>
    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label for="password_confirmation" class="form-label {{ $user->exists ? '' : 'req' }}">Konfirmasi Password</label>
    <div class="pwd-input-wrap">
      <input id="password_confirmation" type="password" name="password_confirmation"
             class="form-control has-pwd-toggle" placeholder="Ulangi password" {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
      <button type="button" class="pwd-toggle-btn" data-pwd-toggle="password_confirmation" aria-label="Lihat konfirmasi password" tabindex="-1">
        <i class="bi bi-eye"></i>
      </button>
    </div>
  </div>

  <div class="col-12 d-flex gap-2 justify-content-end mt-3">
    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Batal</a>
    <button class="btn btn-primary">
      <i class="bi bi-check2-circle"></i> {{ $user->exists ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
    </button>
  </div>
</form>
