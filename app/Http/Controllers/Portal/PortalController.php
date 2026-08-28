<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PortalController extends Controller
{
    public function dashboard()
    {
        $cliente = Auth::guard('cliente')->user();

        $contratos = $cliente->contratos()->with('ingeniero')->latest('inicio')->get();

        $valTotal   = $contratos->sum('valor');
        $valCobrado = $contratos->sum('pagado');
        $pctCobrado = $valTotal > 0 ? (int) round($valCobrado / $valTotal * 100) : 0;

        return view('portal.dashboard', compact('cliente', 'contratos', 'valTotal', 'valCobrado', 'pctCobrado'));
    }

    public function contrato(\App\Models\Contrato $contrato)
    {
        $cliente = Auth::guard('cliente')->user();
        abort_unless($contrato->cliente_id === $cliente->id, 403);

        $contrato->load(['ingeniero', 'items', 'documentos']);

        return view('portal.contrato', compact('cliente', 'contrato'));
    }

    public function documentoPreview(Documento $documento)
    {
        $cliente = Auth::guard('cliente')->user();
        abort_unless($documento->contrato?->cliente_id === $cliente->id, 403);

        if (!$documento->ruta || !Storage::disk('public')->exists($documento->ruta)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($documento->ruta));
    }
}
