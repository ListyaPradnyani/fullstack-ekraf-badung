@extends('layouts.app')
@section('title', 'Jawaban Formulir Event: ' . $eventForm->title)

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <span class="badge text-bg-warning mb-2">{{ $eventForm->statusLabel() }}</span>
      <h1>{{ $eventForm->title }}</h1>
      <p class="text-muted mb-0">{{ $eventForm->agenda?->nama ?? 'Event / Agenda' }} · Total {{ $eventForm->submissions->count() }} Pengajuan</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.event-forms.edit', ['eventForm' => $eventForm->id, 'mode' => 'preview']) }}" class="btn btn-outline-success"><i class="bi bi-eye"></i> Preview Pengisi</a>
      <a href="{{ route('admin.event-forms.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
      @if(auth()->user()?->canEdit())
        <a href="{{ route('admin.event-forms.edit', $eventForm) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit Formulir</a>
      @endif
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Card Filter & Pencarian --}}
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
      <form method="GET" action="{{ route('admin.event-forms.show', $eventForm) }}" class="row g-3 align-items-center">
        <div class="col-12 col-md-6">
          <label for="q" class="form-label small fw-semibold text-muted mb-1">Cari UMKM atau Pemilik</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="q" name="q" value="{{ $search ?? '' }}" class="form-control border-start-0 bg-light" placeholder="Ketik nama brand atau pelaku usaha...">
          </div>
        </div>
        <div class="col-12 col-md-4">
          <label for="subsektor" class="form-label small fw-semibold text-muted mb-1">Filter Subsektor Ekraf</label>
          <select id="subsektor" name="subsektor" class="form-select bg-light">
            <option value="">Semua Subsektor ({{ $eventForm->submissions->count() }})</option>
            @foreach($subsektorList ?? [] as $sub)
              <option value="{{ $sub }}" @selected(($subsektor ?? '') === $sub)>{{ $sub }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12 col-md-2 d-flex align-items-end gap-2 pt-md-4">
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
          @if(($search ?? '') !== '' || ($subsektor ?? '') !== '')
            <a href="{{ route('admin.event-forms.show', $eventForm) }}" class="btn btn-outline-secondary" title="Reset Filter"><i class="bi bi-x-lg"></i></a>
          @endif
        </div>
      </form>
    </div>
  </div>

  {{-- Tabel Jawaban Pendaftaran --}}
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
      <h2 class="h5 mb-0 fw-bold text-dark"><i class="bi bi-ui-checks text-success me-2"></i> Daftar Pengajuan Peserta</h2>
      <span class="badge text-bg-success px-3 py-2">Menampilkan {{ $submissions->count() }} dari {{ $eventForm->submissions->count() }} data</span>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-4">UMKM</th>
              <th>Pemilik</th>
              <th>Waktu Kirim</th>
              @foreach($eventForm->fields as $field)
                <th>{{ $field->label }}</th>
              @endforeach
              <th class="text-end pe-4">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($submissions as $submission)
              <tr>
                <td class="ps-4">
                  <div class="fw-bold text-dark">{{ $submission->umkm?->nama_brand ?? $submission->applicant_name ?? '—' }}</div>
                  <div class="small text-muted">{{ $submission->umkm?->kategori ?: ($submission->applicant_type === 'komunitas' ? 'Komunitas' : 'Pelaku Usaha') }}</div>
                </td>
                <td>{{ $submission->umkm?->nama_pelaku ?? $submission->applicant_name ?? '—' }}</td>
                <td class="text-nowrap small text-muted">{{ optional($submission->submitted_at)->translatedFormat('d M Y, H:i') }}</td>
                @foreach($eventForm->fields as $field)
                  @php($answer = $submission->answers->firstWhere('form_field_id', $field->id))
                  <td>{{ $answer ? implode(', ', $answer->value ?? []) : '—' }}</td>
                @endforeach
                <td class="text-end pe-4 text-nowrap">
                  <a href="{{ route('admin.event-submissions.show', $submission) }}" class="btn btn-xs btn-primary"><i class="bi bi-file-text"></i> Tinjau</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="{{ 4 + $eventForm->fields->count() }}" class="text-center text-muted py-5">
                  <i class="bi bi-search fs-1 d-block mb-2 opacity-50"></i>
                  <h5 class="h6 fw-bold mb-1">Tidak Ada Data Pengajuan Ditemukan</h5>
                  <p class="small text-muted mb-0">Coba ubah kata kunci pencarian atau reset filter subsektor.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
