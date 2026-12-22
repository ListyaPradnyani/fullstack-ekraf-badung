@extends('layouts.app')
@section('title', 'Manajemen Daftar Komunitas')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Daftar Komunitas Ekraf</h1>
      <p class="text-muted mb-0">Kelola master komunitas kreatif beserta formulir pendaftaran dinamis masing-masing.</p>
    </div>
    @if(!auth()->user()->isReadOnlyAdmin())
      <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Komunitas
      </button>
    @endif
  </div>
</div>
@endsection

@section('content')
<div class="container">
  @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('ok') }}
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-4">
    @forelse($communities as $comm)
      <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
          <div class="card-body p-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div>
                <span class="badge {{ $comm->status === 'published' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} mb-2 text-uppercase fs-8 fw-bold">
                  {{ $comm->status }}
                </span>
                <h3 class="h5 fw-bold text-dark mb-1">{{ $comm->name }}</h3>
              </div>
            </div>

            <p class="small text-muted mb-3 flex-grow-1">{{ Str::limit($comm->description, 110) ?: 'Belum ada deskripsi.' }}</p>

            <div class="p-3 rounded-3 bg-light border mb-3 d-flex justify-content-between align-items-center">
              <div>
                <span class="small text-muted d-block">Formulir Terkait</span>
                <span class="fw-bold text-dark"><i class="bi bi-ui-checks text-primary me-1"></i> {{ $comm->formFields->count() }} Pertanyaan</span>
              </div>
              <div class="text-end">
                <span class="small text-muted d-block">Pendaftar</span>
                <span class="badge bg-primary text-white">{{ $comm->registrations_count }} pendaftar</span>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
              <a href="{{ route('admin.community-form-fields.index', $comm) }}" class="btn btn-sm btn-outline-primary flex-grow-1" title="Atur pertanyaan formulir">
                <i class="bi bi-ui-checks me-1"></i> + Form
              </a>
              @if(!auth()->user()->isReadOnlyAdmin())
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal{{ $comm->id }}" title="Edit">
                  <i class="bi bi-pencil"></i>
                </button>
                <form action="{{ route('admin.communities.master.destroy', $comm) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus komunitas ini beserta seluruh form & pendaftarnya?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </div>
          </div>
        </div>
      </div>

      {{-- MODAL EDIT --}}
      @if(!auth()->user()->isReadOnlyAdmin())
        <div class="modal fade" id="editModal{{ $comm->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
              <form method="POST" action="{{ route('admin.communities.master.update', $comm) }}">
                @csrf @method('PUT')
                <div class="modal-header border-0 pb-0">
                  <h5 class="modal-title fw-bold">Edit Komunitas: {{ $comm->name }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label req">Nama Komunitas</label>
                    <input type="text" name="name" value="{{ $comm->name }}" class="form-control" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label req">Status Publikasi</label>
                    <select name="status" class="form-select" required>
                      <option value="published" @selected($comm->status === 'published')>Published (Tampil di Publik)</option>
                      <option value="draft" @selected($comm->status === 'draft')>Draft (Sembunyikan)</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat (Ringkasan Kartu)</label>
                    <textarea name="description" rows="2" class="form-control">{{ $comm->description }}</textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Tentang Komunitas (01 Tentang Komunitas)</label>
                    <textarea name="about" rows="4" class="form-control" placeholder="Penjelasan lengkap mengenai profil dan latar belakang komunitas...">{{ $comm->about }}</textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Fokus Kegiatan (02 Fokus Kegiatan)</label>
                    <textarea name="focus_points_text" rows="3" class="form-control" placeholder="Tulis satu poin fokus kegiatan di setiap baris...">{{ implode("\n", $comm->focus_points ?? []) }}</textarea>
                    <div class="form-text">Tulis satu poin di setiap baris.</div>
                  </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      @endif
    @empty
      <div class="col-12 text-center text-muted py-5">
        <i class="bi bi-people display-5 d-block mb-2 opacity-50"></i>
        <h5>Belum Ada Data Komunitas Master</h5>
      </div>
    @endforelse
  </div>

  <div class="mt-4">{{ $communities->links('pagination::bootstrap-5') }}</div>
</div>

{{-- MODAL TAMBAH --}}
@if(!auth()->user()->isReadOnlyAdmin())
  <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-4">
        <form method="POST" action="{{ route('admin.communities.master.store') }}">
          @csrf
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-success me-1"></i> Tambah Komunitas Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label req">Nama Komunitas</label>
              <input type="text" name="name" placeholder="Contoh: Badung Visual Art" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label req">Status Publikasi</label>
              <select name="status" class="form-select" required>
                <option value="published" selected>Published (Tampil di Publik)</option>
                <option value="draft">Draft (Sembunyikan)</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Deskripsi Singkat (Ringkasan Kartu)</label>
              <textarea name="description" rows="2" placeholder="Ringkasan singkat komunitas..." class="form-control"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Tentang Komunitas (01 Tentang Komunitas)</label>
              <textarea name="about" rows="4" placeholder="Penjelasan lengkap mengenai profil dan latar belakang komunitas..." class="form-control"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Fokus Kegiatan (02 Fokus Kegiatan)</label>
              <textarea name="focus_points_text" rows="3" placeholder="Poin 1&#10;Poin 2&#10;Poin 3" class="form-control"></textarea>
              <div class="form-text">Tulis satu poin di setiap baris.</div>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan Komunitas</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endif
@endsection
