@extends('layouts.app')
@section('title', 'Visi & Misi')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Visi &amp; Misi</h1>
      <p class="text-muted mb-0">Kelola teks di halaman Profil Komite.</p>
    </div>
    <a href="{{ route('admin.landing.index') }}" class="btn btn-outline-primary">
      <i class="bi bi-arrow-left"></i> Kembali ke Kelola Konten
    </a>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-xl-8">
      @unless($visible)
        <div class="alert alert-warning">Bagian ini sedang disembunyikan. Aktifkan melalui menu Konten Landing agar tampil di profil.</div>
      @endunless
      <form method="POST" action="{{ route('admin.visi-misi.update') }}" class="card card-body p-4">
        @csrf
        @method('PUT')
        <div class="mb-4">
          <label class="form-label" for="visi">Visi</label>
          <textarea class="form-control" id="visi" name="visi" rows="4" required maxlength="10000">{{ old('visi', $visi) }}</textarea>
        </div>
        <div class="mb-4">
          <label class="form-label" for="misi">Misi</label>
          <textarea class="form-control" id="misi" name="misi" rows="8" required maxlength="10000" aria-describedby="petunjuk-misi">{{ old('misi', $misi) }}</textarea>
          <div class="form-text" id="petunjuk-misi">Tulis satu poin misi per baris tanpa nomor.</div>
        </div>
        <div class="d-flex flex-wrap justify-content-between gap-2">
          <a class="btn btn-outline-primary" href="{{ route('profil.index') }}#visi-misi" target="_blank" rel="noopener">Lihat Profil Komite</a>
          <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
