<?php

namespace App\Http\Controllers;

use App\Models\Ingeniero;
use App\Models\Historial;
use Illuminate\Http\Request;

class IngenieroController extends Controller
{
    public function index(Request $request)
    {
        $q = Ingeniero::withCount(['contratos as carga' => fn($q) => $q->whereIn('estado', ['activo','en_ejecucion'])]);
        if ($request->filled('buscar')) {
            $s = $request->buscar;
            $q->where(fn($x) => $x->where('nombre', 'like', "%$s%")->orWhere('apellido', 'like', "%$s%")->orWhere('especialidad', 'like', "%$s%"));
        }
        if ($request->filled('especialidad')) $q->where('especialidad', $request->especialidad);
        if ($request->filled('activo') && $request->activo !== '') $q->where('activo', $request->activo);
        $ingenieros = $q->orderBy('nombre')->get();
        $especialidades = Ingeniero::distinct()->pluck('especialidad')->filter()->sort()->values();
        return view('ingenieros.index', compact('ingenieros', 'especialidades'));
    }

    public function create()
    {
        return view('ingenieros.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required', 'apellido' => 'required']);
        $ing = Ingeniero::create($request->only(['nombre','apellido','especialidad','telefono','email','zona'])
            + ['activo' => $request->boolean('activo', true)]);

        Historial::create([
            'tipo'        => 'ingeniero_creado',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Ingeniero {$ing->nombre_completo} registrado.",
            'ingeniero_id'=> $ing->id,
        ]);

        return $this->respond($request, 'Ingeniero registrado correctamente.', fn () => redirect()->route('ingenieros.index'));
    }

    public function show(Ingeniero $ingeniero)
    {
        $ingeniero->load(['contratos.cliente']);
        return view('ingenieros.show', compact('ingeniero'));
    }

    public function edit(Ingeniero $ingeniero)
    {
        return view('ingenieros.edit', compact('ingeniero'));
    }

    public function update(Request $request, Ingeniero $ingeniero)
    {
        $request->validate(['nombre' => 'required', 'apellido' => 'required']);
        $ingeniero->update($request->only(['nombre','apellido','especialidad','telefono','email','zona'])
            + ['activo' => $request->boolean('activo')]);
        return $this->respond($request, 'Ingeniero actualizado.', fn () => redirect()->route('ingenieros.index'));
    }

    public function toggleActivo(Ingeniero $ingeniero)
    {
        $ingeniero->update(['activo' => !$ingeniero->activo]);
        $estado = $ingeniero->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Ingeniero {$ingeniero->nombre_completo} {$estado}.");
    }

    public function destroy(Ingeniero $ingeniero)
    {
        $nombre = $ingeniero->nombre_completo;
        $ingeniero->delete();
        return redirect()->route('ingenieros.index')->with('success', "Ingeniero {$nombre} eliminado.");
    }
}
