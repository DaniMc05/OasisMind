<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel de Administrador - OasisMind</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div
      id="admin-dashboard"
      class="dashboard-layout"
      data-dashboard-prefix="admin"
      data-initial-tab="{{ session('tab', 'inicio') }}"
    >
      <aside class="sidebar">
        <div class="sidebar-brand">
          <img src="{{ asset('img/logo2.png') }}" alt="OasisMind" class="sidebar-logo-img" />
          <img src="{{ asset('img/logo_palabras.png') }}" alt="OasisMind" class="sidebar-wordmark" />
        </div>
        <div class="sidebar-subtitle" style="color: var(--light-blue)">
          ADMINISTRADOR
        </div>
        <ul class="sidebar-menu" id="admin-menu">
          <li class="active" data-tab="inicio" onclick="switchAdminTab('inicio', this)">
            <div class="dot-icon"></div>
            Inicio
          </li>
          <li data-tab="usuarios" onclick="switchAdminTab('usuarios', this)">
            <div class="dot-icon"></div>
            Usuarios y roles
          </li>
          <li data-tab="psicologos" onclick="switchAdminTab('psicologos', this)">
            <div class="dot-icon"></div>
            Validar psicólogos
          </li>
          <li data-tab="especialidades" onclick="switchAdminTab('especialidades', this)">
            <div class="dot-icon"></div>
            Especialidades
          </li>
          <li data-tab="pagos" onclick="switchAdminTab('pagos', this)">
            <div class="dot-icon"></div>
            Pagos
          </li>
          <li data-tab="notificaciones" onclick="switchAdminTab('notificaciones', this)">
            <div class="dot-icon"></div>
            Notificaciones
          </li>
        </ul>
        @include('partials.dash_logout')
      </aside>

      <main class="dash-main">
        @include('partials.dash_header', [
          'titulo' => 'Panel de Administración',
          'subtitulo' => 'Control de usuarios, validación profesional, pagos y sistema',
          'totalNotificaciones' => $notificaciones->count(),
        ])

        <div id="admin-inicio" class="dash-content-section active">
          <div class="dash-grid dash-grid-4" style="margin-bottom: 2rem">
            <div class="dash-card" style="padding: 1.8rem">
              <div id="stat-usuarios" style="font-size: 2.2rem; font-weight: 800; color: var(--primary); line-height: 1">
                {{ $stats['usuarios_activos'] }}
              </div>
              <div style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.4rem; font-weight: 600">
                Usuarios activos
              </div>
            </div>
            <div class="dash-card" style="padding: 1.8rem">
              <div id="stat-citas" style="font-size: 2.2rem; font-weight: 800; color: var(--light-blue); line-height: 1">
                {{ $stats['citas_registradas'] }}
              </div>
              <div style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.4rem; font-weight: 600">
                Citas registradas
              </div>
            </div>
            <div class="dash-card" style="padding: 1.8rem">
              <div id="stat-pagos" style="font-size: 2.2rem; font-weight: 800; color: var(--green-btn); line-height: 1">
                $ {{ number_format($stats['pagos_aprobados'], 0, ',', '.') }}
              </div>
              <div style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.4rem; font-weight: 600">
                Pagos aprobados
              </div>
            </div>
            <div class="dash-card" style="padding: 1.8rem">
              <div id="stat-pendientes" style="font-size: 2.2rem; font-weight: 800; color: var(--orange-btn); line-height: 1">
                {{ $stats['psicologos_pendientes'] }}
              </div>
              <div style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.4rem; font-weight: 600">
                Psicólogos pendientes
              </div>
            </div>
          </div>

          <div class="dash-grid dash-grid-3">
            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--green-btn)"></div>
                  Usuarios y Roles
                </div>
              </div>
              <ul class="dash-list" style="font-size: 0.86rem">
                <li>Gestionar cuentas (activo, inactivo, bloqueado)</li>
                <li>Asignar roles y permisos granulares</li>
                <li>Consultar datos de registro y documento</li>
              </ul>
              <button
                type="button"
                class="btn btn-filled btn-sm"
                style="background-color: var(--green-btn); border: none; margin-top: auto; width: 100%"
                onclick="switchAdminTab('usuarios', document.querySelectorAll('#admin-menu li')[1])"
              >
                Gestionar usuarios
              </button>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--orange-btn)"></div>
                  Validar Psicólogos
                </div>
              </div>
              <ul class="dash-list" style="font-size: 0.86rem">
                <li>Verificar tarjeta profesional y experiencia</li>
                <li>Actualizar estado: activo, inactivo, pendiente</li>
                <li>Vincular especialidades profesionales</li>
              </ul>
              <button
                type="button"
                class="btn btn-filled btn-sm"
                style="background-color: var(--orange-btn); border: none; margin-top: auto; width: 100%"
                onclick="switchAdminTab('psicologos', document.querySelectorAll('#admin-menu li')[2])"
              >
                Revisar solicitudes
              </button>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--red-btn)"></div>
                  Pagos y Transacciones
                </div>
              </div>
              <ul class="dash-list" style="font-size: 0.86rem">
                <li>Auditar pagos por cita y usuario</li>
                <li>Actualizar estado (aprobado, rechazado, reembolsado)</li>
                <li>Verificar referencias y métodos de pago</li>
              </ul>
              <button
                type="button"
                class="btn btn-filled btn-sm"
                style="background-color: var(--red-btn); border: none; margin-top: auto; width: 100%"
                onclick="switchAdminTab('pagos', document.querySelectorAll('#admin-menu li')[4])"
              >
                Gestionar pagos
              </button>
            </div>
          </div>

          @include('partials.dash_eliminar_cuenta')
        </div>

        <div id="admin-usuarios" class="dash-content-section">
          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Gestión de Usuarios y Roles
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nombres y Apellidos</th>
                    <th>Documento</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-usuarios-admin">
                  @forelse ($usuarios as $u)
                    <tr>
                      <td>{{ $u->id_usuario }}</td>
                      <td>{{ $u->nombres }} {{ $u->apellidos }}</td>
                      <td>{{ $u->documento }}</td>
                      <td>{{ $u->correo }}</td>
                      <td>{{ ucfirst($u->rol?->nombre ?? '-') }}</td>
                      <td>
                        <span class="dash-badge {{ $u->estado === 'activo' ? 'badge-green' : 'badge-red' }}">
                          {{ ucfirst($u->estado) }}
                        </span>
                      </td>
                      <td>
                        <form action="{{ route('admin.usuarios.update', $u) }}" method="POST" class="inline-action-form">
                          @csrf
                          @method('PATCH')
                          <select name="id_rol" class="inline-select">
                            @foreach ($roles as $rol)
                              <option value="{{ $rol->id_rol }}" {{ $u->id_rol === $rol->id_rol ? 'selected' : '' }}>
                                {{ ucfirst($rol->nombre) }}
                              </option>
                            @endforeach
                          </select>
                          <select name="estado" class="inline-select">
                            @foreach (['activo', 'inactivo', 'bloqueado'] as $est)
                              <option value="{{ $est }}" {{ $u->estado === $est ? 'selected' : '' }}>
                                {{ ucfirst($est) }}
                              </option>
                            @endforeach
                          </select>
                          <button type="submit" class="btn btn-filled btn-sm">Guardar</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="7">No hay usuarios registrados.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="admin-psicologos" class="dash-content-section">
          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--orange-btn)"></div>
                Validación Profesional de Psicólogos
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID Psicólogo</th>
                    <th>Profesional</th>
                    <th>Tarjeta Profesional</th>
                    <th>Experiencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-psicologos-admin">
                  @forelse ($psicologos as $p)
                    <tr>
                      <td>{{ $p->id_psicologo }}</td>
                      <td>{{ $p->usuario?->nombres }} {{ $p->usuario?->apellidos }}</td>
                      <td>{{ $p->tarjeta_profesional }}</td>
                      <td>{{ $p->experiencia ?: 'Sin descripción' }}</td>
                      <td>
                        <span class="dash-badge {{ $p->estado === 'activo' ? 'badge-green' : ($p->estado === 'pendiente' ? 'badge-orange' : 'badge-red') }}">
                          {{ ucfirst($p->estado) }}
                        </span>
                      </td>
                      <td>
                        <form action="{{ route('admin.psicologos.update', $p) }}" method="POST" class="inline-action-form">
                          @csrf
                          @method('PATCH')
                          <select name="estado" class="inline-select">
                            @foreach (['pendiente', 'activo', 'inactivo'] as $est)
                              <option value="{{ $est }}" {{ $p->estado === $est ? 'selected' : '' }}>
                                {{ ucfirst($est) }}
                              </option>
                            @endforeach
                          </select>
                          <button type="submit" class="btn btn-filled btn-sm">Actualizar</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="6">No hay psicólogos registrados.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="admin-especialidades" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--light-blue)"></div>
                Registrar nueva especialidad
              </div>
            </div>
            <form action="{{ route('admin.especialidades.store') }}" method="POST">
              @csrf
              <div class="form-grid-1-2">
                <div class="input-group">
                  <label for="nombre_esp">Nombre de la especialidad</label>
                  <input type="text" id="nombre_esp" name="nombre" placeholder="Ej: Terapia Cognitivo-Conductual" required />
                </div>
                <div class="input-group">
                  <label for="desc_esp">Descripción</label>
                  <input type="text" id="desc_esp" name="descripcion" placeholder="Breve descripción del área clínica" />
                </div>
              </div>
              <button type="submit" class="btn btn-filled">Agregar especialidad</button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Especialidades registradas
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-especialidades-admin">
                  @forelse ($especialidades as $esp)
                    <tr>
                      <td>{{ $esp->id_especialidad }}</td>
                      <td>{{ $esp->nombre }}</td>
                      <td>{{ $esp->descripcion ?: '-' }}</td>
                      <td>
                        <form action="{{ route('admin.especialidades.destroy', $esp) }}" method="POST" class="inline-action-form">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-outline btn-sm" style="color: var(--red-btn); border-color: var(--red-btn)">
                            Eliminar
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="4">No hay especialidades registradas.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="admin-pagos" class="dash-content-section">
          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--green-btn)"></div>
                Control de Pagos y Reembolsos
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID Pago</th>
                    <th>Usuario</th>
                    <th>ID Cita</th>
                    <th>Monto</th>
                    <th>Método</th>
                    <th>Referencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-pagos-admin">
                  @forelse ($pagos as $pago)
                    <tr>
                      <td>{{ $pago->id_pago }}</td>
                      <td>{{ $pago->usuario?->nombres }} {{ $pago->usuario?->apellidos }}</td>
                      <td>#{{ $pago->id_cita }}</td>
                      <td>$ {{ number_format((float) $pago->monto, 2, ',', '.') }}</td>
                      <td>{{ strtoupper($pago->metodo_pago) }}</td>
                      <td>{{ $pago->referencia ?: '-' }}</td>
                      <td>
                        <span class="dash-badge badge-primary">{{ ucfirst($pago->estado) }}</span>
                      </td>
                      <td>
                        <form action="{{ route('admin.pagos.update', $pago) }}" method="POST" class="inline-action-form">
                          @csrf
                          @method('PATCH')
                          <select name="estado" class="inline-select">
                            @foreach (['pendiente', 'aprobado', 'rechazado', 'reembolsado'] as $est)
                              <option value="{{ $est }}" {{ $pago->estado === $est ? 'selected' : '' }}>
                                {{ ucfirst($est) }}
                              </option>
                            @endforeach
                          </select>
                          <button type="submit" class="btn btn-filled btn-sm">Guardar</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="8">No hay pagos registrados.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="admin-notificaciones" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--purple-btn)"></div>
                Enviar notificación a usuario
              </div>
            </div>
            <form action="{{ route('admin.notificaciones.store') }}" method="POST">
              @csrf
              <div class="form-grid-3">
                <div class="input-group">
                  <label for="notif_id_usuario">Usuario destino</label>
                  <select id="notif_id_usuario" name="id_usuario" required>
                    <option value="">Selecciona usuario</option>
                    @foreach ($usuarios as $u)
                      <option value="{{ $u->id_usuario }}">
                        {{ $u->nombres }} {{ $u->apellidos }} ({{ $u->correo }})
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="input-group">
                  <label for="notif_titulo">Título</label>
                  <input type="text" id="notif_titulo" name="titulo" placeholder="Asunto de la notificación" required />
                </div>
                <div class="input-group">
                  <label for="notif_tipo">Tipo</label>
                  <input type="text" id="notif_tipo" name="tipo" placeholder="Ej: cita, pago, sistema" />
                </div>
              </div>
              <div class="input-group">
                <label for="notif_mensaje">Mensaje</label>
                <textarea id="notif_mensaje" name="mensaje" rows="3" placeholder="Contenido del mensaje..." required></textarea>
              </div>
              <button type="submit" class="btn btn-filled" style="background-color: var(--purple-btn); border: none">
                Enviar notificación
              </button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Notificaciones enviadas
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Usuario</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($notificaciones as $n)
                    <tr>
                      <td>{{ $n->usuario?->nombres }} {{ $n->usuario?->apellidos }}</td>
                      <td>{{ $n->titulo }}</td>
                      <td>{{ $n->tipo ?: 'sistema' }}</td>
                      <td>{{ $n->mensaje }}</td>
                      <td>{{ $n->fecha_envio?->format('Y-m-d H:i') }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No se han enviado notificaciones.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
  </body>
</html>
