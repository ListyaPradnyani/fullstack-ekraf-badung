<!-- =========================================================================
     NAVBAR UTAMA LANDING PAGE
     ========================================================================= -->
<header class="navbar">
  <div class="nav-inner">
    <a href="#home" class="brand" aria-label="EKRAF BADUNG — Beranda">
      <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo EKRAF BADUNG">
    </a>

    <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu"><span></span></button>

    <nav id="nav-menu" class="nav-menu" aria-label="Navigasi utama">
      <div class="nav-item" data-menu="home">
        <button class="nav-btn" aria-expanded="false">Beranda <span class="chev" aria-hidden="true"></span></button>
        <div class="dropdown">
          <a href="#apa-itu-ekraf">Tentang Ekonomi Kreatif</a>
        </div>
      </div>

      <div class="nav-item" data-menu="subsektor"><a class="nav-link" href="#subsektor">Subsektor Ekonomi Kreatif</a></div>

      <div class="nav-item" data-menu="about">
        <button class="nav-btn" aria-expanded="false">Profil Komite <span class="chev" aria-hidden="true"></span></button>
        <div class="dropdown">
          <a href="#about">Tentang Komite</a>
          <a href="#visi-misi">Visi &amp; Misi</a>
          <a href="#struktur">Struktur Organisasi</a>
        </div>
      </div>
      
      <div class="nav-item" data-menu="komunitas"><a class="nav-link" href="#komunitas">Jejaring Komunitas</a></div>

      <div class="nav-item" data-menu="program">
        <button class="nav-btn" aria-expanded="false">Program &amp; Kegiatan <span class="chev" aria-hidden="true"></span></button>
        <div class="dropdown">
          <a href="#program">Program Kerja</a>
          <a href="#event">Agenda Kegiatan</a>
        </div>
      </div>

      <!-- <div class="nav-item" data-menu="calendar">
        @auth
          @if(auth()->user()->canManageAgenda())
            <a class="nav-link" href="{{ route('agenda.index') }}">Kalender Agenda</a>
          @else
            <a class="nav-link" href="#calendar">Kalender Agenda</a>
          @endif
        @else
          <a class="nav-link" href="#calendar">Kalender Agenda</a>
        @endauth
      </div> -->

      <div class="nav-item" data-menu="artikel">
        <a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">Artikel</a>
      </div>

      <div class="nav-cta">
        @auth
          <a class="btn btn-forest nav-login" href="{{ route('dashboard') }}">
            <i class="bi bi-person-circle" aria-hidden="true"></i>&nbsp;{{ auth()->user()->isAdmin() ? 'Panel Administrator' : (auth()->user()->canManageAgenda() ? 'Kalender Internal' : 'Akun Saya') }}
          </a>
        @else
          <a class="btn btn-forest nav-login" href="{{ route('login') }}">
            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>&nbsp;Masuk
          </a>
        @endauth
      </div>
    </nav>
  </div>
</header>
