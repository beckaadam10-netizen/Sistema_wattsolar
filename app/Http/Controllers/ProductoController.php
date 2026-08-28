<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $q = Producto::with('categoria');
        if ($request->filled('buscar')) {
            $s = $request->buscar;
            $q->where(fn($x) => $x->where('nombre', 'like', "%$s%")
                ->orWhere('codigo', 'like', "%$s%"));
        }
        if ($request->filled('categoria')) $q->where('categoria_id', $request->categoria);
        if ($request->filled('activo') && $request->activo !== '') $q->where('activo', $request->activo);

        $productos  = $q->orderBy('nombre')->paginate(20)->withQueryString();
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'       => 'required|string|max:50|unique:productos,codigo',
            'nombre'       => 'required|string|max:150',
            'precio'       => 'required|numeric|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        Producto::create($request->only([
            'codigo', 'nombre', 'categoria_id', 'precio', 'stock', 'descripcion',
        ]) + ['activo' => $request->boolean('activo', true)]);

        return $this->respond($request, 'Producto creado correctamente.', fn () => redirect()->route('productos.index'));
    }

    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'codigo'       => 'required|string|max:50|unique:productos,codigo,' . $producto->id,
            'nombre'       => 'required|string|max:150',
            'precio'       => 'required|numeric|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        $producto->update($request->only([
            'codigo', 'nombre', 'categoria_id', 'precio', 'stock', 'descripcion',
        ]) + ['activo' => $request->boolean('activo')]);

        return $this->respond($request, 'Producto actualizado.', fn () => redirect()->route('productos.show', $producto));
    }

    public function toggleActivo(Producto $producto)
    {
        $producto->update(['activo' => !$producto->activo]);
        $estado = $producto->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Producto {$producto->nombre} {$estado}.");
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }
}
