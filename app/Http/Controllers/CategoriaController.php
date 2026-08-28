<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->orderBy('nombre')->paginate(20);
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:80|unique:categorias,nombre']);

        Categoria::create($request->only(['nombre', 'descripcion']) + ['activo' => $request->boolean('activo', true)]);

        return $this->respond($request, 'Categoría creada correctamente.', fn () => redirect()->route('categorias.index'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate(['nombre' => 'required|string|max:80|unique:categorias,nombre,' . $categoria->id]);

        $categoria->update($request->only(['nombre', 'descripcion']) + ['activo' => $request->boolean('activo')]);

        return $this->respond($request, 'Categoría actualizada.', fn () => redirect()->route('categorias.index'));
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists()) {
            return back()->with('error', 'No puedes eliminar una categoría con productos asociados.');
        }

        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada.');
    }
}
