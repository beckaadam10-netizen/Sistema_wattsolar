<?php

namespace App\Http\Controllers;

use App\Models\Historial;
use Illuminate\Http\Request;

class HistorialController extends Controller
{
    const MODULOS = [
        'contrato'   => ['contrato_creado', 'contrato_editado', 'contrato_estado', 'contrato_eliminado', 'contrato_pago'],
        'cliente'    => ['cliente_creado'],
        'ingeniero'  => ['ingeniero_creado'],
        'documento'  => ['documento_subido'],
    ];

    public function index(Request $request)
    {
        $q = Historial::with(['contrato', 'cliente', 'ingeniero', 'usuario']);

        if ($request->filled('buscar')) {
            $q->where('descripcion', 'like', '%' . $request->buscar . '%');
        }
        if ($request->filled('modulo') && isset(self::MODULOS[$request->modulo])) {
            $q->whereIn('tipo', self::MODULOS[$request->modulo]);
        }

        $historial = $q->latest()->paginate(25)->withQueryString();

        $hoy    = Historial::whereDate('created_at', today())->count();
        $semana = Historial::where('created_at', '>=', now()->startOfWeek())->count();

        return view('historial.index', compact('historial', 'hoy', 'semana'));
    }
}
