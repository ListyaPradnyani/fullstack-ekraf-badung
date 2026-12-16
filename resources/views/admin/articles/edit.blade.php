@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Edit Artikel</h1>
    <p class="text-muted mb-0">Perbarui konten berita atau artikel.</p>
  </div>
  <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-4">
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row g-3">
        <div class="col-md-8">
          <label for="title" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
          <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" class="form-control @error('title') is-invalid @enderror" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
          <label for="category" class="form-label fw-semibold">Kategori</label>
          <input type="text" id="category" name="category" value="{{ old('category', $article->category) }}" class="form-control @error('category') is-invalid @enderror">
          @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label for="excerpt" class="form-label fw-semibold">Ringkasan Singkat</label>
          <textarea id="excerpt" name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
          @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label for="content" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
          <textarea id="content" name="content" rows="10" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content) }}</textarea>
          @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label for="image" class="form-label fw-semibold">Gambar Sampul</label>
          @if($article->imageUrl())
            <div class="mb-2 d-flex align-items-center gap-3">
              <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" width="120" height="80" class="rounded object-fit-cover border">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                <label class="form-check-label small text-danger" for="remove_image">Hapus gambar saat ini</label>
              </div>
            </div>
          @endif
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
          <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2 MB.</div>
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label for="published_at" class="form-label fw-semibold">Tanggal Publish</label>
          <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', optional($article->published_at ?? $article->created_at)->format('Y-m-d\TH:i')) }}" class="form-control @error('published_at') is-invalid @enderror">
          @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
            <label class="form-check-label fw-semibold" for="is_published">Publikasikan</label>
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save me-1"></i> Perbarui Artikel
        </button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
