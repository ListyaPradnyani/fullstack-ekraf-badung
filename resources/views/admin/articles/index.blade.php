@extends('layouts.app')

@section('title', 'Kelola Artikel & Berita')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Artikel &amp; Berita</h1>
    <p class="text-muted mb-0">Kelola berita dan artikel publik (urutan terbaru muncul lebih dulu / LIFO).</p>
  </div>
  @if(auth()->user()?->canEdit())
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
    </a>
  @endif
</div>

<div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('admin.articles.index') }}" class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul, kategori, atau ringkasan...">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="published" @selected($status === 'published')>Dipublikasikan</option>
          <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary flex-grow-1">
          <i class="bi bi-search me-1"></i> Filter
        </button>
        @if($search || $status)
          <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Artikel</th>
          <th>Kategori</th>
          <th>Status</th>
          <th>Tanggal Publish</th>
          <th>Dibaca</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($articles as $article)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                @if($article->imageUrl())
                  <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" width="56" height="42" class="rounded object-fit-cover flex-shrink-0">
                @else
                  <div class="rounded bg-light d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 42px;">
                    <i class="bi bi-newspaper text-muted"></i>
                  </div>
                @endif
                <div class="min-w-0">
                  <div class="fw-semibold text-truncate" style="max-width: 320px;">{{ $article->title }}</div>
                  <small class="text-muted text-truncate d-block" style="max-width: 320px;">{{ $article->summary(70) }}</small>
                </div>
              </div>
            </td>
            <td><span class="badge bg-light text-dark border">{{ $article->category ?: 'Berita' }}</span></td>
            <td>
              @if($article->is_published)
                <span class="badge bg-success-subtle text-success">Publik</span>
              @else
                <span class="badge bg-secondary-subtle text-secondary">Draft</span>
              @endif
            </td>
            <td class="small text-muted">
              {{ optional($article->published_at ?? $article->created_at)->format('d/m/Y H:i') }}
            </td>
            <td class="small text-muted">{{ number_format($article->views_count) }}</td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="{{ route('articles.show', $article) }}" target="_blank" class="btn btn-outline-secondary" title="Lihat Detail">
                  <i class="bi bi-eye"></i>
                </a>
                @if(auth()->user()?->canEdit())
                  <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-outline-primary" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">
              Belum ada artikel. @if(auth()->user()?->canEdit())Klik <strong>Tambah Artikel</strong> untuk membuat berita baru.@endif
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($articles->hasPages())
    <div class="card-footer bg-white">
      {{ $articles->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
@endsection
