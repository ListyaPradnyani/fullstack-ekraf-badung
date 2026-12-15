@extends('layouts.app')
@section('title', 'Buat Formulir Event')
@section('head')<div class="page-head"><div class="container"><h1>Buat Formulir Event</h1><p class="text-muted mb-0">Buat formulir khusus untuk satu event.</p></div></div>@endsection
@section('content')<div class="container">@include('admin.event-forms._form', ['action' => route('admin.event-forms.store'), 'method' => 'POST'])</div>@endsection