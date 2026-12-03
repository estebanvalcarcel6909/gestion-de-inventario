@extends('layouts.app')

@section('title', 'Movimientos')

@section('content')
    <h1 class="text-2xl font-bold">Entradas y salidas</h1>

    <div class="toolbar">
        <div>
            <a class="button" href="{{ route('movimientos.create', ['tipo' => 'entrada']) }}">+ Registrar entrada</a>
            @can('registrar-salida')
                <a class="button" href="{{ route('movimientos.create', ['tipo' => 'salida']) }}">- Registrar salida</a>
            @endcan
        </div>

        <form class="search-form" action="{{ route('movimientos.index') }}" method="GET">
            <input type="text" name="q" value="{{ $q }}" placeholder="Producto o SKU">
            <select name="tipo">
                <option value="">Todos</option>
                <option value="entrada" @selected($tipo === 'entrada')>Entradas</option>
                <option value="salida" @selected($tipo === 'salida')>Salidas</option>
            </select>
            <button type="submit">Filtrar</button>
            @if ($q !== '' || $tipo !== '')
                <a href="{{ route('movimientos.index') }}">Limpiar</a>
            @endif
        </form>
    </div>

    <table>
        <thead>
            <tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Stock resultante</th><th>Usuario</th><th>Nota</th></tr>
        </thead>
        <tbody>
            @forelse ($movimientos as $mov)
                <tr>
                    <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('productos.show', $mov->producto) }}">{{ $mov->producto->nombre }}</a></td>
                    <td><span class="badge {{ $mov->esEntrada() ? 'in' : 'out' }}">{{ ucfirst($mov->tipo) }}</span></td>
                    <td>{{ $mov->cantidad }}</td>
                    <td>{{ $mov->stock_resultante }}</td>
                    <td>{{ $mov->user?->name ?? 'Usuario eliminado' }}</td>
                    <td>{{ $mov->nota }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No hay movimientos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $movimientos->links() }}</div>
@endsection
