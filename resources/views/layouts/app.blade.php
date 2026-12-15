<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Ekraf Badung') · Ekraf Badung</title>
  <meta name="theme-color" content="#0b4a38">
  <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT@9..144,400..700,100&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
</head>
@php($useAdminSidebar = auth()->check() && auth()->user()->isAdmin() && ! View::hasSection('no-nav'))
@php($useUserSidebar = auth()->check() && ! auth()->user()->isAdmin() && ! View::hasSection('no-nav'))
@php($useDashboardSidebar = $useAdminSidebar || $useUserSidebar)
<body class="{{ $useDashboardSidebar ? 'has-admin-sidebar has-dashboard-sidebar' : '' }} {{ trim($__env->yieldContent('body-class')) }}">
  @if($useDashboardSidebar)
    <div class="admin-shell {{ $useUserSidebar ? 'user-shell' : '' }}" id="adminShell">
      @if($useAdminSidebar)
        @include('partials.admin-sidebar')
      @else
        @include('partials.user-sidebar')
      @endif

      <div class="admin-main">
        {{-- Topbar ringkas bergaya landing page dengan tombol hamburger di desktop & mobile --}}
        <header class="admin-topbar">
          <div class="d-flex align-items-center gap-2 min-w-0">
            <button type="button" class="admin-hamburger-btn" id="adminSidebarToggle" aria-label="Buka atau tutup sidebar" aria-expanded="true" title="Tampilkan / Sembunyikan Sidebar">
              <i class="bi bi-list"></i>
            </button>
            <div class="admin-topbar-title text-truncate">@yield('title', $useAdminSidebar ? 'Dashboard Admin' : 'Dashboard')</div>
          </div>
          <div class="admin-topbar-actions">
            <form method="GET" action="{{ $useAdminSidebar ? route('admin.umkm.index') : route('umkm.index') }}" class="admin-search d-none d-md-flex" role="search">
              <button type="submit" class="btn btn-link p-0 border-0 text-reset d-inline-flex align-items-center" aria-label="Cari">
                <i class="bi bi-search"></i>
              </button>
              <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                class="border-0 bg-transparent p-0 w-100"
                style="outline: none; font-size: inherit; color: inherit;"
                placeholder="{{ $useAdminSidebar ? 'Cari UMKM di panel admin…' : 'Cari di dashboard…' }}"
                aria-label="{{ $useAdminSidebar ? 'Cari UMKM di panel admin' : 'Cari di dashboard' }}"
              >
            </form>
            <a href="{{ route('home') }}" class="admin-topbar-icon d-none d-sm-grid" aria-label="Buka landing page" title="Landing Page">
              <i class="bi bi-globe2"></i>
            </a>
            <div class="admin-topbar-user">
              <span class="admin-topbar-avatar"><i class="bi bi-person-fill"></i></span>
              <span class="d-none d-md-block"><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->roleLabel() }}</small></span>
            </div>
          </div>
        </header>

        @yield('head')

        <main class="@yield('main-class', 'pb-5 flex-grow-1')">
          @if(session('ok') || ($errors->any() && ! View::hasSection('inline-errors')))
          <div class="container mt-3">
            @if(session('ok'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('ok') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if($errors->any() && ! View::hasSection('inline-errors'))
              <div class="alert alert-danger" role="alert">
                <b>Ada isian yang perlu diperbaiki:</b>
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
              </div>
            @endif
          </div>
          @endif
          @yield('content')
        </main>

        @include('partials.app-footer')
      </div>
    </div>
  @else
    @unless(View::hasSection('no-nav'))
      @include('partials.app-navbar')
    @endunless

    @yield('head')

    <main class="@yield('main-class', 'pb-5')">
      @if(session('ok') || ($errors->any() && ! View::hasSection('inline-errors')))
      <div class="container mt-3">
        @if(session('ok'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
        @endif
        @if($errors->any() && ! View::hasSection('inline-errors'))
          <div class="alert alert-danger" role="alert">
            <b>Ada isian yang perlu diperbaiki:</b>
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
          </div>
        @endif
      </div>
      @endif
      @yield('content')
    </main>

    @unless(View::hasSection('no-nav'))
      @include('partials.app-footer')
    @endunless
  @endif

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @if($useDashboardSidebar)
  <script>
    (function () {
      const shell = document.getElementById('adminShell');
      const sb = document.getElementById('adminSidebar');
      const bd = document.getElementById('adminSidebarBackdrop');
      const toggleBtn = document.getElementById('adminSidebarToggle');
      const closeBtn = document.getElementById('adminSidebarClose');
      const mqDesktop = window.matchMedia('(min-width: 992px)');
      const STORE_KEY = 'ekraf_admin_sidebar_muted';

      function syncAria() {
        if (!toggleBtn) return;
        const expanded = mqDesktop.matches
          ? !shell?.classList.contains('sidebar-muted')
          : sb?.classList.contains('open');
        toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      }

      if (mqDesktop.matches && localStorage.getItem(STORE_KEY) === '1') {
        shell?.classList.add('sidebar-muted');
      }
      syncAria();

      const setMobileOpen = (v) => {
        sb?.classList.toggle('open', v);
        bd?.classList.toggle('show', v);
        document.body.classList.toggle('overflow-hidden', v);
        syncAria();
      };

      toggleBtn?.addEventListener('click', () => {
        if (mqDesktop.matches) {
          const muted = shell?.classList.toggle('sidebar-muted');
          localStorage.setItem(STORE_KEY, muted ? '1' : '0');
          syncAria();
        } else {
          setMobileOpen(!sb?.classList.contains('open'));
        }
      });

      closeBtn?.addEventListener('click', () => setMobileOpen(false));
      bd?.addEventListener('click', () => setMobileOpen(false));
      mqDesktop.addEventListener('change', e => {
        if (e.matches) {
          setMobileOpen(false);
          if (localStorage.getItem(STORE_KEY) === '1') shell?.classList.add('sidebar-muted');
        } else {
          shell?.classList.remove('sidebar-muted');
        }
        syncAria();
      });
    })();
  </script>
  @endif

  {{-- Global password visibility toggle handler --}}
  <script>
    (function () {
      document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-pwd-toggle]');
        if (!btn) return;
        const targetId = btn.getAttribute('data-pwd-toggle');
        const input = targetId
          ? document.getElementById(targetId)
          : btn.closest('.pwd-input-wrap, .auth-input-pill-wrap')?.querySelector('input');
        if (!input) return;

        const show = input.getAttribute('type') === 'password';
        input.setAttribute('type', show ? 'text' : 'password');
        const icon = btn.querySelector('i');
        if (icon) {
          icon.classList.toggle('bi-eye', !show);
          icon.classList.toggle('bi-eye-slash', show);
        }
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
      });

      // Fallback: pastikan setiap input[type="password"] di halaman aplikasi memiliki tombol preview mata
      document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[type="password"]').forEach(function (inp) {
          const parent = inp.parentElement;
          if (!parent) return;
          if (parent.querySelector('.auth-btn-pwd-toggle, [data-pwd-toggle]')) return;

          const wrap = document.createElement('div');
          wrap.className = 'pwd-input-wrap';
          parent.insertBefore(wrap, inp);
          wrap.appendChild(inp);

          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'pwd-toggle-btn';
          btn.setAttribute('data-pwd-toggle', inp.id || '');
          btn.setAttribute('aria-label', 'Lihat password');
          btn.tabIndex = -1;
          btn.innerHTML = '<i class="bi bi-eye"></i>';
          wrap.appendChild(btn);
        });
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
