@extends('layouts.app')
@section('title', 'Kelola Konten')
@section('head')
<div class="page-head"><div class="container d-flex flex-wrap justify-content-between align-items-center gap-3"><div><h1>Kelola Konten</h1><p class="text-muted mb-0">Kelola teks, banner, gambar, dan section yang tampil di seluruh halaman publik.</p></div><a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary"><i class="bi bi-globe2"></i> Lihat Landing Page</a></div></div>
@endsection
@section('content')
<div class="container">
  <div class="alert alert-info border-0"><i class="bi bi-info-circle me-1"></i> Konten lama tetap menjadi fallback. Perubahan pada section di bawah akan langsung tampil setelah disimpan.</div>
  <div class="row g-3">
    @forelse($sections as $section)
      <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2"><div><h2 class="h5 mb-1">{{ $section->title }}</h2><div class="small text-muted"><code>{{ $section->key }}</code> · {{ $section->items_count }} item</div></div><span class="badge rounded-pill {{ $section->is_visible ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $section->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></div>
        <p class="small text-muted mt-3 mb-3 flex-grow-1">{{ $section->subtitle ?: 'Belum ada deskripsi section.' }}</p>
        <div class="d-flex gap-2">
          @if(auth()->user()?->canEdit())
            @if($section->key === 'visi-misi')
              <a href="{{ route('admin.visi-misi.edit') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit Section</a>
            @else
              <a href="{{ route('admin.landing.section.edit', $section) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit Section</a>
            @endif
          @endif
          @if($section->key !== 'visi-misi')
            <a href="{{ route('admin.landing.items', $section) }}" class="btn btn-sm btn-primary"><i class="bi bi-images"></i> Kelola Item</a>
          @endif
        </div>
      </div></div></div>
    @empty
      <div class="col-12"><div class="card"><div class="card-body text-center py-5"><i class="bi bi-layout-text-window-reverse fs-1 text-muted"></i><h2 class="h4 mt-3">Konten CMS belum diimpor</h2><p class="text-muted">Jalankan seeder konten landing untuk memuat data awal dari konfigurasi lama.</p><code>php artisan db:seed --class=LandingContentSeeder</code></div></div></div>
    @endforelse
  </div>
</div>
@endsection
