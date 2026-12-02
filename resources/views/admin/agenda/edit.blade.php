@extends('layouts.app')
@section('title', 'Edit Meeting / Agenda')
@section('inline-errors', '1')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Edit Meeting / Agenda</h1>
      <p class="text-muted mb-0">Perbarui rincian jadwal meeting atau agenda internal.</p>
    </div>
    <a href="{{ route('agenda.show', $agenda) }}" class="btn btn-outline-secondary"><i class="bi bi-eye"></i> Lihat Detail</a>
  </div>
</div>
@endsection
@section('content')
<div class="container" style="max-width: 920px">
  <div class="card"><div class="card-body p-4">
    @include('admin.agenda._form', ['action' => route('agenda.update', $agenda), 'method' => 'PUT'])
  </div></div>
</div>
@endsection
