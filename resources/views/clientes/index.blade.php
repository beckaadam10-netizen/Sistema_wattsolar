@extends('layouts.app')
@php $title = 'Clientes'; $breadcrumb = ['Clientes' => route('clientes.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Clientes</h1>
    <p class="page-sub">Directorio de clientes registrados</p>
  </div>
  @permiso('clientes.crear')
  <a href="{{ route('clientes.create') }}" class="btn btn-primary">+ Nuevo cliente</a>
  @endpermiso
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('clientes.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar nombre…" class="search-input">
    </div>
    <select name="tipo" class="input">
      <option value="">Todos los tipos</option>
      <option value="persona" @selected(request('tipo')=='persona')>Persona natural</option>
      <option value="empresa" @selected(request('tipo')=='empresa')>Empresa</option>
    </select>
    <select name="activo" class="input">
      <option value="">Todos</option>
      <option value="1" @selected(request('activo')==='1')>Activos</option>
      <option value="0" @selected(request('activo')==='0')>Inactivos</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','tipo','activo']))
      <a href="{{ route('clientes.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Tipo</th>
          <th>Teléfono</th>
          <th>Contratos</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($clientes as $cl)
        <tr>
          <td>
            <a href="{{ route('clientes.show', $cl) }}" class="link-blue fw-600">{{ $cl->nombre_completo }}</a>
          </td>
          <td><span class="badge badge-gray">{{ $cl->tipo_label }}</span></td>
          <td>{{ $cl->telefono ?? '—' }}</td>
          <td>{{ $cl->contratos_count }}</td>
          <td>
            @if($cl->activo)
              <span class="badge badge-green">Activo</span>
            @else
              <span class="badge badge-gray">Inactivo</span>
            @endif
          </td>
          <td class="td-actions">
            <a href="{{ route('clientes.show', $cl) }}" class="btn btn-sm btn-outline">Ver</a>
            @permiso('clientes.editar')
            <a href="{{ route('clientes.edit', $cl) }}" class="btn btn-sm btn-outline">Editar</a>
            @endpermiso
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="td-empty">No hay clientes con los filtros seleccionados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($clientes->hasPages())
    <div class="pagination-wrap">{{ $clientes->withQueryString()->links() }}</div>
  @endif
</div>

@endsection
