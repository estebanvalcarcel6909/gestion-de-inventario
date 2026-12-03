@extends('layouts.app')

@section('title', 'Cuentas')

@section('content')
    <h1 class="text-2xl font-bold">
        {{ auth()->user()->isAdmin() ? 'Cuentas de jefes y empleados' : 'Cuentas de empleados' }}
    </h1>

    <div class="toolbar">
        @can('create', App\Models\User::class)
            <a class="button" href="{{ route('users.create') }}">+ Nueva cuenta</a>
        @endcan

        <form class="search-form" action="{{ route('users.index') }}" method="GET">
            <input type="text" name="q" value="{{ $q }}" placeholder="Buscar por nombre o correo">
            <button type="submit">Buscar</button>
            @if ($q !== '')
                <a href="{{ route('users.index') }}">Limpiar</a>
            @endif
        </form>
    </div>

    <table>
        <thead>
            <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge">{{ $u->roleLabel() }}</span></td>
                    <td class="actions">
                        @can('update', $u)
                            <a href="{{ route('users.edit', $u) }}">Editar</a>
                        @endcan
                        @can('delete', $u)
                            <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('¿Eliminar esta cuenta?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No hay cuentas para mostrar.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $users->links() }}</div>
@endsection
