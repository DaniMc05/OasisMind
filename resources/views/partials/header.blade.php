@php
    $isHome = request()->routeIs('home');
@endphp

<header id="main-header">
  <div class="header-top-row">
    <a href="{{ route('home') }}" class="logo">
      <img src="{{ asset('img/logo2.png') }}" alt="OasisMind" class="logo-img" />
      <img src="{{ asset('img/logo_palabras.png') }}" alt="OasisMind" class="nav-wordmark" />
    </a>
    <button
      type="button"
      class="nav-toggle-btn"
      aria-label="Abrir menú de navegación"
      aria-expanded="false"
      onclick="toggleMobileNav(this)"
    >
      ☰
    </button>
  </div>
  <nav class="main-nav" id="main-nav">
    <a href="{{ route('home') }}">Inicio</a>
    <a href="{{ $isHome ? '#buscador' : route('home') . '#buscador' }}">Psicólogos</a>
    <a href="{{ $isHome ? '#servicios' : route('home') . '#servicios' }}">Cómo funciona</a>
    <a href="{{ route('registro') }}">Registro</a>
  </nav>
  <div class="header-actions" id="header-actions">
    @auth
      <a href="{{ route('panel') }}" class="btn btn-outline">
        Mi panel ({{ Auth::user()->nombres }})
      </a>
      <form action="{{ route('logout') }}" method="POST" style="margin: 0">
        @csrf
        <button type="submit" class="btn btn-filled">
          Cerrar sesión
        </button>
      </form>
    @else
      <a href="{{ route('registro') }}" class="btn btn-outline">
        Registrarse
      </a>
      <a
        href="{{ $isHome ? '#login-form' : route('home') . '#login-form' }}"
        class="btn btn-filled"
      >
        Iniciar sesión
      </a>
    @endauth
  </div>
</header>
<script src="{{ asset('js/header.js') }}"></script>
