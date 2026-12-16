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
  {{-- Tampilan untuk Pengguna Login (@auth): Form Ramping & Compact (Lebar max 680px, padding p-3 p-md-4) --}}
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-7 mx-auto" style="max-width: 680px;">
      <div class="reg reg-auth p-3 p-md-4" id="daftar-umkm">
        <div class="reg-head mb-3">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <span class="tag small">Formulir Terhubung</span>
            <div class="reg-user-pill">
              <i class="bi bi-person-check-fill"></i>
              <span>Masuk sebagai: <b>{{ auth()->user()->name }}</b></span>
            </div>
          </div>
          <h4 class="fs-4 fw-bold mb-1">Formulir Pendaftaran Pelaku Usaha UMKM</h4>
          <p class="small text-muted mb-0">Lengkapi formulir pendaftaran di bawah ini untuk terhubung dengan direktori resmi dan proses kurasi daerah.</p>
        </div>

        @if($adalahAdmin)
          <div class="reg-note small p-2 px-3 mb-3">Anda masuk dengan hak akses Administrator. Anda dapat mengisi formulir ini atau mengelola data melalui <a href="{{ route('admin.umkm.index') }}"><b>panel admin</b></a>.</div>
        @endif

        @if($errors->any())
          <div class="reg-alert small p-2 px-3 mb-3" role="alert" tabindex="-1">
            <b>Terdapat isian yang perlu diperbaiki:</b>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
          </div>
        @endif

        <form class="reg-form" method="POST" action="{{ route('umkm.daftar') }}" enctype="multipart/form-data" novalidate data-reg>
          @csrf

          {{-- Stepper Indikator Wizard (5 Langkah) --}}
          <div class="wiz-stepper p-2 mb-3 rounded-3 bg-white border" role="tablist" aria-label="Tahapan pendaftaran UMKM" style="font-size: 12.5px; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 4px;">
            <button type="button" class="wiz-step-btn active px-1 py-1 text-center" data-wiz-tab="1" role="tab" aria-selected="true" style="font-size: 12.5px;"><span class="wiz-num">1</span><span class="wiz-label d-none d-sm-inline ms-1">Identitas</span></button>
            <button type="button" class="wiz-step-btn px-1 py-1 text-center" data-wiz-tab="2" role="tab" aria-selected="false" style="font-size: 12.5px;"><span class="wiz-num">2</span><span class="wiz-label d-none d-sm-inline ms-1">Produk</span></button>
            <button type="button" class="wiz-step-btn px-1 py-1 text-center" data-wiz-tab="3" role="tab" aria-selected="false" style="font-size: 12.5px;"><span class="wiz-num">3</span><span class="wiz-label d-none d-sm-inline ms-1">Dokumen</span></button>
            <button type="button" class="wiz-step-btn px-1 py-1 text-center" data-wiz-tab="4" role="tab" aria-selected="false" style="font-size: 12.5px;"><span class="wiz-num">4</span><span class="wiz-label d-none d-sm-inline ms-1">Legalitas</span></button>
            <button type="button" class="wiz-step-btn px-1 py-1 text-center" data-wiz-tab="5" role="tab" aria-selected="false" style="font-size: 12.5px;"><span class="wiz-num">5</span><span class="wiz-label d-none d-sm-inline ms-1">Komitmen</span></button>
          </div>

          <div class="wiz-panel" data-wiz-step="1">
          <fieldset>
            <legend class="fs-6 fw-bold mb-2"><span>1</span> Data Identitas Usaha</legend>
            <div class="row g-2">
              <div class="col-12 col-md-6 f">
                <label for="r-nama_pelaku" class="small fw-semibold mb-1">Nama pelaku usaha <i>*</i></label>
                <input id="r-nama_pelaku" name="nama_pelaku" value="{{ old('nama_pelaku', auth()->user()->name) }}" required autocomplete="name" class="form-control-sm @error('nama_pelaku') bad @enderror" style="min-height: 36px; font-size: 0.85rem;">
                @error('nama_pelaku')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 col-md-6 f">
                <label for="r-nama_brand" class="small fw-semibold mb-1">Nama brand <i>*</i></label>
                <input id="r-nama_brand" name="nama_brand" value="{{ old('nama_brand') }}" required class="form-control-sm @error('nama_brand') bad @enderror" style="min-height: 36px; font-size: 0.85rem;">
                @error('nama_brand')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 col-md-6 f">
                <label for="r-kecamatan" class="small fw-semibold mb-1">Kecamatan <i>*</i></label>
                <select id="r-kecamatan" name="kecamatan" required class="form-select-sm @error('kecamatan') bad @enderror" style="min-height: 36px; font-size: 0.85rem;">
                  <option value="">Pilih kecamatan</option>
                  @foreach(config('ekraf.kecamatan') as $k)<option value="{{ $k }}" @selected(old('kecamatan') === $k)>{{ $k }}</option>@endforeach
                </select>
                @error('kecamatan')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 col-md-6 f">
                <label for="r-kategori" class="small fw-semibold mb-1">Subsektor ekraf</label>
                <select id="r-kategori" name="kategori" class="form-select-sm @error('kategori') bad @enderror" style="min-height: 36px; font-size: 0.85rem;">
                  <option value="">Pilih subsektor</option>
                  @foreach(config('ekraf.subsektor') as $s)<option value="{{ $s['name'] }}" @selected(old('kategori') === $s['name'])>{{ $s['name'] }}</option>@endforeach
                </select>
                @error('kategori')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 col-md-6 f">
                <label for="r-no_wa" class="small fw-semibold mb-1">No. WhatsApp <i>*</i></label>
                <input id="r-no_wa" name="no_wa" type="tel" inputmode="tel" placeholder="08xxxxxxxxxx" value="{{ old('no_wa') }}" required autocomplete="tel" class="form-control-sm @error('no_wa') bad @enderror" style="min-height: 36px; font-size: 0.85rem;">
                @error('no_wa')<small class="err">{{ $message }}</small>@enderror
              </div>
          <div class="row g-2">
            <div class="col-6 col-sm-3">
              <label for="jam_buka_hari_1" class="small fw-semibold mb-1">Hari Mulai</label>
              <select id="jam_buka_hari_1" class="form-select-sm w-100" style="min-height: 36px; font-size: 0.85rem;">
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
                <option value="Setiap Hari">Setiap Hari</option>
              </select>
            </div>
            <div class="col-6 col-sm-3">
              <label for="jam_buka_hari_2" class="small fw-semibold mb-1">Hari Selesai</label>
              <select id="jam_buka_hari_2" class="form-select-sm w-100" style="min-height: 36px; font-size: 0.85rem;">
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
                <option value="Jumat">Jumat</option>
                <option value="Senin">Senin</option>
              </select>
            </div>
            <div class="col-6 col-sm-3">
              <label for="jam_buka_waktu_1" class="small fw-semibold mb-1">Jam Buka</label>
              <input type="time" id="jam_buka_waktu_1" value="09:00" class="form-control-sm w-100" style="min-height: 36px; font-size: 0.85rem;">
            </div>
            <div class="col-6 col-sm-3">
              <label for="jam_buka_waktu_2" class="small fw-semibold mb-1">Jam Tutup</label>
              <input type="time" id="jam_buka_waktu_2" value="17:00" class="form-control-sm w-100" style="min-height: 36px; font-size: 0.85rem;">
            </div>
          </div>
          <input type="hidden" id="r-jam_buka" name="jam_buka" value="{{ old('jam_buka') }}">
          <div class="form-text mt-1" style="font-size: 0.78rem;">Format jam operasional akan terisi otomatis berdasarkan pilihan di atas.</div>
              <div class="col-12 f">
                <label for="r-alamat" class="small fw-semibold mb-1">Alamat usaha <i>*</i></label>
                <textarea id="r-alamat" name="alamat" rows="2" required class="form-control-sm @error('alamat') bad @enderror" style="font-size: 0.85rem;">{{ old('alamat') }}</textarea>
                @error('alamat')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 f">
                <label for="r-media_sosial" class="small fw-semibold mb-1">Tautan media sosial usaha</label>
                <textarea id="r-media_sosial" name="media_sosial" rows="2" placeholder="Contoh: Instagram @namabrand" class="form-control-sm" style="font-size: 0.85rem;">{{ old('media_sosial') }}</textarea>
                @error('media_sosial')<small class="err">{{ $message }}</small>@enderror
              </div>
            </div>
          </fieldset>
          </div>

          <div class="wiz-panel" data-wiz-step="2" hidden>
          <fieldset>
            <legend class="fs-6 fw-bold mb-2"><span>2</span> Deskripsi &amp; Portofolio Usaha</legend>
            <div class="row g-2">
              <div class="col-12 f">
                <label for="r-produk" class="small fw-semibold mb-1">Produk yang diajukan <i>*</i></label>
                <textarea id="r-produk" name="produk" rows="2" required placeholder="Satu produk per baris, mis. Kopi susu, Biji kopi" class="form-control-sm @error('produk') bad @enderror" style="font-size: 0.85rem;">{{ old('produk') }}</textarea>
                @error('produk')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 f">
                <label for="r-cerita_usaha" class="small fw-semibold mb-1">Profil &amp; Nilai Tambah Usaha</label>
                <textarea id="r-cerita_usaha" name="cerita_usaha" rows="3" placeholder="Deskripsikan sejarah singkat, keunggulan bahan/desain, dll." class="form-control-sm" style="font-size: 0.85rem;">{{ old('cerita_usaha') }}</textarea>
                @error('cerita_usaha')<small class="err">{{ $message }}</small>@enderror
              </div>
            </div>
          </fieldset>
          </div>

          <div class="wiz-panel" data-wiz-step="3" hidden>
          <fieldset>
            <legend class="fs-6 fw-bold mb-2"><span>3</span> Berkas Verifikasi &amp; Dokumentasi</legend>
            <p class="hint small mb-2">Format JPG/PNG/PDF untuk KTP &amp; NIB (hanya untuk verifikasi internal kurator). Foto produk untuk kartu direktori.</p>
            <div class="row g-2">
              <div class="col-12 col-md-6 f">
                <label for="r-foto_ktp" class="small fw-semibold mb-1">Foto KTP <i>*</i></label>
                <input class="file form-control-sm @error('foto_ktp') bad @enderror" id="r-foto_ktp" type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.pdf" required style="font-size: 0.82rem;">
                @error('foto_ktp')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 col-md-6 f">
                <label for="r-foto_nib" class="small fw-semibold mb-1">Foto NIB <i>*</i></label>
                <input class="file form-control-sm @error('foto_nib') bad @enderror" id="r-foto_nib" type="file" name="foto_nib" accept=".jpg,.jpeg,.png,.pdf" required style="font-size: 0.82rem;">
                @error('foto_nib')<small class="err">{{ $message }}</small>@enderror
              </div>
              <div class="col-12 f">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                  <label for="r-foto_produk" class="small fw-semibold mb-0">Foto produk <i>*</i> <em>(1–5 foto)</em></label>
                  <span class="foto-overview-pill py-0 px-2" style="font-size: 0.78rem;" id="r-foto_produk-overview" aria-live="polite">
                    <i class="bi bi-images"></i> <b><span class="count-num">0</span> / 5</b> foto
                  </span>
                </div>
                <input class="file form-control-sm @error('foto_produk') bad @enderror" id="r-foto_produk" type="file" name="foto_produk[]" accept=".jpg,.jpeg,.png,.webp" multiple required data-max="5" style="font-size: 0.82rem;">
                <div class="previews mt-2" data-previews="r-foto_produk" aria-live="polite"></div>
                @error('foto_produk')<small class="err">{{ $message }}</small>@enderror
                @foreach($errors->get('foto_produk.*') as $msgs)@foreach($msgs as $m)<small class="err">{{ $m }}</small>@endforeach @endforeach
              </div>
            </div>
          </fieldset>
          </div>

          <div class="wiz-panel" data-wiz-step="4" hidden>
          <fieldset>
            <legend class="fs-6 fw-bold mb-2"><span>4</span> Dokumen Legalitas &amp; Sertifikasi</legend>
            <p class="hint small mb-2">Centang sertifikasi yang dimiliki dan unggah dokumen pendukung (opsional).</p>
            <div class="legal p-2 rounded-3 bg-light border mb-2">
              <div class="opt-list d-grid gap-1">
                @foreach(config('ekraf.legalitas') as $lg)
                  <label class="opt small mb-1">
                    <input type="checkbox" name="legalitas[]" value="{{ $lg }}" @checked(in_array($lg, $pilihLegal))>
                    <span>{{ $lg === 'Lainnya' ? 'Legalitas lainnya' : $lg }}</span>
                  </label>
                  <input class="file sm form-control-sm mb-1 @error('foto_legalitas.'.$lg) bad @enderror" type="file" name="foto_legalitas[{{ $lg }}]" accept=".jpg,.jpeg,.png,.pdf" aria-label="Foto {{ $lg }}" style="font-size: 0.8rem;">
                  @error('foto_legalitas.'.$lg)<small class="err">{{ $message }}</small>@enderror
                @endforeach
              </div>
            </div>
          </fieldset>
          </div>

          <div class="wiz-panel" data-wiz-step="5" hidden>
          <fieldset>
            <legend class="fs-6 fw-bold mb-2"><span>5</span> Kesiapan &amp; Komitmen Program</legend>
            <p class="hint small mb-2">Centang komitmen kesiapan mengikuti program pembinaan dan kurasi.</p>
            <div class="opt-list d-grid gap-1 mb-3">
              @foreach(config('ekraf.kesiapan') as $ks)
                <label class="opt small">
                  <input type="checkbox" name="kesiapan[]" value="{{ $ks }}" @checked(in_array($ks, $pilihSiap))>
                  <span>{{ $ks }}</span>
                </label>
              @endforeach
            </div>
            <div class="p-2 rounded-3 bg-light border small">
              <label class="opt mb-0">
                <input type="checkbox" name="setuju_data" value="1" required @checked(old('setuju_data'))>
                <span><b>Persetujuan Data (UU PDP):</b> Saya menyatakan data yang diisi benar dan sah untuk keperluan direktori serta kurasi resmi Ekraf Badung. <i>*</i></span>
              </label>
            </div>
          </fieldset>
          </div>

          <div class="reg-actions d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
            <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-wiz-prev disabled><i class="bi bi-arrow-left"></i> Sebelumnya</button>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-forest px-4" data-wiz-next>Selanjutnya <i class="bi bi-arrow-right"></i></button>
              <button type="submit" class="btn btn-sm btn-sun px-4" data-wiz-submit hidden><i class="bi bi-check2-circle"></i> Kirim Pendaftaran</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
@endguest
