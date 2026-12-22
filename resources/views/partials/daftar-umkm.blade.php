@php
  $adaAkun = auth()->check();
  $adalahAdmin = $adaAkun && auth()->user()->isAdmin();
  $pilihLegal = old('legalitas', []);
  $pilihSiap = old('kesiapan', []);
@endphp

@guest
  {{-- Tampilan untuk Tamu (Belum Login): Split Grid 2 Kolom (Kiri: Preview/Overview, Kanan: CTA) --}}
  <div class="reg reg-guest-wrap" id="daftar-umkm">
    <div class="row g-4 align-items-stretch reg-split">
      {{-- Kolom Kiri: Overview/Preview Form --}}
      <div class="col-12 col-lg-7">
        <div class="reg-preview-card">
          <div class="reg-preview-head">
            <span class="tag">Informasi Pendaftaran</span>
            <h3>Tahapan Registrasi Pelaku Usaha Ekraf</h3>
            <p>Persiapkan informasi dan dokumen kelengkapan usaha Anda untuk bergabung dalam ekosistem ekonomi kreatif binaan Pemerintah Kabupaten Badung.</p>
          </div>

          <div class="reg-preview-steps">
            <div class="reg-pstep">
              <span class="pstep-num">1</span>
              <div class="pstep-body">
                <h4>Data &amp; Identitas Usaha</h4>
                <p>Nama pelaku, nama brand, kecamatan di Badung, subsektor ekraf, kontak WhatsApp, dan alamat operasional usaha.</p>
              </div>
            </div>

            <div class="reg-pstep">
              <span class="pstep-num">2</span>
              <div class="pstep-body">
                <h4>Karya &amp; Produk Unggulan</h4>
                <p>Rincian produk kreatif yang diajukan serta deskripsi profil keunggulan dan keunikan produk Anda.</p>
              </div>
            </div>

            <div class="reg-pstep">
              <span class="pstep-num">3</span>
              <div class="pstep-body">
                <h4>Foto &amp; Dokumen Verifikasi</h4>
                <p>Foto KTP &amp; NIB (khusus verifikasi administratif internal kurator) serta 1–5 foto dokumentasi produk beresolusi baik.</p>
              </div>
            </div>

            <div class="reg-pstep">
              <span class="pstep-num">4</span>
              <div class="pstep-body">
                <h4>Legalitas &amp; Komitmen Program</h4>
                <p>Kelengkapan legalitas pendukung yang dimiliki (HKI, Halal, dll) serta kesiapan keikutsertaan dalam kegiatan kurasi daerah.</p>
              </div>
            </div>
          </div>

          <div class="reg-preview-foot">
            <i class="bi bi-shield-check"></i>
            <span>Data diverifikasi secara aman oleh tim kurator Komite Ekonomi Kreatif Kabupaten Badung.</span>
          </div>
        </div>
      </div>

      {{-- Kolom Kanan: Call to Action (CTA) & Tombol Aksi --}}
      <div class="col-12 col-lg-5">
        <div class="reg-cta-card">
          <div class="reg-cta-badge">
            <i class="bi bi-patch-check-fill"></i>
            <span>Akses Direktori Resmi</span>
          </div>

          <h3 class="reg-cta-title">Kembangkan Potensi Usaha Kreatif Anda Bersama Kami</h3>
          <p class="reg-cta-desc">Daftarkan produk dan merek lokal Anda agar terhubung dengan jejaring ekonomi kreatif, fasilitasi promosi daerah, dan seleksi kurasi event kedinasan.</p>

          <ul class="reg-cta-benefits">
            <li>
              <i class="bi bi-check-circle-fill"></i>
              <div>
                <b>Publikasi Direktori Resmi</b>
                <span>Profil usaha ditampilkan pada portal resmi Ekraf Badung untuk menjangkau publik dan mitra industri.</span>
              </div>
            </li>
            <li>
              <i class="bi bi-check-circle-fill"></i>
              <div>
                <b>Prioritas Kurasi Kegiatan</b>
                <span>Peluang diikutsertakan dalam pameran, festival, dan program pembinaan Go Ekraf Kabupaten Badung.</span>
              </div>
            </li>
            <li>
              <i class="bi bi-check-circle-fill"></i>
              <div>
                <b>Pengelolaan Portofolio Mandiri</b>
                <span>Kemudahan memperbarui informasi katalog produk, kontak, dan jam operasional melalui akun pengguna.</span>
              </div>
            </li>
          </ul>

          <div class="reg-cta-actionbox">
            <div class="reg-cta-note">
              <i class="bi bi-info-circle"></i>
              <span>Untuk menjaga keabsahan dan akurasi data, pendaftaran dilakukan melalui akun terdaftar.</span>
            </div>
            <div class="reg-cta-buttons">
              <a href="{{ route('login') }}" class="btn btn-forest w-100">
                <i class="bi bi-box-arrow-in-right"></i>&nbsp; Masuk ke Akun
              </a>
              <a href="{{ route('register') }}" class="btn btn-ghost w-100">
                <i class="bi bi-person-plus"></i>&nbsp; Registrasi Akun Baru
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@else
  @include('partials.daftar-umkm-form', [
    'adalahAdmin' => $adalahAdmin,
    'prefillKategori' => null,
    'isGuestPublic' => false,
  ])
@endguest
