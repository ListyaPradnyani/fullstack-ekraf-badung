@extends('layouts.public')

@section('title', 'Komunitas Ekraf — Ekosistem Ekraf Badung')

@section('content')
  <section id="komunitas" data-menu="ekosistem" style="padding-top: 110px;">
    <div class="container">
      <div class="section-head reveal d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
          <span class="eyebrow">Ekosistem Ekraf</span>
          <h2>Komunitas Ekonomi Kreatif</h2>
          <p class="lead">{{ $data['cms']['komunitas']['subtitle'] ?: 'Kolaborasi aktif bersama kelompok penggerak seni, asosiasi profesi, dan komunitas kreatif di Kabupaten Badung.' }}</p>
        </div>
        <a href="{{ route('register') }}" class="btn btn-forest">
          <i class="bi bi-people-fill me-1" aria-hidden="true"></i> Daftar Komunitas
        </a>
      </div>

      @php
        $komunitasList = !empty($data['komunitas']) ? $data['komunitas'] : [
          ['name' => 'Badung Creative Hub', 'role' => 'Komunitas Digital & Desain', 'desc' => 'Wadah kolaborasi kreator digital, desainer grafis, dan pengembang aplikasi di Kabupaten Badung.'],
          ['name' => 'Perajin Muda Mangupura', 'role' => 'Komunitas Kriya & Kerajinan', 'desc' => 'Jejaring perajin kayu, perak, dan anyaman yang aktif mengadakan pameran serta lokakarya bersama.'],
          ['name' => 'Forum Kuliner Nusantara Badung', 'role' => 'Komunitas Kuliner', 'desc' => 'Komunitas pelaku kuliner lokal yang berfokus pada inovasi produk dan standar higienitas.'],
          ['name' => 'Sineas Muda Badung', 'role' => 'Komunitas Film & Fotografi', 'desc' => 'Kelompok kreator audio visual yang mendokumentasikan budaya dan potensi wisata Badung.'],
          ['name' => 'Komunitas Tenun & Wastra Bali', 'role' => 'Komunitas Fesyen', 'desc' => 'Penggerak pelestarian kain tenun tradisional dengan pendekatan desain busana modern.'],
          ['name' => 'Musisi & Pertunjukan Badung', 'role' => 'Komunitas Musik & Seni', 'desc' => 'Kolaborasi musisi independen dan seniman pertunjukan dalam berbagai festival daerah.'],
        ];
      @endphp

      <div class="komunitas-grid">
        @foreach($komunitasList as $item)
          <article class="card reveal komunitas-card" style="cursor: pointer;" data-komunitas='@json($item)'>
            <div class="card-body d-flex flex-column">
              @if(!empty($item['role']))
                <span class="badge bg-success-subtle text-success rounded-pill mb-2 align-self-start">{{ $item['role'] }}</span>
              @endif
              <h3>{{ $item['name'] ?? 'Komunitas Ekraf' }}</h3>
              <p class="flex-grow-1">{{ $item['desc'] ?? 'Komunitas penggerak ekonomi kreatif di Kabupaten Badung.' }}</p>
              <button type="button" class="km-detail-btn align-self-start mt-2">
                Lihat Detail <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
              </button>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endsection

@push('styles')
  <style>
    .km-detail-btn {
      display: inline-flex;
      align-items: center;
      padding: 5px 13px;
      border-radius: 999px;
      font-size: 0.82rem;
      font-weight: 600;
      color: #0b4a38;
      background: rgba(11, 74, 56, 0.06);
      border: 1px solid rgba(11, 74, 56, 0.22);
      cursor: pointer;
      transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }
    .km-detail-btn:hover {
      background: #0b4a38;
      color: #fff;
      border-color: #0b4a38;
    }
    .km-popup-overlay {
      position: fixed;
      inset: 0;
      z-index: 2050;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(11, 30, 22, 0.58);
      backdrop-filter: blur(4px);
    }
    .km-popup-overlay.open {
      display: flex;
    }
    .km-popup-box {
      position: relative;
      width: 100%;
      max-width: 540px;
      background: #fff;
      border-radius: 22px;
      padding: 32px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.24);
    }
    .km-popup-close {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      border: 0;
      background: #f1f5f3;
      color: #0b4a38;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    .km-popup-close:hover {
      background: #0b4a38;
      color: #fff;
    }
  </style>
@endpush

@push('modals')
  <div class="km-popup-overlay" id="komunitas-modal" aria-hidden="true">
    <div class="km-popup-box" role="dialog" aria-modal="true" aria-labelledby="km-title">
      <button type="button" class="km-popup-close" data-km-close aria-label="Tutup detail"><i class="bi bi-x-lg"></i></button>
      <span class="badge bg-success-subtle text-success rounded-pill mb-2" id="km-role">Komunitas Ekraf</span>
      <h2 id="km-title" style="font-family: 'Fraunces', serif; color: #0b4a38; margin-bottom: 12px;"></h2>
      <p id="km-desc" style="color: #3d4d46; line-height: 1.75; margin-bottom: 18px;"></p>
      <div class="p-3 rounded-3 mb-4" style="background: #f5f8f6; border: 1px solid rgba(11,74,56,0.08);">
        <strong class="d-block mb-1" style="color: #0b4a38;">Informasi Komunitas</strong>
        <small class="text-muted d-block">Aktif berkolaborasi dalam ekosistem Ekraf Kabupaten Badung untuk pengembangan karya, jejaring, dan kegiatan kreatif daerah.</small>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('register') }}" class="btn btn-forest">
          <i class="bi bi-people-fill me-1" aria-hidden="true"></i> Daftar Komunitas
        </a>
      </div>
    </div>
  </div>
@endpush

@push('scripts')
  <script>
    (function () {
      const modal = document.getElementById('komunitas-modal');
      if (!modal) return;
      const titleEl = document.getElementById('km-title');
      const roleEl = document.getElementById('km-role');
      const descEl = document.getElementById('km-desc');

      function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
      }

      document.querySelectorAll('.komunitas-card').forEach(function (card) {
        card.addEventListener('click', function () {
          let item = {};
          try { item = JSON.parse(card.getAttribute('data-komunitas') || '{}'); } catch (e) {}
          titleEl.textContent = item.name || 'Komunitas Ekraf';
          roleEl.textContent = item.role || 'Komunitas Ekraf Badung';
          descEl.textContent = item.desc || 'Komunitas penggerak ekonomi kreatif di Kabupaten Badung.';
          modal.classList.add('open');
          modal.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
        });
      });

      modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
      });
      modal.querySelectorAll('[data-km-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
      });
    })();
  </script>
@endpush
