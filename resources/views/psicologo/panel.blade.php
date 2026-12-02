<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel de Psicólogo - OasisMind</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div
      id="psychologist-dashboard"
      class="dashboard-layout"
      data-dashboard-prefix="psy"
      data-initial-tab="{{ session('tab', 'inicio') }}"
    >
      <aside class="sidebar">
        <div class="sidebar-brand">
          <img src="{{ asset('img/logo2.png') }}" alt="OasisMind" class="sidebar-logo-img" />
          <img src="{{ asset('img/logo_palabras.png') }}" alt="OasisMind" class="sidebar-wordmark" />
        </div>
        <div class="sidebar-subtitle">PSICÓLOGO</div>
        <ul class="sidebar-menu" id="psy-menu">
          <li class="active" data-tab="inicio" onclick="switchPsyTab('inicio', this)">
            <div class="dot-icon"></div>
            Inicio
          </li>
          <li data-tab="citas" onclick="switchPsyTab('citas', this)">
            <div class="dot-icon"></div>
            Citas asignadas
          </li>
          <li data-tab="disponibilidad" onclick="switchPsyTab('disponibilidad', this)">
            <div class="dot-icon"></div>
            Disponibilidad
          </li>
          <li data-tab="sesiones" onclick="switchPsyTab('sesiones', this)">
            <div class="dot-icon"></div>
            Historial y diagnósticos
          </li>
          <li data-tab="documentos" onclick="switchPsyTab('documentos', this)">
            <div class="dot-icon"></div>
            Documentos clínicos
          </li>
        </ul>
        @include('partials.dash_logout')
      </aside>

      <main class="dash-main">
        @include('partials.dash_header', [
          'titulo' => 'Hola, ' . $usuario->nombres . ' ' . $usuario->apellidos,
          'subtitulo' => 'Gestión de disponibilidad, citas, historial y diagnósticos',
          'placeholderBusqueda' => 'Buscar paciente o cita...',
          'totalNotificaciones' => $notificaciones->where('leida', false)->count(),
        ])

        <div id="psy-inicio" class="dash-content-section active">
          @if ($psicologo && $psicologo->estado !== 'activo')
            <div class="alert-error" style="background: #fffbeb; border-color: #fde68a; color: #92400e">
              Tu perfil profesional (TP: {{ $psicologo->tarjeta_profesional }}) se encuentra en estado
              <strong>{{ ucfirst($psicologo->estado) }}</strong>. Un administrador debe validarlo para aparecer en el buscador público.
            </div>
          @endif

          <div class="dash-grid dash-grid-3">
            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--primary)"></div>
                  Citas asignadas ({{ $citas->count() }})
                </div>
              </div>
              <ul class="dash-list" style="font-size: 0.86rem">
                <li>Consultar citas programadas y confirmadas</li>
                <li>Actualizar estado a completada o cancelada</li>
                <li>Revisar motivo de consulta del paciente</li>
              </ul>
              <button
                type="button"
                class="btn btn-outline btn-sm"
                style="margin-top: auto; width: 100%"
                onclick="switchPsyTab('citas', document.querySelectorAll('#psy-menu li')[1])"
              >
                Ver agenda
              </button>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--green-btn)"></div>
                  Disponibilidad ({{ $disponibilidades->count() }})
                </div>
              </div>
              <ul class="dash-list" style="font-size: 0.86rem">
                <li>Definir días de la semana activos</li>
                <li>Configurar hora de inicio y hora de fin</li>
                <li>Alternar estado disponible / no disponible</li>
              </ul>
              <button
                type="button"
                class="btn btn-outline btn-sm"
                style="margin-top: auto; width: 100%; color: var(--green-btn); border-color: var(--green-btn)"
                onclick="switchPsyTab('disponibilidad', document.querySelectorAll('#psy-menu li')[2])"
              >
                Gestionar horarios
              </button>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--purple-btn)"></div>
                  Historial y Diagnósticos
                </div>
              </div>
              <ul class="dash-list" style="font-size: 0.86rem">
                <li>Registrar observaciones y evolución por cita</li>
                <li>Emitir diagnóstico y descripción clínica</li>
                <li>Adjuntar documentos de soporte al historial</li>
              </ul>
              <button
                type="button"
                class="btn btn-outline btn-sm"
                style="margin-top: auto; width: 100%; color: var(--purple-btn); border-color: var(--purple-btn)"
                onclick="switchPsyTab('sesiones', document.querySelectorAll('#psy-menu li')[3])"
              >
                Registrar atención
              </button>
            </div>
          </div>

          <div class="dash-card" style="margin-bottom: 1.5rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Mi perfil profesional
              </div>
              @if ($psicologo)
                <span class="dash-badge badge-primary">TP: {{ $psicologo->tarjeta_profesional }}</span>
              @endif
            </div>
            <form action="{{ route('psicologo.perfil.update') }}" method="POST">
              @csrf
              @method('PATCH')
              <div class="form-grid-1-2">
                <div class="input-group">
                  <label for="psy_telefono">Teléfono de contacto</label>
                  <input type="tel" id="psy_telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}" />
                </div>
                <div class="input-group">
                  <label for="psy_experiencia">Experiencia clínica</label>
                  <input type="text" id="psy_experiencia" name="experiencia" value="{{ old('experiencia', $psicologo?->experiencia) }}" />
                </div>
              </div>
              <div class="input-group">
                <label>Especialidades</label>
                <div style="display: flex; flex-wrap: wrap; gap: 0.8rem">
                  @php
                      $misEsp = $psicologo ? $psicologo->especialidades->pluck('id_especialidad')->all() : [];
                  @endphp
                  @foreach ($especialidades as $esp)
                    <label style="display: inline-flex; align-items: center; gap: 0.4rem; margin: 0; cursor: pointer">
                      <input type="checkbox" name="especialidades[]" value="{{ $esp->id_especialidad }}" {{ in_array($esp->id_especialidad, $misEsp) ? 'checked' : '' }} style="width: auto" />
                      <span>{{ $esp->nombre }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
              <button type="submit" class="btn btn-filled btn-sm">Actualizar perfil</button>
            </form>
          </div>

          <div class="dash-card" style="background-color: var(--primary-light); border-color: #a7f3d0">
            <h4 style="font-size: 1.05rem; font-weight: 800; color: var(--primary); margin-bottom: 0.3rem">
              Confidencialidad clínica
            </h4>
            <p style="font-size: 0.88rem; color: var(--text-muted)">
              Los registros de historial, diagnósticos y documentos quedan vinculados directamente a cada cita atendida bajo tu perfil profesional validado.
            </p>
          </div>

          @include('partials.dash_eliminar_cuenta')
        </div>

        <div id="psy-citas" class="dash-content-section">
          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Agenda y gestión de citas
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID Cita</th>
                    <th>Paciente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-citas-psicologo">
                  @forelse ($citas as $cita)
                    <tr>
                      <td>#{{ $cita->id_cita }}</td>
                      <td>{{ $cita->usuario?->nombres }} {{ $cita->usuario?->apellidos }}</td>
                      <td>{{ $cita->fecha?->format('Y-m-d') }}</td>
                      <td>{{ $cita->hora }}</td>
                      <td>{{ $cita->motivo ?: '-' }}</td>
                      <td>
                        <span class="dash-badge badge-primary">{{ ucfirst($cita->estado) }}</span>
                      </td>
                      <td>
                        <form action="{{ route('psicologo.citas.estado', $cita) }}" method="POST" class="inline-action-form">
                          @csrf
                          @method('PATCH')
                          <select name="estado" class="inline-select">
                            @foreach (['programada', 'confirmada', 'completada', 'cancelada'] as $est)
                              <option value="{{ $est }}" {{ $cita->estado === $est ? 'selected' : '' }}>
                                {{ ucfirst($est) }}
                              </option>
                            @endforeach
                          </select>
                          <button type="submit" class="btn btn-filled btn-sm">Actualizar</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="7">No tienes citas asignadas todavía.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="psy-disponibilidad" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--green-btn)"></div>
                Configurar horarios de atención
              </div>
            </div>
            <form action="{{ route('psicologo.disponibilidad.store') }}" method="POST">
              @csrf
              <div class="form-grid-4" style="margin-bottom: 1rem">
                <div class="input-group">
                  <label for="dia_semana">Día de la semana</label>
                  <select id="dia_semana" name="dia_semana" required>
                    <option value="lunes">Lunes</option>
                    <option value="martes">Martes</option>
                    <option value="miercoles">Miércoles</option>
                    <option value="jueves">Jueves</option>
                    <option value="viernes">Viernes</option>
                    <option value="sabado">Sábado</option>
                    <option value="domingo">Domingo</option>
                  </select>
                </div>
                <div class="input-group">
                  <label for="hora_inicio">Hora de inicio</label>
                  <input type="time" id="hora_inicio" name="hora_inicio" required />
                </div>
                <div class="input-group">
                  <label for="hora_fin">Hora de fin</label>
                  <input type="time" id="hora_fin" name="hora_fin" required />
                </div>
                <div class="input-group">
                  <label for="estado_disp">Estado</label>
                  <select id="estado_disp" name="estado" required>
                    <option value="disponible">Disponible</option>
                    <option value="no_disponible">No disponible</option>
                  </select>
                </div>
              </div>
              <button type="submit" class="btn btn-filled" style="background-color: var(--green-btn)">
                Guardar horario
              </button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Franjas horarias configuradas
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Día</th>
                    <th>Hora Inicio</th>
                    <th>Hora Fin</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-disponibilidad-psicologo">
                  @forelse ($disponibilidades as $disp)
                    <tr>
                      <td>{{ ucfirst($disp->dia_semana) }}</td>
                      <td>{{ $disp->hora_inicio }}</td>
                      <td>{{ $disp->hora_fin }}</td>
                      <td>
                        <span class="dash-badge {{ $disp->estado === 'disponible' ? 'badge-green' : 'badge-red' }}">
                          {{ $disp->estado === 'disponible' ? 'Disponible' : 'No disponible' }}
                        </span>
                      </td>
                      <td>
                        <form action="{{ route('psicologo.disponibilidad.destroy', $disp) }}" method="POST" class="inline-action-form">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-outline btn-sm" style="color: var(--red-btn); border-color: var(--red-btn)">
                            Eliminar
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No has configurado horarios aún.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="psy-sesiones" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--purple-btn)"></div>
                Registrar historial y diagnóstico clínico
              </div>
            </div>
            <form action="{{ route('psicologo.historial.store') }}" method="POST">
              @csrf
              <div class="input-group">
                <label for="hist_id_cita">Cita atendida</label>
                <select id="hist_id_cita" name="id_cita" required>
                  <option value="">Selecciona una cita</option>
                  @foreach ($citas as $cita)
                    <option value="{{ $cita->id_cita }}">
                      Cita #{{ $cita->id_cita }} - {{ $cita->usuario?->nombres }} {{ $cita->usuario?->apellidos }} ({{ $cita->fecha?->format('Y-m-d') }} {{ $cita->hora }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="input-group">
                <label for="observaciones">Observaciones de la sesión</label>
                <textarea id="observaciones" name="observaciones" rows="3" placeholder="Observaciones clínicas de la consulta..." required></textarea>
              </div>
              <div class="input-group">
                <label for="evolucion">Evolución del paciente</label>
                <textarea id="evolucion" name="evolucion" rows="3" placeholder="Evolución y objetivos terapéuticos..."></textarea>
              </div>
              <div class="input-group">
                <label for="diagnostico">Diagnóstico</label>
                <input type="text" id="diagnostico" name="diagnostico" placeholder="Título o código del diagnóstico" />
              </div>
              <div class="input-group">
                <label for="descripcion_diag">Descripción del diagnóstico</label>
                <textarea id="descripcion_diag" name="descripcion" rows="3" placeholder="Detalle y recomendaciones del diagnóstico..."></textarea>
              </div>
              <button type="submit" class="btn btn-filled" style="background-color: var(--purple-btn)">
                Guardar historial y diagnóstico
              </button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Historiales registrados
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Paciente</th>
                    <th>Fecha Cita</th>
                    <th>Observaciones</th>
                    <th>Diagnósticos</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($historiales as $hist)
                    <tr>
                      <td>#{{ $hist->id_historial }}</td>
                      <td>{{ $hist->cita?->usuario?->nombres }} {{ $hist->cita?->usuario?->apellidos }}</td>
                      <td>{{ $hist->cita?->fecha?->format('Y-m-d') }}</td>
                      <td>{{ $hist->observaciones }}</td>
                      <td>
                        @forelse ($hist->diagnosticos as $diag)
                          <div><strong>{{ $diag->diagnostico }}</strong></div>
                        @empty
                          -
                        @endforelse
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No hay historiales registrados.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="psy-documentos" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--light-blue)"></div>
                Adjuntar documento al historial clínico
              </div>
            </div>
            <form action="{{ route('psicologo.documentos.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-grid-2">
                <div class="input-group">
                  <label for="doc_id_historial">Historial asociado</label>
                  <select id="doc_id_historial" name="id_historial" required>
                    <option value="">Selecciona historial</option>
                    @foreach ($historiales as $hist)
                      <option value="{{ $hist->id_historial }}">
                        Historial #{{ $hist->id_historial }} - {{ $hist->cita?->usuario?->nombres }} {{ $hist->cita?->usuario?->apellidos }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="input-group">
                  <label for="doc_nombre">Nombre del documento</label>
                  <input type="text" id="doc_nombre" name="nombre" placeholder="Ej: Informe psicológico inicial" required />
                </div>
              </div>
              <div class="input-group">
                <label for="archivo">Archivo (PDF, DOC, DOCX, JPG, PNG)</label>
                <input type="file" id="archivo" name="archivo" required />
              </div>
              <button type="submit" class="btn btn-filled">Subir documento</button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Documentos adjuntos
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Historial</th>
                    <th>Paciente</th>
                    <th>Documento</th>
                    <th>Tipo</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  @php $hayDocs = false; @endphp
                  @foreach ($historiales as $hist)
                    @foreach ($hist->documentos as $doc)
                      @php $hayDocs = true; @endphp
                      <tr>
                        <td>#{{ $hist->id_historial }}</td>
                        <td>{{ $hist->cita?->usuario?->nombres }} {{ $hist->cita?->usuario?->apellidos }}</td>
                        <td>{{ $doc->nombre }}</td>
                        <td>{{ strtoupper($doc->tipo ?? '-') }}</td>
                        <td>
                          <a href="{{ route('documentos.descargar', $doc) }}" class="btn btn-outline btn-sm">
                            Descargar
                          </a>
                        </td>
                      </tr>
                    @endforeach
                  @endforeach
                  @if (! $hayDocs)
                    <tr><td colspan="5">No hay documentos cargados todavía.</td></tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/psicologo.js') }}"></script>
  </body>
</html>
