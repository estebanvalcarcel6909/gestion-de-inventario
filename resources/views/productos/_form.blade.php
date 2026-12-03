@csrf

<div class="field">
    <label for="nombre">Nombre</label>
    <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
    @error('nombre') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="sku">SKU / Código</label>
    <input id="sku" type="text" name="sku" value="{{ old('sku', $producto->sku) }}" required>
    @error('sku') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="descripcion">Descripción (opcional)</label>
    <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
    @error('descripcion') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="precio">Precio</label>
    <input id="precio" type="number" step="0.01" min="0" name="precio" value="{{ old('precio', $producto->precio ?? 0) }}" required>
    @error('precio') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="stock_minimo">Stock mínimo (alerta)</label>
    <input id="stock_minimo" type="number" min="0" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo ?? 5) }}" required>
    @error('stock_minimo') <div class="error">{{ $message }}</div> @enderror
</div>

@unless ($producto->exists)
    <div class="field">
        <label for="stock_inicial">Stock inicial</label>
        <input id="stock_inicial" type="number" min="0" name="stock_inicial" value="{{ old('stock_inicial', 0) }}">
        <div class="hint">Se registra como una entrada "Stock inicial".</div>
        @error('stock_inicial') <div class="error">{{ $message }}</div> @enderror
    </div>
@endunless
