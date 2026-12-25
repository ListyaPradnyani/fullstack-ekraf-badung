@extends('layouts.public')

@section('title', 'Nak Badung Creative Talks — Ekraf Badung')
@section('meta_description', 'Nak Badung Creative Talks adalah ruang berbagi wawasan, diskusi, dan inspirasi bagi pelaku ekonomi kreatif di Kabupaten Badung.')

@section('content')
  <section class="nbct-hero band-forest">
    <div class="container">
      <div class="nbct-hero-inner reveal">
        <span class="eyebrow" style="color:#a7e3c8;">Program Kerja Ekraf Badung</span>
        <h1>Nak Badung Creative Talks</h1>
        <p class="lead text-white-50 nbct-hero-lead">
          Wadah ngobrol santai, berbagi wawasan, dan saling menginspirasi untuk pelaku ekonomi kreatif di Kabupaten Badung.
          Lewat obrolan yang ringan tapi bermakna, program ini menghadirkan ruang belajar, bertumbuh, dan berjejaring bersama.
        </p>
      </div>
    </div>
  </section>

  <section class="nbct-intro">
    <div class="container">
      <div class="nbct-intro-grid">
        <div class="nbct-intro-copy reveal reveal-left">
          <span class="eyebrow">Perkenalan Program</span>
          <h2>Ruang ngobrol kreatif untuk tumbuh bersama</h2>
          <p class="lead">
            Nak Badung Creative Talks dirancang sebagai ruang temu yang hangat bagi pelaku Ekraf, komunitas, dan praktisi kreatif.
            Di sini, ide bisa dipertukarkan, pengalaman bisa dibagikan, dan kolaborasi baru bisa dimulai.
          </p>
          <p class="nbct-intro-note">
            Fokusnya sederhana: menghadirkan diskusi yang relevan, inspiratif, dan mudah diikuti agar kreativitas lokal Badung terus berkembang.
          </p>
        </div>
        <div class="nbct-intro-aside reveal reveal-right" aria-hidden="true">
          <div class="nbct-aside-card">
            <div class="nbct-aside-icon"><i class="bi bi-chat-heart"></i></div>
            <h3>Belajar lewat obrolan yang bermakna</h3>
            <p>Dari cerita lapangan sampai tren industri, semuanya dikemas dekat dengan kebutuhan pelaku kreatif.</p>
            <div class="nbct-aside-tags">
              <span class="nbct-tag">Wawasan</span>
              <span class="nbct-tag">Diskusi</span>
              <span class="nbct-tag">Inspirasi</span>
              <span class="nbct-tag">Kreativitas</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="band-sage nbct-programs">
    <div class="container">
      <div class="section-head section-head--row reveal">
        <div>
          <span class="eyebrow">Program Kerja</span>
          <h2>Kegiatan di Creative Talks</h2>
        </div>
        <p class="lead">Rangkaian aktivitas ringan namun berdampak untuk memperluas wawasan, keterampilan, dan jejaring pelaku Ekraf Badung.</p>
      </div>

      <div class="nbct-cards">
        <article class="nbct-card reveal" style="--d:0ms">
          <div class="nbct-card-icon tone-sun"><i class="bi bi-people-fill" aria-hidden="true"></i></div>
          <p class="nbct-card-label">Sesi Berbagi</p>
          <h3>Creative Sharing Session</h3>
          <p>Sesi berbagi pengalaman dan pengetahuan bersama praktisi industri kreatif.</p>
        </article>

        <article class="nbct-card reveal" style="--d:90ms">
          <div class="nbct-card-icon tone-leaf"><i class="bi bi-mic-fill" aria-hidden="true"></i></div>
          <p class="nbct-card-label">Diskusi Inspiratif</p>
          <h3>Talkshow Inspiratif</h3>
          <p>Diskusi bersama narasumber untuk membahas tren dan peluang industri kreatif.</p>
        </article>

        <article class="nbct-card reveal" style="--d:180ms">
          <div class="nbct-card-icon tone-sky"><i class="bi bi-lightbulb-fill" aria-hidden="true"></i></div>
          <p class="nbct-card-label">Belajar Praktik</p>
          <h3>Creative Workshop</h3>
          <p>Kegiatan praktik untuk meningkatkan keterampilan dan kreativitas peserta.</p>
        </article>

        <article class="nbct-card reveal" style="--d:270ms">
          <div class="nbct-card-icon tone-peach"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i></div>
          <p class="nbct-card-label">Jejaring Kolaborasi</p>
          <h3>Networking &amp; Collaboration</h3>
          <p>Ruang untuk memperluas relasi dan membangun kolaborasi antarpelaku ekonomi kreatif.</p>
        </article>
      </div>

      <p class="nbct-note reveal" style="--d:120ms">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <span>Jadwal dan detail kegiatan akan diperbarui secara berkala. Nantikan informasi selanjutnya.</span>
      </p>
    </div>
  </section>
@endsection
