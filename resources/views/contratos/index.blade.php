@extends('layouts.app')
@php $title = 'Contratos'; $breadcrumb = ['Contratos' => route('contratos.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Contratos</h1>
    <p class="page-sub">Gestión de contratos solares</p>
  </div>
  @permiso('contratos.crear')
  <a href="{{ route('contratos.create') }}" class="btn btn-primary">+ Nuevo contrato</a>
  @endpermiso
</div>

{{-- Stats por estado --}}
@php
  $estadoColores = [
    'borrador' => 'gray', 'activo' => 'blue', 'en_ejecucion' => 'yellow',
    'completado' => 'green', 'cancelado' => 'red', 'suspendido' => 'orange',
  ];
  $estadoLabels = [
    'borrador' => 'Borrador', 'activo' => 'Activo', 'en_ejecucion' => 'En ejecución',
    'completado' => 'Completado', 'cancelado' => 'Cancelado', 'suspendido' => 'Suspendido',
  ];
@endphp
<div class="contratos-stats" style="margin-bottom:1rem">
  @foreach($estadosStats as $estado => $count)
    <a href="{{ route('contratos.index', ['estado' => $estado]) }}"
       class="card card-p"
       style="text-align:center;text-decoration:none;{{ request('estado')==$estado ? 'border-color:var(--blue);box-shadow:0 0 0 2px rgba(26,79,163,.15)' : '' }}">
      <div class="badge badge-{{ $estadoColores[$estado] }}" style="margin-bottom:.4rem">{{ $estadoLabels[$estado] }}</div>
      <div style="font-size:1.3rem;font-weight:800;color:var(--gray-900)">{{ $count }}</div>
    </a>
  @endforeach
</div>

{{-- Filtros --}}
<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('contratos.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar contrato o cliente…" class="search-input">
    </div>
    <select name="estado" class="input">
      <option value="">Todos los estados</option>
      <option value="borrador" @selected(request('estado')=='borrador')>Borrador</option>
      <option value="activo" @selected(request('estado')=='activo')>Activo</option>
      <option value="en_ejecucion" @selected(request('estado')=='en_ejecucion')>En ejecución</option>
      <option value="completado" @selected(request('estado')=='completado')>Completado</option>
      <option value="cancelado" @selected(request('estado')=='cancelado')>Cancelado</option>
      <option value="suspendido" @selected(request('estado')=='suspendido')>Suspendido</option>
    </select>
    <select name="tipo" class="input">
      <option value="">Todos los tipos</option>
      <option value="instalacion_solar" @selected(request('tipo')=='instalacion_solar')>Instalación solar</option>
      <option value="mantenimiento" @selected(request('tipo')=='mantenimiento')>Mantenimiento</option>
      <option value="revision" @selected(request('tipo')=='revision')>Revisión técnica</option>
      <option value="ampliacion" @selected(request('tipo')=='ampliacion')>Ampliación</option>
      <option value="reparacion" @selected(request('tipo')=='reparacion')>Reparación</option>
      <option value="consultoria" @selected(request('tipo')=='consultoria')>Consultoría</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','estado','tipo']))
      <a href="{{ route('contratos.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>N° Contrato</th>
          <th>Cliente</th>
          <th>Ingeniero</th>
          <th>Tipo</th>
          <th>Estado</th>
          <th>Valor</th>
          <th>Cobrado</th>
          <th>Inicio</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($contratos as $c)
        <tr>
          <td><a href="{{ route('contratos.show', $c) }}" class="link-blue fw-600">{{ $c->numero }}</a></td>
          <td>{{ $c->cliente?->nombre_completo }}</td>
          <td>{{ $c->ingeniero?->nombre_completo ?? '—' }}</td>
          <td><span class="badge badge-gray">{{ $c->tipo_label }}</span></td>
          <td><span class="badge badge-{{ $c->estado_badge }}">{{ $c->estado_label }}</span></td>
          <td>Bs {{ number_format($c->valor, 0, ',', '.') }}</td>
          <td>Bs {{ number_format($c->pagado, 0, ',', '.') }}</td>
          <td>{{ $c->inicio?->format('d/m/Y') }}</td>
          <td class="td-actions">
            <a href="{{ route('contratos.show', $c) }}" class="btn btn-sm btn-outline">Ver</a>
            @permiso('contratos.editar')
            <a href="{{ route('contratos.edit', $c) }}" class="btn btn-sm btn-outline">Editar</a>
            @endpermiso
          </td>
        </tr>
        @empty
        <tr><td colspan="9" class="td-empty">No hay contratos con los filtros seleccionados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($contratos->hasPages())
    <div class="pagination-wrap">{{ $contratos->withQueryString()->links() }}</div>
  @endif
</div>

@endsection
