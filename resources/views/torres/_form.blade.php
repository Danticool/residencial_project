<div class="mb-3">
    <label for="nombre" class="form-label">Nombre de la Torre</label>
    <input type="text" name="nombre" id="nombre" class="form-control" 
           value="{{ old('nombre', $torre->nombre ?? '') }}" required>
</div>
