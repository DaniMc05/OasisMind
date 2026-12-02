<div class="input-group">
  <label for="register-pass">Contraseña</label>
  <div class="password-wrapper">
    <input
      type="password"
      id="register-pass"
      name="contrasena"
      placeholder="Mínimo 8 caracteres"
      minlength="8"
      required
    />
    <span
      class="toggle-eye"
      onclick="togglePassword('register-pass', this)"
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
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
        <circle cx="12" cy="12" r="3"></circle>
      </svg>
    </span>
  </div>
  @error('contrasena')
    <span class="field-error">{{ $message }}</span>
  @enderror
</div>

<div class="checkbox-group">
  <input
    type="checkbox"
    id="terms"
    name="terms"
    value="1"
    {{ old('terms') ? 'checked' : '' }}
    required
  />
  <label for="terms">
    Acepto los <a href="#">Términos y Condiciones</a> y la política de
    tratamiento de datos personales conforme a la
    <a href="#">Ley 1581 de 2012</a>.
  </label>
</div>
@error('terms')
  <span class="field-error" style="margin-top: -1rem; margin-bottom: 1rem">{{ $message }}</span>
@enderror

<button type="submit" class="btn btn-filled btn-full">
  {{ $submitText ?? 'Completar registro' }}
</button>
