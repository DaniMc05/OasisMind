<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ asset('img/logo2.png') }}" sizes="32x32" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registro de Psicólogo - OasisMind</title>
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
          <span class="role-badge">Psicólogo</span>
        </div>

        <h3 style="text-align: center; color: var(--primary)">
          Registro de Psicólogo
        </h3>
        <p class="subtitle" style="text-align: center">
          Registra tu perfil profesional para brindar atención en OasisMind
        </p>

        @if ($errors->any())
          <div class="alert-error" role="alert">
            Revisa los campos marcados antes de continuar.
          </div>
        @endif

        <form action="{{ route('registro.psicologo.store') }}" method="POST">
          @csrf
          @include('partials.registro_campos_usuario')

          <div class="input-group">
            <label for="tarjeta_profesional">Tarjeta profesional</label>
            <input
              type="text"
              id="tarjeta_profesional"
              name="tarjeta_profesional"
              value="{{ old('tarjeta_profesional') }}"
              placeholder="Ej: TP-123456"
              required
            />
            @error('tarjeta_profesional')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </div>

          <div class="input-group">
            <label for="experiencia">Experiencia y enfoque clínico</label>
            <textarea
              id="experiencia"
              name="experiencia"
              rows="3"
              placeholder="Describe tu formación y experiencia..."
            >{{ old('experiencia') }}</textarea>
            @error('experiencia')
              <span class="field-error">{{ $message }}</span>
            @enderror
          </div>

          @include('partials.registro_campos_seguridad', ['submitText' => 'Crear cuenta de psicólogo'])
        </form>

        <p style="text-align: center; font-size: 0.9rem; margin-top: 0.8rem">
          ¿Buscas atención psicológica?
          <a
            href="{{ route('registro.paciente') }}"
            style="color: var(--primary); font-weight: 800"
            >Regístrate como paciente</a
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
