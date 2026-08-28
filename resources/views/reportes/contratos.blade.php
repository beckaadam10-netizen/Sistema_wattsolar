@extends('layouts.app')
@php $title = 'Reporte de contratos'; $breadcrumb = ['Reportes' => '#', 'Contratos' => route('reportes.contratos')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Reporte de contratos</h1>
    <p class="page-sub">{{ $contratos->count() }} contratos — Total: Bs {{ number_format($valTotal, 0, ',', '.') }}</p>
  </div>
  <div style="display:flex;gap:.6rem">
    <a href="{{ route('reportes.contratos.export', request()->query()) }}" class="btn btn-outline">⬇ Exportar Excel</a>
    <a href="{{ route('reportes.contratos.pdf', request()->query()) }}" class="btn btn-primary">⬇ Exportar PDF</a>
  </div>
</div>

{{-- Filtros --}}
<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('reportes.contratos') }}" class="filter-row" style="flex-wrap:wrap">
    <div class="search-input-wrap" style="min-width:180px">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar…" class="search-input">
    </div>
    <select name="estado" class="input">
      <option value="">Estado</option>
      <option value="borrador" @selected(request('estado')=='borrador')>Borrador</option>
      <option value="activo" @selected(request('estado')=='activo')>Activo</option>
      <option value="en_ejecucion" @selected(request('estado')=='en_ejecucion')>En ejecución</option>
      <option value="completado" @selected(request('estado')=='completado')>Completado</option>
      <option value="cancelado" @selected(request('estado')=='cancelado')>Cancelado</option>
      <option value="suspendido" @selected(request('estado')=='suspendido')>Suspendido</option>
    </select>
    <select name="tipo" class="input">
      <option value="">Tipo</option>
      <option value="instalacion_solar" @selected(request('tipo')=='instalacion_solar')>Instalación solar</option>
      <option value="mantenimiento" @selected(request('tipo')=='mantenimiento')>Mantenimiento</option>
      <option value="revision" @selected(request('tipo')=='revision')>Revisión técnica</option>
      <option value="ampliacion" @selected(request('tipo')=='ampliacion')>Ampliación</option>
      <option value="reparacion" @selected(request('tipo')=='reparacion')>Reparación</option>
      <option value="consultoria" @selected(request('tipo')=='consultoria')>Consultoría</option>
    </select>
    <select name="ingeniero" class="input">
      <option value="">Ingeniero</option>
      @foreach($ingenieros as $ing)
        <option value="{{ $ing->id }}" @selected(request('ingeniero')==$ing->id)>{{ $ing->nombre_completo }}</option>
      @endforeach
    </select>
    <select name="departamento" class="input">
      <option value="">Departamento</option>
      @foreach($departamentos as $dep)
        <option value="{{ $dep }}" @selected(request('departamento')==$dep)>{{ $dep }}</option>
      @endforeach
    </select>
    <input type="date" name="desde" value="{{ request('desde') }}" class="input" title="Desde">
    <input type="date" name="hasta" value="{{ request('hasta') }}" class="input" title="Hasta">
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','estado','tipo','ingeniero','departamento','desde','hasta']))
      <a href="{{ route('reportes.contratos') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

