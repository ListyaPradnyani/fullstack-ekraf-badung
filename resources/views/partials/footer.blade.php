<!-- =========================================================================
     FOOTER RESMI LANDING PAGE PEMKAB BADUNG
     ========================================================================= -->
<footer class="footer">
  <div class="container">
    <p class="footer-big">Ekraf Badung</p>
    <div class="footer-grid">
      <div>
        <p>Komite Ekonomi Kreatif Kabupaten Badung. Wadah resmi pengembangan potensi industri kreatif di bawah naungan Pemerintah Kabupaten Badung, Provinsi Bali.</p>
        <div class="footer-social" aria-label="Media Sosial Ekraf Badung">
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram" title="Instagram">
            <i class="bi bi-instagram" aria-hidden="true"></i>
          </a>
          <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook" title="Facebook">
            <i class="bi bi-facebook" aria-hidden="true"></i>
          </a>
          <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="YouTube" title="YouTube">
            <i class="bi bi-youtube" aria-hidden="true"></i>
          </a>
          <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="TikTok" title="TikTok">
            <i class="bi bi-tiktok" aria-hidden="true"></i>
          </a>
        </div>
      </div>
      <ul>
        <li><a href="#home">Beranda</a></li>
        <li><a href="#about">Profil Komite</a></li>
        <li><a href="#subsektor">Subsektor &amp; Direktori UMKM</a></li>
        <li><a href="#komunitas">Jejaring Komunitas</a></li>
      </ul>
      <ul>
        <li><a href="#program">Program Kerja</a></li>
        <li><a href="#event">Agenda Kegiatan</a></li>
        <li><a href="{{ auth()->check() && auth()->user()->canManageAgenda() ? route('agenda.index') : '#calendar' }}">Kalender Agenda Internal</a></li>
        <li>@auth<a href="{{ route('dashboard') }}">Panel Dashboard</a>@else<a href="{{ route('login') }}">Masuk / Pendaftaran Akun</a>@endauth</li>
      </ul>
    </div>
    <div class="footer-bottom">© <span id="year">{{ date('Y') }}</span> Pemerintah Kabupaten Badung — Komite Ekonomi Kreatif. Hak Cipta Dilindungi.</div>
  </div>
</footer>
