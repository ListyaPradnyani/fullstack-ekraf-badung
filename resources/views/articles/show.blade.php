<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $article->title }} — EKRAF BADUNG</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/images/logo-ekraf-badung.jpg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --ekraf-forest: #1f4d36;
      --ekraf-forest-dark: #163827;
      --ekraf-cream: #f8f9f6;
    }
    body {
      background-color: var(--ekraf-cream);
      color: #1f2937;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }
    .article-topbar {
      background: #ffffff;
      border-bottom: 1px solid rgba(0, 0, 0, .06);
      position: sticky;
      top: 0;
      z-index: 1030;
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
      white-space: pre-line;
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
  </style>
</head>
<body>
  <header class="article-topbar py-2">
    <div class="container d-flex align-items-center justify-content-between gap-3">
      <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold">
        <img src="{{ asset('assets/images/logo-ekraf-badung.jpg') }}" alt="Logo EKRAF BADUNG" width="38" height="38" class="rounded-circle object-fit-cover">
        <span>EKRAF BADUNG</span>
      </a>
      <div class="d-flex align-items-center gap-2">
        <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Semua Artikel
        </a>
        @auth
          <a href="{{ route('dashboard') }}" class="btn btn-sm btn-ekraf">Dashboard</a>
        @endauth
      </div>
    </div>
  </header>

  <main class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
              <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
              <li class="breadcrumb-item"><a href="{{ route('articles.index') }}" class="text-decoration-none">Artikel</a></li>
              <li class="breadcrumb-item active text-truncate" style="max-width: 260px;" aria-current="page">{{ $article->title }}</li>
            </ol>
          </nav>

          <article class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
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

            <div class="article-body">{{ $article->content }}</div>
          </article>

          @if($relatedArticles->isNotEmpty())
            <section class="mt-5">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h5 fw-bold mb-0">Artikel Terbaru Lainnya</h2>
                <a href="{{ route('articles.index') }}" class="small text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
              </div>
              <div class="row g-3">
                @foreach($relatedArticles as $related)
                  <div class="col-md-4">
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
  </script>
</body>
</html>
