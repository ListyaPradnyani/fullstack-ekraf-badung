@extends('layouts.app')
@section('title', 'Formulir Event')
@section('head')
<div class="page-head">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h1>Formulir Event</h1><p class="text-muted mb-0">Buat formulir pendaftaran yang berbeda untuk setiap event.</p></div>
    <a href="{{ route('admin.event-forms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Formulir</a>
  </div>
</div>
@endsection
@section('content')
<div class="container">
  <div class="table-wrap"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>Formulir</th><th>Event</th><th>Status</th><th>Jawaban</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($forms as $form)
      <tr>
        <td><a href="{{ route('admin.event-forms.show', $form) }}" class="fw-bold text-decoration-none">{{ $form->title }}</a><div class="small text-muted">{{ $form->fields()->count() }} field</div></td>
        <td><div class="fw-semibold">{{ $form->agenda->nama }}</div><div class="small text-muted">{{ $form->agenda->tanggal->translatedFormat('d M Y') }}</div></td>
        <td><span class="st st-{{ $form->status }}">{{ $form->statusLabel() }}</span></td>
        <td>{{ $form->submissions_count }}</td>
        <td class="text-end text-nowrap">
          <a href="{{ route('admin.event-forms.show', $form) }}" class="btn btn-xs btn-outline-secondary"><i class="bi bi-eye"></i></a>
          <a href="{{ route('admin.event-forms.edit', $form) }}" class="btn btn-xs btn-outline-primary"><i class="bi bi-pencil"></i></a>
          <form method="POST" action="{{ route('admin.event-forms.destroy', $form) }}" class="d-inline" onsubmit="return confirm('Hapus formulir ini beserta jawabannya?')">@csrf @method('DELETE')<button class="btn btn-xs btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted py-5">Belum ada formulir event.</td></tr>
    @endforelse
    </tbody>
  </table></div></div>
  <div class="mt-3">{{ $forms->links('pagination::bootstrap-5') }}</div>
</div>
@endsection