<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\Ingeniero;
use App\Models\Historial;

class DashboardController extends Controller
{
    public function index()
    {
        $contratos = Contrato::with(['cliente', 'ingeniero'])->get();

        $totalContratos = $contratos->count();
        $activos        = $contratos->whereIn('estado', ['activo', 'en_ejecucion'])->count();
        $completados    = $contratos->where('estado', 'completado')->count();
        $valTotal       = $contratos->where('estado', '!=', 'cancelado')->sum('valor');
        $valCobrado     = $contratos->where('estado', '!=', 'cancelado')->sum('pagado');
        $valPendiente   = $valTotal - $valCobrado;
        $pctCobrado     = $valTotal > 0 ? (int) round($valCobrado / $valTotal * 100) : 0;

        $clActivos  = Cliente::where('activo', true)->count();
        $ingActivos = Ingeniero::where('activo', true)->count();

        $estadoGroups = $contratos->groupBy('estado')->map(function ($grupo) {
            $primero = $grupo->first();
            return [
                'label' => $primero->estado_label,
                'color' => $primero->estado_color,
                'count' => $grupo->count(),
            ];
        });

        $recientes = $contratos->sortByDesc('inicio')->take(5);

        $ingenieros = Ingeniero::where('activo', true)
            ->withCount(['contratos as carga' => fn($q) => $q->whereIn('estado', ['activo', 'en_ejecucion'])])
            ->orderByDesc('carga')->get();

        $actividad = Historial::with(['contrato', 'cliente'])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalContratos', 'activos', 'completados', 'valTotal', 'valCobrado', 'valPendiente', 'pctCobrado',
            'clActivos', 'ingActivos', 'estadoGroups', 'recientes', 'ingenieros', 'actividad'
        ));
    }
}
