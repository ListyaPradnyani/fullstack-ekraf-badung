@extends('layouts.app')
@section('title', 'Jawaban Terkirim')
@section('body-class', 'event-form-body')
@section('main-class', 'event-form-main pb-5')
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/event-form.css') }}">
@endpush
@section('content')<div class="container py-5"><div class="card mx-auto text-center" style="max-width:620px"><div class="card-body p-5"><i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i><h1 class="h3 mt-3">Jawaban berhasil dikirim</h1><p class="text-muted">Jawaban {{ $submission->umkm->nama_brand }} untuk formulir {{ $submission->form->title }} sudah tersimpan.</p><a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Website</a></div></div></div>@endsection