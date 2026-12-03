@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
    <h1 class="text-2xl font-bold">Editar producto</h1>
    <p class="hint">El stock no se edita aquí: cambia únicamente con entradas y salidas.</p>

    <form action="{{ route('productos.update', $producto) }}" method="POST">
        @method('PUT')
        @include('productos._form')
        <button type="submit">Actualizar</button>
        <a href="{{ route('productos.show', $producto) }}">Cancelar</a>
    </form>
@endsection
