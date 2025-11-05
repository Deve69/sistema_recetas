@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Recetas</h1>
    <!-- Mostrar mensaje de éxito si existe -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <a href="{{ route('recetas.create') }}" class="btn btn-primary mb-3">Nueva Receta</a>


    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tiempo</th>
            <th>Dificultad</th>
            <th>Acciones</th>
        </tr>
        @foreach ($recetas as $receta)
        <tr>
            <td>{{ $receta->id }}</td>
            <td>{{ $receta->nombre }}</td>
            <td>{{ $receta->tiempo }}</td>
            <td>{{ $receta->dificultad }}</td>
            <td>
                <a href="{{ route('recetas.edit', $receta) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('recetas.destroy', $receta) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
