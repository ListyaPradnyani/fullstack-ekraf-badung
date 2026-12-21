<header class="article-topbar py-2">
  <div class="container d-flex align-items-center justify-content-between gap-3">
    <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold">
      <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo EKRAF BADUNG" width="38" height="38" class="rounded-circle object-fit-cover">
      <span>EKRAF BADUNG</span>
    </a>
    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-house-door me-1"></i>Beranda
      </a>
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-ekraf">
          <i class="bi bi-person-circle me-1"></i>Dashboard
        </a>
      @else
        <a href="{{ route('login') }}" class="btn btn-sm btn-ekraf">
          <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
        </a>
        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-success">
          Daftar
        </a>
      @endauth
    </div>
  </div>
</header>
