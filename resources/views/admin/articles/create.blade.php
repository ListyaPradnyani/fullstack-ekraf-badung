@extends('layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Tambah Artikel Baru</h1>
    <p class="text-muted mb-0">Artikel yang dipublikasikan akan langsung muncul paling atas di halaman Artikel.</p>
  </div>
  <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-4">
    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="row g-3">
        <div class="col-md-8">
          <label for="title" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
          <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
          <label for="category" class="form-label fw-semibold">Kategori</label>
          <input type="text" id="category" name="category" value="{{ old('category', 'Berita') }}" class="form-control @error('category') is-invalid @enderror" placeholder="Berita, Kegiatan, Pengumuman...">
          @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label for="excerpt" class="form-label fw-semibold">Ringkasan Singkat</label>
          <textarea id="excerpt" name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror" placeholder="Ringkasan singkat yang tampil di kartu artikel...">{{ old('excerpt') }}</textarea>
          @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label for="content" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
          <textarea id="content" name="content" rows="10" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
          @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label for="image" class="form-label fw-semibold">Gambar Sampul</label>
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
          <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2 MB.</div>
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label for="published_at" class="form-label fw-semibold">Tanggal Publish</label>
          <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}" class="form-control @error('published_at') is-invalid @enderror">
          @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', true))>
            <label class="form-check-label fw-semibold" for="is_published">Publikasikan langsung</label>
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save me-1"></i> Simpan Artikel
        </button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
