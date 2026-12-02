<!-- =========================================================================
     FOOTER RESMI LANDING PAGE PEMKAB BADUNG
     ========================================================================= -->
<footer class="footer">
  <div class="container">
    <p class="footer-big">Ekraf Badung</p>
    <div class="footer-grid">
      <div>
        <p>Komite Ekonomi Kreatif Kabupaten Badung. Wadah resmi pengembangan potensi industri kreatif di bawah naungan Pemerintah Kabupaten Badung, Provinsi Bali.</p>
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
