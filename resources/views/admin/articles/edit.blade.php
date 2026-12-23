@extends('layouts.app')

@section('title', 'Edit Artikel')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
  .editor-wrapper {
    position: relative;
    background: #fff;
    border-radius: .5rem;
    border: 1px solid #ced4da;
    margin-bottom: 1.5rem;
    overflow: hidden;
  }
  .ql-toolbar.ql-snow {
    height: auto !important;
    min-height: 44px !important;
    max-height: fit-content !important;
    padding: 8px 12px !important;
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 6px !important;
    border: none !important;
    border-bottom: 1px solid #dee2e6 !important;
    background: #f8f9fa !important;
    border-top-left-radius: .5rem !important;
    border-top-right-radius: .5rem !important;
  }
  .ql-toolbar.ql-snow .ql-formats {
    margin: 0 !important;
    padding: 0 !important;
    height: auto !important;
    min-height: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
  }
  .ql-toolbar.ql-snow button {
    width: 28px !important;
    height: 28px !important;
    min-height: 0 !important;
    padding: 3px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    aspect-ratio: auto !important;
  }
  .ql-toolbar.ql-snow button.ql-video {
    width: 32px !important;
    height: 28px !important;
    min-height: 0 !important;
    aspect-ratio: auto !important;
  }
  .ql-toolbar.ql-snow button svg {
    width: 18px !important;
    height: 18px !important;
    max-width: 18px !important;
    max-height: 18px !important;
  }
  .ql-container.ql-snow {
    border: none !important;
    font-family: inherit !important;
    font-size: 1.05rem !important;
  }
  .ql-editor {
    min-height: 220px !important;
    max-height: 420px !important;
    overflow-y: auto !important;
    line-height: 1.6 !important;
  }
  .ql-editor img {
    max-width: 100% !important;
    height: auto !important;
    border-radius: .5rem !important;
    margin: .75rem 0 !important;
    display: block !important;
  }
  .ql-editor .ql-video,
  .ql-editor iframe.ql-video {
    position: static !important;
    max-width: 100% !important;
    width: 100% !important;
    aspect-ratio: 16 / 9 !important;
    height: auto !important;
    max-height: none !important;
    border: 0 !important;
    border-radius: .5rem !important;
    margin: .75rem 0 !important;
    display: block !important;
    transform: none !important;
  }
  .ql-snow .ql-picker.ql-header {
    height: 28px !important;
  }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Edit Artikel</h1>
    <p class="text-muted mb-0">Perbarui isi artikel, foto inline, atau video YouTube.</p>
  </div>
  <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-4">
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" id="articleForm">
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
          <input type="text" id="category" name="category" value="{{ old('category', $article->category) }}" class="form-control @error('category') is-invalid @enderror" placeholder="Berita, Kegiatan, Pengumuman...">
          @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label for="excerpt" class="form-label fw-semibold">Ringkasan Singkat</label>
          <textarea id="excerpt" name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror" placeholder="Ringkasan singkat yang tampil di kartu artikel...">{{ old('excerpt', $article->excerpt) }}</textarea>
          @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
          <div class="text-muted small mb-2">Gunakan tombol pada toolbar untuk memformat teks, menyisipkan foto inline, atau video YouTube.</div>
          
          <div class="editor-wrapper">
            <div id="editorContainer">{!! old('content', $article->content) !!}</div>
          </div>
          <input type="hidden" id="content" name="content" value="{{ old('content', $article->content) }}">
          @error('content')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label for="image" class="form-label fw-semibold">Gambar Sampul Utama</label>
          @if($article->imageUrl())
            <div class="mb-2">
              <img src="{{ $article->imageUrl() }}" alt="Sampul" class="rounded border" style="max-height: 120px; object-fit: cover;">
            </div>
          @endif
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
          <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2 MB.</div>
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
          <label class="form-label fw-semibold">Waktu Publish</label>
          <div class="form-control bg-light text-muted">
            <i class="bi bi-clock me-1"></i> {{ optional($article->published_at)->translatedFormat('d M Y H:i') ?? 'Belum dipublikasikan' }}
          </div>
          <div class="form-text">Tanggal & jam terbit artikel.</div>
        </div>

        <div class="col-12">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
            <label class="form-check-label fw-semibold" for="is_published">Publikasikan langsung</label>
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary" id="submitBtn">
          <i class="bi bi-save me-1"></i> Perbarui Artikel
        </button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

