@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
    <h1 class="text-2xl font-bold">Nuevo producto</h1>

    <form action="{{ route('productos.store') }}" method="POST">
        @include('productos._form')
        <button type="submit">Guardar</button>
        <a href="{{ route('productos.index') }}">Cancelar</a>
    </form>
@endsection
