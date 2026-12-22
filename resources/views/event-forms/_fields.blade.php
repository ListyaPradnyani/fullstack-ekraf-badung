<div class="event-form-section"><div class="event-form-section-title"><span>{{ $sectionNumber ?? '02' }}</span><div><h2>Informasi kegiatan</h2><p>Lengkapi jawaban berikut dengan informasi terbaru.</p></div></div>
  @foreach($eventForm->fields as $field)
    @php($fieldId = 'public-field-'.$field->id)
    @php($fieldDisabled = !empty($disabled) ? 'disabled' : '')
    <div class="event-public-field"><label class="form-label {{ $field->is_required && empty($disabled) ? 'req' : '' }}" for="{{ $fieldId }}">{{ $field->label }}</label>@if($field->help_text)<div class="form-text mb-2">{{ $field->help_text }}</div>@endif
      @if($field->type === 'textarea')<textarea id="{{ $fieldId }}" name="answers[{{ $field->field_key }}]" rows="3" class="form-control" {{ $field->is_required ? 'required' : '' }} {{ $fieldDisabled }}>{{ old('answers.'.$field->field_key) }}</textarea>
      @elseif($field->type === 'select')<select id="{{ $fieldId }}" name="answers[{{ $field->field_key }}]" class="form-select" {{ $field->is_required ? 'required' : '' }} {{ $fieldDisabled }}><option value="">Pilih jawaban</option>@foreach($field->optionList() as $option)<option value="{{ $option }}" @selected(old('answers.'.$field->field_key) === $option)>{{ $option }}</option>@endforeach</select>
      @elseif($field->type === 'radio')<div class="event-choice-list">@foreach($field->optionList() as $option)<label class="event-choice"><input type="radio" name="answers[{{ $field->field_key }}]" value="{{ $option }}" @checked(old('answers.'.$field->field_key) === $option) {{ $field->is_required && empty($disabled) ? 'required' : '' }} {{ $fieldDisabled }}><span>{{ $option }}</span></label>@endforeach</div>
      @elseif($field->type === 'checkbox')<div class="event-choice-list">@foreach($field->optionList() as $option)<label class="event-choice"><input type="checkbox" name="answers[{{ $field->field_key }}][]" value="{{ $option }}" @checked(in_array($option, old('answers.'.$field->field_key, []))) {{ $fieldDisabled }}><span>{{ $option }}</span></label>@endforeach</div>
      @elseif($field->type === 'image')<input id="{{ $fieldId }}" type="file" name="answers[{{ $field->field_key }}]" accept="image/jpeg,image/png,image/webp" class="form-control" {{ $field->is_required ? 'required' : '' }} {{ $fieldDisabled }}><div class="form-text">Format JPG, PNG, atau WebP (maks. 2 MB).</div>
      @else<input id="{{ $fieldId }}" type="{{ $field->type === 'number' ? 'number' : $field->type }}" name="answers[{{ $field->field_key }}]" value="{{ old('answers.'.$field->field_key) }}" class="form-control" {{ $field->is_required ? 'required' : '' }} {{ $fieldDisabled }}>@endif
    </div>
  @endforeach
</div>
