@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $receta->nombre }}</h1>

    @if($receta->imagen)
        <img src="{{ asset('storage/' . $receta->imagen) }}" class="img-fluid mb-3" width="400">
    @endif

    <p><strong>Tiempo:</strong> {{ $receta->tiempo }} minutos</p>
    <p><strong>Dificultad:</strong> {{ $receta->dificultad }}</p>
    <p><strong>Descripción:</strong> {{ $receta->descripcion }}</p>

    <a href="{{ route('recetas.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
