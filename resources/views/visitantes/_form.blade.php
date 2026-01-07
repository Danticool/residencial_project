<div class="mb-3">
    <label for="nombre" class="form-label">Nombre del Visitante</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $visitante->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="cedula" class="form-label">Cédula</label>
    <input type="text" name="cedula" class="form-control" value="{{ old('cedula', $visitante->cedula ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="apartamento_id" class="form-label">Apartamento Visitado</label>
    <select name="apartamento_id" class="form-control" required>
        <option value="">Seleccione un Apartamento</option>
        @foreach($apartamentos as $a)
            <option value="{{ $a->id }}" {{ (old('apartamento_id', $visitante->apartamento_id ?? '') == $a->id) ? 'selected' : '' }}>
                Torre {{ $a->torre->nombre }} - Apto {{ $a->numero }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
    <input type="datetime-local" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso', $visitante->fecha_ingreso ?? '') }}">
</div>

<div class="mb-3">
    <label for="fecha_salida" class="form-label">Fecha de Salida</label>
    <input type="datetime-local" name="fecha_salida" class="form-control" value="{{ old('fecha_salida', $visitante->fecha_salida ?? '') }}">
</div>