{{-- Resumen --}}
<div class="stats-grid" style="margin-bottom:1.25rem">
  <div class="stat-card">
    <div class="stat-label">Contratos</div>
    <div class="stat-value">{{ $contratos->count() }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Valor total</div>
    <div class="stat-value">Bs {{ number_format($valTotal, 0, ',', '.') }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Cobrado</div>
    <div class="stat-value">Bs {{ number_format($valPagado, 0, ',', '.') }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Pendiente</div>
    <div class="stat-value">Bs {{ number_format($valTotal - $valPagado, 0, ',', '.') }}</div>
  </div>
</div>

{{-- Gráficos --}}
<div class="row-2col" style="margin-bottom:1.25rem">
  <div class="card card-p">
    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:1rem">Valor facturado vs. cobrado</p>
    <div style="height:10px;border-radius:999px;background:var(--gray-100);overflow:hidden">
      <div style="height:100%;background:var(--emerald-500);width:{{ $valTotal > 0 ? round($valPagado/$valTotal*100) : 0 }}%;border-radius:999px;transition:width .5s"></div>
    </div>
    <p style="font-size:.72rem;color:var(--gray-400);margin-top:.5rem">
      Bs {{ number_format($valPagado, 0, ',', '.') }} cobrados de Bs {{ number_format($valTotal, 0, ',', '.') }}
      ({{ $valTotal > 0 ? round($valPagado/$valTotal*100) : 0 }}%)
    </p>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin:1.25rem 0">
      <div class="mini-stat">
        <div class="mini-stat-label">Promedio por contrato</div>
        <div class="mini-stat-value">Bs {{ number_format($promedioContrato, 0, ',', '.') }}</div>
      </div>
      <div class="mini-stat">
        <div class="mini-stat-label">Contrato de mayor valor</div>
        @if($contratoMayor)
          <div class="mini-stat-value" style="font-size:.85rem">{{ $contratoMayor->numero }}</div>
          <div style="font-size:.72rem;color:var(--gray-400)">Bs {{ number_format($contratoMayor->valor, 0, ',', '.') }}</div>
        @else
          <div class="mini-stat-value" style="font-size:.85rem">—</div>
        @endif
      </div>
    </div>

    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem;padding-top:.5rem;border-top:1px solid var(--gray-100)">Por tipo de contrato</p>
    @php
      $porTipo = $contratos->groupBy('tipo_label');
      $totalCt = max(1, $contratos->count());
    @endphp
    @forelse($porTipo as $tipoLabel => $grupo)
      <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.55rem">
        <span style="font-size:.75rem;color:var(--gray-600);flex-shrink:0;width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $tipoLabel }}</span>
        <div style="flex:1;background:var(--gray-100);border-radius:4px;height:6px;overflow:hidden">
          <div style="background:var(--violet-600);height:100%;width:{{ round($grupo->count()/$totalCt*100) }}%;border-radius:4px"></div>
        </div>
        <span style="font-size:.78rem;color:var(--gray-500);flex-shrink:0;width:1.5rem;text-align:right">{{ $grupo->count() }}</span>
      </div>
    @empty
      <p style="font-size:.8rem;color:var(--gray-400)">Sin datos para los filtros seleccionados.</p>
    @endforelse
  </div>
  <div class="card card-p">
    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:1rem">Por estado</p>
    @php
      $porEstado = $contratos->groupBy('estado');
      $totalCt = max(1, $contratos->count());
    @endphp
    @forelse($porEstado as $estado => $grupo)
      <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.65rem">
        <span class="badge badge-{{ $grupo->first()->estado_badge }}" style="flex-shrink:0;width:110px">{{ $grupo->first()->estado_label }}</span>
        <div style="flex:1;background:var(--gray-100);border-radius:4px;height:6px;overflow:hidden">
          <div style="background:{{ $grupo->first()->estado_color }};height:100%;width:{{ round($grupo->count()/$totalCt*100) }}%;border-radius:4px"></div>
        </div>
        <span style="font-size:.78rem;color:var(--gray-500);flex-shrink:0;width:1.5rem;text-align:right">{{ $grupo->count() }}</span>
      </div>
    @empty
      <p style="font-size:.8rem;color:var(--gray-400)">Sin datos para los filtros seleccionados.</p>
    @endforelse
  </div>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>N° Contrato</th>
          <th>Cliente</th>
          <th>Ingeniero</th>
          <th>Tipo</th>
          <th>Estado</th>
          <th>Inicio</th>
          <th>Valor</th>
          <th>Cobrado</th>
          <th>% Cobrado</th>
        </tr>
      </thead>
      <tbody>
        @forelse($contratos as $i => $c)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><a href="{{ route('contratos.show', $c) }}" class="link-blue">{{ $c->numero }}</a></td>
          <td>{{ $c->cliente?->nombre_completo }}</td>
          <td>{{ $c->ingeniero?->nombre_completo ?? '—' }}</td>
          <td><span class="badge badge-gray">{{ $c->tipo_label }}</span></td>
          <td><span class="badge badge-{{ $c->estado_badge }}">{{ $c->estado_label }}</span></td>
          <td>{{ $c->inicio?->format('d/m/Y') }}</td>
          <td style="font-variant-numeric:tabular-nums">Bs {{ number_format($c->valor, 0, ',', '.') }}</td>
          <td style="font-variant-numeric:tabular-nums">Bs {{ number_format($c->pagado, 0, ',', '.') }}</td>
          <td>{{ $c->pct_cobrado }}%</td>
        </tr>
        @empty
        <tr><td colspan="10" class="td-empty">Sin resultados para los filtros seleccionados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
