@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
    <h1 class="text-2xl font-bold">{{ $producto->nombre }}</h1>

    <p>
        <strong>SKU:</strong> {{ $producto->sku }} ·
        <strong>Precio:</strong> {{ $producto->precioFormateado() }} ·
        <strong>Stock:</strong>
        <span class="badge {{ $producto->stockBajo() ? 'low' : '' }}">{{ $producto->stock }}</span>
        (mínimo {{ $producto->stock_minimo }})
    </p>

    @if ($producto->descripcion)
        <p>{{ $producto->descripcion }}</p>
    @endif

    <div class="toolbar" style="justify-content: flex-start;">
        <a class="button" href="{{ route('movimientos.create', ['tipo' => 'entrada', 'producto' => $producto->id]) }}">+ Registrar entrada</a>
        @can('registrar-salida')
            <a class="button" href="{{ route('movimientos.create', ['tipo' => 'salida', 'producto' => $producto->id]) }}">- Registrar salida</a>
        @endcan
        @can('update', $producto)
            <a class="button" href="{{ route('productos.edit', $producto) }}">Editar</a>
        @endcan
        <a href="{{ route('productos.index') }}">Volver</a>
    </div>

    <h2 class="text-xl font-bold">Historial de movimientos</h2>
    <table>
        <thead>
            <tr><th>Fecha</th><th>Tipo</th><th>Cantidad</th><th>Stock resultante</th><th>Usuario</th><th>Nota</th></tr>
        </thead>
        <tbody>
            @forelse ($movimientos as $mov)
                <tr>
                    <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge {{ $mov->esEntrada() ? 'in' : 'out' }}">{{ ucfirst($mov->tipo) }}</span></td>
                    <td>{{ $mov->cantidad }}</td>
                    <td>{{ $mov->stock_resultante }}</td>
                    <td>{{ $mov->user?->name ?? 'Usuario eliminado' }}</td>
                    <td>{{ $mov->nota }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Sin movimientos todavía.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $movimientos->links() }}</div>
@endsection
