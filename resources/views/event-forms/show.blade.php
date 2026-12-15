@extends('layouts.app')
@section('title', $eventForm->title)
@section('content')
<div class="container py-4"><div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body p-4"><span class="badge bg-success-subtle text-success-emphasis mb-2">{{ $eventForm->agenda->nama }}</span><h1>{{ $eventForm->title }}</h1><p class="text-muted">{{ $eventForm->description }}</p>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('event-forms.store', $eventForm) }}">@csrf
<div class="mb-3"><label class="form-label req">Daftarkan sebagai UMKM</label><select name="umkm_id" class="form-select" required><option value="">Pilih UMKM</option>@foreach($umkms as $umkm)<option value="{{ $umkm->id }}" @selected(old('umkm_id') == $umkm->id)>{{ $umkm->nama_brand }} — {{ $umkm->nama_pelaku }}</option>@endforeach</select></div>
@foreach($eventForm->fields as $field)<div class="mb-3"><label class="form-label {{ $field->is_required ? 'req' : '' }}">{{ $field->label }}</label>@if($field->help_text)<div class="form-text mb-1">{{ $field->help_text }}</div>@endif
@if($field->type === 'textarea')<textarea name="answers[{{ $field->field_key }}]" rows="3" class="form-control">{{ old('answers.'.$field->field_key) }}</textarea>
@elseif($field->type === 'select')<select name="answers[{{ $field->field_key }}]" class="form-select"><option value="">Pilih jawaban</option>@foreach($field->optionList() as $option)<option value="{{ $option }}" @selected(old('answers.'.$field->field_key) === $option)>{{ $option }}</option>@endforeach</select>
@elseif($field->type === 'radio')<div>@foreach($field->optionList() as $option)<label class="form-check"><input type="radio" name="answers[{{ $field->field_key }}]" value="{{ $option }}" class="form-check-input" @checked(old('answers.'.$field->field_key) === $option)> {{ $option }}</label>@endforeach</div>
@elseif($field->type === 'checkbox')<div>@foreach($field->optionList() as $option)<label class="form-check"><input type="checkbox" name="answers[{{ $field->field_key }}][]" value="{{ $option }}" class="form-check-input" @checked(in_array($option, old('answers.'.$field->field_key, [])))> {{ $option }}</label>@endforeach</div>
@else<input type="{{ $field->type === 'number' ? 'number' : $field->type }}" name="answers[{{ $field->field_key }}]" value="{{ old('answers.'.$field->field_key) }}" class="form-control">@endif</div>@endforeach
<button class="btn btn-primary"><i class="bi bi-send"></i> Kirim Jawaban</button></form></div></div></div></div></div>
@endsection