<nav class="nav">
    <a class="brand" href="{{ route('productos.index') }}">Inventario Tienda</a>
    <a href="{{ route('productos.index') }}">Productos</a>
    <a href="{{ route('movimientos.index') }}">Movimientos</a>
    @can('viewAny', App\Models\User::class)
        <a href="{{ route('users.index') }}">Cuentas</a>
    @endcan

    <span class="spacer"></span>

    <span>{{ auth()->user()->name }} <span class="badge">{{ auth()->user()->roleLabel() }}</span></span>
    <a href="{{ route('profile.edit') }}">Perfil</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Salir</button>
    </form>
</nav>
