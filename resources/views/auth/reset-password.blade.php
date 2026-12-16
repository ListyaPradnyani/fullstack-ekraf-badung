@extends('layouts.app')
@section('title', 'Buat Password Baru')
@section('inline-errors', '1')
@section('no-nav', '1')
@section('main-class', 'p-0')

@section('content')
<header class="auth-tokopedia-topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="{{ route('home') }}" class="auth-brand-pill" aria-label="Beranda Ekraf Badung">
      <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo Ekraf Badung">
    </a>
    <a href="{{ route('login') }}" class="auth-nav-back-link">
      <i class="bi bi-arrow-left"></i> <span>Kembali ke Login</span>
    </a>
  </div>
</header>

<div class="auth-tokopedia-main">
  <div class="container">
    <div class="row align-items-center justify-content-center g-4">
      <div class="col-12 col-md-8 col-lg-5">
        <div class="auth-card-tokopedia">
          <div class="auth-card-header">
            <h1 class="auth-card-title">Atur Password Baru</h1>
            <p class="auth-card-subtitle">Verifikasi berhasil untuk akun <b>{{ $email }}</b>. Silakan buat password baru Anda.</p>
          </div>

          <form method="POST" action="{{ route('password.reset.store') }}" novalidate>
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="auth-field-group mb-3">
              <label for="password" class="auth-field-label">Password Baru <small class="text-muted fw-normal">(min. 8 karakter)</small></label>
              <div class="auth-input-pill-wrap">
                <span class="input-icon"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password" class="auth-input-pill has-toggle @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required autofocus autocomplete="new-password">
                <button type="button" class="auth-btn-pwd-toggle" id="togglePassword" aria-label="Lihat password" tabindex="-1">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              @error('password')<div class="auth-field-error"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $message }}</span></div>@enderror
            </div>

            <div class="auth-field-group mb-3">
              <label for="password_confirmation" class="auth-field-label">Konfirmasi Password Baru</label>
              <div class="auth-input-pill-wrap">
                <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation" class="auth-input-pill has-toggle" placeholder="Ulangi password baru" required autocomplete="new-password">
                <button type="button" class="auth-btn-pwd-toggle" id="togglePasswordConfirm" aria-label="Lihat konfirmasi password" tabindex="-1">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="auth-submit-btn w-100 mt-2">
              <span>SIMPAN PASSWORD BARU</span>
              <i class="bi bi-check2-circle"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const setupToggle = (btnId, inputId) => {
      const btn = document.getElementById(btnId);
      const inp = document.getElementById(inputId);
      if (btn && inp) {
        btn.addEventListener('click', () => {
          const isPwd = inp.getAttribute('type') === 'password';
          inp.setAttribute('type', isPwd ? 'text' : 'password');
          const icon = btn.querySelector('i');
          if (icon) {
            icon.classList.toggle('bi-eye', !isPwd);
            icon.classList.toggle('bi-eye-slash', isPwd);
          }
        });
      }
    };
    setupToggle('togglePassword', 'password');
    setupToggle('togglePasswordConfirm', 'password_confirmation');
  });
</script>
@endpush
