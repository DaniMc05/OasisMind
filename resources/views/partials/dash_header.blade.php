<header class="dash-header">
  <div class="dash-header-left">
    <h2>{{ $titulo }}</h2>
    <p>{{ $subtitulo }}</p>
  </div>
  <div class="dash-header-right">
    <input
      type="text"
      class="dash-search"
      placeholder="{{ $placeholderBusqueda ?? 'Buscar en la plataforma...' }}"
    />
    <div class="user-icons">
      <div class="icon-circle notify" title="Notificaciones">
        <svg
          viewBox="0 0 24 24"
          width="20"
          height="20"
          stroke="currentColor"
          stroke-width="2"
          fill="none"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        @if (($totalNotificaciones ?? 0) > 0)
          <span class="notify-badge">{{ $totalNotificaciones }}</span>
        @endif
      </div>
      <div class="icon-circle profile" title="{{ $usuario->nombres }} {{ $usuario->apellidos }}">
        {{ mb_strtoupper(mb_substr($usuario->nombres, 0, 1)) }}
      </div>
    </div>
  </div>
</header>

@if (session('success'))
  <div class="alert-success" role="alert">
    {{ session('success') }}
  </div>
@endif

@if (session('error'))
  <div class="alert-error" role="alert">
    {{ session('error') }}
  </div>
@endif

@if ($errors->any())
  <div class="alert-error" role="alert">
    {{ $errors->first() }}
  </div>
@endif
