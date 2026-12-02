<div class="dash-card danger-card" style="margin-top: 1.5rem">
  <div class="card-header" style="margin-bottom: 0.75rem">
    <div class="card-title" style="color: #991b1b">
      <div class="title-dot" style="background-color: var(--red-btn)"></div>
      Eliminar mi cuenta
    </div>
    <span class="dash-badge badge-red">Acción permanente</span>
  </div>
  <p style="font-size: 0.88rem; color: #7f1d1d; margin-bottom: 1rem">
    Si eliminas tu cuenta, se borrarán tus datos y registros asociados de forma permanente. Confirma con tu contraseña actual para continuar.
  </p>
  <form
    action="{{ route('cuenta.destroy') }}"
    method="POST"
    class="danger-delete-form"
    onsubmit="return confirm('¿Seguro que deseas eliminar tu cuenta permanentemente? Esta acción no se puede deshacer.');"
  >
    @csrf
    @method('DELETE')
    <div class="input-group" style="margin-bottom: 0; flex: 1; min-width: 220px">
      <label for="contrasena_actual_eliminar">Contraseña actual</label>
      <input
        type="password"
        id="contrasena_actual_eliminar"
        name="contrasena_actual"
        placeholder="Ingresa tu contraseña actual"
        required
      />
      @error('contrasena_actual')
        <span style="display: block; margin-top: 0.35rem; font-size: 0.8rem; font-weight: 600; color: #dc2626">
          {{ $message }}
        </span>
      @enderror
    </div>
    <button type="submit" class="btn btn-danger">
      Eliminar mi cuenta
    </button>
  </form>
</div>
