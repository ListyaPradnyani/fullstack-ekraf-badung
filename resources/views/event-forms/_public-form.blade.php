@php
  $agenda = $agenda ?? $eventForm->agenda;
  $umkms = $umkms ?? (auth()->user() ? auth()->user()->umkms()->approved()->orderBy('nama_brand')->get() : collect());
  $authUser = auth()->user();
  $isAdminPreview = $authUser?->isAdmin() ?? false;
  $approvedUmkms = $umkms;
  $errorKeys = $errors->any() ? array_keys($errors->toArray()) : [];
  $initialStep = collect($errorKeys)->contains(fn ($key) => str_starts_with($key, 'answers.')) ? 3 : 1;
@endphp

@if($errors->any())
  <div class="alert alert-danger mx-4 mt-4 mb-0 rounded-3">
    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Perhatian:</div>
    <ul class="mb-0 small ps-3">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="event-stepper-wrap" data-event-stepper data-initial-step="{{ $initialStep }}">
  <ol class="event-stepper" aria-label="Tahap pendaftaran">
    <li class="event-step is-active" data-step-tab="1" aria-current="step"><span class="event-step-num">1</span><span class="event-step-label">Data Pendaftar</span></li>
    <li class="event-step" data-step-tab="2"><span class="event-step-num">2</span><span class="event-step-label">Ketentuan UMKM</span></li>
    <li class="event-step" data-step-tab="3"><span class="event-step-num">3</span><span class="event-step-label">Formulir Event</span></li>
  </ol>
  <div class="event-stepper-bar" aria-hidden="true"><span data-stepper-fill></span></div>

  <form method="POST" action="{{ $isAdminPreview ? '#' : route('event-forms.store', $eventForm) }}" class="event-form-public event-step-form p-4" enctype="multipart/form-data" novalidate data-step-form>
    @csrf

    <div class="event-form-step is-active" data-step="1">
      @if($isAdminPreview)
        <div class="alert alert-success-subtle border-0 small d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 rounded-3">
          <span><i class="bi bi-shield-check me-1"></i> Mode Admin: Anda dapat menguji pratinjau form ini.</span>
          <a href="{{ route('admin.event-forms.edit', $eventForm) }}" class="btn btn-xs btn-outline-success bg-white">Edit Form</a>
        </div>
      @endif

      <div class="event-form-section-title d-flex align-items-center gap-2 mb-3">
        <span class="badge bg-success rounded-circle p-2">01</span>
        <div>
          <h2 class="h5 mb-0 fw-bold">{{ $authUser && ! $isAdminPreview ? 'Pilih UMKM Terdaftar' : 'Daftarkan UMKM (Tanpa Login)' }}</h2>
          <p class="small text-muted mb-0">
            @if($isAdminPreview)
              Pilih UMKM untuk simulasi pengisian formulir.
            @elseif($authUser)
              Pilih UMKM milik akun Anda yang sudah disetujui untuk mengikuti {{ $agenda->nama }}.
            @else
              Isi data UMKM / pendaftar untuk {{ $agenda->nama }}. Tidak perlu membuat akun terlebih dahulu.
            @endif
          </p>
        </div>
      </div>

      @if($isAdminPreview)
        <label class="form-label req" for="event-umkm">Pilih UMKM</label>
        <select id="event-umkm" name="umkm_id" class="form-select form-select-lg" required>
          <option value="">Pilih UMKM (Simulasi)</option>
          @foreach(\App\Models\Umkm::where('status', 'approved')->limit(20)->get() as $u)
            <option value="{{ $u->id }}">{{ $u->nama_brand }} — {{ $u->nama_pelaku }}</option>
          @endforeach
        </select>
      @elseif($authUser)
        @if($approvedUmkms->isNotEmpty())
          <label class="form-label req" for="event-umkm">UMKM Anda yang Disetujui</label>
          <select id="event-umkm" name="umkm_id" class="form-select form-select-lg @error('umkm_id') is-invalid @enderror" required>
            <option value="">— Pilih UMKM —</option>
            @foreach($approvedUmkms as $umkm)
              <option value="{{ $umkm->id }}" @selected(old('umkm_id') == $umkm->id)>{{ $umkm->nama_brand }} ({{ $umkm->nama_pelaku }} - Kec. {{ $umkm->kecamatan }})</option>
            @endforeach
          </select>
          @error('umkm_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          <div class="form-text mt-1"><i class="bi bi-info-circle text-success me-1"></i> Hanya UMKM berstatus <b>Disetujui</b> yang dapat dipilih.</div>
        @else
          <div class="alert alert-warning mb-0">
            <h4 class="h6 fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Belum ada UMKM yang disetujui</h4>
            <p class="small mb-2">Anda memerlukan profil UMKM yang telah disetujui admin untuk mendaftar event ini.</p>
            <a href="{{ route('umkm.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i> Daftarkan UMKM Baru</a>
          </div>
          <input type="hidden" name="umkm_id" value="">
        @endif
      @else
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label req fw-semibold">Tipe Pendaftar</label>
            <div class="d-flex flex-wrap gap-4">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="applicant_type" id="type_pelaku" value="pelaku_usaha" @checked(old('applicant_type', 'pelaku_usaha') === 'pelaku_usaha') required>
                <label class="form-check-label fw-medium" for="type_pelaku">Pelaku Usaha / UMKM</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="applicant_type" id="type_komunitas" value="komunitas" @checked(old('applicant_type') === 'komunitas') required>
                <label class="form-check-label fw-medium" for="type_komunitas">Komunitas / Perorangan</label>
              </div>
            </div>
            @error('applicant_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          </div>

          <div class="col-md-6">
            <label for="applicant_name" class="form-label req fw-semibold">Nama Lengkap / Nama UMKM</label>
            <input id="applicant_name" type="text" name="applicant_name" value="{{ old('applicant_name') }}" class="form-control @error('applicant_name') is-invalid @enderror" placeholder="Contoh: I Wayan Sudiana / Warung Bu Made" required>
            @error('applicant_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="col-md-6">
            <label for="applicant_email" class="form-label req fw-semibold">Email Aktif</label>
            <input id="applicant_email" type="email" name="applicant_email" value="{{ old('applicant_email') }}" class="form-control @error('applicant_email') is-invalid @enderror" placeholder="nama@email.com" required>
            <div class="form-text small">Email ini akan digunakan untuk pengaktifan akun otomatis jika lolos kurasi.</div>
            @error('applicant_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="col-md-6">
            <label for="applicant_phone" class="form-label req fw-semibold">Nomor WhatsApp Aktif</label>
            <input id="applicant_phone" type="tel" inputmode="tel" name="applicant_phone" value="{{ old('applicant_phone') }}" class="form-control @error('applicant_phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
            @error('applicant_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      @endif

      <div class="event-step-actions d-flex justify-content-end pt-3 mt-4 border-top">
        <button type="button" class="btn btn-primary btn-lg px-4" data-step-next>
          Lanjut ke Ketentuan <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>
    </div>

    <div class="event-form-step" data-step="2" hidden>
      <div class="event-form-section-title d-flex align-items-center gap-2 mb-3">
        <span class="badge bg-success rounded-circle p-2">02</span>
        <div>
          <h2 class="h5 mb-0 fw-bold">Ketentuan UMKM — {{ $agenda->nama }}</h2>
          <p class="small text-muted mb-0">Baca dan pahami ketentuan berikut sebelum mengisi formulir {{ $eventForm->title }}.</p>
        </div>
      </div>

      <ol class="event-ketentuan-list event-step-ketentuan">
        @foreach($agenda->ketentuanUmkmList() as $ketentuan)
          <li><span class="event-ketentuan-icon"><i class="bi bi-check-lg"></i></span><span>{{ $ketentuan }}</span></li>
        @endforeach
      </ol>

      <div class="form-check event-step-agree mt-4 p-3 rounded-3 border bg-light-subtle">
        <input class="form-check-input" type="checkbox" id="ketentuan_agree" required>
        <label class="form-check-label small fw-semibold" for="ketentuan_agree">
          Saya telah membaca dan menyetujui ketentuan UMKM untuk kegiatan {{ $agenda->nama }} ini.
        </label>
      </div>

      <div class="event-step-actions d-flex justify-content-between gap-2 pt-3 mt-4 border-top">
        <button type="button" class="btn btn-outline-secondary px-4" data-step-prev><i class="bi bi-arrow-left me-1"></i> Kembali</button>
        <button type="button" class="btn btn-primary btn-lg px-4" data-step-next>
          Lanjut Isi Formulir <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>
    </div>

    <div class="event-form-step" data-step="3" hidden>
      @include('event-forms._fields', ['eventForm' => $eventForm, 'sectionNumber' => '03'])

      <div class="event-step-actions d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top">
        <button type="button" class="btn btn-outline-secondary px-4" data-step-prev><i class="bi bi-arrow-left me-1"></i> Kembali</button>
        @if($isAdminPreview)
          <button type="button" class="btn btn-success btn-lg px-5" onclick="alert('Simulasi pengiriman berhasil!')"><i class="bi bi-check2-all me-1"></i> Simulasi Kirim</button>
        @else
          <button type="submit" class="btn btn-primary btn-lg px-5"><i class="bi bi-send me-1"></i> Kirim Pendaftaran</button>
        @endif
      </div>
    </div>
  </form>
</div>

<script>
  (function () {
    document.querySelectorAll('[data-event-stepper]').forEach(function (wrap) {
      const steps = [...wrap.querySelectorAll('[data-step]')];
      const tabs = [...wrap.querySelectorAll('[data-step-tab]')];
      const fill = wrap.querySelector('[data-stepper-fill]');
      const form = wrap.querySelector('[data-step-form]');
      let current = 1;

      function show(step, focusFirst) {
        current = Math.min(Math.max(step, 1), steps.length);
        steps.forEach(function (panel) {
          const active = Number(panel.dataset.step) === current;
          panel.hidden = !active;
          panel.classList.toggle('is-active', active);
        });
        tabs.forEach(function (tab) {
          const active = Number(tab.dataset.stepTab) <= current;
          tab.classList.toggle('is-active', Number(tab.dataset.stepTab) === current);
          tab.classList.toggle('is-done', Number(tab.dataset.stepTab) < current);
          if (Number(tab.dataset.stepTab) === current) tab.setAttribute('aria-current', 'step');
          else tab.removeAttribute('aria-current');
        });
        if (fill) fill.style.width = ((current / steps.length) * 100) + '%';
        if (focusFirst) {
          wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
          const firstInvalid = steps[current - 1].querySelector('.is-invalid, .text-danger');
          if (firstInvalid) firstInvalid.focus?.({ preventScroll: true });
        }
      }

      function validateStep(step) {
        const panel = steps[step - 1];
        const controls = [...panel.querySelectorAll('input, select, textarea')].filter(function (el) {
          return !el.disabled && el.type !== 'hidden' && el.willValidate;
        });
        for (const control of controls) {
          if (!control.checkValidity()) {
            control.classList.add('is-invalid');
            control.reportValidity();
            return false;
          }
          control.classList.remove('is-invalid');
        }
        return true;
      }

      wrap.querySelectorAll('[data-step-next]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (validateStep(current)) show(current + 1, true);
        });
      });
      wrap.querySelectorAll('[data-step-prev]').forEach(function (btn) {
        btn.addEventListener('click', function () { show(current - 1, true); });
      });
      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const target = Number(tab.dataset.stepTab);
          if (target <= current || validateStep(current)) show(target, true);
        });
      });
      form?.addEventListener('submit', function (e) {
        if (!validateStep(current)) {
          e.preventDefault();
          return;
        }
        for (let i = 1; i <= steps.length; i++) {
          if (!validateStep(i)) {
            e.preventDefault();
            show(i, true);
            return;
          }
        }
      });

      show(Number(wrap.dataset.initialStep || 1), false);
    });
  })();
</script>
