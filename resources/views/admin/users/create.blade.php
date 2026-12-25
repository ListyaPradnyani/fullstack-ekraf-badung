@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('inline-errors', '1')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Tambah Pengguna</h1>
      <p class="text-muted mb-0">Buat akun baru untuk Admin, Tim Internal, atau Pelaku Usaha.</p>
    </div>
    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="max-width: 860px">
  <div class="card"><div class="card-body p-4">
    @include('admin.users._form-create', ['action' => route('admin.users.store'), 'method' => 'POST'])
  </div></div>
</div>
@endsection
