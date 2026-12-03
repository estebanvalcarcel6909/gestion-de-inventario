@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <h1 class="text-2xl font-bold">Productos y existencias</h1>

    <div class="toolbar">
        @can('create', App\Models\Producto::class)
            <a class="button" href="{{ route('productos.create') }}">+ Nuevo producto</a>
        @endcan

        <form class="search-form" action="{{ route('productos.index') }}" method="GET">
            <input type="text" name="q" value="{{ $q }}" placeholder="Buscar por nombre o SKU">
            <label><input type="checkbox" name="bajo" value="1" @checked($bajo)> Solo stock bajo</label>
            <button type="submit">Buscar</button>
            @if ($q !== '' || $bajo)
                <a href="{{ route('productos.index') }}">Limpiar</a>
            @endif
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Mínimo</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                <tr>
                    <td>{{ $producto->sku }}</td>
                    <td><a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a></td>
                    <td>{{ $producto->precioFormateado() }}</td>
                    <td>
                        <span class="badge {{ $producto->stockBajo() ? 'low' : '' }}">{{ $producto->stock }}</span>
                        @if ($producto->stockBajo())
                            <small>Stock bajo</small>
                        @endif
                    </td>
                    <td>{{ $producto->stock_minimo }}</td>
                    <td class="actions">
                        <a href="{{ route('movimientos.create', ['tipo' => 'entrada', 'producto' => $producto->id]) }}">+ Entrada</a>
                        @can('registrar-salida')
                            <a href="{{ route('movimientos.create', ['tipo' => 'salida', 'producto' => $producto->id]) }}">- Salida</a>
                        @endcan
                        @can('update', $producto)
                            <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No hay productos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $productos->links() }}</div>
@endsection
