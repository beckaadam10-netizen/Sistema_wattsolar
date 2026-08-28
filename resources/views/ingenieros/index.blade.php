@extends('layouts.app')
@php $title = 'Ingenieros'; $breadcrumb = ['Ingenieros' => route('ingenieros.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Ingenieros</h1>
    <p class="page-sub">Equipo técnico de instalación</p>
  </div>
  @permiso('ingenieros.crear')
  <a href="{{ route('ingenieros.create') }}" class="btn btn-primary">+ Nuevo ingeniero</a>
  @endpermiso
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('ingenieros.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar nombre o especialidad…" class="search-input">
    </div>
    <select name="especialidad" class="input">
      <option value="">Todas las especialidades</option>
      @foreach($especialidades as $esp)
        <option value="{{ $esp }}" @selected(request('especialidad')==$esp)>{{ $esp }}</option>
      @endforeach
    </select>
    <select name="activo" class="input">
      <option value="">Todos</option>
      <option value="1" @selected(request('activo')==='1')>Activos</option>
      <option value="0" @selected(request('activo')==='0')>Inactivos</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','especialidad','activo']))
      <a href="{{ route('ingenieros.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>Ingeniero</th>
          <th>Especialidad</th>
          <th>Zona</th>
          <th>Teléfono</th>
          <th>Carga activa</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($ingenieros as $ing)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.6rem">
              <div class="avatar avatar-sm">{{ $ing->iniciales }}</div>
              <a href="{{ route('ingenieros.show', $ing) }}" class="link-blue fw-600">{{ $ing->nombre_completo }}</a>
            </div>
          </td>
          <td>{{ $ing->especialidad ?? '—' }}</td>
          <td>{{ $ing->zona ?? '—' }}</td>
          <td>{{ $ing->telefono ?? '—' }}</td>
          <td><span class="badge badge-blue">{{ $ing->carga }}</span></td>
          <td>
            @if($ing->activo)
              <span class="badge badge-green">Activo</span>
            @else
              <span class="badge badge-gray">Inactivo</span>
            @endif
          </td>
          <td class="td-actions">
            <a href="{{ route('ingenieros.show', $ing) }}" class="btn btn-sm btn-outline">Ver</a>
            @permiso('ingenieros.editar')
            <a href="{{ route('ingenieros.edit', $ing) }}" class="btn btn-sm btn-outline">Editar</a>
            @endpermiso
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="td-empty">No hay ingenieros registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
