@extends('layouts.app')
@section('title', 'Edit Pengguna: ' . $user->name)
@section('inline-errors', '1')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Edit Pengguna</h1>
      <p class="text-muted mb-0">Perbarui nama, email, hak akses role, atau password untuk <b>{{ $user->name }}</b>.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a>
      <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="max-width: 860px">
  <div class="card"><div class="card-body p-4">
    @include('admin.users._form-edit', ['action' => route('admin.users.update', $user), 'method' => 'PUT'])
  </div></div>
</div>
@endsection
