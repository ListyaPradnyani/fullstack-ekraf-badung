@php
    $description = Str::limit(Str::squish(strip_tags($description ?? '')), 200)
        ?: 'Temukan program, agenda, komunitas, dan pelaku ekonomi kreatif Kabupaten Badung.';
    $image = preg_replace('~^http://~i', 'https://', $image ?? asset('assets/images/logo-ekraf-badung.jpg'));
@endphp
  <title>{{ $title }}</title>
  <meta name="description" content="{{ $description }}">
  <meta property="og:locale" content="id_ID">
  <meta property="og:site_name" content="Ekraf Badung">
  <meta property="og:type" content="{{ $type ?? 'website' }}">
  <meta property="og:title" content="{{ $title }}">
  <meta property="og:description" content="{{ $description }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ $image }}">
