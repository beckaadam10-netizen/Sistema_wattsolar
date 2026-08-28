@extends('layouts.app')
@php $title = 'Productos'; $breadcrumb = ['Productos' => route('productos.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Productos</h1>
    <p class="page-sub">Catálogo de equipos y materiales</p>
  </div>
  <div style="display:flex;gap:.5rem">
    @permiso('categorias.ver')
    <a href="{{ route('categorias.index') }}" class="btn btn-outline">Categorías</a>
    @endpermiso
    @permiso('productos.crear')
    <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo producto</a>
    @endpermiso
  </div>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <form method="GET" action="{{ route('productos.index') }}" class="filter-row">
    <div class="search-input-wrap">
      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
      <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre o código…" class="search-input">
    </div>
    <select name="categoria" class="input">
      <option value="">Todas las categorías</option>
      @foreach($categorias as $cat)
        <option value="{{ $cat->id }}" @selected(request('categoria')==$cat->id)>{{ $cat->nombre }}</option>
      @endforeach
    </select>
    <select name="activo" class="input">
      <option value="">Todos</option>
      <option value="1" @selected(request('activo')==='1')>Activos</option>
      <option value="0" @selected(request('activo')==='0')>Inactivos</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
    @if(request()->anyFilled(['buscar','categoria','activo']))
      <a href="{{ route('productos.index') }}" class="btn btn-outline">Limpiar</a>
    @endif
  </form>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead>
        <tr>
          <th>Código</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($productos as $p)
        <tr>
          <td class="font-mono text-sm">{{ $p->codigo }}</td>
          <td><a href="{{ route('productos.show', $p) }}" class="link-blue fw-600">{{ $p->nombre }}</a></td>
          <td>{{ $p->categoria?->nombre ?? '—' }}</td>
          <td>Bs {{ number_format($p->precio, 2, ',', '.') }}</td>
          <td><span class="badge badge-{{ $p->stock_badge }}">{{ $p->stock_label }}</span></td>
          <td><span class="badge badge-{{ $p->activo ? 'green' : 'gray' }}">{{ $p->activo ? 'Activo' : 'Inactivo' }}</span></td>
          <td class="td-actions">
            @permiso('productos.editar')
            <form method="POST" action="{{ route('productos.toggle-activo', $p) }}">
              @csrf
              <button type="submit" class="btn btn-sm btn-outline">{{ $p->activo ? 'Desactivar' : 'Activar' }}</button>
            </form>
            <a href="{{ route('productos.edit', $p) }}" class="btn btn-sm btn-outline">Editar</a>
            @endpermiso
            @permiso('productos.eliminar')
            <form method="POST" action="{{ route('productos.destroy', $p) }}" onsubmit="return confirm('¿Eliminar este producto?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
            </form>
            @endpermiso
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="td-empty">No hay productos registrados.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($productos->hasPages())
    <div class="pagination-wrap">{{ $productos->withQueryString()->links() }}</div>
  @endif
</div>

@endsection
