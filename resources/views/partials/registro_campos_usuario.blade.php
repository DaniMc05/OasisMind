<div class="form-row">
  <div class="input-group">
    <label for="nombres">Nombres</label>
    <input
      type="text"
      id="nombres"
      name="nombres"
      value="{{ old('nombres') }}"
      placeholder="Tus nombres"
      required
    />
    @error('nombres')
      <span class="field-error">{{ $message }}</span>
    @enderror
  </div>
  <div class="input-group">
    <label for="apellidos">Apellidos</label>
    <input
      type="text"
      id="apellidos"
      name="apellidos"
      value="{{ old('apellidos') }}"
      placeholder="Tus apellidos"
      required
    />
    @error('apellidos')
      <span class="field-error">{{ $message }}</span>
    @enderror
  </div>
</div>

<div class="form-row form-row-doc">
  <div class="input-group">
    <label for="documento">Documento de identidad</label>
    <input
      type="text"
      id="documento"
      name="documento"
      value="{{ old('documento') }}"
      placeholder="Ej: 1000222333"
      required
    />
    @error('documento')
      <span class="field-error">{{ $message }}</span>
    @enderror
  </div>
  <div class="input-group">
    <label for="fecha_nacimiento">Fecha de nacimiento</label>
    <input
      type="date"
      id="fecha_nacimiento"
      name="fecha_nacimiento"
      value="{{ old('fecha_nacimiento') }}"
    />
    @error('fecha_nacimiento')
      <span class="field-error">{{ $message }}</span>
    @enderror
  </div>
</div>

<div class="input-group">
  <label for="telefono">Teléfono / Celular</label>
  <input
    type="tel"
    id="telefono"
    name="telefono"
    value="{{ old('telefono') }}"
    placeholder="Número de contacto"
  />
  @error('telefono')
    <span class="field-error">{{ $message }}</span>
  @enderror
</div>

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
  @error('correo')
    <span class="field-error">{{ $message }}</span>
  @enderror
</div>
