<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Historial;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function create(Contrato $contrato)
    {
        return view('pagos.create', compact('contrato'));
    }

    public function store(Request $request, Contrato $contrato)
    {
        $request->validate([
            'monto'  => 'required|numeric|min:0.01',
            'metodo' => 'required|in:efectivo,qr',
            'nota'   => 'nullable|string|max:150',
        ]);

        $pago = Pago::create([
            'contrato_id' => $contrato->id,
            'usuario_id'  => auth()->id(),
            'monto'       => $request->monto,
            'metodo'      => $request->metodo,
            'nota'        => $request->nota,
        ]);

        $contrato->increment('pagado', $pago->monto);

        Historial::create([
            'tipo'        => 'contrato_pago',
            'usuario_id'  => auth()->id(),
            'descripcion' => "Pago de Bs " . number_format($pago->monto, 2, ',', '.') . " ({$pago->metodo_label}) registrado en {$contrato->numero}.",
            'contrato_id' => $contrato->id,
            'cliente_id'  => $contrato->cliente_id,
        ]);

        return $this->respond($request, 'Pago registrado correctamente.', fn () => redirect()->route('contratos.show', $contrato));
    }
}
