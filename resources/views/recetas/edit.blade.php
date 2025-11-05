@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Receta</h1>

    <form action="{{ route('recetas.update', $receta->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre de la receta</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $receta->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label for="tiempo" class="form-label">Tiempo (minutos)</label>
            <input type="number" name="tiempo" id="tiempo" class="form-control" value="{{ old('tiempo', $receta->tiempo) }}" required>
        </div>

        <div class="mb-3">
            <label for="dificultad" class="form-label">Dificultad</label>
            <select name="dificultad" id="dificultad" class="form-select" required>
                <option value="Fácil" {{ $receta->dificultad == 'Fácil' ? 'selected' : '' }}>Fácil</option>
                <option value="Media" {{ $receta->dificultad == 'Media' ? 'selected' : '' }}>Media</option>
                <option value="Difícil" {{ $receta->dificultad == 'Difícil' ? 'selected' : '' }}>Difícil</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="4" required>{{ old('descripcion', $receta->descripcion) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Receta</button>
        <a href="{{ route('recetas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
