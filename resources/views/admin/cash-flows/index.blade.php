@extends('layouts.app')
@section('title', 'Manajemen Uang Kas')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Manajemen Uang Kas</h1>
      <p class="text-muted mb-0">Catat dan pantau arus pemasukan serta pengeluaran keuangan kas Ekraf Badung.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('admin.cash-flows.export', request()->all()) }}" class="btn btn-outline-success">
        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
      </a>
      @if(auth()->user()->support_admin || auth()->user()->isAdmin())
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal">
          <i class="bi bi-file-earmark-arrow-up me-1"></i> Import Excel
        </button>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
          <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
        </button>
      @endif
    </div>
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

  @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <b>Terjadi kesalahan:</b>
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  @endif

  {{-- RINGKASAN SALDO (SUMMARY CARDS) --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.5rem;">
            <i class="bi bi-arrow-down-left-circle-fill"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase">Total Pemasukan</div>
            <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.5rem;">
            <i class="bi bi-arrow-up-right-circle-fill"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase">Total Pengeluaran</div>
            <div class="fs-4 fw-bold text-danger">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.5rem;">
            <i class="bi bi-wallet2"></i>
          </div>
          <div>
            <div class="text-muted small fw-semibold text-uppercase">Saldo Akhir</div>
            <div class="fs-4 fw-bold {{ $saldoAkhir >= 0 ? 'text-dark' : 'text-danger' }}">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- FILTER & PENCARIAN --}}
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
      <form method="GET" action="{{ route('admin.cash-flows.index') }}" class="row g-2 align-items-center">
        <div class="col-md-3">
          <select name="bulan" class="form-select form-select-sm">
            <option value="">— Semua Bulan —</option>
            @foreach([1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'] as $mNum => $mName)
              <option value="{{ $mNum }}" @selected(request('bulan') == $mNum)>{{ $mName }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <select name="tahun" class="form-select form-select-sm">
            <option value="">— Tahun —</option>
            @foreach(range(date('Y'), 2024) as $y)
              <option value="{{ $y }}" @selected(request('tahun') == $y)>{{ $y }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <select name="jenis" class="form-select form-select-sm">
            <option value="">— Semua Jenis —</option>
            <option value="masuk" @selected(request('jenis') === 'masuk')>Pemasukan</option>
            <option value="keluar" @selected(request('jenis') === 'keluar')>Pengeluaran</option>
          </select>
        </div>
        <div class="col-md-4">
          <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari keterangan transaksi...">
        </div>
        <div class="col-md-1 d-flex gap-1">
          <button type="submit" class="btn btn-sm btn-dark w-100"><i class="bi bi-search"></i></button>
          <a href="{{ route('admin.cash-flows.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
      </form>
    </div>
  </div>

  {{-- TABEL DATA KAS --}}
  <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light text-uppercase fs-7">
          <tr>
            <th class="py-3 px-3" style="width: 50px;">No</th>
            <th class="py-3">Tanggal</th>
            <th class="py-3">Keterangan</th>
            <th class="py-3 text-end">Pemasukan (Debit)</th>
            <th class="py-3 text-end">Pengeluaran (Kredit)</th>
            <th class="py-3">Pencatat</th>
            @if(auth()->user()->support_admin || auth()->user()->isAdmin())
              <th class="py-3 text-end px-3" style="width: 120px;">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody>
          @forelse($cashFlows as $index => $item)
            <tr>
              <td class="px-3 text-muted">{{ $cashFlows->firstItem() + $index }}</td>
              <td class="fw-semibold text-nowrap">{{ $item->tanggal->format('d/m/Y') }}</td>
              <td>{{ $item->keterangan }}</td>
              <td class="text-end text-success fw-semibold">
                @if($item->isMasuk())
                  Rp {{ number_format($item->nominal, 0, ',', '.') }}
                @else
                  -
                @endif
              </td>
              <td class="text-end text-danger fw-semibold">
                @if($item->isKeluar())
                  Rp {{ number_format($item->nominal, 0, ',', '.') }}
                @else
                  -
                @endif
              </td>
              <td><small class="text-muted">{{ $item->creator?->name ?? 'System' }}</small></td>
              @if(auth()->user()->support_admin || auth()->user()->isAdmin())
                <td class="text-end px-3 text-nowrap">
                  <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}" title="Edit">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <form action="{{ route('admin.cash-flows.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              @endif
            </tr>

            {{-- MODAL EDIT --}}
            @if(auth()->user()->support_admin || auth()->user()->isAdmin())
              <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content border-0 shadow-lg rounded-4">
                    <form method="POST" action="{{ route('admin.cash-flows.update', $item) }}">
                      @csrf @method('PUT')
                      <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit Transaksi Kas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label class="form-label req">Tanggal</label>
                          <input type="date" name="tanggal" value="{{ $item->tanggal->format('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label req">Jenis Transaksi</label>
                          <select name="jenis" class="form-select" required>
                            <option value="masuk" @selected($item->isMasuk())>Pemasukan (Debit)</option>
                            <option value="keluar" @selected($item->isKeluar())>Pengeluaran (Kredit)</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label class="form-label req">Nominal (Rp)</label>
                          <input type="number" step="0.01" min="1" name="nominal" value="{{ $item->nominal }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label req">Keterangan</label>
                          <textarea name="keterangan" rows="3" class="form-control" required>{{ $item->keterangan }}</textarea>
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
            <tr>
              <td colspan="{{ (auth()->user()->support_admin || auth()->user()->isAdmin()) ? 7 : 6 }}" class="text-center py-5 text-muted">
                <i class="bi bi-wallet display-5 d-block mb-2"></i>
                Belum ada data transaksi kas yang tercatat.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($cashFlows->hasPages())
      <div class="card-footer bg-white py-3">
        {{ $cashFlows->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</div>

{{-- MODAL TAMBAH --}}
@if(auth()->user()->support_admin || auth()->user()->isAdmin())
  <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content border-0 shadow-lg rounded-4">
        <form method="POST" action="{{ route('admin.cash-flows.store') }}">
          @csrf
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-success me-1"></i> Tambah Transaksi Kas</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label req">Tanggal</label>
              <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label req">Jenis Transaksi</label>
              <select name="jenis" class="form-select" required>
                <option value="masuk">Pemasukan (Debit)</option>
                <option value="keluar">Pengeluaran (Kredit)</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label req">Nominal (Rp)</label>
              <input type="number" step="0.01" min="1" name="nominal" placeholder="Contoh: 1500000" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label req">Keterangan</label>
              <textarea name="keterangan" rows="3" placeholder="Contoh: Donasi Sponsor / Pembelian ATK" class="form-control" required></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan Transaksi</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- MODAL IMPORT --}}
  <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content border-0 shadow-lg rounded-4">
        <form method="POST" action="{{ route('admin.cash-flows.import') }}" enctype="multipart/form-data">
          @csrf
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-arrow-up text-primary me-1"></i> Import Transaksi Kas</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="small text-muted mb-3">Unggah file Excel (.csv / .xlsx) dengan format kolom: <b>tanggal</b> (YYYY-MM-DD), <b>jenis</b> (masuk/keluar), <b>nominal</b>, dan <b>keterangan</b>.</p>
            <div class="mb-3">
              <a href="{{ route('admin.cash-flows.template') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-download me-1"></i> Download Template CSV
              </a>
            </div>
            <div class="mb-3">
              <label class="form-label req">Pilih Berkas Excel / CSV</label>
              <input type="file" name="file" accept=".csv,.txt,.xlsx,.xls" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Mulai Import</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endif
@endsection
