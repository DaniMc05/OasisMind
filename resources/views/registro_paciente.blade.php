<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registro de Paciente - OasisMind</title>
    <link rel="stylesheet" href="{{ asset('css/registro.css') }}" />
  </head>
  <body>
    @include('partials.header')

    <main class="container">
      <div class="auth-card register-card">
        <div class="register-top-nav">
          <a href="{{ route('registro') }}" class="back-link">
            ← Cambiar tipo de cuenta
          </a>
          <span class="role-badge">Paciente</span>
        </div>

        <h3 style="text-align: center; color: var(--primary)">
          Registro de Paciente
        </h3>
        <p class="subtitle" style="text-align: center">
          Crea tu cuenta para agendar citas y recibir acompañamiento
        </p>

        @if ($errors->any())
          <div class="alert-error" role="alert">
            Revisa los campos marcados antes de continuar.
          </div>
        @endif

        <form action="{{ route('registro.paciente.store') }}" method="POST">
          @csrf
          @include('partials.registro_campos_usuario')
          @include('partials.registro_campos_seguridad', ['submitText' => 'Crear cuenta de paciente'])
        </form>

        <p style="text-align: center; font-size: 0.9rem; margin-top: 0.8rem">
          ¿Eres profesional de la psicología?
          <a
            href="{{ route('registro.psicologo') }}"
            style="color: var(--primary); font-weight: 800"
            >Regístrate como psicólogo</a
          >
        </p>

        <p style="text-align: center; font-size: 0.9rem; margin-top: 0.5rem">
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
