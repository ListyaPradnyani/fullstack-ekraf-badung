<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @include('partials.open-graph', [
    'title' => html_entity_decode($__env->yieldContent('title', 'Portal Resmi Komite Ekonomi Kreatif Kabupaten Badung'), ENT_QUOTES, 'UTF-8'),
    'description' => html_entity_decode($__env->yieldContent('meta_description'), ENT_QUOTES, 'UTF-8'),
    'image' => html_entity_decode($__env->yieldContent('og_image'), ENT_QUOTES, 'UTF-8') ?: null,
  ])
  <meta name="theme-color" content="#0b4a38">
  <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght,SOFT@0,9..144,400..700,100;1,9..144,400..700,100&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=6">
  @stack('styles')
</head>
<body>
  <div class="progress" id="progress" aria-hidden="true"></div>

  @include('partials.navbar')

  <main>
    @if(session('ok'))
      <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
          <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('ok') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      </div>
    @endif
    @yield('content')
  </main>

  @include('partials.footer')

  @stack('modals')

  <div class="floating-wa-widget" id="floating-wa-widget" aria-label="Kontak WhatsApp Ekraf Badung">
    <div class="floating-wa-popup" id="floating-wa-popup" hidden>
      <a href="https://api.whatsapp.com/send?phone=6281234567890&text=Halo%20Ekraf%20Badung%20(Sekretariat)%2C%20saya%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="floating-wa-option">
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
        <span>WhatsApp Sekre</span>
      </a>
      <a href="https://api.whatsapp.com/send?phone=6281987654321&text=Halo%20Ekraf%20Badung%20(Bidang%201)%2C%20saya%20ingin%20bertanya." target="_blank" rel="noopener noreferrer" class="floating-wa-option">
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
        <span>WhatsApp Bidang 1</span>
      </a>
    </div>
    <button type="button" class="floating-contact-btn floating-wa-btn" id="floating-wa-toggle" aria-expanded="false" aria-controls="floating-wa-popup" aria-label="Hubungi via WhatsApp">
      <i class="bi bi-whatsapp" aria-hidden="true"></i>
      <span>WhatsApp</span>
    </button>
  </div>

  <script>
    (function () {
      const toggle = document.getElementById('floating-wa-toggle');
      const popup = document.getElementById('floating-wa-popup');
      if (!toggle || !popup) return;
      toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        const isHidden = popup.hasAttribute('hidden');
        if (isHidden) {
          popup.removeAttribute('hidden');
          toggle.setAttribute('aria-expanded', 'true');
        } else {
          popup.setAttribute('hidden', '');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });
      document.addEventListener('click', function (e) {
        if (!popup.contains(e.target) && e.target !== toggle) {
          popup.setAttribute('hidden', '');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });
    })();
  </script>

  <button class="to-top" id="to-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

  <script>window.EKRAF_DATA = @json($data ?? []);</script>
  <script>
    (function () {
      const els = document.querySelectorAll('.reveal');
      if (!els.length) return;
      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('show');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.05 });
        els.forEach(function (el) { io.observe(el); });
      } else {
        els.forEach(function (el) { el.classList.add('show'); });
      }
    })();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/main.js') }}?v=4"></script>
  @stack('scripts')
</body>
</html>
