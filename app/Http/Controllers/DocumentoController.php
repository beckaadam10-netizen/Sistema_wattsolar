<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\Historial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    public function index(Request $request)
    {
        $q = Documento::with(['contrato', 'cliente']);
        if ($request->filled('buscar')) $q->where('nombre', 'like', '%'.$request->buscar.'%');
        if ($request->filled('tipo'))   $q->where('tipo', $request->tipo);
        if ($request->filled('contrato')) $q->where('contrato_id', $request->contrato);
        $documentos = $q->latest()->paginate(20)->withQueryString();
        $contratos  = Contrato::orderBy('numero')->get();
        return view('documentos.index', compact('documentos', 'contratos'));
    }

    public function create()
    {
        $contratos = Contrato::with('cliente')->orderBy('numero')->get();
        $clientes  = Cliente::where('activo', true)->orderBy('nombre')->get();
        return view('documentos.create', compact('contratos', 'clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:200',
            'tipo'        => 'required',
            'archivo'     => 'required|file|max:20480',
        ]);

        $file = $request->file('archivo');
        $ruta = $file->store('documentos', 'public');

        $doc = Documento::create([
            'contrato_id' => $request->contrato_id ?: null,
            'cliente_id'  => $request->cliente_id ?: null,
            'tipo'        => $request->tipo,
            'nombre'      => $request->nombre,
            'archivo'     => $file->getClientOriginalName(),
            'tamanio'     => $file->getSize(),
            'mime_type'   => $file->getMimeType(),
            'ruta'        => $ruta,
        ]);

        Historial::create([
            'tipo'        => 'documento_subido',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Documento '{$doc->nombre}' subido.",
            'contrato_id' => $doc->contrato_id,
            'cliente_id'  => $doc->cliente_id,
        ]);

        return $this->respond($request, 'Documento subido correctamente.', fn () => redirect()->route('documentos.index'));
    }

    public function show(Documento $documento)
    {
        $documento->load(['contrato', 'cliente']);
        return view('documentos.show', compact('documento'));
    }

    public function preview(Documento $documento)
    {
        if (!$documento->ruta || !Storage::disk('public')->exists($documento->ruta)) {
            abort(404);
        }
        return response()->file(Storage::disk('public')->path($documento->ruta));
    }

    public function download(Documento $documento)
    {
        if (!$documento->ruta || !Storage::disk('public')->exists($documento->ruta)) {
            abort(404);
        }
        return Storage::disk('public')->download($documento->ruta, $documento->archivo);
    }

    public function edit(Documento $documento)  { return view('documentos.edit', compact('documento')); }
    public function update(Request $r, Documento $d) { $d->update($r->only(['nombre','tipo'])); return $this->respond($r, 'Documento actualizado.', fn () => redirect()->route('documentos.index')); }

    public function destroy(Documento $documento)
    {
        if ($documento->ruta) Storage::disk('public')->delete($documento->ruta);
        $documento->delete();
        return redirect()->route('documentos.index')->with('success', 'Documento eliminado.');
    }
}
