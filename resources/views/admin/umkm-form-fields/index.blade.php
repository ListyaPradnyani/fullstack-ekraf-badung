@extends('layouts.app')
@section('title', 'Manajemen Formulir UMKM')

@section('head')
<div class="page-head">
  <div class="container d-flex justify-content-between align-items-center gap-2">
    <div>
      <h1>Manajemen Formulir UMKM</h1>
      <p class="text-muted mb-0">Kelola dan sesuaikan pertanyaan pada formulir pendaftaran serta profil data UMKM.</p>
    </div>
    <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Data UMKM
    </a>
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

  @php
    function parseOptsToString($raw) {
        $arr = [];
        if (is_array($raw)) {
            $arr = $raw;
        } elseif (is_string($raw) && !empty(trim($raw))) {
            try {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $arr = $decoded;
                } else {
                    $arr = preg_split('/[\r\n,]+/', $raw);
                }
            } catch (\Exception $e) {
                $arr = preg_split('/[\r\n,]+/', $raw);
            }
        }
        // Unpack nested double-encoded array if needed
        while (isset($arr[0]) && is_string($arr[0]) && str_starts_with($arr[0], '[')) {
            $nested = json_decode($arr[0], true);
            if (is_array($nested)) {
                $arr = $nested;
            } else {
                break;
            }
        }
        return implode("\n", array_values(array_filter(array_map('trim', $arr))));
    }

    function parseOptsArray($raw) {
        $arr = [];
        if (is_array($raw)) {
            $arr = $raw;
        } elseif (is_string($raw) && !empty(trim($raw))) {
            try {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $arr = $decoded;
                } else {
                    $arr = preg_split('/[\r\n,]+/', $raw);
                }
            } catch (\Exception $e) {
                $arr = preg_split('/[\r\n,]+/', $raw);
            }
        }
        while (isset($arr[0]) && is_string($arr[0]) && str_starts_with($arr[0], '[')) {
            $nested = json_decode($arr[0], true);
            if (is_array($nested)) {
                $arr = $nested;
            } else {
                break;
            }
        }
        return array_values(array_filter(array_map('trim', $arr)));
    }
  @endphp

  <form method="POST" action="{{ route('admin.umkm-form-fields.update-all') }}" id="umkmFormBuilder" novalidate>
    @csrf @method('PUT')

    {{-- Segmented View Switch (Edit Form vs Preview Pengisi) --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 p-3 bg-white border rounded-4 shadow-sm">
      <div>
        <h2 class="h5 mb-1 fw-bold text-dark"><i class="bi bi-ui-checks-grid text-success me-1"></i> Builder Formulir UMKM</h2>
        <p class="small text-muted mb-0">Atur urutan dan jenis pertanyaan, atau lihat pratinjau live secara instan.</p>
      </div>
      <div class="btn-group bg-light border rounded-3 p-1" role="group" aria-label="Mode Switch">
        <button type="button" class="btn btn-sm btn-light px-3 py-1 active" id="btnModeEdit" onclick="document.getElementById('modeEditSection').style.display='block'; document.getElementById('modePreviewSection').style.display='none'; this.classList.add('active', 'bg-white', 'shadow-sm'); document.getElementById('btnModePreview').classList.remove('active', 'bg-white', 'shadow-sm');"><i class="bi bi-pencil-square"></i> Mode Edit Form</button>
        <button type="button" class="btn btn-sm btn-light px-3 py-1" id="btnModePreview" onclick="document.getElementById('modeEditSection').style.display='none'; document.getElementById('modePreviewSection').style.display='block'; this.classList.add('active', 'bg-white', 'shadow-sm'); document.getElementById('btnModeEdit').classList.remove('active', 'bg-white', 'shadow-sm');"><i class="bi bi-eye"></i> Preview Pengisi</button>
      </div>
    </div>

    {{-- Container Mode Edit Form --}}
    <div id="modeEditSection" style="display: block;">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <h2 class="h4 mb-1">Daftar Pertanyaan Formulir</h2>
              <p class="small text-muted mb-0">Tambahkan atau sesuaikan pertanyaan. Urutan kartu menentukan urutan tampil di formulir.</p>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addField" onclick="window.addUmkmFieldCard()">
              <i class="bi bi-plus-lg"></i> Tambah pertanyaan
            </button>
          </div>

          <div id="fieldList">
            @foreach($fields as $i => $field)
              <div class="event-field border rounded-3 p-3 mb-3 bg-light-subtle position-relative" data-field-index="{{ $i }}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <b class="field-number">Pertanyaan {{ $i + 1 }}</b>
                  <button type="button" class="btn btn-sm btn-outline-danger remove-field" title="Hapus pertanyaan">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </div>
                <input type="hidden" name="fields[{{ $i }}][id]" value="{{ $field->id }}" class="field-id">
                
                <div class="row g-2">
                  <div class="col-md-7">
                    <label class="form-label req">Pertanyaan untuk pengisi</label>
                    <input name="fields[{{ $i }}][label]" value="{{ $field->label }}" class="form-control field-label" placeholder="Contoh: Akun Instagram Resmi" required>
                    <div class="form-text">Tulisan ini akan dilihat oleh pelaku usaha saat mengisi data.</div>
                  </div>
                  <div class="col-md-5">
                    <label class="form-label req">Jenis jawaban</label>
                    <select name="fields[{{ $i }}][field_type]" class="form-select field-type" required>
                      <option value="text" @selected($field->field_type === 'text')>Teks Singkat (Text)</option>
                      <option value="textarea" @selected($field->field_type === 'textarea')>Paragraf (Textarea)</option>
                      <option value="select" @selected($field->field_type === 'select')>Dropdown (Select)</option>
                      <option value="radio" @selected($field->field_type === 'radio')>Pilihan Ganda (Radio)</option>
                      <option value="number" @selected($field->field_type === 'number')>Angka (Number)</option>
                      <option value="date" @selected($field->field_type === 'date')>Tanggal (Date)</option>
                      <option value="file" @selected($field->field_type === 'file')>Upload File / Foto (File)</option>
                    </select>
                  </div>
                  
                  <div class="col-12 option-box-wrapper" @style([ 'display: none;' => !in_array($field->field_type, ['select', 'radio']) ])>
                    <div class="mt-2">
                      <label class="form-label mb-0">Pilihan jawaban</label>
                      <div class="form-text mt-0 mb-1">Tulis satu pilihan di setiap baris.</div>
                      <textarea name="fields[{{ $i }}][options]" rows="3" class="form-control field-options-textarea" placeholder="Opsi 1&#10;Opsi 2&#10;Opsi 3">{{ parseOptsToString($field->options) }}</textarea>
                    </div>
                  </div>

                  <div class="col-md-12 d-flex align-items-end mt-2">
                    <label class="form-check mb-2">
                      <input type="checkbox" name="fields[{{ $i }}][is_required]" value="1" class="form-check-input field-required" @checked($field->is_required)> Wajib diisi pengisi
                    </label>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          {{-- Tombol tambah pertanyaan di bawah --}}
          <div class="mt-3">
            <button type="button" class="btn btn-sm btn-outline-primary" id="addFieldBottom" onclick="window.addUmkmFieldCard()">
              <i class="bi bi-plus-lg"></i> Tambah pertanyaan
            </button>
          </div>

        </div>
      </div>
    </div>

    {{-- Container Mode Preview Pengisi (Live) --}}
    <div id="modePreviewSection" style="display: none;" class="mb-4">
      <div class="card border-0 shadow-sm rounded-4 event-form-preview-card">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
            <div>
              <span class="badge rounded-pill text-bg-success mb-1"><i class="bi bi-eye"></i> Pratinjau Live</span>
              <h2 class="h4 mb-1">Tampilan Sesuai Pengisi (Pelaku Usaha UMKM)</h2>
              <p class="small text-muted mb-0">Berikut adalah hasil render formulir berdasarkan susunan pertanyaan di atas.</p>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="backToEditFromPreview" onclick="document.getElementById('modeEditSection').style.display='block'; document.getElementById('modePreviewSection').style.display='none'; document.getElementById('btnModeEdit').classList.add('active', 'bg-white', 'shadow-sm'); document.getElementById('btnModePreview').classList.remove('active', 'bg-white', 'shadow-sm');">
              <i class="bi bi-pencil-square me-1"></i> Kembali ke Editor
            </button>
          </div>
          
          <div class="event-form-preview bg-white p-4 border rounded-4" id="formPreview" aria-live="polite">
            <div class="mb-4">
              <h3 class="fw-bold mb-1">Formulir Pendaftaran & Pendataan UMKM</h3>
              <p class="text-muted small">Silakan lengkapi seluruh isian formulir di bawah ini dengan benar.</p>
            </div>

            @if($fields->isEmpty())
              <div class="text-center text-muted py-4">Belum ada pertanyaan dalam formulir ini.</div>
            @else
              @foreach($fields as $idx => $f)
                @php
                  $opts = parseOptsArray($f->options);
                @endphp
                <div class="mb-4 p-3 border rounded-3 bg-light-subtle">
                  <label class="form-label fw-semibold mb-2">
                    {{ $idx + 1 }}. {{ $f->label }} 
                    @if($f->is_required)<span class="text-danger">*</span>@endif
                  </label>

                  @if($f->field_type === 'textarea')
                    <textarea class="form-control" rows="3" placeholder="Jawaban panjang..."></textarea>
                  @elseif($f->field_type === 'select')
                    <select class="form-select">
                      <option value="">— Pilih opsi —</option>
                      @foreach($opts as $opt)
                        <option value="{{ $opt }}">{{ $opt }}</option>
                      @endforeach
                    </select>
                  @elseif($f->field_type === 'radio')
                    <div class="mt-2">
                      @foreach($opts as $opt)
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="preview_{{ $idx }}" value="{{ $opt }}">
                          <label class="form-check-label">{{ $opt }}</label>
                        </div>
                      @endforeach
                    </div>
                  @elseif($f->field_type === 'file')
                    <input type="file" class="form-control">
                    <div class="form-text">Format yang diizinkan sesuai jenis file.</div>
                  @else
                    <input type="{{ $f->field_type === 'number' ? 'number' : ($f->field_type === 'date' ? 'date' : 'text') }}" class="form-control" placeholder="Jawaban...">
                  @endif
                </div>
              @endforeach
            @endif
          </div>

        </div>
      </div>
    </div>

    @if(!auth()->user()->isReadOnlyAdmin())
      <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Formulir</button>
      </div>
    @endif
  </form>
</div>
@endsection

@push('scripts')
<script>
window.renumberUmkmCards = function() {
  const list = document.getElementById('fieldList');
  if (!list) return;
  [...list.querySelectorAll('.event-field')].forEach((card, i) => {
    card.setAttribute('data-field-index', i);
    const numEl = card.querySelector('.field-number');
    if (numEl) numEl.textContent = `Pertanyaan ${i + 1}`;
    
    const idInp = card.querySelector('.field-id');
    if (idInp) idInp.name = `fields[${i}][id]`;
    
    const lblInp = card.querySelector('.field-label');
    if (lblInp) lblInp.name = `fields[${i}][label]`;
    
    const typeSel = card.querySelector('.field-type');
    if (typeSel) typeSel.name = `fields[${i}][field_type]`;
    
    const optTa = card.querySelector('.field-options-textarea');
    if (optTa) optTa.name = `fields[${i}][options]`;
    
    const reqCb = card.querySelector('.field-required');
    if (reqCb) reqCb.name = `fields[${i}][is_required]`;
  });
};

window.addUmkmFieldCard = function() {
  const list = document.getElementById('fieldList');
  if (!list) return;
  const idx = list.querySelectorAll('.event-field').length;
  
  const div = document.createElement('div');
  div.className = 'event-field border rounded-3 p-3 mb-3 bg-light-subtle position-relative';
  div.setAttribute('data-field-index', idx);
  div.innerHTML = `
    <div class="d-flex justify-content-between align-items-center mb-3">
      <b class="field-number">Pertanyaan ${idx + 1}</b>
      <button type="button" class="btn btn-sm btn-outline-danger remove-field" title="Hapus pertanyaan" onclick="this.closest('.event-field').remove(); window.renumberUmkmCards();">
        <i class="bi bi-trash"></i> Hapus
      </button>
    </div>
    <input type="hidden" name="fields[${idx}][id]" value="" class="field-id">
    
    <div class="row g-2">
      <div class="col-md-7">
        <label class="form-label req">Pertanyaan untuk pengisi</label>
        <input name="fields[${idx}][label]" class="form-control field-label" placeholder="Contoh: Akun Instagram Resmi" required>
        <div class="form-text">Tulisan ini akan dilihat oleh pelaku usaha saat mengisi data.</div>
      </div>
      <div class="col-md-5">
        <label class="form-label req">Jenis jawaban</label>
        <select name="fields[${idx}][field_type]" class="form-select field-type" required onchange="const box = this.closest('.event-field').querySelector('.option-box-wrapper'); if(['select','radio'].includes(this.value)){box.style.display='block';}else{box.style.display='none';}">
          <option value="text">Teks Singkat (Text)</option>
          <option value="textarea">Paragraf (Textarea)</option>
          <option value="select">Dropdown (Select)</option>
          <option value="radio">Pilihan Ganda (Radio)</option>
          <option value="number">Angka (Number)</option>
          <option value="date">Tanggal (Date)</option>
          <option value="file">Upload File / Foto (File)</option>
        </select>
      </div>
      
      <div class="col-12 option-box-wrapper" style="display: none;">
        <div class="mt-2">
          <label class="form-label mb-0">Pilihan jawaban</label>
          <div class="form-text mt-0 mb-1">Tulis satu pilihan di setiap baris.</div>
          <textarea name="fields[${idx}][options]" rows="3" class="form-control field-options-textarea" placeholder="Opsi 1&#10;Opsi 2"></textarea>
        </div>
      </div>

      <div class="col-md-12 d-flex align-items-end mt-2">
        <label class="form-check mb-2">
          <input type="checkbox" name="fields[${idx}][is_required]" value="1" class="form-check-input field-required" checked> Wajib diisi pengisi
        </label>
      </div>
    </div>
  `;
  
  list.appendChild(div);
  window.renumberUmkmCards();
  div.scrollIntoView({ behavior: 'smooth', block: 'center' });
};

(() => {
  const list = document.getElementById('fieldList');
  const isChoice = type => ['select', 'radio'].includes(type);

  function bindCardEvents(card) {
    const typeSelect = card.querySelector('.field-type');
    const optionBox = card.querySelector('.option-box-wrapper');
    const removeBtn = card.querySelector('.remove-field');

    if (typeSelect && optionBox) {
      function checkType() {
        if (isChoice(typeSelect.value)) {
          optionBox.style.display = 'block';
        } else {
          optionBox.style.display = 'none';
        }
      }
      typeSelect.addEventListener('change', checkType);
      checkType();
    }

    if (removeBtn) {
      removeBtn.addEventListener('click', () => {
        card.remove();
        window.renumberUmkmCards();
      });
    }
  }

  // Bind existing cards
  [...list.querySelectorAll('.event-field')].forEach(card => bindCardEvents(card));
})();
</script>
@endpush
