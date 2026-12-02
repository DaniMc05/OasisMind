<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>OasisMind - Plataforma Integral</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}" />
  </head>
  <body>
    @include('partials.header')

    <main class="container">
      <section class="hero">
        <div class="hero-left">
          <img
            src="{{ asset('img/logo_palabras.png') }}"
            alt="OasisMind"
            class="hero-wordmark"
            id="hero-wordmark-img"
          />
          <span
            class="dash-badge badge-primary"
            style="
              margin-bottom: 1.5rem;
              padding: 0.5rem 1rem;
              font-size: 0.85rem;
            "
            >Atención psicológica en línea</span
          >
          <h1 class="hero-title">
            Tu bienestar emocional,<br /><span>en un solo lugar.</span>
          </h1>
          <p class="hero-desc">
            Agenda citas con psicólogos validados, habla con nuestro chatbot de
            apoyo, lleva tu seguimiento emocional y paga de forma segura sin
            salir de casa.
          </p>
          <div style="display: flex; gap: 1rem; flex-wrap: wrap">
            <a
              href="#buscador"
              class="btn btn-filled"
              style="padding: 1rem 2rem; font-size: 1.05rem"
            >
              Buscar psicólogo
            </a>
            <a
              href="{{ auth()->check() ? route('panel') : route('registro') }}"
              class="btn btn-outline"
              style="
                padding: 1rem 2rem;
                font-size: 1.05rem;
                background: var(--white);
              "
            >
              {{ auth()->check() ? 'Ir a mi panel' : 'Crear cuenta' }}
            </a>
          </div>
        </div>

        <div class="auth-card" id="login-form">
          @auth
            @php
                $usuarioActual = Auth::user()->loadMissing('rol');
            @endphp
            <span class="dash-badge badge-primary" style="margin-bottom: 0.8rem">
              Sesión activa · {{ ucfirst($usuarioActual->rol?->nombre ?? 'usuario') }}
            </span>
            <h3>Hola, {{ $usuarioActual->nombres }}</h3>
            <p class="subtitle">
              Has iniciado sesión con <strong>{{ $usuarioActual->correo }}</strong>
            </p>
            <a href="{{ route('panel') }}" class="btn btn-filled btn-full">
              Ir a mi panel
            </a>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-outline btn-full" style="margin-bottom: 0">
                Cerrar sesión
              </button>
            </form>
          @else
            <h3>Inicia sesión</h3>
            <p class="subtitle">Ingresa con tus credenciales registradas</p>

            @if (session('success'))
              <div class="alert-success" role="alert">
                {{ session('success') }}
              </div>
            @endif

            @if ($errors->has('login') || $errors->has('correo') || $errors->has('contrasena'))
              <div class="alert-error" role="alert">
                {{ $errors->first('login') ?: $errors->first('correo') ?: $errors->first('contrasena') }}
              </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
              @csrf
              <div class="input-group">
                <label for="correo">Correo electrónico</label>
                <input
                  type="email"
                  id="correo"
                  name="correo"
                  value="{{ old('correo') }}"
                  placeholder="ejemplo@correo.com"
                  required
                />
              </div>
              <div class="input-group">
                <label for="login-pass">Contraseña</label>
                <div class="password-wrapper">
                  <input
                    type="password"
                    id="login-pass"
                    name="contrasena"
                    placeholder="••••••••"
                    required
                  />
                  <span
                    class="toggle-eye"
                    onclick="togglePassword('login-pass', this)"
                  >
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
                      <path
                        d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"
                      ></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </span>
                </div>
              </div>
              <div style="text-align: right; margin-bottom: 1.5rem">
                <a
                  href="{{ route('registro') }}"
                  style="
                    font-size: 0.85rem;
                    color: var(--primary);
                    font-weight: 700;
                  "
                  >¿Necesitas una cuenta nueva?</a
                >
              </div>

              <button type="submit" class="btn btn-filled btn-full">
                Iniciar sesión
              </button>
            </form>

            <p style="text-align: center; font-size: 0.9rem; margin-top: 1.2rem">
              ¿Nuevo aquí?
              <a
                href="{{ route('registro') }}"
                style="color: var(--primary); font-weight: 800"
                >Crear cuenta</a
              >
            </p>
          @endauth
        </div>
      </section>

      <section class="search-container" id="buscador">
        <h2 class="section-title">Encuentra a tu psicólogo</h2>
        <form
          class="search-grid"
          id="search-psychologist-form"
          action="{{ route('home') }}#buscador"
          method="GET"
        >
          <input type="hidden" name="buscar" value="1" />
          <select name="id_especialidad">
            <option value="">Todas las especialidades</option>
            @foreach ($especialidades as $especialidad)
              <option
                value="{{ $especialidad->id_especialidad }}"
                {{ (string) $filtros['id_especialidad'] === (string) $especialidad->id_especialidad ? 'selected' : '' }}
              >
                {{ $especialidad->nombre }}
              </option>
            @endforeach
          </select>
          <select name="dia_semana">
            <option value="">Cualquier día</option>
            @foreach ([
              'lunes' => 'Lunes',
              'martes' => 'Martes',
              'miercoles' => 'Miércoles',
              'jueves' => 'Jueves',
              'viernes' => 'Viernes',
              'sabado' => 'Sábado',
              'domingo' => 'Domingo',
            ] as $clave => $etiqueta)
              <option value="{{ $clave }}" {{ $filtros['dia_semana'] === $clave ? 'selected' : '' }}>
                {{ $etiqueta }}
              </option>
            @endforeach
          </select>
          <select name="franja_horaria">
            <option value="">Cualquier franja</option>
            <option value="manana" {{ $filtros['franja_horaria'] === 'manana' ? 'selected' : '' }}>
              Mañana (08:00 - 12:00)
            </option>
            <option value="tarde" {{ $filtros['franja_horaria'] === 'tarde' ? 'selected' : '' }}>
              Tarde (12:00 - 17:00)
            </option>
            <option value="noche" {{ $filtros['franja_horaria'] === 'noche' ? 'selected' : '' }}>
              Noche (17:00 - 21:00)
            </option>
          </select>
          <button type="submit" class="btn btn-filled">Buscar</button>
        </form>

        @if ($busquedaRealizada)
          <div class="search-results">
            <div class="search-results-header">
              <span>
                {{ $psicologos->count() }} {{ $psicologos->count() === 1 ? 'psicólogo encontrado' : 'psicólogos encontrados' }}
              </span>
              <a href="{{ route('home') }}#buscador" class="clear-filters-link">Limpiar filtros</a>
            </div>

            @if ($psicologos->isEmpty())
              <div class="empty-results">
                No encontramos psicólogos activos con esos filtros en este momento.
              </div>
            @else
              <div class="psychologists-grid">
                @foreach ($psicologos as $psicologo)
                  <div class="psychologist-card">
                    <div class="psychologist-header">
                      <h4>
                        {{ $psicologo->usuario->nombres }} {{ $psicologo->usuario->apellidos }}
                      </h4>
                      <span class="dash-badge badge-primary">TP: {{ $psicologo->tarjeta_profesional }}</span>
                    </div>
                    <p class="psychologist-exp">
                      {{ $psicologo->experiencia ?: 'Profesional verificado en OasisMind.' }}
                    </p>
                    @if ($psicologo->especialidades->isNotEmpty())
                      <div class="psychologist-tags">
                        @foreach ($psicologo->especialidades as $esp)
                          <span class="tag-pill">{{ $esp->nombre }}</span>
                        @endforeach
                      </div>
                    @endif
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        @endif
      </section>

      <section id="servicios">
        <h2 class="section-title">Todo lo que puedes hacer</h2>
        <div class="features-grid">
          <div class="feature-card">
            <div
              class="feature-icon"
              style="background: #e6f2f1; color: #34827a"
            >
              📅
            </div>
            <h4>Citas</h4>
            <p>Buscar, solicitar, consultar y reprogramar</p>
          </div>
          <div class="feature-card">
            <div
              class="feature-icon"
              style="background: #e0e7ff; color: #4f46e5"
            >
              🤖
            </div>
            <h4>Chatbot IA</h4>
            <p>Apoyo 24/7: inicia, consulta y finaliza chats</p>
          </div>
          <div class="feature-card">
            <div
              class="feature-icon"
              style="background: #dcfce7; color: #16a34a"
            >
              📈
            </div>
            <h4>Seguimiento</h4>
            <p>Registra tu evolución emocional</p>
          </div>
          <div class="feature-card">
            <div
              class="feature-icon"
              style="background: #dbeafe; color: #2563eb"
            >
              📋
            </div>
            <h4>Historial</h4>
            <p>Observaciones, evolución y documentos</p>
          </div>
          <div class="feature-card">
            <div
              class="feature-icon"
              style="background: #ffedd5; color: #ea580c"
            >
              📝
            </div>
            <h4>Diagnóstico</h4>
            <p>Evaluación clínica y resultados</p>
          </div>
          <div class="feature-card">
            <div
              class="feature-icon"
              style="background: #fee2e2; color: #dc2626"
            >
              💳
            </div>
            <h4>Pagos</h4>
            <p>Tarjeta, PSE, transferencia y comprobantes</p>
          </div>
        </div>
      </section>
    </main>

    <script src="{{ asset('js/index.js') }}"></script>
  </body>
</html>
