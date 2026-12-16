<nav class="navbar navbar-expand-lg app-nav">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}" aria-label="Beranda Ekraf Badung">
      <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo Ekraf Badung">
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
      <i class="bi bi-list text-white fs-2"></i>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        @auth
          @if(auth()->user()->canManageAgenda())
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}" href="{{ route('agenda.index') }}">
                <i class="bi bi-calendar3 me-1"></i> Kalender Agenda
              </a>
            </li>
          @endif
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('umkm.index', 'umkm.show', 'umkm.edit') ? 'active' : '' }}" href="{{ route('umkm.index') }}">
              UMKM Saya
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('umkm.create') ? 'active' : '' }}" href="{{ route('umkm.create') }}">
              Daftarkan UMKM
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">
              <i class="bi bi-globe2 me-1"></i> Website Utama
            </a>
          </li>
        @endauth
      </ul>
      <div class="d-flex align-items-center gap-2 text-white">
        @auth
          <div class="dropdown">
            <a class="d-flex align-items-center gap-2 text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              @if(auth()->user()->avatarUrl())
                <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="rounded-circle object-fit-cover border border-white" width="32" height="32">
              @else
                <div class="rounded-circle bg-success text-white fw-bold d-flex align-items-center justify-content-center border border-white" style="width: 32px; height: 32px; font-size: 0.8rem;">
                  {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
              @endif
              <div class="d-none d-sm-block text-start lh-sm">
                <span class="d-block fw-semibold small">{{ auth()->user()->name }}</span>
                <span class="badge text-bg-warning" style="font-size: 0.65rem;">{{ auth()->user()->roleLabel() }}</span>
              </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              <li>
                <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                  <i class="bi bi-gear me-2 text-success"></i> Edit Profil &amp; Password
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item py-2 text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                  </button>
                </form>
              </li>
            </ul>
          </div>
        @else
          <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Masuk</a>
          <a class="btn btn-sm btn-sun" href="{{ route('register') }}">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
