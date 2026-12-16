{{-- Sidebar kiri khusus dashboard admin --}}
<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

<aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi Admin">
  <div class="admin-sidebar-brand">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand-link">
      <span class="admin-brand-mark">
        <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo Ekraf Badung">
      </span>
      <span>
        <span class="brand-name">Ekraf Badung</span>
        <span class="brand-sub">Panel Administrator</span>
      </span>
    </a>
    <button type="button" class="btn-close d-lg-none" id="adminSidebarClose" aria-label="Tutup menu"></button>
  </div>

  <nav class="admin-sidebar-nav">
    <div class="sidebar-section-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('admin.umkm.index') }}" class="sidebar-link {{ request()->routeIs('admin.umkm.*', 'umkm.*') ? 'active' : '' }}">
      <i class="bi bi-shop"></i><span>Data UMKM</span>
    </a>
    <a href="{{ route('admin.events.index') }}" class="sidebar-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
      <i class="bi bi-calendar-event"></i><span>Daftar Event</span>
    </a>
    <a href="{{ route('admin.event-forms.index') }}" class="sidebar-link {{ request()->routeIs('admin.event-forms.*') ? 'active' : '' }}">
      <i class="bi bi-ui-checks-grid"></i><span>Formulir Event</span>
    </a>
    <a href="{{ route('admin.event-submissions.index') }}" class="sidebar-link {{ request()->routeIs('admin.event-submissions.*') ? 'active' : '' }}">
      <i class="bi bi-clipboard-check"></i><span>Pengajuan Peserta</span>
    </a>
    <a href="{{ route('agenda.index') }}" class="sidebar-link {{ request()->routeIs('agenda.*', 'admin.agenda.*') ? 'active' : '' }}">
      <i class="bi bi-calendar3"></i><span>Kalender Agenda</span>
    </a>
    <a href="{{ route('admin.landing.index') }}" class="sidebar-link {{ request()->routeIs('admin.landing.*') ? 'active' : '' }}">
      <i class="bi bi-window-stack"></i><span>Konten Landing</span>
    </a>
    <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
      <i class="bi bi-people"></i><span>Pengguna</span>
    </a>
    <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
      <i class="bi bi-newspaper"></i><span>Artikel &amp; Berita</span>
    </a>

    <div class="sidebar-section-label sidebar-section-spaced">Portal Publik</div>
    <a href="{{ route('home') }}" class="sidebar-link" target="_blank" rel="noopener">
      <i class="bi bi-globe2"></i><span>Lihat Landing Page</span>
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
