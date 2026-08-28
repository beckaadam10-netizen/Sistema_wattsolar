<?php

namespace App\Http\Controllers;

use App\Exports\ClientesExport;
use App\Exports\ContratosExport;
use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\Ingeniero;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function contratos(Request $request)
    {
        $data = $this->contratosReportData($request);
        $data['ingenieros']    = Ingeniero::where('activo', true)->orderBy('nombre')->get();
        $data['departamentos'] = Contrato::distinct()->pluck('departamento')->filter()->sort()->values();

        return view('reportes.contratos', $data);
    }

    public function exportContratos(Request $request)
    {
        $data = $this->contratosReportData($request);

        $export = new ContratosExport(
            $data['contratos'],
            $data['valTotal'],
            $data['valPagado'],
            $this->describirFiltrosContrato($request),
            auth()->user()->name ?? 'Sistema',
        );

        return Excel::download($export, 'reporte-contratos-'.now()->format('Ymd-His').'.xlsx');
    }

    public function pdfContratos(Request $request)
    {
        $data = $this->contratosReportData($request);
        $data['filtros'] = $this->describirFiltrosContrato($request);
        $data['generadoPor'] = auth()->user()->name ?? 'Sistema';

        $pdf = Pdf::loadView('reportes.pdf.contratos', $data)->setPaper('letter', 'portrait');

        return $pdf->download('reporte-contratos-'.now()->format('Ymd-His').'.pdf');
    }

    public function clientes(Request $request)
    {
        $data = $this->clientesReportData($request);
        $data['departamentos'] = Cliente::distinct()->pluck('departamento')->filter()->sort()->values();

        return view('reportes.clientes', $data);
    }

    public function exportClientes(Request $request)
    {
        $data = $this->clientesReportData($request);

        $export = new ClientesExport($data['clientes'], auth()->user()->name ?? 'Sistema');

        return Excel::download($export, 'reporte-clientes-'.now()->format('Ymd-His').'.xlsx');
    }

    public function pdfClientes(Request $request)
    {
        $data = $this->clientesReportData($request);
        $data['generadoPor'] = auth()->user()->name ?? 'Sistema';

        $pdf = Pdf::loadView('reportes.pdf.clientes', $data)->setPaper('letter', 'portrait');

        return $pdf->download('reporte-clientes-'.now()->format('Ymd-His').'.pdf');
    }

    private function contratosReportData(Request $request): array
    {
        $q = Contrato::with(['cliente', 'ingeniero']);
        $this->applyContratoFilters($q, $request);
        $contratos = $q->latest()->get();

        $valTotal  = $contratos->sum('valor');
        $valPagado = $contratos->sum('pagado');

        $promedioContrato = $contratos->count() ? $valTotal / $contratos->count() : 0;
        $contratoMayor    = $contratos->sortByDesc('valor')->first();

        return compact('contratos', 'valTotal', 'valPagado', 'promedioContrato', 'contratoMayor');
    }

    private function clientesReportData(Request $request): array
    {
        $q = Cliente::withCount('contratos')->with('contratos');
        if ($request->filled('buscar'))      $q->where(fn($x)=>$x->where('nombre','like','%'.$request->buscar.'%')->orWhere('apellido','like','%'.$request->buscar.'%'));
        if ($request->filled('tipo'))        $q->where('tipo', $request->tipo);
        if ($request->filled('departamento'))$q->where('departamento', $request->departamento);
        if ($request->filled('activo') && $request->activo !== '') $q->where('activo', $request->activo);

        $clientes = $q->orderBy('nombre')->get();

        return compact('clientes');
    }

    private function applyContratoFilters($q, Request $r): void
    {
        if ($r->filled('buscar'))       $q->where(fn($x)=>$x->where('numero','like','%'.$r->buscar.'%')->orWhereHas('cliente',fn($c)=>$c->where('nombre','like','%'.$r->buscar.'%')));
        if ($r->filled('estado'))       $q->where('estado', $r->estado);
        if ($r->filled('tipo'))         $q->where('tipo', $r->tipo);
        if ($r->filled('ingeniero'))    $q->where('ingeniero_id', $r->ingeniero);
        if ($r->filled('departamento')) $q->where('departamento', $r->departamento);
        if ($r->filled('desde'))        $q->where('inicio', '>=', $r->desde);
        if ($r->filled('hasta'))        $q->where('inicio', '<=', $r->hasta);
    }

    private function describirFiltrosContrato(Request $r): array
    {
        $labels = [
            'borrador' => 'Borrador', 'activo' => 'Activo', 'en_ejecucion' => 'En ejecución',
            'completado' => 'Completado', 'cancelado' => 'Cancelado', 'suspendido' => 'Suspendido',
        ];
        $tipos = [
            'instalacion_solar' => 'Instalación solar', 'mantenimiento' => 'Mantenimiento',
            'revision' => 'Revisión técnica', 'ampliacion' => 'Ampliación',
            'reparacion' => 'Reparación', 'consultoria' => 'Consultoría',
        ];

        $filtros = [];
        if ($r->filled('buscar'))       $filtros[] = 'Búsqueda: "'.$r->buscar.'"';
        if ($r->filled('estado'))       $filtros[] = 'Estado: '.($labels[$r->estado] ?? $r->estado);
        if ($r->filled('tipo'))         $filtros[] = 'Tipo: '.($tipos[$r->tipo] ?? $r->tipo);
        if ($r->filled('ingeniero'))    $filtros[] = 'Ingeniero: '.(Ingeniero::find($r->ingeniero)->nombre_completo ?? '—');
        if ($r->filled('departamento')) $filtros[] = 'Departamento: '.$r->departamento;
        if ($r->filled('desde'))        $filtros[] = 'Desde: '.$r->desde;
        if ($r->filled('hasta'))        $filtros[] = 'Hasta: '.$r->hasta;

        return $filtros;
    }
}