{{-- Hidden File Input for Inline Image Upload --}}
<input type="file" id="inlineImageInput" accept="image/jpeg,image/png,image/webp" class="d-none">
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const quill = new Quill('#editorContainer', {
    theme: 'snow',
    modules: {
      toolbar: [
        [{ header: [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        ['link', 'image', 'video'],
        ['clean']
      ]
    },
    placeholder: 'Tulis isi artikel di sini...'
  });

  const toolbar = quill.getModule('toolbar');
  
  toolbar.addHandler('image', function() {
    const fileInput = document.getElementById('inlineImageInput');
    fileInput.click();
    fileInput.onchange = async function() {
      const file = fileInput.files[0];
      if (!file) return;

      const formData = new FormData();
      formData.append('image', file);
      formData.append('_token', '{{ csrf_token() }}');

      try {
        const response = await fetch('{{ route("admin.articles.upload-image") }}', {
          method: 'POST',
          body: formData
        });
        const data = await response.json();
        if (data.url) {
          const range = quill.getSelection(true) || { index: quill.getLength() };
          quill.insertEmbed(range.index, 'image', data.url, 'user');
          quill.setSelection(range.index + 1);
        } else {
          alert(data.message || 'Gagal mengunggah gambar.');
        }
      } catch (e) {
        alert('Terjadi kesalahan saat mengunggah gambar.');
      }
      fileInput.value = '';
    };
  });

  toolbar.addHandler('video', function() {
    let selectedText = '';
    const range = quill.getSelection(true);
    if (range && range.length > 0) {
      selectedText = quill.getText(range.index, range.length).trim();
    }

    let url = prompt('Masukkan Link Video YouTube (contoh: https://www.youtube.com/watch?v=xxxx atau https://youtu.be/xxxx):', selectedText);
    if (!url) return;

    let videoId = '';
    if (url.includes('youtube.com/watch?v=')) {
      videoId = url.split('v=')[1]?.split('&')[0];
    } else if (url.includes('youtu.be/')) {
      videoId = url.split('youtu.be/')[1]?.split('?')[0];
    } else if (url.includes('youtube.com/shorts/')) {
      videoId = url.split('shorts/')[1]?.split('?')[0];
    } else if (url.includes('youtube.com/embed/')) {
      videoId = url.split('embed/')[1]?.split('?')[0];
    } else if (/^[a-zA-Z0-9_-]{11}$/.test(url.trim())) {
      videoId = url.trim();
    }

    if (!videoId) {
      alert('Tautan YouTube tidak valid. Pastikan link video benar.');
      return;
    }

    const embedUrl = `https://www.youtube.com/embed/${videoId}`;
    const insertIndex = range ? range.index : quill.getLength();
    
    quill.insertEmbed(insertIndex, 'video', embedUrl, 'user');
    quill.setSelection(insertIndex + 1);
  });

  const videoButton = document.querySelector('.ql-video');
  if (videoButton) {
    videoButton.innerHTML = '<i class="bi bi-youtube text-danger" style="font-size: 1.15rem;" title="Embed YouTube"></i>';
    videoButton.style.width = '28px';
  }

  const form = document.getElementById('articleForm');
  form.addEventListener('submit', function() {
    const htmlContent = quill.root.innerHTML;
    document.getElementById('content').value = htmlContent;
  });
});
</script>
@endpush
