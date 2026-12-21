<!-- =========================================================================
     FOOTER RESMI PORTAL EKRAF PEMKAB BADUNG
     ========================================================================= -->
<footer class="footer">
  <div class="container">
    <p class="footer-big">Ekraf Badung</p>
    <div class="footer-grid">
      <div>
        <p>Komite Ekonomi Kreatif Kabupaten Badung. Wadah resmi pengembangan potensi industri kreatif di bawah naungan Pemerintah Kabupaten Badung, Provinsi Bali.</p>
        <p class="footer-address" style="margin-top: 12px; font-size: 0.92rem; opacity: 0.9;">
          <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
          Pusat Pemerintahan (Puspem) Kabupaten Badung, Mangupraja Mandala, Jl. Raya Sempidi, Mengwi, Kabupaten Badung, Bali 80351
        </p>
        <div class="footer-callcenter" style="margin-top: 10px; font-size: 0.92rem; opacity: 0.95; display: flex; flex-direction: column; gap: 4px;">
          <div>
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            <strong>Sekre:</strong> <a href="tel:+623619009200" style="color: inherit; text-decoration: none;">(0361) 9009200</a>
          </div>
          <div>
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            <strong>Bidang 1:</strong> <a href="tel:+623619009201" style="color: inherit; text-decoration: none;">(0361) 9009201</a>
          </div>
        </div>
        <div class="footer-social" aria-label="Media Sosial Ekraf Badung">
          <a href="https://www.instagram.com/ekrafbadung/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram" title="Instagram">
            <i class="bi bi-instagram" aria-hidden="true"></i>
          </a>
          <a href="mailto:ekraf@badungkab.go.id" class="footer-social-link" aria-label="Email" title="Email">
            <i class="bi bi-envelope-fill" aria-hidden="true"></i>
          </a>
        </div>
      </div>
      <ul>
        <li><a href="{{ route('home') }}">Beranda</a></li>
        <li><a href="{{ route('profil.index') }}">Profil Komite</a></li>
        <li><a href="{{ route('program.index') }}">Program Kerja &amp; Agenda</a></li>
        <li><a href="{{ route('program.go-ekraf') }}">Program Go Ekraf</a></li>
      </ul>
      <ul>
        <li><a href="{{ route('ekosistem.pelaku') }}">Pelaku Ekraf</a></li>
        <li><a href="{{ route('ekosistem.komunitas') }}">Komunitas Ekraf</a></li>
        <li><a href="{{ route('articles.index') }}">Artikel &amp; Berita</a></li>
        <li>@auth<a href="{{ route('dashboard') }}">Panel Dashboard</a>@else<a href="{{ route('login') }}">Masuk / Pendaftaran Akun</a>@endauth</li>
      </ul>
    </div>
    <div class="footer-bottom">© <span id="year">{{ date('Y') }}</span> Pemerintah Kabupaten Badung — Komite Ekonomi Kreatif. Hak Cipta Dilindungi.</div>
  </div>
</footer>
