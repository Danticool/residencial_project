<div class="mb-3">
    <label for="numero" class="form-label">Número de Apartamento</label>
    <input type="text" name="numero" class="form-control" value="{{ old('numero', $apartamento->numero ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="torre_id" class="form-label">Torre</label>
    <select name="torre_id" class="form-control" required>
        <option value="">Seleccione una Torre</option>
        @foreach($torres as $torre)
            <option value="{{ $torre->id }}" {{ (old('torre_id', $apartamento->torre_id ?? '') == $torre->id) ? 'selected' : '' }}>
                {{ $torre->nombre }}
            </option>
        @endforeach
    </select>
</div>
