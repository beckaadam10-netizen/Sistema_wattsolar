@extends('layouts.app')
@php $title = 'Categorías'; $breadcrumb = ['Categorías' => route('categorias.index')]; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">Categorías</h1>
    <p class="page-sub">Catálogo de categorías de productos</p>
  </div>
  @permiso('categorias.crear')
  <a href="{{ route('categorias.create') }}" class="btn btn-primary">+ Nueva categoría</a>
  @endpermiso
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table class="table">
      <thead><tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th>Estado</th><th></th></tr></thead>
      <tbody>
        @forelse($categorias as $cat)
        <tr>
          <td class="fw-600">{{ $cat->nombre }}</td>
          <td>{{ $cat->descripcion ?? '—' }}</td>
          <td>{{ $cat->productos_count }}</td>
          <td><span class="badge badge-{{ $cat->activo ? 'green' : 'gray' }}">{{ $cat->activo ? 'Activa' : 'Inactiva' }}</span></td>
          <td class="td-actions">
            @permiso('categorias.editar')
            <a href="{{ route('categorias.edit', $cat) }}" class="btn btn-sm btn-outline">Editar</a>
            @endpermiso
            @permiso('categorias.eliminar')
            <form method="POST" action="{{ route('categorias.destroy', $cat) }}" onsubmit="return confirm('¿Eliminar esta categoría?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
            </form>
            @endpermiso
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="td-empty">No hay categorías registradas.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($categorias->hasPages())
    <div class="pagination-wrap">{{ $categorias->links() }}</div>
  @endif
</div>

@endsection
