@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Nueva categoría'; $breadcrumb = ['Categorías' => route('categorias.index'), 'Nueva' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Nueva categoría</h1></div>
  <a href="{{ route('categorias.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('categorias.store') }}">
@csrf
<div class="card" style="max-width:600px">
  <div class="card-body">
    <div class="form-group">
      <label class="form-label">Nombre *</label>
      <input type="text" name="nombre" value="{{ old('nombre') }}" class="input @error('nombre') is-invalid @enderror" required>
      @error('nombre')<span class="form-error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Descripción</label>
      <input type="text" name="descripcion" value="{{ old('descripcion') }}" class="input">
    </div>
    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', true))>
        <span class="form-label" style="margin:0">Categoría activa</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:600px">
  <a href="{{ route('categorias.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar categoría</button>
</div>
</form>

@endsection
