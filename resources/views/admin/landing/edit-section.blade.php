@extends('layouts.app')
@section('title', 'Edit Section Landing')
@section('head')
<div class="page-head">
  <div class="container">
    <h1>Edit Section Landing</h1>
    <p class="text-muted mb-0">{{ $landingSection->title }} <code class="ms-1">{{ $landingSection->key }}</code></p>
    </div>
    </div>@endsection
@section('content')
<div class="container">
  <div class="row justify-content-center"><div class="col-xl-8">
  <form method="POST" action="{{ route('admin.landing.section.update', $landingSection) }}"><div class="card"><div class="card-body p-4">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label req">Judul section</label><input name="title" value="{{ old('title', $landingSection->title) }}" class="form-control @error('title') is-invalid @enderror" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    @if($landingSection->key === 'hero')
      <div class="mb-3"><label class="form-label">Teks aksen / baris kedua</label><input name="accent_title" value="{{ old('accent_title', $landingSection->accent_title) }}" class="form-control @error('accent_title') is-invalid @enderror" placeholder="contoh: buat semua orang.">@error('accent_title')<div class="invalid-feedback">{{ $message }}</div>@enderror<div class="form-text">Teks ini tampil terpisah dengan gaya italic dan warna hijau pada hero.</div></div>
    @endif
    <div class="mb-3"><label class="form-label">Subjudul / lead</label><textarea name="subtitle" rows="3" class="form-control @error('subtitle') is-invalid @enderror">{{ old('subtitle', $landingSection->subtitle) }}</textarea>@error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Isi / narasi tambahan</label><textarea name="content" rows="5" class="form-control @error('content') is-invalid @enderror">{{ old('content', $landingSection->content) }}</textarea>@error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="row g-3"><div class="col-sm-6"><label class="form-label req">Urutan</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order', $landingSection->sort_order) }}" class="form-control" required></div><div class="col-sm-6 d-flex align-items-end"><input type="hidden" name="is_visible" value="0"><label class="form-check mb-2"><input type="checkbox" name="is_visible" value="1" class="form-check-input" @checked(old('is_visible', $landingSection->is_visible))> Tampilkan section di landing page</label></div></div>
  </div></div><div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ route('admin.landing.index') }}" class="btn btn-outline-secondary">Batal</a><a href="{{ route('admin.landing.items', $landingSection) }}" class="btn btn-outline-primary">Kelola Item</a><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button></div></form>
</div></div></div>
@endsection