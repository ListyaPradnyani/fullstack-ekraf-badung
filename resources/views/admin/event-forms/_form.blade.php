@php($fieldTypes = \App\Models\FormField::TYPES)
<form method="POST" action="{{ $action }}" id="eventFormBuilder" novalidate>
  @csrf @if($method !== 'POST') @method($method) @endif
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card"><div class="card-body">
        <label class="form-label req" for="title">Judul formulir</label>
        <input id="title" name="title" value="{{ old('title', $form->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <label class="form-label mt-3" for="description">Petunjuk formulir</label>
        <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $form->description) }}</textarea>
        <label class="form-label req mt-3" for="agenda_id">Event</label>
        <select id="agenda_id" name="agenda_id" class="form-select @error('agenda_id') is-invalid @enderror" required>
          <option value="">Pilih event kegiatan</option>
          @foreach($agendas as $a)<option value="{{ $a->id }}" @selected((string) old('agenda_id', $form->agenda_id ?: ($agenda?->id)) === (string) $a->id)>{{ $a->nama }} — {{ $a->tanggal->translatedFormat('d M Y') }}</option>@endforeach
        </select>
        @error('agenda_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="card"><div class="card-body">
        <label class="form-label req" for="status">Status</label>
        <select id="status" name="status" class="form-select" required>
          @foreach(\App\Models\EventForm::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $form->status) === $key)>{{ $label }}</option>@endforeach
        </select>
        <div class="form-text mt-2">Form published dapat diisi UMKM. Draft tidak terlihat publik.</div>
      </div></div>
    </div>
  </div>

  <div class="card mt-3"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h2 class="h4 mb-1">Pertanyaan Formulir</h2><p class="small text-muted mb-0">Susun field sesuai kebutuhan event.</p></div><button type="button" class="btn btn-sm btn-outline-primary" id="addField"><i class="bi bi-plus-lg"></i> Tambah Field</button></div>
    <div id="fieldList"></div>
    <div id="fieldTemplate" hidden>
      <div class="event-field border rounded-3 p-3 mb-3" data-field-index="__INDEX__">
        <div class="d-flex justify-content-between align-items-center mb-3"><b class="field-number">Field</b><button type="button" class="btn btn-sm btn-outline-danger remove-field"><i class="bi bi-trash"></i></button></div>
        <input type="hidden" name="fields[__INDEX__][id]" value="">
        <div class="row g-2">
          <div class="col-md-5"><label class="form-label req">Label pertanyaan</label><input name="fields[__INDEX__][label]" class="form-control" required></div>
          <div class="col-md-3"><label class="form-label req">Key</label><input name="fields[__INDEX__][field_key]" class="form-control" placeholder="contoh: omzet" required></div>
          <div class="col-md-4"><label class="form-label req">Tipe</label><select name="fields[__INDEX__][type]" class="form-select field-type" required>@foreach($fieldTypes as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></div>
          <div class="col-md-6"><label class="form-label">Pilihan <small class="text-muted">(satu per baris)</small></label><textarea name="fields[__INDEX__][options]" class="form-control field-options" rows="2"></textarea></div>
          <div class="col-md-4"><label class="form-label">Petunjuk</label><input name="fields[__INDEX__][help_text]" class="form-control"></div>
          <div class="col-md-2 d-flex align-items-end"><label class="form-check mb-2"><input type="hidden" name="fields[__INDEX__][is_required]" value="0"><input type="checkbox" name="fields[__INDEX__][is_required]" value="1" class="form-check-input"> Wajib diisi</label></div>
        </div>
      </div>
    </div>
  </div></div>
  <div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ route('admin.event-forms.index') }}" class="btn btn-outline-secondary">Batal</a><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Formulir</button></div>
</form>
@push('scripts')
<script>
(() => {
  const list = document.getElementById('fieldList'), template = document.getElementById('fieldTemplate').innerHTML;
  let next = 0;
  const update = () => { [...list.children].forEach((el, i) => { el.querySelector('.field-number').textContent = `Field ${i + 1}`; el.querySelector('.field-type').dispatchEvent(new Event('change')); }); };
  const add = (data = {}) => { const html = template.replaceAll('__INDEX__', next++); list.insertAdjacentHTML('beforeend', html); const el = list.lastElementChild; Object.entries(data).forEach(([key, value]) => { const input = el.querySelector(`[name$="[${key}]"]`); if (!input) return; if (input.type === 'checkbox') input.checked = !!value; else input.value = value ?? ''; }); el.querySelector('.remove-field').onclick = () => { el.remove(); update(); }; el.querySelector('.field-type').onchange = e => { el.querySelector('.field-options').disabled = !['select','radio','checkbox'].includes(e.target.value); }; update(); };
  @foreach($fields as $field) add(@json($field)); @endforeach
  document.getElementById('addField').onclick = () => add();
})();
</script>
@endpush