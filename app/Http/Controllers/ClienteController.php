<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Historial;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $q = Cliente::withCount('contratos');
        if ($request->filled('buscar')) {
            $s = $request->buscar;
            $q->where(fn($x) => $x->where('nombre', 'like', "%$s%")
                ->orWhere('apellido', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")
                ->orWhere('nit', 'like', "%$s%"));
        }
        if ($request->filled('tipo'))  $q->where('tipo', $request->tipo);
        if ($request->filled('activo') && $request->activo !== '') $q->where('activo', $request->activo);

        $clientes = $q->orderBy('nombre')->paginate(20)->withQueryString();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:100']);

        $cliente = Cliente::create($request->only([
            'nombre','apellido','tipo','nit','telefono','email','departamento',
        ]) + ['activo' => $request->boolean('activo', true)]);

        Historial::create([
            'tipo'        => 'cliente_creado',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Cliente {$cliente->nombre_completo} registrado.",
            'cliente_id'  => $cliente->id,
        ]);

        return $this->respond($request, 'Cliente creado correctamente.', fn () => redirect()->route('clientes.show', $cliente));
    }

    public function show(Cliente $cliente)
    {
        $cliente->load(['contratos.ingeniero']);
        $valTotal  = $cliente->contratos->sum('valor');
        $valPagado = $cliente->contratos->sum('pagado');
        return view('clientes.show', compact('cliente', 'valTotal', 'valPagado'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate(['nombre' => 'required|string|max:100']);
        $cliente->update($request->only([
            'nombre','apellido','tipo','nit','telefono','email','departamento',
        ]) + ['activo' => $request->boolean('activo')]);
        return $this->respond($request, 'Cliente actualizado.', fn () => redirect()->route('clientes.show', $cliente));
    }

    public function toggleActivo(Cliente $cliente)
    {
        $cliente->update(['activo' => !$cliente->activo]);
        $estado = $cliente->activo ? 'activado' : 'desactivado';
        return back()->with('success', "Cliente {$cliente->nombre_completo} {$estado}.");
    }

    public function destroy(Cliente $cliente)
    {
        $nombre = $cliente->nombre_completo;
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', "Cliente {$nombre} eliminado.");
    }
}
