@extends('layouts.app')
@section('title', 'Edit Formulir Event')
@section('head')<div class="page-head"><div class="container d-flex justify-content-between align-items-center gap-2"><div><h1>Edit Formulir Event</h1><p class="text-muted mb-0">{{ $form->title }}</p></div><a href="{{ route('admin.event-forms.show', $form) }}" class="btn btn-outline-primary">Lihat Jawaban</a></div></div>@endsection
@section('content')<div class="container">@include('admin.event-forms._form', ['action' => route('admin.event-forms.update', $form), 'method' => 'PUT'])</div>@endsection