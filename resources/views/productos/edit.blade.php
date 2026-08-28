@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Editar producto'; $breadcrumb = ['Productos' => route('productos.index'), $producto->nombre => route('productos.show', $producto), 'Editar' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Editar producto</h1></div>
  <a href="{{ route('productos.show', $producto) }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('productos.update', $producto) }}">
@csrf @method('PUT')
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos del producto</span></div>
  <div class="card-body">
    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Código *</label>
        <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo) }}" class="input @error('codigo') is-invalid @enderror" required>
        @error('codigo')<span class="form-error">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="input @error('nombre') is-invalid @enderror" required>
        @error('nombre')<span class="form-error">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Categoría</label>
      <select name="categoria_id" class="input">
        <option value="">Sin categoría</option>
        @foreach($categorias as $cat)
          <option value="{{ $cat->id }}" @selected(old('categoria_id', $producto->categoria_id)==$cat->id)>{{ $cat->nombre }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Precio (Bs) *</label>
        <input type="number" step="0.01" min="0" name="precio" value="{{ old('precio', $producto->precio) }}" class="input @error('precio') is-invalid @enderror" required>
        @error('precio')<span class="form-error">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" class="input">
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="input" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
    </div>

    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', $producto->activo))>
        <span class="form-label" style="margin:0">Producto activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('productos.show', $producto) }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cambios</button>
</div>
</form>

@endsection
