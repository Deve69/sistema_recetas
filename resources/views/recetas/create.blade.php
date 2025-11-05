@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Agregar Nueva Receta</h1>

    <form action="{{ route('recetas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre de la receta</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tiempo" class="form-label">Tiempo (minutos)</label>
            <input type="number" name="tiempo" id="tiempo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="dificultad" class="form-label">Dificultad</label>
            <select name="dificultad" id="dificultad" class="form-select" required>
                <option value="">Selecciona una</option>
                <option value="Fácil">Fácil</option>
                <option value="Media">Media</option>
                <option value="Difícil">Difícil</option>
            </select>
        </div>



        <div class="mb-3">
            <label for="ingredientes" class="form-label">Ingredientes</label>
            <textarea name="ingredientes" id="ingredientes" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen de la receta</label>
            <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('recetas.index') }}" class="btn btn-secondary">Cancelar</a>
        
    </form>
</div>
@endsection
