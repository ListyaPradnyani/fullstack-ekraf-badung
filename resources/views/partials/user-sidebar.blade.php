{{-- Sidebar dashboard untuk pelaku usaha dan pengguna internal non-admin --}}
<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

<aside class="admin-sidebar user-sidebar" id="adminSidebar" aria-label="Navigasi Dashboard">
  <div class="admin-sidebar-brand">
    <a href="{{ route('dashboard') }}" class="admin-brand-link">
      <span class="admin-brand-mark">
        <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo Ekraf Badung">
      </span>
      <span>
        <span class="brand-name">Ekraf Badung</span>
        <span class="brand-sub">Panel {{ auth()->user()->roleLabel() }}</span>
      </span>
    </a>
    <button type="button" class="btn-close d-lg-none" id="adminSidebarClose" aria-label="Tutup menu"></button>
  </div>

  <nav class="admin-sidebar-nav">
    <div class="sidebar-section-label">Workspace</div>
    @if(auth()->user()->canManageAgenda())
      <a href="{{ route('agenda.index') }}" class="sidebar-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
        <i class="bi bi-calendar3"></i><span>Kalender Agenda</span>
      </a>
    @endif
    <a href="{{ route('umkm.index') }}" class="sidebar-link {{ request()->routeIs('umkm.index', 'umkm.show', 'umkm.edit') ? 'active' : '' }}">
      <i class="bi bi-shop"></i><span>UMKM Saya</span>
    </a>
    <a href="{{ route('umkm.create') }}" class="sidebar-link {{ request()->routeIs('umkm.create') ? 'active' : '' }}">
      <i class="bi bi-plus-circle"></i><span>Daftarkan UMKM</span>
    </a>
    <a href="{{ route('home') }}#event" class="sidebar-link">
      <i class="bi bi-calendar-event"></i><span>Agenda & Event</span>
    </a>

    <div class="sidebar-section-label sidebar-section-spaced">Portal Publik</div>
    <a href="{{ route('home') }}" class="sidebar-link">
      <i class="bi bi-globe2"></i><span>Landing Page</span>
      <i class="bi bi-box-arrow-up-right ms-auto small"></i>
    </a>
  </nav>

  <div class="admin-sidebar-footer">
    <div class="dropdown dropup w-100">
      <a href="#" class="sidebar-user-box text-decoration-none dropdown-toggle d-flex align-items-center gap-2 p-1 rounded" data-bs-toggle="dropdown" aria-expanded="false" style="color: inherit;">
        @if(auth()->user()->avatarUrl())
          <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="rounded-circle object-fit-cover border" width="36" height="36">
        @else
          <div class="sidebar-user-avatar d-flex align-items-center justify-content-center bg-light text-success fw-bold rounded-circle" style="width: 36px; height: 36px; font-size: 0.85rem;">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
          </div>
        @endif
        <div class="min-w-0 flex-grow-1 text-start">
          <div class="sidebar-user-name text-truncate fw-semibold" style="font-size: 0.88rem;">{{ auth()->user()->name }}</div>
          <div class="sidebar-user-role text-muted" style="font-size: 0.75rem;">{{ auth()->user()->roleLabel() }}</div>
        </div>
      </a>
      <ul class="dropdown-menu shadow w-100 mb-1">
        <li>
          <a class="dropdown-item py-2 small" href="{{ route('profile.edit') }}">
            <i class="bi bi-gear me-2 text-success"></i> Edit Profil &amp; Password
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item py-2 small text-danger">
              <i class="bi bi-box-arrow-right me-2"></i> Keluar
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</aside>
