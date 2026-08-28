@extends('layouts.app')
@php $title = $producto->nombre; $breadcrumb = ['Productos' => route('productos.index'), $producto->nombre => '#']; @endphp

@section('content')

<div class="page-header">
  <div>
    <h1 class="page-title">{{ $producto->nombre }}</h1>
    <p class="page-sub">Código {{ $producto->codigo }}</p>
  </div>
  <div style="display:flex;gap:.5rem">
    <a href="{{ route('productos.index') }}" class="back-btn">← Volver</a>
    @permiso('productos.editar')
    <form method="POST" action="{{ route('productos.toggle-activo', $producto) }}">
      @csrf
      <button type="submit" class="btn btn-outline">{{ $producto->activo ? 'Desactivar' : 'Activar' }}</button>
    </form>
    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-primary">Editar</a>
    @endpermiso
  </div>
</div>

<div class="row-2col">
  <div class="card card-p">
    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Detalle</p>
    <div class="detail-list">
      <div class="dl-row"><dt>Código</dt><dd class="font-mono">{{ $producto->codigo }}</dd></div>
      <div class="dl-row"><dt>Categoría</dt><dd>{{ $producto->categoria?->nombre ?? '—' }}</dd></div>
      <div class="dl-row"><dt>Precio</dt><dd>Bs {{ number_format($producto->precio, 2, ',', '.') }}</dd></div>
      <div class="dl-row"><dt>Stock</dt><dd><span class="badge badge-{{ $producto->stock_badge }}">{{ $producto->stock_label }}</span></dd></div>
      <div class="dl-row"><dt>Estado</dt><dd><span class="badge badge-{{ $producto->activo ? 'green' : 'gray' }}">{{ $producto->activo ? 'Activo' : 'Inactivo' }}</span></dd></div>
    </div>
  </div>
  <div class="card card-p">
    <p style="font-size:.8rem;font-weight:700;color:var(--gray-700);margin-bottom:.85rem">Descripción</p>
    <p style="font-size:.83rem;color:var(--gray-600);line-height:1.6">{{ $producto->descripcion ?: 'Sin descripción.' }}</p>
  </div>
</div>

@endsection
