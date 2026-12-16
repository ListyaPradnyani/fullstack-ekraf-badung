@extends('layouts.app')
@section('title', 'Detail Pengajuan Peserta')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
          <li class="breadcrumb-item"><a href="{{ route('admin.event-submissions.index') }}">Pengajuan Peserta</a></li>
          <li class="breadcrumb-item active" aria-current="page">Detail Tinjauan</li>
        </ol>
      </nav>
      <h1 class="h3 mb-0">Tinjau Pengajuan Peserta Event</h1>
    </div>
    <div>
      <a href="{{ route('admin.event-submissions.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
      </a>
    </div>
  </div>

  @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('ok') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  @endif

  <div class="row g-4">
    {{-- Kolom Kiri: 1. Status & Aksi, Validasi 1 Tahun, Riwayat Review --}}
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">
          <i class="bi bi-shield-check text-primary me-2"></i> 1. Status &amp; Aksi Pengajuan
        </div>
        <div class="card-body">
          <div class="mb-3">
            <span class="text-muted d-block small mb-1">Status Saat Ini:</span>
            @if($submission->status === 'pending')
              <span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="bi bi-clock me-1"></i> Menunggu Review</span>
            @elseif($submission->status === 'approved')
              <span class="badge bg-success fs-6 px-3 py-2"><i class="bi bi-check-circle me-1"></i> Disetujui</span>
            @elseif($submission->status === 'rejected')
              <span class="badge bg-danger fs-6 px-3 py-2"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
            @endif
          </div>

          <div class="small text-muted mb-3">
            <div><strong>Waktu Kirim Form:</strong> {{ optional($submission->submitted_at)->translatedFormat('d M Y H:i') }}</div>
          </div>

          <hr>

          {{-- Verifikasi Keikutsertaan Event (Aturan 1 Tahun) --}}
          @php
            $umkm = $submission->umkm;
            $currentYear = now()->year;
            $existingApprovedThisYear = collect();
            if ($umkm) {
                $existingApprovedThisYear = \App\Models\FormSubmission::where('umkm_id', $umkm->id)
                    ->where('status', 'approved')
                    ->where('id', '!=', $submission->id)
                    ->whereHas('form.agenda', function($q) use ($currentYear) {
                        $q->whereYear('tanggal', $currentYear);
                    })
                    ->with('form.agenda')
                    ->get();
            }
          @endphp

          <div class="mb-3">
            <span class="text-muted d-block small fw-bold mb-1"><i class="bi bi-shield-exclamation me-1"></i> Validasi 1 Event per Tahun</span>
            @if($existingApprovedThisYear->isNotEmpty())
              <div class="alert alert-warning small mb-0 p-2.5">
                <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                <b>Peringatan Anti-Kecurangan:</b> UMKM ini sudah tercatat disetujui mengikuti event 
                <strong>{{ $existingApprovedThisYear->first()->form?->agenda?->nama ?? 'Event Lain' }}</strong> pada tahun {{ $currentYear }}.
              </div>
            @else
              <div class="alert alert-success small mb-0 p-2.5">
                <i class="bi bi-check-circle-fill text-success me-1"></i>
                <b>Memenuhi Syarat:</b> UMKM belum pernah disetujui mengikuti event lain di tahun {{ $currentYear }}.
              </div>
            @endif
          </div>

          <hr>

          {{-- 6. Riwayat Review Admin --}}
          <div class="mb-3">
            <span class="text-muted d-block small fw-bold mb-1"><i class="bi bi-clock-history me-1"></i> 6. Riwayat Review Admin</span>
            @if($submission->reviewed_at)
              <div class="small text-muted bg-light p-2.5 rounded-3">
                <div><strong>Direview oleh:</strong> {{ $submission->reviewer?->name ?? 'Admin' }}</div>
                <div><strong>Waktu review:</strong> {{ optional($submission->reviewed_at)->translatedFormat('d M Y H:i') }}</div>
              </div>
            @else
              <div class="small text-muted fst-italic">Belum pernah direview.</div>
            @endif
          </div>

          @if($submission->status === 'rejected' && $submission->rejection_reason)
            <div class="alert alert-danger small mb-3">
              <strong>Alasan Penolakan:</strong>
              <p class="mb-0 mt-1">{{ $submission->rejection_reason }}</p>
            </div>
          @endif

          <div class="d-grid gap-2">
            @if($submission->status !== 'approved')
              <form action="{{ route('admin.event-submissions.approve', $submission) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success w-100" onclick="return confirm('Setujui pengajuan peserta event ini?')">
                  <i class="bi bi-check-lg me-1"></i> Setujui Pengajuan
                </button>
              </form>
            @endif

            <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
              <i class="bi bi-x-lg me-1"></i> Tolak Pengajuan...
            </button>
          </div>
        </div>
      </div>

      {{-- Info Event --}}
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 fw-bold">
          <i class="bi bi-calendar-event text-primary me-2"></i> Informasi Event
        </div>
        <div class="card-body">
          <h5 class="fw-bold mb-1">{{ $submission->form?->agenda?->nama ?? 'Event' }}</h5>
          <p class="text-muted small mb-3">{{ $submission->form?->title }}</p>

          <div class="small text-muted space-y-1">
            <div><strong>Tanggal:</strong> {{ optional($submission->form?->agenda?->tanggal)->translatedFormat('d F Y') }}</div>
            <div><strong>Lokasi:</strong> {{ $submission->form?->agenda?->lokasi ?? '—' }}</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Kolom Kanan: 2. Profil UMKM, 3. Data Pemilik, 4. Dokumen UMKM, 5. Jawaban Dynamic Form --}}
    <div class="col-lg-8">
      {{-- 2. Profil UMKM & 3. Data Pemilik --}}
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <span class="fw-bold"><i class="bi bi-shop text-primary me-2"></i> 2. Profil UMKM &amp; 3. Data Pemilik</span>
          <span class="badge bg-{{ $submission->umkm?->status === 'approved' ? 'success' : 'warning text-dark' }}">
            Status Profil: {{ $submission->umkm?->statusLabel() ?? '-' }}
          </span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <span class="text-muted d-block small">Nama Brand</span>
              <strong class="fs-5 text-primary">{{ $submission->umkm?->nama_brand }}</strong>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Nama Pelaku Usaha (Pemilik)</span>
              <strong>{{ $submission->umkm?->nama_pelaku }}</strong>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">Kecamatan</span>
              <span>{{ $submission->umkm?->kecamatan ?? '—' }}</span>
            </div>
            <div class="col-md-6">
              <span class="text-muted d-block small">No. WhatsApp</span>
              <span>{{ $submission->umkm?->no_wa ?? '—' }}</span>
            </div>
            <div class="col-12">
              <span class="text-muted d-block small">Alamat Usaha</span>
              <span>{{ $submission->umkm?->alamat ?? '—' }}</span>
            </div>
            <div class="col-12">
              <span class="text-muted d-block small">Cerita Usaha</span>
              <p class="mb-0 text-muted small bg-light p-3 rounded-3">{{ $submission->umkm?->cerita_usaha ?? '—' }}</p>
            </div>
          </div>
        </div>
      </div>

      {{-- 4. Dokumen & Berkas UMKM (Lengkap KTP, NIB, Legalitas, dan Foto Produk) --}}
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold d-flex justify-content-between align-items-center">
          <span><i class="bi bi-folder2-open text-primary me-2"></i> 4. Dokumen, Berkas &amp; Identitas UMKM</span>
          <span class="badge bg-light text-secondary border">{{ $submission->umkm?->files->count() ?? 0 }} Berkas</span>
        </div>
        <div class="card-body">
          @php
            $umkm = $submission->umkm;
            $ktpFiles = $umkm ? $umkm->filesOf('ktp') : collect();
            $nibFiles = $umkm ? $umkm->filesOf('nib') : collect();
            $legalFiles = $umkm ? $umkm->filesOf('legalitas') : collect();
            $produkFiles = $umkm ? $umkm->filesOf('produk') : collect();
          @endphp

          @if($umkm)
            {{-- 1. KTP Pelaku Usaha --}}
            <div class="mb-3 p-3 rounded-3 border bg-light">
              <div class="fw-bold small mb-2 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-badge text-success me-1"></i> KTP Pelaku Usaha</span>
                @if($ktpFiles->isEmpty())
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Belum diunggah</span>
                @else
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Diunggah</span>
                @endif
              </div>
              @forelse($ktpFiles as $f)
                @if($f->path && $f->isImage())
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="d-block mb-2">
                    <img src="{{ $f->imageUrl() }}" alt="KTP" class="img-fluid rounded border w-100" style="max-height: 200px; object-fit: contain; background: #fff;">
                  </a>
                @endif
                <div class="d-flex justify-content-between align-items-center small bg-white p-2 rounded border">
                  <span class="text-truncate text-muted me-2"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'KTP Pelaku' }}</span>
                  <a href="{{ $f->openUrl() }}" target="_blank" class="btn btn-xs btn-outline-primary text-nowrap"><i class="bi bi-eye"></i> Buka Berkas</a>
                </div>
              @empty
                <div class="small text-muted fst-italic">Belum ada berkas KTP yang diunggah oleh pelaku usaha.</div>
              @endforelse
            </div>

            {{-- 2. NIB (Nomor Induk Berusaha) --}}
            <div class="mb-3 p-3 rounded-3 border bg-light">
              <div class="fw-bold small mb-2 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-text text-success me-1"></i> NIB (Nomor Induk Berusaha)</span>
                @if($nibFiles->isEmpty())
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Belum diunggah</span>
                @else
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Diunggah</span>
                @endif
              </div>
              @forelse($nibFiles as $f)
                @if($f->path && $f->isImage())
                  <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="d-block mb-2">
                    <img src="{{ $f->imageUrl() }}" alt="NIB" class="img-fluid rounded border w-100" style="max-height: 200px; object-fit: contain; background: #fff;">
                  </a>
                @endif
                <div class="d-flex justify-content-between align-items-center small bg-white p-2 rounded border">
                  <span class="text-truncate text-muted me-2"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'Dokumen NIB' }}</span>
                  <a href="{{ $f->openUrl() }}" target="_blank" class="btn btn-xs btn-outline-primary text-nowrap"><i class="bi bi-eye"></i> Buka Berkas</a>
                </div>
              @empty
                <div class="small text-muted fst-italic">Belum ada berkas NIB yang diunggah oleh pelaku usaha.</div>
              @endforelse
            </div>

            {{-- 3. Dokumen Legalitas Pendukung --}}
            <div class="mb-3 p-3 rounded-3 border bg-light">
              <div class="fw-bold small mb-2 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-award text-warning me-1"></i> Dokumen Legalitas Pendukung (Halal, PIRT, HKI, dll)</span>
                @if($legalFiles->isEmpty())
                  <span class="badge bg-secondary-subtle text-secondary border">Tidak ada</span>
                @else
                  <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $legalFiles->count() }} Berkas</span>
                @endif
              </div>
              @forelse($legalFiles as $f)
                <div class="p-2 bg-white rounded border mb-2">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="badge text-bg-success">{{ $f->label ?: 'Legalitas' }}</span>
                    <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="small fw-semibold">Buka berkas <i class="bi bi-box-arrow-up-right"></i></a>
                  </div>
                  @if($f->path && $f->isImage())
                    <a href="{{ $f->openUrl() }}" target="_blank" rel="noopener" class="d-block mt-1 mb-1">
                      <img src="{{ $f->imageUrl() }}" alt="{{ $f->label }}" class="img-fluid rounded border w-100" style="max-height: 160px; object-fit: contain;">
                    </a>
                  @endif
                  <div class="small text-muted text-truncate"><i class="bi bi-paperclip"></i> {{ $f->nama_asli ?: 'Dokumen legalitas' }}</div>
                </div>
              @empty
                <div class="small text-muted fst-italic">Belum ada berkas legalitas pendukung tambahan yang diunggah.</div>
              @endforelse
            </div>

            {{-- 4. Foto Galeri Produk --}}
            <div class="p-3 rounded-3 border bg-light">
              <div class="fw-bold small mb-2 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-images text-primary me-1"></i> Galeri Foto Produk Usaha</span>
                <span class="badge bg-secondary-subtle text-secondary border">{{ $produkFiles->count() }} Foto</span>
              </div>
              @if($produkFiles->isNotEmpty())
                <div class="row g-2">
                  @foreach($produkFiles as $idx => $f)
                    <div class="col-6 col-md-4">
                      <div class="border rounded bg-white p-1 text-center">
                        @if($f->imageUrl())
                          <a href="{{ $f->openUrl() }}" target="_blank">
                            <img src="{{ $f->imageUrl() }}" alt="Produk" class="rounded w-100" style="height: 110px; object-fit: cover;">
                          </a>
                        @endif
                        <div class="small text-truncate mt-1 px-1" style="font-size: 0.75rem;">{{ $f->nama_asli ?: 'Foto #' . ($idx + 1) }}</div>
                      </div>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="small text-muted fst-italic">Belum ada foto produk yang diunggah.</div>
              @endif
            </div>
          @else
            <p class="text-muted text-center py-3 mb-0 small">Data profil UMKM tidak ditemukan.</p>
          @endif
        </div>
      </div>

      {{-- 5. Jawaban Dynamic Form --}}
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 fw-bold">
          <i class="bi bi-ui-checks text-primary me-2"></i> 5. Jawaban Formulir Event (Dynamic Form)
        </div>
        <div class="card-body">
          @if($submission->answers->count() > 0)
            <div class="table-responsive">
              <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 45%;">Pertanyaan / Field</th>
                    <th>Jawaban UMKM</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($submission->answers as $answer)
                    <tr>
                      <td class="fw-semibold text-dark">{{ $answer->field?->label ?? 'Field' }}</td>
                      <td>
                        @if(is_array($answer->value))
                          {{ implode(', ', $answer->value) }}
                        @else
                          {{ $answer->value ?? '—' }}
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted text-center py-4 mb-0">Tidak ada jawaban formulir yang tersimpan.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Modal Konfirmasi Penolakan --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.event-submissions.reject', $submission) }}" method="POST" class="modal-content border-0 shadow rounded-4">
      @csrf
      @method('PATCH')
      <div class="modal-header">
        <h5 class="modal-title fw-bold text-danger" id="rejectModalLabel"><i class="bi bi-x-circle me-1"></i> Tolak Pengajuan Peserta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="rejection_reason" class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
          <textarea name="rejection_reason" id="rejection_reason" rows="4" class="form-control" placeholder="Tuliskan alasan mengapa pengajuan event ini ditolak..." required></textarea>
          <div class="form-text">Alasan penolakan ini wajib diisi dan akan ditampilkan pada dashboard pelaku usaha.</div>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Konfirmasi Tolak</button>
      </div>
    </form>
  </div>
</div>
@endsection
