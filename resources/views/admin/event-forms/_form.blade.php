@php($fieldTypes = \App\Models\FormField::TYPES)
<form method="POST" action="{{ $action }}" id="eventFormBuilder" novalidate>
  @csrf @if($method !== 'POST') @method($method) @endif

  {{-- Segmented View Switch (Edit Form vs Preview Pengisi) --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 p-3 bg-white border rounded-4 shadow-sm">
    <div>
      <h2 class="h5 mb-1 fw-bold text-dark"><i class="bi bi-ui-checks-grid text-success me-1"></i> Builder Formulir Pendaftaran</h2>
      <p class="small text-muted mb-0">Kelola pengaturan dan pertanyaan formulir, atau lihat pratinjau live secara instan.</p>
    </div>
    <div class="btn-group bg-light border rounded-3 p-1" role="group" aria-label="Mode Switch">
      <button type="button" class="btn btn-sm btn-light px-3 py-1 active" id="btnModeEdit"><i class="bi bi-pencil-square"></i> Mode Edit Form</button>
      <button type="button" class="btn btn-sm btn-light px-3 py-1" id="btnModePreview"><i class="bi bi-eye"></i> Preview Pengisi</button>
    </div>
  </div>

  {{-- Container Mode Edit Form --}}
  <div id="modeEditSection">
    <div class="row g-3 mb-4">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
          <label class="form-label req" for="title">Judul formulir</label>
          <input id="title" name="title" value="{{ old('title', $form->title) }}" class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: Pendaftaran UMKM Mangucita" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror

          <label class="form-label mt-3" for="description">Petunjuk formulir</label>
          <textarea id="description" name="description" rows="3" class="form-control" placeholder="Jelaskan siapa yang perlu mengisi dan apa yang perlu disiapkan.">{{ old('description', $form->description) }}</textarea>

          <label class="form-label req mt-3" for="agenda_id">Event</label>
          <select id="agenda_id" name="agenda_id" class="form-select @error('agenda_id') is-invalid @enderror" required>
            <option value="">Pilih event kegiatan</option>
            @foreach($agendas as $a)<option value="{{ $a->id }}" @selected((string) old('agenda_id', $form->agenda_id ?: ($agenda?->id)) === (string) $a->id)>{{ $a->nama }} ({{ $a->kategori ?: 'Event UMKM' }} - {{ $a->tanggal->translatedFormat('d M Y') }})</option>@endforeach
          </select>
          @error('agenda_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div></div>
      </div>
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4">
          <label class="form-label req" for="status">Status</label>
          <select id="status" name="status" class="form-select" required>
            @foreach(\App\Models\EventForm::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $form->status) === $key)>{{ $label }}</option>@endforeach
          </select>
          <div class="form-text mt-2">Form published dapat diisi UMKM. Draft tidak terlihat publik.</div>
        </div></div>
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4"><div class="card-body p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h2 class="h4 mb-1">Pertanyaan formulir</h2><p class="small text-muted mb-0">Tambahkan pertanyaan satu per satu. Urutannya mengikuti tampilan di bawah ini.</p></div>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addField"><i class="bi bi-plus-lg"></i> Tambah pertanyaan</button>
      </div>
      <div id="fieldList"></div>
      <div id="fieldTemplate" class="d-none">
        <div class="event-field border rounded-3 p-3 mb-3 bg-light-subtle" data-field-index="__INDEX__">
          <div class="d-flex justify-content-between align-items-center mb-3"><b class="field-number">Pertanyaan</b><button type="button" class="btn btn-sm btn-outline-danger remove-field" title="Hapus pertanyaan"><i class="bi bi-trash"></i> Hapus</button></div>
          <input type="hidden" name="fields[__INDEX__][id]" value="">
          <input type="hidden" name="fields[__INDEX__][options]" value="" class="field-options">
          <input type="hidden" name="fields[__INDEX__][field_key]" value="" class="field-key">
          <div class="row g-2">
            <div class="col-md-7">
              <label class="form-label req">Pertanyaan untuk pengisi</label>
              <input name="fields[__INDEX__][label]" class="form-control field-label" placeholder="Contoh: Kategori usaha" required>
              <div class="form-text">Tulisan ini akan dilihat oleh pengisi formulir. Key internal digenerate otomatis.</div>
            </div>
            <div class="col-md-5">
              <label class="form-label req">Jenis jawaban</label>
              <select name="fields[__INDEX__][type]" class="form-select field-type" required>@foreach($fieldTypes as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select>
            </div>
            <div class="col-12">
              <div class="field-option-editor" hidden>
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                  <div><label class="form-label mb-0">Pilihan jawaban</label><div class="form-text mt-0">Buat satu pilihan di setiap kotak. Tidak perlu menulis koma atau membuat daftar manual.</div></div>
                  <button type="button" class="btn btn-sm btn-outline-primary add-option"><i class="bi bi-plus-lg"></i> Tambah pilihan</button>
                </div>
                <div class="option-list"></div>
              </div>
            </div>
            <div class="col-md-8"><label class="form-label">Petunjuk tambahan <span class="text-muted fw-normal">(opsional)</span></label><input name="fields[__INDEX__][help_text]" class="form-control field-help" placeholder="Contoh: Pilih satu jawaban yang paling sesuai."></div>
            <div class="col-md-4 d-flex align-items-end"><label class="form-check mb-2"><input type="hidden" name="fields[__INDEX__][is_required]" value="0"><input type="checkbox" name="fields[__INDEX__][is_required]" value="1" class="form-check-input field-required" checked> Wajib diisi pengisi</label></div>
          </div>
        </div>
      </div>
    </div></div>
  </div>

  {{-- Container Mode Preview Pengisi (Live) --}}
  <div id="modePreviewSection" class="d-none mb-4">
    <div class="card border-0 shadow-sm rounded-4 event-form-preview-card">
      <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
          <div>
            <span class="badge rounded-pill text-bg-success mb-1"><i class="bi bi-eye"></i> Pratinjau Live</span>
            <h2 class="h4 mb-1">Tampilan Sesuai Pengisi (UMKM)</h2>
            <p class="small text-muted mb-0">Berikut adalah hasil akhir formulir yang akan dirender saat UMKM membuka halaman pendaftaran event.</p>
          </div>
          <button type="button" class="btn btn-sm btn-outline-primary" id="backToEditFromPreview">
            <i class="bi bi-pencil-square me-1"></i> Kembali ke Editor
          </button>
        </div>
        <div class="event-form-preview bg-white p-4 border rounded-4" id="formPreview" aria-live="polite"></div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('admin.event-forms.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Formulir</button>
  </div>
</form>

@push('scripts')
<script>
(() => {
  const form = document.getElementById('eventFormBuilder');
  const list = document.getElementById('fieldList');
  const template = document.getElementById('fieldTemplate').innerHTML;
  const preview = document.getElementById('formPreview');
  const titleInput = document.getElementById('title');
  const descriptionInput = document.getElementById('description');
  const agendaInput = document.getElementById('agenda_id');
  const btnModeEdit = document.getElementById('btnModeEdit');
  const btnModePreview = document.getElementById('btnModePreview');
  const modeEditSection = document.getElementById('modeEditSection');
  const modePreviewSection = document.getElementById('modePreviewSection');
  const backToEditFromPreview = document.getElementById('backToEditFromPreview');
  let next = 0;

  function switchMode(mode) {
    if (mode === 'preview') {
      modeEditSection.classList.add('d-none');
      modePreviewSection.classList.remove('d-none');
      btnModePreview.classList.add('active', 'btn-white', 'shadow-sm');
      btnModeEdit.classList.remove('active', 'btn-white', 'shadow-sm');
      updatePreview();
    } else {
      modePreviewSection.classList.add('d-none');
      modeEditSection.classList.remove('d-none');
      btnModeEdit.classList.add('active', 'btn-white', 'shadow-sm');
      btnModePreview.classList.remove('active', 'btn-white', 'shadow-sm');
    }
  }

  btnModeEdit.addEventListener('click', () => switchMode('edit'));
  btnModePreview.addEventListener('click', () => switchMode('preview'));
  backToEditFromPreview?.addEventListener('click', () => switchMode('edit'));

  const escapeHtml = value => String(value ?? '').replace(/[&<>'"]/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[char]));
  const isChoice = type => ['select', 'radio', 'checkbox'].includes(type);
  const optionValues = el => [...el.querySelectorAll('.option-item')].map(input => input.value.trim()).filter(Boolean);

  const addOption = (field, value = '') => {
    const row = document.createElement('div');
    row.className = 'event-option-row mb-2 d-flex align-items-center gap-2';
    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'form-control form-control-sm option-item';
    input.placeholder = 'Contoh: Kuliner';
    input.value = value;
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'btn btn-sm btn-outline-danger remove-option';
    remove.title = 'Hapus pilihan';
    remove.innerHTML = '<i class="bi bi-x-lg"></i>';
    remove.addEventListener('click', () => { row.remove(); syncOptions(field); updatePreview(); });
    input.addEventListener('input', () => { syncOptions(field); updatePreview(); });
    row.append(input, remove);
    field.querySelector('.option-list').append(row);
  };

  const syncOptions = field => { field.querySelector('.field-options').value = optionValues(field).join('\n'); };

  const setType = field => {
    const type = field.querySelector('.field-type').value;
    const editor = field.querySelector('.field-option-editor');
    editor.hidden = !isChoice(type);
    if (isChoice(type) && !field.querySelector('.option-item')) addOption(field);
    syncOptions(field);
  };

  const updatePreview = () => {
    const title = titleInput.value.trim() || 'Judul formulir Anda';
    const description = descriptionInput.value.trim();
    const agenda = agendaInput.selectedOptions[0]?.textContent.trim() || 'Event belum dipilih';
    const fields = [...list.children];
    preview.innerHTML = `<div class="preview-form-header mb-4"><span class="badge rounded-pill text-bg-light border mb-2"><i class="bi bi-calendar-event"></i> ${escapeHtml(agenda)}</span><h3 class="fw-bold text-dark">${escapeHtml(title)}</h3>${description ? `<p class="text-muted">${escapeHtml(description)}</p>` : '<p class="text-muted small">Petunjuk formulir akan tampil di sini.</p>'}</div>`;
    if (!fields.length) {
      preview.insertAdjacentHTML('beforeend', '<div class="text-center text-muted py-4"><i class="bi bi-ui-checks-grid fs-2 d-block mb-2"></i><span>Belum ada pertanyaan. Tambahkan pertanyaan di Mode Edit Form.</span></div>');
      return;
    }
    const previewList = document.createElement('div');
    previewList.className = 'preview-question-list d-grid gap-3';
    fields.forEach((field, index) => {
      const type = field.querySelector('.field-type').value;
      const label = field.querySelector('.field-label').value.trim() || `Pertanyaan ${index + 1}`;
      const help = field.querySelector('.field-help').value.trim();
      const required = field.querySelector('.field-required').checked;
      const options = optionValues(field);
      let answer = '<input class="form-control" placeholder="Jawaban pengisi">';
      if (type === 'textarea') answer = '<textarea class="form-control" rows="2" placeholder="Coba ketik jawaban di preview"></textarea>';
      if (type === 'number') answer = '<input class="form-control" type="number" placeholder="0">';
      if (type === 'date') answer = '<input class="form-control" type="date">';
      if (type === 'image') answer = '<input class="form-control" type="file" accept="image/jpeg,image/png,image/webp">';
      if (type === 'select') answer = `<select class="form-select"><option value="">Pilih jawaban</option>${options.map(option => `<option>${escapeHtml(option)}</option>`).join('')}</select>`;
      if (type === 'radio' || type === 'checkbox') answer = options.length ? options.map(option => `<label class="d-flex align-items-center gap-2 mb-1 cursor-pointer"><input type="${type === 'radio' ? 'radio' : 'checkbox'}" name="preview-field-${index}"> <span>${escapeHtml(option)}</span></label>`).join('') : '<div class="text-muted small italic">Belum ada pilihan jawaban.</div>';
      previewList.insertAdjacentHTML('beforeend', `<div class="preview-question p-3 border rounded-3 bg-light-subtle"><label class="fw-bold mb-1">${escapeHtml(label)}${required ? ' <span class="text-danger">*</span>' : ''}</label>${help ? `<small class="d-block text-muted mb-2">${escapeHtml(help)}</small>` : ''}<div class="preview-answer mt-2">${answer}</div></div>`);
    });
    preview.append(previewList);
  };

  const updateNumbers = () => [...list.children].forEach((field, index) => { field.querySelector('.field-number').textContent = `Pertanyaan ${index + 1}`; });

  const add = (data = {}) => {
    const html = template.replaceAll('__INDEX__', next++);
    list.insertAdjacentHTML('beforeend', html);
    const field = list.lastElementChild;
    field.querySelector('.field-label').value = data.label ?? '';
    field.querySelector('.field-key').value = data.field_key ?? '';
    field.querySelector('.field-help').value = data.help_text ?? '';
    field.querySelector('.field-required').checked = !!data.is_required;
    field.querySelector('.field-type').value = data.type ?? 'text';
    const initialOptions = Array.isArray(data.options) ? data.options : String(data.options ?? '').split(/\r\n|\r|\n/).map(value => value.trim()).filter(Boolean);
    field.querySelector('.remove-field').addEventListener('click', () => { field.remove(); updateNumbers(); updatePreview(); });
    field.querySelector('.add-option').addEventListener('click', () => { addOption(field); syncOptions(field); updatePreview(); });
    field.querySelector('.field-type').addEventListener('change', () => { setType(field); updatePreview(); });
    field.querySelectorAll('input, textarea, select').forEach(input => input.addEventListener('input', updatePreview));
    field.querySelector('.field-required').addEventListener('change', updatePreview);
    initialOptions.forEach(option => addOption(field, option));
    setType(field);
    updateNumbers();
    updatePreview();
  };

  document.getElementById('addField').addEventListener('click', () => add());
  [titleInput, descriptionInput, agendaInput].forEach(input => input.addEventListener('input', updatePreview));
  agendaInput.addEventListener('change', updatePreview);
  form.addEventListener('submit', () => [...list.children].forEach(syncOptions));

  @foreach($fields as $field) add(@json($field)); @endforeach
  updatePreview();

  // Otomatis aktifkan mode preview jika parameter ?mode=preview terdeteksi
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('mode') === 'preview') {
    switchMode('preview');
  }
})();
</script>
@endpush
