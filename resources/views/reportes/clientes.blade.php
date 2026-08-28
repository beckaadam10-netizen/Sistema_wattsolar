@extends('layouts.app')
@php $title = 'Reporte de clientes'; $breadcrumb = ['Reportes' => '#', 'Clientes' => route('reportes.clientes')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Reporte de clientes</h1>
    <p class="page-sub">{{ $clientes->count() }} clientes encontrados</p>
  </div>
  <div style="display:flex;gap:.6rem">
    <a href="{{ route('reportes.clientes.export', request()->query()) }}" class="btn btn-outline">⬇ Exportar Excel</a>
    <a href="{{ route('reportes.clientes.pdf', request()->query()) }}" class="btn btn-primary">⬇ Exportar PDF</a>
  </div>
</div>

{{-- Resumen --}}
@php
  $totalClValor  = $clientes->sum(fn($c) => $c->contratos->sum('valor'));
  $totalClPagado = $clientes->sum(fn($c) => $c->contratos->sum('pagado'));
  $activosCount  = $clientes->where('activo', true)->count();
@endphp
<div class="stats-grid" style="margin-bottom:1.25rem">
  <div class="stat-card">
    <div class="stat-label">Clientes</div>
    <div class="stat-value">{{ $clientes->count() }}</div>
    <div class="stat-sub">{{ $activosCount }} activos</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Contratos totales</div>
    <div class="stat-value">{{ $clientes->sum('contratos_count') }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Valor en cartera</div>
    <div class="stat-value">Bs {{ number_format($totalClValor, 0, ',', '.') }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Cobrado</div>
    <div class="stat-value">Bs {{ number_format($totalClPagado, 0, ',', '.') }}</div>
  </div>
</div>

{{-- Gráficos --}}
<div class="row-2col" style="margin-bottom:1.25rem">
  <div class="card card-p">
    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:1rem">Clientes por departamento</p>
    @php
      $porDep = $clientes->groupBy(fn($c) => $c->departamento ?: 'Sin especificar')->sortByDesc(fn($g) => $g->count());
      $totalCl = max(1, $clientes->count());
    @endphp
    @forelse($porDep as $dep => $grupo)
      <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem">
        <span style="font-size:.78rem;color:var(--gray-700);font-weight:600;flex-shrink:0;width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $dep }}</span>
        <div style="flex:1;background:var(--gray-100);border-radius:4px;height:6px;overflow:hidden">
          <div style="background:var(--blue);height:100%;width:{{ round($grupo->count()/$totalCl*100) }}%;border-radius:4px"></div>
        </div>
        <span style="font-size:.78rem;color:var(--gray-500);flex-shrink:0">{{ $grupo->count() }}</span>
      </div>
    @empty
      <p style="font-size:.8rem;color:var(--gray-400)">Sin datos para los filtros seleccionados.</p>
    @endforelse
  </div>
  <div class="card card-p">
    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:1rem">Valor por tipo de cliente</p>
    @php
      $porTipo = $clientes->groupBy('tipo_label');
      $maxValorTipo = max(1, $porTipo->max(fn($g) => $g->sum(fn($c) => $c->contratos->sum('valor'))));
    @endphp
    @forelse($porTipo as $tipo => $grupo)
      @php $valorTipo = $grupo->sum(fn($c) => $c->contratos->sum('valor')); @endphp
      <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem">
        <span style="font-size:.78rem;color:var(--gray-700);font-weight:600;flex-shrink:0;width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $tipo }}</span>
        <div style="flex:1;background:var(--gray-100);border-radius:4px;height:6px;overflow:hidden">
          <div style="background:var(--violet-600);height:100%;width:{{ round($valorTipo/$maxValorTipo*100) }}%;border-radius:4px"></div>
        </div>
        <span style="font-size:.78rem;color:var(--gray-500);flex-shrink:0">Bs {{ number_format($valorTipo, 0, ',', '.') }}</span>
      </div>
    @empty
      <p style="font-size:.8rem;color:var(--gray-400)">Sin datos para los filtros seleccionados.</p>
    @endforelse
  </div>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('reportes.clientes') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar nombre…" class="search-input">
    </div>
    <select name="tipo" class="input">
      <option value="">Todos los tipos</option>
      <option value="persona" @selected(request('tipo')=='persona')>Persona natural</option>
      <option value="empresa" @selected(request('tipo')=='empresa')>Empresa</option>
    </select>
    <select name="departamento" class="input">
      <option value="">Departamento</option>
      @foreach($departamentos as $dep)
        <option value="{{ $dep }}" @selected(request('departamento')==$dep)>{{ $dep }}</option>
      @endforeach
    </select>
    <select name="activo" class="input">
      <option value="">Todos</option>
      <option value="1" @selected(request('activo')==='1')>Activos</option>
      <option value="0" @selected(request('activo')==='0')>Inactivos</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','tipo','departamento','activo']))
      <a href="{{ route('reportes.clientes') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nombre</th>
          <th>Tipo</th>
          <th>Ciudad</th>
          <th>Contratos</th>
          <th>Valor total</th>
          <th>Cobrado</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        @forelse($clientes as $i => $cl)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td><a href="{{ route('clientes.show', $cl) }}" class="link-blue fw-600">{{ $cl->nombre_completo }}</a></td>
          <td><span class="badge badge-gray">{{ $cl->tipo_label }}</span></td>
          <td>{{ $cl->ciudad ?? '—' }}</td>
          <td>{{ $cl->contratos_count }}</td>
          <td style="font-variant-numeric:tabular-nums">Bs {{ number_format($cl->contratos->sum('valor'), 0, ',', '.') }}</td>
          <td style="font-variant-numeric:tabular-nums">Bs {{ number_format($cl->contratos->sum('pagado'), 0, ',', '.') }}</td>
          <td>
            @if($cl->activo)
              <span class="badge badge-green">Activo</span>
            @else
              <span class="badge badge-gray">Inactivo</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="td-empty">Sin resultados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
