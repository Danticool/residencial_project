<div class="mb-3">
    <label for="nombre" class="form-label">Nombre Completo</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $residente->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="cedula" class="form-label">Cédula</label>
    <input type="text" name="cedula" class="form-control" value="{{ old('cedula', $residente->cedula ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="celular" class="form-label">Celular</label>
    <input type="text" name="celular" class="form-control" value="{{ old('celular', $residente->celular ?? '') }}">
</div>

<div class="mb-3">
    <label for="apartamento_id" class="form-label">Apartamento</label>
    <select name="apartamento_id" class="form-control" required>
        <option value="">Seleccione un Apartamento</option>
        @foreach($apartamentos as $a)
            <option value="{{ $a->id }}" {{ (old('apartamento_id', $residente->apartamento_id ?? '') == $a->id) ? 'selected' : '' }}>
                Torre {{ $a->torre->nombre }} - Apto {{ $a->numero }}
            </option>
        @endforeach
    </select>
</div>
