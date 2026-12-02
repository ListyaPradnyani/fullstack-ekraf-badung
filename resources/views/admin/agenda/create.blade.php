@extends('layouts.app')
@section('title', 'Tambah Meeting / Agenda')
@section('inline-errors', '1')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1>Tambah Meeting / Agenda</h1>
      <p class="text-muted mb-0">Jadwalkan rapat koordinasi, kurasi, atau agenda internal baru.</p>
    </div>
    <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div>
@endsection
@section('content')
<div class="container" style="max-width: 920px">
  <div class="card"><div class="card-body p-4">
    @include('admin.agenda._form', ['action' => route('agenda.store'), 'method' => 'POST'])
  </div></div>
</div>
@endsection
