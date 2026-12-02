<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel de Paciente - OasisMind</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div
      id="patient-dashboard"
      class="dashboard-layout"
      data-dashboard-prefix="pat"
      data-initial-tab="{{ session('tab', 'inicio') }}"
    >
      <aside class="sidebar">
        <div class="sidebar-brand">
          <img src="{{ asset('img/logo2.png') }}" alt="OasisMind" class="sidebar-logo-img" />
          <img src="{{ asset('img/logo_palabras.png') }}" alt="OasisMind" class="sidebar-wordmark" />
        </div>
        <div class="sidebar-subtitle">PACIENTE</div>
        <ul class="sidebar-menu" id="patient-menu">
          <li class="active" data-tab="inicio" onclick="switchPatientTab('inicio', this)">
            <div class="dot-icon"></div>
            Inicio
          </li>
          <li data-tab="agendar" onclick="switchPatientTab('agendar', this)">
            <div class="dot-icon"></div>
            Psicólogos y citas
          </li>
          <li data-tab="historial" onclick="switchPatientTab('historial', this)">
            <div class="dot-icon"></div>
            Historial y diagnósticos
          </li>
          <li data-tab="pagos" onclick="switchPatientTab('pagos', this)">
            <div class="dot-icon"></div>
            Pagos
          </li>
          <li data-tab="chatbot" onclick="switchPatientTab('chatbot', this)">
            <div class="dot-icon"></div>
            Chatbot IA
          </li>
        </ul>
        @include('partials.dash_logout')
      </aside>

      <main class="dash-main">
        @include('partials.dash_header', [
          'titulo' => 'Hola, ' . $usuario->nombres . ' ' . $usuario->apellidos,
          'subtitulo' => 'Gestiona tus citas, pagos, historial clínico y apoyo con IA',
          'totalNotificaciones' => $notificaciones->where('leida', false)->count(),
        ])

        <div id="pat-inicio" class="dash-content-section active">
          <div class="dash-grid dash-grid-2-1">
            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--primary)"></div>
                  Próxima cita programada
                </div>
                <span class="dash-badge badge-green">
                  {{ $proximaCita ? ucfirst($proximaCita->estado) : 'Sin citas' }}
                </span>
              </div>
              <div id="proxima-cita-container">
                @if ($proximaCita)
                  <p style="font-size: 0.98rem; color: var(--text-main); font-weight: 700">
                    {{ $proximaCita->psicologo?->usuario?->nombres }} {{ $proximaCita->psicologo?->usuario?->apellidos }}
                  </p>
                  <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.25rem">
                    Fecha: {{ $proximaCita->fecha?->format('Y-m-d') }} · Hora: {{ $proximaCita->hora }}
                  </p>
                  <p style="font-size: 0.88rem; color: var(--text-muted); margin-top: 0.25rem">
                    Motivo: {{ $proximaCita->motivo }}
                  </p>
                @else
                  <p style="font-size: 0.95rem; color: var(--text-muted)">
                    No tienes citas próximas. Consulta o programa tu próxima sesión psicológica.
                  </p>
                @endif
              </div>
              <div style="display: flex; gap: 0.6rem; flex-wrap: wrap; margin-top: 1.5rem">
                <button
                  type="button"
                  class="btn btn-filled btn-sm"
                  onclick="switchPatientTab('agendar', document.querySelectorAll('#patient-menu li')[1])"
                >
                  Programar nueva cita
                </button>
                <button
                  type="button"
                  class="btn btn-outline btn-sm"
                  onclick="switchPatientTab('pagos', document.querySelectorAll('#patient-menu li')[3])"
                >
                  Ver pagos
                </button>
              </div>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--purple-btn)"></div>
                  Asistente IA
                </div>
                <span class="dash-badge badge-primary">Activo</span>
              </div>
              <div style="background-color: #f8fafc; padding: 1rem; border-radius: 12px; font-size: 0.88rem; margin-bottom: 1rem; border: 1px solid var(--border)">
                Espacio de orientación emocional disponible las 24 horas.
              </div>
              <button
                type="button"
                class="btn btn-filled"
                style="background-color: var(--purple-btn); border: none; width: 100%"
                onclick="switchPatientTab('chatbot', document.querySelectorAll('#patient-menu li')[4])"
              >
                Abrir Chatbot IA
              </button>
            </div>
          </div>

          <div class="dash-grid dash-grid-3">
            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--primary)"></div>
                  Citas ({{ $citas->count() }})
                </div>
              </div>
              <ul class="dash-list">
                <li>Seleccionar psicólogo activo</li>
                <li>Elegir fecha y hora disponible</li>
                <li>Registrar motivo de consulta</li>
                <li>Consultar citas programadas o canceladas</li>
              </ul>
              <button
                type="button"
                class="btn btn-outline btn-sm"
                style="margin-top: auto; width: 100%"
                onclick="switchPatientTab('agendar', document.querySelectorAll('#patient-menu li')[1])"
              >
                Ir a citas
              </button>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--light-blue)"></div>
                  Historial y Diagnósticos
                </div>
              </div>
              <ul class="dash-list">
                <li>Observaciones y evolución por sesión</li>
                <li>Diagnósticos clínicos registrados</li>
                <li>Documentos adjuntos descargables</li>
              </ul>
              <button
                type="button"
                class="btn btn-outline btn-sm"
                style="margin-top: auto; width: 100%"
                onclick="switchPatientTab('historial', document.querySelectorAll('#patient-menu li')[2])"
              >
                Abrir historial
              </button>
            </div>

            <div class="dash-card">
              <div class="card-header">
                <div class="card-title">
                  <div class="title-dot" style="background-color: var(--orange-btn)"></div>
                  Pagos ({{ $pagos->count() }})
                </div>
              </div>
              <ul class="dash-list">
                <li>Métodos: tarjeta, transferencia, PSE, efectivo</li>
                <li>Estados: pendiente, aprobado, rechazado, reembolsado</li>
                <li>Consultar referencia de pago</li>
              </ul>
              <button
                type="button"
                class="btn btn-outline btn-sm"
                style="margin-top: auto; width: 100%; color: var(--orange-btn); border-color: var(--orange-btn)"
                onclick="switchPatientTab('pagos', document.querySelectorAll('#patient-menu li')[3])"
              >
                Ir a pagos
              </button>
            </div>
          </div>

          <div class="dash-card" style="background: linear-gradient(135deg, #ffedd5 0%, #fed7aa 100%); border-color: #fdba74">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem">
              <div>
                <h4 style="font-size: 1.2rem; font-weight: 800; color: #7c2d12; margin-bottom: 0.3rem">
                  ¿Necesitas orientación inmediata?
                </h4>
                <p style="font-size: 0.9rem; color: #9a3412">
                  Línea 106 · Asistente IA disponible 24/7 para primer apoyo emocional.
                </p>
              </div>
              <button
                type="button"
                class="btn btn-filled"
                style="background-color: #f97316; border: none"
                onclick="switchPatientTab('chatbot', document.querySelectorAll('#patient-menu li')[4])"
              >
                Iniciar chat de apoyo
              </button>
            </div>
          </div>

          @include('partials.dash_eliminar_cuenta')
        </div>

        <div id="pat-agendar" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--primary)"></div>
                Solicitar nueva cita
              </div>
            </div>
            <form action="{{ route('paciente.citas.store') }}" method="POST">
              @csrf
              <div class="form-grid-3">
                <div class="input-group">
                  <label for="id_psicologo">Psicólogo disponible</label>
                  <select id="id_psicologo" name="id_psicologo" required>
                    <option value="">Selecciona un psicólogo</option>
                    @foreach ($psicologosActivos as $psico)
                      <option value="{{ $psico->id_psicologo }}">
                        {{ $psico->usuario?->nombres }} {{ $psico->usuario?->apellidos }}
                        @if ($psico->especialidades->isNotEmpty())
                          ({{ $psico->especialidades->pluck('nombre')->join(', ') }})
                        @endif
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="input-group">
                  <label for="fecha">Fecha de la cita</label>
                  <input type="date" id="fecha" name="fecha" min="{{ date('Y-m-d') }}" required />
                </div>
                <div class="input-group">
                  <label for="hora">Hora</label>
                  <input type="time" id="hora" name="hora" required />
                </div>
              </div>
              <div class="input-group">
                <label for="motivo">Motivo de consulta</label>
                <textarea id="motivo" name="motivo" rows="3" placeholder="Describe brevemente el motivo de tu cita..." required></textarea>
              </div>
              <button type="submit" class="btn btn-filled">Agendar cita</button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--light-blue)"></div>
                Mis citas registradas
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Psicólogo</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tabla-citas-paciente">
                  @forelse ($citas as $cita)
                    <tr>
                      <td>#{{ $cita->id_cita }}</td>
                      <td>{{ $cita->psicologo?->usuario?->nombres }} {{ $cita->psicologo?->usuario?->apellidos }}</td>
                      <td>{{ $cita->fecha?->format('Y-m-d') }}</td>
                      <td>{{ $cita->hora }}</td>
                      <td>{{ $cita->motivo ?: '-' }}</td>
                      <td>
                        <span class="dash-badge badge-primary">{{ ucfirst($cita->estado) }}</span>
                      </td>
                      <td>
                        @if (in_array($cita->estado, ['programada', 'confirmada']))
                          <form action="{{ route('paciente.citas.cancelar', $cita) }}" method="POST" class="inline-action-form">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline btn-sm" style="color: var(--red-btn); border-color: var(--red-btn)">
                              Cancelar
                            </button>
                          </form>
                        @else
                          -
                        @endif
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="7">Aún no tienes citas registradas.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="pat-historial" class="dash-content-section">
          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--light-blue)"></div>
                Historial clínico, diagnósticos y documentos
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Fecha Cita</th>
                    <th>Observaciones</th>
                    <th>Evolución</th>
                    <th>Diagnóstico</th>
                    <th>Documentos</th>
                  </tr>
                </thead>
                <tbody id="tabla-historial-paciente">
                  @forelse ($historiales as $hist)
                    <tr>
                      <td>{{ $hist->cita?->fecha?->format('Y-m-d') }}</td>
                      <td>{{ $hist->observaciones ?: '-' }}</td>
                      <td>{{ $hist->evolucion ?: '-' }}</td>
                      <td>
                        @forelse ($hist->diagnosticos as $diag)
                          <div><strong>{{ $diag->diagnostico }}</strong></div>
                          @if ($diag->descripcion)
                            <div style="font-size: 0.8rem; color: var(--text-muted)">{{ $diag->descripcion }}</div>
                          @endif
                        @empty
                          -
                        @endforelse
                      </td>
                      <td>
                        @forelse ($hist->documentos as $doc)
                          <div>
                            <a href="{{ route('documentos.descargar', $doc) }}" class="btn btn-outline btn-sm" style="margin-bottom: 0.3rem">
                              {{ $doc->nombre }}
                            </a>
                          </div>
                        @empty
                          -
                        @endforelse
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No hay registros en tu historial clínico todavía.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="pat-pagos" class="dash-content-section">
          <div class="dash-card" style="margin-bottom: 2rem">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--orange-btn)"></div>
                Registrar pago de cita
              </div>
            </div>
            <form action="{{ route('paciente.pagos.store') }}" method="POST">
              @csrf
              <div class="form-grid-4">
                <div class="input-group">
                  <label for="pago_id_cita">Cita asociada</label>
                  <select id="pago_id_cita" name="id_cita" required>
                    <option value="">Selecciona cita</option>
                    @foreach ($citas as $cita)
                      <option value="{{ $cita->id_cita }}">
                        Cita #{{ $cita->id_cita }} ({{ $cita->fecha?->format('Y-m-d') }} {{ $cita->hora }})
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="input-group">
                  <label for="monto">Monto (COP)</label>
                  <input type="number" step="0.01" min="1" id="monto" name="monto" placeholder="0.00" required />
                </div>
                <div class="input-group">
                  <label for="metodo_pago">Método de pago</label>
                  <select id="metodo_pago" name="metodo_pago" required>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="transferencia">Transferencia</option>
                    <option value="pse">PSE</option>
                    <option value="efectivo">Efectivo</option>
                  </select>
                </div>
                <div class="input-group">
                  <label for="referencia">Referencia</label>
                  <input type="text" id="referencia" name="referencia" placeholder="N° de comprobante" />
                </div>
              </div>
              <button type="submit" class="btn btn-filled" style="background-color: var(--orange-btn); border: none">
                Enviar pago
              </button>
            </form>
          </div>

          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--green-btn)"></div>
                Historial de pagos
              </div>
            </div>
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID Pago</th>
                    <th>ID Cita</th>
                    <th>Monto</th>
                    <th>Método</th>
                    <th>Referencia</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody id="tabla-pagos-paciente">
                  @forelse ($pagos as $pago)
                    <tr>
                      <td>#{{ $pago->id_pago }}</td>
                      <td>#{{ $pago->id_cita }}</td>
                      <td>$ {{ number_format((float) $pago->monto, 2, ',', '.') }}</td>
                      <td>{{ strtoupper($pago->metodo_pago) }}</td>
                      <td>{{ $pago->referencia ?: '-' }}</td>
                      <td>{{ $pago->fecha_pago?->format('Y-m-d H:i') }}</td>
                      <td>
                        <span class="dash-badge badge-primary">{{ ucfirst($pago->estado) }}</span>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="7">No has registrado pagos todavía.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="pat-chatbot" class="dash-content-section">
          <div class="dash-card">
            <div class="card-header">
              <div class="card-title">
                <div class="title-dot" style="background-color: var(--purple-btn)"></div>
                Chatbot IA de apoyo emocional
              </div>
              <span class="dash-badge badge-primary">Servicio IA</span>
            </div>
            <div id="chat-messages" style="height: 300px; overflow-y: auto; background: #f8fafc; border: 1px solid var(--border); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.2rem">
              <div class="chat-bubble bot">
                Hola {{ $usuario->nombres }}, soy el asistente de apoyo de OasisMind. ¿Cómo te sientes hoy?
              </div>
            </div>
            <form id="chat-form" class="chat-form" data-endpoint="{{ route('paciente.chatbot') }}" onsubmit="enviarMensajeIA(event)">
              <input type="text" id="chat-input" class="dash-search" placeholder="Escribe tu mensaje aquí..." required />
              <button type="submit" class="btn btn-filled" style="background-color: var(--purple-btn); border: none">
                Enviar
              </button>
            </form>
          </div>
        </div>
      </main>
    </div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/paciente.js') }}"></script>
  </body>
</html>
