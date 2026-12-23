<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @include('partials.open-graph', [
    'title' => $article->title . ' — EKRAF BADUNG',
    'type' => 'article',
    'description' => $article->summary(200),
    'image' => $article->imageUrl(),
  ])
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo-ekraf-badung.jpg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=7">
  <style>
    :root {
      --ekraf-forest: var(--forest, #0b4a38);
      --ekraf-forest-dark: var(--forest-2, #0f5c46);
      --ekraf-cream: #f8f9f6;
    }
    body {
      background-color: var(--ekraf-cream);
      color: #1f2937;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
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
    .article-cover {
      max-height: 460px;
      width: 100%;
      object-fit: cover;
      border-radius: 1rem;
    }
    .article-body {
      font-size: 1.05rem;
      line-height: 1.8;
      color: #374151;
    }
    .article-body img {
      max-width: 100%;
      height: auto;
      border-radius: .75rem;
      margin: 1rem 0;
      box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }
    .article-body iframe {
      display: block !important;
      max-width: 100% !important;
      width: 100% !important;
      aspect-ratio: 16 / 9 !important;
      height: auto !important;
      border: 0 !important;
      border-radius: .75rem !important;
      margin: 1rem 0 !important;
    }
    .related-card {
      border: 1px solid rgba(0, 0, 0, .06);
      border-radius: .85rem;
      background: #ffffff;
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .related-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 22px rgba(22, 56, 39, .08);
    }
    .anim-in { opacity: 0; transform: translateY(14px); transition: opacity .45s ease, transform .45s ease; transition-delay: var(--d, 0ms); }
    .anim-in.show { opacity: 1; transform: none; }
    body.page-leaving .anim-in { opacity: 0; transform: translateY(-6px); transition-duration: .22s; transition-delay: var(--d-out, 0ms); }
    @media (prefers-reduced-motion: reduce) {
      .anim-in { opacity: 1 !important; transform: none !important; transition: none !important; }
    }
  </style>
</head>
<body>
  @include('partials.navbar')

  <main class="pb-5" style="padding-top: calc(var(--nav-h, 76px) + 56px); position: relative; z-index: 1;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <nav aria-label="breadcrumb" class="mb-3 anim-in" style="--d:40ms;--d-out:0ms">
            <ol class="breadcrumb small">
              <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
              <li class="breadcrumb-item"><a href="{{ route('articles.index') }}" class="text-decoration-none">Artikel</a></li>
              <li class="breadcrumb-item active text-truncate" style="max-width: 260px;" aria-current="page">{{ $article->title }}</li>
            </ol>
          </nav>

          <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm border anim-in" style="--d:100ms;--d-out:30ms">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
              <span class="badge rounded-pill px-3 py-2" style="background: rgba(31,77,54,.1); color: #1f4d36;">
                {{ $article->category ?: 'Berita' }}
              </span>
              @if(! $article->is_published)
                <span class="badge bg-secondary rounded-pill px-3 py-2">Draft</span>
              @endif
            </div>

            <h1 class="fw-bold mb-3">{{ $article->title }}</h1>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom text-muted small">
              <div class="d-flex flex-wrap align-items-center gap-3">
                <span><i class="bi bi-person me-1"></i>{{ $article->author?->name ?? 'Admin Ekraf' }}</span>
                <span><i class="bi bi-calendar3 me-1"></i>{{ optional($article->published_at ?? $article->created_at)->translatedFormat('d F Y, H:i') }}</span>
              </div>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="copyLinkBtn">
                <i class="bi bi-share me-1"></i>Bagikan
              </button>
            </div>

            @if($article->imageUrl())
              <div class="mb-4">
                <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="article-cover shadow-sm">
              </div>
            @endif

            @if($article->excerpt)
              <p class="lead fw-medium text-secondary mb-4">{{ $article->excerpt }}</p>
            @endif

            <div class="article-body">{!! $article->content !!}</div>
          </article>

          @if($relatedArticles->isNotEmpty())
            <section class="mt-5 anim-in" style="--d:200ms;--d-out:60ms">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h5 fw-bold mb-0">Artikel Terbaru Lainnya</h2>
                <a href="{{ route('articles.index') }}" class="small text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
              </div>
              <div class="row g-3">
                @foreach($relatedArticles as $index => $related)
                  <div class="col-md-4 anim-in" style="--d: {{ 260 + ($index * 80) }}ms; --d-out: {{ 60 + ($index * 20) }}ms">
                    <div class="related-card p-3 h-100 d-flex flex-column">
                      <small class="text-muted mb-1">
                        {{ $related->category ?: 'Berita' }} &middot; {{ optional($related->published_at ?? $related->created_at)->translatedFormat('d M Y') }}
                      </small>
                      <h3 class="h6 fw-bold mb-2">
                        <a href="{{ route('articles.show', $related) }}" class="text-decoration-none text-dark stretched-link">
                          {{ $related->title }}
                        </a>
                      </h3>
                      <p class="small text-muted mb-0 mt-auto">{{ $related->summary(85) }}</p>
                    </div>
                  </div>
                @endforeach
              </div>
            </section>
          @endif
        </div>
      </div>
    </div>
  </main>

  @include('partials.footer')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('copyLinkBtn')?.addEventListener('click', async function () {
      try {
        await navigator.clipboard.writeText(window.location.href);
        this.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
        setTimeout(() => {
          this.innerHTML = '<i class="bi bi-share me-1"></i>Bagikan';
        }, 2000);
      } catch (e) {
        alert('Salin tautan: ' + window.location.href);
      }
    });
    (function () {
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
