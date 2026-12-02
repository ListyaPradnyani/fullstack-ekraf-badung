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
          <span class="small">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            <span class="badge text-bg-warning">{{ auth()->user()->roleLabel() }}</span>
          </span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light">Keluar</button>
          </form>
        @else
          <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Masuk</a>
          <a class="btn btn-sm btn-sun" href="{{ route('register') }}">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
