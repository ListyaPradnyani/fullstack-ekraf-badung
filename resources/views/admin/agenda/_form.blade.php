{{-- Form Meeting / Agenda. Variabel: $agenda, $action, $method --}}
<form method="POST" action="{{ $action }}" class="row g-3">
  @csrf
  @if(($method ?? 'POST') !== 'POST') @method($method) @endif

  <div class="col-md-3">
    <label class="form-label req" for="tanggal-{{ $agenda->id ?? 'baru' }}">Tanggal</label>
    <input type="date" id="tanggal-{{ $agenda->id ?? 'baru' }}" name="tanggal" required
           value="{{ old('tanggal', optional($agenda->tanggal)->format('Y-m-d')) }}"
           class="form-control @error('tanggal') is-invalid @enderror">
    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-5">
    <label class="form-label req" for="nama-{{ $agenda->id ?? 'baru' }}">Nama meeting / agenda</label>
    <input id="nama-{{ $agenda->id ?? 'baru' }}" name="nama" required
           placeholder="Contoh: Rapat Koordinasi Sekretaris & Tim"
           value="{{ old('nama', $agenda->nama) }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label req" for="jenis-{{ $agenda->id ?? 'baru' }}">Jenis</label>
    <select id="jenis-{{ $agenda->id ?? 'baru' }}" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
      @foreach(\App\Models\Agenda::JENIS as $k => $label)
        <option value="{{ $k }}" @selected(old('jenis', $agenda->jenis ?: 'meeting') === $k)>{{ $label }}</option>
      @endforeach
    </select>
    @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3">
    <label class="form-label" for="jam-{{ $agenda->id ?? 'baru' }}">Jam</label>
    <input id="jam-{{ $agenda->id ?? 'baru' }}" name="jam" placeholder="10.00 – 12.00 WITA"
           value="{{ old('jam', $agenda->jam) }}" class="form-control @error('jam') is-invalid @enderror">
    @error('jam')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label" for="lokasi-{{ $agenda->id ?? 'baru' }}">Lokasi / Ruang</label>
    <input id="lokasi-{{ $agenda->id ?? 'baru' }}" name="lokasi" placeholder="Kantor Komite / Online Zoom"
           value="{{ old('lokasi', $agenda->lokasi) }}" class="form-control @error('lokasi') is-invalid @enderror">
    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-5">
    <label class="form-label" for="peserta-{{ $agenda->id ?? 'baru' }}">Peserta / Pihak Terkait</label>
    <input id="peserta-{{ $agenda->id ?? 'baru' }}" name="peserta" 
           value="{{ old('peserta', $agenda->peserta) }}" class="form-control @error('peserta') is-invalid @enderror">
    @error('peserta')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label" for="tautan-{{ $agenda->id ?? 'baru' }}">Tautan Meeting Online <small class="text-muted fw-normal">(opsional)</small></label>
    <input id="tautan-{{ $agenda->id ?? 'baru' }}" type="url" name="tautan" placeholder="https://meet.google.com/..."
           value="{{ old('tautan', $agenda->tautan) }}" class="form-control @error('tautan') is-invalid @enderror">
    @error('tautan')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label" for="deskripsi-{{ $agenda->id ?? 'baru' }}">Deskripsi / Catatan Pembahasan</label>
    <textarea id="deskripsi-{{ $agenda->id ?? 'baru' }}" name="deskripsi" rows="3"
              placeholder="Rincian topik pembahasan, notulensi awal, atau perlengkapan yang perlu disiapkan..."
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 d-flex gap-2 justify-content-end">
    @if($agenda->exists)
      <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary">Batal</a>
    @endif
    <button class="btn btn-primary">
      <i class="bi bi-{{ $agenda->exists ? 'check2-circle' : 'plus-lg' }}"></i>
      {{ $agenda->exists ? 'Simpan perubahan' : 'Tambah meeting / agenda' }}
    </button>
  </div>
</form>
