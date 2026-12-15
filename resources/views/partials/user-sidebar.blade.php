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
    <a href="{{ route('home') }}" class="sidebar-landing-btn">
      <i class="bi bi-globe2"></i><span>Landing Page</span>
      <i class="bi bi-box-arrow-up-right ms-auto small"></i>
    </a>
  </nav>

  <div class="admin-sidebar-footer">
    <div class="sidebar-user-box">
      <div class="sidebar-user-avatar"><i class="bi bi-person-badge"></i></div>
      <div class="min-w-0 flex-grow-1">
        <div class="sidebar-user-name text-truncate">{{ auth()->user()->name }}</div>
        <div class="sidebar-user-role">{{ auth()->user()->roleLabel() }}</div>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="mt-2">
      @csrf
      <button class="btn btn-sm btn-outline-secondary w-100">
        <i class="bi bi-box-arrow-right me-1"></i> Keluar
      </button>
    </form>
  </div>
</aside>
