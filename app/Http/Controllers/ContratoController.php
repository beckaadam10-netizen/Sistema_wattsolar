<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\Ingeniero;
use App\Models\Producto;
use App\Models\ContratoItem;
use App\Models\Historial;
use Illuminate\Http\Request;

class ContratoController extends Controller
{
    public function index(Request $request)
    {
        $q = Contrato::with(['cliente', 'ingeniero']);

        if ($request->filled('buscar')) {
            $s = $request->buscar;
            $q->where(fn($x) => $x->where('numero', 'like', "%$s%")
                ->orWhereHas('cliente', fn($c) => $c->where('nombre', 'like', "%$s%")->orWhere('apellido', 'like', "%$s%")));
        }
        if ($request->filled('estado'))      $q->where('estado', $request->estado);
        if ($request->filled('tipo'))        $q->where('tipo', $request->tipo);
        if ($request->filled('ingeniero'))   $q->where('ingeniero_id', $request->ingeniero);
        if ($request->filled('departamento'))$q->where('departamento', $request->departamento);

        $contratos  = $q->latest()->paginate(20)->withQueryString();
        $ingenieros = Ingeniero::where('activo', true)->orderBy('nombre')->get();
        $departamentos = Contrato::distinct()->pluck('departamento')->filter()->sort()->values();

        $conteos = Contrato::selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado');
        $estadosStats = collect(['borrador', 'activo', 'en_ejecucion', 'completado', 'cancelado', 'suspendido'])
            ->mapWithKeys(fn ($e) => [$e => $conteos[$e] ?? 0]);

        return view('contratos.index', compact('contratos', 'ingenieros', 'departamentos', 'estadosStats'));
    }

