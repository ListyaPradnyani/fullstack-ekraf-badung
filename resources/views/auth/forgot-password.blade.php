@extends('layouts.app')
@section('title', 'Lupa Password')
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
            <h1 class="auth-card-title">Pulihkan Password</h1>
            <p class="auth-card-subtitle">Masukkan Email dan Nomor WhatsApp terdaftar pada akun atau data usaha Anda.</p>
          </div>

          @if(session('status'))
            <div class="alert alert-success small mb-3">
              <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
            </div>
          @endif

          <form method="POST" action="{{ route('password.lookup') }}" novalidate>
            @csrf

            <div class="auth-field-group mb-3">
              <label for="email" class="auth-field-label">Email Akun</label>
              <div class="auth-input-pill-wrap">
                <span class="input-icon"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="auth-input-pill @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
              </div>
              @error('email')<div class="auth-field-error"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $message }}</span></div>@enderror
            </div>

            <div class="auth-field-group mb-3">
              <label for="no_wa" class="auth-field-label">Nomor WhatsApp Terdaftar</label>
              <div class="auth-input-pill-wrap">
                <span class="input-icon"><i class="bi bi-whatsapp"></i></span>
                <input id="no_wa" type="tel" name="no_wa" value="{{ old('no_wa') }}" class="auth-input-pill @error('no_wa') is-invalid @enderror" placeholder="08xxxxxxxxxx / +628..." required>
              </div>
              <div class="form-text small text-muted mt-1">Nomor WhatsApp yang terdaftar pada akun atau profil UMKM Anda.</div>
              @error('no_wa')<div class="auth-field-error"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $message }}</span></div>@enderror
            </div>

            <button type="submit" class="auth-submit-btn w-100 mt-2">
              <span>VERIFIKASI DATA</span>
              <i class="bi bi-arrow-right"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
