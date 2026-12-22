{{-- Form event publik. Variabel: $agenda, $action, $method, $jamMulai, $jamSelesai --}}
@php
  $jm = old('jam_mulai', $jamMulai ?? '');
  $js = old('jam_selesai', $jamSelesai ?? '');
  $tz = old('zona_waktu', $agenda->zona_waktu ?? 'WITA');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="row g-3">
  @csrf @if(($method ?? 'POST') !== 'POST') @method($method) @endif
  
  <div class="col-12 col-md-6">
    <label class="form-label req small fw-semibold">Tanggal Mulai</label>
    <input type="date" name="tanggal" required value="{{ old('tanggal', optional($agenda->tanggal)->format('Y-m-d')) }}" class="form-control form-control-sm @error('tanggal') is-invalid @enderror">
    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 col-md-6">
    <label class="form-label small fw-semibold">Tanggal Selesai <small class="text-muted fw-normal">(opsional untuk event multi-hari)</small></label>
    <input type="date" name="end_date" value="{{ old('end_date', optional($agenda->end_date)->format('Y-m-d')) }}" class="form-control form-control-sm @error('end_date') is-invalid @enderror">
    <div class="form-text small">Kosongkan jika event hanya 1 hari.</div>
    @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12 col-md-8">
    <label class="form-label req small fw-semibold">Nama event</label>
    <input name="nama" required placeholder="Contoh: Mangucita" value="{{ old('nama', $agenda->nama) }}" class="form-control form-control-sm @error('nama') is-invalid @enderror">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 col-md-4">
    <label class="form-label small fw-semibold">Kategori event</label>
    <input name="kategori" placeholder="Contoh: Festival UMKM" value="{{ old('kategori', $agenda->kategori) }}" class="form-control form-control-sm @error('kategori') is-invalid @enderror">
    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12 col-md-6">
    <label class="form-label req small fw-semibold">Status publikasi</label>
    <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
      @foreach(['draft' => 'Draft (Belum tampil)', 'published' => 'Published (Tampil publik)', 'closed' => 'Ditutup (Tidak menerima pendaftaran)'] as $key => $label)
        <option value="{{ $key }}" @selected(old('status', $agenda->status ?: 'published') === $key)>{{ $label }}</option>
      @endforeach
    </select>
    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 col-md-6">
    <label class="form-label req small fw-semibold">Zona waktu</label>
    <select name="zona_waktu" class="form-select form-select-sm @error('zona_waktu') is-invalid @enderror" required>
      <option value="WITA" @selected($tz === 'WITA')>WITA (Waktu Indonesia Tengah)</option>
      <option value="WIB" @selected($tz === 'WIB')>WIB (Waktu Indonesia Barat)</option>
      <option value="WIT" @selected($tz === 'WIT')>WIT (Waktu Indonesia Timur)</option>
      <option value="Auto" @selected($tz === 'Auto')>Auto (Sesuai Waktu Pengunjung)</option>
    </select>
    @error('zona_waktu')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12 col-md-12">
    <label class="form-label small fw-semibold">Waktu Event (Jam Mulai &amp; Selesai)</label>
    <div class="input-group input-group-sm">
      <input type="time" name="jam_mulai" value="{{ $jm }}" class="form-control @error('jam_mulai') is-invalid @enderror" placeholder="Jam Mulai">
      <span class="input-group-text bg-light">s/d</span>
      <input type="time" name="jam_selesai" value="{{ $js }}" class="form-control @error('jam_selesai') is-invalid @enderror" placeholder="Jam Selesai">
    </div>
    <div class="form-text small">Kosongkan jam selesai jika waktu selesai fleksibel atau otomatis "Selesai".</div>
    @error('jam_mulai')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12 col-md-6">
    <label class="form-label small fw-semibold">Lokasi</label>
    <input name="lokasi" placeholder="Contoh: Lapangan Mengwi" value="{{ old('lokasi', $agenda->lokasi) }}" class="form-control form-control-sm @error('lokasi') is-invalid @enderror">
    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12 col-md-6">
    <label class="form-label small fw-semibold">Peserta / target pengunjung</label>
    <input name="peserta" placeholder="Contoh: Pelaku UMKM ekonomi kreatif Badung" value="{{ old('peserta', $agenda->peserta) }}" class="form-control form-control-sm @error('peserta') is-invalid @enderror">
    @error('peserta')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label small fw-semibold">Gambar Banner / Logo Event <small class="text-muted fw-normal">(JPG, PNG, WEBP, maks. 2MB)</small></label>
    <div class="row align-items-center g-2">
      <div class="col-12 col-md-8">
        <input type="file" name="gambar" id="eventGambarInput" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-12 col-md-4">
        <div class="border rounded-3 p-1 bg-light text-center" style="height: 80px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
          @if($agenda->imageUrl())
            <img id="eventGambarPreview" src="{{ $agenda->imageUrl() }}" alt="Preview" style="max-height: 72px; max-width: 100%; object-fit: cover; border-radius: 4px;">
          @else
            <img id="eventGambarPreview" src="" alt="Preview" style="max-height: 72px; max-width: 100%; object-fit: cover; border-radius: 4px; display: none;">
            <span id="eventGambarPlaceholder" class="text-muted small" style="font-size: 0.75rem;"><i class="bi bi-image d-block"></i> Preview gambar</span>
          @endif
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-12">
    <label class="form-label small fw-semibold">Tautan event online <small class="text-muted fw-normal">(opsional)</small></label>
    <input type="url" name="tautan" placeholder="https://..." value="{{ old('tautan', $agenda->tautan) }}" class="form-control form-control-sm @error('tautan') is-invalid @enderror">
    @error('tautan')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12">
    <label class="form-label small fw-semibold">Deskripsi event</label>
    <textarea name="deskripsi" rows="3" placeholder="Jelaskan kegiatan, tujuan, dan informasi penting untuk pengunjung." class="form-control form-control-sm @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label small fw-semibold">Ketentuan UMKM untuk event ini <small class="text-muted fw-normal">(satu ketentuan per baris)</small></label>
    <textarea name="ketentuan_umkm" rows="4" placeholder="Contoh:&#10;UMKM wajib memiliki produk siap jual&#10;Membawa perlengkapan stan sendiri&#10;Mengikuti arahan panitia" class="form-control form-control-sm @error('ketentuan_umkm') is-invalid @enderror">{{ old('ketentuan_umkm', $agenda->ketentuan_umkm) }}</textarea>
    <div class="form-text small">Ketentuan ini akan tampil pada halaman detail event sebelum formulir pendaftaran UMKM. Kosongkan untuk memakai ketentuan bawaan.</div>
    @error('ketentuan_umkm')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  
  <div class="col-12 d-flex justify-content-end gap-2 pt-2">
    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
    <button class="btn btn-sm btn-primary"><i class="bi bi-check2-circle"></i> {{ $agenda->exists ? 'Simpan perubahan' : 'Tambah event' }}</button>
  </div>
</form>

@push('scripts')
<script>
document.getElementById('eventGambarInput')?.addEventListener('change', function(e) {
  const file = e.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(evt) {
      let preview = document.getElementById('eventGambarPreview');
      let placeholder = document.getElementById('eventGambarPlaceholder');
      preview.src = evt.target.result;
      preview.style.display = 'block';
      if (placeholder) placeholder.style.display = 'none';
    }
    reader.readAsDataURL(file);
  }
});
</script>
@endpush
