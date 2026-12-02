<footer class="app-footer">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span>© {{ date('Y') }} Komite Ekonomi Kreatif Kabupaten Badung</span>
    <div class="d-flex gap-3">
      <a href="{{ route('home') }}">Landing Page</a>
      @auth
        @if(auth()->user()->canManageAgenda())
          <a href="{{ route('agenda.index') }}">Kalender Agenda</a>
        @endif
      @endauth
    </div>
  </div>
</footer>
