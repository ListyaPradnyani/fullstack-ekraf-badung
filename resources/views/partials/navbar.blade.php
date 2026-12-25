<!-- =========================================================================
     NAVBAR UTAMA PORTAL EKRAF BADUNG
     ========================================================================= -->
<header class="navbar">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="brand" aria-label="EKRAF BADUNG — Beranda">
      <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo EKRAF BADUNG">
    </a>

    <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu"><span></span></button>

    <nav id="nav-menu" class="nav-menu" aria-label="Navigasi utama">
      <div class="nav-item" data-menu="home">
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
      </div>

      <div class="nav-item" data-menu="about">
        <button class="nav-btn {{ request()->routeIs('profil.index') ? 'active' : '' }}" aria-expanded="false">Profil <span class="chev" aria-hidden="true"></span></button>
        <div class="dropdown">
          <a href="{{ route('profil.index') }}#visi-misi">Visi &amp; Misi</a>
          <a href="{{ route('profil.index') }}#struktur">Struktur Organisasi</a>
        </div>
      </div>

      <div class="nav-item" data-menu="program">
        <button class="nav-btn {{ request()->routeIs('program.*') ? 'active' : '' }}" aria-expanded="false">Program Kerja <span class="chev" aria-hidden="true"></span></button>
        <div class="dropdown dropdown-program">
          <div class="dropdown-group">
            <a class="dropdown-group-title" href="{{ route('program.go-ekraf') }}">
              <span class="dropdown-group-label">Program Goe Ekraf</span>
              <i class="bi bi-arrow-up-right dropdown-group-arrow" aria-hidden="true"></i>
            </a>
            <div class="dropdown-subitems" aria-label="Submenu Program Goe Ekraf">
              <a class="go-subitem go-subitem--bisnis" href="{{ route('program.go-ekraf') }}#go-bisnis"><span class="go-subitem-dot" aria-hidden="true"></span><span class="go-subitem-text">Go Bisnis</span></a>
              <a class="go-subitem go-subitem--digital" href="{{ route('program.go-ekraf') }}#go-digital"><span class="go-subitem-dot" aria-hidden="true"></span><span class="go-subitem-text">Go Digital</span></a>
              <a class="go-subitem go-subitem--online" href="{{ route('program.go-ekraf') }}#go-online"><span class="go-subitem-dot" aria-hidden="true"></span><span class="go-subitem-text">Go Online</span></a>
              <a class="go-subitem go-subitem--global" href="{{ route('program.go-ekraf') }}#go-global"><span class="go-subitem-dot" aria-hidden="true"></span><span class="go-subitem-text">Go Global</span></a>
            </div>
          </div>
          <a class="dropdown-group-title dropdown-group-title--single" href="{{ route('program.nak-badung-creative-talks') }}">
            <span class="dropdown-group-label">Nak Badung Creative Talks</span>
            <i class="bi bi-arrow-up-right dropdown-group-arrow" aria-hidden="true"></i>
          </a>
        </div>
      </div>

      <div class="nav-item" data-menu="ekosistem">
        <button class="nav-btn {{ request()->routeIs('ekosistem.*') ? 'active' : '' }}" aria-expanded="false">Ekosistem <span class="chev" aria-hidden="true"></span></button>
        <div class="dropdown">
          <a href="{{ route('ekosistem.pelaku') }}">Pelaku Ekraf</a>
          <a href="{{ route('ekosistem.komunitas') }}">Komunitas Ekraf</a>
        </div>
      </div>

      <div class="nav-item" data-menu="artikel">
        <a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">Artikel</a>
      </div>

      <div class="nav-cta d-flex align-items-center gap-2">
        <a class="btn btn-forest nav-login" href="{{ route('login') }}"
           title="{{ auth()->check() ? 'Akun aktif dan ganti akun' : 'Masuk Akun' }}"
           aria-label="{{ auth()->check() ? 'Akun aktif dan ganti akun' : 'Masuk Akun' }}">
          <i class="bi bi-person-circle fs-5" aria-hidden="true"></i>
          <span class="nav-login-label">{{ auth()->check() ? (auth()->user()->isAdmin() ? "Admin" : "Akun") : "Masuk" }}</span>
        </a>
        @auth
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link" type="submit" title="Keluar untuk berganti akun">Keluar</button>
          </form>
        @endauth
      </div>
    </nav>
  </div>
</header>

<script>
  (function () {
    if (window.__ekrafNavBound) return;
    window.__ekrafNavBound = true;

    const header = document.querySelector('.navbar');
    if (!header) return;

    const toggle = header.querySelector('.nav-toggle');
    const menu = header.querySelector('#nav-menu');

    function setMenu(open) {
      if (!menu || !toggle) return;
      menu.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function closeDropdowns() {
      header.querySelectorAll('.dropdown.open').forEach(function (d) {
        d.classList.remove('open');
        if (d.previousElementSibling) {
          d.previousElementSibling.setAttribute('aria-expanded', 'false');
        }
      });
    }

    if (toggle) {
      toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        const isOpen = menu && menu.classList.contains('open');
        setMenu(!isOpen);
      });
    }

    header.querySelectorAll('.nav-btn').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        const dd = btn.nextElementSibling;
        if (!dd) return;
        const willOpen = !dd.classList.contains('open');
        closeDropdowns();
        dd.classList.toggle('open', willOpen);
        btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      });
    });

    header.querySelectorAll('#nav-menu a').forEach(function (a) {
      a.addEventListener('click', function () {
        setMenu(false);
        closeDropdowns();
      });
    });

    document.addEventListener('click', closeDropdowns);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        setMenu(false);
        closeDropdowns();
      }
    });
  })();
</script>
