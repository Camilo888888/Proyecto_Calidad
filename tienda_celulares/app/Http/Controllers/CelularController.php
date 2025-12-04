<?php

namespace App\Http\Controllers;

use App\Models\Celular;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CelularController extends Controller
{
    // LISTADO DE CELULARES
    public function index()
    {
        $celulares = Celular::all();
        return view('celulares.index', compact('celulares'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('celulares.create', compact('categorias'));
    }

    // GUARDAR EN BD
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'marca' => 'nullable|string|max:255',
            'precio' => 'required|numeric|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:2048',
        ]);

        // Guardar imagen si existe
        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('celulares', 'public');
            $data['imagen'] = $path;
        }

        Celular::create($data);

        return redirect()->route('celulares.index')->with('success', 'Celular creado correctamente.');
    }

    // FORMULARIO EDITAR
    public function edit(Celular $celular)
{
    $categorias = Categoria::orderBy('nombre')->get();
    return view('celulares.edit', compact('celular', 'categorias'));
}

    // ACTUALIZAR REGISTRO
    public function update(Request $request, Celular $celular)
{
    $data = $request->validate([
        'nombre' => 'required|string|max:255',
        'marca' => 'nullable|string|max:255',
        'precio' => 'required|numeric|min:0',
        'categoria_id' => 'nullable|exists:categorias,id',
        'descripcion' => 'nullable|string',
        'imagen' => 'nullable|image|max:2048',
    ]);

    // Si subieron imagen
    if ($request->hasFile('imagen')) {

        // borrar anterior
        if ($celular->imagen && Storage::disk('public')->exists($celular->imagen)) {
            Storage::disk('public')->delete($celular->imagen);
        }

        $path = $request->file('imagen')->store('celulares', 'public');
        $data['imagen'] = $path;
    }

    $celular->update($data);

    return redirect()->route('celulares.index')->with('success', 'Celular actualizado correctamente.');
}

    // ELIMINAR REGISTRO
    public function destroy(Celular $celular)
    {
        // Borrar imagen si existe
        if ($celular->imagen && Storage::disk('public')->exists($celular->imagen)) {
            Storage::disk('public')->delete($celular->imagen);
        }

        $celular->delete();

        return redirect()->route('celulares.index')->with('success', 'Celular eliminado.');
    }
}