    public function create()
    {
        $clientes   = Cliente::where('activo', true)->orderBy('nombre')->get();
        $ingenieros = Ingeniero::where('activo', true)->orderBy('nombre')->get();
        $productos  = Producto::where('activo', true)->orderBy('nombre')->get();
        return view('contratos.create', compact('clientes', 'ingenieros', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'tipo'       => 'required',
            'estado'     => 'required',
            'valor'      => 'required|numeric|min:0',
        ]);

        $ultimo  = Contrato::max('id') ?? 0;
        $numero  = 'WS-' . now()->year . '-' . str_pad($ultimo + 1, 4, '0', STR_PAD_LEFT);

        $contrato = Contrato::create([
            'numero'       => $numero,
            'cliente_id'   => $request->cliente_id,
            'ingeniero_id' => $request->ingeniero_id ?: null,
            'tipo'         => $request->tipo,
            'estado'       => $request->estado,
            'inicio'       => $request->inicio ?: null,
            'fin_est'      => $request->fin_est ?: null,
            'fin_real'     => $request->fin_real ?: null,
            'valor'        => $request->valor,
            'pagado'       => $request->pagado ?? 0,
            'direccion'    => $request->direccion,
            'municipio'    => $request->municipio,
            'departamento' => $request->departamento,
            'paneles'      => $request->paneles ?: null,
            'descripcion'  => $request->descripcion,
            'notas'        => $request->notas,
        ]);

        // Items
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                if (empty($item['nombre'])) continue;
                $qty   = max(1, (int) ($item['cantidad'] ?? 1));
                $price = (float) ($item['precio_unit'] ?? 0);
                ContratoItem::create([
                    'contrato_id' => $contrato->id,
                    'producto_id' => $item['producto_id'] ?: null,
                    'nombre'      => $item['nombre'],
                    'codigo'      => $item['codigo'] ?? null,
                    'cantidad'    => $qty,
                    'precio_unit' => $price,
                    'subtotal'    => $qty * $price,
                ]);
            }
        }

        Historial::create([
            'tipo'        => 'contrato_creado',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Contrato {$numero} creado.",
            'contrato_id' => $contrato->id,
            'cliente_id'  => $contrato->cliente_id,
        ]);

        return $this->respond($request, "Contrato {$numero} creado correctamente.", fn () => redirect()->route('contratos.show', $contrato));
    }

    public function show(Contrato $contrato)
    {
        $contrato->load(['cliente', 'ingeniero', 'items', 'documentos', 'pagos.usuario']);
        return view('contratos.show', compact('contrato'));
    }

    public function edit(Contrato $contrato)
    {
        $contrato->load('items');
        $clientes   = Cliente::where('activo', true)->orderBy('nombre')->get();
        $ingenieros = Ingeniero::where('activo', true)->orderBy('nombre')->get();
        $productos  = Producto::where('activo', true)->orderBy('nombre')->get();
        return view('contratos.edit', compact('contrato', 'clientes', 'ingenieros', 'productos'));
    }

    public function update(Request $request, Contrato $contrato)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'tipo'       => 'required',
            'estado'     => 'required',
            'valor'      => 'required|numeric|min:0',
        ]);

        $contrato->update([
            'cliente_id'   => $request->cliente_id,
            'ingeniero_id' => $request->ingeniero_id ?: null,
            'tipo'         => $request->tipo,
            'estado'       => $request->estado,
            'inicio'       => $request->inicio ?: null,
            'fin_est'      => $request->fin_est ?: null,
            'fin_real'     => $request->fin_real ?: null,
            'valor'        => $request->valor,
            'pagado'       => $request->pagado ?? 0,
            'direccion'    => $request->direccion,
            'municipio'    => $request->municipio,
            'departamento' => $request->departamento,
            'paneles'      => $request->paneles ?: null,
            'descripcion'  => $request->descripcion,
            'notas'        => $request->notas,
        ]);

        // Reemplazar items
        $contrato->items()->delete();
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                if (empty($item['nombre'])) continue;
                $qty   = max(1, (int) ($item['cantidad'] ?? 1));
                $price = (float) ($item['precio_unit'] ?? 0);
                ContratoItem::create([
                    'contrato_id' => $contrato->id,
                    'producto_id' => $item['producto_id'] ?: null,
                    'nombre'      => $item['nombre'],
                    'codigo'      => $item['codigo'] ?? null,
                    'cantidad'    => $qty,
                    'precio_unit' => $price,
                    'subtotal'    => $qty * $price,
                ]);
            }
        }

        Historial::create([
            'tipo'        => 'contrato_editado',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Contrato {$contrato->numero} actualizado.",
            'contrato_id' => $contrato->id,
            'cliente_id'  => $contrato->cliente_id,
        ]);

        return $this->respond($request, 'Contrato actualizado correctamente.', fn () => redirect()->route('contratos.show', $contrato));
    }

    public function cambiarEstado(Request $request, Contrato $contrato)
    {
        $request->validate([
            'estado' => 'required|in:borrador,activo,en_ejecucion,completado,cancelado,suspendido',
        ]);

        $estadoAnteriorKey   = $contrato->estado;
        $estadoAnteriorLabel = $contrato->estado_label;
        $contrato->estado = $request->estado;
        if ($request->estado === 'completado' && !$contrato->fin_real) {
            $contrato->fin_real = now();
        }
        $contrato->save();

        Historial::create([
            'tipo'        => 'contrato_estado',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Contrato {$contrato->numero} cambió de {$estadoAnteriorLabel} a {$contrato->estado_label}.",
            'estado_de'   => $estadoAnteriorKey,
            'estado_a'    => $contrato->estado,
            'contrato_id' => $contrato->id,
            'cliente_id'  => $contrato->cliente_id,
        ]);

        return redirect()->route('contratos.show', $contrato)->with('success', "Estado actualizado a {$contrato->estado_label}.");
    }

    public function destroy(Contrato $contrato)
    {
        $numero = $contrato->numero;
        $clienteId = $contrato->cliente_id;

        Historial::create([
            'tipo'        => 'contrato_eliminado',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Contrato {$numero} eliminado.",
            'cliente_id'  => $clienteId,
        ]);

        $contrato->delete();
        return redirect()->route('contratos.index')->with('success', "Contrato {$numero} eliminado.");
    }
}
