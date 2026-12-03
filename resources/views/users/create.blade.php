@extends('layouts.app')

@section('title', 'Nueva cuenta')

@section('content')
    <h1 class="text-2xl font-bold">Nueva cuenta</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @include('users._form', ['user' => new App\Models\User()])
        <button type="submit">Crear</button>
        <a href="{{ route('users.index') }}">Cancelar</a>
    </form>
@endsection
