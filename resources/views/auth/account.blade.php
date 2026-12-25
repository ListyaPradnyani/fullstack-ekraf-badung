@extends('layouts.app')
@section('title', 'Akun aktif')
@section('no-nav', '1')
@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-sm-9 col-md-7 col-lg-5">
      <div class="card card-body p-4 text-center">
        <i class="bi bi-person-circle display-5 text-success" aria-hidden="true"></i>
        <h1 class="h4 mt-3">Akun aktif</h1>
        <p class="text-break mb-1 fw-bold">{{ $user->name }}</p>
        <p class="text-muted">{{ $user->roleLabel() }}</p>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-primary w-100">Keluar dan ganti akun</button>
        </form>
        <a class="btn btn-outline-secondary mt-2" href="{{ route('dashboard') }}">Lanjut ke dashboard</a>
        <a class="mt-3" href="{{ route('home') }}">Kembali ke beranda</a>
      </div>
    </div>
  </div>
</div>
@endsection
