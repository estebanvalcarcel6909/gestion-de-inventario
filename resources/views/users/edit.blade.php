@extends('layouts.app')

@section('title', 'Editar cuenta')

@section('content')
    <h1 class="text-2xl font-bold">Editar cuenta</h1>

    <form action="{{ route('users.update', $user) }}" method="POST">
        @method('PUT')
        @include('users._form')
        <button type="submit">Actualizar</button>
        <a href="{{ route('users.index') }}">Cancelar</a>
    </form>
@endsection
