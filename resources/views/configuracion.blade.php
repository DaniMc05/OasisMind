<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Configuración de Cuenta - OasisMind</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div id="config-dashboard" class="dashboard-layout">
      <aside class="sidebar">
        <div class="sidebar-brand">
          <img src="{{ asset('img/logo2.png') }}" alt="OasisMind" class="sidebar-logo-img" />
          <img src="{{ asset('img/logo_palabras.png') }}" alt="OasisMind" class="sidebar-wordmark" />
        </div>
        <div class="sidebar-subtitle">
          {{ mb_strtoupper($usuario->rol?->nombre ?? 'USUARIO') }}
        </div>
        <ul class="sidebar-menu">
          <li>
            <a href="{{ route('panel') }}" style="display: flex; align-items: center; gap: 0.75rem; width: 100%">
              <div class="dot-icon"></div>
              Volver a mi panel
            </a>
          </li>
          <li class="active">
            <div class="dot-icon"></div>
            Configuración
          </li>
        </ul>
        @include('partials.dash_logout')
      </aside>

      <main class="dash-main">
        @include('partials.dash_header', [
          'titulo' => 'Configuración de perfil',
          'subtitulo' => 'Actualiza tus datos, foto de perfil, contraseña o elimina tu cuenta',
          'totalNotificaciones' => 0,
        ])

        <div class="dash-card" style="margin-bottom: 1.5rem">
          <div class="card-header">
            <div class="card-title">
              <div class="title-dot" style="background-color: var(--primary)"></div>
              Editar información personal
            </div>
            <span class="dash-badge badge-primary">
              Documento: {{ $usuario->documento }}
            </span>
          </div>

          @php
              $avatarUrl = $usuario->avatarUrl();
          @endphp

          <form action="{{ route('configuracion.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="config-avatar-preview">
              <div class="config-avatar-circle">
                @if ($avatarUrl)
                  <img src="{{ $avatarUrl }}" alt="{{ $usuario->nombres }}" />
                @else
                  {{ mb_strtoupper(mb_substr($usuario->nombres, 0, 1)) }}
                @endif
              </div>
              <div style="flex: 1; min-width: 220px">
                <div class="input-group" style="margin-bottom: 0.5rem">
                  <label for="avatar">Foto de perfil (JPG, PNG o WEBP, máx. 2 MB)</label>
                  <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp" />
                </div>
                @if ($avatarUrl)
                  <label style="display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.84rem; color: #b91c1c; font-weight: 600; cursor: pointer">
                    <input type="checkbox" name="quitar_avatar" value="1" style="width: auto" />
                    <span>Quitar foto actual</span>
                  </label>
                @endif
              </div>
            </div>

            <div class="form-grid-2">
              <div class="input-group">
                <label for="nombres">Nombres</label>
                <input
                  type="text"
                  id="nombres"
                  name="nombres"
                  value="{{ old('nombres', $usuario->nombres) }}"
                  required
                />
              </div>
              <div class="input-group">
                <label for="apellidos">Apellidos</label>
                <input
                  type="text"
                  id="apellidos"
                  name="apellidos"
                  value="{{ old('apellidos', $usuario->apellidos) }}"
                  required
                />
              </div>
            </div>

            <div class="form-grid-3">
              <div class="input-group">
                <label for="correo">Correo electrónico</label>
                <input
                  type="email"
                  id="correo"
                  name="correo"
                  value="{{ old('correo', $usuario->correo) }}"
                  required
                />
              </div>
              <div class="input-group">
                <label for="telefono">Teléfono / Celular</label>
                <input
                  type="tel"
                  id="telefono"
                  name="telefono"
                  value="{{ old('telefono', $usuario->telefono) }}"
                  placeholder="Número de contacto"
                />
              </div>
              <div class="input-group">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input
                  type="date"
                  id="fecha_nacimiento"
                  name="fecha_nacimiento"
                  value="{{ old('fecha_nacimiento', $usuario->fecha_nacimiento?->format('Y-m-d')) }}"
                />
              </div>
            </div>

            @if ($usuario->psicologo)
              <div class="form-grid-1-2">
                <div class="input-group">
                  <label>Tarjeta profesional</label>
                  <input type="text" value="{{ $usuario->psicologo->tarjeta_profesional }}" disabled />
                </div>
                <div class="input-group">
                  <label for="experiencia">Experiencia y enfoque clínico</label>
                  <textarea id="experiencia" name="experiencia" rows="2">{{ old('experiencia', $usuario->psicologo->experiencia) }}</textarea>
                </div>
              </div>

              <div class="input-group">
                <label>Especialidades</label>
                <div style="display: flex; flex-wrap: wrap; gap: 0.85rem">
                  @php
                      $misEsp = old('especialidades', $usuario->psicologo->especialidades->pluck('id_especialidad')->all());
                  @endphp
                  @foreach ($especialidades as $esp)
                    <label style="display: inline-flex; align-items: center; gap: 0.45rem; margin: 0; cursor: pointer">
                      <input
                        type="checkbox"
                        name="especialidades[]"
                        value="{{ $esp->id_especialidad }}"
                        {{ in_array($esp->id_especialidad, $misEsp) ? 'checked' : '' }}
                        style="width: auto"
                      />
                      <span>{{ $esp->nombre }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
            @endif

            <div class="form-grid-2">
              <div class="input-group">
                <label for="contrasena_nueva">Nueva contraseña (opcional)</label>
                <input
                  type="password"
                  id="contrasena_nueva"
                  name="contrasena_nueva"
                  placeholder="Mínimo 8 caracteres"
                  minlength="8"
                />
              </div>
              <div class="input-group">
                <label for="contrasena_nueva_confirmation">Confirmar nueva contraseña</label>
                <input
                  type="password"
                  id="contrasena_nueva_confirmation"
                  name="contrasena_nueva_confirmation"
                  placeholder="Repite la nueva contraseña"
                  minlength="8"
                />
              </div>
            </div>

            <button type="submit" class="btn btn-filled">
              Guardar cambios
            </button>
          </form>
        </div>

        @include('partials.dash_eliminar_cuenta')
      </main>
    </div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
  </body>
</html>
