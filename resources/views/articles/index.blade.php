<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @include('partials.open-graph', [
    'title' => 'Artikel & Berita — EKRAF BADUNG',
    'description' => 'Baca berita, cerita komunitas, dan perkembangan ekonomi kreatif di Kabupaten Badung.',
  ])
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo-ekraf-badung.jpg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=7">
  <style>
    :root {
      --ekraf-forest: var(--forest, #0b4a38);
      --ekraf-forest-dark: var(--forest-2, #0f5c46);
      --ekraf-gold: #d4a338;
      --ekraf-cream: #f8f9f6;
    }
    body {
      background-color: var(--ekraf-cream);
      color: #1f2937;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }
    .article-hero {
      background: linear-gradient(135deg, #0b4a38 0%, #0f5c46 100%);
      color: #ffffff;
      padding: calc(var(--nav-h, 76px) + 56px) 0 3rem;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    .article-hero .container,
    .article-hero form,
    .article-hero input,
    .article-hero button {
      position: relative;
      z-index: 2;
    }
    .anim-in { opacity: 0; transform: translateY(14px); transition: opacity .45s ease, transform .45s ease; transition-delay: var(--d, 0ms); }
    .anim-in.show { opacity: 1; transform: none; }
    body.page-leaving .anim-in { opacity: 0; transform: translateY(-6px); transition-duration: .22s; transition-delay: var(--d-out, 0ms); }
    @media (prefers-reduced-motion: reduce) {
      .anim-in { opacity: 1 !important; transform: none !important; transition: none !important; }
    }
    .article-hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 85% 20%, rgba(212, 163, 56, .18), transparent 55%);
      pointer-events: none;
    }
    .article-card {
      border: 1px solid rgba(0, 0, 0, .06);
      border-radius: 1rem;
      overflow: hidden;
      background: #ffffff;
      transition: transform .22s ease, box-shadow .22s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .article-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 14px 30px rgba(22, 56, 39, .10);
    }
    .article-thumb-wrap {
      position: relative;
      aspect-ratio: 16 / 10;
      background: #e9efe9;
      overflow: hidden;
    }
    .article-thumb-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .35s ease;
    }
    .article-card:hover .article-thumb-wrap img {
      transform: scale(1.04);
    }
    .article-thumb-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--ekraf-forest);
      opacity: .35;
      font-size: 2.5rem;
    }
    .badge-category {
      background-color: rgba(31, 77, 54, .10);
      color: var(--ekraf-forest);
      font-weight: 600;
    }
    .badge-latest {
      position: absolute;
      top: .75rem;
      left: .75rem;
      background-color: var(--ekraf-gold);
      color: #1a1a1a;
      font-weight: 700;
      box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    }
    .btn-ekraf {
      background-color: var(--ekraf-forest);
      color: #ffffff;
      border-color: var(--ekraf-forest);
    }
    .btn-ekraf:hover {
      background-color: var(--ekraf-forest-dark);
      color: #ffffff;
      border-color: var(--ekraf-forest-dark);
    }
    .filter-pill {
      border-radius: 999px;
      padding: .4rem 1rem;
      font-size: .875rem;
      font-weight: 500;
      text-decoration: none;
      border: 1px solid #d1d5db;
      color: #374151;
      background: #ffffff;
      transition: all .15s ease;
    }
    .filter-pill:hover, .filter-pill.active {
      background-color: var(--ekraf-forest);
      border-color: var(--ekraf-forest);
      color: #ffffff;
    }
    .pagination .page-link {
      color: var(--ekraf-forest);
    }
    .pagination .page-item.active .page-link {
      background-color: var(--ekraf-forest);
      border-color: var(--ekraf-forest);
      color: #ffffff;
    }
  </style>
