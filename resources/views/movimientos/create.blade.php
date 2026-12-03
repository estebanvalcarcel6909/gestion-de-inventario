@extends('layouts.app')

@section('title', 'Registrar movimiento')

@section('content')
    <h1 class="text-2xl font-bold">Registrar {{ $tipo === 'salida' ? 'salida' : 'entrada' }}</h1>

    <form action="{{ route('movimientos.store') }}" method="POST">
        @csrf

        <div class="field">
            <label>Tipo</label>
            <label style="display:inline; font-weight:400;">
                <input type="radio" name="tipo" value="entrada" @checked(old('tipo', $tipo) === 'entrada')> Entrada
            </label>
            @can('registrar-salida')
                <label style="display:inline; font-weight:400; margin-left:12px;">
                    <input type="radio" name="tipo" value="salida" @checked(old('tipo', $tipo) === 'salida')> Salida
                </label>
            @endcan
            @error('tipo') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="producto_id">Producto</label>
            <select id="producto_id" name="producto_id" required>
                <option value="">Selecciona un producto</option>
                @foreach ($productos as $p)
                    <option value="{{ $p->id }}" @selected((int) old('producto_id', $productoId) === $p->id)>
                        {{ $p->nombre }} ({{ $p->sku }}) — stock: {{ $p->stock }}
                    </option>
                @endforeach
            </select>
            @error('producto_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="cantidad">Cantidad</label>
            <input id="cantidad" type="number" min="1" name="cantidad" value="{{ old('cantidad', 1) }}" required>
            @error('cantidad') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="nota">Nota (opcional)</label>
            <input id="nota" type="text" name="nota" maxlength="255" value="{{ old('nota') }}" placeholder="Proveedor, venta, merma...">
            @error('nota') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Registrar</button>
        <a href="{{ route('movimientos.index') }}">Cancelar</a>
    </form>
@endsection
