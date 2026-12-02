<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Crear Cuenta - OasisMind</title>
    <link rel="stylesheet" href="{{ asset('css/registro.css') }}" />
  </head>
  <body>
    @include('partials.header')

    <main class="container">
      <div class="auth-card register-card role-selector-card">
        <h3 style="text-align: center; color: var(--primary)">
          Crea tu cuenta
        </h3>
        <p class="subtitle" style="text-align: center">
          Elige el tipo de perfil con el que deseas registrarte
        </p>

        <div class="role-options">
          <div class="role-option">
            <div class="role-icon">🌿</div>
            <h4>Soy Paciente</h4>
            <p>
              Busco apoyo psicológico en línea, agendar citas y llevar mi
              seguimiento emocional.
            </p>
            <a href="{{ route('registro.paciente') }}" class="btn btn-filled btn-full">
              Registrarme como paciente
            </a>
          </div>

          <div class="role-option">
            <div class="role-icon">🩺</div>
            <h4>Soy Psicólogo</h4>
            <p>
              Ofrezco atención profesional, gestiono mi agenda clínica y acompaño
              a mis pacientes.
            </p>
            <a href="{{ route('registro.psicologo') }}" class="btn btn-outline btn-full">
              Registrarme como psicólogo
            </a>
          </div>
        </div>

        <p style="text-align: center; font-size: 0.9rem; margin-top: 1.5rem">
          ¿Ya tienes cuenta?
          <a
            href="{{ route('home') }}#login-form"
            style="color: var(--primary); font-weight: 800"
            >Inicia sesión</a
          >
        </p>
      </div>
    </main>

    <script src="{{ asset('js/registro.js') }}"></script>
  </body>
</html>
