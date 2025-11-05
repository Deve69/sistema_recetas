<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    public function index()
    {
        $recetas = Receta::all();
        return view('recetas.index', compact('recetas'));
    }

    public function create()
    {
        return view('recetas.create'); // Retorna la vista para crear una nueva receta
    }

    public function store(Request $request)
    {
        // Validación de los datos
    $request->validate([
        'nombre' => 'required|string|max:255',
        'tiempo' => 'required|numeric',
        'dificultad' => 'required|string',
        'descripcion' => 'required|string',
        'ingredientes' => 'required|string',
    ]);

    // Crear la receta
    Receta::create([
        'nombre' => $request->nombre,
        'tiempo' => $request->tiempo,
        'dificultad' => $request->dificultad,
        'descripcion' => $request->descripcion,
        'ingredientes' => $request->ingredientes, // Guardar ingredientes
    ]);

    // Redirigir a la lista de recetas con un mensaje de éxito
    return redirect()->route('recetas.index')->with('success', 'Receta agregada correctamente');
    }

    public function edit(Receta $receta)
    {
        return view('recetas.edit', compact('receta'));
    }

    public function update(Request $request, Receta $receta)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tiempo' => 'required|numeric',
            'dificultad' => 'required|string',
            'descripcion' => 'required|string',
            'ingredientes' => 'required|string',
        ]);

        $receta->update([
            'nombre' => $request->nombre,
            'tiempo' => $request->tiempo,
            'dificultad' => $request->dificultad,
            'descripcion' => $request->descripcion,
            'ingredientes' => $request->ingredientes,
        ]);

        return redirect()->route('recetas.index')->with('success', 'Receta actualizada correctamente');
    }

    public function destroy(Receta $receta)
    {
        $receta->delete();
        return redirect()->route('recetas.index')->with('success', 'Receta eliminada correctamente.');
    }
}