</head>
<body>
  @include('partials.navbar')

  <section class="article-hero">
    <div class="container position-relative" style="z-index: 1;">
      <div class="row align-items-center g-4">
        <div class="col-lg-7 anim-in" style="--d:40ms;--d-out:0ms">
          <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill">
            <i class="bi bi-newspaper me-1"></i>Kabar &amp; Berita Terkini
          </span>
          <h1 class="display-6 fw-bold mb-2">Artikel &amp; Berita Ekraf Badung</h1>
          <p class="mb-0 text-white-50">
            Informasi terbaru seputar kegiatan, program, dan perkembangan ekonomi kreatif di Kabupaten Badung.
          </p>
        </div>
        <div class="col-lg-5 anim-in" style="--d:120ms;--d-out:30ms">
          <form method="GET" action="{{ route('articles.index') }}" class="bg-white p-2 rounded-3 shadow-sm d-flex gap-2 position-relative" style="z-index: 2;" role="search">
            @if($activeCategory)
              <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" class="form-control border-0 shadow-none" placeholder="Cari judul atau isi berita..." autocomplete="off" aria-label="Cari artikel">
            <button type="submit" class="btn btn-ekraf px-3" aria-label="Cari">
              <i class="bi bi-search"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <main class="py-5" style="position: relative; z-index: 1;">
    <div class="container">
      @if($categories->isNotEmpty() || $search || $activeCategory)
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 anim-in" style="--d:80ms;--d-out:20ms">
          <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('articles.index', $search ? ['q' => $search] : []) }}"
               class="filter-pill {{ $activeCategory === '' ? 'active' : '' }}">
              Semua
            </a>
            @foreach($categories as $cat)
              <a href="{{ route('articles.index', array_filter(['kategori' => $cat, 'q' => $search])) }}"
                 class="filter-pill {{ strtolower($activeCategory) === strtolower($cat) ? 'active' : '' }}">
                {{ $cat }}
              </a>
            @endforeach
          </div>
          @if($search || $activeCategory)
            <a href="{{ route('articles.index') }}" class="small text-decoration-none text-muted">
              <i class="bi bi-x-circle me-1"></i>Reset filter
            </a>
          @endif
        </div>
      @endif

      @if($articles->isEmpty())
        <div class="text-center py-5 bg-white rounded-4 border anim-in" style="--d:100ms;--d-out:0ms">
          <i class="bi bi-journal-x display-4 text-muted"></i>
          <h2 class="h5 mt-3 fw-semibold">Belum ada artikel ditemukan</h2>
          <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
          <a href="{{ route('articles.index') }}" class="btn btn-ekraf btn-sm">Lihat Semua Artikel</a>
        </div>
      @else
        <div class="row g-4">
          @foreach($articles as $index => $article)
            <div class="col-12 col-md-6 col-lg-4 anim-in" style="--d: {{ 120 + ($index * 70) }}ms; --d-out: {{ $index * 25 }}ms">
              <article class="article-card">
                <div class="article-thumb-wrap">
                  @if($article->imageUrl())
                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" loading="lazy">
                  @else
                    <div class="article-thumb-placeholder">
                      <i class="bi bi-newspaper"></i>
                    </div>
                  @endif
                  @if($articles->currentPage() === 1 && $index === 0)
                    <span class="badge badge-latest rounded-pill px-2 py-1">
                      <i class="bi bi-stars me-1"></i>Terbaru
                    </span>
                  @endif
                </div>

                <div class="p-4 d-flex flex-column flex-grow-1">
                  <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <a href="{{ route('articles.index', array_filter(['kategori' => $article->category ?: 'Berita', 'q' => $search])) }}"
                       class="badge badge-category rounded-pill px-2 py-1 text-decoration-none position-relative"
                       style="z-index: 2;">
                      {{ $article->category ?: 'Berita' }}
                    </a>
                    <small class="text-muted">
                      <i class="bi bi-calendar3 me-1"></i>{{ optional($article->published_at ?? $article->created_at)->translatedFormat('d M Y') }}
                    </small>
                  </div>

                  <h2 class="h5 fw-bold mb-2">
                    <a href="{{ route('articles.show', $article) }}" class="text-decoration-none text-dark">
                      {{ $article->title }}
                    </a>
                  </h2>

                  <p class="text-muted small mb-4 flex-grow-1">
                    {{ $article->summary(130) }}
                  </p>

                  <div class="d-flex align-items-center justify-content-end pt-3 border-top">
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-ekraf position-relative" style="z-index: 2;">
                      Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>

        @if($articles->hasPages())
          <div class="mt-5 d-flex justify-content-center anim-in" style="--d:180ms;--d-out:0ms">
            {{ $articles->links('pagination::bootstrap-5') }}
          </div>
        @endif
      @endif
    </div>
  </main>

  @include('partials.footer')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      const input = document.querySelector('input[name="q"]');
      const form = input?.closest('form');
      if (input && form) {
        input.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') {
            input.value = '';
            if (new URLSearchParams(window.location.search).has('q')) {
              form.requestSubmit ? form.requestSubmit() : form.submit();
            }
          }
        });
      }
      const items = Array.from(document.querySelectorAll('.anim-in'));
      requestAnimationFrame(function () {
        items.forEach(function (el) { el.classList.add('show'); });
      });
      document.addEventListener('click', function (e) {
        const a = e.target.closest('a[href]');
        if (!a) return;
        if (a.target === '_blank' || a.hasAttribute('download')) return;
        const url = new URL(a.href, window.location.href);
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search) return;
        e.preventDefault();
        document.body.classList.add('page-leaving');
        setTimeout(function () { window.location.href = a.href; }, 260);
      });
    })();
  </script>
  <script src="{{ asset('js/main.js') }}?v=5"></script>
</body>
</html>
