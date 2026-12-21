@extends('layouts.app')
@section('title', 'Kalender Agenda Internal')
@section('inline-errors', '1')

@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Kalender Agenda Internal</h1>
      <p class="text-muted mb-0">Kelola jadwal meeting, rapat koordinasi, dan kegiatan</p>
    </div>
    @if(auth()->user()?->canEdit())
      <div class="d-flex gap-2">
        <a href="{{ route('agenda.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus"></i> Tambah Meeting / Agenda</a>
      </div>
    @endif
  </div>
</div>
@endsection

@section('content')
<div class="container">
  {{-- Kalender Visual Interaktif + Panel Detail Harian --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-7">
      <div class="card h-100">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <button type="button" class="btn btn-sm btn-outline-primary" id="int-cal-prev" aria-label="Bulan sebelumnya"><i class="bi bi-chevron-left"></i></button>
            <div class="d-flex align-items-center gap-2">
              <h2 class="h4 mb-0" id="int-cal-title"></h2>
              <button type="button" class="btn btn-sm btn-light border" id="int-cal-today">Hari Ini</button>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="int-cal-next" aria-label="Bulan berikutnya"><i class="bi bi-chevron-right"></i></button>
          </div>
          <div class="int-cal-dow">
            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
          </div>
          <div class="int-cal-grid" id="int-cal-grid"></div>
          <div class="small text-muted mt-3 d-flex flex-wrap gap-3 align-items-center">
            <span><span class="int-dot-legend has-ev"></span> Ada jadwal meeting/agenda</span>
            <span><span class="int-dot-legend today"></span> Hari ini</span>
            <span>Klik tanggal untuk memfilter daftar &amp; mengisi tanggal form tambah.</span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card h-100">
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
            <h2 class="h4 mb-0" id="int-agenda-title">Agenda bulan ini</h2>
            <button type="button" class="btn btn-sm btn-sun d-none" id="int-cal-clear-date">Semua Bulan</button>
          </div>
          <div id="int-cal-list" class="d-grid gap-2 overflow-auto flex-grow-1" style="max-height: 360px;"></div>
        </div>
      </div>
    </div>
  </div>

  {{-- Form Tambah Cepat Meeting / Agenda --}}
  @if(auth()->user()?->canEdit())
    <div class="card mb-4" id="form-tambah-agenda">
      <div class="card-body p-4">
        <h2 class="h4 mb-3"><i class="bi bi-plus-circle text-success me-1"></i> Tambah meeting / agenda baru</h2>
        @include('admin.agenda._form', ['action' => route('agenda.store'), 'method' => 'POST'])
      </div>
    </div>
  @endif

  {{-- Filter & Tabel Lengkap --}}
  <form method="GET" class="row g-2 mb-3 align-items-end">
    <div class="col-md-3">
      <label for="bulan" class="form-label small fw-semibold mb-1">Filter Bulan</label>
      <input type="month" id="bulan" name="bulan" value="{{ $bulan }}" class="form-control">
    </div>
    <div class="col-md-3">
      <label for="jenis" class="form-label small fw-semibold mb-1">Jenis Agenda</label>
      <select id="jenis" name="jenis" class="form-select">
        <option value="">Semua jenis</option>
        @foreach(\App\Models\Agenda::JENIS as $k => $label)
          <option value="{{ $k }}" @selected($jenis === $k)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button class="btn btn-primary">Tampilkan</button>
      @if($bulan || $jenis)
        <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary">Reset</a>
      @endif
    </div>
  </form>

  <div class="table-wrap">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Meeting / Agenda</th>
            <th>Jenis</th>
            <th>Jam</th>
            <th>Lokasi</th>
            <th>Peserta</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($agendas as $a)
          <tr>
            <td class="text-nowrap"><b>{{ $a->tanggal->translatedFormat('d M Y') }}</b></td>
            <td>
              <a href="{{ route('agenda.show', $a) }}" class="fw-bold text-decoration-none">{{ $a->nama }}</a>
              @if($a->tautan)
                <div class="small"><a href="{{ $a->tautan }}" target="_blank" rel="noopener" class="text-success"><i class="bi bi-camera-video"></i> Tautan meeting</a></div>
              @endif
            </td>
            <td><span class="badge rounded-pill text-bg-light border">{{ $a->jenisLabel() }}</span></td>
            <td class="text-nowrap">{{ $a->jam ?: '—' }}</td>
            <td>{{ $a->lokasi ?: '—' }}</td>
            <td>{{ $a->peserta ? \Illuminate\Support\Str::limit($a->peserta, 40) : '—' }}</td>
            <td class="text-end text-nowrap">
              @if($a->jenis === 'kegiatan' && auth()->user()?->canEdit())
                <a href="{{ route('admin.event-forms.create', ['agenda_id' => $a->id]) }}" class="btn btn-xs btn-outline-success" title="Buat formulir event"><i class="bi bi-ui-checks-grid"></i> Form</a>
              @endif
              <a href="{{ route('agenda.show', $a) }}" class="btn btn-xs btn-outline-secondary" title="Lihat detail"><i class="bi bi-eye"></i> Detail</a>
              @if(auth()->user()?->canEdit())
                <a href="{{ route('agenda.edit', $a) }}" class="btn btn-xs btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i> Edit</a>
                <form method="POST" action="{{ route('agenda.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus agenda {{ addslashes($a->nama) }}?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-xs btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-5">Belum ada meeting atau agenda terdaftar.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="mt-3">{{ $agendas->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const events = @json($calendarEvents);
  const canEdit = @json(auth()->user()?->canEdit());
  const MONTHS = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  const MONTHS_SHORT = ["JAN", "FEB", "MAR", "APR", "MEI", "JUN", "JUL", "AGU", "SEP", "OKT", "NOV", "DES"];
  const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const pad = n => String(n).padStart(2, "0");
  const key = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;

  const now = new Date();
  let view = { y: now.getFullYear(), m: now.getMonth() };
  let selected = null;

  const gridEl = document.getElementById("int-cal-grid");
  const titleEl = document.getElementById("int-cal-title");
  const listEl = document.getElementById("int-cal-list");
  const listTitleEl = document.getElementById("int-agenda-title");
  const clearBtn = document.getElementById("int-cal-clear-date");
  const tanggalInput = document.getElementById("tanggal-baru");

  function render() {
    titleEl.textContent = `${MONTHS[view.m]} ${view.y}`;
    const first = new Date(view.y, view.m, 1);
    const lead = (first.getDay() + 6) % 7;
    const days = new Date(view.y, view.m + 1, 0).getDate();
    const byDay = {};
    events.forEach(ev => {
      byDay[ev.date] = (byDay[ev.date] || 0) + 1;
    });

    let html = "";
    for (let i = 0; i < lead; i++) html += `<div class="int-cal-day empty"></div>`;
    for (let d = 1; d <= days; d++) {
      const k = key(view.y, view.m, d);
      const cls = ["int-cal-day"];
      if (byDay[k]) cls.push("has-ev");
      if (k === key(now.getFullYear(), now.getMonth(), now.getDate())) cls.push("today");
      if (k === selected) cls.push("sel");
      const countBadge = byDay[k] ? `<small class="ev-count">${byDay[k]}</small>` : "";
      html += `<button type="button" class="${cls.join(" ")}" data-k="${k}">${d}${countBadge}</button>`;
    }
    gridEl.innerHTML = html;

    const prefix = `${view.y}-${pad(view.m + 1)}`;
    const filtered = events
      .filter(ev => selected ? ev.date === selected : ev.date.startsWith(prefix))
      .sort((a, b) => a.date.localeCompare(b.date) || a.time.localeCompare(b.time));

    if (selected) {
      const [sy, sm, sd] = selected.split("-").map(Number);
      listTitleEl.textContent = `Agenda ${sd} ${MONTHS[sm - 1]} ${sy}`;
      clearBtn.classList.remove("d-none");
    } else {
      listTitleEl.textContent = `Agenda ${MONTHS[view.m]} ${view.y}`;
      clearBtn.classList.add("d-none");
    }

    listEl.innerHTML = filtered.length
      ? filtered.map(ev => {
          const [, m, d] = ev.date.split("-").map(Number);
          return `
            <div class="int-agenda-item p-3 rounded-3 border bg-light-subtle">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="d-flex gap-2 align-items-start">
                  <div class="int-ag-date"><b>${pad(d)}</b><small>${MONTHS_SHORT[m - 1]}</small></div>
                  <div>
                    <span class="badge bg-success-subtle text-success-emphasis mb-1">${esc(ev.jenis_label)}</span>
                    <div class="fw-bold">${esc(ev.name)}</div>
                    <div class="small text-muted">
                      ${ev.time ? `<i class="bi bi-clock"></i> ${esc(ev.time)} ` : ""}
                      ${ev.loc ? `<i class="bi bi-geo-alt ms-1"></i> ${esc(ev.loc)}` : ""}
                    </div>
                    ${ev.peserta ? `<div class="small text-muted mt-1"><i class="bi bi-people"></i> ${esc(ev.peserta)}</div>` : ""}
                  </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0">
                  <a href="${esc(ev.show_url)}" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Lihat detail"><i class="bi bi-eye"></i></a>
                  ${canEdit ? `<a href="${esc(ev.edit_url)}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit"><i class="bi bi-pencil"></i></a>` : ''}
                </div>
              </div>
            </div>`;
        }).join("")
      : `<div class="text-center text-muted py-4">Belum ada jadwal meeting atau agenda pada periode ini.</div>`;
  }

  gridEl.addEventListener("click", e => {
    const btn = e.target.closest(".int-cal-day[data-k]");
    if (!btn) return;
    selected = selected === btn.dataset.k ? null : btn.dataset.k;
    if (selected && tanggalInput && !tanggalInput.value) {
      tanggalInput.value = selected;
    } else if (selected && tanggalInput) {
      tanggalInput.value = selected;
    }
    render();
  });

  clearBtn.addEventListener("click", () => { selected = null; render(); });
  document.getElementById("int-cal-prev").addEventListener("click", () => {
    view.m--; if (view.m < 0) { view.m = 11; view.y--; } selected = null; render();
  });
  document.getElementById("int-cal-next").addEventListener("click", () => {
    view.m++; if (view.m > 11) { view.m = 0; view.y++; } selected = null; render();
  });
  document.getElementById("int-cal-today").addEventListener("click", () => {
    view.y = now.getFullYear(); view.m = now.getMonth(); selected = null; render();
  });

  render();
})();
</script>
@endpush
