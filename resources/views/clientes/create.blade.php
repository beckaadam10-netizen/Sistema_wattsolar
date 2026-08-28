@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@php $title = 'Nuevo cliente'; $breadcrumb = ['Clientes' => route('clientes.index'), 'Nuevo' => '#']; @endphp

@section('content')

<div class="page-header">
  <div><h1 class="page-title">Nuevo cliente</h1></div>
  <a href="{{ route('clientes.index') }}" class="back-btn">← Volver</a>
</div>

<form method="POST" action="{{ route('clientes.store') }}">
@csrf
<div class="card" style="max-width:700px">
  <div class="card-header"><span class="card-title">Datos del cliente</span></div>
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
        <label class="form-label">Tipo</label>
        <select name="tipo" class="input">
          <option value="persona" @selected(old('tipo','persona')=='persona')>Persona natural</option>
          <option value="empresa" @selected(old('tipo')=='empresa')>Empresa</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">NIT / CI</label>
        <input type="text" name="nit" value="{{ old('nit') }}" class="input">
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
      <label class="form-label">Departamento</label>
      <input type="text" name="departamento" value="{{ old('departamento') }}" class="input">
    </div>

    <div class="form-group">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', true))>
        <span class="form-label" style="margin:0">Cliente activo</span>
      </label>
    </div>
  </div>
</div>

<div style="margin-top:1rem;display:flex;gap:.75rem;justify-content:flex-end;max-width:700px">
  <a href="{{ route('clientes.index') }}" class="btn btn-outline">Cancelar</a>
  <button type="submit" class="btn btn-primary">Guardar cliente</button>
</div>
</form>

@endsection
