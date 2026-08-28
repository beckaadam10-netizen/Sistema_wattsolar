@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Nuevo ingeniero'; $breadcrumb = ['Ingenieros' => route('ingenieros.index'), 'Nuevo' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Nuevo ingeniero</h1></div>
  <a href="{{ route('ingenieros.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('ingenieros.store') }}">
@csrf
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos del ingeniero</span></div>
  <div class="card-body">

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" class="input @error('nombre') is-invalid @enderror" required>
        @error('nombre')<span class="form-error">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Apellido *</label>
        <input type="text" name="apellido" value="{{ old('apellido') }}" class="input @error('apellido') is-invalid @enderror" required>
        @error('apellido')<span class="form-error">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Especialidad</label>
        <input type="text" name="especialidad" value="{{ old('especialidad') }}" class="input" placeholder="Ej: Instalación residencial">
      </div>
      <div class="form-group">
        <label class="form-label">Zona / Departamento</label>
        <input type="text" name="zona" value="{{ old('zona') }}" class="input" placeholder="Ej: Cochabamba">
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono') }}" class="input">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="input">
      </div>
    </div>

    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', true))>
        <span class="form-label" style="margin:0">Ingeniero activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('ingenieros.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar ingeniero</button>
</div>
</form>

@endsection
