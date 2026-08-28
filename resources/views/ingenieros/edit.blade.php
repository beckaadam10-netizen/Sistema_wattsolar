@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Editar ingeniero'; $breadcrumb = ['Ingenieros' => route('ingenieros.index'), $ingeniero->nombre_completo => route('ingenieros.show',$ingeniero), 'Editar' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Editar ingeniero</h1></div>
  <a href="{{ route('ingenieros.show', $ingeniero) }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('ingenieros.update', $ingeniero) }}">
@csrf @method('PUT')
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos del ingeniero</span></div>
  <div class="card-body">

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" value="{{ old('nombre', $ingeniero->nombre) }}" class="input" required>
      </div>
      <div class="form-group">
        <label class="form-label">Apellido *</label>
        <input type="text" name="apellido" value="{{ old('apellido', $ingeniero->apellido) }}" class="input" required>
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Especialidad</label>
        <input type="text" name="especialidad" value="{{ old('especialidad', $ingeniero->especialidad) }}" class="input">
      </div>
      <div class="form-group">
        <label class="form-label">Zona / Departamento</label>
        <input type="text" name="zona" value="{{ old('zona', $ingeniero->zona) }}" class="input">
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono', $ingeniero->telefono) }}" class="input">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $ingeniero->email) }}" class="input">
      </div>
    </div>

    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked($ingeniero->activo)>
        <span class="form-label" style="margin:0">Ingeniero activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('ingenieros.show', $ingeniero) }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cambios</button>
</div>
</form>

@endsection
