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

  @if(auth()->user()->isReadOnlyAdmin())
    <div class="px-3 py-2 mx-3 mb-2 rounded-3 bg-warning-subtle text-warning-emphasis small fw-bold d-flex align-items-center gap-2">
      <i class="bi bi-shield-lock-fill"></i>
      <span>Mode Read-Only (Lihat Saja)</span>
    </div>
  @endif

  <nav class="admin-sidebar-nav">
    {{-- MENU UTAMA --}}
    <div class="sidebar-section-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
    </a>

    {{-- EVENT & PENDAFTARAN --}}
    <div class="sidebar-section-label sidebar-section-spaced">Event &amp; Pendaftaran</div>
    <a href="{{ route('admin.events.index') }}" class="sidebar-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
      <i class="bi bi-calendar-event"></i><span>Daftar Event</span>
    </a>
    <a href="{{ route('admin.event-forms.index') }}" class="sidebar-link {{ request()->routeIs('admin.event-forms.*') ? 'active' : '' }}">
      <i class="bi bi-ui-checks-grid"></i><span>Formulir Event</span>
    </a>
    <a href="{{ route('admin.event-submissions.index', ['applicant_type' => null]) }}" class="sidebar-link {{ request()->routeIs('admin.event-submissions.*') && !request('applicant_type') ? 'active' : '' }}">
      <i class="bi bi-clipboard-check"></i><span>Pengajuan Peserta</span>
    </a>
    <a href="{{ route('agenda.index') }}" class="sidebar-link {{ request()->routeIs('agenda.*', 'admin.agenda.*') ? 'active' : '' }}">
      <i class="bi bi-calendar3"></i><span>Kalender Agenda</span>
    </a>

    {{-- DATA EKOSISTEM --}}
    <div class="sidebar-section-label sidebar-section-spaced">Data Ekosistem</div>
    <a href="{{ route('admin.umkm.index') }}" class="sidebar-link {{ request()->routeIs('admin.umkm.*', 'umkm.*') ? 'active' : '' }}">
      <i class="bi bi-shop"></i><span>Data UMKM</span>
    </a>
    <a href="{{ route('admin.umkm-form-fields.index') }}" class="sidebar-link {{ request()->routeIs('admin.umkm-form-fields.*') ? 'active' : '' }}">
      <i class="bi bi-ui-checks"></i><span>Form Data UMKM</span>
    </a>
    <a href="{{ route('admin.communities.master.index') }}" class="sidebar-link {{ request()->routeIs('admin.communities.master.*') ? 'active' : '' }}">
      <i class="bi bi-people-fill"></i><span>Daftar Komunitas</span>
    </a>
    <a href="{{ route('admin.communities.index') }}" class="sidebar-link {{ request()->routeIs('admin.communities.index', 'admin.communities.show') ? 'active' : '' }}">
      <i class="bi bi-inboxes"></i><span>Pendaftar Komunitas</span>
    </a>
    <a href="{{ route('admin.cash-flows.index') }}" class="sidebar-link {{ request()->routeIs('admin.cash-flows.*') ? 'active' : '' }}">
      <i class="bi bi-wallet2"></i><span>Uang Kas</span>
    </a>

    {{-- KONTEN & PENGATURAN --}}
    <div class="sidebar-section-label sidebar-section-spaced">Konten &amp; Pengaturan</div>
    @if(auth()->user()->canEdit())
      <a href="{{ route('admin.visi-misi.edit') }}" class="sidebar-link {{ request()->routeIs('admin.visi-misi.*') ? 'active' : '' }}">
        <i class="bi bi-bullseye"></i><span>Visi &amp; Misi</span>
      </a>
    @endif
    <a href="{{ route('admin.landing.index') }}" class="sidebar-link {{ request()->routeIs('admin.landing.*') ? 'active' : '' }}">
      <i class="bi bi-window-stack"></i><span>Konten Landing</span>
    </a>
    <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
      <i class="bi bi-newspaper"></i><span>Artikel &amp; Berita</span>
    </a>
    <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
      <i class="bi bi-people"></i><span>Pengguna</span>
    </a>

    {{-- PORTAL PUBLIK --}}
    <div class="sidebar-section-label sidebar-section-spaced">Portal Publik</div>
    <a href="{{ route('home') }}" class="sidebar-link" target="_blank" rel="noopener">
      <i class="bi bi-globe2"></i><span>Lihat Landing Page</span>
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
